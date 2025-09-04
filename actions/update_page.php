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
    $title = sanitizeInput($_POST['title'] ?? '');
    
    if (empty($title)) {
        $_SESSION['error'] = "Page title is required";
        header('Location: ../page.php?id=' . $page_id);
        exit();
    }
    
    if (strlen($title) > 200) {
        $_SESSION['error'] = "Page title must be less than 200 characters";
        header('Location: ../page.php?id=' . $page_id);
        exit();
    }
    
    // Verify page belongs to user
    $page = getPage($page_id, $user_id);
    if (!$page) {
        $_SESSION['error'] = "Page not found";
        header('Location: ../index.php');
        exit();
    }
    
    if (updatePage($page_id, $user_id, $title)) {
        $_SESSION['success'] = "Page updated successfully";
    } else {
        $_SESSION['error'] = "Failed to update page";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../page.php?id=' . $page_id);
exit();
?>
