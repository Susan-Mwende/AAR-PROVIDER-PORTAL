<?php

namespace App\Jobs;

use App\BulkUpload;
use App\BulkUploadFile;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use RarArchive;
use Exception;

class ExtractArchiveFilesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;
    public $timeout = 600; // 10 minutes
    public $failOnTimeout = true;

    protected $bulkUploadId;

    public function __construct(int $bulkUploadId)
    {
        $this->bulkUploadId = $bulkUploadId;
        $this->onQueue('file-processing');
    }

    public function handle()
    {
        try {
            Log::info("Starting archive extraction for bulk upload: {$this->bulkUploadId}");

            $bulkUpload = BulkUpload::find($this->bulkUploadId);
            if (!$bulkUpload) {
                Log::error("Bulk upload not found for extraction: {$this->bulkUploadId}");
                return;
            }

            if (!$bulkUpload->archiveExists()) {
                Log::error("Archive file not found for bulk upload: {$this->bulkUploadId}");
                $bulkUpload->update([
                    'status' => 'failed',
                    'error_message' => 'Archive file not found'
                ]);
                return;
            }

            $archivePath = Storage::disk('local')->path($bulkUpload->archive_path);
            $extractionResults = $this->extractArchive($archivePath, $bulkUpload->archive_filename);

            // Store file information in database
            $this->storeFileInformation($extractionResults, $bulkUpload);

            // Update bulk upload with file count
            $bulkUpload->update([
                'total_files_in_archive' => count($extractionResults['files'])
            ]);

            Log::info("Archive extraction completed for bulk upload: {$this->bulkUploadId}", [
                'files_extracted' => count($extractionResults['files']),
                'total_size' => array_sum(array_column($extractionResults['files'], 'size'))
            ]);

        } catch (Exception $e) {
            Log::error("Archive extraction failed", [
                'bulk_upload_id' => $this->bulkUploadId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $this->handleExtractionFailure($e);
            throw $e;
        }
    }

    private function extractArchive(string $archivePath, string $filename): array
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $files = [];
        $errors = [];

        switch ($extension) {
            case 'zip':
                $result = $this->extractZipArchive($archivePath);
                break;
            case 'rar':
                $result = $this->extractRarArchive($archivePath);
                break;
            default:
                throw new Exception("Unsupported archive format: {$extension}");
        }

        return $result;
    }

    private function extractZipArchive(string $archivePath): array
    {
        $zip = new ZipArchive();
        $files = [];
        $errors = [];

        $result = $zip->open($archivePath);
        if ($result !== TRUE) {
            throw new Exception("Failed to open ZIP archive. Error code: {$result}");
        }

        try {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if ($stat === false) {
                    $errors[] = "Failed to get stats for file index {$i}";
                    continue;
                }

                // Skip directories
                if ($stat['size'] == 0 && substr($stat['name'], -1) == '/') {
                    continue;
                }

                // Skip hidden files and system files
                if (strpos($stat['name'], '.') === 0 || strpos($stat['name'], '__MACOSX') !== false) {
                    continue;
                }

                // Get file content for analysis
                $content = $zip->getFromIndex($i);
                if ($content === false) {
                    $errors[] = "Failed to extract content for: {$stat['name']}";
                    continue;
                }

                $files[] = [
                    'filename' => basename($stat['name']),
                    'path' => $stat['name'],
                    'size' => $stat['size'],
                    'compressed_size' => $stat['comp_size'],
                    'modified_at' => date('Y-m-d H:i:s', $stat['mtime']),
                    'crc' => $stat['crc'],
                    'type' => $this->getFileType($stat['name']),
                    'content_preview' => $this->generateContentPreview($content, $stat['name'])
                ];

                Log::debug("Extracted file info", [
                    'filename' => $stat['name'],
                    'size' => $stat['size'],
                    'type' => $this->getFileType($stat['name'])
                ]);
            }

        } finally {
            $zip->close();
        }

        return [
            'files' => $files,
            'errors' => $errors,
            'total_files' => count($files),
            'total_size' => array_sum(array_column($files, 'size'))
        ];
    }

    private function extractRarArchive(string $archivePath): array
    {
        if (!extension_loaded('rar')) {
            throw new Exception("RAR extension is not loaded. Cannot extract RAR archives.");
        }

        $rar = RarArchive::open($archivePath);
        if ($rar === false) {
            throw new Exception("Failed to open RAR archive");
        }

        $files = [];
        $errors = [];

        try {
            $entries = $rar->getEntries();
            if ($entries === false) {
                throw new Exception("Failed to get RAR archive entries");
            }

            foreach ($entries as $entry) {
                // Skip directories
                if ($entry->isDirectory()) {
                    continue;
                }

                // Skip hidden files
                if (strpos($entry->getName(), '.') === 0) {
                    continue;
                }

                try {
                    $files[] = [
                        'filename' => basename($entry->getName()),
                        'path' => $entry->getName(),
                        'size' => $entry->getUnpackedSize(),
                        'compressed_size' => $entry->getPackedSize(),
                        'modified_at' => $entry->getFileTime()->format('Y-m-d H:i:s'),
                        'crc' => $entry->getCrc(),
                        'type' => $this->getFileType($entry->getName()),
                        'content_preview' => null // RAR content extraction is more complex
                    ];

                } catch (Exception $e) {
                    $errors[] = "Failed to process RAR entry: {$entry->getName()} - {$e->getMessage()}";
                }
            }

        } finally {
            $rar->close();
        }

        return [
            'files' => $files,
            'errors' => $errors,
            'total_files' => count($files),
            'total_size' => array_sum(array_column($files, 'size'))
        ];
    }

    private function getFileType(string $filename): string
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        $typeMap = [
            'pdf' => 'PDF Document',
            'jpg' => 'JPEG Image',
            'jpeg' => 'JPEG Image',
            'png' => 'PNG Image',
            'gif' => 'GIF Image',
            'doc' => 'Word Document',
            'docx' => 'Word Document',
            'xls' => 'Excel Spreadsheet',
            'xlsx' => 'Excel Spreadsheet',
            'txt' => 'Text Document',
            'csv' => 'CSV File'
        ];

        return $typeMap[$extension] ?? 'Unknown';
    }

    private function generateContentPreview(string $content, string $filename): ?string
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        // Only generate preview for text-based files
        if (in_array($extension, ['txt', 'csv'])) {
            return substr($content, 0, 500); // First 500 characters
        }

        // For binary files, just return file info
        return null;
    }

    private function storeFileInformation(array $extractionResults, BulkUpload $bulkUpload): void
    {
        // Clear existing file records
        BulkUploadFile::where('bulk_upload_id', $this->bulkUploadId)->delete();

        // Insert new file records
        foreach ($extractionResults['files'] as $fileInfo) {
            BulkUploadFile::create([
                'bulk_upload_id' => $this->bulkUploadId,
                'filename' => $fileInfo['filename'],
                'path_in_archive' => $fileInfo['path'],
                'file_size' => $fileInfo['size'],
                'compressed_size' => $fileInfo['compressed_size'],
                'file_type' => $fileInfo['type'],
                'file_modified_at' => $fileInfo['modified_at'],
                'crc_checksum' => $fileInfo['crc'],
                'content_preview' => $fileInfo['content_preview'],
                'validation_status' => 'pending',
                'found_in_excel' => false,
                'excel_row_number' => null,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Log any extraction errors
        if (!empty($extractionResults['errors'])) {
            Log::warning("Archive extraction had errors", [
                'bulk_upload_id' => $this->bulkUploadId,
                'errors' => $extractionResults['errors']
            ]);
        }
    }

    private function handleExtractionFailure(Exception $exception): void
    {
        try {
            $bulkUpload = BulkUpload::find($this->bulkUploadId);
            if ($bulkUpload) {
                $bulkUpload->update([
                    'status' => 'failed',
                    'error_message' => 'Archive extraction failed: ' . $exception->getMessage()
                ]);
            }
        } catch (Exception $e) {
            Log::error("Failed to update bulk upload status after extraction failure: " . $e->getMessage());
        }
    }

    public function failed(Exception $exception)
    {
        Log::error("ExtractArchiveFilesJob failed permanently", [
            'bulk_upload_id' => $this->bulkUploadId,
            'error' => $exception->getMessage()
        ]);

        $this->handleExtractionFailure($exception);
    }

    public function tags()
    {
        return ['bulk-upload', 'extraction', "bulk-upload:{$this->bulkUploadId}"];
    }
}