@extends('layouts.app')

@section('title', 'Claim Details')

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-bold text-gray-900">Claim Details</h1>
            <p class="text-muted mb-0">Invoice #{{ $myClaim->Invoice ?? 'N/A' }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('claims.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Claims
            </a>
            @if(($myClaim->status ?? 'pending') === 'pending')
                <a href="{{ route('claims.edit', $myClaim->slug) }}" class="btn btn-primary">
                    <i class="fas fa-edit me-1"></i> Edit Claim
                </a>
            @endif
            <button class="btn btn-outline-info" onclick="downloadClaim({{ $myClaim->id }})">
                <i class="fas fa-download me-1"></i> Download
            </button>
        </div>
    </div>

    @if($myClaim)
        <div class="row">
            <!-- Main Details -->
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-file-medical me-2"></i>
                            Claim Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Invoice Number</label>
                                <div class="form-control-plaintext">{{ $myClaim->Invoice ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Amount</label>
                                <div class="form-control-plaintext">
                                    <span class="fw-bold text-success">${{ number_format($myClaim->amount ?? $myClaim->Amount ?? 0, 2) }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Invoice Date</label>
                                <div class="form-control-plaintext">
                                    {{ $myClaim->invoice_date ? \Carbon\Carbon::parse($myClaim->invoice_date)->format('M d, Y') : 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Status</label>
                                <div class="form-control-plaintext">
                                    @php
                                        $status = $myClaim->status ?? 'pending';
                                        $badgeClass = match($status) {
                                            'approved' => 'bg-success',
                                            'rejected' => 'bg-danger',
                                            'processing' => 'bg-info',
                                            default => 'bg-warning'
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($status) }}</span>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Service Type</label>
                                <div class="form-control-plaintext">{{ $myClaim->serviceType ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold text-muted">Provider Type</label>
                                <div class="form-control-plaintext">{{ $myClaim->providerType ?? 'N/A' }}</div>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold text-muted">Claim Raised By</label>
                                <div class="form-control-plaintext">{{ $myClaim->claimraisedby ?? 'N/A' }}</div>
                            </div>
                            @if($myClaim->description ?? false)
                            <div class="col-12 mb-3">
                                <label class="form-label fw-semibold text-muted">Description</label>
                                <div class="form-control-plaintext">{{ $myClaim->description }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Attachments -->
                @if($myClaim->attachment)
                    @php
                        $attachments = is_string($myClaim->attachment) ? json_decode($myClaim->attachment, true) : $myClaim->attachment;
                    @endphp
                    @if($attachments && is_array($attachments) && count($attachments) > 0)
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-info text-white">
                                <h5 class="card-title mb-0">
                                    <i class="fas fa-paperclip me-2"></i>
                                    Supporting Documents
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach($attachments as $attachment)
                                        <div class="col-12 col-md-6 col-lg-4 mb-3">
                                            <div class="border rounded p-3 h-100">
                                                <div class="d-flex align-items-center">
                                                    <div class="me-3">
                                                        @php
                                                            $extension = pathinfo($attachment, PATHINFO_EXTENSION);
                                                            $iconClass = match(strtolower($extension)) {
                                                                'pdf' => 'fa-file-pdf text-danger',
                                                                'doc', 'docx' => 'fa-file-word text-primary',
                                                                'jpg', 'jpeg', 'png', 'gif' => 'fa-file-image text-success',
                                                                'zip', 'rar' => 'fa-file-archive text-warning',
                                                                default => 'fa-file text-muted'
                                                            };
                                                        @endphp
                                                        <i class="fas {{ $iconClass }} fa-2x"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="fw-semibold">{{ $attachment }}</div>
                                                        <small class="text-muted">{{ strtoupper($extension) }} File</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-12 col-lg-4">
                <!-- Claim Timeline -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-clock me-2"></i>
                            Timeline
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker bg-primary"></div>
                                <div class="timeline-content">
                                    <h6 class="timeline-title">Claim Submitted</h6>
                                    <p class="timeline-description">
                                        {{ $myClaim->created_at ? $myClaim->created_at->format('M d, Y H:i') : 'N/A' }}
                                    </p>
                                </div>
                            </div>
                            @if(($myClaim->status ?? 'pending') !== 'pending')
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-info"></div>
                                    <div class="timeline-content">
                                        <h6 class="timeline-title">Status Updated</h6>
                                        <p class="timeline-description">
                                            {{ $myClaim->updated_at ? $myClaim->updated_at->format('M d, Y H:i') : 'N/A' }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-tools me-2"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if(($myClaim->status ?? 'pending') === 'pending')
                                <a href="{{ route('claims.edit', $myClaim->slug) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-edit me-2"></i>Edit Claim
                                </a>
                            @endif
                            <button class="btn btn-outline-info btn-sm" onclick="downloadClaim({{ $myClaim->id }})">
                                <i class="fas fa-download me-2"></i>Download Documents
                            </button>
                            <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                                <i class="fas fa-print me-2"></i>Print Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
            </div>
            <h5 class="text-muted">Claim Not Found</h5>
            <p class="text-muted mb-4">The requested claim could not be found or you don't have permission to view it.</p>
            <a href="{{ route('claims.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Claims
            </a>
        </div>
    @endif
</div>

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -22px;
    top: 0;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid white;
}

.timeline-title {
    font-size: 0.9rem;
    margin-bottom: 5px;
    color: #495057;
}

.timeline-description {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0;
}

@media print {
    .btn, .card-header, .timeline {
        display: none !important;
    }
}
</style>
@endpush

@push('scripts')
<script>
function downloadClaim(claimId) {
    window.location.href = `/claims/${claimId}/download`;
}
</script>
@endpush
@endsection