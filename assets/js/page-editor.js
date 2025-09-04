// Page Editor JavaScript for content block management

let textEditors = {};

// Initialize when document is ready
$(document).ready(function() {
    // Get current page ID from URL if not already set
    if (!currentPageId) {
        const urlParams = new URLSearchParams(window.location.search);
        currentPageId = urlParams.get('id');
    }
    
    // Initialize existing text editors
    initializeTextEditors();
    
    // Initialize image URL preview
    initializeImagePreview();
});

// Initialize Summernote text editors
function initializeTextEditors() {
    $('.text-editor').each(function() {
        const editorId = $(this).attr('id');
        const blockId = editorId.replace('text-editor-', '');
        
        // Check if view mode already exists (from PHP rendering)
        const existingViewMode = $(`#text-view-${blockId}`);
        
        if (existingViewMode.length === 0) {
            // Create view mode display if it doesn't exist
            const originalContent = $(this).html();
            const viewModeHtml = `
                <div class="text-view-mode" id="text-view-${blockId}">
                    ${originalContent}
                </div>
            `;
            $(this).after(viewModeHtml);
        }
        
        // Store the original content for later initialization
        textEditors[blockId] = {
            element: $(this),
            initialized: false,
            content: $(this).html()
        };
        
        // Show view mode by default
        $(`#text-view-${blockId}`).show();
    });
}

// Initialize image URL preview
function initializeImagePreview() {
    $('#imageUrl').on('input', function() {
        const url = $(this).val();
        const preview = $('#imagePreview');
        
        if (url && isValidUrl(url)) {
            preview.html(`<img src="${url}" class="img-fluid rounded" style="max-height: 200px;" alt="Preview">`);
        } else {
            preview.html('<p class="text-muted">Enter a valid URL to see preview</p>');
        }
    });
}

// Add text block
function addTextBlock() {
    if (!currentPageId) {
        showAlert('danger', 'Page ID not found');
        return;
    }
    
    const data = {
        action: 'create',
        page_id: currentPageId,
        type: 'text',
        content: '<p>Start typing your content here...</p>'
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        const blockHtml = createTextBlockHtml(response.block_id, data.content);
        appendContentBlock(blockHtml);
        initializeNewTextEditor(response.block_id);
        showAlert('success', 'Text block added successfully');
    });
}

// Add image block
function addImageBlock() {
    const modal = new bootstrap.Modal(document.getElementById('addImageModal'));
    modal.show();
}

// Confirm add image
function confirmAddImage() {
    const imageUrl = $('#imageUrl').val();
    
    if (!imageUrl) {
        showAlert('danger', 'Please enter an image URL');
        return;
    }
    
    if (!isValidUrl(imageUrl)) {
        showAlert('danger', 'Please enter a valid image URL');
        return;
    }
    
    if (!currentPageId) {
        showAlert('danger', 'Page ID not found');
        return;
    }
    
    const data = {
        action: 'create',
        page_id: currentPageId,
        type: 'image',
        content: imageUrl
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        const blockHtml = createImageBlockHtml(response.block_id, imageUrl);
        appendContentBlock(blockHtml);
        
        // Close modal and reset
        const modal = bootstrap.Modal.getInstance(document.getElementById('addImageModal'));
        modal.hide();
        $('#imageUrl').val('');
        $('#imagePreview').html('<p class="text-muted">Enter a URL to see preview</p>');
        
        showAlert('success', 'Image block added successfully');
    });
}

// Save text block content
function saveTextBlock(blockId, content) {
    const data = {
        action: 'update',
        block_id: blockId,
        content: content
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        // Content saved successfully
    }, function(error) {
        showAlert('danger', 'Failed to save content: ' + error);
    });
}

// Update image URL
function updateImageUrl(blockId, url) {
    if (!isValidUrl(url)) {
        showAlert('danger', 'Please enter a valid image URL');
        return;
    }
    
    const data = {
        action: 'update',
        block_id: blockId,
        content: url
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        // Update the image display
        const imageElement = $(`.content-block[data-block-id="${blockId}"] img`);
        imageElement.attr('src', url);
        showAlert('success', 'Image updated successfully');
    });
}

// Delete content block
function deleteBlock(blockId) {
    if (!confirm('Are you sure you want to delete this content block?')) {
        return;
    }
    
    const data = {
        action: 'delete',
        block_id: blockId
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        $(`.content-block[data-block-id="${blockId}"]`).remove();
        showAlert('success', 'Content block deleted successfully');
    });
}

// Move content block
function moveBlock(blockId, direction) {
    const blockElement = $(`.content-block[data-block-id="${blockId}"]`);
    const blocks = $('.content-block');
    const currentIndex = blocks.index(blockElement);
    
    if (direction === 'up' && currentIndex > 0) {
        blockElement.insertBefore(blocks.eq(currentIndex - 1));
    } else if (direction === 'down' && currentIndex < blocks.length - 1) {
        blockElement.insertAfter(blocks.eq(currentIndex + 1));
    }
    
    // Update positions in database
    updateBlockPositions();
}

// Update block positions in database
function updateBlockPositions() {
    const blockOrder = [];
    $('.content-block').each(function(index) {
        const blockId = $(this).data('block-id');
        blockOrder.push(blockId);
    });
    
    const data = {
        action: 'reorder',
        page_id: currentPageId,
        block_order: JSON.stringify(blockOrder)
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        // Positions updated successfully
    });
}

// Save all content
function saveAllContent() {
    // Trigger save for all initialized text editors
    Object.keys(textEditors).forEach(function(blockId) {
        if (textEditors[blockId].initialized) {
            const content = textEditors[blockId].element.summernote('code');
            saveTextBlock(blockId, content);
        }
    });
    
    showAlert('success', 'All content saved successfully');
}

// Create text block HTML
function createTextBlockHtml(blockId, content) {
    return `
        <div class="content-block mb-4" data-block-id="${blockId}" data-block-type="text">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-primary">
                            <i class="fas fa-font me-1"></i>Text Block
                        </span>
                        <div class="mt-1">
                            <small class="text-muted">
                                <i class="fas fa-user-plus me-1"></i>Created by: You
                            </small>
                        </div>
                    </div>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-primary btn-edit-text" onclick="toggleTextBlockEdit(${blockId})" title="Edit Text">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-success btn-save-text" onclick="saveTextBlockAndView(${blockId})" title="Save & View" style="display: none;">
                            <i class="fas fa-save"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="moveBlock(${blockId}, 'up')" title="Move Up">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="moveBlock(${blockId}, 'down')" title="Move Down">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-info" onclick="insertTextBlockAbove(${blockId})" title="Insert Text Above">
                            <i class="fas fa-arrow-up"></i><i class="fas fa-plus" style="font-size: 0.7em; margin-left: -3px;"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-info" onclick="insertTextBlockBelow(${blockId})" title="Insert Text Below">
                            <i class="fas fa-arrow-down"></i><i class="fas fa-plus" style="font-size: 0.7em; margin-left: -3px;"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteBlock(${blockId})" title="Delete Block">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="text-editor" id="text-editor-${blockId}" style="display: none;">
                        ${content}
                    </div>
                    <div class="text-view-mode" id="text-view-${blockId}">
                        ${content}
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Create image block HTML
function createImageBlockHtml(blockId, imageUrl) {
    return `
        <div class="content-block mb-4" data-block-id="${blockId}" data-block-type="image">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <span class="badge bg-info">
                            <i class="fas fa-image me-1"></i>Image Block
                        </span>
                        <div class="mt-1">
                            <small class="text-muted">
                                <i class="fas fa-user-plus me-1"></i>Created by: You
                            </small>
                        </div>
                    </div>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-secondary" onclick="moveBlock(${blockId}, 'up')" title="Move Up">
                            <i class="fas fa-arrow-up"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="moveBlock(${blockId}, 'down')" title="Move Down">
                            <i class="fas fa-arrow-down"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="deleteBlock(${blockId})" title="Delete Block">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="image-block">
                        <img src="${imageUrl}" class="img-fluid rounded" alt="Page Image">
                        <div class="mt-2">
                            <input type="text" class="form-control" value="${imageUrl}" 
                                   onchange="updateImageUrl(${blockId}, this.value)" 
                                   placeholder="Enter image URL">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `;
}

// Append content block to the container
function appendContentBlock(html) {
    const container = $('#contentBlocks');
    
    // Remove empty state if it exists
    container.find('.text-center.py-5').remove();
    
    // Append new block
    container.append(html);
}

// Initialize new text editor
function initializeNewTextEditor(blockId) {
    const editorElement = $(`#text-editor-${blockId}`);
    const viewElement = $(`#text-view-${blockId}`);
    
    // Store the editor reference for later initialization
    textEditors[blockId] = {
        element: editorElement,
        initialized: false,
        content: editorElement.html()
    };
    
    // Show view mode by default
    viewElement.show();
}

// Utility function to validate URL
function isValidUrl(string) {
    try {
        new URL(string);
        return true;
    } catch (_) {
        return false;
    }
}

// Function to properly hide Summernote editor
function hideSummernoteEditor(editorElement) {
    // Hide the main editor element
    editorElement.hide();
    
    // Hide all Summernote components
    const noteEditor = editorElement.find('.note-editor');
    const noteToolbar = editorElement.find('.note-toolbar');
    const noteStatusbar = editorElement.find('.note-status-output');
    const noteFrame = editorElement.find('.note-frame');
    const noteResizebar = editorElement.find('.note-resizebar');
    
    // Hide all Summernote components
    [noteEditor, noteToolbar, noteStatusbar, noteFrame, noteResizebar].forEach(component => {
        if (component.length > 0) {
            component.hide();
        }
    });
    
    // Also hide any Summernote components that might be outside the editor element
    const blockId = editorElement.attr('id').replace('text-editor-', '');
    const blockElement = $(`.content-block[data-block-id="${blockId}"]`);
    
    // Hide any Summernote components within the entire block
    blockElement.find('.note-editor, .note-toolbar, .note-status-output, .note-frame, .note-resizebar').hide();
}

// Function to completely destroy Summernote editor
function destroySummernoteEditor(blockId) {
    const editorElement = $(`#text-editor-${blockId}`);
    
    if (textEditors[blockId] && textEditors[blockId].initialized) {
        try {
            editorElement.summernote('destroy');
        } catch (e) {
            console.log('Summernote already destroyed or not initialized');
        }
        textEditors[blockId].initialized = false;
    }
    
    // Hide the editor element
    editorElement.hide();
    
    // Remove any remaining Summernote components
    const blockElement = $(`.content-block[data-block-id="${blockId}"]`);
    blockElement.find('.note-editor, .note-toolbar, .note-status-output, .note-frame, .note-resizebar').remove();
}

// Toggle text block between view and edit modes
function toggleTextBlockEdit(blockId) {
    const editorElement = $(`#text-editor-${blockId}`);
    const viewElement = $(`#text-view-${blockId}`);
    const editButton = $(`.content-block[data-block-id="${blockId}"] .btn-edit-text`);
    const saveButton = $(`.content-block[data-block-id="${blockId}"] .btn-save-text`);
    
    // Check if editor is already initialized
    if (textEditors[blockId] && textEditors[blockId].initialized) {
        // Check if view mode is currently visible
        if (viewElement.is(':visible')) {
            // Switch to edit mode
            viewElement.hide();
            editorElement.show();
            editButton.hide();
            saveButton.show();
            
            // Force Summernote to refresh and show properly
            setTimeout(() => {
                editorElement.summernote('focus');
            }, 100);
        } else {
            // Switch to view mode
            const content = editorElement.summernote('code');
            viewElement.html(content);
            
            // Destroy Summernote editor completely
            destroySummernoteEditor(blockId);
            
            viewElement.show();
            editButton.show();
            saveButton.hide();
        }
    } else {
        // Initialize Summernote for the first time
        editorElement.summernote({
            height: 200,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'italic', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['height', ['height']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'codeview']]
            ],
            callbacks: {
                onChange: function(contents, $editable) {
                    // Auto-save content
                    saveTextBlock(blockId, contents);
                }
            }
        });
        
        // Mark as initialized
        textEditors[blockId] = {
            element: editorElement,
            initialized: true
        };
        
        // Switch to edit mode
        viewElement.hide();
        editButton.hide();
        saveButton.show();
        editorElement.summernote('focus');
    }
}

// Save text block and switch to view mode
function saveTextBlockAndView(blockId) {
    const editorElement = $(`#text-editor-${blockId}`);
    const viewElement = $(`#text-view-${blockId}`);
    const editButton = $(`.content-block[data-block-id="${blockId}"] .btn-edit-text`);
    const saveButton = $(`.content-block[data-block-id="${blockId}"] .btn-save-text`);
    
    // Get content from editor
    const content = editorElement.summernote('code');
    
    // Save the content
    saveTextBlock(blockId, content);
    
    // Update view mode with new content
    viewElement.html(content);
    
    // Destroy Summernote editor completely
    destroySummernoteEditor(blockId);
    
    // Show view mode
    viewElement.show();
    
    // Update button states
    editButton.show();
    saveButton.hide();
}

// Insert text block above current block
function insertTextBlockAbove(blockId) {
    if (!currentPageId) {
        showAlert('danger', 'Page ID not found');
        return;
    }
    
    const data = {
        action: 'create',
        page_id: currentPageId,
        type: 'text',
        content: '<p>Start typing your content here...</p>'
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        const blockHtml = createTextBlockHtml(response.block_id, data.content);
        const currentBlock = $(`.content-block[data-block-id="${blockId}"]`);
        
        // Insert the new block before the current block
        currentBlock.before(blockHtml);
        
        // Initialize the new text editor
        initializeNewTextEditor(response.block_id);
        
        // Update block positions in database
        updateBlockPositions();
        
        showAlert('success', 'Text block inserted above successfully');
    });
}

// Insert text block below current block
function insertTextBlockBelow(blockId) {
    if (!currentPageId) {
        showAlert('danger', 'Page ID not found');
        return;
    }
    
    const data = {
        action: 'create',
        page_id: currentPageId,
        type: 'text',
        content: '<p>Start typing your content here...</p>'
    };
    
    makeAjaxRequest('api/content_blocks.php', data, function(response) {
        const blockHtml = createTextBlockHtml(response.block_id, data.content);
        const currentBlock = $(`.content-block[data-block-id="${blockId}"]`);
        
        // Insert the new block after the current block
        currentBlock.after(blockHtml);
        
        // Initialize the new text editor
        initializeNewTextEditor(response.block_id);
        
        // Update block positions in database
        updateBlockPositions();
        
        showAlert('success', 'Text block inserted below successfully');
    });
}

// Export functions for global access
window.addTextBlock = addTextBlock;
window.addImageBlock = addImageBlock;
window.confirmAddImage = confirmAddImage;
window.updateImageUrl = updateImageUrl;
window.deleteBlock = deleteBlock;
window.moveBlock = moveBlock;
window.saveAllContent = saveAllContent;
window.toggleTextBlockEdit = toggleTextBlockEdit;
window.saveTextBlockAndView = saveTextBlockAndView;
window.insertTextBlockAbove = insertTextBlockAbove;
window.insertTextBlockBelow = insertTextBlockBelow;
window.hideSummernoteEditor = hideSummernoteEditor;
window.destroySummernoteEditor = destroySummernoteEditor;
