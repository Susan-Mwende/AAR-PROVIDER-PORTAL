<?php $__env->startSection('title', 'Financial Summary Report'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">
                <i class="fas fa-chart-line me-3"></i>Financial Summary Report
            </h1>
            <p class="text-muted mb-0 fs-6">Comprehensive financial analytics and performance metrics</p>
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

    <!-- Financial Metrics Cards -->
    <div class="responsive-grid grid-responsive-xl grid-responsive-lg grid-responsive-md grid-responsive-sm stats-grid-mobile mb-4">
        <div class="stats-card slide-in-left">
            <div class="stats-card-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stats-card-value">$2.4M</div>
            <div class="stats-card-label">Total Revenue</div>
            <div class="stats-card-change text-success">
                <i class="fas fa-arrow-up"></i> +12.5%
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); animation-delay: 0.1s;">
            <div class="stats-card-icon">
                <i class="fas fa-chart-bar"></i>
            </div>
            <div class="stats-card-value">$1.8M</div>
            <div class="stats-card-label">Net Profit</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-up"></i> +8.3%
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); animation-delay: 0.2s;">
            <div class="stats-card-icon">
                <i class="fas fa-receipt"></i>
            </div>
            <div class="stats-card-value">$620K</div>
            <div class="stats-card-label">Total Claims</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-down"></i> -4.2%
            </div>
        </div>

        <div class="stats-card slide-in-left" style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); animation-delay: 0.3s;">
            <div class="stats-card-icon">
                <i class="fas fa-percentage"></i>
            </div>
            <div class="stats-card-value">75%</div>
            <div class="stats-card-label">Profit Margin</div>
            <div class="stats-card-change text-success">
                <i class="fas fa-arrow-up"></i> +2.1%
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Revenue Chart -->
        <div class="col-lg-8">
            <div class="modern-card fade-in">
                <div class="modern-card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-chart-area me-2"></i>Revenue Trends
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="chart-container" style="height: 400px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%); border-radius: 8px;">
                        <div class="text-center">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Revenue Chart</h5>
                            <p class="text-muted">Chart implementation pending</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="col-lg-4">
            <div class="modern-card fade-in" style="animation-delay: 0.1s;">
                <div class="modern-card-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-key me-2"></i>Key Metrics
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="d-grid gap-3">
                        <div class="metric-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Avg. Claim Size</span>
                                <span class="text-success">$4,250</span>
                            </div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 75%"></div>
                            </div>
                        </div>

                        <div class="metric-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Processing Time</span>
                                <span class="text-primary">3.2 days</span>
                            </div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 65%"></div>
                            </div>
                        </div>

                        <div class="metric-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Success Rate</span>
                                <span class="text-info">94.5%</span>
                            </div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-info" style="width: 95%"></div>
                            </div>
                        </div>

                        <div class="metric-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Customer Satisfaction</span>
                                <span class="text-warning">4.8/5.0</span>
                            </div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-warning" style="width: 96%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Financial Table -->
    <div class="modern-card fade-in mt-4" style="animation-delay: 0.2s;">
        <div class="modern-card-header">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                <h5 class="mb-0 fw-bold">
                    <i class="fas fa-table me-2"></i>Financial Breakdown
                </h5>
                <div class="d-flex gap-2">
                    <div class="input-group" style="width: 250px;">
                        <input type="text" class="form-control" placeholder="Search transactions..." id="transactionSearch">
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
                            <th>Period</th>
                            <th>Revenue</th>
                            <th>Claims</th>
                            <th class="d-none d-md-table-cell">Profit</th>
                            <th class="d-none d-lg-table-cell">Margin</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-semibold">October 2025</td>
                            <td class="text-success fw-semibold">$245,600</td>
                            <td class="text-danger">$62,400</td>
                            <td class="d-none d-md-table-cell fw-semibold">$183,200</td>
                            <td class="d-none d-lg-table-cell">
                                <span class="modern-badge badge-success">74.6%</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-success">Current</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">September 2025</td>
                            <td class="text-success fw-semibold">$234,800</td>
                            <td class="text-danger">$58,200</td>
                            <td class="d-none d-md-table-cell fw-semibold">$176,600</td>
                            <td class="d-none d-lg-table-cell">
                                <span class="modern-badge badge-success">75.2%</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-info">Completed</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">August 2025</td>
                            <td class="text-success fw-semibold">$267,300</td>
                            <td class="text-danger">$71,800</td>
                            <td class="d-none d-md-table-cell fw-semibold">$195,500</td>
                            <td class="d-none d-lg-table-cell">
                                <span class="modern-badge badge-success">73.1%</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-info">Completed</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold">July 2025</td>
                            <td class="text-success fw-semibold">$289,400</td>
                            <td class="text-danger">$68,900</td>
                            <td class="d-none d-md-table-cell fw-semibold">$220,500</td>
                            <td class="d-none d-lg-table-cell">
                                <span class="modern-badge badge-success">76.2%</span>
                            </td>
                            <td>
                                <span class="modern-badge badge-info">Completed</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Filter Modal -->
    <div class="modal fade" id="filterModal" tabindex="-1" aria-labelledby="filterModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="filterModalLabel">
                        <i class="fas fa-filter me-2"></i>Filter Report
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="mb-3">
                            <label for="dateRange" class="form-label">Date Range</label>
                            <select class="form-select" id="dateRange">
                                <option value="last_month">Last Month</option>
                                <option value="last_quarter">Last Quarter</option>
                                <option value="last_year">Last Year</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="reportType" class="form-label">Report Type</label>
                            <select class="form-select" id="reportType">
                                <option value="summary">Summary</option>
                                <option value="detailed">Detailed</option>
                                <option value="comparison">Comparison</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="category" class="form-label">Category</label>
                            <select class="form-select" id="category">
                                <option value="all">All Categories</option>
                                <option value="revenue">Revenue Only</option>
                                <option value="claims">Claims Only</option>
                                <option value="profit">Profit Analysis</option>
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
        const searchInput = document.getElementById('transactionSearch');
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
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/reports/financial-summary.blade.php ENDPATH**/ ?>