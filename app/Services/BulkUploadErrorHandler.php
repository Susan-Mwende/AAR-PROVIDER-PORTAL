<?php

namespace App\Services;

use App\BulkUpload;
use App\User;
use App\Mail\BulkUploadStatusMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Exception;
use Throwable;

/**
 * Comprehensive error handling service for bulk upload operations
 * Provides centralized error logging, recovery mechanisms, and user notifications
 */
class BulkUploadErrorHandler
{
    /**
     * Handle various types of errors with context-aware recovery
     */
    public function handleError(
        Throwable $exception,
        string $context,
        int $bulkUploadId,
        ?int $userId = null,
        array $metadata = []
    ): ErrorHandlingResult {
        $errorId = uniqid('err_');
        $errorType = $this->classifyError($exception);
        $severity = $this->determineSeverity($exception, $context);

        // Log comprehensive error details
        $this->logError($errorId, $exception, $context, $bulkUploadId, $userId, $metadata, $errorType, $severity);

        // Determine recovery strategy
        $recoveryStrategy = $this->determineRecoveryStrategy($errorType, $context, $severity);

        // Execute recovery actions
        $recoveryResult = $this->executeRecovery($recoveryStrategy, $bulkUploadId, $userId, $exception, $metadata);

        // Notify stakeholders if needed
        $this->handleNotifications($errorType, $severity, $bulkUploadId, $userId, $exception, $errorId);

        // Update metrics and monitoring
        $this->updateErrorMetrics($errorType, $context, $severity);

        return new ErrorHandlingResult(
            $errorId,
            $errorType,
            $severity,
            $recoveryStrategy,
            $recoveryResult['success'],
            $recoveryResult['message']
        );
    }

    /**
     * Classify error into specific categories for targeted handling
     */
    private function classifyError(Throwable $exception): string
    {
        $className = get_class($exception);
        $message = $exception->getMessage();

        // File system errors
        if (strpos($message, 'file') !== false || strpos($message, 'directory') !== false) {
            return 'filesystem';
        }

        // Database errors
        if (strpos($className, 'PDO') !== false || strpos($className, 'Database') !== false ||
            strpos($className, 'QueryException') !== false) {
            return 'database';
        }

        // Memory errors
        if (strpos($message, 'memory') !== false || strpos($message, 'Allowed memory size') !== false) {
            return 'memory';
        }

        // Timeout errors
        if (strpos($message, 'timeout') !== false || strpos($message, 'time limit') !== false) {
            return 'timeout';
        }

        // Validation errors
        if (strpos($className, 'Validation') !== false || strpos($message, 'validation') !== false) {
            return 'validation';
        }

        // Network/external service errors
        if (strpos($message, 'connection') !== false || strpos($message, 'network') !== false) {
            return 'network';
        }

        // Archive/compression errors
        if (strpos($message, 'zip') !== false || strpos($message, 'rar') !== false ||
            strpos($message, 'archive') !== false) {
            return 'archive';
        }

        // Spreadsheet/Excel errors
        if (strpos($message, 'spreadsheet') !== false || strpos($message, 'excel') !== false) {
            return 'spreadsheet';
        }

        // Mail sending errors
        if (strpos($className, 'Mail') !== false || strpos($message, 'mail') !== false) {
            return 'mail';
        }

        return 'unknown';
    }

    /**
     * Determine error severity level
     */
    private function determineSeverity(Throwable $exception, string $context): string
    {
        $message = strtolower($exception->getMessage());

        // Critical errors that require immediate attention
        if (strpos($message, 'fatal') !== false ||
            strpos($message, 'corruption') !== false ||
            strpos($message, 'security') !== false) {
            return 'critical';
        }

        // High severity - system functionality impaired
        if (strpos($message, 'database') !== false ||
            strpos($message, 'memory') !== false ||
            $context === 'job_processing') {
            return 'high';
        }

        // Medium severity - user experience affected
        if (strpos($message, 'validation') !== false ||
            strpos($message, 'file not found') !== false ||
            $context === 'validation') {
            return 'medium';
        }

        // Low severity - minor issues
        return 'low';
    }

    /**
     * Log comprehensive error details
     */
    private function logError(
        string $errorId,
        Throwable $exception,
        string $context,
        int $bulkUploadId,
        ?int $userId,
        array $metadata,
        string $errorType,
        string $severity
    ): void {
        $logData = [
            'error_id' => $errorId,
            'error_type' => $errorType,
            'severity' => $severity,
            'context' => $context,
            'bulk_upload_id' => $bulkUploadId,
            'user_id' => $userId,
            'exception_class' => get_class($exception),
            'message' => $exception->getMessage(),
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString(),
            'metadata' => $metadata,
            'system_info' => [
                'memory_usage' => memory_get_usage(true),
                'memory_peak' => memory_get_peak_usage(true),
                'php_version' => PHP_VERSION,
                'timestamp' => now()->toISOString()
            ]
        ];

        $logLevel = $severity === 'critical' ? 'emergency' : ($severity === 'high' ? 'error' : 'warning');
        Log::log($logLevel, "Bulk upload error: {$errorType}", $logData);

        // Store in cache for monitoring dashboard
        $this->storeErrorInCache($errorId, $logData);
    }

    /**
     * Store error in cache for monitoring
     */
    private function storeErrorInCache(string $errorId, array $logData): void
    {
        try {
            // Store individual error details
            Cache::put("bulk_upload_errors:{$errorId}", $logData, 86400); // 24 hours

            // Update error statistics
            $statsKey = 'bulk_upload_error_stats';
            $stats = Cache::get($statsKey, [
                'total_errors' => 0,
                'by_type' => [],
                'by_severity' => [],
                'last_updated' => null
            ]);

            $stats['total_errors']++;
            $stats['by_type'][$logData['error_type']] = ($stats['by_type'][$logData['error_type']] ?? 0) + 1;
            $stats['by_severity'][$logData['severity']] = ($stats['by_severity'][$logData['severity']] ?? 0) + 1;
            $stats['last_updated'] = now()->toISOString();

            Cache::put($statsKey, $stats, 86400);
        } catch (Exception $e) {
            Log::error("Failed to store error in cache", ['error' => $e->getMessage()]);
        }
    }

    /**
     * Determine appropriate recovery strategy
     */
    private function determineRecoveryStrategy(string $errorType, string $context, string $severity): string
    {
        // Critical errors require manual intervention
        if ($severity === 'critical') {
            return 'manual_intervention';
        }

        // Context-specific strategies
        switch ($context) {
            case 'job_processing':
                return $errorType === 'timeout' ? 'retry_with_backoff' : 'retry_immediate';

            case 'file_extraction':
                return $errorType === 'filesystem' ? 'recreate_directory' : 'retry_extraction';

            case 'validation':
                return $errorType === 'validation' ? 'partial_validation' : 'retry_validation';

            case 'database':
                return $errorType === 'database' ? 'retry_with_transaction' : 'retry_immediate';

            default:
                return 'standard_retry';
        }
    }

    /**
     * Execute recovery actions based on strategy
     */
    private function executeRecovery(
        string $strategy,
        int $bulkUploadId,
        ?int $userId,
        Throwable $exception,
        array $metadata
    ): array {
        try {
            switch ($strategy) {
                case 'retry_immediate':
                    return $this->scheduleImmediateRetry($bulkUploadId, $metadata);

                case 'retry_with_backoff':
                    return $this->scheduleBackoffRetry($bulkUploadId, $metadata);

                case 'retry_with_transaction':
                    return $this->retryWithTransaction($bulkUploadId, $metadata);

                case 'recreate_directory':
                    return $this->recreateDirectories($bulkUploadId);

                case 'partial_validation':
                    return $this->enablePartialValidation($bulkUploadId);

                case 'manual_intervention':
                    return $this->flagForManualIntervention($bulkUploadId, $exception);

                default:
                    return ['success' => false, 'message' => 'No recovery strategy available'];
            }
        } catch (Exception $e) {
            Log::error("Recovery execution failed", [
                'strategy' => $strategy,
                'bulk_upload_id' => $bulkUploadId,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'message' => 'Recovery execution failed: ' . $e->getMessage()];
        }
    }

    /**
     * Schedule immediate retry
     */
    private function scheduleImmediateRetry(int $bulkUploadId, array $metadata): array
    {
        // Update bulk upload status to retry
        $bulkUpload = BulkUpload::find($bulkUploadId);
        if ($bulkUpload) {
            $bulkUpload->update([
                'status' => 'retry_pending',
                'error_message' => 'Scheduling immediate retry',
                'retry_metadata' => json_encode(array_merge($metadata, [
                    'retry_type' => 'immediate',
                    'scheduled_at' => now()->toISOString()
                ]))
            ]);
        }

        return ['success' => true, 'message' => 'Immediate retry scheduled'];
    }

    /**
     * Schedule retry with exponential backoff
     */
    private function scheduleBackoffRetry(int $bulkUploadId, array $metadata): array
    {
        $attempt = $metadata['attempt'] ?? 1;
        $backoffSeconds = min(300, pow(2, $attempt) * 30); // Max 5 minutes

        $bulkUpload = BulkUpload::find($bulkUploadId);
        if ($bulkUpload) {
            $bulkUpload->update([
                'status' => 'retry_pending',
                'error_message' => "Retry scheduled in {$backoffSeconds} seconds",
                'retry_metadata' => json_encode(array_merge($metadata, [
                    'retry_type' => 'backoff',
                    'backoff_seconds' => $backoffSeconds,
                    'scheduled_at' => now()->addSeconds($backoffSeconds)->toISOString()
                ]))
            ]);
        }

        return ['success' => true, 'message' => "Backoff retry scheduled in {$backoffSeconds} seconds"];
    }

    /**
     * Retry operation within database transaction
     */
    private function retryWithTransaction(int $bulkUploadId, array $metadata): array
    {
        return DB::transaction(function () use ($bulkUploadId, $metadata) {
            $bulkUpload = BulkUpload::lockForUpdate()->find($bulkUploadId);
            if ($bulkUpload) {
                $bulkUpload->update([
                    'status' => 'retry_pending',
                    'error_message' => 'Database transaction retry scheduled',
                    'retry_metadata' => json_encode(array_merge($metadata, [
                        'retry_type' => 'transaction',
                        'scheduled_at' => now()->toISOString()
                    ]))
                ]);
            }

            return ['success' => true, 'message' => 'Transaction-based retry scheduled'];
        });
    }

    /**
     * Recreate necessary directories
     */
    private function recreateDirectories(int $bulkUploadId): array
    {
        $bulkUpload = BulkUpload::find($bulkUploadId);
        if (!$bulkUpload) {
            return ['success' => false, 'message' => 'Bulk upload not found'];
        }

        try {
            $storageDisk = config('bulk-upload.storage.disk', 'local');
            $paths = [
                config('bulk-upload.storage.temp_path', 'bulk_uploads/temp'),
                config('bulk-upload.storage.archive_path', 'bulk_uploads/archives'),
                config('bulk-upload.storage.excel_path', 'bulk_uploads/excel')
            ];

            foreach ($paths as $path) {
                if (!Storage::disk($storageDisk)->exists($path)) {
                    Storage::disk($storageDisk)->makeDirectory($path);
                }
            }

            return ['success' => true, 'message' => 'Directories recreated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to recreate directories: ' . $e->getMessage()];
        }
    }

    /**
     * Enable partial validation mode
     */
    private function enablePartialValidation(int $bulkUploadId): array
    {
        $bulkUpload = BulkUpload::find($bulkUploadId);
        if ($bulkUpload) {
            $bulkUpload->update([
                'status' => 'partial_validation',
                'error_message' => 'Partial validation mode enabled',
                'validation_metadata' => json_encode([
                    'mode' => 'partial',
                    'enabled_at' => now()->toISOString()
                ])
            ]);
        }

        return ['success' => true, 'message' => 'Partial validation mode enabled'];
    }

    /**
     * Flag for manual intervention
     */
    private function flagForManualIntervention(int $bulkUploadId, Throwable $exception): array
    {
        $bulkUpload = BulkUpload::find($bulkUploadId);
        if ($bulkUpload) {
            $bulkUpload->update([
                'status' => 'requires_intervention',
                'error_message' => 'Critical error requires manual intervention: ' . $exception->getMessage(),
                'intervention_metadata' => json_encode([
                    'flagged_at' => now()->toISOString(),
                    'error_class' => get_class($exception),
                    'error_message' => $exception->getMessage()
                ])
            ]);
        }

        // Notify administrators
        $this->notifyAdministrators($bulkUploadId, $exception);

        return ['success' => true, 'message' => 'Flagged for manual intervention'];
    }

    /**
     * Handle notifications based on error type and severity
     */
    private function handleNotifications(
        string $errorType,
        string $severity,
        int $bulkUploadId,
        ?int $userId,
        Throwable $exception,
        string $errorId
    ): void {
        try {
            // Notify user for high/critical errors
            if (in_array($severity, ['high', 'critical']) && $userId) {
                $this->notifyUser($bulkUploadId, $userId, $exception, $errorId);
            }

            // Notify administrators for critical errors
            if ($severity === 'critical') {
                $this->notifyAdministrators($bulkUploadId, $exception, $errorId);
            }

            // Log notification attempts
            Log::info("Error notifications sent", [
                'error_id' => $errorId,
                'error_type' => $errorType,
                'severity' => $severity,
                'user_notified' => $userId ? true : false,
                'admin_notified' => $severity === 'critical'
            ]);
        } catch (Exception $e) {
            Log::error("Failed to send error notifications", [
                'error_id' => $errorId,
                'notification_error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Notify user about error
     */
    private function notifyUser(int $bulkUploadId, int $userId, Throwable $exception, string $errorId): void
    {
        $user = User::find($userId);
        $bulkUpload = BulkUpload::find($bulkUploadId);

        if ($user && $bulkUpload) {
            $message = "An error occurred during your bulk upload processing. ";
            $message .= "Our system is attempting to resolve the issue automatically. ";
            $message .= "You will be notified when processing resumes.\n\n";
            $message .= "Error ID: {$errorId}\n";
            $message .= "Time: " . now()->format('Y-m-d H:i:s');

            Mail::to($user->email)->send(new BulkUploadStatusMail(
                $bulkUpload,
                'error',
                $message
            ));
        }
    }

    /**
     * Notify administrators about critical errors
     */
    private function notifyAdministrators(int $bulkUploadId, Throwable $exception, ?string $errorId = null): void
    {
        $adminEmail = config('bulk-upload.notifications.admin_email');
        if (!$adminEmail || !config('bulk-upload.notifications.admin_notifications', false)) {
            return;
        }

        $subject = "Critical Bulk Upload Error";
        $message = "A critical error occurred in the bulk upload system.\n\n";
        $message .= "Bulk Upload ID: {$bulkUploadId}\n";
        $message .= "Error ID: " . ($errorId ?? 'N/A') . "\n";
        $message .= "Error: " . $exception->getMessage() . "\n";
        $message .= "Time: " . now()->format('Y-m-d H:i:s') . "\n\n";
        $message .= "Please investigate immediately.";

        // Use simple mail for admin notifications
        mail($adminEmail, $subject, $message);
    }

    /**
     * Update error metrics for monitoring
     */
    private function updateErrorMetrics(string $errorType, string $context, string $severity): void
    {
        try {
            $metricsKey = 'bulk_upload_metrics';
            $metrics = Cache::get($metricsKey, [
                'total_errors' => 0,
                'errors_by_hour' => [],
                'error_types' => [],
                'contexts' => [],
                'severities' => []
            ]);

            $currentHour = now()->format('Y-m-d H:00');

            $metrics['total_errors']++;
            $metrics['errors_by_hour'][$currentHour] = ($metrics['errors_by_hour'][$currentHour] ?? 0) + 1;
            $metrics['error_types'][$errorType] = ($metrics['error_types'][$errorType] ?? 0) + 1;
            $metrics['contexts'][$context] = ($metrics['contexts'][$context] ?? 0) + 1;
            $metrics['severities'][$severity] = ($metrics['severities'][$severity] ?? 0) + 1;

            // Keep only last 24 hours of hourly data
            $cutoff = now()->subHours(24)->format('Y-m-d H:00');
            $metrics['errors_by_hour'] = array_filter(
                $metrics['errors_by_hour'],
                fn($hour) => $hour >= $cutoff,
                ARRAY_FILTER_USE_KEY
            );

            Cache::put($metricsKey, $metrics, 86400);
        } catch (Exception $e) {
            Log::error("Failed to update error metrics", ['error' => $e->getMessage()]);
        }
    }
}

/**
 * Error handling result data structure
 */
class ErrorHandlingResult
{
    public string $errorId;
    public string $errorType;
    public string $severity;
    public string $recoveryStrategy;
    public bool $recoverySuccess;
    public string $recoveryMessage;

    public function __construct(
        string $errorId,
        string $errorType,
        string $severity,
        string $recoveryStrategy,
        bool $recoverySuccess,
        string $recoveryMessage
    ) {
        $this->errorId = $errorId;
        $this->errorType = $errorType;
        $this->severity = $severity;
        $this->recoveryStrategy = $recoveryStrategy;
        $this->recoverySuccess = $recoverySuccess;
        $this->recoveryMessage = $recoveryMessage;
    }

    public function isSuccessful(): bool
    {
        return $this->recoverySuccess;
    }

    public function toArray(): array
    {
        return [
            'error_id' => $this->errorId,
            'error_type' => $this->errorType,
            'severity' => $this->severity,
            'recovery_strategy' => $this->recoveryStrategy,
            'recovery_success' => $this->recoverySuccess,
            'recovery_message' => $this->recoveryMessage
        ];
    }
}