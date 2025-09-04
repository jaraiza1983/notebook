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
$page_id = $_GET['id'] ?? 0;

// Get page details
$page = getPage($page_id, $user_id);
if (!$page) {
    header('Location: index.php');
    exit();
}

// Get notebook and folder details for breadcrumb
$notebook = getNotebook($page['notebook_id'], $user_id);
$folder = getFolder($notebook['folder_id'], $user_id);
$content_blocks = getContentBlocks($page_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page['title']); ?> - Notebook App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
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
                <a class="nav-link" href="notebook.php?id=<?php echo $notebook['id']; ?>">
                    <i class="fas fa-book me-1"></i><?php echo htmlspecialchars($notebook['name']); ?>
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
                                    <div class="notebook-item <?php echo ($nb['id'] == $notebook['id']) ? 'active' : ''; ?>" data-notebook-id="<?php echo $nb['id']; ?>">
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
                                                <?php foreach ($nb['pages'] as $p): ?>
                                                    <div class="page-item <?php echo ($p['id'] == $page_id) ? 'active' : ''; ?>" onclick="openPage(<?php echo $nb['id']; ?>, <?php echo $p['id']; ?>)" style="cursor: pointer;">
                                                        <div class="page-item-content">
                                                            <i class="fas fa-file-alt text-secondary me-2"></i>
                                                            <span class="page-title"><?php echo htmlspecialchars($p['title']); ?></span>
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
                        <h2><i class="fas fa-file-alt me-2"></i><?php echo htmlspecialchars($page['title']); ?></h2>
                        <p class="text-muted">Last updated: <?php echo formatDate($page['updated_at']); ?></p>
                    </div>

                    <div class="content-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h5>Page Content</h5>
                                <p class="text-muted">Edit and manage your page content</p>
                            </div>
                            <div class="btn-group" role="group">
                                <button class="btn btn-success" onclick="saveAllContent()">
                                    <i class="fas fa-save me-1"></i>Save All
                                </button>
                                <button class="btn btn-primary" onclick="addTextBlock()">
                                    <i class="fas fa-plus me-1"></i>Add Text
                                </button>
                                <button class="btn btn-info" onclick="addImageBlock()">
                                    <i class="fas fa-image me-1"></i>Add Image
                                </button>
                            </div>
                        </div>

                        <div id="contentBlocks" class="content-blocks">
                            <?php if (empty($content_blocks)): ?>
                                <div class="text-center py-5">
                                    <i class="fas fa-edit fa-3x text-muted mb-3"></i>
                                    <h3 class="text-muted">No content yet</h3>
                                    <p class="text-muted">Add your first content block to get started!</p>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-primary" onclick="addTextBlock()">
                                            <i class="fas fa-plus me-1"></i>Add Text Block
                                        </button>
                                        <button class="btn btn-info" onclick="addImageBlock()">
                                            <i class="fas fa-image me-1"></i>Add Image Block
                                        </button>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php foreach ($content_blocks as $block): ?>
                                    <div class="content-block mb-4" data-block-id="<?php echo $block['id']; ?>" data-block-type="<?php echo $block['type']; ?>">
                                        <div class="card">
                                            <div class="card-header d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="badge bg-<?php echo $block['type'] == 'text' ? 'primary' : 'info'; ?>">
                                                        <i class="fas fa-<?php echo $block['type'] == 'text' ? 'font' : 'image'; ?> me-1"></i>
                                                        <?php echo ucfirst($block['type']); ?> Block
                                                    </span>
                                                    <div class="mt-1">
                                                        <small class="text-muted">
                                                            <i class="fas fa-user-plus me-1"></i>Created by: <?php echo htmlspecialchars($block['created_by_username'] ?? 'Unknown'); ?>
                                                            <?php if ($block['created_by'] != $block['updated_by']): ?>
                                                                <br><i class="fas fa-user-edit me-1"></i>Updated by: <?php echo htmlspecialchars($block['updated_by_username'] ?? 'Unknown'); ?>
                                                            <?php endif; ?>
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="btn-group" role="group">
                                                    <?php if ($block['type'] == 'text'): ?>
                                                        <button class="btn btn-sm btn-outline-primary btn-edit-text" onclick="toggleTextBlockEdit(<?php echo $block['id']; ?>)" title="Edit Text">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-success btn-save-text" onclick="saveTextBlockAndView(<?php echo $block['id']; ?>)" title="Save & View" style="display: none;">
                                                            <i class="fas fa-save"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <button class="btn btn-sm btn-outline-secondary" onclick="moveBlock(<?php echo $block['id']; ?>, 'up')" title="Move Up">
                                                        <i class="fas fa-arrow-up"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-secondary" onclick="moveBlock(<?php echo $block['id']; ?>, 'down')" title="Move Down">
                                                        <i class="fas fa-arrow-down"></i>
                                                    </button>
                                                    <?php if ($block['type'] == 'text'): ?>
                                                        <button class="btn btn-sm btn-outline-info" onclick="insertTextBlockAbove(<?php echo $block['id']; ?>)" title="Insert Text Above">
                                                            <i class="fas fa-arrow-up"></i><i class="fas fa-plus" style="font-size: 0.7em; margin-left: -3px;"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-info" onclick="insertTextBlockBelow(<?php echo $block['id']; ?>)" title="Insert Text Below">
                                                            <i class="fas fa-arrow-down"></i><i class="fas fa-plus" style="font-size: 0.7em; margin-left: -3px;"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteBlock(<?php echo $block['id']; ?>)" title="Delete Block">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                <?php if ($block['type'] == 'text'): ?>
                                                    <div class="text-editor" id="text-editor-<?php echo $block['id']; ?>" style="display: none;">
                                                        <?php echo $block['content']; ?>
                                                    </div>
                                                    <div class="text-view-mode" id="text-view-<?php echo $block['id']; ?>">
                                                        <?php echo $block['content']; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="image-block">
                                                        <img src="<?php echo htmlspecialchars($block['content']); ?>" class="img-fluid rounded" alt="Page Image">
                                                        <div class="mt-2">
                                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($block['content']); ?>" 
                                                                   onchange="updateImageUrl(<?php echo $block['id']; ?>, this.value)" 
                                                                   placeholder="Enter image URL">
                                                        </div>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Image URL Modal -->
    <div class="modal fade" id="addImageModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="imageUrl" class="form-label">Image URL</label>
                        <input type="url" class="form-control" id="imageUrl" placeholder="https://example.com/image.jpg">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Preview</label>
                        <div id="imagePreview" class="text-center">
                            <p class="text-muted">Enter a URL to see preview</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="confirmAddImage()">Add Image</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.js"></script>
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
    <script src="assets/js/page-editor.js"></script>
</body>
</html>
