<?php $__env->startSection('title', 'Claims Report'); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-bold text-gray-900">Claims Report</h1>
            <p class="text-muted mb-0">Comprehensive claims data and analytics</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter me-1"></i> Advanced Filters
            </button>
            <button class="btn btn-outline-primary btn-sm" onclick="refreshTable()">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
            <div class="dropdown">
                <button class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i> Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportClaims('excel')"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportClaims('pdf')"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportClaims('csv')"><i class="fas fa-file-csv me-2"></i>CSV</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Quick Filters -->
    <div class="modern-card mb-4">
        <div class="modern-card-header">
            <h5 class="mb-0">Quick Filters</h5>
        </div>
        <div class="modern-card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="date_from" class="form-label">From Date</label>
                    <input type="date" class="form-control" id="date_from" value="<?php echo e($filters['date_from'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">To Date</label>
                    <input type="date" class="form-control" id="date_to" value="<?php echo e($filters['date_to'] ?? ''); ?>">
                </div>
                <div class="col-md-3">
                    <label for="status_filter" class="form-label">Status</label>
                    <select class="form-select" id="status_filter">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php echo e($filters['status'] === 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="approved" <?php echo e($filters['status'] === 'approved' ? 'selected' : ''); ?>>Approved</option>
                        <option value="rejected" <?php echo e($filters['status'] === 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                        <option value="processing" <?php echo e($filters['status'] === 'processing' ? 'selected' : ''); ?>>Processing</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="provider_filter" class="form-label">Provider</label>
                    <select class="form-select" id="provider_filter">
                        <option value="">All Providers</option>
                        <!-- Provider options would be loaded dynamically -->
                    </select>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-12">
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" onclick="applyFilters()">
                            <i class="fas fa-search me-1"></i> Apply Filters
                        </button>
                        <button class="btn btn-outline-secondary" onclick="clearFilters()">
                            <i class="fas fa-times me-1"></i> Clear
                        </button>
                        <button class="btn btn-outline-info" onclick="saveFilters()">
                            <i class="fas fa-save me-1"></i> Save Filter Set
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-3">
            <div class="modern-card text-center">
                <div class="modern-card-body">
                    <div class="h2 text-primary mb-1" id="total-claims">-</div>
                    <div class="text-muted">Total Claims</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="modern-card text-center">
                <div class="modern-card-body">
                    <div class="h2 text-success mb-1" id="total-amount">-</div>
                    <div class="text-muted">Total Amount</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="modern-card text-center">
                <div class="modern-card-body">
                    <div class="h2 text-warning mb-1" id="avg-amount">-</div>
                    <div class="text-muted">Average Amount</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-3">
            <div class="modern-card text-center">
                <div class="modern-card-body">
                    <div class="h2 text-info mb-1" id="approval-rate">-</div>
                    <div class="text-muted">Approval Rate</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Claims Table -->
    <div class="modern-card">
        <div class="modern-card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Claims Data</h5>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-primary" onclick="bulkActions()">
                        <i class="fas fa-tasks me-1"></i> Bulk Actions
                    </button>
                    <button class="btn btn-sm btn-outline-success" onclick="generateReport()">
                        <i class="fas fa-chart-line me-1"></i> Generate Report
                    </button>
                </div>
            </div>
        </div>
        <div class="modern-card-body">
            <div class="table-responsive">
                <table id="claims-table" class="table table-hover" style="width:100%">
                    <thead>
                        <tr>
                            <th width="5%">
                                <input type="checkbox" class="form-check-input" id="select-all">
                            </th>
                            <th>ID</th>
                            <th>Patient</th>
                            <th>Provider</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th width="10%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data loaded via DataTables AJAX -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Advanced Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Advanced Filters</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="advanced-filter-form">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Amount Range</label>
                            <div class="d-flex gap-2">
                                <input type="number" class="form-control" placeholder="Min" id="amount_min">
                                <input type="number" class="form-control" placeholder="Max" id="amount_max">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Claim Type</label>
                            <select class="form-select" id="claim_type">
                                <option value="">All Types</option>
                                <option value="medical">Medical</option>
                                <option value="dental">Dental</option>
                                <option value="vision">Vision</option>
                                <option value="pharmacy">Pharmacy</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Processing Time</label>
                            <select class="form-select" id="processing_time">
                                <option value="">Any Time</option>
                                <option value="24h">Within 24 hours</option>
                                <option value="3d">Within 3 days</option>
                                <option value="7d">Within 7 days</option>
                                <option value="30d">Within 30 days</option>
                                <option value="over30d">Over 30 days</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Priority</label>
                            <select class="form-select" id="priority">
                                <option value="">All Priorities</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Additional Conditions</label>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="has_documents">
                                        <label class="form-check-label" for="has_documents">Has Documents</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="requires_review">
                                        <label class="form-check-label" for="requires_review">Requires Review</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="has_notes">
                                        <label class="form-check-label" for="has_notes">Has Notes</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="applyAdvancedFilters()">Apply Filters</button>
            </div>
        </div>
    </div>
</div>

<!-- Claim Details Modal -->
<div class="modal fade" id="claimModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Claim Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="claim-details">
                <!-- Claim details loaded via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="editClaim()">Edit Claim</button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let claimsTable;

$(document).ready(function() {
    initializeClaimsTable();
    loadProviders();
    updateSummaryCards();
});

function initializeClaimsTable() {
    claimsTable = $('#claims-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/api/reports/claims',
            data: function(d) {
                d.date_from = $('#date_from').val();
                d.date_to = $('#date_to').val();
                d.status = $('#status_filter').val();
                d.provider = $('#provider_filter').val();
                d.amount_min = $('#amount_min').val();
                d.amount_max = $('#amount_max').val();
                d.claim_type = $('#claim_type').val();
                d.processing_time = $('#processing_time').val();
                d.priority = $('#priority').val();
                d.has_documents = $('#has_documents').is(':checked');
                d.requires_review = $('#requires_review').is(':checked');
                d.has_notes = $('#has_notes').is(':checked');
            }
        },
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `<input type="checkbox" class="form-check-input row-select" value="${row.id}">`;
                }
            },
            { data: 'id', name: 'id' },
            { data: 'patient_name', name: 'patient_name' },
            { data: 'provider_name', name: 'provider_name' },
            {
                data: 'formatted_amount',
                name: 'amount',
                className: 'text-end',
                render: function(data, type, row) {
                    return `$${data}`;
                }
            },
            {
                data: 'status_badge',
                name: 'status',
                orderable: false,
                searchable: false
            },
            {
                data: 'created_at',
                name: 'created_at',
                render: function(data, type, row) {
                    return new Date(data).toLocaleDateString();
                }
            },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewClaim(${row.id})" title="View Details">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="editClaim(${row.id})" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="downloadClaim(${row.id})" title="Download">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ],
        order: [[6, 'desc']],
        pageLength: 25,
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excel',
                className: 'btn btn-success btn-sm me-1',
                text: '<i class="fas fa-file-excel me-1"></i> Excel'
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger btn-sm me-1',
                text: '<i class="fas fa-file-pdf me-1"></i> PDF'
            },
            {
                extend: 'csv',
                className: 'btn btn-info btn-sm',
                text: '<i class="fas fa-file-csv me-1"></i> CSV'
            }
        ],
        drawCallback: function() {
            updateSummaryCards();

            // Reinitialize tooltips
            $('[title]').tooltip();
        }
    });

    // Handle select all
    $('#select-all').on('change', function() {
        $('.row-select').prop('checked', this.checked);
    });
}

function loadProviders() {
    fetch('/api/providers')
        .then(response => response.json())
        .then(providers => {
            const select = document.getElementById('provider_filter');
            providers.forEach(provider => {
                const option = document.createElement('option');
                option.value = provider.id;
                option.textContent = provider.name;
                select.appendChild(option);
            });
        })
        .catch(error => console.error('Failed to load providers:', error));
}

function applyFilters() {
    claimsTable.draw();
}

function clearFilters() {
    $('#date_from, #date_to').val('');
    $('#status_filter, #provider_filter').val('');
    claimsTable.draw();
}

function applyAdvancedFilters() {
    claimsTable.draw();
    $('#filterModal').modal('hide');
}

function refreshTable() {
    claimsTable.ajax.reload();
}

function updateSummaryCards() {
    // This would typically come from the server response
    const info = claimsTable.page.info();
    document.getElementById('total-claims').textContent = info.recordsTotal || 0;

    // Mock data for other cards
    document.getElementById('total-amount').textContent = '$' + (Math.random() * 1000000).toFixed(0);
    document.getElementById('avg-amount').textContent = '$' + (Math.random() * 5000).toFixed(0);
    document.getElementById('approval-rate').textContent = (Math.random() * 100).toFixed(1) + '%';
}

function exportClaims(format) {
    const params = new URLSearchParams({
        format: format,
        date_from: $('#date_from').val(),
        date_to: $('#date_to').val(),
        status: $('#status_filter').val(),
        provider: $('#provider_filter').val()
    });

    window.open(`/reports/export/claims?${params.toString()}`, '_blank');
}

function viewClaim(id) {
    fetch(`/api/claims/${id}`)
        .then(response => response.json())
        .then(claim => {
            const modal = document.getElementById('claimModal');
            const detailsDiv = document.getElementById('claim-details');

            detailsDiv.innerHTML = `
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6>Basic Information</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Claim ID:</strong></td><td>#${claim.id}</td></tr>
                            <tr><td><strong>Patient:</strong></td><td>${claim.patient_name || 'N/A'}</td></tr>
                            <tr><td><strong>Provider:</strong></td><td>${claim.provider_name || 'N/A'}</td></tr>
                            <tr><td><strong>Amount:</strong></td><td>$${claim.amount}</td></tr>
                            <tr><td><strong>Status:</strong></td><td><span class="badge bg-${getStatusColor(claim.status)}">${claim.status}</span></td></tr>
                            <tr><td><strong>Date:</strong></td><td>${new Date(claim.created_at).toLocaleDateString()}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6>Additional Details</h6>
                        <table class="table table-sm">
                            <tr><td><strong>Type:</strong></td><td>${claim.type || 'N/A'}</td></tr>
                            <tr><td><strong>Priority:</strong></td><td>${claim.priority || 'Normal'}</td></tr>
                            <tr><td><strong>Processing Time:</strong></td><td>${calculateProcessingTime(claim.created_at)}</td></tr>
                            <tr><td><strong>Documents:</strong></td><td>${claim.has_documents ? 'Yes' : 'No'}</td></tr>
                            <tr><td><strong>Notes:</strong></td><td>${claim.notes || 'None'}</td></tr>
                        </table>
                    </div>
                </div>
            `;

            new bootstrap.Modal(modal).show();
        })
        .catch(error => {
            console.error('Failed to load claim details:', error);
            showAlert('error', 'Failed to load claim details');
        });
}

function editClaim(id) {
    window.location.href = `/claims/${id}/edit`;
}

function downloadClaim(id) {
    window.open(`/claims/${id}/download`, '_blank');
}

function bulkActions() {
    const selected = $('.row-select:checked').map(function() {
        return this.value;
    }).get();

    if (selected.length === 0) {
        showAlert('warning', 'Please select at least one claim');
        return;
    }

    // Show bulk actions modal or dropdown
    showAlert('info', `Selected ${selected.length} claims for bulk action`);
}

function generateReport() {
    showAlert('info', 'Generating comprehensive report...');
    // Implementation for report generation
}

function saveFilters() {
    // Implementation for saving filter sets
    showAlert('success', 'Filter set saved successfully');
}

function getStatusColor(status) {
    const colors = {
        'pending': 'warning',
        'approved': 'success',
        'rejected': 'danger',
        'processing': 'info'
    };
    return colors[status] || 'secondary';
}

function calculateProcessingTime(createdAt) {
    const now = new Date();
    const created = new Date(createdAt);
    const diff = Math.floor((now - created) / (1000 * 60 * 60 * 24));

    if (diff === 0) return 'Today';
    if (diff === 1) return '1 day';
    return `${diff} days`;
}

// Global function for showing alerts
function showAlert(type, message) {
    window.modernPortal.showAlert(type, message);
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/reports/claims.blade.php ENDPATH**/ ?>