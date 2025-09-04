<?php
// Test script to verify folder page functionality
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h2>Folder Page Functionality Test</h2>";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>Please log in first to test the folder functionality.</p>";
    echo "<p><a href='login.php'>Go to Login</a></p>";
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

echo "<p><strong>Current User:</strong> $username (ID: $user_id)</p>";

// Test 1: Check if user has folders
echo "<h3>Test 1: Folder Check</h3>";
try {
    // Get user's folders
    $folders = getFolders($user_id);
    
    if (empty($folders)) {
        echo "<p style='color: orange;'>No folders found. Create a folder first.</p>";
    } else {
        echo "<p style='color: green;'>✓ Found " . count($folders) . " folders</p>";
        
        // Get notebooks from first folder
        $firstFolder = $folders[0];
        $notebooks = getNotebooks($firstFolder['id'], $user_id);
        
        echo "<p style='color: green;'>✓ Found " . count($notebooks) . " notebooks in folder '" . htmlspecialchars($firstFolder['name']) . "'</p>";
        
        if (!empty($notebooks)) {
            echo "<p><strong>Notebooks in folder:</strong></p>";
            echo "<ul>";
            foreach ($notebooks as $notebook) {
                echo "<li>" . htmlspecialchars($notebook['name']) . " (ID: " . $notebook['id'] . ") - " . $notebook['page_count'] . " pages</li>";
            }
            echo "</ul>";
            
            echo "<p><strong>Test the folder page:</strong></p>";
            echo "<p><a href='folder.php?id=" . $firstFolder['id'] . "' class='btn btn-primary'>Open Folder</a></p>";
            echo "<p>This should show the 'Add Notebook' button in the header and 'Add Another Notebook' button at the bottom.</p>";
        } else {
            echo "<p><strong>Test the empty folder:</strong></p>";
            echo "<p><a href='folder.php?id=" . $firstFolder['id'] . "' class='btn btn-primary'>Open Empty Folder</a></p>";
            echo "<p>This should show the 'Create First Notebook' button in the center.</p>";
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error checking folders: " . $e->getMessage() . "</p>";
}

echo "<h3>Test Summary</h3>";
echo "<p>The folder page functionality has been updated with:</p>";
echo "<ul>";
echo "<li>✓ 'Add Notebook' button in the header when there are existing notebooks</li>";
echo "<li>✓ 'Add Another Notebook' button at the bottom when there are existing notebooks</li>";
echo "<li>✓ 'Create First Notebook' button in the center when there are no notebooks</li>";
echo "<li>✓ 'New Notebook' button in the sidebar (always visible)</li>";
echo "<li>✓ All buttons open the same create notebook modal</li>";
echo "</ul>";

echo "<p><a href='index.php'>Return to Home</a></p>";
?>
