<?php

namespace App\Jobs;

use App\BulkUpload;
use App\User;
use App\Jobs\ValidateBulkUploadJob;
use App\Jobs\ExtractArchiveFilesJob;
use App\Jobs\ProcessBulkClaimsJob;
use App\Mail\BulkUploadStatusMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Exception;
use Throwable;

class ProcessBulkUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries;
    public $timeout;
    public $failOnTimeout = true;
    public $maxExceptions = 3;

    // Performance monitoring
    public $backoff = [60, 300, 900]; // Exponential backoff: 1min, 5min, 15min

    protected $bulkUploadId;
    protected $userId;
    protected $startTime;
    protected $memoryStart;

    public function __construct(int $bulkUploadId, int $userId)
    {
        $this->bulkUploadId = $bulkUploadId;
        $this->userId = $userId;

        // Load configuration from bulk-upload config
        $config = config('bulk-upload.queues.bulk_processing', []);
        $this->tries = $config['max_attempts'] ?? 3;
        $this->timeout = $config['timeout'] ?? 1800;

        // Set queue and connection for high priority processing
        $this->onQueue($config['queue'] ?? 'bulk-processing');
        $this->onConnection($config['connection'] ?? 'redis');

        // Performance monitoring initialization
        $this->startTime = microtime(true);
        $this->memoryStart = memory_get_usage(true);
    }

    /**
     * Execute the job
     */
    public function handle()
    {
        $executionId = uniqid('exec_');
        $performanceData = [];

        try {
            // Performance monitoring start
            $performanceData['start_time'] = microtime(true);
            $performanceData['start_memory'] = memory_get_usage(true);

            Log::info("Starting bulk upload processing", [
                'bulk_upload_id' => $this->bulkUploadId,
                'execution_id' => $executionId,
                'attempt' => $this->attempts() + 1,
                'memory_limit' => ini_get('memory_limit')
            ]);

            // Check for concurrent processing limits
            if (!$this->checkConcurrencyLimits()) {
                $this->release(60); // Retry in 1 minute
                return;
            }

            $bulkUpload = $this->getBulkUploadWithLock();
            $user = $this->getUserWithValidation();

            if (!$bulkUpload || !$user) {
                $this->logMissingEntities();
                return;
            }

            // Validate file integrity before processing
            if (!$this->validateFileIntegrity($bulkUpload)) {
                throw new Exception('File integrity validation failed');
            }

            // Update status to processing with transaction
            DB::transaction(function () use ($bulkUpload, $executionId) {
                $bulkUpload->update([
                    'status' => 'processing',
                    'error_message' => null,
                    'processing_started_at' => now(),
                    'processing_metadata' => json_encode([
                        'execution_id' => $executionId,
                        'attempt' => $this->attempts() + 1,
                        'worker_id' => gethostname() . ':' . getmypid()
                    ])
                ]);
            });

            // Register processing in cache for monitoring
            $this->registerProcessingSession($executionId);

            // Step 1: Extract archive files with optimized scheduling
            $this->dispatchExtractionJob($performanceData);

            // Step 2: Validate Excel file and cross-reference with archive
            $this->dispatchValidationJob($performanceData);

            // Step 3: Send initial notification with enhanced details
            $this->sendInitialNotification($bulkUpload, $user, $executionId);

            // Performance logging
            $this->logPerformanceMetrics($performanceData, 'success');

            Log::info("Bulk upload processing pipeline initiated successfully", [
                'bulk_upload_id' => $this->bulkUploadId,
                'execution_id' => $executionId,
                'processing_time_ms' => round((microtime(true) - $performanceData['start_time']) * 1000),
                'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2)
            ]);

        } catch (Throwable $e) {
            $performanceData['error_time'] = microtime(true);
            $this->logPerformanceMetrics($performanceData, 'failed', $e);

            Log::error("Bulk upload processing failed", [
                'bulk_upload_id' => $this->bulkUploadId,
                'execution_id' => $executionId,
                'error' => $e->getMessage(),
                'error_class' => get_class($e),
                'attempt' => $this->attempts() + 1,
                'trace' => $e->getTraceAsString()
            ]);

            $this->handleProcessingFailure($e);
            throw $e;
        } finally {
            // Cleanup and memory management
            $this->performCleanup($executionId);
            if (function_exists('gc_collect_cycles')) {
                gc_collect_cycles();
            }
        }
    }

    /**
     * Handle job failure
     */
    public function failed(Exception $exception)
    {
        Log::error("ProcessBulkUploadJob failed permanently", [
            'bulk_upload_id' => $this->bulkUploadId,
            'user_id' => $this->userId,
            'error' => $exception->getMessage()
        ]);

        $this->handleProcessingFailure($exception);
    }

    /**
     * Check concurrency limits to prevent system overload
     */
    private function checkConcurrencyLimits(): bool
    {
        $config = config('bulk-upload.concurrency', []);
        $globalLimit = $config['max_concurrent_uploads_global'] ?? 10;
        $userLimit = $config['max_concurrent_uploads_per_user'] ?? 2;

        // Check global concurrent uploads
        $globalKey = 'bulk_uploads:processing:global';
        $globalCount = Cache::get($globalKey, 0);
        if ($globalCount >= $globalLimit) {
            Log::warning("Global concurrency limit reached", ['current' => $globalCount, 'limit' => $globalLimit]);
            return false;
        }

        // Check user-specific concurrent uploads
        $userKey = "bulk_uploads:processing:user:{$this->userId}";
        $userCount = Cache::get($userKey, 0);
        if ($userCount >= $userLimit) {
            Log::warning("User concurrency limit reached", ['user_id' => $this->userId, 'current' => $userCount, 'limit' => $userLimit]);
            return false;
        }

        return true;
    }

    /**
     * Get bulk upload with database lock
     */
    private function getBulkUploadWithLock(): ?BulkUpload
    {
        return DB::transaction(function () {
            return BulkUpload::lockForUpdate()->find($this->bulkUploadId);
        });
    }

    /**
     * Get user with validation
     */
    private function getUserWithValidation(): ?User
    {
        $user = User::find($this->userId);
        if (!$user) {
            Log::error("User not found for bulk upload processing", ['user_id' => $this->userId]);
            return null;
        }

        if (!$user->email) {
            Log::error("User has no email address for notifications", ['user_id' => $this->userId]);
            return null;
        }

        return $user;
    }

    /**
     * Log missing entities
     */
    private function logMissingEntities(): void
    {
        Log::error("Required entities not found for bulk upload processing", [
            'bulk_upload_id' => $this->bulkUploadId,
            'user_id' => $this->userId,
            'bulk_upload_exists' => BulkUpload::where('id', $this->bulkUploadId)->exists(),
            'user_exists' => User::where('id', $this->userId)->exists()
        ]);
    }

    /**
     * Validate file integrity before processing
     */
    private function validateFileIntegrity(BulkUpload $bulkUpload): bool
    {
        try {
            // Check if Excel file exists and is readable
            if (!$bulkUpload->excelExists()) {
                Log::error("Excel file not found", ['bulk_upload_id' => $this->bulkUploadId, 'excel_path' => $bulkUpload->excel_path]);
                return false;
            }

            // Check if archive file exists and is readable
            if (!$bulkUpload->archiveExists()) {
                Log::error("Archive file not found", ['bulk_upload_id' => $this->bulkUploadId, 'archive_path' => $bulkUpload->archive_path]);
                return false;
            }

            // Verify file sizes are reasonable
            $excelSize = Storage::disk('local')->size($bulkUpload->excel_path);
            $archiveSize = Storage::disk('local')->size($bulkUpload->archive_path);

            $maxExcelSize = config('bulk-upload.file_limits.max_excel_size', 52428800);
            $maxArchiveSize = config('bulk-upload.file_limits.max_archive_size', 52428800);

            if ($excelSize > $maxExcelSize) {
                Log::error("Excel file too large", ['size' => $excelSize, 'limit' => $maxExcelSize]);
                return false;
            }

            if ($archiveSize > $maxArchiveSize) {
                Log::error("Archive file too large", ['size' => $archiveSize, 'limit' => $maxArchiveSize]);
                return false;
            }

            return true;
        } catch (Exception $e) {
            Log::error("File integrity validation failed", ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Register processing session in cache for monitoring
     */
    private function registerProcessingSession(string $executionId): void
    {
        $sessionData = [
            'bulk_upload_id' => $this->bulkUploadId,
            'user_id' => $this->userId,
            'execution_id' => $executionId,
            'started_at' => now()->toISOString(),
            'worker_id' => gethostname() . ':' . getmypid()
        ];

        // Register in global processing cache
        Cache::put("bulk_uploads:processing:global",
                   Cache::get("bulk_uploads:processing:global", 0) + 1,
                   3600);

        // Register in user-specific cache
        Cache::put("bulk_uploads:processing:user:{$this->userId}",
                   Cache::get("bulk_uploads:processing:user:{$this->userId}", 0) + 1,
                   3600);

        // Store session details
        Cache::put("bulk_uploads:session:{$executionId}", $sessionData, 7200);
    }

    /**
     * Dispatch extraction job with optimized scheduling
     */
    private function dispatchExtractionJob(array &$performanceData): void
    {
        $config = config('bulk-upload.queues.file_processing', []);

        Log::info("Dispatching archive extraction job", ['bulk_upload_id' => $this->bulkUploadId]);

        ExtractArchiveFilesJob::dispatch($this->bulkUploadId)
            ->onQueue($config['queue'] ?? 'file-processing')
            ->onConnection($config['connection'] ?? 'redis')
            ->delay(now()->addSeconds(5));

        $performanceData['extraction_dispatched_at'] = microtime(true);
    }

    /**
     * Dispatch validation job with optimized scheduling
     */
    private function dispatchValidationJob(array &$performanceData): void
    {
        $config = config('bulk-upload.queues.validation', []);

        Log::info("Dispatching validation job", ['bulk_upload_id' => $this->bulkUploadId]);

        ValidateBulkUploadJob::dispatch($this->bulkUploadId)
            ->onQueue($config['queue'] ?? 'validation')
            ->onConnection($config['connection'] ?? 'redis')
            ->delay(now()->addSeconds(10));

        $performanceData['validation_dispatched_at'] = microtime(true);
    }

    /**
     * Send initial notification with enhanced details
     */
    private function sendInitialNotification(BulkUpload $bulkUpload, User $user, string $executionId): void
    {
        try {
            $message = "Your bulk upload is now being processed. You will receive another email when processing is complete.\n\n";
            $message .= "Processing ID: {$executionId}\n";
            $message .= "Started: " . now()->format('Y-m-d H:i:s');

            Mail::to($user->email)->send(new BulkUploadStatusMail(
                $bulkUpload,
                'processing',
                $message
            ));

            Log::info("Initial notification sent", ['bulk_upload_id' => $this->bulkUploadId, 'execution_id' => $executionId]);
        } catch (Exception $e) {
            Log::error("Failed to send initial notification", ['error' => $e->getMessage()]);
            // Don't throw - this is not critical enough to fail the job
        }
    }

    /**
     * Log performance metrics
     */
    private function logPerformanceMetrics(array $performanceData, string $status, ?Throwable $error = null): void
    {
        if (!config('bulk-upload.monitoring.enable_performance_logging', true)) {
            return;
        }

        $metrics = [
            'bulk_upload_id' => $this->bulkUploadId,
            'status' => $status,
            'processing_time_ms' => isset($performanceData['start_time']) ?
                round((microtime(true) - $performanceData['start_time']) * 1000) : null,
            'memory_usage_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2),
            'attempt' => $this->attempts() + 1
        ];

        if ($error) {
            $metrics['error_class'] = get_class($error);
            $metrics['error_message'] = $error->getMessage();
        }

        Log::info("Performance metrics", $metrics);
    }

    /**
     * Perform cleanup operations
     */
    private function performCleanup(string $executionId): void
    {
        try {
            // Decrement concurrency counters
            $globalKey = 'bulk_uploads:processing:global';
            $userKey = "bulk_uploads:processing:user:{$this->userId}";

            $globalCount = Cache::get($globalKey, 1);
            $userCount = Cache::get($userKey, 1);

            Cache::put($globalKey, max(0, $globalCount - 1), 3600);
            Cache::put($userKey, max(0, $userCount - 1), 3600);

            // Clean up session data
            Cache::forget("bulk_uploads:session:{$executionId}");

            Log::debug("Cleanup completed", ['execution_id' => $executionId]);
        } catch (Exception $e) {
            Log::error("Cleanup failed", ['execution_id' => $executionId, 'error' => $e->getMessage()]);
        }
    }

    /**
     * Handle processing failure and notify user
     */
    private function handleProcessingFailure(Throwable $exception): void
    {
        try {
            $bulkUpload = BulkUpload::find($this->bulkUploadId);
            $user = User::find($this->userId);

            if ($bulkUpload) {
                $errorMessage = 'Processing failed: ' . $exception->getMessage();
                if ($this->attempts() < $this->tries) {
                    $errorMessage .= " (Will retry automatically)";
                }

                $bulkUpload->update([
                    'status' => $this->attempts() < $this->tries ? 'retry_pending' : 'failed',
                    'error_message' => $errorMessage,
                    'failed_at' => now()
                ]);
            }

            // Only send failure email on final attempt
            if ($user && $bulkUpload && $this->attempts() >= $this->tries - 1) {
                Mail::to($user->email)->send(new BulkUploadStatusMail(
                    $bulkUpload,
                    'failed',
                    'Unfortunately, your bulk upload processing failed after multiple attempts. Please check the upload and try again. Error: ' . $exception->getMessage()
                ));
            }
        } catch (Exception $e) {
            Log::error("Failed to handle processing failure notification", [
                'bulk_upload_id' => $this->bulkUploadId,
                'original_error' => $exception->getMessage(),
                'notification_error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Get the tags that should be assigned to the job
     */
    public function tags()
    {
        return ['bulk-upload', 'processing', "bulk-upload:{$this->bulkUploadId}", "user:{$this->userId}"];
    }
}