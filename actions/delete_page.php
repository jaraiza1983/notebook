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
    $page_id = (int)($_POST['id'] ?? 0);
    
    // Verify page belongs to user
    $page = getPage($page_id, $user_id);
    if (!$page) {
        $_SESSION['error'] = "Page not found";
        header('Location: ../index.php');
        exit();
    }
    
    if (deletePage($page_id, $user_id)) {
        $_SESSION['success'] = "Page deleted successfully";
    } else {
        $_SESSION['error'] = "Failed to delete page";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../notebook.php?id=' . $page['notebook_id']);
exit();
?>
