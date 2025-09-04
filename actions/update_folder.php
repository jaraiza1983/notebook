<?php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $folder_id = (int)($_POST['id'] ?? 0);
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    
    if (empty($name)) {
        $_SESSION['error'] = "Folder name is required";
        header('Location: ../index.php');
        exit();
    }
    
    if (strlen($name) > 100) {
        $_SESSION['error'] = "Folder name must be less than 100 characters";
        header('Location: ../index.php');
        exit();
    }
    
    // Verify folder belongs to user
    $folder = getFolder($folder_id, $user_id);
    if (!$folder) {
        $_SESSION['error'] = "Folder not found";
        header('Location: ../index.php');
        exit();
    }
    
    if (updateFolder($folder_id, $user_id, $name, $description)) {
        $_SESSION['success'] = "Folder updated successfully";
    } else {
        $_SESSION['error'] = "Failed to update folder";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../index.php');
exit();
?>
