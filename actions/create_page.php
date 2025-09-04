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
    $notebook_id = (int)($_POST['notebook_id'] ?? 0);
    $title = sanitizeInput($_POST['title'] ?? '');
    
    if (empty($title)) {
        $_SESSION['error'] = "Page title is required";
        header('Location: ../notebook.php?id=' . $notebook_id);
        exit();
    }
    
    if (strlen($title) > 200) {
        $_SESSION['error'] = "Page title must be less than 200 characters";
        header('Location: ../notebook.php?id=' . $notebook_id);
        exit();
    }
    
    // Verify notebook belongs to user
    $notebook = getNotebook($notebook_id, $user_id);
    if (!$notebook) {
        $_SESSION['error'] = "Notebook not found";
        header('Location: ../index.php');
        exit();
    }
    
    if (createPage($notebook_id, $user_id, $title)) {
        $_SESSION['success'] = "Page created successfully";
    } else {
        $_SESSION['error'] = "Failed to create page";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../notebook.php?id=' . $notebook_id);
exit();
?>
