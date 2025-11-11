<?php $__env->startSection('title', 'Custom Report Builder'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">
                <i class="fas fa-chart-bar me-3"></i>Custom Report Builder
            </h1>
            <p class="text-muted mb-0 fs-6">Create customized reports with your preferred data fields</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button class="modern-btn modern-btn-outline" onclick="loadSavedReport()">
                <i class="fas fa-folder-open me-2"></i> Load Saved
            </button>
            <button class="modern-btn modern-btn-success" onclick="saveCurrentReport()">
                <i class="fas fa-save me-2"></i> Save Report
            </button>
        </div>
    </div>

    <div class="row">
        <!-- Report Builder Panel -->
        <div class="col-12 col-lg-8">
            <div class="modern-card fade-in">
                <div class="modern-card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-cogs me-2"></i>Report Configuration
                    </h5>
                </div>
                <div class="modern-card-body">
                    <form id="reportBuilderForm">
                        <?php echo csrf_field(); ?>

                        <!-- Report Basic Info -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="reportName" class="form-label">Report Name</label>
                                <input type="text" class="form-control" id="reportName" name="report_name"
                                       placeholder="Enter report name..." required>
                            </div>
                            <div class="col-md-6">
                                <label for="reportDescription" class="form-label">Description</label>
                                <input type="text" class="form-control" id="reportDescription" name="description"
                                       placeholder="Brief description...">
                            </div>
                        </div>

                        <!-- Column Selection -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <h6 class="mb-0 fw-semibold" style="color: var(--aar-dark-blue);">
                                    <i class="fas fa-columns me-2"></i>Select Columns
                                </h6>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-sm btn-outline-primary me-2" onclick="selectAllColumns()">
                                        Select All
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearAllColumns()">
                                        Clear All
                                    </button>
                                </div>
                            </div>
                            <div class="row">
                                <?php if(isset($availableColumns) && is_array($availableColumns)): ?>
                                    <?php $__currentLoopData = $availableColumns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="col-md-4 col-sm-6 mb-2">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="columns[]"
                                                       value="<?php echo e($column['value'] ?? $column); ?>" id="col_<?php echo e($loop->index); ?>">
                                                <label class="form-check-label" for="col_<?php echo e($loop->index); ?>">
                                                    <?php echo e($column['label'] ?? ucfirst(str_replace('_', ' ', $column))); ?>

                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="columns[]" value="id" id="col_id">
                                            <label class="form-check-label" for="col_id">ID</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="columns[]" value="invoice" id="col_invoice">
                                            <label class="form-check-label" for="col_invoice">Invoice Number</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="columns[]" value="amount" id="col_amount">
                                            <label class="form-check-label" for="col_amount">Amount</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="columns[]" value="status" id="col_status">
                                            <label class="form-check-label" for="col_status">Status</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="columns[]" value="created_at" id="col_created">
                                            <label class="form-check-label" for="col_created">Created Date</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="columns[]" value="updated_at" id="col_updated">
                                            <label class="form-check-label" for="col_updated">Updated Date</label>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <h6 class="mb-0 fw-semibold" style="color: var(--aar-dark-blue);">
                                    <i class="fas fa-filter me-2"></i>Filters
                                </h6>
                                <div class="ms-auto">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addFilter()">
                                        <i class="fas fa-plus me-1"></i> Add Filter
                                    </button>
                                </div>
                            </div>
                            <div id="filtersContainer">
                                <div class="filter-row row mb-2">
                                    <div class="col-md-3">
                                        <select class="form-select form-select-sm" name="filters[0][field]">
                                            <option value="">Select Field</option>
                                            <option value="status">Status</option>
                                            <option value="amount">Amount</option>
                                            <option value="created_at">Created Date</option>
                                            <option value="invoice">Invoice</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <select class="form-select form-select-sm" name="filters[0][operator]">
                                            <option value="equals">Equals</option>
                                            <option value="contains">Contains</option>
                                            <option value="greater_than">Greater Than</option>
                                            <option value="less_than">Less Than</option>
                                            <option value="between">Between</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control form-control-sm"
                                               name="filters[0][value]" placeholder="Value...">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control form-control-sm"
                                               name="filters[0][value2]" placeholder="To value..." style="display: none;">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFilter(this)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Date Range -->
                        <div class="mb-4">
                            <h6 class="mb-3 fw-semibold" style="color: var(--aar-dark-blue);">
                                <i class="fas fa-calendar me-2"></i>Date Range
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="start_date" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="start_date" name="date_range[start]">
                                </div>
                                <div class="col-md-6">
                                    <label for="end_date" class="form-label">End Date</label>
                                    <input type="date" class="form-control" id="end_date" name="date_range[end]">
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex flex-column flex-md-row gap-2 justify-content-md-end">
                            <button type="button" class="modern-btn modern-btn-outline" onclick="resetForm()">
                                <i class="fas fa-undo me-2"></i> Reset
                            </button>
                            <button type="button" class="modern-btn modern-btn-secondary" onclick="previewReport()">
                                <i class="fas fa-eye me-2"></i> Preview
                            </button>
                            <button type="submit" class="modern-btn modern-btn-primary">
                                <i class="fas fa-play me-2"></i> Generate Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Saved Reports Panel -->
        <div class="col-12 col-lg-4">
            <div class="modern-card fade-in" style="animation-delay: 0.1s;">
                <div class="modern-card-header">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-bookmark me-2"></i>Saved Reports
                    </h6>
                </div>
                <div class="modern-card-body">
                    <?php if(isset($savedReports) && $savedReports->count() > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php $__currentLoopData = $savedReports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $report): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?php echo e($report->name); ?></h6>
                                        <small class="text-muted"><?php echo e($report->created_at->format('M d, Y')); ?></small>
                                    </div>
                                    <div class="btn-group-vertical btn-group-sm">
                                        <button class="btn btn-outline-primary btn-sm" onclick="loadReport(<?php echo e($report->id); ?>)">
                                            <i class="fas fa-upload"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm" onclick="deleteReport(<?php echo e($report->id); ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-bookmark fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No saved reports yet</p>
                            <small class="text-muted">Create and save reports for quick access</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Export Options -->
            <div class="modern-card fade-in mt-4" style="animation-delay: 0.2s;">
                <div class="modern-card-header">
                    <h6 class="mb-0 fw-bold">
                        <i class="fas fa-download me-2"></i>Export Options
                    </h6>
                </div>
                <div class="modern-card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-danger btn-sm" onclick="exportReport('pdf')">
                            <i class="fas fa-file-pdf me-2"></i>Export as PDF
                        </button>
                        <button class="btn btn-outline-success btn-sm" onclick="exportReport('excel')">
                            <i class="fas fa-file-excel me-2"></i>Export as Excel
                        </button>
                        <button class="btn btn-outline-info btn-sm" onclick="exportReport('csv')">
                            <i class="fas fa-file-csv me-2"></i>Export as CSV
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Preview Modal -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--aar-dark-blue) 0%, var(--aar-light-blue) 100%); color: white;">
                    <h5 class="modal-title fw-bold" id="previewModalLabel">
                        <i class="fas fa-eye me-2"></i>Report Preview
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="previewContent">
                    <div class="d-flex justify-content-center align-items-center py-5">
                        <div class="text-center">
                            <div class="spinner-border text-primary mb-3" role="status"></div>
                            <p class="text-muted">Loading preview...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="modern-btn modern-btn-primary" onclick="confirmGenerate()">
                        <i class="fas fa-play me-2"></i>Generate Report
                    </button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let filterIndex = 1;

// Add new filter row
function addFilter() {
    const container = document.getElementById('filtersContainer');
    const newRow = document.createElement('div');
    newRow.className = 'filter-row row mb-2';
    newRow.innerHTML = `
        <div class="col-md-3">
            <select class="form-select form-select-sm" name="filters[${filterIndex}][field]">
                <option value="">Select Field</option>
                <option value="status">Status</option>
                <option value="amount">Amount</option>
                <option value="created_at">Created Date</option>
                <option value="invoice">Invoice</option>
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select form-select-sm" name="filters[${filterIndex}][operator]">
                <option value="equals">Equals</option>
                <option value="contains">Contains</option>
                <option value="greater_than">Greater Than</option>
                <option value="less_than">Less Than</option>
                <option value="between">Between</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control form-control-sm" name="filters[${filterIndex}][value]" placeholder="Value...">
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control form-control-sm" name="filters[${filterIndex}][value2]" placeholder="To value..." style="display: none;">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeFilter(this)">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    container.appendChild(newRow);
    filterIndex++;
}

// Remove filter row
function removeFilter(button) {
    button.closest('.filter-row').remove();
}

// Select all columns
function selectAllColumns() {
    document.querySelectorAll('input[name="columns[]"]').forEach(checkbox => {
        checkbox.checked = true;
    });
}

// Clear all columns
function clearAllColumns() {
    document.querySelectorAll('input[name="columns[]"]').forEach(checkbox => {
        checkbox.checked = false;
    });
}

// Reset form
function resetForm() {
    document.getElementById('reportBuilderForm').reset();
    clearAllColumns();
}

// Preview report
function previewReport() {
    const formData = new FormData(document.getElementById('reportBuilderForm'));

    // Show loading state
    document.getElementById('previewContent').innerHTML = `
        <div class="d-flex justify-content-center align-items-center py-5">
            <div class="text-center">
                <div class="spinner-border text-primary mb-3" role="status"></div>
                <p class="text-muted">Generating preview...</p>
            </div>
        </div>
    `;

    new bootstrap.Modal(document.getElementById('previewModal')).show();

    fetch('<?php echo e(route("reports.custom")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('previewContent').innerHTML = data.preview || `
            <div class="text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                <h5>Preview Not Available</h5>
                <p class="text-muted">Unable to generate preview for this configuration.</p>
            </div>
        `;
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('previewContent').innerHTML = `
            <div class="text-center py-5">
                <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                <h5>Error Generating Preview</h5>
                <p class="text-muted">There was an error generating the preview. Please try again.</p>
            </div>
        `;
    });
}

// Generate report
document.getElementById('reportBuilderForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    // Show loading button state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Generating...';
    submitBtn.disabled = true;

    fetch('<?php echo e(route("reports.custom")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Report generated successfully!', 'success');
            // Handle successful report generation
        } else {
            showToast('Error generating report: ' + (data.message || 'Unknown error'), 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error generating report', 'error');
    })
    .finally(() => {
        // Restore button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
});

// Export functions
function exportReport(format) {
    const formData = new FormData(document.getElementById('reportBuilderForm'));
    formData.append('export_format', format);

    showToast(`Preparing ${format.toUpperCase()} export...`, 'info');

    fetch('<?php echo e(route("reports.custom")); ?>', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: formData
    })
    .then(response => response.blob())
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `custom_report.${format}`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        showToast(`Report exported as ${format.toUpperCase()} successfully!`, 'success');
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error exporting report', 'error');
    });
}

// Save and load functions (placeholder)
function saveCurrentReport() {
    const reportName = document.getElementById('reportName').value;
    if (!reportName) {
        showToast('Please enter a report name', 'error');
        return;
    }
    showToast('Save functionality will be implemented', 'info');
}

function loadSavedReport() {
    showToast('Load functionality will be implemented', 'info');
}

function loadReport(id) {
    showToast('Loading report ' + id, 'info');
}

function deleteReport(id) {
    if (confirm('Are you sure you want to delete this report?')) {
        showToast('Deleting report ' + id, 'success');
    }
}

// Toast notification function
function showToast(message, type = 'info') {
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
    if (!document.getElementById('toastContainer')) {
        document.body.insertAdjacentHTML('beforeend', '<div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>');
    }
    document.getElementById('toastContainer').insertAdjacentHTML('beforeend', toastHtml);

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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/reports/custom-builder.blade.php ENDPATH**/ ?>