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
    
    // Verify folder belongs to user
    $folder = getFolder($folder_id, $user_id);
    if (!$folder) {
        $_SESSION['error'] = "Folder not found";
        header('Location: ../index.php');
        exit();
    }
    
    if (deleteFolder($folder_id, $user_id)) {
        $_SESSION['success'] = "Folder deleted successfully";
    } else {
        $_SESSION['error'] = "Failed to delete folder";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../index.php');
exit();
?>
