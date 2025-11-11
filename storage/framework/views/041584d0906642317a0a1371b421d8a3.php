<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', config('app.name', 'Modern Portal')); ?></title>

    <!-- Preconnect for faster font loading -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Modern fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js for data visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">

    <!-- Custom CSS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css']); ?>

    <!-- Modern Dashboard CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/modern-dashboard.css')); ?>">

    <!-- Additional page-specific styles -->
    <?php echo $__env->yieldPushContent('styles'); ?>

    <style>
        :root {
            --primary-color: #6366f1;
            --secondary-color: #64748b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --info-color: #3b82f6;
            --dark-color: #1e293b;
            --light-color: #f8fafc;
            --font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --border-radius: 0.5rem;
            --box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --box-shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: var(--font-family);
            background-color: #f8fafc;
            color: #334155;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            box-shadow: var(--box-shadow-lg);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: var(--border-radius);
            margin: 0.25rem 0;
            transition: all 0.3s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: var(--box-shadow-lg);
        }

        .btn {
            border-radius: var(--border-radius);
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .stats-card h3 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stats-card p {
            opacity: 0.9;
            margin-bottom: 0;
        }

        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .table thead th {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
            color: #475569;
        }

        .badge {
            font-weight: 500;
            padding: 0.375rem 0.75rem;
        }

        .loading-spinner {
            display: none;
        }

        .loading-spinner.show {
            display: inline-block;
        }

        /* Dark mode support */
        [data-bs-theme="dark"] {
            --bs-body-bg: #0f172a;
            --bs-body-color: #e2e8f0;
        }

        [data-bs-theme="dark"] .card {
            background-color: #1e293b;
            border-color: #334155;
        }

        [data-bs-theme="dark"] .table thead th {
            background-color: #1e293b;
            border-color: #334155;
            color: #e2e8f0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: -250px;
                width: 250px;
                height: 100vh;
                z-index: 1050;
                transition: left 0.3s ease;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                margin-left: 0 !important;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Modern Navigation -->
        <nav class="navbar navbar-expand-lg modern-navbar">
            <div class="container-fluid">
                <button class="sidebar-toggle d-lg-none me-3" type="button" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>

                <a class="navbar-brand" href="<?php echo e(route('dashboard')); ?>">
                    <i class="fas fa-shield-alt"></i>
                    <?php echo e(config('app.name', 'AAR PORTAL')); ?>

                </a>

            <div class="navbar-nav ms-auto">
                <!-- Theme Toggle -->
                <div class="nav-item">
                    <button class="modern-nav-btn me-2" id="themeToggle" title="Toggle theme">
                        <i class="fas fa-moon" id="themeIcon"></i>
                    </button>
                </div>

                <!-- Notifications -->
                <div class="nav-item dropdown">
                    <button class="modern-nav-btn position-relative" id="notificationDropdown" data-bs-toggle="dropdown"
                            aria-expanded="false" title="Notifications">
                        <i class="fas fa-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle notification-badge" id="notificationCount">
                            3
                        </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end modern-dropdown-menu notification-dropdown"
                         style="width: 320px; max-height: 400px; overflow-y: auto;">
                        <!-- Dropdown Header -->
                        <div class="notification-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-bold" style="color: var(--aar-dark-blue);">
                                    <i class="fas fa-bell me-2"></i>Notifications
                                </h6>
                                <button class="btn btn-sm btn-outline-primary mark-all-read-btn" title="Mark all as read">
                                    <i class="fas fa-check-double"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Notification Items -->
                        <div class="notification-body">
                            <a class="modern-notification-item unread" href="#" data-notification-id="1">
                                <div class="notification-icon warning">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div class="notification-content">
                                    <div class="notification-title">High volume of pending claims</div>
                                    <div class="notification-description">15 claims require immediate attention</div>
                                    <div class="notification-time">5 minutes ago</div>
                                </div>
                                <div class="notification-status">
                                    <span class="unread-indicator"></span>
                                </div>
                            </a>

                            <a class="modern-notification-item" href="#" data-notification-id="2">
                                <div class="notification-icon info">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="notification-content">
                                    <div class="notification-title">Daily report available</div>
                                    <div class="notification-description">Your claims analytics report is ready</div>
                                    <div class="notification-time">2 hours ago</div>
                                </div>
                            </a>

                            <a class="modern-notification-item" href="#" data-notification-id="3">
                                <div class="notification-icon success">
                                    <i class="fas fa-shield-check"></i>
                                </div>
                                <div class="notification-content">
                                    <div class="notification-title">System backup completed</div>
                                    <div class="notification-description">Daily backup finished successfully</div>
                                    <div class="notification-time">6 hours ago</div>
                                </div>
                            </a>
                        </div>

                        <!-- Dropdown Footer -->
                        <div class="notification-footer">
                            <a href="#" class="modern-btn modern-btn-outline w-100">
                                <i class="fas fa-history me-2"></i>View All Notifications
                            </a>
                        </div>
                    </div>
                </div>

                <!-- User Menu -->
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2 user-avatar-icon"></i>
                        <?php echo e(Auth::user()->name ?? 'User'); ?>

                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

        <!-- Sidebar Overlay for Mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Modern Sidebar -->
        <nav class="modern-sidebar" id="sidebar">
            <div class="p-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('reports.*') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>">
                            <i class="fas fa-chart-bar"></i>
                            <span>Reports</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('claims.*') ? 'active' : ''); ?>" href="<?php echo e(route('claims.index')); ?>">
                            <i class="fas fa-file-medical"></i>
                            <span>Claims</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('providers.*') ? 'active' : ''); ?>" href="<?php echo e(route('providers.index')); ?>">
                            <i class="fas fa-hospital"></i>
                            <span>Providers</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('users.*') ? 'active' : ''); ?>" href="<?php echo e(route('users.index')); ?>">
                            <i class="fas fa-users"></i>
                            <span>Users</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('files.*') ? 'active' : ''); ?>" href="<?php echo e(route('files.index')); ?>">
                            <i class="fas fa-folder"></i>
                            <span>Files</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('bulk-uploads.*') ? 'active' : ''); ?>" href="<?php echo e(route('bulk-uploads.index')); ?>">
                            <i class="fas fa-upload"></i>
                            <span>Bulk Uploads</span>
                        </a>
                    </li>

                    <div class="sidebar-section">Analytics</div>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('reports.financial')); ?>">
                            <i class="fas fa-dollar-sign"></i>
                            <span>Financial Summary</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('reports.provider-performance')); ?>">
                            <i class="fas fa-star"></i>
                            <span>Provider Performance</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('reports.custom')); ?>">
                            <i class="fas fa-tools"></i>
                            <span>Custom Reports</span>
                        </a>
                    </li>

                    <div class="sidebar-section">System</div>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-cog"></i>
                            <span>Settings</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-life-ring"></i>
                            <span>Support</span>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Modern Main Content -->
        <main class="modern-main-content">
            <div class="fade-in">
                    <!-- Breadcrumb -->
                    <?php if(isset($breadcrumbs)): ?>
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <?php $__currentLoopData = $breadcrumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $breadcrumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php if($loop->last): ?>
                                    <li class="breadcrumb-item active"><?php echo e($breadcrumb['title']); ?></li>
                                <?php else: ?>
                                    <li class="breadcrumb-item"><a href="<?php echo e($breadcrumb['url']); ?>"><?php echo e($breadcrumb['title']); ?></a></li>
                                <?php endif; ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                    </nav>
                    <?php endif; ?>

                    <!-- Flash Messages -->
                    <?php if(session('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo e(session('success')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo e(session('error')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if(session('warning')): ?>
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo e(session('warning')); ?>

                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Page Content -->
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <!-- Custom JS -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/js/app.js']); ?>

    <script>
        // Theme toggle functionality
        document.getElementById('themeToggle').addEventListener('click', function() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            html.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('theme', newTheme);

            // Update icon
            const icon = document.getElementById('themeIcon');
            icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        });

        // Load saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
        document.getElementById('themeIcon').className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';

        // Modern Sidebar toggle for mobile
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });

        // Close sidebar when clicking overlay
        document.getElementById('sidebarOverlay').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });

        // Close sidebar on window resize if desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 992) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');

                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });

        // CSRF token setup for AJAX requests
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Global loading spinner function
        function showLoading(element) {
            const spinner = element.querySelector('.loading-spinner');
            if (spinner) spinner.classList.add('show');
        }

        function hideLoading(element) {
            const spinner = element.querySelector('.loading-spinner');
            if (spinner) spinner.classList.remove('show');
        }

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);

        // Real-time dashboard updates
        function updateDashboard() {
            fetch('/api/dashboard-data')
                .then(response => response.json())
                .then(data => {
                    // Update dashboard data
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
        }

        // Update dashboard every 30 seconds
        setInterval(updateDashboard, 30000);

        // Notification functionality
        function initializeNotifications() {
            const notificationDropdown = document.getElementById('notificationDropdown');
            const markAllReadBtn = document.querySelector('.mark-all-read-btn');
            const notificationItems = document.querySelectorAll('.modern-notification-item');

            // Mark all notifications as read
            if (markAllReadBtn) {
                markAllReadBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    markAllNotificationsAsRead();
                });
            }

            // Handle individual notification clicks
            notificationItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    if (this.classList.contains('unread')) {
                        markNotificationAsRead(this);
                    }
                });
            });

            // Update notification count on page load
            updateNotificationCount();
        }

        function markAllNotificationsAsRead() {
            const unreadItems = document.querySelectorAll('.modern-notification-item.unread');
            const markAllBtn = document.querySelector('.mark-all-read-btn');

            // Add loading state
            const originalContent = markAllBtn.innerHTML;
            markAllBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            markAllBtn.disabled = true;

            // Simulate API call delay
            setTimeout(() => {
                unreadItems.forEach(item => {
                    item.classList.remove('unread');
                    const indicator = item.querySelector('.unread-indicator');
                    if (indicator) {
                        indicator.style.opacity = '0';
                        setTimeout(() => indicator.remove(), 300);
                    }
                });

                updateNotificationCount();

                // Reset button
                markAllBtn.innerHTML = originalContent;
                markAllBtn.disabled = false;

                // Show success feedback
                showNotificationToast('All notifications marked as read', 'success');
            }, 1000);
        }

        function markNotificationAsRead(notificationElement) {
            notificationElement.classList.remove('unread');
            const indicator = notificationElement.querySelector('.unread-indicator');
            if (indicator) {
                indicator.style.opacity = '0';
                setTimeout(() => indicator.remove(), 300);
            }
            updateNotificationCount();
        }

        function updateNotificationCount() {
            const unreadCount = document.querySelectorAll('.modern-notification-item.unread').length;
            const countBadge = document.getElementById('notificationCount');
            const notificationBtn = document.getElementById('notificationDropdown');

            if (countBadge) {
                if (unreadCount > 0) {
                    countBadge.textContent = unreadCount;
                    countBadge.style.display = 'flex';
                } else {
                    countBadge.style.display = 'none';
                }
            }

            // Update button appearance based on notifications
            if (notificationBtn) {
                if (unreadCount > 0) {
                    notificationBtn.classList.add('has-notifications');
                } else {
                    notificationBtn.classList.remove('has-notifications');
                }
            }
        }

        function showNotificationToast(message, type = 'info') {
            // Create toast notification
            const toast = document.createElement('div');
            toast.className = `toast-notification toast-${type}`;
            toast.innerHTML = `
                <div class="toast-content">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
            `;

            // Add toast styles if not already present
            if (!document.querySelector('#toast-styles')) {
                const style = document.createElement('style');
                style.id = 'toast-styles';
                style.textContent = `
                    .toast-notification {
                        position: fixed;
                        top: 20px;
                        right: 20px;
                        background: white;
                        border-radius: var(--border-radius);
                        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
                        padding: 1rem;
                        z-index: 9999;
                        transform: translateX(400px);
                        transition: transform 0.3s ease;
                        border-left: 4px solid var(--aar-info);
                    }
                    .toast-success { border-left-color: var(--aar-success); }
                    .toast-notification.show { transform: translateX(0); }
                    .toast-content { display: flex; align-items: center; color: var(--aar-dark-blue); }
                `;
                document.head.appendChild(style);
            }

            document.body.appendChild(toast);

            // Show toast
            setTimeout(() => toast.classList.add('show'), 100);

            // Auto hide toast
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Initialize notifications when DOM is loaded
        document.addEventListener('DOMContentLoaded', initializeNotifications);
    </script>

    <!-- Page-specific scripts -->
    <?php echo $__env->yieldPushContent('scripts'); ?>
    </div> <!-- End dashboard-container -->
</body>
</html><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/layouts/app.blade.php ENDPATH**/ ?>