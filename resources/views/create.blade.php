@extends('layouts.app')

@section('title', 'File Upload')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <!-- Page Header -->
            <div class="modern-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="page-title mb-0">
                            <i class="fas fa-upload me-2"></i>
                            File Upload
                        </h1>
                        <p class="text-muted mb-0">Upload documents and files to the system</p>
                    </div>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Back to Dashboard
                    </a>
                </div>
            </div>

            <!-- Upload Instructions -->
            <div class="modern-card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Upload Instructions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-primary">Supported File Types:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-file-pdf text-danger me-2"></i>PDF Documents (.pdf)</li>
                                <li><i class="fas fa-file-word text-primary me-2"></i>Word Documents (.doc, .docx)</li>
                                <li><i class="fas fa-file-excel text-success me-2"></i>Excel Files (.xlsx, .xls)</li>
                                <li><i class="fas fa-file-archive text-warning me-2"></i>ZIP Archives (.zip)</li>
                                <li><i class="fas fa-file-alt text-secondary me-2"></i>Text Files (.txt)</li>
                                <li><i class="fas fa-file-image text-info me-2"></i>Images (.png, .jpg, .jpeg)</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-primary">Requirements:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Maximum file size: 10MB per file</li>
                                <li><i class="fas fa-check text-success me-2"></i>Multiple files can be selected</li>
                                <li><i class="fas fa-check text-success me-2"></i>ZIP files will be automatically extracted</li>
                                <li><i class="fas fa-check text-success me-2"></i>Files are stored securely</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Form -->
            <div class="modern-card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-cloud-upload-alt me-2"></i>
                        Select Files to Upload
                    </h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Upload errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data" id="fileUploadForm">
                        @csrf

                        <div class="upload-area border-2 border-dashed border-light rounded-3 p-5 text-center mb-4"
                             ondrop="dropHandler(event);"
                             ondragover="dragOverHandler(event);"
                             ondragenter="dragEnterHandler(event);"
                             ondragleave="dragLeaveHandler(event);">

                            <div class="upload-content">
                                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Drag and drop files here</h5>
                                <p class="text-muted mb-3">or</p>

                                <label for="fileInput" class="btn btn-primary btn-lg">
                                    <i class="fas fa-folder-open me-2"></i>
                                    Choose Files
                                </label>

                                <input type="file"
                                       id="fileInput"
                                       name="filename[]"
                                       multiple
                                       accept=".doc,.pdf,.docx,.zip,.txt,.xlsx,.xls,.png,.jpg,.jpeg"
                                       class="d-none"
                                       onchange="displaySelectedFiles()">
                            </div>
                        </div>

                        <!-- Selected Files Display -->
                        <div id="selectedFiles" class="mb-4" style="display: none;">
                            <h6 class="text-primary mb-3">Selected Files:</h6>
                            <div id="filesList" class="list-group"></div>
                        </div>

                        <!-- Upload Progress -->
                        <div id="uploadProgress" class="mb-4" style="display: none;">
                            <h6 class="text-primary mb-3">Upload Progress:</h6>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated"
                                     role="progressbar"
                                     style="width: 0%"></div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-outline-secondary" onclick="clearFiles()">
                                <i class="fas fa-times me-2"></i>
                                Clear Files
                            </button>

                            <button type="submit" class="btn btn-success" id="uploadBtn" disabled>
                                <i class="fas fa-upload me-2"></i>
                                Upload Files
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// File upload JavaScript functionality
let selectedFiles = [];

function dragOverHandler(ev) {
    ev.preventDefault();
    ev.currentTarget.classList.add('border-primary', 'bg-light');
}

function dragEnterHandler(ev) {
    ev.preventDefault();
    ev.currentTarget.classList.add('border-primary', 'bg-light');
}

function dragLeaveHandler(ev) {
    ev.preventDefault();
    ev.currentTarget.classList.remove('border-primary', 'bg-light');
}

function dropHandler(ev) {
    ev.preventDefault();
    ev.currentTarget.classList.remove('border-primary', 'bg-light');

    const files = ev.dataTransfer.files;
    const fileInput = document.getElementById('fileInput');
    fileInput.files = files;
    displaySelectedFiles();
}

function displaySelectedFiles() {
    const fileInput = document.getElementById('fileInput');
    const files = fileInput.files;
    const selectedFilesDiv = document.getElementById('selectedFiles');
    const filesList = document.getElementById('filesList');
    const uploadBtn = document.getElementById('uploadBtn');

    if (files.length > 0) {
        selectedFilesDiv.style.display = 'block';
        filesList.innerHTML = '';

        Array.from(files).forEach((file, index) => {
            const fileItem = document.createElement('div');
            fileItem.className = 'list-group-item d-flex justify-content-between align-items-center';

            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const fileIcon = getFileIcon(file.name);

            fileItem.innerHTML = `
                <div>
                    <i class="${fileIcon} me-2"></i>
                    <strong>${file.name}</strong>
                    <small class="text-muted ms-2">(${fileSize} MB)</small>
                </div>
                <span class="badge bg-secondary">${file.type || 'Unknown'}</span>
            `;

            filesList.appendChild(fileItem);
        });

        uploadBtn.disabled = false;
    } else {
        selectedFilesDiv.style.display = 'none';
        uploadBtn.disabled = true;
    }
}

function getFileIcon(filename) {
    const extension = filename.split('.').pop().toLowerCase();
    const iconMap = {
        'pdf': 'fas fa-file-pdf text-danger',
        'doc': 'fas fa-file-word text-primary',
        'docx': 'fas fa-file-word text-primary',
        'xlsx': 'fas fa-file-excel text-success',
        'xls': 'fas fa-file-excel text-success',
        'zip': 'fas fa-file-archive text-warning',
        'txt': 'fas fa-file-alt text-secondary',
        'png': 'fas fa-file-image text-info',
        'jpg': 'fas fa-file-image text-info',
        'jpeg': 'fas fa-file-image text-info',
    };

    return iconMap[extension] || 'fas fa-file text-secondary';
}

function clearFiles() {
    const fileInput = document.getElementById('fileInput');
    const selectedFilesDiv = document.getElementById('selectedFiles');
    const uploadBtn = document.getElementById('uploadBtn');

    fileInput.value = '';
    selectedFilesDiv.style.display = 'none';
    uploadBtn.disabled = true;
}

// Form submission with progress
document.getElementById('fileUploadForm').addEventListener('submit', function(e) {
    const uploadProgress = document.getElementById('uploadProgress');
    const progressBar = uploadProgress.querySelector('.progress-bar');

    uploadProgress.style.display = 'block';
    progressBar.style.width = '0%';

    // Simulate upload progress (you can replace this with actual XMLHttpRequest for real progress)
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 30;
        if (progress > 90) progress = 90;
        progressBar.style.width = progress + '%';

        if (progress >= 90) {
            clearInterval(interval);
        }
    }, 200);
});
</script>

<style>
.upload-area {
    transition: all 0.3s ease;
    cursor: pointer;
}

.upload-area:hover {
    border-color: var(--bs-primary) !important;
    background-color: var(--bs-light) !important;
}

.modern-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.modern-card .card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    padding: 1.5rem;
}

.page-title {
    font-size: 1.75rem;
    font-weight: 600;
}

.list-group-item {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    margin-bottom: 0.5rem;
}
</style>
@endsection