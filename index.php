<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$folders = getFolders($user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notebook App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-open me-2"></i>Notebook App
            </a>
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['username']); ?>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1><i class="fas fa-folder me-2"></i>My Folders</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                        <i class="fas fa-plus me-1"></i>New Folder
                    </button>
                </div>

                <?php if (empty($folders)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                        <h3 class="text-muted">No folders yet</h3>
                        <p class="text-muted">Create your first folder to get started!</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                            <i class="fas fa-plus me-1"></i>Create First Folder
                        </button>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($folders as $folder): ?>
                            <div class="col-md-4 col-lg-3 mb-4">
                                <div class="card folder-card h-100">
                                    <div class="card-body text-center">
                                        <i class="fas fa-folder fa-3x text-warning mb-3"></i>
                                        <h5 class="card-title"><?php echo htmlspecialchars($folder['name']); ?></h5>
                                        <p class="card-text text-muted">
                                            <?php echo $folder['notebook_count']; ?> notebook<?php echo $folder['notebook_count'] != 1 ? 's' : ''; ?>
                                        </p>
                                        <div class="btn-group" role="group">
                                            <a href="folder.php?id=<?php echo $folder['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye me-1"></i>Open
                                            </a>
                                            <button class="btn btn-outline-secondary btn-sm" onclick="editFolder(<?php echo $folder['id']; ?>, '<?php echo htmlspecialchars($folder['name']); ?>')">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="deleteFolder(<?php echo $folder['id']; ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Create Folder Modal -->
    <div class="modal fade" id="createFolderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/create_folder.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="folderName" class="form-label">Folder Name</label>
                            <input type="text" class="form-control" id="folderName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="folderDescription" class="form-label">Description (Optional)</label>
                            <textarea class="form-control" id="folderDescription" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Folder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Folder Modal -->
    <div class="modal fade" id="editFolderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Folder</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/update_folder.php" method="POST">
                    <input type="hidden" id="editFolderId" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editFolderName" class="form-label">Folder Name</label>
                            <input type="text" class="form-control" id="editFolderName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editFolderDescription" class="form-label">Description (Optional)</label>
                            <textarea class="form-control" id="editFolderDescription" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Folder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Session messages for JavaScript
        var sessionMessages = {
            success: <?php echo isset($_SESSION['success']) ? json_encode($_SESSION['success']) : 'null'; ?>,
            error: <?php echo isset($_SESSION['error']) ? json_encode($_SESSION['error']) : 'null'; ?>
        };
        
        // Clear session messages after passing to JavaScript
        <?php 
        if (isset($_SESSION['success'])) unset($_SESSION['success']);
        if (isset($_SESSION['error'])) unset($_SESSION['error']);
        ?>
    </script>
    <script src="assets/js/script.js"></script>
</body>
</html>
