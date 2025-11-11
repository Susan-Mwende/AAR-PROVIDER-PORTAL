<?php $__env->startSection('title', 'Provider Performance Report'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">
                <i class="fas fa-user-md me-3"></i>Provider Performance Report
            </h1>
            <p class="text-muted mb-0 fs-6">Comprehensive provider analytics and performance metrics</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button class="modern-btn modern-btn-outline" onclick="refreshReport()">
                <i class="fas fa-sync-alt me-2"></i> Refresh
            </button>
            <button class="modern-btn modern-btn-secondary" onclick="exportReport()">
                <i class="fas fa-download me-2"></i> Export
            </button>
            <button class="modern-btn modern-btn-primary" data-bs-toggle="modal" data-bs-target="#filterModal">
                <i class="fas fa-filter me-2"></i> Filter
            </button>
        </div>
    </div>

    <!-- Provider Performance Metrics Cards -->
    <div class="responsive-grid grid-responsive-xl grid-responsive-lg grid-responsive-md grid-responsive-sm stats-grid-mobile mb-4">
        <div class="stats-card slide-in-left">
            <div class="stats-card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stats-card-value">147</div>
            <div class="stats-card-label">Active Providers</div>
            <div class="stats-card-change text-success">
                <i class="fas fa-arrow-up"></i> +8 new
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); animation-delay: 0.1s;">
            <div class="stats-card-icon">
                <i class="fas fa-star"></i>
            </div>
            <div class="stats-card-value">4.7</div>
            <div class="stats-card-label">Avg. Rating</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-up"></i> +0.3
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); animation-delay: 0.2s;">
            <div class="stats-card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stats-card-value">2.4</div>
            <div class="stats-card-label">Avg. Response (hrs)</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-down"></i> -0.6 hrs
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); animation-delay: 0.3s;">
            <div class="stats-card-icon">
                <i class="fas fa-percentage"></i>
            </div>
            <div class="stats-card-value">96.2%</div>
            <div class="stats-card-label">Completion Rate</div>
            <div class="stats-card-change text-success">
                <i class="fas fa-arrow-up"></i> +1.8%
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Performance Chart -->
        <div class="col-lg-8">
            <div class="modern-card fade-in">
                <div class="modern-card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-bar me-2"></i>Performance Trends
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="chart-container" style="height: 400px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-radius: 8px;">
                        <div class="text-center">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Performance Chart</h5>
                            <p class="text-muted">Chart implementation pending</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Performers -->
        <div class="col-lg-4">
            <div class="modern-card fade-in" style="animation-delay: 0.1s;">
                <div class="modern-card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-trophy me-2"></i>Top Performers
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="d-grid gap-3">
                        <div class="d-flex align-items-center p-3 rounded" style="background: rgba(16, 185, 129, 0.1);">
                            <div class="me-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: #10b981; color: white;">
                                    <i class="fas fa-trophy"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Dr. Sarah Johnson</div>
                                <small class="text-muted">98.5% completion rate</small>
                            </div>
                            <div class="text-success fw-bold">4.9</div>
                        </div>

                        <div class="d-flex align-items-center p-3 rounded" style="background: rgba(59, 130, 246, 0.1);">
                            <div class="me-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: #3b82f6; color: white;">
                                    <i class="fas fa-medal"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Dr. Michael Chen</div>
                                <small class="text-muted">97.2% completion rate</small>
                            </div>
                            <div class="text-primary fw-bold">4.8</div>
                        </div>

                        <div class="d-flex align-items-center p-3 rounded" style="background: rgba(245, 158, 11, 0.1);">
                            <div class="me-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                     style="width: 40px; height: 40px; background: #f59e0b; color: white;">
                                    <i class="fas fa-award"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-semibold">Dr. Emily Rodriguez</div>
                                <small class="text-muted">96.8% completion rate</small>
                            </div>
                            <div class="text-warning fw-bold">4.7</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Provider Performance Table -->
    <div class="modern-card fade-in mt-4" style="animation-delay: 0.2s;">
        <div class="modern-card-header">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-table me-2"></i>Provider Performance Details
                </h5>
                <div class="d-flex gap-2">
                    <div class="input-group" style="width: 250px;">
                        <input type="text" class="form-control" placeholder="Search providers..." id="providerSearch">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modern-card-body">
            <div class="table-responsive table-responsive-mobile">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Provider</th>
                            <th>Specialty</th>
                            <th class="d-none d-md-table-cell">Cases</th>
                            <th>Rating</th>
                            <th class="d-none d-lg-table-cell">Response Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center me-3"
                                         style="width: 32px; height: 32px; font-size: 14px;">
                                        SJ
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Dr. Sarah Johnson</div>
                                        <small class="text-muted">ID: PR001</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="modern-badge badge-info">Cardiology</span>
                            </td>
                            <td class="d-none d-md-table-cell fw-semibold">234</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-semibold me-2">4.9</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="text-success">1.2 hrs</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Contact">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                         style="width: 32px; height: 32px; font-size: 14px;">
                                        MC
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Dr. Michael Chen</div>
                                        <small class="text-muted">ID: PR002</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="modern-badge badge-warning">Orthopedics</span>
                            </td>
                            <td class="d-none d-md-table-cell fw-semibold">189</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-semibold me-2">4.8</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="text-success">1.8 hrs</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Contact">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center me-3"
                                         style="width: 32px; height: 32px; font-size: 14px;">
                                        ER
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Dr. Emily Rodriguez</div>
                                        <small class="text-muted">ID: PR003</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="modern-badge badge-success">Neurology</span>
                            </td>
                            <td class="d-none d-md-table-cell fw-semibold">156</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-semibold me-2">4.7</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="text-warning">2.4 hrs</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-success">Active</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Contact">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-3"
                                         style="width: 32px; height: 32px; font-size: 14px;">
                                        DW
                                    </div>
                                    <div>
                                        <div class="fw-semibold">Dr. David Wilson</div>
                                        <small class="text-muted">ID: PR004</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="modern-badge badge-secondary">Dermatology</span>
                            </td>
                            <td class="d-none d-md-table-cell fw-semibold">98</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="fw-semibold me-2">4.5</span>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="far fa-star"></i>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="text-danger">4.1 hrs</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-warning">Under Review</span>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" title="Contact">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted small">
                    Showing 1-4 of 147 providers
                </div>
                <nav aria-label="Provider pagination">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active">
                            <a class="page-link" href="#">1</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">2</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">3</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel">
                        <i class="fas fa-filter me-2"></i>Filter Providers
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="specialty" class="form-label">Specialty</label>
                            <select class="form-select" id="specialty">
                                <option value="all">All Specialties</option>
                                <option value="cardiology">Cardiology</option>
                                <option value="orthopedics">Orthopedics</option>
                                <option value="neurology">Neurology</option>
                                <option value="dermatology">Dermatology</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status">
                                <option value="all">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="under_review">Under Review</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="rating" class="form-label">Minimum Rating</label>
                            <select class="form-select" id="rating">
                                <option value="0">All Ratings</option>
                                <option value="4.5">4.5+ Stars</option>
                                <option value="4.0">4.0+ Stars</option>
                                <option value="3.5">3.5+ Stars</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary">Apply Filters</button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Refresh report function
    function refreshReport() {
        window.location.reload();
    }

    // Export report function
    function exportReport() {
        // Implement export functionality
        alert('Export functionality will be implemented');
    }

    // Search functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('providerSearch');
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/reports/provider-performance.blade.php ENDPATH**/ ?>