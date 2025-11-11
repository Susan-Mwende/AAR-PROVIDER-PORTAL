<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Analytics Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #2c3e50;
            line-height: 1.6;
            background: #f8f9fa;
        }

        .container {
            background: white;
            margin: 10px;
            padding: 0;
        }

        .header {
            background: #667eea;
            color: white;
            padding: 30px;
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .header .subtitle {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .header .date {
            font-size: 12px;
            margin-top: 10px;
        }

        .content {
            padding: 20px;
        }

        .stats-grid {
            width: 100%;
            margin-bottom: 30px;
        }

        .stats-row {
            width: 100%;
            display: table;
            margin-bottom: 10px;
        }

        .stat-card {
            display: table-cell;
            background: #f8f9fa;
            padding: 15px;
            text-align: center;
            border-left: 3px solid #667eea;
            border: 1px solid #dee2e6;
            width: 33.33%;
        }

        .stat-card .number {
            font-size: 20px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-card .label {
            font-size: 11px;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 16px;
            color: #2c3e50;
            margin-bottom: 15px;
            font-weight: bold;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .data-table th {
            background: #667eea;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 12px;
        }

        .data-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e9ecef;
            font-size: 12px;
        }

        .data-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .trend-item {
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
            display: table;
            width: 100%;
        }

        .trend-label {
            font-weight: 600;
            color: #495057;
            display: table-cell;
            width: 70%;
        }

        .trend-value {
            font-weight: bold;
            color: #667eea;
            display: table-cell;
            text-align: right;
        }

        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
            color: #6c757d;
            margin-top: 30px;
        }

        .footer .logo {
            font-size: 14px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .highlight {
            background: #e7f3ff;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: 600;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .badge-success {
            background: #d4edda;
            color: #155724;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-info {
            background: #d1ecf1;
            color: #0c5460;
        }

        .summary-box {
            background: #f8f9fa;
            padding: 15px;
            border-left: 3px solid #667eea;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📊 Analytics Dashboard</h1>
            <div class="subtitle">Comprehensive Business Intelligence Report</div>
            <div class="date">Generated on <?php echo e(date('F j, Y \a\t g:i A')); ?></div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Key Metrics -->
            <div class="section">
                <h2 class="section-title">📈 Key Performance Indicators</h2>
                <div class="stats-grid">
                    <div class="stats-row">
                        <div class="stat-card">
                            <div class="number"><?php echo e(number_format($analytics['total_claims'])); ?></div>
                            <div class="label">Total Claims</div>
                        </div>
                        <div class="stat-card">
                            <div class="number"><?php echo e(number_format($analytics['claims_this_month'])); ?></div>
                            <div class="label">This Month</div>
                        </div>
                        <div class="stat-card">
                            <div class="number"><?php echo e(number_format($analytics['claims_this_week'])); ?></div>
                            <div class="label">This Week</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Status Distribution -->
            <div class="section">
                <h2 class="section-title">🎯 Status Distribution</h2>
                <div class="stats-grid">
                    <div class="stats-row">
                        <div class="stat-card">
                            <div class="number"><?php echo e(number_format($analytics['pending_claims'])); ?></div>
                            <div class="label">
                                <span class="badge badge-warning">Pending</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="number"><?php echo e(number_format($analytics['approved_claims'])); ?></div>
                            <div class="label">
                                <span class="badge badge-success">Approved</span>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="number"><?php echo e(number_format($analytics['rejected_claims'])); ?></div>
                            <div class="label">
                                <span class="badge badge-info">Rejected</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly Trend -->
            <?php if(isset($analytics['monthly_trend']) && count($analytics['monthly_trend']['labels']) > 0): ?>
            <div class="section">
                <h2 class="section-title">📅 Monthly Trend Analysis</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Claims Count</th>
                            <th>Growth</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $analytics['monthly_trend']['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $month): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $current = $analytics['monthly_trend']['data'][$index] ?? 0;
                            $previous = $analytics['monthly_trend']['data'][$index - 1] ?? 0;
                            $growth = $previous > 0 ? (($current - $previous) / $previous) * 100 : 0;
                        ?>
                        <tr>
                            <td><strong><?php echo e($month); ?></strong></td>
                            <td><span class="highlight"><?php echo e(number_format($current)); ?></span></td>
                            <td>
                                <?php if($growth > 0): ?>
                                    <span class="badge badge-success">+<?php echo e(number_format($growth, 1)); ?>%</span>
                                <?php elseif($growth < 0): ?>
                                    <span class="badge badge-warning"><?php echo e(number_format($growth, 1)); ?>%</span>
                                <?php else: ?>
                                    <span class="badge badge-info">0%</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- Status Breakdown -->
            <?php if(isset($analytics['status_distribution']) && count($analytics['status_distribution']['labels']) > 0): ?>
            <div class="section">
                <h2 class="section-title">🔍 Detailed Status Breakdown</h2>
                <?php $__currentLoopData = $analytics['status_distribution']['labels']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="trend-item">
                    <span class="trend-label">
                        <?php switch($status):
                            case ('pending'): ?>
                                ⏳ Pending Claims
                                <?php break; ?>
                            <?php case ('approved'): ?>
                                ✅ Approved Claims
                                <?php break; ?>
                            <?php case ('rejected'): ?>
                                ❌ Rejected Claims
                                <?php break; ?>
                            <?php case ('processing'): ?>
                                🔄 Processing Claims
                                <?php break; ?>
                            <?php default: ?>
                                📋 <?php echo e(ucfirst($status)); ?> Claims
                        <?php endswitch; ?>
                    </span>
                    <span class="trend-value"><?php echo e(number_format($analytics['status_distribution']['data'][$index] ?? 0)); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <?php endif; ?>

            <!-- Summary -->
            <div class="section">
                <h2 class="section-title">📋 Executive Summary</h2>
                <div class="summary-box">
                    <p style="margin-bottom: 10px; font-size: 14px; color: #495057;">
                        <strong>Total Claims Processed:</strong> <span class="highlight"><?php echo e(number_format($analytics['total_claims'])); ?></span>
                    </p>
                    <p style="margin-bottom: 10px; color: #6c757d; font-size: 12px;">
                        This comprehensive report provides insights into your claims management system performance.
                        The data shows current status distribution, monthly trends, and key performance indicators
                        to help you make informed business decisions.
                    </p>
                    <p style="color: #6c757d; font-style: italic; font-size: 12px;">
                        📊 Data is current as of <?php echo e(date('F j, Y \a\t g:i A')); ?> and reflects real-time system metrics.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="logo">🏢 Claims Management System</div>
            <div style="font-size: 12px;">Professional Analytics Dashboard Report</div>
            <div style="margin-top: 5px; font-size: 10px;">
                Generated automatically • Confidential Document • <?php echo e(date('Y')); ?>

            </div>
        </div>
    </div>
</body>
</html><?php /**PATH /media/chris/New Volume1/New folder (2)/MODERNIZED_PROJECT/resources/views/exports/dashboard-pdf.blade.php ENDPATH**/ ?>