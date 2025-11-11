@extends('layouts.app')

@section('title', 'Bulk Upload Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Page Header -->
            <div class="modern-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title mb-0">
                            <i class="fas fa-file-alt me-2"></i>
                            Bulk Upload Details
                        </h1>
                        <p class="text-muted mb-0">Upload ID: {{ $bulkUpload->id }} | Uploaded: {{ $bulkUpload->uploaded_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        @if($bulkUpload->isValidationComplete())
                            <button class="btn btn-outline-warning" onclick="revalidateUpload({{ $bulkUpload->id }})">
                                <i class="fas fa-sync-alt"></i>
                                Re-validate
                            </button>
                        @endif
                        <a href="{{ route('bulk-uploads.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Uploads
                        </a>
                    </div>
                </div>
            </div>

            <!-- Upload Summary -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="modern-card modern-stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-{{ $bulkUpload->status === 'validated' ? 'success' : ($bulkUpload->status === 'has_inconsistencies' ? 'warning' : 'info') }}">
                                    <i class="fas fa-{{ $bulkUpload->status === 'validated' ? 'check-circle' : ($bulkUpload->status === 'has_inconsistencies' ? 'exclamation-triangle' : 'clock') }}"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="stats-number">{{ $bulkUpload->status_label }}</div>
                                    <div class="stats-label">Status</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="modern-card modern-stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-primary">
                                    <i class="fas fa-file-archive"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="stats-number">{{ $bulkUpload->total_files_in_archive ?? 0 }}</div>
                                    <div class="stats-label">Files in Archive</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="modern-card modern-stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-success">
                                    <i class="fas fa-file-excel"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="stats-number">{{ $bulkUpload->total_rows_in_excel ?? 0 }}</div>
                                    <div class="stats-label">Excel Rows</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="modern-card modern-stats-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stats-icon bg-info">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="stats-number">{{ number_format($bulkUpload->success_rate, 1) }}%</div>
                                    <div class="stats-label">Match Rate</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Downloads -->
            <div class="modern-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-download me-2"></i>
                        Download Files
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="file-download-card">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-archive fa-2x text-primary me-3"></i>
                                        <div>
                                            <h6 class="mb-1">{{ $bulkUpload->archive_filename }}</h6>
                                            <small class="text-muted">{{ $bulkUpload->formatted_archive_size }}</small>
                                        </div>
                                    </div>
                                    @if($bulkUpload->archiveExists())
                                        <a href="{{ $bulkUpload->archive_download_url }}" class="btn btn-primary">
                                            <i class="fas fa-download"></i>
                                            Download
                                        </a>
                                    @else
                                        <span class="badge bg-danger">File Not Found</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="file-download-card">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-file-excel fa-2x text-success me-3"></i>
                                        <div>
                                            <h6 class="mb-1">{{ $bulkUpload->excel_filename }}</h6>
                                            <small class="text-muted">{{ $bulkUpload->formatted_excel_size }}</small>
                                        </div>
                                    </div>
                                    @if($bulkUpload->excelExists())
                                        <a href="{{ $bulkUpload->excel_download_url }}" class="btn btn-success">
                                            <i class="fas fa-download"></i>
                                            Download
                                        </a>
                                    @else
                                        <span class="badge bg-danger">File Not Found</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($bulkUpload->validation)
                <!-- Validation Results -->
                <div class="modern-card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-clipboard-check me-2"></i>
                            Validation Results
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <div class="validation-metric">
                                    <div class="metric-value text-{{ $bulkUpload->validation->critical_issues_count > 0 ? 'danger' : 'success' }}">
                                        {{ $bulkUpload->validation->critical_issues_count }}
                                    </div>
                                    <div class="metric-label">Critical Issues</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="validation-metric">
                                    <div class="metric-value text-{{ $bulkUpload->validation->warning_issues_count > 0 ? 'warning' : 'success' }}">
                                        {{ $bulkUpload->validation->warning_issues_count }}
                                    </div>
                                    <div class="metric-label">Warnings</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="validation-metric">
                                    <div class="metric-value text-{{ $bulkUpload->validation->missing_files_count > 0 ? 'danger' : 'success' }}">
                                        {{ $bulkUpload->validation->missing_files_count }}
                                    </div>
                                    <div class="metric-label">Missing Files</div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="validation-metric">
                                    <div class="metric-value text-{{ $bulkUpload->validation->extra_files_count > 0 ? 'info' : 'success' }}">
                                        {{ $bulkUpload->validation->extra_files_count }}
                                    </div>
                                    <div class="metric-label">Extra Files</div>
                                </div>
                            </div>
                        </div>

                        @if($bulkUpload->validation->validation_summary)
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                {{ $bulkUpload->validation->validation_summary }}
                            </div>
                        @endif

                        <!-- Performance Metrics -->
                        <div class="row">
                            <div class="col-md-4">
                                <small class="text-muted">Processing Time:</small>
                                <div class="fw-bold">{{ $bulkUpload->validation->formatted_duration }}</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Memory Usage:</small>
                                <div class="fw-bold">{{ $bulkUpload->validation->formatted_memory_usage }}</div>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted">Validation Score:</small>
                                <div class="fw-bold text-{{ $bulkUpload->validation->validation_score >= 80 ? 'success' : ($bulkUpload->validation->validation_score >= 60 ? 'warning' : 'danger') }}">
                                    {{ $bulkUpload->validation->validation_score }}/100
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Inconsistencies -->
                @if($validationDetails && (count($validationDetails['critical']) > 0 || count($validationDetails['warnings']) > 0))
                    <div class="modern-card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Inconsistencies Found
                            </h5>
                        </div>
                        <div class="card-body">
                            @if(count($validationDetails['critical']) > 0)
                                <div class="mb-4">
                                    <h6 class="text-danger">
                                        <i class="fas fa-times-circle me-2"></i>
                                        Critical Issues ({{ count($validationDetails['critical']) }})
                                    </h6>
                                    <div class="inconsistency-list">
                                        @foreach($validationDetails['critical'] as $issue)
                                            <div class="inconsistency-item critical">
                                                <div class="inconsistency-icon">
                                                    <i class="fas fa-times-circle"></i>
                                                </div>
                                                <div class="inconsistency-content">
                                                    <div class="inconsistency-title">{{ $issue['title'] ?? 'Critical Issue' }}</div>
                                                    <div class="inconsistency-description">{{ $issue['description'] ?? $issue }}</div>
                                                    @if(isset($issue['file']))
                                                        <small class="text-muted">File: {{ $issue['file'] }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if(count($validationDetails['warnings']) > 0)
                                <div class="mb-4">
                                    <h6 class="text-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Warnings ({{ count($validationDetails['warnings']) }})
                                    </h6>
                                    <div class="inconsistency-list">
                                        @foreach($validationDetails['warnings'] as $warning)
                                            <div class="inconsistency-item warning">
                                                <div class="inconsistency-icon">
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                </div>
                                                <div class="inconsistency-content">
                                                    <div class="inconsistency-title">{{ $warning['title'] ?? 'Warning' }}</div>
                                                    <div class="inconsistency-description">{{ $warning['description'] ?? $warning }}</div>
                                                    @if(isset($warning['file']))
                                                        <small class="text-muted">File: {{ $warning['file'] }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @endif

            <!-- Files List -->
            <div class="modern-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-files me-2"></i>
                        Files in Upload
                    </h5>
                    <div class="d-flex gap-2">
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="statusFilter" id="allFiles" value="" autocomplete="off" checked>
                            <label class="btn btn-outline-primary btn-sm" for="allFiles">All</label>

                            <input type="radio" class="btn-check" name="statusFilter" id="validFiles" value="valid" autocomplete="off">
                            <label class="btn btn-outline-success btn-sm" for="validFiles">Valid</label>

                            <input type="radio" class="btn-check" name="statusFilter" id="warningFiles" value="warning" autocomplete="off">
                            <label class="btn btn-outline-warning btn-sm" for="warningFiles">Warnings</label>

                            <input type="radio" class="btn-check" name="statusFilter" id="missingFiles" value="missing" autocomplete="off">
                            <label class="btn btn-outline-danger btn-sm" for="missingFiles">Missing</label>

                            <input type="radio" class="btn-check" name="statusFilter" id="extraFiles" value="extra" autocomplete="off">
                            <label class="btn btn-outline-info btn-sm" for="extraFiles">Extra</label>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="filesTable" class="table table-striped table-hover modern-table">
                            <thead>
                                <tr>
                                    <th>File</th>
                                    <th>Status</th>
                                    <th>Excel Match</th>
                                    <th>Claim Info</th>
                                    <th>Size</th>
                                    <th>Modified</th>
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
        </div>
    </div>
</div>

<!-- File Issues Modal -->
<div class="modal fade" id="fileIssuesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    File Issues
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="fileIssuesContent">
                <!-- Issues content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
<style>
.modern-stats-card {
    transition: transform 0.2s ease;
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.modern-stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.stats-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
}

.stats-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--bs-dark);
    line-height: 1;
}

.stats-label {
    font-size: 0.875rem;
    color: var(--bs-secondary);
    margin-top: 4px;
}

.file-download-card {
    padding: 1.5rem;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.file-download-card:hover {
    background: #e9ecef;
    border-color: #ced4da;
}

.validation-metric {
    text-align: center;
    padding: 1rem;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.metric-value {
    font-size: 2rem;
    font-weight: 700;
    line-height: 1;
}

.metric-label {
    font-size: 0.875rem;
    color: var(--bs-secondary);
    margin-top: 0.5rem;
}

.inconsistency-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.inconsistency-item {
    display: flex;
    padding: 1rem;
    border-radius: 8px;
    border-left: 4px solid;
}

.inconsistency-item.critical {
    background: #fff5f5;
    border-left-color: #dc3545;
}

.inconsistency-item.warning {
    background: #fffbf0;
    border-left-color: #ffc107;
}

.inconsistency-icon {
    margin-right: 1rem;
    margin-top: 0.25rem;
}

.inconsistency-item.critical .inconsistency-icon {
    color: #dc3545;
}

.inconsistency-item.warning .inconsistency-icon {
    color: #ffc107;
}

.inconsistency-content {
    flex: 1;
}

.inconsistency-title {
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.inconsistency-description {
    color: var(--bs-secondary);
    font-size: 0.875rem;
    margin-bottom: 0.5rem;
}

.modern-table thead th {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
    letter-spacing: 0.5px;
}

.modern-badge {
    padding: 0.375rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge-success { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
.badge-warning { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
.badge-danger { background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%); color: #721c24; }
.badge-info { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); color: #0c5460; }
.badge-secondary { background: linear-gradient(135deg, #d299c2 0%, #fef9d7 100%); color: #6c757d; }

.btn-group .btn {
    margin: 0 1px;
}

.btn-check:checked + .btn {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
    color: white;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
let filesTable;
let fileIssuesModal;

$(document).ready(function() {
    // Initialize modal
    fileIssuesModal = new bootstrap.Modal(document.getElementById('fileIssuesModal'));

    // Initialize files DataTable
    initializeFilesTable();

    // Set up filter handlers
    $('input[name="statusFilter"]').change(function() {
        if (filesTable) {
            filesTable.draw();
        }
    });
});

function initializeFilesTable() {
    filesTable = $('#filesTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        ajax: {
            url: '{{ route("bulk-uploads.files.datatable", $bulkUpload->id) }}',
            data: function(d) {
                d.status = $('input[name="statusFilter"]:checked').val();
            }
        },
        columns: [
            { data: 'file_icon', name: 'filename', orderable: false },
            { data: 'status_badge', name: 'validation_status', orderable: false },
            { data: 'excel_status', name: 'found_in_excel', orderable: false },
            { data: 'claim_info', name: 'patient_name', orderable: false },
            { data: 'file_size', name: 'file_size' },
            { data: 'file_modified_at', name: 'file_modified_at' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[1, 'desc']],
        pageLength: 25,
        language: {
            processing: '<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>',
            emptyTable: 'No files found in this upload',
            zeroRecords: 'No files match the current filter'
        },
        drawCallback: function() {
            // Initialize tooltips
            $('[title]').tooltip();
        }
    });
}

function revalidateUpload(id) {
    if (confirm('Are you sure you want to re-validate this upload? This will re-analyze all files and may update the results.')) {
        $.ajax({
            url: '{{ route("bulk-uploads.revalidate", ":id") }}'.replace(':id', id),
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        })
        .done(function(response) {
            showToast(response.message, 'success');
            // Reload the page to show updated results
            setTimeout(function() {
                location.reload();
            }, 1500);
        })
        .fail(function(xhr) {
            const message = xhr.responseJSON?.message || 'Failed to revalidate upload';
            showToast(message, 'error');
        });
    }
}

// Global functions called from DataTable action buttons
window.previewFile = function(fileId) {
    // This would open a preview modal or new window
    const url = '{{ route("bulk-uploads.preview-file", [$bulkUpload->id, ":fileId"]) }}'.replace(':fileId', fileId);
    window.open(url, '_blank', 'width=800,height=600');
};

window.showFileIssues = function(fileId) {
    // Load file issues via AJAX
    $.get(`/api/bulk-uploads/files/${fileId}/issues`)
        .done(function(issues) {
            let content = '<div class="list-group list-group-flush">';

            if (issues.length === 0) {
                content += '<div class="text-muted text-center py-3">No issues found for this file.</div>';
            } else {
                issues.forEach(function(issue) {
                    const iconClass = issue.severity === 'critical' ? 'fas fa-times-circle text-danger' : 'fas fa-exclamation-triangle text-warning';
                    content += `
                        <div class="list-group-item">
                            <div class="d-flex align-items-start">
                                <i class="${iconClass} me-3 mt-1"></i>
                                <div>
                                    <h6 class="mb-1">${issue.title || 'Issue'}</h6>
                                    <p class="mb-1">${issue.description}</p>
                                    ${issue.suggestion ? `<small class="text-muted"><strong>Suggestion:</strong> ${issue.suggestion}</small>` : ''}
                                </div>
                            </div>
                        </div>
                    `;
                });
            }

            content += '</div>';
            $('#fileIssuesContent').html(content);
            fileIssuesModal.show();
        })
        .fail(function() {
            $('#fileIssuesContent').html('<div class="text-danger text-center py-3">Failed to load file issues.</div>');
            fileIssuesModal.show();
        });
};

function showToast(message, type = 'info') {
    // Create toast element
    const toastId = 'toast-' + Date.now();
    const toastHtml = `
        <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'error' ? 'danger' : type} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'times' : 'info'}-circle me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    `;

    // Add to toast container
    if (!$('#toastContainer').length) {
        $('body').append('<div id="toastContainer" class="toast-container position-fixed top-0 end-0 p-3"></div>');
    }
    $('#toastContainer').append(toastHtml);

    // Show toast
    const toast = new bootstrap.Toast(document.getElementById(toastId));
    toast.show();

    // Remove from DOM after hidden
    document.getElementById(toastId).addEventListener('hidden.bs.toast', function() {
        this.remove();
    });
}
</script>
@endpush