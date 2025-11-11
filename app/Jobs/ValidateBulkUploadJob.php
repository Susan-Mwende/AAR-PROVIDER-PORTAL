<?php

namespace App\Jobs;

use App\BulkUpload;
use App\BulkUploadFile;
use App\User;
use App\Jobs\ProcessBulkClaimsJob;
use App\Mail\BulkUploadStatusMail;
use App\Services\BulkUploadErrorHandler;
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
use PhpOffice\PhpSpreadsheet\IOFactory;
use Exception;
use Throwable;

class ValidateBulkUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries;
    public $timeout;
    public $failOnTimeout = true;
    public $maxExceptions = 2;
    public $backoff = [60, 300]; // 1 minute, 5 minutes

    protected $bulkUploadId;
    protected $errorHandler;

    public function __construct(int $bulkUploadId)
    {
        $this->bulkUploadId = $bulkUploadId;

        // Load configuration from bulk-upload config
        $config = config('bulk-upload.queues.validation', []);
        $this->tries = $config['max_attempts'] ?? 2;
        $this->timeout = $config['timeout'] ?? 900;

        // Set queue and connection
        $this->onQueue($config['queue'] ?? 'validation');
        $this->onConnection($config['connection'] ?? 'redis');

        // Initialize error handler
        $this->errorHandler = new BulkUploadErrorHandler();
    }

    public function handle()
    {
        $startTime = microtime(true);
        $startMemory = memory_get_usage(true);
        $validationId = uniqid('val_');

        try {
            Log::info("Starting validation for bulk upload", [
                'bulk_upload_id' => $this->bulkUploadId,
                'validation_id' => $validationId,
                'attempt' => $this->attempts() + 1,
                'memory_start' => round($startMemory / 1024 / 1024, 2) . 'MB'
            ]);

            // Check for memory threshold
            $this->checkMemoryThreshold();

            $bulkUpload = $this->getBulkUploadWithValidation();
            if (!$bulkUpload) {
                return;
            }

            $user = $bulkUpload->user;
            if (!$user) {
                Log::error("User not found for bulk upload: {$this->bulkUploadId}");
                return;
            }

            // Update status with transaction
            DB::transaction(function () use ($bulkUpload, $validationId) {
                $bulkUpload->update([
                    'status' => 'validating',
                    'validation_metadata' => json_encode([
                        'validation_id' => $validationId,
                        'started_at' => now()->toISOString(),
                        'worker_id' => gethostname() . ':' . getmypid()
                    ])
                ]);
            });

            // Performance monitoring checkpoint
            $checkpointMemory = memory_get_usage(true);
            Log::info("Validation checkpoint - before processing", [
                'validation_id' => $validationId,
                'memory_usage' => round($checkpointMemory / 1024 / 1024, 2) . 'MB',
                'time_elapsed' => round((microtime(true) - $startTime) * 1000) . 'ms'
            ]);

            // Validate Excel file with enhanced error handling
            $excelValidation = $this->validateExcelFileWithErrorHandling($bulkUpload, $validationId);

            // Memory cleanup after Excel processing
            $this->performMemoryCleanup();

            // Cross-reference with extracted files
            $crossReferenceValidation = $this->crossReferenceFilesWithErrorHandling($bulkUpload, $validationId);

            // Memory cleanup after file processing
            $this->performMemoryCleanup();

            // Combine validation results
            $hasErrors = $excelValidation['has_errors'] || $crossReferenceValidation['has_errors'];
            $hasWarnings = $excelValidation['has_warnings'] || $crossReferenceValidation['has_warnings'];

            // Determine final status with enhanced logic
            $status = $this->determineValidationStatus($hasErrors, $hasWarnings, $excelValidation, $crossReferenceValidation);
            $message = $this->generateStatusMessage($status, $excelValidation, $crossReferenceValidation);

            // Update bulk upload status with comprehensive data
            $this->updateBulkUploadStatus($bulkUpload, $status, $message, $excelValidation, $crossReferenceValidation, $validationId);

            // Dispatch next job if validation passed
            if ($status === 'validated') {
                $this->dispatchClaimsProcessing($validationId);
            }

            // Send notification email with enhanced details
            $this->sendValidationNotification($user, $bulkUpload, $status, $message, $validationId);

            // Log performance metrics
            $this->logValidationPerformance($validationId, $startTime, $startMemory, 'success');

            Log::info("Validation completed successfully", [
                'bulk_upload_id' => $this->bulkUploadId,
                'validation_id' => $validationId,
                'status' => $status,
                'processing_time' => round((microtime(true) - $startTime) * 1000) . 'ms',
                'memory_peak' => round(memory_get_peak_usage(true) / 1024 / 1024, 2) . 'MB'
            ]);

        } catch (Throwable $e) {
            $this->logValidationPerformance($validationId, $startTime, $startMemory, 'failed', $e);

            // Use error handler for comprehensive error handling
            $errorResult = $this->errorHandler->handleError(
                $e,
                'validation',
                $this->bulkUploadId,
                $bulkUpload->user_id ?? null,
                [
                    'validation_id' => $validationId,
                    'attempt' => $this->attempts() + 1,
                    'processing_time' => microtime(true) - $startTime,
                    'memory_usage' => memory_get_usage(true)
                ]
            );

            Log::error("Validation failed with comprehensive error handling", [
                'bulk_upload_id' => $this->bulkUploadId,
                'validation_id' => $validationId,
                'error_id' => $errorResult->errorId,
                'error_type' => $errorResult->errorType,
                'severity' => $errorResult->severity,
                'recovery_strategy' => $errorResult->recoveryStrategy,
                'recovery_success' => $errorResult->recoverySuccess
            ]);

            // Only re-throw if recovery failed and we should retry
            if (!$errorResult->recoverySuccess && $this->attempts() < $this->tries - 1) {
                throw $e;
            }
        } finally {
            // Final cleanup
            $this->performFinalCleanup($validationId);
        }
    }

    private function validateExcelFile(BulkUpload $bulkUpload): array
    {
        $validation = [
            'total_rows' => 0,
            'valid_rows' => 0,
            'invalid_rows' => 0,
            'has_errors' => false,
            'has_warnings' => false,
            'errors' => [],
            'warnings' => []
        ];

        try {
            if (!$bulkUpload->excelExists()) {
                $validation['has_errors'] = true;
                $validation['errors'][] = 'Excel file not found';
                return $validation;
            }

            $filePath = Storage::disk('local')->path($bulkUpload->excel_path);
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestRow();

            // Required columns mapping
            $requiredColumns = [
                'A' => 'Invoice Number',
                'B' => 'Invoice Date',
                'C' => 'Amount',
                'D' => 'Patient Name',
                'E' => 'Patient ID',
                'F' => 'Provider Name',
                'G' => 'Provider Type',
                'H' => 'Service Type',
                'I' => 'Category',
                'K' => 'Claim Period From',
                'L' => 'Claim Period To',
                'M' => 'Supporting Document Filename'
            ];

            $validation['total_rows'] = max(0, $highestRow - 1); // Exclude header row

            // Validate each data row
            for ($row = 2; $row <= $highestRow; $row++) {
                $rowErrors = [];
                $rowWarnings = [];

                // Check required fields
                foreach ($requiredColumns as $col => $fieldName) {
                    $value = trim($worksheet->getCell($col . $row)->getCalculatedValue() ?? '');
                    if (empty($value)) {
                        $rowErrors[] = "Row {$row}: {$fieldName} is required";
                    }
                }

                // Validate specific fields
                $invoiceNumber = trim($worksheet->getCell('A' . $row)->getCalculatedValue() ?? '');
                $amount = trim($worksheet->getCell('C' . $row)->getCalculatedValue() ?? '');
                $invoiceDate = trim($worksheet->getCell('B' . $row)->getCalculatedValue() ?? '');

                // Amount validation
                if (!empty($amount) && (!is_numeric($amount) || $amount <= 0)) {
                    $rowErrors[] = "Row {$row}: Amount must be a positive number";
                }

                // Date validation
                if (!empty($invoiceDate)) {
                    try {
                        $date = \DateTime::createFromFormat('Y-m-d', $invoiceDate);
                        if (!$date || $date->format('Y-m-d') !== $invoiceDate) {
                            $rowErrors[] = "Row {$row}: Invoice date must be in YYYY-MM-DD format";
                        } elseif ($date > new \DateTime()) {
                            $rowErrors[] = "Row {$row}: Invoice date cannot be in the future";
                        }
                    } catch (Exception $e) {
                        $rowErrors[] = "Row {$row}: Invalid invoice date format";
                    }
                }

                // Check for duplicate invoice numbers (simplified check)
                if (!empty($invoiceNumber)) {
                    // In a full implementation, you'd check against the database
                    // For now, we'll just log this for processing later
                    Log::debug("Processing invoice number: {$invoiceNumber} in row {$row}");
                }

                if (empty($rowErrors)) {
                    $validation['valid_rows']++;
                } else {
                    $validation['invalid_rows']++;
                    $validation['errors'] = array_merge($validation['errors'], $rowErrors);
                }

                if (!empty($rowWarnings)) {
                    $validation['warnings'] = array_merge($validation['warnings'], $rowWarnings);
                }
            }

            $validation['has_errors'] = !empty($validation['errors']);
            $validation['has_warnings'] = !empty($validation['warnings']);

        } catch (Exception $e) {
            $validation['has_errors'] = true;
            $validation['errors'][] = 'Failed to process Excel file: ' . $e->getMessage();
        }

        return $validation;
    }

    private function crossReferenceFiles(BulkUpload $bulkUpload): array
    {
        $validation = [
            'files_found' => 0,
            'files_missing' => 0,
            'has_errors' => false,
            'has_warnings' => false,
            'errors' => [],
            'warnings' => [],
            'missing_files' => []
        ];

        try {
            // Get list of files from Excel
            $excelFiles = $this->getFilenamesFromExcel($bulkUpload);

            // Get list of extracted archive files
            $archiveFiles = BulkUploadFile::where('bulk_upload_id', $this->bulkUploadId)
                ->pluck('filename')
                ->toArray();

            // Cross-reference
            foreach ($excelFiles as $filename) {
                if (in_array($filename, $archiveFiles)) {
                    $validation['files_found']++;
                } else {
                    $validation['files_missing']++;
                    $validation['missing_files'][] = $filename;
                    $validation['errors'][] = "File not found in archive: {$filename}";
                }
            }

            // Check for extra files in archive
            $extraFiles = array_diff($archiveFiles, $excelFiles);
            foreach ($extraFiles as $filename) {
                $validation['warnings'][] = "Extra file in archive (not referenced in Excel): {$filename}";
            }

            $validation['has_errors'] = $validation['files_missing'] > 0;
            $validation['has_warnings'] = !empty($extraFiles);

        } catch (Exception $e) {
            $validation['has_errors'] = true;
            $validation['errors'][] = 'Failed to cross-reference files: ' . $e->getMessage();
        }

        return $validation;
    }

    private function getFilenamesFromExcel(BulkUpload $bulkUpload): array
    {
        $filenames = [];

        try {
            if (!$bulkUpload->excelExists()) {
                return $filenames;
            }

            $filePath = Storage::disk('local')->path($bulkUpload->excel_path);
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestRow();

            // Column M contains the supporting document filenames
            for ($row = 2; $row <= $highestRow; $row++) {
                $filename = trim($worksheet->getCell('M' . $row)->getCalculatedValue() ?? '');
                if (!empty($filename)) {
                    $filenames[] = $filename;
                }
            }

        } catch (Exception $e) {
            Log::error("Failed to extract filenames from Excel: " . $e->getMessage());
        }

        return array_unique($filenames);
    }

    private function generateValidationSummary(array $excelValidation, array $crossReferenceValidation): string
    {
        $summary = [];

        if ($excelValidation['total_rows'] > 0) {
            $summary[] = "Excel: {$excelValidation['valid_rows']}/{$excelValidation['total_rows']} valid rows";
        }

        if ($crossReferenceValidation['files_found'] > 0 || $crossReferenceValidation['files_missing'] > 0) {
            $total = $crossReferenceValidation['files_found'] + $crossReferenceValidation['files_missing'];
            $summary[] = "Files: {$crossReferenceValidation['files_found']}/{$total} found";
        }

        $errorCount = count($excelValidation['errors']) + count($crossReferenceValidation['errors']);
        $warningCount = count($excelValidation['warnings']) + count($crossReferenceValidation['warnings']);

        if ($errorCount > 0) {
            $summary[] = "{$errorCount} errors";
        }

        if ($warningCount > 0) {
            $summary[] = "{$warningCount} warnings";
        }

        return implode(', ', $summary) ?: 'No issues found';
    }

    // Enhanced helper methods for the improved validation process

    /**
     * Check memory threshold and trigger garbage collection if needed
     */
    private function checkMemoryThreshold(): void
    {
        $memoryUsage = memory_get_usage(true);
        $memoryLimit = $this->parseMemoryLimit(ini_get('memory_limit'));
        $threshold = config('bulk-upload.performance.memory_threshold', 80) / 100;

        if ($memoryUsage > ($memoryLimit * $threshold)) {
            Log::warning("Memory threshold exceeded", [
                'usage' => round($memoryUsage / 1024 / 1024, 2) . 'MB',
                'limit' => round($memoryLimit / 1024 / 1024, 2) . 'MB',
                'threshold' => ($threshold * 100) . '%'
            ]);

            if (function_exists('gc_collect_cycles')) {
                gc_collect_cycles();
            }
        }
    }

    private function parseMemoryLimit(string $limit): int
    {
        $limit = trim($limit);
        $last = strtolower($limit[strlen($limit)-1]);
        $limit = (int) $limit;

        switch($last) {
            case 'g': $limit *= 1024;
            case 'm': $limit *= 1024;
            case 'k': $limit *= 1024;
        }

        return $limit;
    }

    /**
     * Get bulk upload with validation
     */
    private function getBulkUploadWithValidation(): ?BulkUpload
    {
        $bulkUpload = BulkUpload::find($this->bulkUploadId);
        if (!$bulkUpload) {
            Log::error("Bulk upload not found for validation: {$this->bulkUploadId}");
            return null;
        }

        // Additional validation checks
        if (!$bulkUpload->excelExists()) {
            Log::error("Excel file not found for validation", [
                'bulk_upload_id' => $this->bulkUploadId,
                'excel_path' => $bulkUpload->excel_path
            ]);
            return null;
        }

        return $bulkUpload;
    }

    /**
     * Validate Excel file with enhanced error handling
     */
    private function validateExcelFileWithErrorHandling(BulkUpload $bulkUpload, string $validationId): array
    {
        try {
            Log::info("Starting Excel validation", ['validation_id' => $validationId]);

            $validation = $this->validateExcelFile($bulkUpload);

            Log::info("Excel validation completed", [
                'validation_id' => $validationId,
                'total_rows' => $validation['total_rows'],
                'valid_rows' => $validation['valid_rows'],
                'invalid_rows' => $validation['invalid_rows']
            ]);

            return $validation;
        } catch (Throwable $e) {
            Log::error("Excel validation failed", [
                'validation_id' => $validationId,
                'error' => $e->getMessage()
            ]);

            return [
                'total_rows' => 0,
                'valid_rows' => 0,
                'invalid_rows' => 0,
                'has_errors' => true,
                'has_warnings' => false,
                'errors' => ['Excel validation failed: ' . $e->getMessage()],
                'warnings' => []
            ];
        }
    }

    /**
     * Cross-reference files with enhanced error handling
     */
    private function crossReferenceFilesWithErrorHandling(BulkUpload $bulkUpload, string $validationId): array
    {
        try {
            Log::info("Starting file cross-reference", ['validation_id' => $validationId]);

            $validation = $this->crossReferenceFiles($bulkUpload);

            Log::info("File cross-reference completed", [
                'validation_id' => $validationId,
                'files_found' => $validation['files_found'],
                'files_missing' => $validation['files_missing']
            ]);

            return $validation;
        } catch (Throwable $e) {
            Log::error("File cross-reference failed", [
                'validation_id' => $validationId,
                'error' => $e->getMessage()
            ]);

            return [
                'files_found' => 0,
                'files_missing' => 0,
                'has_errors' => true,
                'has_warnings' => false,
                'errors' => ['File cross-reference failed: ' . $e->getMessage()],
                'warnings' => [],
                'missing_files' => []
            ];
        }
    }

    /**
     * Perform memory cleanup
     */
    private function performMemoryCleanup(): void
    {
        if (function_exists('gc_collect_cycles')) {
            $collected = gc_collect_cycles();
            if ($collected > 0) {
                Log::debug("Memory cleanup collected {$collected} cycles");
            }
        }
    }

    /**
     * Determine validation status with enhanced logic
     */
    private function determineValidationStatus(
        bool $hasErrors,
        bool $hasWarnings,
        array $excelValidation,
        array $crossReferenceValidation
    ): string {
        if ($hasErrors) {
            // Check if errors are recoverable
            $totalErrors = count($excelValidation['errors']) + count($crossReferenceValidation['errors']);
            $totalRows = $excelValidation['total_rows'];

            if ($totalRows > 0) {
                $errorRate = ($excelValidation['invalid_rows'] / $totalRows) * 100;
                $maxErrorRate = config('bulk-upload.validation.max_error_rate', 10);

                if ($errorRate <= $maxErrorRate && config('bulk-upload.validation.allow_partial_success', true)) {
                    return 'has_inconsistencies';
                }
            }

            return 'validation_failed';
        } elseif ($hasWarnings) {
            return 'has_inconsistencies';
        } else {
            return 'validated';
        }
    }

    /**
     * Generate status message
     */
    private function generateStatusMessage(
        string $status,
        array $excelValidation,
        array $crossReferenceValidation
    ): string {
        switch ($status) {
            case 'validation_failed':
                $errorCount = count($excelValidation['errors']) + count($crossReferenceValidation['errors']);
                return "Validation failed with {$errorCount} critical errors. Please review and fix the issues.";

            case 'has_inconsistencies':
                $warningCount = count($excelValidation['warnings']) + count($crossReferenceValidation['warnings']);
                return "Validation completed with {$warningCount} warnings. Review issues before processing claims.";

            case 'validated':
                return 'Validation completed successfully. Claims are ready for processing.';

            default:
                return 'Validation status unknown.';
        }
    }

    /**
     * Update bulk upload status with comprehensive data
     */
    private function updateBulkUploadStatus(
        BulkUpload $bulkUpload,
        string $status,
        string $message,
        array $excelValidation,
        array $crossReferenceValidation,
        string $validationId
    ): void {
        DB::transaction(function () use ($bulkUpload, $status, $message, $excelValidation, $crossReferenceValidation, $validationId) {
            // Update bulk upload
            $bulkUpload->update([
                'status' => $status,
                'validation_completed_at' => now(),
                'error_message' => in_array($status, ['validation_failed', 'has_inconsistencies']) ? $message : null
            ]);

            // Create or update validation record
            $bulkUpload->validation()->updateOrCreate(
                ['bulk_upload_id' => $this->bulkUploadId],
                [
                    'status' => $status,
                    'total_rows_processed' => $excelValidation['total_rows'],
                    'valid_rows' => $excelValidation['valid_rows'],
                    'invalid_rows' => $excelValidation['invalid_rows'],
                    'files_found' => $crossReferenceValidation['files_found'],
                    'files_missing' => $crossReferenceValidation['files_missing'],
                    'validation_summary' => $this->generateValidationSummary($excelValidation, $crossReferenceValidation),
                    'validation_details' => json_encode([
                        'excel' => $excelValidation,
                        'files' => $crossReferenceValidation,
                        'validation_id' => $validationId,
                        'performance' => [
                            'memory_peak' => memory_get_peak_usage(true),
                            'processing_time' => microtime(true)
                        ]
                    ]),
                    'completed_at' => now()
                ]
            );
        });
    }

    /**
     * Dispatch claims processing job
     */
    private function dispatchClaimsProcessing(string $validationId): void
    {
        $config = config('bulk-upload.queues.claims_processing', []);

        Log::info("Validation passed, dispatching claims processing", [
            'bulk_upload_id' => $this->bulkUploadId,
            'validation_id' => $validationId
        ]);

        ProcessBulkClaimsJob::dispatch($this->bulkUploadId)
            ->onQueue($config['queue'] ?? 'claims-processing')
            ->onConnection($config['connection'] ?? 'redis')
            ->delay(now()->addSeconds(30));
    }

    /**
     * Send validation notification with enhanced details
     */
    private function sendValidationNotification(
        User $user,
        BulkUpload $bulkUpload,
        string $status,
        string $message,
        string $validationId
    ): void {
        try {
            $enhancedMessage = $message . "\n\n";
            $enhancedMessage .= "Validation ID: {$validationId}\n";
            $enhancedMessage .= "Completed: " . now()->format('Y-m-d H:i:s');

            Mail::to($user->email)->send(new BulkUploadStatusMail(
                $bulkUpload->fresh(),
                $status,
                $enhancedMessage
            ));

            Log::info("Validation notification sent", [
                'bulk_upload_id' => $this->bulkUploadId,
                'validation_id' => $validationId,
                'status' => $status
            ]);
        } catch (Exception $e) {
            Log::error("Failed to send validation notification", [
                'validation_id' => $validationId,
                'error' => $e->getMessage()
            ]);
            // Don't throw - this is not critical enough to fail the validation
        }
    }

    /**
     * Log validation performance metrics
     */
    private function logValidationPerformance(
        string $validationId,
        float $startTime,
        int $startMemory,
        string $status,
        ?Throwable $error = null
    ): void {
        if (!config('bulk-upload.monitoring.enable_performance_logging', true)) {
            return;
        }

        $metrics = [
            'validation_id' => $validationId,
            'bulk_upload_id' => $this->bulkUploadId,
            'status' => $status,
            'processing_time_ms' => round((microtime(true) - $startTime) * 1000),
            'memory_start_mb' => round($startMemory / 1024 / 1024, 2),
            'memory_end_mb' => round(memory_get_usage(true) / 1024 / 1024, 2),
            'memory_peak_mb' => round(memory_get_peak_usage(true) / 1024 / 1024, 2),
            'attempt' => $this->attempts() + 1
        ];

        if ($error) {
            $metrics['error_class'] = get_class($error);
            $metrics['error_message'] = $error->getMessage();
        }

        Log::info("Validation performance metrics", $metrics);
    }

    /**
     * Perform final cleanup
     */
    private function performFinalCleanup(string $validationId): void
    {
        try {
            // Final memory cleanup
            $this->performMemoryCleanup();

            // Clean up any temporary data
            Cache::forget("validation:temp:{$validationId}");

            Log::debug("Final cleanup completed", ['validation_id' => $validationId]);
        } catch (Exception $e) {
            Log::error("Final cleanup failed", [
                'validation_id' => $validationId,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function handleValidationFailure(Exception $exception)
    {
        try {
            $bulkUpload = BulkUpload::find($this->bulkUploadId);
            if ($bulkUpload) {
                $bulkUpload->update([
                    'status' => 'validation_failed',
                    'error_message' => 'Validation process failed: ' . $exception->getMessage()
                ]);

                $user = $bulkUpload->user;
                if ($user) {
                    Mail::to($user->email)->send(new BulkUploadStatusMail(
                        $bulkUpload,
                        'validation_failed',
                        'Validation process encountered an error. Please try uploading again.'
                    ));
                }
            }
        } catch (Exception $e) {
            Log::error("Failed to handle validation failure notification: " . $e->getMessage());
        }
    }

    public function failed(Exception $exception)
    {
        Log::error("ValidateBulkUploadJob failed permanently", [
            'bulk_upload_id' => $this->bulkUploadId,
            'error' => $exception->getMessage()
        ]);

        $this->handleValidationFailure($exception);
    }

    public function tags()
    {
        return ['bulk-upload', 'validation', "bulk-upload:{$this->bulkUploadId}"];
    }
}