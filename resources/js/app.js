import './bootstrap';
import Alpine from 'alpinejs';

// Make Alpine available globally
window.Alpine = Alpine;
Alpine.start();

// Modern Portal JavaScript Framework
class ModernPortal {
    constructor() {
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.initializeComponents();
        this.setupAjaxErrorHandling();
        this.initializeCharts();
    }

    setupEventListeners() {
        // Theme toggle
        document.addEventListener('DOMContentLoaded', () => {
            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                themeToggle.addEventListener('click', this.toggleTheme.bind(this));
            }

            // Sidebar toggle for mobile
            const sidebarToggle = document.getElementById('sidebarToggle');
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', this.toggleSidebar.bind(this));
            }

            // Auto-hide alerts
            this.autoHideAlerts();

            // Initialize tooltips
            this.initializeTooltips();

            // Initialize popovers
            this.initializePopovers();

            // Setup real-time updates
            this.setupRealTimeUpdates();
        });
    }

    toggleTheme() {
        const html = document.documentElement;
        const currentTheme = html.getAttribute('data-bs-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

        html.setAttribute('data-bs-theme', newTheme);
        localStorage.setItem('theme', newTheme);

        // Update icon
        const icon = document.getElementById('themeIcon');
        if (icon) {
            icon.className = newTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }

        // Trigger theme change event
        window.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: newTheme } }));
    }

    toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        if (sidebar) {
            sidebar.classList.toggle('show');
        }
    }

    autoHideAlerts() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                if (alert && alert.parentNode) {
                    alert.style.transition = 'opacity 0.3s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        if (alert.parentNode) {
                            alert.parentNode.removeChild(alert);
                        }
                    }, 300);
                }
            }, 5000);
        });
    }

    initializeTooltips() {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    initializePopovers() {
        const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    }

    initializeComponents() {
        // Initialize DataTables
        this.initializeDataTables();

        // Initialize form validation
        this.initializeFormValidation();

        // Initialize file uploads
        this.initializeFileUploads();

        // Initialize search functionality
        this.initializeSearch();
    }

    initializeDataTables() {
        // Default DataTable configuration
        $.extend(true, $.fn.dataTable.defaults, {
            responsive: true,
            pageLength: 25,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                 '<"row"<"col-sm-12"tr>>' +
                 '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search records...",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ entries",
                infoEmpty: "No entries to show",
                infoFiltered: "(filtered from _MAX_ total entries)",
                zeroRecords: "No matching records found",
                emptyTable: "No data available",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            drawCallback: function() {
                // Reinitialize tooltips after table redraw
                const tooltips = [].slice.call(this.api().table().container().querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltips.map(el => new bootstrap.Tooltip(el));
            }
        });

        // Initialize specific DataTables
        if (document.getElementById('claims-table')) {
            this.initializeClaimsTable();
        }

        if (document.getElementById('providers-table')) {
            this.initializeProvidersTable();
        }
    }

    initializeClaimsTable() {
        const table = $('#claims-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/api/reports/claims',
                data: function(d) {
                    d.date_from = $('#date_from').val();
                    d.date_to = $('#date_to').val();
                    d.status = $('#status_filter').val();
                    d.provider = $('#provider_filter').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'id', name: 'id' },
                { data: 'patient_name', name: 'patient_name' },
                { data: 'provider_name', name: 'provider_name' },
                { data: 'formatted_amount', name: 'amount', className: 'text-end' },
                { data: 'status_badge', name: 'status', orderable: false },
                { data: 'created_at', name: 'created_at' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ],
            order: [[6, 'desc']],
            buttons: [
                {
                    extend: 'excel',
                    className: 'btn btn-success btn-sm',
                    text: '<i class="fas fa-file-excel me-1"></i> Excel'
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-danger btn-sm',
                    text: '<i class="fas fa-file-pdf me-1"></i> PDF'
                },
                {
                    extend: 'csv',
                    className: 'btn btn-info btn-sm',
                    text: '<i class="fas fa-file-csv me-1"></i> CSV'
                }
            ]
        });

        // Add export buttons to the table
        table.buttons().container().appendTo('#claims-table_wrapper .col-md-6:eq(0)');

        // Filter event handlers
        $('#date_from, #date_to, #status_filter, #provider_filter').on('change', function() {
            table.draw();
        });

        return table;
    }

    initializeProvidersTable() {
        return $('#providers-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/api/reports/provider-performance',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'total_claims', name: 'total_claims', className: 'text-center' },
                { data: 'average_amount', name: 'average_amount', className: 'text-end' },
                { data: 'performance_score', name: 'performance_score', className: 'text-center' }
            ],
            order: [[2, 'desc']]
        });
    }

    initializeFormValidation() {
        // Custom form validation
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            });
        });

        // Real-time validation
        document.querySelectorAll('input, select, textarea').forEach(input => {
            input.addEventListener('blur', () => {
                if (input.checkValidity()) {
                    input.classList.remove('is-invalid');
                    input.classList.add('is-valid');
                } else {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                }
            });
        });
    }

    initializeFileUploads() {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                this.handleFileUpload(e.target);
            });
        });
    }

    handleFileUpload(input) {
        const files = input.files;
        const maxSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'];

        Array.from(files).forEach(file => {
            // Validate file size
            if (file.size > maxSize) {
                this.showAlert('error', `File ${file.name} is too large. Maximum size is 10MB.`);
                input.value = '';
                return;
            }

            // Validate file type
            if (!allowedTypes.includes(file.type)) {
                this.showAlert('error', `File ${file.name} has an unsupported format.`);
                input.value = '';
                return;
            }
        });

        // Show upload progress if multiple files
        if (files.length > 1) {
            this.showUploadProgress(files);
        }
    }

    showUploadProgress(files) {
        // Create progress modal
        const modalHtml = `
            <div class="modal fade" id="uploadModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Uploading Files</h5>
                        </div>
                        <div class="modal-body">
                            <div class="progress mb-3">
                                <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                            </div>
                            <div id="file-list"></div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', modalHtml);
        const modal = new bootstrap.Modal(document.getElementById('uploadModal'));
        modal.show();

        // Simulate progress (replace with actual upload logic)
        let progress = 0;
        const interval = setInterval(() => {
            progress += 10;
            document.querySelector('.progress-bar').style.width = progress + '%';

            if (progress >= 100) {
                clearInterval(interval);
                setTimeout(() => {
                    modal.hide();
                    document.getElementById('uploadModal').remove();
                }, 1000);
            }
        }, 200);
    }

    initializeSearch() {
        const searchInputs = document.querySelectorAll('.search-input');
        searchInputs.forEach(input => {
            let timeout;
            input.addEventListener('input', (e) => {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    this.performSearch(e.target.value, e.target.dataset.searchTarget);
                }, 300);
            });
        });
    }

    performSearch(query, target) {
        if (query.length < 2) return;

        fetch(`/api/search?q=${encodeURIComponent(query)}&target=${target}`)
            .then(response => response.json())
            .then(data => {
                this.displaySearchResults(data, target);
            })
            .catch(error => {
                console.error('Search failed:', error);
            });
    }

    displaySearchResults(results, target) {
        const resultsContainer = document.getElementById(`${target}-results`);
        if (!resultsContainer) return;

        if (results.length === 0) {
            resultsContainer.innerHTML = '<div class="text-muted">No results found</div>';
            return;
        }

        const html = results.map(result => `
            <div class="search-result-item p-2 border-bottom">
                <div class="fw-medium">${result.title}</div>
                <div class="text-muted small">${result.description}</div>
            </div>
        `).join('');

        resultsContainer.innerHTML = html;
    }

    setupAjaxErrorHandling() {
        // Global AJAX error handler
        $(document).ajaxError((event, jqXHR, ajaxSettings, thrownError) => {
            if (jqXHR.status === 401) {
                this.showAlert('error', 'Your session has expired. Please log in again.');
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
            } else if (jqXHR.status === 403) {
                this.showAlert('error', 'You do not have permission to perform this action.');
            } else if (jqXHR.status === 500) {
                this.showAlert('error', 'A server error occurred. Please try again later.');
            } else if (jqXHR.status === 0) {
                this.showAlert('warning', 'Connection lost. Please check your internet connection.');
            }
        });

        // Global AJAX setup
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function() {
                // Show loading indicator
                document.body.classList.add('loading');
            },
            complete: function() {
                // Hide loading indicator
                document.body.classList.remove('loading');
            }
        });
    }

    initializeCharts() {
        // Chart.js default configuration
        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.color = '#64748b';
        Chart.defaults.borderColor = '#e2e8f0';
        Chart.defaults.backgroundColor = 'rgba(99, 102, 241, 0.1)';

        // Initialize dashboard charts
        this.initializeDashboardCharts();
    }

    initializeDashboardCharts() {
        // Monthly trend chart
        const trendCtx = document.getElementById('monthlyTrendChart');
        if (trendCtx && window.analyticsData?.monthlyTrend) {
            this.createTrendChart(trendCtx, window.analyticsData.monthlyTrend);
        }

        // Status distribution chart
        const statusCtx = document.getElementById('statusDistributionChart');
        if (statusCtx && window.analyticsData?.statusDistribution) {
            this.createStatusChart(statusCtx, window.analyticsData.statusDistribution);
        }
    }

    createTrendChart(ctx, data) {
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Claims',
                    data: data.data,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    createStatusChart(ctx, data) {
        const colors = {
            'pending': '#f59e0b',
            'approved': '#10b981',
            'rejected': '#ef4444',
            'processing': '#3b82f6'
        };

        return new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.labels.map(label => label.charAt(0).toUpperCase() + label.slice(1)),
                datasets: [{
                    data: data.data,
                    backgroundColor: data.labels.map(label => colors[label] || '#64748b'),
                    borderWidth: 0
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
                            usePointStyle: true
                        }
                    }
                }
            }
        });
    }

    setupRealTimeUpdates() {
        // Update dashboard data every 30 seconds
        setInterval(() => {
            this.updateDashboardData();
        }, 30000);

        // Update notifications every 60 seconds
        setInterval(() => {
            this.updateNotifications();
        }, 60000);
    }

    updateDashboardData() {
        fetch('/api/dashboard-data')
            .then(response => response.json())
            .then(data => {
                // Update claims today
                const claimsTodayEl = document.getElementById('claims-today');
                if (claimsTodayEl && data.claims_today !== undefined) {
                    this.animateValue(claimsTodayEl, parseInt(claimsTodayEl.textContent), data.claims_today, 1000);
                }

                // Update processing queue
                const queueEl = document.getElementById('processing-queue');
                if (queueEl && data.processing_queue !== undefined) {
                    this.animateValue(queueEl, parseInt(queueEl.textContent), data.processing_queue, 1000);
                }

                // Update latest activity
                if (data.latest_activity) {
                    this.updateActivityFeed(data.latest_activity);
                }
            })
            .catch(error => {
                console.error('Dashboard update failed:', error);
            });
    }

    updateNotifications() {
        fetch('/api/notifications')
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('notificationCount');
                if (badge) {
                    badge.textContent = data.count;
                    badge.style.display = data.count > 0 ? 'block' : 'none';
                }
            })
            .catch(error => {
                console.error('Notification update failed:', error);
            });
    }

    animateValue(element, start, end, duration) {
        const range = end - start;
        const increment = end > start ? 1 : -1;
        const stepTime = Math.abs(Math.floor(duration / range));
        let current = start;

        const timer = setInterval(() => {
            current += increment;
            element.textContent = current;
            if (current === end) {
                clearInterval(timer);
            }
        }, stepTime);
    }

    updateActivityFeed(activities) {
        const feedEl = document.getElementById('activity-feed');
        if (!feedEl) return;

        const html = activities.slice(0, 5).map(activity => `
            <div class="d-flex align-items-center mb-3 fade-in">
                <div class="flex-shrink-0 me-3">
                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                        <i class="fas fa-file-medical text-white" style="font-size: 0.75rem;"></i>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-medium">${activity.description}</div>
                    <div class="text-muted small">${activity.time}</div>
                </div>
            </div>
        `).join('');

        feedEl.innerHTML = html;
    }

    // Utility methods
    showAlert(type, message, duration = 5000) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        document.body.insertAdjacentHTML('beforeend', alertHtml);

        // Auto remove after duration
        setTimeout(() => {
            const alert = document.querySelector('.alert:last-of-type');
            if (alert) {
                alert.remove();
            }
        }, duration);
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('en-KE', {
            style: 'currency',
            currency: 'KES'
        }).format(amount);
    }

    formatDate(date) {
        return new Intl.DateTimeFormat('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        }).format(new Date(date));
    }

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
}

// Initialize the Modern Portal framework
window.modernPortal = new ModernPortal();

// Expose utility functions globally
window.showAlert = (type, message, duration) => window.modernPortal.showAlert(type, message, duration);
window.formatCurrency = (amount) => window.modernPortal.formatCurrency(amount);
window.formatDate = (date) => window.modernPortal.formatDate(date);

// Export for use in other modules
export default ModernPortal;