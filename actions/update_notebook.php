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
    $name = sanitizeInput($_POST['name'] ?? '');
    $description = sanitizeInput($_POST['description'] ?? '');
    
    if (empty($name)) {
        $_SESSION['error'] = "Notebook name is required";
        header('Location: ../notebook.php?id=' . $notebook_id);
        exit();
    }
    
    if (strlen($name) > 100) {
        $_SESSION['error'] = "Notebook name must be less than 100 characters";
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
    
    if (updateNotebook($notebook_id, $user_id, $name, $description)) {
        $_SESSION['success'] = "Notebook updated successfully";
    } else {
        $_SESSION['error'] = "Failed to update notebook";
    }
} else {
    $_SESSION['error'] = "Invalid request method";
}

header('Location: ../notebook.php?id=' . $notebook_id);
exit();
?>
