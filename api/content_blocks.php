<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Set JSON response header
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'create':
            $page_id = (int)($_POST['page_id'] ?? 0);
            $type = $_POST['type'] ?? '';
            $content = $_POST['content'] ?? '';
            
            // Verify page belongs to user
            $page = getPage($page_id, $user_id);
            if (!$page) {
                echo json_encode(['error' => 'Page not found']);
                exit();
            }
            
            $position = getNextPosition($page_id);
            
            if (createContentBlock($page_id, $type, $content, $position, $user_id)) {
                $block_id = $pdo->lastInsertId();
                echo json_encode([
                    'success' => true,
                    'block_id' => $block_id,
                    'position' => $position
                ]);
            } else {
                echo json_encode(['error' => 'Failed to create content block']);
            }
            break;
            
        case 'update':
            $block_id = (int)($_POST['block_id'] ?? 0);
            $content = $_POST['content'] ?? '';
            
            // Verify block belongs to user's page
            $stmt = $pdo->prepare("
                SELECT cb.* FROM content_blocks cb 
                INNER JOIN pages p ON cb.page_id = p.id 
                WHERE cb.id = ? AND p.user_id = ?
            ");
            $stmt->execute([$block_id, $user_id]);
            $block = $stmt->fetch();
            
            if (!$block) {
                echo json_encode(['error' => 'Content block not found']);
                exit();
            }
            
            if (updateContentBlock($block_id, $content, $user_id)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Failed to update content block']);
            }
            break;
            
        case 'delete':
            $block_id = (int)($_POST['block_id'] ?? 0);
            
            // Verify block belongs to user's page
            $stmt = $pdo->prepare("
                SELECT cb.* FROM content_blocks cb 
                INNER JOIN pages p ON cb.page_id = p.id 
                WHERE cb.id = ? AND p.user_id = ?
            ");
            $stmt->execute([$block_id, $user_id]);
            $block = $stmt->fetch();
            
            if (!$block) {
                echo json_encode(['error' => 'Content block not found']);
                exit();
            }
            
            if (deleteContentBlock($block_id)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Failed to delete content block']);
            }
            break;
            
        case 'reorder':
            $page_id = (int)($_POST['page_id'] ?? 0);
            $block_order = json_decode($_POST['block_order'] ?? '[]', true);
            
            // Verify page belongs to user
            $page = getPage($page_id, $user_id);
            if (!$page) {
                echo json_encode(['error' => 'Page not found']);
                exit();
            }
            
            if (reorderContentBlocks($page_id, $block_order)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['error' => 'Failed to reorder content blocks']);
            }
            break;
            
        default:
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
} else {
    echo json_encode(['error' => 'Invalid request method']);
}
?>
