@extends('layouts.app')

@section('title', 'Files Management')

@section('content')
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">
                <i class="fas fa-folder-open me-3"></i>Files Management
            </h1>
            <p class="text-muted mb-0 fs-6">Upload, manage and organize your documents</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button class="modern-btn modern-btn-outline" onclick="refreshFiles()">
                <i class="fas fa-sync-alt me-2"></i> Refresh
            </button>
            <a href="{{ route('files.create') }}" class="modern-btn modern-btn-primary">
                <i class="fas fa-plus me-2"></i> Upload Files
            </a>
        </div>
    </div>

    <!-- Files Statistics Cards -->
    <div class="responsive-grid grid-responsive-xl grid-responsive-lg grid-responsive-md grid-responsive-sm stats-grid-mobile mb-4">
        <div class="stats-card slide-in-left">
            <div class="stats-card-icon">
                <i class="fas fa-file"></i>
            </div>
            <div class="stats-card-value">{{ $files->total() }}</div>
            <div class="stats-card-label">Total Files</div>
            <div class="stats-card-change">
                <i class="fas fa-upload"></i> All uploads
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); animation-delay: 0.1s;">
            <div class="stats-card-icon">
                <i class="fas fa-hdd"></i>
            </div>
            <div class="stats-card-value">{{ number_format($files->sum('total_size') / (1024*1024), 1) }}MB</div>
            <div class="stats-card-label">Total Storage</div>
            <div class="stats-card-change">
                <i class="fas fa-chart-line"></i> Used space
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); animation-delay: 0.2s;">
            <div class="stats-card-icon">
                <i class="fas fa-archive"></i>
            </div>
            <div class="stats-card-value">{{ $files->where('filename', 'like', '%.zip%')->count() }}</div>
            <div class="stats-card-label">ZIP Files</div>
            <div class="stats-card-change">
                <i class="fas fa-compress"></i> Archives
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); animation-delay: 0.3s;">
            <div class="stats-card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stats-card-value">{{ $files->where('created_at', '>=', now()->subDays(7))->count() }}</div>
            <div class="stats-card-label">Recent Uploads</div>
            <div class="stats-card-change">
                <i class="fas fa-calendar-week"></i> This week
            </div>
        </div>
    </div>

    <!-- Files Table -->
    <div class="modern-card fade-in">
        <div class="modern-card-header">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-list me-2"></i>All Files ({{ $files->total() }})
                </h5>
                <div class="d-flex gap-2">
                    <div class="input-group" style="width: 250px;">
                        <input type="text" class="form-control" placeholder="Search files..." id="fileSearch">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modern-card-body">
            @if($files->count() > 0)
                <div class="table-responsive table-responsive-mobile">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Files</th>
                                <th class="d-none d-md-table-cell">Count</th>
                                <th>Size</th>
                                <th class="d-none d-lg-table-cell">Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($files as $file)
                            <tr>
                                <td class="fw-semibold">#{{ $file->id }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($file->hasZipFiles())
                                            <i class="fas fa-archive text-warning me-2"></i>
                                        @elseif($file->upload_count > 1)
                                            <i class="fas fa-copy text-info me-2"></i>
                                        @else
                                            <i class="fas fa-file text-muted me-2"></i>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">
                                                @if($file->upload_count > 1)
                                                    Multiple Files ({{ $file->upload_count }})
                                                @else
                                                    @php
                                                        $firstFile = $file->getFirstFile();
                                                    @endphp
                                                    {{ $firstFile ? Str::limit($firstFile['original_name'], 40) : 'Unknown File' }}
                                                @endif
                                            </div>
                                            @if($file->hasZipFiles())
                                                <small class="text-warning">
                                                    <i class="fas fa-info-circle me-1"></i>Contains ZIP files
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    <span class="modern-badge badge-info">{{ $file->upload_count }}</span>
                                </td>
                                <td class="fw-semibold">{{ $file->formatted_size }}</td>
                                <td class="text-muted d-none d-lg-table-cell">{{ $file->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('files.download', $file->id) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Download">
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="{{ route('files.show', $file->id) }}"
                                           class="btn btn-sm btn-outline-success"
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div class="text-muted small">
                        Showing {{ $files->firstItem() }}-{{ $files->lastItem() }} of {{ $files->total() }} files
                    </div>
                    <div>
                        {{ $files->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-folder-open fa-4x mb-3" style="color: var(--aar-light-blue);"></i>
                        <h4 class="fw-bold mb-2">No files found</h4>
                        <p class="text-muted mb-4">No files have been uploaded yet. Start by uploading your first file.</p>
                        <a href="{{ route('files.create') }}" class="modern-btn modern-btn-primary">
                            <i class="fas fa-plus me-2"></i>Upload Your First File
                        </a>
                    </div>

                    <!-- Quick Tips -->
                    <div class="row g-3 mt-4">
                        <div class="col-md-4">
                            <div class="text-center p-3 border rounded">
                                <i class="fas fa-upload fa-2x text-primary mb-2"></i>
                                <h6 class="fw-semibold">Easy Upload</h6>
                                <small class="text-muted">Drag and drop or browse files</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 border rounded">
                                <i class="fas fa-file-archive fa-2x text-warning mb-2"></i>
                                <h6 class="fw-semibold">ZIP Support</h6>
                                <small class="text-muted">Automatic extraction available</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center p-3 border rounded">
                                <i class="fas fa-download fa-2x text-success mb-2"></i>
                                <h6 class="fw-semibold">Easy Download</h6>
                                <small class="text-muted">One-click file retrieval</small>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Refresh files function
    function refreshFiles() {
        window.location.reload();
    }

    // Search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('fileSearch');
        const tableRows = document.querySelectorAll('.modern-table tbody tr');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush