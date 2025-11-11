<?php $__env->startSection('title', 'Submit New Claim'); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-bold text-gray-900">Submit New Claim</h1>
            <p class="text-muted mb-0">Fill out the form below to submit a new insurance claim</p>
        </div>
        <div>
            <a href="<?php echo e(route('claims.index')); ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to Claims
            </a>
        </div>
    </div>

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
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle me-2"></i>Please correct the following errors:</h6>
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('claims.store')); ?>" enctype="multipart/form-data" id="claimForm">
                        <?php echo csrf_field(); ?>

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
                                <input type="text" class="form-control <?php $__errorArgs = ['Invoice'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="Invoice" name="Invoice" value="<?php echo e(old('Invoice')); ?>" required>
                                <div class="form-text">Enter the unique invoice number</div>
                                <?php $__errorArgs = ['Invoice'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label for="invoice_date" class="form-label required">Invoice Date</label>
                                <input type="date" class="form-control <?php $__errorArgs = ['invoice_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="invoice_date" name="invoice_date" value="<?php echo e(old('invoice_date')); ?>" required>
                                <?php $__errorArgs = ['invoice_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="Amount" class="form-label required">Claim Amount</label>
                                <div class="input-group">
                                    <span class="input-group-text">KES</span>
                                    <input type="number" class="form-control <?php $__errorArgs = ['Amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="Amount" name="Amount" value="<?php echo e(old('Amount')); ?>"
                                           step="0.01" min="0" max="99999999" required>
                                </div>
                                <div class="form-text">Enter the total amount to be claimed in Kenya Shillings</div>
                                <?php $__errorArgs = ['Amount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label for="category" class="form-label required">Category</label>
                                <select class="form-select <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="medical" <?php echo e(old('category') == 'medical' ? 'selected' : ''); ?>>Medical</option>
                                    <option value="dental" <?php echo e(old('category') == 'dental' ? 'selected' : ''); ?>>Dental</option>
                                    <option value="vision" <?php echo e(old('category') == 'vision' ? 'selected' : ''); ?>>Vision</option>
                                    <option value="pharmacy" <?php echo e(old('category') == 'pharmacy' ? 'selected' : ''); ?>>Pharmacy</option>
                                    <option value="other" <?php echo e(old('category') == 'other' ? 'selected' : ''); ?>>Other</option>
                                </select>
                                <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                      id="description" name="description" rows="3"
                                      placeholder="Provide details about the claim..."><?php echo e(old('description')); ?></textarea>
                            <div class="form-text">Optional: Provide additional details about your claim</div>
                            <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                                <select class="form-select <?php $__errorArgs = ['serviceType'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="serviceType" name="serviceType" required>
                                    <option value="">Select Service Type</option>
                                    <option value="inpatient" <?php echo e(old('serviceType') == 'inpatient' ? 'selected' : ''); ?>>Inpatient</option>
                                    <option value="outpatient" <?php echo e(old('serviceType') == 'outpatient' ? 'selected' : ''); ?>>Outpatient</option>
                                    <option value="emergency" <?php echo e(old('serviceType') == 'emergency' ? 'selected' : ''); ?>>Emergency</option>
                                    <option value="diagnostic" <?php echo e(old('serviceType') == 'diagnostic' ? 'selected' : ''); ?>>Diagnostic</option>
                                    <option value="pharmacy" <?php echo e(old('serviceType') == 'pharmacy' ? 'selected' : ''); ?>>Pharmacy</option>
                                    <option value="dental" <?php echo e(old('serviceType') == 'dental' ? 'selected' : ''); ?>>Dental</option>
                                    <option value="optical" <?php echo e(old('serviceType') == 'optical' ? 'selected' : ''); ?>>Optical</option>
                                </select>
                                <?php $__errorArgs = ['serviceType'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6">
                                <label for="providerType" class="form-label required">Provider Type</label>
                                <select class="form-select <?php $__errorArgs = ['providerType'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="providerType" name="providerType" required>
                                    <option value="">Select Provider Type</option>
                                    <option value="hospital" <?php echo e(old('providerType') == 'hospital' ? 'selected' : ''); ?>>Hospital</option>
                                    <option value="clinic" <?php echo e(old('providerType') == 'clinic' ? 'selected' : ''); ?>>Clinic</option>
                                    <option value="pharmacy" <?php echo e(old('providerType') == 'pharmacy' ? 'selected' : ''); ?>>Pharmacy</option>
                                    <option value="laboratory" <?php echo e(old('providerType') == 'laboratory' ? 'selected' : ''); ?>>Laboratory</option>
                                    <option value="imaging_center" <?php echo e(old('providerType') == 'imaging_center' ? 'selected' : ''); ?>>Imaging Center</option>
                                    <option value="dental_clinic" <?php echo e(old('providerType') == 'dental_clinic' ? 'selected' : ''); ?>>Dental Clinic</option>
                                    <option value="optical_shop" <?php echo e(old('providerType') == 'optical_shop' ? 'selected' : ''); ?>>Optical Shop</option>
                                </select>
                                <?php $__errorArgs = ['providerType'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="claimraisedby" class="form-label required">Claim Raised By</label>
                                <input type="text" class="form-control <?php $__errorArgs = ['claimraisedby'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="claimraisedby" name="claimraisedby" value="<?php echo e(old('claimraisedby', auth()->user()->name)); ?>" required>
                                <?php $__errorArgs = ['claimraisedby'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-4">
                                <label for="claims_from" class="form-label required">Claims Period From</label>
                                <input type="date" class="form-control <?php $__errorArgs = ['claims_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="claims_from" name="claims_from" value="<?php echo e(old('claims_from')); ?>" required>
                                <?php $__errorArgs = ['claims_from'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-4">
                                <label for="claims_to" class="form-label required">Claims Period To</label>
                                <input type="date" class="form-control <?php $__errorArgs = ['claims_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="claims_to" name="claims_to" value="<?php echo e(old('claims_to')); ?>" required>
                                <?php $__errorArgs = ['claims_to'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <!-- File Upload -->
                        <div class="mb-4">
                            <label for="attachments" class="form-label required">Supporting Documents</label>
                            <input type="file" class="form-control <?php $__errorArgs = ['attachments'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   id="attachments" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required>
                            <div class="form-text">
                                Upload supporting documents (PDF, Images, Word documents). Maximum 5MB per file. At least one file is required.
                            </div>
                            <?php $__errorArgs = ['attachments'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            <?php if($errors->has('attachments.*')): ?>
                                <div class="invalid-feedback d-block">
                                    <?php $__currentLoopData = $errors->get('attachments.*'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php echo e($message); ?><br>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?php echo e(route('claims.index')); ?>" class="btn btn-outline-secondary me-md-2">
                                <i class="fas fa-times me-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-paper-plane me-1"></i> Submit Claim
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Claim Guidelines -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 bg-light">
                <div class="card-header bg-info text-white">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        Claim Guidelines
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="text-primary">Required Information</h6>
                        <ul class="list-unstyled small">
                            <li><i class="fas fa-check text-success me-2"></i>Valid invoice number</li>
                            <li><i class="fas fa-check text-success me-2"></i>Invoice date</li>
                            <li><i class="fas fa-check text-success me-2"></i>Claim amount</li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-primary">Accepted Documents</h6>
                        <ul class="list-unstyled small">
                            <li><i class="fas fa-file-pdf text-danger me-2"></i>PDF documents</li>
                            <li><i class="fas fa-image text-info me-2"></i>Images (JPG, PNG)</li>
                            <li><i class="fas fa-file-word text-primary me-2"></i>Word documents</li>
                        </ul>
                    </div>

                    <div class="mb-3">
                        <h6 class="text-primary">Processing Time</h6>
                        <p class="small text-muted">
                            Claims are typically processed within 5-7 business days.
                            You will receive email notifications about status updates.
                        </p>
                    </div>

                    <div class="alert alert-warning">
                        <small>
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Important:</strong> Ensure all information is accurate before submitting.
                            Claims with incorrect information may be delayed.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Form validation and submission
    document.getElementById('claimForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;

        // Disable submit button and show loading state
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Submitting...';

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

        // Check if at least one file is selected
        if (files.length === 0) {
            return; // Allow empty selection for now, server validation will catch it
        }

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
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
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
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/Claims/create.blade.php ENDPATH**/ ?>