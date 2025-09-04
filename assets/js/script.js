// Main JavaScript file for Notebook App

// Global variables
let currentPageId = null;

// Initialize when document is ready
$(document).ready(function() {
    // Show success/error messages
    showMessages();
    
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

// Show success/error messages
function showMessages() {
    // Check for session messages
    if (typeof sessionMessages !== 'undefined') {
        if (sessionMessages.success) {
            showAlert('success', sessionMessages.success);
        }
        if (sessionMessages.error) {
            showAlert('danger', sessionMessages.error);
        }
    }
}

// Show alert message
function showAlert(type, message) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Insert at the top of the container
    const container = document.querySelector('.container') || document.querySelector('.container-fluid');
    if (container) {
        container.insertAdjacentHTML('afterbegin', alertHtml);
    }
    
    // Auto-dismiss after 5 seconds
    setTimeout(() => {
        const alert = document.querySelector('.alert');
        if (alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }
    }, 5000);
}

// Folder management functions
function editFolder(id, name, description = '') {
    document.getElementById('editFolderId').value = id;
    document.getElementById('editFolderName').value = name;
    document.getElementById('editFolderDescription').value = description;
    
    const modal = new bootstrap.Modal(document.getElementById('editFolderModal'));
    modal.show();
}

function deleteFolder(id) {
    if (confirm('Are you sure you want to delete this folder? This will also delete all notebooks and pages inside it.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'actions/delete_folder.php';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'id';
        input.value = id;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// Notebook management functions
function editNotebook(id, name, description = '') {
    document.getElementById('editNotebookId').value = id;
    document.getElementById('editNotebookName').value = name;
    document.getElementById('editNotebookDescription').value = description;
    
    const modal = new bootstrap.Modal(document.getElementById('editNotebookModal'));
    modal.show();
}

function deleteNotebook(id) {
    if (confirm('Are you sure you want to delete this notebook? This will also delete all pages inside it.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'actions/delete_notebook.php';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'id';
        input.value = id;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// Page management functions
function editPage(id, title) {
    document.getElementById('editPageId').value = id;
    document.getElementById('editPageTitle').value = title;
    
    const modal = new bootstrap.Modal(document.getElementById('editPageModal'));
    modal.show();
}

function deletePage(id) {
    if (confirm('Are you sure you want to delete this page? This will also delete all content blocks inside it.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'actions/delete_page.php';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'id';
        input.value = id;
        
        form.appendChild(input);
        document.body.appendChild(form);
        form.submit();
    }
}

// AJAX helper function
function makeAjaxRequest(url, data, successCallback, errorCallback) {
    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                if (successCallback) successCallback(response);
            } else {
                if (errorCallback) errorCallback(response.error);
                else showAlert('danger', response.error || 'An error occurred');
            }
        },
        error: function(xhr, status, error) {
            const errorMessage = errorCallback ? errorCallback(error) : 'An error occurred while processing your request';
            showAlert('danger', errorMessage);
        }
    });
}

// Utility functions
function showLoading(element) {
    element.classList.add('loading');
}

function hideLoading(element) {
    element.classList.remove('loading');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
}

// Export functions for global access
window.editFolder = editFolder;
window.deleteFolder = deleteFolder;
window.editNotebook = editNotebook;
window.deleteNotebook = deleteNotebook;
window.editPage = editPage;
window.deletePage = deletePage;
window.showAlert = showAlert;
window.makeAjaxRequest = makeAjaxRequest;
