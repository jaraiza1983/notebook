<?php
require_once __DIR__ . '/../config/database.php';

// User functions
function createUser($username, $email, $password) {
    global $pdo;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    return $stmt->execute([$username, $email, $hashed_password]);
}

function authenticateUser($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return false;
}

// Folder functions
function getFolders($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT f.*, COUNT(n.id) as notebook_count 
        FROM folders f 
        LEFT JOIN notebooks n ON f.id = n.folder_id 
        WHERE f.user_id = ? 
        GROUP BY f.id 
        ORDER BY f.created_at DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function getFolder($id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM folders WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    return $stmt->fetch();
}

function createFolder($user_id, $name, $description = '') {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO folders (user_id, name, description) VALUES (?, ?, ?)");
    return $stmt->execute([$user_id, $name, $description]);
}

function updateFolder($id, $user_id, $name, $description = '') {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE folders SET name = ?, description = ? WHERE id = ? AND user_id = ?");
    return $stmt->execute([$name, $description, $id, $user_id]);
}

function deleteFolder($id, $user_id) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        // Delete all content blocks in pages of notebooks in this folder
        $stmt = $pdo->prepare("
            DELETE cb FROM content_blocks cb 
            INNER JOIN pages p ON cb.page_id = p.id 
            INNER JOIN notebooks n ON p.notebook_id = n.id 
            WHERE n.folder_id = ? AND n.user_id = ?
        ");
        $stmt->execute([$id, $user_id]);
        
        // Delete all pages in notebooks in this folder
        $stmt = $pdo->prepare("
            DELETE p FROM pages p 
            INNER JOIN notebooks n ON p.notebook_id = n.id 
            WHERE n.folder_id = ? AND n.user_id = ?
        ");
        $stmt->execute([$id, $user_id]);
        
        // Delete all notebooks in this folder
        $stmt = $pdo->prepare("DELETE FROM notebooks WHERE folder_id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        
        // Delete the folder
        $stmt = $pdo->prepare("DELETE FROM folders WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

// Notebook functions
function getNotebooks($folder_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT n.*, COUNT(p.id) as page_count 
        FROM notebooks n 
        LEFT JOIN pages p ON n.id = p.notebook_id 
        WHERE n.folder_id = ? AND n.user_id = ? 
        GROUP BY n.id 
        ORDER BY n.created_at DESC
    ");
    $stmt->execute([$folder_id, $user_id]);
    return $stmt->fetchAll();
}

function getNotebook($id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM notebooks WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    return $stmt->fetch();
}

function createNotebook($folder_id, $user_id, $name, $description = '') {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO notebooks (folder_id, user_id, name, description) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$folder_id, $user_id, $name, $description]);
}

function updateNotebook($id, $user_id, $name, $description = '') {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE notebooks SET name = ?, description = ? WHERE id = ? AND user_id = ?");
    return $stmt->execute([$name, $description, $id, $user_id]);
}

function deleteNotebook($id, $user_id) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        // Delete all content blocks in pages of this notebook
        $stmt = $pdo->prepare("
            DELETE cb FROM content_blocks cb 
            INNER JOIN pages p ON cb.page_id = p.id 
            WHERE p.notebook_id = ? AND p.user_id = ?
        ");
        $stmt->execute([$id, $user_id]);
        
        // Delete all pages in this notebook
        $stmt = $pdo->prepare("DELETE FROM pages WHERE notebook_id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        
        // Delete the notebook
        $stmt = $pdo->prepare("DELETE FROM notebooks WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

// Page functions
function getPages($notebook_id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM pages WHERE notebook_id = ? AND user_id = ? ORDER BY created_at ASC");
    $stmt->execute([$notebook_id, $user_id]);
    return $stmt->fetchAll();
}

function getPage($id, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM pages WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
    return $stmt->fetch();
}

function createPage($notebook_id, $user_id, $title) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO pages (notebook_id, user_id, title) VALUES (?, ?, ?)");
    return $stmt->execute([$notebook_id, $user_id, $title]);
}

function updatePage($id, $user_id, $title) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE pages SET title = ? WHERE id = ? AND user_id = ?");
    return $stmt->execute([$title, $id, $user_id]);
}

function deletePage($id, $user_id) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        // Delete all content blocks in this page
        $stmt = $pdo->prepare("DELETE FROM content_blocks WHERE page_id = ?");
        $stmt->execute([$id]);
        
        // Delete the page
        $stmt = $pdo->prepare("DELETE FROM pages WHERE id = ? AND user_id = ?");
        $stmt->execute([$id, $user_id]);
        
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

// Content block functions
function getContentBlocks($page_id) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT cb.*, 
               u_created.username as created_by_username,
               u_updated.username as updated_by_username
        FROM content_blocks cb 
        LEFT JOIN users u_created ON cb.created_by = u_created.id
        LEFT JOIN users u_updated ON cb.updated_by = u_updated.id
        WHERE cb.page_id = ? 
        ORDER BY cb.position ASC
    ");
    $stmt->execute([$page_id]);
    return $stmt->fetchAll();
}

function createContentBlock($page_id, $type, $content, $position, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO content_blocks (page_id, type, content, position, created_by, updated_by) VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$page_id, $type, $content, $position, $user_id, $user_id]);
}

function updateContentBlock($id, $content, $user_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE content_blocks SET content = ?, updated_by = ? WHERE id = ?");
    return $stmt->execute([$content, $user_id, $id]);
}

function deleteContentBlock($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM content_blocks WHERE id = ?");
    return $stmt->execute([$id]);
}

function reorderContentBlocks($page_id, $block_order) {
    global $pdo;
    $pdo->beginTransaction();
    try {
        foreach ($block_order as $position => $block_id) {
            $stmt = $pdo->prepare("UPDATE content_blocks SET position = ? WHERE id = ? AND page_id = ?");
            $stmt->execute([$position, $block_id, $page_id]);
        }
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}

// Utility functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function generateSlug($text) {
    return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text)));
}

function formatDate($date) {
    return date('M j, Y g:i A', strtotime($date));
}

function getNextPosition($page_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT MAX(position) as max_pos FROM content_blocks WHERE page_id = ?");
    $stmt->execute([$page_id]);
    $result = $stmt->fetch();
    return ($result['max_pos'] ?? 0) + 1;
}
?>
