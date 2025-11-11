<?php

namespace App\Services;

use App\BulkUpload;
use App\BulkUploadFile;
use App\BulkUploadValidation;
use PhpOffice\PhpSpreadsheet\IOFactory;
use ZipArchive;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BulkUploadValidationService
{
    protected $supportedArchiveTypes = ['zip', 'rar'];
    protected $supportedExcelTypes = ['xlsx', 'xls', 'csv'];
    protected $requiredExcelColumns = [
        'filename',
        'patient_name',
        'provider_name',
        'claim_amount',
        'claim_type',
        'date_of_service'
    ];

    /**
     * Process bulk upload with validation
     */
    public function processBulkUpload(array $files, int $userId): array
    {
        $archiveFile = null;
        $excelFile = null;
        $errors = [];

        // Separate archive and Excel files
        foreach ($files as $file) {
            $extension = strtolower($file->getClientOriginalExtension());

            if (in_array($extension, $this->supportedArchiveTypes)) {
                if ($archiveFile) {
                    $errors[] = 'Multiple archive files detected. Please upload only one ZIP or RAR file.';
                } else {
                    $archiveFile = $file;
                }
            } elseif (in_array($extension, $this->supportedExcelTypes)) {
                if ($excelFile) {
                    $errors[] = 'Multiple Excel files detected. Please upload only one Excel file.';
                } else {
                    $excelFile = $file;
                }
            } else {
                $errors[] = "Unsupported file type: {$file->getClientOriginalName()}";
            }
        }

        // Validate required files
        if (!$archiveFile) {
            $errors[] = 'Archive file (ZIP or RAR) is required.';
        }
        if (!$excelFile) {
            $errors[] = 'Excel file (XLSX, XLS, or CSV) is required.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        try {
            // Create bulk upload record
            $bulkUpload = $this->createBulkUploadRecord($archiveFile, $excelFile, $userId);

            // Store files
            $archivePath = $this->storeFile($archiveFile, 'bulk-uploads/archives');
            $excelPath = $this->storeFile($excelFile, 'bulk-uploads/excel');

            // Update bulk upload with file paths
            $bulkUpload->update([
                'archive_path' => $archivePath,
                'excel_path' => $excelPath,
                'status' => 'processing'
            ]);

            // Extract and validate
            $validation = $this->validateFiles($bulkUpload, $archivePath, $excelPath);

            return [
                'success' => true,
                'bulk_upload_id' => $bulkUpload->id,
                'validation' => $validation
            ];

        } catch (\Exception $e) {
            Log::error('Bulk upload processing failed: ' . $e->getMessage());

            if (isset($bulkUpload)) {
                $bulkUpload->update(['status' => 'failed', 'error_message' => $e->getMessage()]);
            }

            return [
                'success' => false,
                'errors' => ['Processing failed: ' . $e->getMessage()]
            ];
        }
    }

    /**
     * Create bulk upload record
     */
    private function createBulkUploadRecord($archiveFile, $excelFile, int $userId): BulkUpload
    {
        return BulkUpload::create([
            'user_id' => $userId,
            'upload_batch_id' => Str::uuid(),
            'archive_filename' => $archiveFile->getClientOriginalName(),
            'excel_filename' => $excelFile->getClientOriginalName(),
            'archive_size' => $archiveFile->getSize(),
            'excel_size' => $excelFile->getSize(),
            'status' => 'uploaded',
            'uploaded_at' => Carbon::now()
        ]);
    }

    /**
     * Store uploaded file
     */
    private function storeFile($file, string $directory): string
    {
        $filename = Str::uuid() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                   . '.' . $file->getClientOriginalExtension();

        return $file->storeAs($directory, $filename, 'local');
    }

    /**
     * Validate files and find inconsistencies
     */
    public function validateFiles(BulkUpload $bulkUpload, string $archivePath, string $excelPath): array
    {
        try {
            // Extract archive contents
            $archiveContents = $this->extractArchiveContents($archivePath);

            // Parse Excel data
            $excelData = $this->parseExcelFile($excelPath);

            // Compare and find inconsistencies
            $inconsistencies = $this->findInconsistencies($archiveContents, $excelData);

            // Store validation results
            $validation = $this->storeValidationResults($bulkUpload, $archiveContents, $excelData, $inconsistencies);

            // Update bulk upload status
            $status = empty($inconsistencies['critical']) ? 'validated' : 'has_inconsistencies';
            $bulkUpload->update([
                'status' => $status,
                'total_files_in_archive' => count($archiveContents),
                'total_rows_in_excel' => count($excelData),
                'validation_completed_at' => Carbon::now()
            ]);

            return [
                'archive_contents' => $archiveContents,
                'excel_data' => $excelData,
                'inconsistencies' => $inconsistencies,
                'validation_id' => $validation->id
            ];

        } catch (\Exception $e) {
            $bulkUpload->update([
                'status' => 'validation_failed',
                'error_message' => $e->getMessage()
            ]);

            throw $e;
        }
    }

    /**
     * Extract archive contents
     */
    private function extractArchiveContents(string $archivePath): array
    {
        $fullPath = Storage::disk('local')->path($archivePath);
        $contents = [];

        if (str_ends_with(strtolower($archivePath), '.zip')) {
            $zip = new ZipArchive();
            $result = $zip->open($fullPath);

            if ($result !== TRUE) {
                throw new \Exception("Failed to open ZIP file. Error code: $result");
            }

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);

                // Skip directories and hidden files
                if (!str_ends_with($stat['name'], '/') && !str_starts_with(basename($stat['name']), '.')) {
                    $contents[] = [
                        'filename' => basename($stat['name']),
                        'full_path' => $stat['name'],
                        'size' => $stat['size'],
                        'modified_time' => date('Y-m-d H:i:s', $stat['mtime']),
                        'extension' => strtolower(pathinfo($stat['name'], PATHINFO_EXTENSION))
                    ];
                }
            }

            $zip->close();

        } elseif (str_ends_with(strtolower($archivePath), '.rar')) {
            // For RAR files, we would need a RAR extension or use exec with unrar
            throw new \Exception('RAR file support requires additional configuration. Please use ZIP files.');
        }

        return $contents;
    }

    /**
     * Parse Excel file
     */
    private function parseExcelFile(string $excelPath): array
    {
        $fullPath = Storage::disk('local')->path($excelPath);
        $data = [];

        try {
            $spreadsheet = IOFactory::load($fullPath);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();

            if (empty($rows)) {
                throw new \Exception('Excel file is empty');
            }

            // Get headers from first row
            $headers = array_map('trim', $rows[0]);

            // Validate required columns
            $this->validateExcelHeaders($headers);

            // Process data rows
            for ($i = 1; $i < count($rows); $i++) {
                $row = $rows[$i];

                // Skip empty rows
                if (empty(array_filter($row))) {
                    continue;
                }

                $rowData = [];
                foreach ($headers as $index => $header) {
                    $rowData[strtolower(str_replace(' ', '_', $header))] = $row[$index] ?? '';
                }

                // Add row number for reference
                $rowData['excel_row_number'] = $i + 1;
                $data[] = $rowData;
            }

        } catch (\Exception $e) {
            throw new \Exception('Failed to parse Excel file: ' . $e->getMessage());
        }

        return $data;
    }

    /**
     * Validate Excel headers
     */
    private function validateExcelHeaders(array $headers): void
    {
        $normalizedHeaders = array_map(function($header) {
            return strtolower(str_replace(' ', '_', trim($header)));
        }, $headers);

        $missingColumns = [];
        foreach ($this->requiredExcelColumns as $required) {
            if (!in_array($required, $normalizedHeaders)) {
                $missingColumns[] = $required;
            }
        }

        if (!empty($missingColumns)) {
            throw new \Exception('Missing required columns in Excel file: ' . implode(', ', $missingColumns));
        }
    }

    /**
     * Find inconsistencies between archive and Excel data
     */
    private function findInconsistencies(array $archiveContents, array $excelData): array
    {
        $inconsistencies = [
            'critical' => [],
            'warnings' => [],
            'missing_files' => [],
            'extra_files' => [],
            'data_mismatches' => []
        ];

        // Create lookup arrays
        $archiveFiles = array_column($archiveContents, 'filename');
        $excelFilenames = array_column($excelData, 'filename');

        // Find missing files (in Excel but not in archive)
        foreach ($excelFilenames as $index => $filename) {
            if (!in_array($filename, $archiveFiles)) {
                $inconsistencies['missing_files'][] = [
                    'filename' => $filename,
                    'excel_row' => $excelData[$index]['excel_row_number'],
                    'message' => "File '{$filename}' listed in Excel but not found in archive"
                ];
                $inconsistencies['critical'][] = "Missing file: {$filename} (Excel row {$excelData[$index]['excel_row_number']})";
            }
        }

        // Find extra files (in archive but not in Excel)
        foreach ($archiveFiles as $filename) {
            if (!in_array($filename, $excelFilenames)) {
                $inconsistencies['extra_files'][] = [
                    'filename' => $filename,
                    'message' => "File '{$filename}' found in archive but not listed in Excel"
                ];
                $inconsistencies['warnings'][] = "Extra file: {$filename} (not in Excel)";
            }
        }

        // Validate data consistency
        foreach ($excelData as $row) {
            $filename = $row['filename'];

            // Check for empty required fields
            $emptyFields = [];
            foreach ($this->requiredExcelColumns as $field) {
                if (empty(trim($row[$field] ?? ''))) {
                    $emptyFields[] = $field;
                }
            }

            if (!empty($emptyFields)) {
                $inconsistencies['data_mismatches'][] = [
                    'filename' => $filename,
                    'excel_row' => $row['excel_row_number'],
                    'issue' => 'Empty required fields',
                    'details' => 'Missing data for: ' . implode(', ', $emptyFields)
                ];
                $inconsistencies['warnings'][] = "Row {$row['excel_row_number']}: Empty fields in {$filename}";
            }

            // Validate claim amount
            $amount = $row['claim_amount'] ?? '';
            if (!empty($amount) && (!is_numeric($amount) || $amount < 0)) {
                $inconsistencies['data_mismatches'][] = [
                    'filename' => $filename,
                    'excel_row' => $row['excel_row_number'],
                    'issue' => 'Invalid claim amount',
                    'details' => "Amount '{$amount}' is not a valid positive number"
                ];
                $inconsistencies['warnings'][] = "Row {$row['excel_row_number']}: Invalid amount in {$filename}";
            }

            // Validate date format
            $dateOfService = $row['date_of_service'] ?? '';
            if (!empty($dateOfService)) {
                try {
                    Carbon::parse($dateOfService);
                } catch (\Exception $e) {
                    $inconsistencies['data_mismatches'][] = [
                        'filename' => $filename,
                        'excel_row' => $row['excel_row_number'],
                        'issue' => 'Invalid date format',
                        'details' => "Date '{$dateOfService}' is not in a valid format"
                    ];
                    $inconsistencies['warnings'][] = "Row {$row['excel_row_number']}: Invalid date in {$filename}";
                }
            }
        }

        return $inconsistencies;
    }

    /**
     * Store validation results in database
     */
    private function storeValidationResults(BulkUpload $bulkUpload, array $archiveContents, array $excelData, array $inconsistencies): BulkUploadValidation
    {
        $validation = BulkUploadValidation::create([
            'bulk_upload_id' => $bulkUpload->id,
            'validation_status' => empty($inconsistencies['critical']) ? 'passed' : 'failed',
            'total_files_in_archive' => count($archiveContents),
            'total_rows_in_excel' => count($excelData),
            'critical_issues_count' => count($inconsistencies['critical']),
            'warning_issues_count' => count($inconsistencies['warnings']),
            'inconsistencies_data' => json_encode($inconsistencies),
            'validation_summary' => $this->generateValidationSummary($inconsistencies),
            'validated_at' => Carbon::now()
        ]);

        // Store individual file records
        foreach ($archiveContents as $file) {
            BulkUploadFile::create([
                'bulk_upload_id' => $bulkUpload->id,
                'filename' => $file['filename'],
                'file_path' => $file['full_path'],
                'file_size' => $file['size'],
                'file_extension' => $file['extension'],
                'found_in_excel' => in_array($file['filename'], array_column($excelData, 'filename')),
                'validation_status' => $this->getFileValidationStatus($file['filename'], $inconsistencies)
            ]);
        }

        return $validation;
    }

    /**
     * Generate validation summary
     */
    private function generateValidationSummary(array $inconsistencies): string
    {
        $summary = [];

        if (!empty($inconsistencies['critical'])) {
            $summary[] = count($inconsistencies['critical']) . ' critical issues found';
        }

        if (!empty($inconsistencies['warnings'])) {
            $summary[] = count($inconsistencies['warnings']) . ' warnings found';
        }

        if (!empty($inconsistencies['missing_files'])) {
            $summary[] = count($inconsistencies['missing_files']) . ' files missing from archive';
        }

        if (!empty($inconsistencies['extra_files'])) {
            $summary[] = count($inconsistencies['extra_files']) . ' extra files in archive';
        }

        return empty($summary) ? 'Validation passed - no issues found' : implode('; ', $summary);
    }

    /**
     * Get file validation status
     */
    private function getFileValidationStatus(string $filename, array $inconsistencies): string
    {
        // Check if file has critical issues
        foreach ($inconsistencies['missing_files'] as $missing) {
            if ($missing['filename'] === $filename) {
                return 'missing';
            }
        }

        // Check if file has warnings
        foreach ($inconsistencies['data_mismatches'] as $mismatch) {
            if ($mismatch['filename'] === $filename) {
                return 'warning';
            }
        }

        // Check if it's an extra file
        foreach ($inconsistencies['extra_files'] as $extra) {
            if ($extra['filename'] === $filename) {
                return 'extra';
            }
        }

        return 'valid';
    }

    /**
     * Get validation details for a bulk upload
     */
    public function getValidationDetails(int $bulkUploadId): ?array
    {
        $bulkUpload = BulkUpload::with(['validation', 'files'])->find($bulkUploadId);

        if (!$bulkUpload || !$bulkUpload->validation) {
            return null;
        }

        $inconsistencies = json_decode($bulkUpload->validation->inconsistencies_data, true);

        return [
            'bulk_upload' => $bulkUpload,
            'validation' => $bulkUpload->validation,
            'files' => $bulkUpload->files,
            'inconsistencies' => $inconsistencies
        ];
    }

    /**
     * Re-validate existing bulk upload
     */
    public function revalidate(int $bulkUploadId): array
    {
        $bulkUpload = BulkUpload::findOrFail($bulkUploadId);

        if (!$bulkUpload->archive_path || !$bulkUpload->excel_path) {
            throw new \Exception('Archive or Excel file path not found');
        }

        // Clear existing validation data
        $bulkUpload->validation?->delete();
        $bulkUpload->files()->delete();

        // Re-run validation
        return $this->validateFiles($bulkUpload, $bulkUpload->archive_path, $bulkUpload->excel_path);
    }
}