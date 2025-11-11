@extends('layouts.app')

@section('title', 'File Preview')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12">
            <!-- Page Header -->
            <div class="modern-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title mb-0">
                            <i class="fas fa-eye me-2"></i>
                            File Preview
                        </h1>
                        <p class="text-muted mb-0">{{ $file->filename }}</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ $file->download_url }}" class="btn btn-primary">
                            <i class="fas fa-download"></i>
                            Download File
                        </a>
                        <button onclick="window.close()" class="btn btn-outline-secondary">
                            <i class="fas fa-times"></i>
                            Close
                        </button>
                    </div>
                </div>
            </div>

            <!-- File Information -->
            <div class="modern-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        File Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label class="info-label">File Name:</label>
                                <div class="info-value">{{ $file->filename }}</div>
                            </div>
                            <div class="info-item">
                                <label class="info-label">File Type:</label>
                                <div class="info-value">
                                    <i class="{{ $file->file_type_icon }} me-2"></i>
                                    {{ strtoupper($file->file_extension) }}
                                </div>
                            </div>
                            <div class="info-item">
                                <label class="info-label">File Size:</label>
                                <div class="info-value">{{ $file->formatted_size }}</div>
                            </div>
                            <div class="info-item">
                                <label class="info-label">Validation Status:</label>
                                <div class="info-value">
                                    <span class="modern-badge {{ $file->status_badge_class }}">{{ $file->status_label }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if($file->hasExcelData())
                                <div class="info-item">
                                    <label class="info-label">Patient Name:</label>
                                    <div class="info-value">{{ $file->patient_name ?: 'N/A' }}</div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Provider Name:</label>
                                    <div class="info-value">{{ $file->provider_name ?: 'N/A' }}</div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Claim Amount:</label>
                                    <div class="info-value">{{ $file->formatted_claim_amount }}</div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Date of Service:</label>
                                    <div class="info-value">{{ $file->formatted_date_of_service }}</div>
                                </div>
                            @else
                                <div class="info-item">
                                    <label class="info-label">Excel Match:</label>
                                    <div class="info-value">
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1"></i>
                                            Not found in Excel
                                        </span>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <label class="info-label">Note:</label>
                                    <div class="info-value text-muted">This file was not matched with any Excel row.</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    @if($file->issue_count > 0)
                        <hr>
                        <div class="issues-section">
                            <h6 class="text-warning mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Issues Found ({{ $file->issue_count }})
                            </h6>
                            <div class="issues-list">
                                @foreach($file->issues as $issue)
                                    <div class="issue-item">
                                        <i class="fas fa-exclamation-circle text-warning me-2"></i>
                                        {{ is_string($issue) ? $issue : ($issue['description'] ?? 'Unknown issue') }}
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- File Preview -->
            <div class="modern-card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-file me-2"></i>
                        File Preview
                    </h5>
                </div>
                <div class="card-body">
                    <div class="file-preview">
                        @if(in_array(strtolower($file->file_extension), ['jpg', 'jpeg', 'png', 'gif']))
                            <!-- Image Preview -->
                            <div class="preview-container image-preview">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Image preview is not available for files extracted from archives. Please download the file to view it.
                                </div>
                                <div class="preview-placeholder">
                                    <i class="fas fa-image fa-5x text-muted"></i>
                                    <p class="text-muted mt-3">{{ $file->filename }}</p>
                                    <a href="{{ $file->download_url }}" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>
                                        Download to View
                                    </a>
                                </div>
                            </div>

                        @elseif(strtolower($file->file_extension) === 'pdf')
                            <!-- PDF Preview -->
                            <div class="preview-container pdf-preview">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    PDF preview is not available for files extracted from archives. Please download the file to view it.
                                </div>
                                <div class="preview-placeholder">
                                    <i class="fas fa-file-pdf fa-5x text-danger"></i>
                                    <p class="text-muted mt-3">{{ $file->filename }}</p>
                                    <a href="{{ $file->download_url }}" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>
                                        Download to View
                                    </a>
                                </div>
                            </div>

                        @elseif(strtolower($file->file_extension) === 'txt')
                            <!-- Text File Preview -->
                            <div class="preview-container text-preview">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Text file content preview is not available for files in archives. Please download the file to view its contents.
                                </div>
                                <div class="preview-placeholder">
                                    <i class="fas fa-file-alt fa-5x text-secondary"></i>
                                    <p class="text-muted mt-3">{{ $file->filename }}</p>
                                    <a href="{{ $file->download_url }}" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>
                                        Download to View
                                    </a>
                                </div>
                            </div>

                        @elseif(in_array(strtolower($file->file_extension), ['doc', 'docx']))
                            <!-- Word Document Preview -->
                            <div class="preview-container doc-preview">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Microsoft Word document preview is not available. Please download the file to view it.
                                </div>
                                <div class="preview-placeholder">
                                    <i class="fas fa-file-word fa-5x text-primary"></i>
                                    <p class="text-muted mt-3">{{ $file->filename }}</p>
                                    <a href="{{ $file->download_url }}" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>
                                        Download to View
                                    </a>
                                </div>
                            </div>

                        @elseif(in_array(strtolower($file->file_extension), ['xls', 'xlsx']))
                            <!-- Excel Preview -->
                            <div class="preview-container excel-preview">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Excel file preview is not available. Please download the file to view it.
                                </div>
                                <div class="preview-placeholder">
                                    <i class="fas fa-file-excel fa-5x text-success"></i>
                                    <p class="text-muted mt-3">{{ $file->filename }}</p>
                                    <a href="{{ $file->download_url }}" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>
                                        Download to View
                                    </a>
                                </div>
                            </div>

                        @else
                            <!-- Unsupported File Type -->
                            <div class="preview-container unsupported-preview">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Preview is not available for this file type ({{ strtoupper($file->file_extension) }}).
                                </div>
                                <div class="preview-placeholder">
                                    <i class="fas fa-file fa-5x text-secondary"></i>
                                    <p class="text-muted mt-3">{{ $file->filename }}</p>
                                    <p class="text-muted">File type: {{ strtoupper($file->file_extension) }}</p>
                                    <a href="{{ $file->download_url }}" class="btn btn-primary">
                                        <i class="fas fa-download me-2"></i>
                                        Download File
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.modern-card {
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-bottom: none;
}

.info-item {
    margin-bottom: 1rem;
}

.info-label {
    font-weight: 600;
    color: #495057;
    font-size: 0.875rem;
    margin-bottom: 0.25rem;
    display: block;
}

.info-value {
    color: #212529;
    font-size: 0.95rem;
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

.issues-section {
    background: #fffbf0;
    padding: 1rem;
    border-radius: 8px;
    border: 1px solid #ffeaa7;
}

.issues-list {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.issue-item {
    display: flex;
    align-items: flex-start;
    padding: 0.5rem;
    background: white;
    border-radius: 6px;
    border: 1px solid #fed7aa;
    font-size: 0.875rem;
}

.file-preview {
    min-height: 400px;
}

.preview-container {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.preview-placeholder {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 3rem;
    background: #f8f9fa;
    border-radius: 8px;
    border: 2px dashed #dee2e6;
    text-align: center;
    min-height: 300px;
}

.preview-placeholder i {
    margin-bottom: 1rem;
}

.preview-placeholder p {
    margin-bottom: 1rem;
    font-size: 1.1rem;
}

.btn {
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

body {
    background: #f8f9fa;
}

/* Print styles */
@media print {
    .btn, .card-header {
        display: none !important;
    }

    .modern-card {
        box-shadow: none;
        border: 1px solid #dee2e6;
    }

    .preview-placeholder {
        border: 1px solid #dee2e6;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Add keyboard shortcuts
    $(document).keydown(function(e) {
        // Escape key to close window
        if (e.key === 'Escape') {
            window.close();
        }

        // Ctrl+D to download
        if (e.ctrlKey && e.key === 'd') {
            e.preventDefault();
            window.location.href = '{{ $file->download_url }}';
        }
    });

    // Add focus to the window for keyboard shortcuts
    window.focus();
});
</script>
@endpush