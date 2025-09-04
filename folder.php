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
$folder_id = $_GET['id'] ?? 0;

// Get folder details
$folder = getFolder($folder_id, $user_id);
if (!$folder) {
    header('Location: index.php');
    exit();
}

$notebooks = getNotebooks($folder_id, $user_id);

// Get pages for each notebook
$notebooksWithPages = [];
foreach ($notebooks as $notebook) {
    $pages = getPages($notebook['id'], $user_id);
    $notebook['pages'] = $pages;
    $notebooksWithPages[] = $notebook;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($folder['name']); ?> - Notebook App</title>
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
                    <i class="fas fa-arrow-left me-1"></i>Back to Folders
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
                        <button class="btn btn-primary btn-sm w-100" data-bs-toggle="modal" data-bs-target="#createNotebookModal">
                            <i class="fas fa-plus me-1"></i>New Notebook
                        </button>
                    </div>
                    
                                         <div class="sidebar-content">
                         <?php if (empty($notebooksWithPages)): ?>
                             <div class="text-center py-4">
                                 <i class="fas fa-book fa-2x text-muted mb-2"></i>
                                 <p class="text-muted small">No notebooks yet</p>
                             </div>
                         <?php else: ?>
                             <div class="notebook-list">
                                 <?php foreach ($notebooksWithPages as $notebook): ?>
                                     <div class="notebook-item" data-notebook-id="<?php echo $notebook['id']; ?>">
                                         <div class="notebook-item-content">
                                             <div class="notebook-info" onclick="openNotebook(<?php echo $notebook['id']; ?>)" style="cursor: pointer;">
                                                 <i class="fas fa-book text-info me-2"></i>
                                                 <div class="notebook-details">
                                                     <div class="notebook-name"><?php echo htmlspecialchars($notebook['name']); ?></div>
                                                     <div class="notebook-meta">
                                                         <?php echo $notebook['page_count']; ?> page<?php echo $notebook['page_count'] != 1 ? 's' : ''; ?>
                                                         <?php if (!empty($notebook['description'])): ?>
                                                             <span class="text-muted">• <?php echo htmlspecialchars(substr($notebook['description'], 0, 30)) . (strlen($notebook['description']) > 30 ? '...' : ''); ?></span>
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
                                                         <li><a class="dropdown-item" href="notebook.php?id=<?php echo $notebook['id']; ?>">
                                                             <i class="fas fa-eye me-2"></i>Open
                                                         </a></li>
                                                         <li><a class="dropdown-item" href="#" onclick="editNotebook(<?php echo $notebook['id']; ?>, '<?php echo htmlspecialchars($notebook['name']); ?>', '<?php echo htmlspecialchars($notebook['description'] ?? ''); ?>')">
                                                             <i class="fas fa-edit me-2"></i>Edit
                                                         </a></li>
                                                         <li><hr class="dropdown-divider"></li>
                                                         <li><a class="dropdown-item text-danger" href="#" onclick="deleteNotebook(<?php echo $notebook['id']; ?>)">
                                                             <i class="fas fa-trash me-2"></i>Delete
                                                         </a></li>
                                                     </ul>
                                                 </div>
                                             </div>
                                         </div>
                                         <?php if (!empty($notebook['pages'])): ?>
                                             <div class="page-list">
                                                 <?php foreach ($notebook['pages'] as $page): ?>
                                                     <div class="page-item" onclick="openPage(<?php echo $notebook['id']; ?>, <?php echo $page['id']; ?>)" style="cursor: pointer;">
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
                                <h2><i class="fas fa-folder me-2"></i><?php echo htmlspecialchars($folder['name']); ?></h2>
                                <?php if (!empty($folder['description'])): ?>
                                    <p class="text-muted"><?php echo htmlspecialchars($folder['description']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createNotebookModal">
                                    <i class="fas fa-plus me-2"></i>Add Notebook
                                </button>
                            </div>
                        </div>
                    </div>

                                         <?php if (empty($notebooksWithPages)): ?>
                         <div class="text-center py-5">
                             <i class="fas fa-book fa-4x text-muted mb-4"></i>
                             <h3 class="text-muted">No notebooks yet</h3>
                             <p class="text-muted">Create your first notebook to get started!</p>
                             <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#createNotebookModal">
                                 <i class="fas fa-plus me-2"></i>Create First Notebook
                             </button>
                         </div>
                     <?php else: ?>
                         <div class="content-body">
                             <div class="row">
                                 <div class="col-12">
                                     <div class="card">
                                         <div class="card-body">
                                             <h5 class="card-title">Welcome to <?php echo htmlspecialchars($folder['name']); ?></h5>
                                             <p class="card-text">You have <?php echo count($notebooksWithPages); ?> notebook<?php echo count($notebooksWithPages) != 1 ? 's' : ''; ?> in this folder.</p>
                                             <p class="card-text">Select a notebook from the sidebar to start working, or create a new one.</p>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="text-center mt-4">
                                 <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createNotebookModal">
                                     <i class="fas fa-plus me-2"></i>Add Another Notebook
                                 </button>
                             </div>
                         </div>
                     <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Create Notebook Modal -->
    <div class="modal fade" id="createNotebookModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Create New Notebook</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/create_notebook.php" method="POST">
                    <input type="hidden" name="folder_id" value="<?php echo $folder_id; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="notebookName" class="form-label">Notebook Name</label>
                            <input type="text" class="form-control" id="notebookName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="notebookDescription" class="form-label">Description (Optional)</label>
                            <textarea class="form-control" id="notebookDescription" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Notebook</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Notebook Modal -->
    <div class="modal fade" id="editNotebookModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Notebook</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="actions/update_notebook.php" method="POST">
                    <input type="hidden" id="editNotebookId" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="editNotebookName" class="form-label">Notebook Name</label>
                            <input type="text" class="form-control" id="editNotebookName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="editNotebookDescription" class="form-label">Description (Optional)</label>
                            <textarea class="form-control" id="editNotebookDescription" name="description" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Notebook</button>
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
