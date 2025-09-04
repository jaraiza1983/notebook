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
$notebook_id = $_GET['id'] ?? 0;
$page_id = $_GET['page'] ?? null;

// Get notebook details
$notebook = getNotebook($notebook_id, $user_id);
if (!$notebook) {
    header('Location: index.php');
    exit();
}

// If a specific page is requested, redirect to that page
if ($page_id) {
    header('Location: page.php?id=' . $page_id);
    exit();
}

// Get folder details for breadcrumb
$folder = getFolder($notebook['folder_id'], $user_id);
$pages = getPages($notebook_id, $user_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($notebook['name']); ?> - Notebook App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book-open me-2"></i>Notebook App
            </a>
            <div class="navbar-nav me-auto">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-arrow-left me-1"></i>Folders
                </a>
                <a class="nav-link" href="folder.php?id=<?php echo $folder['id']; ?>">
                    <i class="fas fa-folder me-1"></i><?php echo htmlspecialchars($folder['name']); ?>
                </a>
            </div>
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

    <div class="container-fluid mt-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-3">
                <div class="sidebar">
                    <div class="sidebar-header mb-3">
                        <h5><i class="fas fa-folder me-2"></i><?php echo htmlspecialchars($folder['name']); ?></h5>
                        <?php if (!empty($folder['description'])): ?>
                            <p class="text-muted small mb-2"><?php echo htmlspecialchars($folder['description']); ?></p>
                        <?php endif; ?>
                        <a href="folder.php?id=<?php echo $folder['id']; ?>" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-arrow-left me-1"></i>Back to Folder
                        </a>
                    </div>
                    
                    <div class="sidebar-content">
                        <?php 
                        // Get all notebooks in this folder with their pages
                        $allNotebooks = getNotebooks($folder['id'], $user_id);
                        $notebooksWithPages = [];
                        foreach ($allNotebooks as $nb) {
                            $nbPages = getPages($nb['id'], $user_id);
                            $nb['pages'] = $nbPages;
                            $notebooksWithPages[] = $nb;
                        }
                        ?>
                        
                        <?php if (empty($notebooksWithPages)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-book fa-2x text-muted mb-2"></i>
                                <p class="text-muted small">No notebooks yet</p>
                            </div>
                        <?php else: ?>
                            <div class="notebook-list">
                                <?php foreach ($notebooksWithPages as $nb): ?>
                                    <div class="notebook-item <?php echo ($nb['id'] == $notebook_id) ? 'active' : ''; ?>" data-notebook-id="<?php echo $nb['id']; ?>">
                                        <div class="notebook-item-content">
                                            <div class="notebook-info" onclick="openNotebook(<?php echo $nb['id']; ?>)" style="cursor: pointer;">
                                                <i class="fas fa-book text-info me-2"></i>
                                                <div class="notebook-details">
                                                    <div class="notebook-name"><?php echo htmlspecialchars($nb['name']); ?></div>
                                                    <div class="notebook-meta">
                                                        <?php echo $nb['page_count']; ?> page<?php echo $nb['page_count'] != 1 ? 's' : ''; ?>
                                                        <?php if (!empty($nb['description'])): ?>
                                                            <span class="text-muted">• <?php echo htmlspecialchars(substr($nb['description'], 0, 30)) . (strlen($nb['description']) > 30 ? '...' : ''); ?></span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="notebook-actions">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li><a class="dropdown-item" href="notebook.php?id=<?php echo $nb['id']; ?>">
                                                            <i class="fas fa-eye me-2"></i>Open
                                                        </a></li>
                                                        <li><a class="dropdown-item" href="#" onclick="editNotebook(<?php echo $nb['id']; ?>, '<?php echo htmlspecialchars($nb['name']); ?>', '<?php echo htmlspecialchars($nb['description'] ?? ''); ?>')">
                                                            <i class="fas fa-edit me-2"></i>Edit
                                                        </a></li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#" onclick="deleteNotebook(<?php echo $nb['id']; ?>)">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                        <?php if (!empty($nb['pages'])): ?>
                                            <div class="page-list">
                                                <?php foreach ($nb['pages'] as $page): ?>
                                                    <div class="page-item" onclick="openPage(<?php echo $nb['id']; ?>, <?php echo $page['id']; ?>)" style="cursor: pointer;">
                                                        <div class="page-item-content">
                                                            <i class="fas fa-file-alt text-secondary me-2"></i>
                                                            <span class="page-title"><?php echo htmlspecialchars($page['title']); ?></span>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="col-md-9 col-lg-9">
                <div class="main-content">
                    <div class="content-header mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2><i class="fas fa-book me-2"></i><?php echo htmlspecialchars($notebook['name']); ?></h2>
                                <?php if (!empty($notebook['description'])): ?>
                                    <p class="text-muted"><?php echo htmlspecialchars($notebook['description']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createPageModal">
                                    <i class="fas fa-plus me-2"></i>Add Page
                                </button>
                            </div>
                        </div>
                    </div>

                    <?php if (empty($pages)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-file-alt fa-4x text-muted mb-4"></i>
                            <h3 class="text-muted">No pages yet</h3>
                            <p class="text-muted">Create your first page to get started!</p>
                            <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createPageModal">
                                <i class="fas fa-plus me-2"></i>Create First Page
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="content-body">
                            <div class="row">
                                <?php foreach ($pages as $page): ?>
                                    <div class="col-md-4 col-lg-3 mb-4">
                                        <div class="card page-card h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-file-alt fa-3x text-success mb-3"></i>
                                                <h5 class="card-title"><?php echo htmlspecialchars($page['title']); ?></h5>
                                                <p class="card-text text-muted">
                                                    Created: <?php echo formatDate($page['created_at']); ?>
                                                </p>
                                                <div class="btn-group" role="group">
                                                    <a href="page.php?id=<?php echo $page['id']; ?>" class="btn btn-outline-primary btn-sm">
                                                        <i class="fas fa-eye me-1"></i>Open
                                                    </a>
                                                    <button class="btn btn-outline-secondary btn-sm" onclick="editPage(<?php echo $page['id']; ?>, '<?php echo htmlspecialchars($page['title']); ?>')">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger btn-sm" onclick="deletePage(<?php echo $page['id']; ?>)">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="text-center mt-4">
                                <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createPageModal">
                                    <i class="fas fa-plus me-2"></i>Add Another Page
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Page Modal -->
    <div class="modal fade" id="createPageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Page</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/create_page.php" method="POST">
                    <input type="hidden" name="notebook_id" value="<?php echo $notebook_id; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="pageTitle" class="form-label">Page Title</label>
                            <input type="text" class="form-control" id="pageTitle" name="title" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Page</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Page Modal -->
    <div class="modal fade" id="editPageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Page</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/update_page.php" method="POST">
                    <input type="hidden" id="editPageId" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editPageTitle" class="form-label">Page Title</label>
                            <input type="text" class="form-control" id="editPageTitle" name="title" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Page</button>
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
        
        // Function to open notebook
        function openNotebook(notebookId) {
            window.location.href = 'notebook.php?id=' + notebookId;
        }
        
        // Function to open page
        function openPage(notebookId, pageId) {
            window.location.href = 'notebook.php?id=' + notebookId + '&page=' + pageId;
        }
    </script>
    <script src="assets/js/script.js"></script>
</body>
</html>
