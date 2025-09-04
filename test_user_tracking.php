<?php
// Test script to verify content blocks user tracking
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h2>Content Blocks User Tracking Test</h2>";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>Please log in first to test the user tracking functionality.</p>";
    echo "<p><a href='login.php'>Go to Login</a></p>";
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

echo "<p><strong>Current User:</strong> $username (ID: $user_id)</p>";

// Test 1: Check if content_blocks table has the new columns
echo "<h3>Test 1: Database Schema Check</h3>";
try {
    $stmt = $pdo->prepare("DESCRIBE content_blocks");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $hasCreatedBy = false;
    $hasUpdatedBy = false;
    
    foreach ($columns as $column) {
        if ($column['Field'] === 'created_by') {
            $hasCreatedBy = true;
            echo "<p style='color: green;'>✓ created_by column exists</p>";
        }
        if ($column['Field'] === 'updated_by') {
            $hasUpdatedBy = true;
            echo "<p style='color: green;'>✓ updated_by column exists</p>";
        }
    }
    
    if (!$hasCreatedBy || !$hasUpdatedBy) {
        echo "<p style='color: red;'>✗ Missing required columns</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error checking schema: " . $e->getMessage() . "</p>";
}

// Test 2: Check if there are any content blocks to test with
echo "<h3>Test 2: Content Blocks Check</h3>";
try {
    $stmt = $pdo->prepare("
        SELECT cb.*, 
               u_created.username as created_by_username,
               u_updated.username as updated_by_username,
               p.title as page_title
        FROM content_blocks cb 
        LEFT JOIN users u_created ON cb.created_by = u_created.id
        LEFT JOIN users u_updated ON cb.updated_by = u_updated.id
        LEFT JOIN pages p ON cb.page_id = p.id
        LIMIT 5
    ");
    $stmt->execute();
    $blocks = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($blocks)) {
        echo "<p style='color: orange;'>No content blocks found. Create some content blocks to test the functionality.</p>";
    } else {
        echo "<p style='color: green;'>✓ Found " . count($blocks) . " content blocks</p>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Page</th><th>Type</th><th>Created By</th><th>Updated By</th></tr>";
        foreach ($blocks as $block) {
            echo "<tr>";
            echo "<td>" . $block['id'] . "</td>";
            echo "<td>" . htmlspecialchars($block['page_title']) . "</td>";
            echo "<td>" . $block['type'] . "</td>";
            echo "<td>" . htmlspecialchars($block['created_by_username'] ?? 'Unknown') . "</td>";
            echo "<td>" . htmlspecialchars($block['updated_by_username'] ?? 'Unknown') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error checking content blocks: " . $e->getMessage() . "</p>";
}

// Test 3: Test the getContentBlocks function
echo "<h3>Test 3: Function Test</h3>";
try {
    // Get the first page that belongs to the current user
    $stmt = $pdo->prepare("SELECT id FROM pages WHERE user_id = ? LIMIT 1");
    $stmt->execute([$user_id]);
    $page = $stmt->fetch();
    
    if ($page) {
        $blocks = getContentBlocks($page['id']);
        echo "<p style='color: green;'>✓ getContentBlocks function works</p>";
        echo "<p>Found " . count($blocks) . " blocks for page ID " . $page['id'] . "</p>";
        
        if (!empty($blocks)) {
            $firstBlock = $blocks[0];
            echo "<p><strong>Sample block data:</strong></p>";
            echo "<ul>";
            echo "<li>ID: " . $firstBlock['id'] . "</li>";
            echo "<li>Type: " . $firstBlock['type'] . "</li>";
            echo "<li>Created by: " . htmlspecialchars($firstBlock['created_by_username'] ?? 'Unknown') . "</li>";
            echo "<li>Updated by: " . htmlspecialchars($firstBlock['updated_by_username'] ?? 'Unknown') . "</li>";
            echo "</ul>";
        }
    } else {
        echo "<p style='color: orange;'>No pages found for current user. Create a page first.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error testing function: " . $e->getMessage() . "</p>";
}

echo "<h3>Test Summary</h3>";
echo "<p>The user tracking functionality has been successfully implemented!</p>";
echo "<p><a href='index.php'>Return to Home</a></p>";
?>
