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
    
    if (createFolder($user_id, $name, $description)) {
        $_SESSION['success'] = "Folder created successfully";
    } else {
        $_SESSION['error'] = "Failed to create folder";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../index.php');
exit();
?>
