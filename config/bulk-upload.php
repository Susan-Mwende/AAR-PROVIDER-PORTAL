<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Bulk Upload Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration settings for bulk upload processing, performance optimization,
    | and resource management for handling large-scale concurrent uploads.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | File Limits
    |--------------------------------------------------------------------------
    */
    'file_limits' => [
        'max_archive_size' => env('BULK_UPLOAD_MAX_ARCHIVE_SIZE', 52428800), // 50MB in bytes
        'max_excel_size' => env('BULK_UPLOAD_MAX_EXCEL_SIZE', 52428800), // 50MB in bytes
        'max_files_per_archive' => env('BULK_UPLOAD_MAX_FILES_PER_ARCHIVE', 2000),
        'max_rows_per_excel' => env('BULK_UPLOAD_MAX_ROWS_PER_EXCEL', 5000),
        'supported_archive_formats' => ['zip', 'rar'],
        'supported_excel_formats' => ['xlsx', 'xls'],
        'supported_document_formats' => ['pdf', 'jpg', 'jpeg', 'png', 'doc', 'docx'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Configuration
    |--------------------------------------------------------------------------
    */
    'queues' => [
        'bulk_processing' => [
            'connection' => env('BULK_QUEUE_CONNECTION', 'redis'),
            'queue' => 'bulk-processing',
            'workers' => env('BULK_PROCESSING_WORKERS', 3),
            'memory_limit' => env('BULK_PROCESSING_MEMORY', 512), // MB
            'timeout' => env('BULK_PROCESSING_TIMEOUT', 1800), // 30 minutes
            'retry_after' => env('BULK_PROCESSING_RETRY_AFTER', 1900), // 31+ minutes
            'max_attempts' => env('BULK_PROCESSING_MAX_ATTEMPTS', 3),
        ],

        'file_processing' => [
            'connection' => env('FILE_QUEUE_CONNECTION', 'redis'),
            'queue' => 'file-processing',
            'workers' => env('FILE_PROCESSING_WORKERS', 2),
            'memory_limit' => env('FILE_PROCESSING_MEMORY', 256), // MB
            'timeout' => env('FILE_PROCESSING_TIMEOUT', 600), // 10 minutes
            'retry_after' => env('FILE_PROCESSING_RETRY_AFTER', 700), // 11+ minutes
            'max_attempts' => env('FILE_PROCESSING_MAX_ATTEMPTS', 2),
        ],

        'validation' => [
            'connection' => env('VALIDATION_QUEUE_CONNECTION', 'redis'),
            'queue' => 'validation',
            'workers' => env('VALIDATION_WORKERS', 2),
            'memory_limit' => env('VALIDATION_MEMORY', 256), // MB
            'timeout' => env('VALIDATION_TIMEOUT', 900), // 15 minutes
            'retry_after' => env('VALIDATION_RETRY_AFTER', 1000), // 16+ minutes
            'max_attempts' => env('VALIDATION_MAX_ATTEMPTS', 2),
        ],

        'claims_processing' => [
            'connection' => env('CLAIMS_QUEUE_CONNECTION', 'redis'),
            'queue' => 'claims-processing',
            'workers' => env('CLAIMS_PROCESSING_WORKERS', 2),
            'memory_limit' => env('CLAIMS_PROCESSING_MEMORY', 512), // MB
            'timeout' => env('CLAIMS_PROCESSING_TIMEOUT', 1800), // 30 minutes
            'retry_after' => env('CLAIMS_PROCESSING_RETRY_AFTER', 1900), // 31+ minutes
            'max_attempts' => env('CLAIMS_PROCESSING_MAX_ATTEMPTS', 2),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Settings
    |--------------------------------------------------------------------------
    */
    'performance' => [
        'chunk_size' => env('BULK_UPLOAD_CHUNK_SIZE', 100), // Process in chunks of N rows
        'batch_size' => env('BULK_UPLOAD_BATCH_SIZE', 50), // Database batch insert size
        'memory_threshold' => env('BULK_UPLOAD_MEMORY_THRESHOLD', 80), // % of memory limit
        'gc_frequency' => env('BULK_UPLOAD_GC_FREQUENCY', 50), // Run GC every N iterations
        'progress_update_frequency' => env('BULK_UPLOAD_PROGRESS_FREQUENCY', 25), // Update progress every N%
    ],

    /*
    |--------------------------------------------------------------------------
    | Concurrency & Rate Limiting
    |--------------------------------------------------------------------------
    */
    'concurrency' => [
        'max_concurrent_uploads_per_user' => env('MAX_CONCURRENT_UPLOADS_USER', 2),
        'max_concurrent_uploads_global' => env('MAX_CONCURRENT_UPLOADS_GLOBAL', 10),
        'rate_limit_per_hour' => env('BULK_UPLOAD_RATE_LIMIT', 5), // uploads per hour per user
        'cooldown_period' => env('BULK_UPLOAD_COOLDOWN', 300), // seconds between uploads
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Settings
    |--------------------------------------------------------------------------
    */
    'storage' => [
        'disk' => env('BULK_UPLOAD_DISK', 'local'),
        'archive_path' => 'bulk_uploads/archives',
        'excel_path' => 'bulk_uploads/excel',
        'temp_path' => 'bulk_uploads/temp',
        'cleanup_after_days' => env('BULK_UPLOAD_CLEANUP_DAYS', 30),
        'enable_compression' => env('BULK_UPLOAD_COMPRESSION', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring & Alerts
    |--------------------------------------------------------------------------
    */
    'monitoring' => [
        'enable_performance_logging' => env('BULK_UPLOAD_PERFORMANCE_LOG', true),
        'log_memory_usage' => env('BULK_UPLOAD_LOG_MEMORY', true),
        'log_processing_time' => env('BULK_UPLOAD_LOG_TIME', true),
        'alert_on_failure' => env('BULK_UPLOAD_ALERT_FAILURE', true),
        'alert_on_long_processing' => env('BULK_UPLOAD_ALERT_LONG_PROCESSING', true),
        'long_processing_threshold' => env('BULK_UPLOAD_LONG_THRESHOLD', 3600), // seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Validation Rules
    |--------------------------------------------------------------------------
    */
    'validation' => [
        'strict_mode' => env('BULK_UPLOAD_STRICT_MODE', false),
        'allow_partial_success' => env('BULK_UPLOAD_ALLOW_PARTIAL', true),
        'max_error_rate' => env('BULK_UPLOAD_MAX_ERROR_RATE', 10), // % of rows that can fail
        'required_fields' => [
            'Invoice',
            'invoice_date',
            'Amount',
            'patient_name',
            'patient_id',
            'provider_name',
            'provider_type',
            'service_type',
            'category',
            'claims_from',
            'claims_to',
            'supporting_document'
        ],
        'optional_fields' => [
            'description',
            'encounter_number',
            'diagnosis_code',
            'procedure_code',
            'treatment_notes'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Email Notifications
    |--------------------------------------------------------------------------
    */
    'notifications' => [
        'enabled' => env('BULK_UPLOAD_NOTIFICATIONS', true),
        'notify_on_start' => env('BULK_UPLOAD_NOTIFY_START', true),
        'notify_on_completion' => env('BULK_UPLOAD_NOTIFY_COMPLETION', true),
        'notify_on_failure' => env('BULK_UPLOAD_NOTIFY_FAILURE', true),
        'notify_on_issues' => env('BULK_UPLOAD_NOTIFY_ISSUES', true),
        'admin_notifications' => env('BULK_UPLOAD_ADMIN_NOTIFICATIONS', false),
        'admin_email' => env('BULK_UPLOAD_ADMIN_EMAIL', null),
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    */
    'security' => [
        'scan_files_for_viruses' => env('BULK_UPLOAD_VIRUS_SCAN', false),
        'validate_file_contents' => env('BULK_UPLOAD_CONTENT_VALIDATION', true),
        'check_file_signatures' => env('BULK_UPLOAD_SIGNATURE_CHECK', true),
        'max_filename_length' => env('BULK_UPLOAD_MAX_FILENAME', 255),
        'forbidden_extensions' => ['exe', 'bat', 'cmd', 'com', 'scr', 'vbs', 'js'],
        'allowed_mime_types' => [
            'application/zip',
            'application/x-rar-compressed',
            'application/vnd.rar',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-excel',
            'application/pdf',
            'image/jpeg',
            'image/png',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Feature Flags
    |--------------------------------------------------------------------------
    */
    'features' => [
        'enable_parallel_processing' => env('BULK_UPLOAD_PARALLEL_PROCESSING', true),
        'enable_progress_tracking' => env('BULK_UPLOAD_PROGRESS_TRACKING', true),
        'enable_real_time_updates' => env('BULK_UPLOAD_REAL_TIME_UPDATES', false),
        'enable_auto_retry' => env('BULK_UPLOAD_AUTO_RETRY', true),
        'enable_smart_batching' => env('BULK_UPLOAD_SMART_BATCHING', true),
        'enable_memory_optimization' => env('BULK_UPLOAD_MEMORY_OPTIMIZATION', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Debug & Development
    |--------------------------------------------------------------------------
    */
    'debug' => [
        'log_level' => env('BULK_UPLOAD_LOG_LEVEL', 'info'),
        'detailed_logging' => env('BULK_UPLOAD_DETAILED_LOG', false),
        'save_debug_files' => env('BULK_UPLOAD_SAVE_DEBUG', false),
        'enable_profiling' => env('BULK_UPLOAD_PROFILING', false),
    ],

];