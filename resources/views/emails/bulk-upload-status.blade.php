<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Upload Status Update</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }

        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, {{ $statusColor }} 0%, {{ $statusColor }}dd 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .status-icon {
            font-size: 48px;
            margin-bottom: 10px;
            display: block;
        }

        .content {
            padding: 30px 20px;
        }

        .status-badge {
            display: inline-block;
            background-color: {{ $statusColor }};
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 20px;
        }

        .message {
            font-size: 16px;
            margin-bottom: 25px;
            line-height: 1.8;
        }

        .upload-details {
            background-color: #f8f9fa;
            border-radius: 6px;
            padding: 20px;
            margin: 25px 0;
        }

        .upload-details h3 {
            margin: 0 0 15px 0;
            color: #495057;
            font-size: 18px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            padding-bottom: 8px;
            border-bottom: 1px solid #e9ecef;
        }

        .detail-row:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: #6c757d;
        }

        .detail-value {
            color: #495057;
        }

        .validation-summary {
            background: linear-gradient(135deg, #e3f2fd 0%, #f3e5f5 100%);
            border-left: 4px solid {{ $statusColor }};
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 0 6px 6px 0;
        }

        .validation-summary h4 {
            margin: 0 0 10px 0;
            color: #495057;
        }

        .validation-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 10px;
        }

        .validation-item {
            background-color: rgba(255, 255, 255, 0.8);
            padding: 10px;
            border-radius: 4px;
            text-align: center;
        }

        .validation-number {
            font-size: 24px;
            font-weight: bold;
            color: {{ $statusColor }};
            display: block;
        }

        .validation-label {
            font-size: 12px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .action-button {
            display: inline-block;
            background: linear-gradient(135deg, {{ $statusColor }} 0%, {{ $statusColor }}dd 100%);
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 6px;
            font-weight: 600;
            text-align: center;
            margin: 20px 0;
            transition: all 0.3s ease;
        }

        .action-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            color: white;
            text-decoration: none;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }

        .footer p {
            margin: 0;
            color: #6c757d;
            font-size: 14px;
        }

        .processing-info {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border: 1px solid #ffeaa7;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }

        .processing-info .icon {
            font-size: 20px;
            margin-right: 10px;
        }

        .error-info {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            border: 1px solid #f5c6cb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }

        .success-info {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            border: 1px solid #c3e6cb;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .header {
                padding: 20px 15px;
            }

            .content {
                padding: 20px 15px;
            }

            .validation-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <span class="status-icon">{{ $statusIcon }}</span>
            <h1>Bulk Upload Status Update</h1>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="status-badge">{{ ucwords(str_replace('_', ' ', $status)) }}</div>

            <div class="message">{{ $message }}</div>

            <!-- Upload Details -->
            <div class="upload-details">
                <h3>📄 Upload Information</h3>
                @php $statusInfo = $bulkUpload->getStatusInfo() @endphp

                <div class="detail-row">
                    <span class="detail-label">Upload ID:</span>
                    <span class="detail-value">#{{ $bulkUpload->id }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Uploaded:</span>
                    <span class="detail-value">{{ $bulkUpload->uploaded_at ? $bulkUpload->uploaded_at->format('M d, Y H:i') : 'N/A' }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Archive File:</span>
                    <span class="detail-value">{{ $bulkUpload->archive_filename }}</span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Excel File:</span>
                    <span class="detail-value">{{ $bulkUpload->excel_filename }}</span>
                </div>

                @if($bulkUpload->total_files_in_archive)
                <div class="detail-row">
                    <span class="detail-label">Files in Archive:</span>
                    <span class="detail-value">{{ number_format($bulkUpload->total_files_in_archive) }}</span>
                </div>
                @endif

                @if($bulkUpload->total_rows_in_excel)
                <div class="detail-row">
                    <span class="detail-label">Rows in Excel:</span>
                    <span class="detail-value">{{ number_format($bulkUpload->total_rows_in_excel) }}</span>
                </div>
                @endif

                @php $processingTime = app(App\Mail\BulkUploadStatusMail::class, [$bulkUpload, $status])->getProcessingTime() @endphp
                @if($processingTime)
                <div class="detail-row">
                    <span class="detail-label">Processing Time:</span>
                    <span class="detail-value">{{ $processingTime }}</span>
                </div>
                @endif
            </div>

            <!-- Validation Summary -->
            @if($bulkUpload->validation)
            <div class="validation-summary">
                <h4>📊 Validation Results</h4>
                <p>{{ $bulkUpload->validation->validation_summary }}</p>

                <div class="validation-grid">
                    <div class="validation-item">
                        <span class="validation-number">{{ number_format($bulkUpload->validation->total_rows_processed ?? 0) }}</span>
                        <span class="validation-label">Total Rows</span>
                    </div>
                    <div class="validation-item">
                        <span class="validation-number">{{ number_format($bulkUpload->validation->valid_rows ?? 0) }}</span>
                        <span class="validation-label">Valid Rows</span>
                    </div>
                    <div class="validation-item">
                        <span class="validation-number">{{ number_format($bulkUpload->validation->files_found ?? 0) }}</span>
                        <span class="validation-label">Files Found</span>
                    </div>
                    <div class="validation-item">
                        <span class="validation-number">{{ number_format($bulkUpload->validation->invalid_rows + $bulkUpload->validation->files_missing ?? 0) }}</span>
                        <span class="validation-label">Issues</span>
                    </div>
                </div>
            </div>
            @endif

            <!-- Status-specific Information -->
            @if(in_array($status, ['processing', 'validating', 'processing_claims']))
            <div class="processing-info">
                <span class="icon">⏳</span>
                <strong>Processing in Progress:</strong>
                Your upload is being processed in the background. You don't need to stay on this page.
                We'll send you another email when processing is complete.
            </div>
            @elseif(in_array($status, ['validation_failed', 'processing_failed', 'failed']))
            <div class="error-info">
                <span class="icon">❌</span>
                <strong>Action Required:</strong>
                Please review the error details and correct your data before uploading again.
                If you need assistance, please contact support.
            </div>
            @elseif($status === 'completed')
            <div class="success-info">
                <span class="icon">🎉</span>
                <strong>Success!</strong>
                Your bulk upload has been completed successfully. All claims have been created and are now
                available in your claims dashboard.
            </div>
            @elseif($status === 'has_inconsistencies')
            <div class="processing-info">
                <span class="icon">⚠️</span>
                <strong>Review Required:</strong>
                Your upload was processed but some issues were found. Please review the details
                and resolve any inconsistencies.
            </div>
            @endif

            <!-- Action Button -->
            @if($showActionButton)
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $actionUrl }}" class="action-button">
                    {{ app(App\Mail\BulkUploadStatusMail::class, [$bulkUpload, $status])->getActionButtonText() }}
                </a>
            </div>
            @endif

            <!-- Additional Help -->
            <div style="background-color: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 25px;">
                <h4 style="margin: 0 0 10px 0; color: #495057;">📞 Need Help?</h4>
                <p style="margin: 0; color: #6c757d; font-size: 14px;">
                    If you have questions about your bulk upload or need assistance with the claims processing,
                    please contact our support team or check our documentation for troubleshooting guides.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>
                This is an automated message from the Claims Management System.<br>
                Please do not reply to this email.
            </p>
        </div>
    </div>
</body>
</html>