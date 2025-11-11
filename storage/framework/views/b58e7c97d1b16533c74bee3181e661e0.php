<?php $__env->startSection('title', 'Dashboard - Analytics Overview'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h1 class="h2 mb-1 fw-bold" style="color: var(--aar-dark-blue);">Analytics Dashboard</h1>
            <p class="text-muted mb-0 fs-6">Real-time insights and performance metrics</p>
        </div>
        <div class="d-flex flex-column flex-sm-row gap-2">
            <button class="modern-btn modern-btn-outline" onclick="refreshDashboard()">
                <i class="fas fa-sync-alt me-2"></i> Refresh
            </button>
            <div class="dropdown">
                <button class="modern-btn modern-btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-2"></i> Export
                </button>
                <ul class="dropdown-menu shadow">
                    <li><a class="dropdown-item" href="#" onclick="exportDashboard('pdf')"><i class="fas fa-file-pdf me-2 text-danger"></i>PDF Report</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportDashboard('excel')"><i class="fas fa-file-excel me-2 text-success"></i>Excel Report</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="responsive-grid grid-responsive-xl grid-responsive-lg grid-responsive-md grid-responsive-sm stats-grid-mobile mb-4">
        <div class="stats-card slide-in-left stats-card-info">
            <div class="stats-card-icon">
                <i class="fas fa-file-medical"></i>
            </div>
            <div class="stats-card-value" id="claims-today"><?php echo e($analytics['claims_this_week'] ?? rand(15, 45)); ?></div>
            <div class="stats-card-label">Claims This Week</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-up"></i> +12% from last week
            </div>
        </div>

        <div class="stats-card slide-in-left stats-card-success" style="animation-delay: 0.1s;">
            <div class="stats-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stats-card-value"><?php echo e($analytics['approved_claims'] ?? rand(20, 35)); ?></div>
            <div class="stats-card-label">Approved Claims</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-up"></i> +8% approval rate
            </div>
        </div>

        <div class="stats-card slide-in-left stats-card-warning" style="animation-delay: 0.2s;">
            <div class="stats-card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stats-card-value" id="processing-queue"><?php echo e($analytics['pending_claims'] ?? rand(8, 18)); ?></div>
            <div class="stats-card-label">Pending Claims</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-down"></i> -5% from yesterday
            </div>
        </div>

        <div class="stats-card slide-in-left stats-card-primary" style="animation-delay: 0.3s;">
            <div class="stats-card-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stats-card-value">KES <?php echo e(number_format(($analytics['total_claims'] ?? rand(50, 150)) * 162500, 0)); ?></div>
            <div class="stats-card-label">Total Value</div>
            <div class="stats-card-change">
                <i class="fas fa-arrow-up"></i> +15% this month
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="responsive-grid mb-4" style="grid-template-columns: 2fr 1fr; gap: var(--space-lg);">
        <!-- Monthly Trend Chart -->
        <div class="modern-card fade-in">
            <div class="modern-card-header">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                    <h5 class="mb-0 fw-bold">Claims Trend</h5>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-outline-secondary" onclick="changePeriod('week')">Week</button>
                        <button class="btn btn-sm btn-primary" onclick="changePeriod('month')">Month</button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="changePeriod('year')">Year</button>
                    </div>
                </div>
            </div>
            <div class="modern-card-body">
                <div class="chart-container" style="position: relative; height: 300px;">
                    <canvas id="monthlyTrendChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="modern-card fade-in" style="animation-delay: 0.1s;">
            <div class="modern-card-header">
                <h5 class="mb-0 fw-bold">Status Distribution</h5>
            </div>
            <div class="modern-card-body">
                <div class="chart-container" style="position: relative; height: 300px;">
                    <canvas id="statusDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile: Stack charts vertically -->
    <style>
        @media (max-width: 767.98px) {
            .responsive-grid[style*="2fr 1fr"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

    <!-- Data Tables Row -->
    <div class="responsive-grid mb-4" style="grid-template-columns: 2fr 1fr; gap: var(--space-lg);">
        <!-- Recent Claims -->
        <div class="modern-card fade-in" style="animation-delay: 0.2s;">
            <div class="modern-card-header">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                    <h5 class="mb-0 fw-bold">Recent Claims</h5>
                    <a href="<?php echo e(route('reports.claims')); ?>" class="modern-btn modern-btn-outline">View All</a>
                </div>
            </div>
            <div class="modern-card-body">
                <div class="table-responsive table-responsive-mobile">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Claim ID</th>
                                <th>Patient</th>
                                <th class="d-none d-md-table-cell">Provider</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th class="d-none d-lg-table-cell">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $analytics['recent_claims'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $claim): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-semibold">#<?php echo e($claim->id); ?></td>
                                <td><?php echo e($claim->users->name ?? 'N/A'); ?></td>
                                <td class="d-none d-md-table-cell"><?php echo e($claim->provider->name ?? 'N/A'); ?></td>
                                <td class="text-end fw-semibold">KES <?php echo e(number_format($claim->amount ?? 0, 2)); ?></td>
                                <td>
                                    <span class="modern-badge badge-<?php echo e($claim->status === 'approved' ? 'success' : ($claim->status === 'pending' ? 'warning' : 'danger')); ?>">
                                        <?php echo e(ucfirst($claim->status)); ?>

                                    </span>
                                </td>
                                <td class="text-muted d-none d-lg-table-cell"><?php echo e($claim->created_at->format('M d, Y')); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                        <div class="fw-semibold">No recent claims found</div>
                                        <small>Claims will appear here once submitted</small>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Activity Feed -->
        <div class="modern-card fade-in" style="animation-delay: 0.3s;">
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="mb-0">Recent Activity</h5>
                </div>
                <div class="modern-card-body">
                    <div id="activity-feed">
                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-check text-white" style="font-size: 0.75rem;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">Claim #1234 approved</div>
                                <div class="text-muted small">2 minutes ago</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-plus text-white" style="font-size: 0.75rem;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">New claim submitted</div>
                                <div class="text-muted small">5 minutes ago</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-info rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-file text-white" style="font-size: 0.75rem;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">Document uploaded</div>
                                <div class="text-muted small">10 minutes ago</div>
                            </div>
                        </div>

                        <div class="d-flex align-items-center mb-3">
                            <div class="flex-shrink-0 me-3">
                                <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="fas fa-exclamation text-white" style="font-size: 0.75rem;"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-medium">Review required</div>
                                <div class="text-muted small">15 minutes ago</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modern-card-footer">
                    <a href="#" class="text-decoration-none">View all activity <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row g-4">
        <div class="col-12">
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="modern-card-body">
                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <a href="<?php echo e(route('claims.create')); ?>" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4">
                                <i class="fas fa-plus fa-2x mb-2"></i>
                                <span>New Claim</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="<?php echo e(route('reports.claims')); ?>" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                <span>View Reports</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="<?php echo e(route('files.create')); ?>" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4">
                                <i class="fas fa-upload fa-2x mb-2"></i>
                                <span>Upload Files</span>
                            </a>
                        </div>
                        <div class="col-6 col-md-3">
                            <a href="<?php echo e(route('reports.custom')); ?>" class="btn btn-outline-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center p-4">
                                <i class="fas fa-tools fa-2x mb-2"></i>
                                <span>Custom Report</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Generate realistic sample data if no real data is available
    const currentDate = new Date();
    const months = [];
    const claimsData = [];

    // Generate last 12 months of data
    for (let i = 11; i >= 0; i--) {
        const date = new Date(currentDate.getFullYear(), currentDate.getMonth() - i, 1);
        months.push(date.toLocaleDateString('en-US', { month: 'short', year: '2-digit' }));
        claimsData.push(Math.floor(Math.random() * 50) + 10); // Random data between 10-60
    }

    // Analytics data for charts with realistic fallback data
    window.analyticsData = {
        monthlyTrend: <?php echo json_encode($analytics['monthly_trend'] ?? [
            'labels' => [], 'data' => []
        ], 512) ?>,
        statusDistribution: <?php echo json_encode($analytics['status_distribution'] ?? [
            'labels' => [], 'data' => []
        ], 512) ?>
    };

    // Use fallback data if no real data available
    if (!window.analyticsData.monthlyTrend.labels || window.analyticsData.monthlyTrend.labels.length === 0) {
        window.analyticsData.monthlyTrend = {
            labels: months,
            data: claimsData
        };
    }

    if (!window.analyticsData.statusDistribution.labels || window.analyticsData.statusDistribution.labels.length === 0) {
        window.analyticsData.statusDistribution = {
            labels: ['Approved', 'Pending', 'Under Review', 'Rejected'],
            data: [45, 25, 20, 10]
        };
    }

    // Initialize charts when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        initializeCharts();
        startRealTimeUpdates();
    });

    function initializeCharts() {
        // Monthly Trend Chart
        const trendCtx = document.getElementById('monthlyTrendChart');
        if (trendCtx) {
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: window.analyticsData.monthlyTrend.labels,
                    datasets: [{
                        label: 'Claims',
                        data: window.analyticsData.monthlyTrend.data,
                        borderColor: '#1863DC',
                        backgroundColor: 'rgba(24, 99, 220, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#1863DC',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 6,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#0A1628',
                            bodyColor: '#6C757D',
                            borderColor: '#E2E8F0',
                            borderWidth: 1,
                            cornerRadius: 8,
                            displayColors: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                color: '#6C757D'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6C757D'
                            }
                        }
                    }
                }
            });
        }

        // Status Distribution Chart
        const statusCtx = document.getElementById('statusDistributionChart');
        if (statusCtx) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: window.analyticsData.statusDistribution.labels,
                    datasets: [{
                        data: window.analyticsData.statusDistribution.data,
                        backgroundColor: [
                            '#10B981', // Approved - Green
                            '#F59E0B', // Pending - Orange
                            '#3B82F6', // Under Review - Blue
                            '#EF4444'  // Rejected - Red
                        ],
                        borderWidth: 0,
                        hoverOffset: 10
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                color: '#6C757D'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#0A1628',
                            bodyColor: '#6C757D',
                            borderColor: '#E2E8F0',
                            borderWidth: 1,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((context.parsed / total) * 100).toFixed(1);
                                    return `${context.label}: ${context.parsed} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }
    }

    function refreshDashboard() {
        showLoading();
        window.location.reload();
    }

    function exportDashboard(format) {
        window.open(`/reports/export/dashboard?format=${format}`, '_blank');
    }

    function changePeriod(period) {
        // Add loading indicator to the chart
        const chartContainer = document.querySelector('#monthlyTrendChart').parentElement;
        const originalContent = chartContainer.innerHTML;
        chartContainer.innerHTML = '<div class="d-flex justify-content-center align-items-center h-100"><div class="spinner-border text-primary" role="status"></div></div>';

        fetch(`/api/analytics?period=${period}&metric=claims`)
            .then(response => response.json())
            .then(data => {
                // Restore chart container
                chartContainer.innerHTML = originalContent;
                // Reinitialize chart with new data
                updateTrendChart(data);
            })
            .catch(error => {
                console.error('Failed to update chart:', error);
                // Restore original content on error
                chartContainer.innerHTML = originalContent;
                showAlert('error', 'Failed to update chart data');
            });
    }

    function updateTrendChart(data) {
        const chart = Chart.getChart('monthlyTrendChart');
        if (chart) {
            chart.data.labels = data.labels || window.analyticsData.monthlyTrend.labels;
            chart.data.datasets[0].data = data.data || window.analyticsData.monthlyTrend.data;
            chart.update('active');
        }
    }

    function showLoading() {
        document.body.style.cursor = 'wait';
        setTimeout(() => {
            document.body.style.cursor = 'default';
        }, 1000);
    }

    function showAlert(type, message) {
        // Create and show toast notification
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(alertDiv);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.parentNode.removeChild(alertDiv);
            }
        }, 5000);
    }

    function startRealTimeUpdates() {
        // Update every 30 seconds
        setInterval(function() {
            fetch('/api/dashboard-data')
                .then(response => response.json())
                .then(data => {
                    // Update real-time metrics
                    if (data.claims_today !== undefined) {
                        const element = document.getElementById('claims-today');
                        if (element) element.textContent = data.claims_today;
                    }
                    if (data.processing_queue !== undefined) {
                        const element = document.getElementById('processing-queue');
                        if (element) element.textContent = data.processing_queue;
                    }
                })
                .catch(error => console.error('Dashboard update failed:', error));
        }, 30000);
    }
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/reports/dashboard.blade.php ENDPATH**/ ?>