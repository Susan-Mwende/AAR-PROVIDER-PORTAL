@extends('layouts.app')

@section('title', 'File Details')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">File Details</h1>
            <p class="text-muted mb-0 fs-6">View and manage file information</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <a href="{{ route('files.index') }}" class="modern-btn modern-btn-outline">
                <i class="fas fa-arrow-left me-2"></i> Back to Files
            </a>
            <a href="{{ route('files.download', $file->id) }}" class="modern-btn modern-btn-primary">
                <i class="fas fa-download me-2"></i> Download
            </a>
        </div>
    </div>

    <div class="row">
        <!-- File Information -->
        <div class="col-lg-8">
            <div class="modern-card fade-in">
                <div class="modern-card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2"></i>File Information
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">File ID</label>
                                <div class="fs-5 fw-semibold">#{{ $file->id }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Upload Count</label>
                                <div class="fs-5 fw-semibold">{{ $file->upload_count }} files</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Total Size</label>
                                <div class="fs-5 fw-semibold">{{ $file->formatted_size }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Created</label>
                                <div class="fs-5 fw-semibold">{{ $file->created_at->format('M d, Y H:i') }}</div>
                            </div>
                        </div>
                        @if($file->upload_ip)
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted">Upload IP</label>
                                <div class="fs-5 fw-semibold">{{ $file->upload_ip }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- File Actions -->
        <div class="col-lg-4">
            <div class="modern-card fade-in" style="animation-delay: 0.1s;">
                <div class="modern-card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-tools me-2"></i>File Actions
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="d-grid gap-3">
                        <a href="{{ route('files.download', $file->id) }}" class="modern-btn modern-btn-primary w-100">
                            <i class="fas fa-download me-2"></i>Download File(s)
                        </a>

                        @if($file->hasZipFiles())
                        <div class="alert alert-info">
                            <i class="fas fa-archive me-2"></i>
                            This upload contains ZIP files that can be extracted.
                        </div>
                        @endif

                        <div class="border-top pt-3">
                            <h6 class="fw-semibold mb-2">File Statistics</h6>
                            <div class="small text-muted">
                                <div class="d-flex justify-content-between">
                                    <span>Files:</span>
                                    <span>{{ $file->upload_count }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Size:</span>
                                    <span>{{ $file->formatted_size }}</span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <span>Type:</span>
                                    <span>{{ $file->upload_count > 1 ? 'Multiple Files' : 'Single File' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Individual Files List -->
    @if($file->files && is_array($file->files))
    <div class="modern-card fade-in mt-4" style="animation-delay: 0.2s;">
        <div class="modern-card-header">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-list me-2"></i>Individual Files ({{ count($file->files) }})
            </h5>
        </div>
        <div class="modern-card-body">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Original Name</th>
                            <th>Size</th>
                            <th>Type</th>
                            <th class="d-none d-md-table-cell">Stored Name</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($file->files as $index => $individualFile)
                        <tr>
                            <td class="fw-semibold">
                                <i class="fas fa-file me-2"></i>
                                {{ $individualFile['original_name'] ?? 'Unknown' }}
                            </td>
                            <td>{{ isset($individualFile['size']) ? number_format($individualFile['size'] / 1024, 2) . ' KB' : 'N/A' }}</td>
                            <td>
                                @if(isset($individualFile['mime_type']))
                                    <span class="modern-badge badge-info">{{ $individualFile['mime_type'] }}</span>
                                @else
                                    <span class="text-muted">Unknown</span>
                                @endif
                            </td>
                            <td class="d-none d-md-table-cell text-muted small">{{ $individualFile['stored_name'] ?? 'N/A' }}</td>
                            <td>
                                @if(isset($individualFile['path']))
                                    @php
                                        use Illuminate\Support\Facades\Storage;
                                        $filePath = Storage::disk('public')->path($individualFile['path']);
                                        $fileExists = file_exists($filePath);
                                    @endphp
                                    @if($fileExists)
                                        <a href="{{ Storage::disk('public')->url($individualFile['path']) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    @else
                                        <span class="text-muted small">File missing</span>
                                    @endif
                                @else
                                    <span class="text-muted small">No path</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('scripts')
<script>
    // Add any file-specific JavaScript here
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips if needed
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush