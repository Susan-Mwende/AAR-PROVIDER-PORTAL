<?php $__env->startSection('title', 'Bulk Uploads Management'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">
                <i class="fas fa-upload me-3"></i>Bulk Uploads Management
            </h1>
            <p class="text-muted mb-0 fs-6">Manage and validate your bulk file uploads</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button class="modern-btn modern-btn-outline" onclick="refreshStats()">
                <i class="fas fa-sync-alt me-2"></i> Refresh
            </button>
            <a href="<?php echo e(route('bulk-uploads.create')); ?>" class="modern-btn modern-btn-primary">
                <i class="fas fa-plus me-2"></i> New Upload
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="responsive-grid grid-responsive-xl grid-responsive-lg grid-responsive-md grid-responsive-sm stats-grid-mobile mb-4" id="statsCards">
        <div class="stats-card slide-in-left">
            <div class="stats-card-icon">
                <i class="fas fa-upload"></i>
            </div>
            <div class="stats-card-value" id="totalUploads">-</div>
            <div class="stats-card-label">Total Uploads</div>
            <div class="stats-card-change">
                <i class="fas fa-database"></i> All uploads
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); animation-delay: 0.1s;">
            <div class="stats-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stats-card-value" id="successfulValidations">-</div>
            <div class="stats-card-label">Validated</div>
            <div class="stats-card-change">
                <i class="fas fa-check"></i> Successful
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); animation-delay: 0.2s;">
            <div class="stats-card-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stats-card-value" id="uploadsWithIssues">-</div>
            <div class="stats-card-label">With Issues</div>
            <div class="stats-card-change">
                <i class="fas fa-warning"></i> Needs attention
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); animation-delay: 0.3s;">
            <div class="stats-card-icon">
                <i class="fas fa-spinner fa-spin"></i>
            </div>
            <div class="stats-card-value" id="processingUploads">-</div>
            <div class="stats-card-label">Processing</div>
            <div class="stats-card-change">
                <i class="fas fa-clock"></i> In progress
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="modern-card fade-in">
        <div class="modern-card-header">
            <div class="d-flex align-items-center">
                <i class="fas fa-filter me-3" style="color: var(--aar-dark-blue);"></i>
                <h5 class="mb-0 fw-bold">Smart Filters</h5>
                <span class="modern-badge badge-primary ms-2">Advanced Search</span>
            </div>
        </div>
        <div class="modern-card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-muted">Status</label>
                    <select class="form-select" id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="uploaded">Uploaded</option>
                        <option value="processing">Processing</option>
                        <option value="validated">Validated</option>
                        <option value="has_inconsistencies">Has Issues</option>
                        <option value="validation_failed">Failed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-muted">Date From</label>
                    <input type="date" class="form-control" id="dateFromFilter">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-muted">Date To</label>
                    <input type="date" class="form-control" id="dateToFilter">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold text-muted opacity-0">Actions</label>
                    <div class="d-flex gap-2">
                        <button class="modern-btn modern-btn-primary flex-fill" onclick="applyFilters()">
                            <i class="fas fa-filter me-2"></i>Apply
                        </button>
                        <button class="modern-btn modern-btn-outline flex-fill" onclick="clearFilters()">
                            <i class="fas fa-times me-2"></i>Clear
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bulk Uploads Table -->
    <div class="modern-card fade-in mt-4" style="animation-delay: 0.2s;">
        <div class="modern-card-header">
            <div class="d-flex align-items-center">
                <i class="fas fa-table me-3"></i>
                <h5 class="mb-0 fw-bold">Bulk Uploads Data Table</h5>
                <span class="modern-badge badge-info ms-2">Live Updates</span>
            </div>
        </div>
        <div class="modern-card-body">
            <div class="table-responsive table-responsive-mobile">
                <table id="bulkUploadsTable" class="modern-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Status</th>
                            <th>Files</th>
                            <th class="d-none d-lg-table-cell">Validation</th>
                            <th class="d-none d-md-table-cell">File Counts</th>
                            <th class="d-none d-lg-table-cell">Archive Size</th>
                            <th class="d-none d-md-table-cell">Uploaded</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- DataTable content -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); color: white;">
                <h5 class="modal-title fw-bold" id="deleteModalLabel">
                    <i class="fas fa-trash me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width: 80px; height: 80px; background: rgba(220, 53, 69, 0.1); color: #dc3545;">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Are you sure you want to delete this bulk upload?</h4>
                    <p class="text-muted">This action cannot be undone and will remove all associated files and validation data.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash me-2"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Revalidation Modal -->
<div class="modal fade" id="revalidateModal" tabindex="-1" aria-labelledby="revalidateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white;">
                <h5 class="modal-title fw-bold" id="revalidateModalLabel">
                    <i class="fas fa-sync-alt me-2"></i>Re-validate Upload
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width: 80px; height: 80px; background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h4 class="fw-bold mb-2">Re-run validation for this bulk upload?</h4>
                    <p class="text-muted">This will re-analyze the files and may update the validation results.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-warning" id="confirmRevalidateBtn">
                    <i class="fas fa-sync-alt me-2"></i>Re-validate
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
let table;
let deleteModal, revalidateModal;
let bulkUploadToDelete = null;
let bulkUploadToRevalidate = null;

$(document).ready(function() {
    // Initialize modals
    deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    revalidateModal = new bootstrap.Modal(document.getElementById('revalidateModal'));

    // Initialize DataTable
    initializeDataTable();

    // Load statistics
    loadStatistics();

    // Set up modal event handlers
    $('#confirmDeleteBtn').click(function() {
        if (bulkUploadToDelete) {
            deleteBulkUpload(bulkUploadToDelete);
        }
    });

    $('#confirmRevalidateBtn').click(function() {
        if (bulkUploadToRevalidate) {
            revalidateBulkUpload(bulkUploadToRevalidate);
        }
    });

    // Auto-refresh every 30 seconds for processing uploads
    setInterval(function() {
        if (table) {
            table.ajax.reload(null, false);
        }
    }, 30000);
});

function initializeDataTable() {
    table = $('#bulkUploadsTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: '<?php echo e(route("bulk-uploads.datatable")); ?>',
            data: function(d) {
                d.status = $('#statusFilter').val();
                d.date_from = $('#dateFromFilter').val();
                d.date_to = $('#dateToFilter').val();
            }
        },
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'user_name', name: 'user.name' },
            { data: 'status_badge', name: 'status', orderable: false },
            { data: 'file_summary', name: 'archive_filename', orderable: false },
            { data: 'validation_summary', name: 'validation_summary', orderable: false, responsivePriority: 2 },
            { data: 'file_counts', name: 'total_files_in_archive', orderable: false, responsivePriority: 3 },
            { data: 'archive_size', name: 'archive_size', responsivePriority: 4 },
            { data: 'uploaded_at', name: 'uploaded_at', responsivePriority: 3 },
            { data: 'actions', name: 'actions', orderable: false, searchable: false, responsivePriority: 1 }
        ],
        order: [[7, 'desc']],
        pageLength: 25,
        language: {
            processing: '<div class="d-flex justify-content-center align-items-center py-4"><div class="spinner-border text-primary me-3" role="status"></div><span class="fw-semibold">Loading AAR data...</span></div>',
            emptyTable: '<div class="text-center py-5"><div class="mb-4"><i class="fas fa-inbox fa-3x text-muted mb-3"></i><h5 class="fw-bold mb-2">No bulk uploads found</h5><p class="text-muted">Start by uploading your first bulk file.</p></div></div>',
            zeroRecords: '<div class="text-center py-5"><div class="mb-4"><i class="fas fa-search fa-3x text-muted mb-3"></i><h5 class="fw-bold mb-2">No matching uploads found</h5><p class="text-muted">Try adjusting your search criteria.</p></div></div>'
        },
        drawCallback: function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });
}

function loadStatistics() {
    $.get('<?php echo e(route("bulk-uploads.statistics")); ?>')
        .done(function(data) {
            $('#totalUploads').text(data.total_uploads || 0);
            $('#successfulValidations').text(data.successful_validations || 0);
            $('#uploadsWithIssues').text(data.uploads_with_issues || 0);
            $('#processingUploads').text(data.processing_uploads || 0);
        })
        .fail(function() {
            console.error('Failed to load statistics');
        });
}

function refreshStats() {
    loadStatistics();
    if (table) {
        table.ajax.reload(null, false);
    }
    showToast('Statistics refreshed', 'success');
}

function applyFilters() {
    if (table) {
        table.draw();
    }
    showToast('Filters applied', 'info');
}

function clearFilters() {
    $('#statusFilter').val('');
    $('#dateFromFilter').val('');
    $('#dateToFilter').val('');
    if (table) {
        table.draw();
    }
    showToast('Filters cleared', 'info');
}

function deleteBulkUpload(id) {
    $.ajax({
        url: '<?php echo e(route("bulk-uploads.destroy", ":id")); ?>'.replace(':id', id),
        type: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .done(function(response) {
        deleteModal.hide();
        showToast(response.message, 'success');
        table.ajax.reload(null, false);
        loadStatistics();
    })
    .fail(function(xhr) {
        deleteModal.hide();
        const message = xhr.responseJSON?.message || 'Failed to delete bulk upload';
        showToast(message, 'error');
    });
}

function revalidateBulkUpload(id) {
    $.ajax({
        url: '<?php echo e(route("bulk-uploads.revalidate", ":id")); ?>'.replace(':id', id),
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
    .done(function(response) {
        revalidateModal.hide();
        showToast(response.message, 'success');
        table.ajax.reload(null, false);
        loadStatistics();
    })
    .fail(function(xhr) {
        revalidateModal.hide();
        const message = xhr.responseJSON?.message || 'Failed to revalidate bulk upload';
        showToast(message, 'error');
    });
}

// Global functions called from DataTable action buttons
window.deleteBulkUpload = function(id) {
    bulkUploadToDelete = id;
    deleteModal.show();
};

window.revalidate = function(id) {
    bulkUploadToRevalidate = id;
    revalidateModal.show();
};

function showToast(message, type = 'info') {
    // Create toast element
    const toastId = 'toast-' + Date.now();
    const typeConfig = {
        success: { class: 'bg-success', icon: 'fas fa-check-circle' },
        error: { class: 'bg-danger', icon: 'fas fa-exclamation-circle' },
        info: { class: 'bg-primary', icon: 'fas fa-info-circle' }
    };

    const config = typeConfig[type] || typeConfig.info;

    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white ${config.class} border-0 mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="${config.icon} me-2"></i>${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;

    // Add to toast container
    if (!$('#toastContainer').length) {
        $('body').append('<div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>');
    }
    $('#toastContainer').append(toastHtml);

    // Initialize and show toast
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 5000 });
    toast.show();

    // Remove from DOM after hiding
    toastElement.addEventListener('hidden.bs.toast', function () {
        toastElement.remove();
    });
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MODERNIZED_PROJECT\resources\views/bulk-uploads/index.blade.php ENDPATH**/ ?>