<?php
// Test script to verify notebook page functionality
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

echo "<h2>Notebook Page Functionality Test</h2>";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<p style='color: red;'>Please log in first to test the notebook functionality.</p>";
    echo "<p><a href='login.php'>Go to Login</a></p>";
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

echo "<p><strong>Current User:</strong> $username (ID: $user_id)</p>";

// Test 1: Check if user has notebooks
echo "<h3>Test 1: Notebook Check</h3>";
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
        
        if (empty($notebooks)) {
            echo "<p style='color: orange;'>No notebooks found in folder '" . htmlspecialchars($firstFolder['name']) . "'. Create a notebook first.</p>";
        } else {
            echo "<p style='color: green;'>✓ Found " . count($notebooks) . " notebooks in folder '" . htmlspecialchars($firstFolder['name']) . "'</p>";
            
            // Get pages from first notebook
            $firstNotebook = $notebooks[0];
            $pages = getPages($firstNotebook['id'], $user_id);
            
            echo "<p style='color: green;'>✓ Found " . count($pages) . " pages in notebook '" . htmlspecialchars($firstNotebook['name']) . "'</p>";
            
            if (!empty($pages)) {
                echo "<p><strong>Pages in notebook:</strong></p>";
                echo "<ul>";
                foreach ($pages as $page) {
                    echo "<li>" . htmlspecialchars($page['title']) . " (ID: " . $page['id'] . ")</li>";
                }
                echo "</ul>";
                
                echo "<p><strong>Test the notebook page:</strong></p>";
                echo "<p><a href='notebook.php?id=" . $firstNotebook['id'] . "' class='btn btn-primary'>Open Notebook</a></p>";
                echo "<p>This should show the 'Add Page' button in the header and 'Add Another Page' button at the bottom.</p>";
            } else {
                echo "<p><strong>Test the empty notebook:</strong></p>";
                echo "<p><a href='notebook.php?id=" . $firstNotebook['id'] . "' class='btn btn-primary'>Open Empty Notebook</a></p>";
                echo "<p>This should show the 'Create First Page' button in the center.</p>";
            }
        }
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>Error checking notebooks: " . $e->getMessage() . "</p>";
}

echo "<h3>Test Summary</h3>";
echo "<p>The notebook page functionality has been updated with:</p>";
echo "<ul>";
echo "<li>✓ 'Add Page' button in the header when there are existing pages</li>";
echo "<li>✓ 'Add Another Page' button at the bottom when there are existing pages</li>";
echo "<li>✓ 'Create First Page' button in the center when there are no pages</li>";
echo "<li>✓ All buttons open the same create page modal</li>";
echo "</ul>";

echo "<p><a href='index.php'>Return to Home</a></p>";
?>
