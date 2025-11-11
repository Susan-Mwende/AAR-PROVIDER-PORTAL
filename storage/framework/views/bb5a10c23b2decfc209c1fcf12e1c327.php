<?php $__env->startSection('title', 'Providers Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="fade-in">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 font-bold text-gray-900">Providers Management</h1>
            <p class="text-muted mb-0">Manage and approve provider registrations</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary btn-sm" onclick="location.reload()">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </button>
            <a href="<?php echo e(route('providers.create')); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Add Provider
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <?php if(session('message')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('message')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Providers Statistics -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stats-card bg-gradient-primary">
                <div class="stats-card-icon">
                    <i class="fas fa-hospital"></i>
                </div>
                <div class="stats-card-value"><?php echo e(isset($providers) ? $providers->total() : (isset($users) ? $users->count() : 0)); ?></div>
                <div class="stats-card-label">Pending Approval</div>
            </div>
        </div>
    </div>

    <!-- Providers Table -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">
                    <i class="fas fa-hospital me-2 text-primary"></i>
                    Provider Applications
                </h5>
                <div class="d-flex gap-2">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Search providers...">
                    </div>
                    <select class="form-select form-select-sm" id="statusFilter" style="width: 150px;">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if((isset($providers) && $providers->count() > 0) || (isset($users) && $users->count() > 0)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="providersTable">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 ps-4">Provider</th>
                                <th class="border-0">Code</th>
                                <th class="border-0">Type</th>
                                <th class="border-0">Email</th>
                                <th class="border-0">Status</th>
                                <th class="border-0">Registration Date</th>
                                <th class="border-0 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = (isset($providers) ? $providers : $users); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $provider): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                <div class="avatar-initial rounded-circle bg-primary">
                                                    <i class="fas fa-hospital"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?php echo e($provider->name ?? $provider->pname); ?></div>
                                                <small class="text-muted"><?php echo e($provider->slug ?? 'N/A'); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?php echo e($provider->pcode ?? 'N/A'); ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo e($provider->ptype ?? 'N/A'); ?></span>
                                    </td>
                                    <td><?php echo e($provider->email); ?></td>
                                    <td>
                                        <?php if($provider->approved_at): ?>
                                            <span class="badge bg-success">Approved</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?php echo e($provider->created_at->format('M d, Y')); ?></small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <?php if(!$provider->approved_at): ?>
                                                <form action="<?php echo e(route('users.approve', $provider->id)); ?>" method="POST" class="d-inline">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="btn btn-sm btn-success"
                                                            onclick="return confirm('Are you sure you want to approve this provider?')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <a href="<?php echo e(route('providers.show', $provider->id)); ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo e(route('providers.edit', $provider->id)); ?>" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if(isset($providers) && method_exists($providers, 'links')): ?>
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                Showing <?php echo e($providers->firstItem()); ?> to <?php echo e($providers->lastItem()); ?> of <?php echo e($providers->total()); ?> providers
                            </div>
                            <?php echo e($providers->links()); ?>

                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-5">
                    <div class="mb-3">
                        <i class="fas fa-hospital fa-3x text-muted"></i>
                    </div>
                    <h5 class="text-muted">No Providers Found</h5>
                    <p class="text-muted mb-4">There are no provider applications to review at the moment.</p>
                    <a href="<?php echo e(route('providers.create')); ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i> Add First Provider
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#providersTable tbody tr');

        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });

    // Status filter
    document.getElementById('statusFilter').addEventListener('change', function() {
        const status = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#providersTable tbody tr');

        tableRows.forEach(row => {
            if (!status) {
                row.style.display = '';
            } else {
                const statusBadge = row.querySelector('.badge').textContent.toLowerCase();
                row.style.display = statusBadge.includes(status) ? '' : 'none';
            }
        });
    });
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\MODERNIZED_PROJECT\resources\views/Providers/index.blade.php ENDPATH**/ ?>