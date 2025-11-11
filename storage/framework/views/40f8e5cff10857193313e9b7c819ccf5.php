<?php $__env->startSection('title', 'My Claims'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">
                <i class="fas fa-file-medical me-3"></i>My Claims
            </h1>
            <p class="text-muted mb-0 fs-6">View and manage your insurance claims</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <form method="GET" action="<?php echo e(route('claims.index')); ?>" class="d-inline">
                <div class="input-group" style="width: 250px;">
                    <input type="text" class="form-control" name="search" placeholder="Search claims..."
                           value="<?php echo e(request('search')); ?>">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
            <a href="<?php echo e(route('claims.create')); ?>" class="modern-btn modern-btn-primary">
                <i class="fas fa-plus me-2"></i> New Claim
            </a>
        </div>
    </div>

    <!-- Claims Statistics -->
    <div class="responsive-grid grid-responsive-xl grid-responsive-lg grid-responsive-md grid-responsive-sm stats-grid-mobile mb-4">
        <div class="stats-card slide-in-left stats-card-info">
            <div class="stats-card-icon">
                <i class="fas fa-file-medical"></i>
            </div>
            <div class="stats-card-value"><?php echo e($myClaims->total() ?? 0); ?></div>
            <div class="stats-card-label">Total Claims</div>
            <div class="stats-card-change">
                <i class="fas fa-chart-bar"></i> All claims
            </div>
        </div>

        <div class="stats-card slide-in-left stats-card-success" style="animation-delay: 0.1s;">
            <div class="stats-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stats-card-value"><?php echo e($myClaims->where('status', 'approved')->count() ?? 0); ?></div>
            <div class="stats-card-label">Approved Claims</div>
            <div class="stats-card-change">
                <i class="fas fa-check"></i> Completed
            </div>
        </div>

        <div class="stats-card slide-in-left stats-card-warning" style="animation-delay: 0.2s;">
            <div class="stats-card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stats-card-value"><?php echo e($myClaims->where('status', 'pending')->count() ?? 0); ?></div>
            <div class="stats-card-label">Pending Claims</div>
            <div class="stats-card-change">
                <i class="fas fa-hourglass-half"></i> In review
            </div>
        </div>

        <div class="stats-card slide-in-left stats-card-primary" style="animation-delay: 0.3s;">
            <div class="stats-card-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stats-card-value">$<?php echo e(number_format($myClaims->sum('amount') ?? 0, 2)); ?></div>
            <div class="stats-card-label">Total Amount</div>
            <div class="stats-card-change">
                <i class="fas fa-money-bill-wave"></i> USD
            </div>
        </div>
    </div>

    <!-- Claims Table -->
    <div class="modern-card fade-in" style="animation-delay: 0.4s;">
        <div class="modern-card-header">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-history me-2"></i>Claims History
                </h5>
                <div class="d-flex gap-2">
                    <select class="form-select form-select-sm" id="statusFilter" style="width: 150px;">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                    <button class="btn btn-outline-primary btn-sm" onclick="location.reload()">
                        <i class="fas fa-sync-alt"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="modern-card-body">
            <?php if($myClaims && $myClaims->count() > 0): ?>
                <div class="table-responsive table-responsive-mobile">
                    <table class="modern-table" id="claimsTable">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th class="d-none d-md-table-cell">Date</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="d-none d-lg-table-cell">Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $myClaims; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $claim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                                 style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--aar-primary-blue), var(--aar-electric-blue)); color: white;">
                                                <i class="fas fa-file-invoice"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo e($claim->Invoice ?? $claim->invoice ?? 'N/A'); ?></div>
                                                <small class="text-muted">Claim #<?php echo e($claim->id); ?></small>
                                                <div class="d-md-none">
                                                    <small class="text-muted d-block"><?php echo e(\Carbon\Carbon::parse($claim->invoice_date ?? $claim->date)->format('M d, Y')); ?></small>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="d-none d-md-table-cell">
                                        <span class="text-muted"><?php echo e(\Carbon\Carbon::parse($claim->invoice_date ?? $claim->date)->format('M d, Y')); ?></span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-success">$<?php echo e(number_format($claim->amount ?? $claim->Amount ?? 0, 2)); ?></span>
                                    </td>
                                    <td>
                                        <?php
                                            $status = $claim->status ?? 'pending';
                                            $badgeClass = match($status) {
                                                'approved' => 'badge-success',
                                                'rejected' => 'badge-danger',
                                                'processing' => 'badge-info',
                                                default => 'badge-warning'
                                            };
                                        ?>
                                        <span class="modern-badge <?php echo e($badgeClass); ?>"><?php echo e(ucfirst($status)); ?></span>
                                        <div class="d-lg-none">
                                            <small class="text-muted d-block mt-1"><?php echo e($claim->created_at->format('M d, Y H:i')); ?></small>
                                        </div>
                                    </td>
                                    <td class="d-none d-lg-table-cell">
                                        <small class="text-muted"><?php echo e($claim->created_at->format('M d, Y H:i')); ?></small>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="<?php echo e(route('claims.show', $claim->slug)); ?>"
                                               class="btn btn-sm btn-outline-primary"
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if(($claim->status ?? 'pending') === 'pending'): ?>
                                                <a href="<?php echo e(route('claims.edit', $claim->slug)); ?>"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Edit Claim">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-outline-info"
                                                    onclick="downloadClaim(<?php echo e($claim->id); ?>)"
                                                    title="Download">
                                                <i class="fas fa-download"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if(method_exists($myClaims, 'links')): ?>
                    <div class="modern-card-footer">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small order-2 order-sm-1">
                                <i class="fas fa-info-circle me-1"></i>
                                Showing <?php echo e($myClaims->firstItem()); ?> to <?php echo e($myClaims->lastItem()); ?> of <?php echo e($myClaims->total()); ?> claims
                            </div>
                            <div class="order-1 order-sm-2">
                                <?php echo e($myClaims->links()); ?>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state-container text-center py-5">
                    <div class="empty-state-icon mb-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center"
                             style="width: 120px; height: 120px; background: linear-gradient(135deg, var(--aar-light-blue), var(--aar-electric-blue)); opacity: 0.1;">
                            <i class="fas fa-file-medical fa-3x" style="color: var(--aar-primary-blue);"></i>
                        </div>
                    </div>
                    <h4 class="fw-bold mb-3" style="color: var(--aar-dark-blue);">No Claims Found</h4>
                    <p class="text-muted mb-4 fs-6 mx-auto" style="max-width: 400px;">
                        You haven't submitted any claims yet. Start by creating your first claim to track your insurance submissions and manage your reimbursements.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="<?php echo e(route('claims.create')); ?>" class="modern-btn modern-btn-primary">
                            <i class="fas fa-plus me-2"></i> Submit First Claim
                        </a>
                        <a href="#" class="modern-btn modern-btn-outline" onclick="location.reload()">
                            <i class="fas fa-sync-alt me-2"></i> Refresh
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize claims page functionality
        initializeClaimsPage();
    });

    function initializeClaimsPage() {
        // Status filter functionality with smooth transitions
        const statusFilter = document.getElementById('statusFilter');
        if (statusFilter) {
            statusFilter.addEventListener('change', function() {
                const status = this.value.toLowerCase();
                const tableRows = document.querySelectorAll('#claimsTable tbody tr');

                tableRows.forEach((row, index) => {
                    if (!status) {
                        // Show all rows with staggered animation
                        setTimeout(() => {
                            row.style.opacity = '0';
                            row.style.display = '';
                            row.style.transition = 'opacity 0.3s ease';
                            setTimeout(() => row.style.opacity = '1', 10);
                        }, index * 50);
                    } else {
                        const statusBadge = row.querySelector('.modern-badge');
                        if (statusBadge && statusBadge.textContent.toLowerCase().includes(status)) {
                            // Show matching rows
                            setTimeout(() => {
                                row.style.opacity = '0';
                                row.style.display = '';
                                row.style.transition = 'opacity 0.3s ease';
                                setTimeout(() => row.style.opacity = '1', 10);
                            }, index * 50);
                        } else {
                            // Hide non-matching rows
                            row.style.transition = 'opacity 0.3s ease';
                            row.style.opacity = '0';
                            setTimeout(() => row.style.display = 'none', 300);
                        }
                    }
                });

                // Update filter indicator
                updateFilterIndicator(status);
            });
        }

        // Initialize tooltips for action buttons
        initializeTooltips();

        // Add loading states to buttons
        addButtonLoadingStates();
    }

    // Enhanced download function with loading state
    function downloadClaim(claimId) {
        const button = event.target.closest('button');
        const originalHtml = button.innerHTML;

        // Show loading state
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        button.disabled = true;

        // Simulate download process
        setTimeout(() => {
            window.location.href = `/claims/${claimId}/download`;

            // Reset button after a delay
            setTimeout(() => {
                button.innerHTML = originalHtml;
                button.disabled = false;
            }, 2000);
        }, 500);
    }

    function updateFilterIndicator(status) {
        const existingIndicator = document.querySelector('.filter-indicator');
        if (existingIndicator) {
            existingIndicator.remove();
        }

        if (status) {
            const indicator = document.createElement('small');
            indicator.className = 'filter-indicator text-primary ms-2';
            indicator.innerHTML = `<i class="fas fa-filter me-1"></i>Filtered by: ${status}`;
            document.querySelector('#statusFilter').parentNode.appendChild(indicator);
        }
    }

    function initializeTooltips() {
        // Initialize Bootstrap tooltips for action buttons
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    function addButtonLoadingStates() {
        // Add loading states to form submissions
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                const submitButton = form.querySelector('button[type="submit"]');
                if (submitButton) {
                    const originalHtml = submitButton.innerHTML;
                    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Searching...';
                    submitButton.disabled = true;
                }
            });
        });
    }

    // Enhanced auto-refresh with user preference
    let autoRefreshInterval;
    function toggleAutoRefresh() {
        const isEnabled = localStorage.getItem('claims-auto-refresh') === 'true';

        if (isEnabled) {
            autoRefreshInterval = setInterval(() => {
                const now = new Date();
                console.log(`Auto-refresh at ${now.toLocaleTimeString()}`);

                // Only refresh if user is active (tab is visible)
                if (!document.hidden) {
                    location.reload();
                }
            }, 60000); // 1 minute intervals
        } else if (autoRefreshInterval) {
            clearInterval(autoRefreshInterval);
        }
    }

    // Initialize auto-refresh based on user preference
    toggleAutoRefresh();
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/Claims/index.blade.php ENDPATH**/ ?>