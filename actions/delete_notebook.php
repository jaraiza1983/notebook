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
    $notebook_id = (int)($_POST['id'] ?? 0);
    
    // Verify notebook belongs to user
    $notebook = getNotebook($notebook_id, $user_id);
    if (!$notebook) {
        $_SESSION['error'] = "Notebook not found";
        header('Location: ../index.php');
        exit();
    }
    
    if (deleteNotebook($notebook_id, $user_id)) {
        $_SESSION['success'] = "Notebook deleted successfully";
    } else {
        $_SESSION['error'] = "Failed to delete notebook";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../folder.php?id=' . $notebook['folder_id']);
exit();
?>
