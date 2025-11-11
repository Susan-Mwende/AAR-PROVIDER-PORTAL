@extends('layouts.app')

@section('title', 'Edit Claim')

@section('content')
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-bold text-gray-900">Edit Claim</h1>
            <p class="text-muted mb-0">Update your claim information - Invoice #{{ $myClaim->Invoice ?? 'N/A' }}</p>
        </div>
        <div>
            <a href="{{ route('claims.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Claims
            </a>
        </div>
    </div>

    @if(!$myClaim)
        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
            </div>
            <h5 class="text-muted">Claim Not Found</h5>
            <p class="text-muted mb-4">The requested claim could not be found or you don't have permission to edit it.</p>
            <a href="{{ route('claims.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i> Back to Claims
            </a>
        </div>
    @else
        <!-- Claim Form -->
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-file-medical me-2"></i>
                            Claim Information
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <h6><i class="fas fa-exclamation-triangle me-2"></i>Please correct the following errors:</h6>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('claims.update', $myClaim->slug) }}" enctype="multipart/form-data" id="claimForm">
                            @csrf
                            @method('PUT')

                            <!-- Invoice Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-file-invoice me-2"></i>Invoice Details
                                    </h6>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="Invoice" class="form-label required">Invoice Number</label>
                                    <input type="text" class="form-control @error('Invoice') is-invalid @enderror"
                                           id="Invoice" name="Invoice" value="{{ old('Invoice', $myClaim->Invoice) }}" required>
                                    <div class="form-text">Enter the unique invoice number</div>
                                    @error('Invoice')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="invoice_date" class="form-label required">Invoice Date</label>
                                    <input type="date" class="form-control @error('invoice_date') is-invalid @enderror"
                                           id="invoice_date" name="invoice_date" value="{{ old('invoice_date', $myClaim->invoice_date) }}" required>
                                    @error('invoice_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="Amount" class="form-label required">Claim Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-text">KES</span>
                                        <input type="number" class="form-control @error('Amount') is-invalid @enderror"
                                               id="Amount" name="Amount" value="{{ old('Amount', $myClaim->amount ?? $myClaim->Amount) }}"
                                               step="0.01" min="0" max="99999999" required>
                                    </div>
                                    <div class="form-text">Enter the total amount to be claimed in Kenya Shillings</div>
                                    @error('Amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="category" class="form-label required">Category</label>
                                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="medical" {{ old('category', $myClaim->category ?? '') == 'medical' ? 'selected' : '' }}>Medical</option>
                                        <option value="dental" {{ old('category', $myClaim->category ?? '') == 'dental' ? 'selected' : '' }}>Dental</option>
                                        <option value="vision" {{ old('category', $myClaim->category ?? '') == 'vision' ? 'selected' : '' }}>Vision</option>
                                        <option value="pharmacy" {{ old('category', $myClaim->category ?? '') == 'pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                                        <option value="other" {{ old('category', $myClaim->category ?? '') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Description -->
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                          id="description" name="description" rows="3"
                                          placeholder="Provide details about the claim...">{{ old('description', $myClaim->description ?? '') }}</textarea>
                                <div class="form-text">Optional: Provide additional details about your claim</div>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Service and Provider Information -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-cogs me-2"></i>Service Details
                                    </h6>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="serviceType" class="form-label required">Service Type</label>
                                    <select class="form-select @error('serviceType') is-invalid @enderror" id="serviceType" name="serviceType" required>
                                        <option value="">Select Service Type</option>
                                        <option value="inpatient" {{ old('serviceType', $myClaim->serviceType) == 'inpatient' ? 'selected' : '' }}>Inpatient</option>
                                        <option value="outpatient" {{ old('serviceType', $myClaim->serviceType) == 'outpatient' ? 'selected' : '' }}>Outpatient</option>
                                        <option value="emergency" {{ old('serviceType', $myClaim->serviceType) == 'emergency' ? 'selected' : '' }}>Emergency</option>
                                        <option value="diagnostic" {{ old('serviceType', $myClaim->serviceType) == 'diagnostic' ? 'selected' : '' }}>Diagnostic</option>
                                        <option value="pharmacy" {{ old('serviceType', $myClaim->serviceType) == 'pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                                        <option value="dental" {{ old('serviceType', $myClaim->serviceType) == 'dental' ? 'selected' : '' }}>Dental</option>
                                        <option value="optical" {{ old('serviceType', $myClaim->serviceType) == 'optical' ? 'selected' : '' }}>Optical</option>
                                    </select>
                                    @error('serviceType')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="providerType" class="form-label required">Provider Type</label>
                                    <select class="form-select @error('providerType') is-invalid @enderror" id="providerType" name="providerType" required>
                                        <option value="">Select Provider Type</option>
                                        <option value="hospital" {{ old('providerType', $myClaim->providerType) == 'hospital' ? 'selected' : '' }}>Hospital</option>
                                        <option value="clinic" {{ old('providerType', $myClaim->providerType) == 'clinic' ? 'selected' : '' }}>Clinic</option>
                                        <option value="pharmacy" {{ old('providerType', $myClaim->providerType) == 'pharmacy' ? 'selected' : '' }}>Pharmacy</option>
                                        <option value="laboratory" {{ old('providerType', $myClaim->providerType) == 'laboratory' ? 'selected' : '' }}>Laboratory</option>
                                        <option value="imaging_center" {{ old('providerType', $myClaim->providerType) == 'imaging_center' ? 'selected' : '' }}>Imaging Center</option>
                                        <option value="dental_clinic" {{ old('providerType', $myClaim->providerType) == 'dental_clinic' ? 'selected' : '' }}>Dental Clinic</option>
                                        <option value="optical_shop" {{ old('providerType', $myClaim->providerType) == 'optical_shop' ? 'selected' : '' }}>Optical Shop</option>
                                    </select>
                                    @error('providerType')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="claimraisedby" class="form-label required">Claim Raised By</label>
                                    <input type="text" class="form-control @error('claimraisedby') is-invalid @enderror"
                                           id="claimraisedby" name="claimraisedby" value="{{ old('claimraisedby', $myClaim->claimraisedby) }}" required>
                                    @error('claimraisedby')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="claims_from" class="form-label required">Claims Period From</label>
                                    <input type="date" class="form-control @error('claims_from') is-invalid @enderror"
                                           id="claims_from" name="claims_from" value="{{ old('claims_from', $myClaim->claims_from ?? '') }}" required>
                                    @error('claims_from')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label for="claims_to" class="form-label required">Claims Period To</label>
                                    <input type="date" class="form-control @error('claims_to') is-invalid @enderror"
                                           id="claims_to" name="claims_to" value="{{ old('claims_to', $myClaim->claims_to ?? '') }}" required>
                                    @error('claims_to')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Existing Attachments -->
                            @if($myClaim->attachment)
                                @php
                                    $attachments = is_string($myClaim->attachment) ? json_decode($myClaim->attachment, true) : $myClaim->attachment;
                                @endphp
                                @if($attachments && is_array($attachments) && count($attachments) > 0)
                                    <div class="mb-3">
                                        <label class="form-label">Current Attachments</label>
                                        <div class="row">
                                            @foreach($attachments as $attachment)
                                                <div class="col-12 col-md-6 col-lg-4 mb-2">
                                                    <div class="border rounded p-2 bg-light">
                                                        <div class="d-flex align-items-center">
                                                            <div class="me-2">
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
                                                                <i class="fas {{ $iconClass }}"></i>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <small class="fw-semibold">{{ $attachment }}</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="form-text">These are your current attachments. You can add new files below.</div>
                                    </div>
                                @endif
                            @endif

                            <!-- File Upload -->
                            <div class="mb-4">
                                <label for="attachments" class="form-label">Add New Supporting Documents</label>
                                <input type="file" class="form-control @error('attachments') is-invalid @enderror"
                                       id="attachments" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <div class="form-text">
                                    Upload additional supporting documents (PDF, Images, Word documents). Maximum 5MB per file.
                                    These will be added to your existing attachments.
                                </div>
                                @error('attachments')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                @if($errors->has('attachments.*'))
                                    <div class="invalid-feedback d-block">
                                        @foreach($errors->get('attachments.*') as $messages)
                                            @foreach($messages as $message)
                                                {{ $message }}<br>
                                            @endforeach
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Submit Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('claims.show', $myClaim->slug) }}" class="btn btn-outline-secondary me-md-2">
                                    <i class="fas fa-times me-1"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save me-1"></i> Update Claim
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Claim Guidelines -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 bg-light mb-4">
                    <div class="card-header bg-info text-white">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Edit Guidelines
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-primary">What You Can Edit</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-check text-success me-2"></i>Invoice details</li>
                                <li><i class="fas fa-check text-success me-2"></i>Claim amount</li>
                                <li><i class="fas fa-check text-success me-2"></i>Service information</li>
                                <li><i class="fas fa-check text-success me-2"></i>Add new documents</li>
                            </ul>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-primary">Important Notes</h6>
                            <ul class="list-unstyled small">
                                <li><i class="fas fa-exclamation-circle text-warning me-2"></i>Existing files will be kept</li>
                                <li><i class="fas fa-exclamation-circle text-warning me-2"></i>Changes are tracked</li>
                                <li><i class="fas fa-exclamation-circle text-warning me-2"></i>Email notifications sent</li>
                            </ul>
                        </div>

                        <div class="alert alert-warning">
                            <small>
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Note:</strong> Only claims with "Pending" status can be edited.
                                Changes may reset the review process.
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Current Status -->
                <div class="card border-0 bg-light">
                    <div class="card-header bg-secondary text-white">
                        <h6 class="card-title mb-0">
                            <i class="fas fa-flag me-2"></i>
                            Current Status
                        </h6>
                    </div>
                    <div class="card-body">
                        @php
                            $status = $myClaim->status ?? 'pending';
                            $badgeClass = match($status) {
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger',
                                'processing' => 'bg-info',
                                default => 'bg-warning'
                            };
                        @endphp
                        <div class="text-center">
                            <span class="badge {{ $badgeClass }} fs-6 px-3 py-2">{{ ucfirst($status) }}</span>
                            <div class="mt-2">
                                <small class="text-muted">
                                    Last updated: {{ $myClaim->updated_at ? $myClaim->updated_at->format('M d, Y H:i') : 'N/A' }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
    // Form validation and submission
    document.getElementById('claimForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;

        // Disable submit button and show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Updating...';

        // Re-enable button after 5 seconds (in case of error)
        setTimeout(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }, 5000);
    });

    // File upload validation
    document.getElementById('attachments').addEventListener('change', function() {
        const files = this.files;
        const maxSize = 5 * 1024 * 1024; // 5MB
        let hasError = false;

        // Check file size and type
        for (let i = 0; i < files.length; i++) {
            if (files[i].size > maxSize) {
                alert(`File "${files[i].name}" is too large. Maximum size is 5MB.`);
                this.value = '';
                hasError = true;
                break;
            }

            // Check file type
            const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'image/jpeg', 'image/jpg', 'image/png', 'application/zip'];
            if (!allowedTypes.includes(files[i].type)) {
                alert(`File "${files[i].name}" is not a supported format. Please upload PDF, Word documents, images (JPG, PNG), or ZIP files.`);
                this.value = '';
                hasError = true;
                break;
            }
        }

        if (!hasError && files.length > 5) {
            alert('You can upload a maximum of 5 files.');
            this.value = '';
        }

        // Display selected files
        if (!hasError && files.length > 0) {
            let fileList = '';
            for (let i = 0; i < files.length; i++) {
                fileList += `${files[i].name} (${Math.round(files[i].size / 1024)}KB)`;
                if (i < files.length - 1) fileList += ', ';
            }
            console.log('Selected files: ' + fileList);
        }
    });

    // Amount field formatting
    document.getElementById('Amount').addEventListener('blur', function() {
        const value = parseFloat(this.value);
        if (!isNaN(value)) {
            this.value = value.toFixed(2);
        }
    });

    // Auto-format invoice number
    document.getElementById('Invoice').addEventListener('input', function() {
        this.value = this.value.toUpperCase().replace(/[^A-Z0-9-]/g, '');
    });

    // Invoice date validation - prevent future dates
    document.getElementById('invoice_date').addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (selectedDate > today) {
            alert('Invoice date cannot be in the future.');
            this.value = '';
        }
    });

    // Claims period validation
    document.getElementById('claims_from').addEventListener('change', function() {
        const claimsFromDate = new Date(this.value);
        const claimsToField = document.getElementById('claims_to');
        const claimsToDate = new Date(claimsToField.value);

        if (claimsToField.value && claimsToDate < claimsFromDate) {
            alert('Claims period "To" date must be after "From" date.');
            claimsToField.value = '';
        }
    });

    document.getElementById('claims_to').addEventListener('change', function() {
        const claimsToDate = new Date(this.value);
        const claimsFromField = document.getElementById('claims_from');
        const claimsFromDate = new Date(claimsFromField.value);

        if (claimsFromField.value && claimsToDate < claimsFromDate) {
            alert('Claims period "To" date must be after "From" date.');
            this.value = '';
        }
    });

    // Amount validation for KES format
    document.getElementById('Amount').addEventListener('input', function() {
        const value = parseFloat(this.value);
        if (value > 99999999) {
            alert('Maximum claim amount is KES 99,999,999');
            this.value = '99999999';
        }
    });
</script>
@endpush

@push('styles')
<style>
    .required::after {
        content: " *";
        color: #dc3545;
    }

    .fade-in {
        animation: fadeIn 0.5s ease-in;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush
@endsection