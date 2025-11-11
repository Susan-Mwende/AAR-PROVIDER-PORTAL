<?php

namespace App\Services;

use ZipArchive;
use Exception;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ZipService
{
    /**
     * Create a zip file from an array of files
     *
     * @param array $files Array of file paths
     * @param string $zipName Name of the zip file to create
     * @param string $disk Storage disk to use (default: 'local')
     * @return bool|string Returns true on success, error message on failure
     */
    public function createZip(array $files, string $zipName, string $disk = 'local'): bool|string
    {
        $zip = new ZipArchive();
        $zipPath = Storage::disk($disk)->path($zipName);

        // Ensure directory exists
        $zipDir = dirname($zipPath);
        if (!is_dir($zipDir)) {
            mkdir($zipDir, 0755, true);
        }

        $result = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);

        if ($result !== TRUE) {
            $error = "Cannot create zip file: $zipPath. Error code: $result";
            Log::error($error);
            return $error;
        }

        foreach ($files as $file) {
            if (is_array($file)) {
                // If file is array, first element is file path, second is name in zip
                $filePath = $file[0];
                $fileName = $file[1];
            } else {
                $filePath = $file;
                $fileName = basename($file);
            }

            if (Storage::disk($disk)->exists($filePath)) {
                $fullPath = Storage::disk($disk)->path($filePath);
                $zip->addFile($fullPath, $fileName);
            } else {
                Log::warning("File not found: $filePath");
            }
        }

        $result = $zip->close();

        if (!$result) {
            $error = "Failed to close zip file: $zipPath";
            Log::error($error);
            return $error;
        }

        return true;
    }

    /**
     * Extract a zip file
     *
     * @param string $zipPath Path to the zip file
     * @param string $extractTo Directory to extract to
     * @param string $disk Storage disk to use (default: 'local')
     * @return bool|string Returns true on success, error message on failure
     */
    public function extractZip(string $zipPath, string $extractTo, string $disk = 'local'): bool|string
    {
        $zip = new ZipArchive();
        $fullZipPath = Storage::disk($disk)->path($zipPath);

        if (!file_exists($fullZipPath)) {
            $error = "Zip file not found: $fullZipPath";
            Log::error($error);
            return $error;
        }

        $result = $zip->open($fullZipPath);

        if ($result !== TRUE) {
            $error = "Cannot open zip file: $fullZipPath. Error code: $result";
            Log::error($error);
            return $error;
        }

        $extractPath = Storage::disk($disk)->path($extractTo);

        // Ensure extraction directory exists
        if (!is_dir($extractPath)) {
            mkdir($extractPath, 0755, true);
        }

        // Security check: prevent directory traversal
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $filename = $zip->getNameIndex($i);
            if (strpos($filename, '../') !== false || strpos($filename, '..\\') !== false) {
                $zip->close();
                $error = "Potential directory traversal attack detected in zip file";
                Log::error($error);
                return $error;
            }
        }

        $result = $zip->extractTo($extractPath);
        $zip->close();

        if (!$result) {
            $error = "Failed to extract zip file to: $extractPath";
            Log::error($error);
            return $error;
        }

        return true;
    }

    /**
     * Get list of files in a zip archive
     *
     * @param string $zipPath Path to the zip file
     * @param string $disk Storage disk to use (default: 'local')
     * @return array|string Returns array of file names on success, error message on failure
     */
    public function listZipContents(string $zipPath, string $disk = 'local'): array|string
    {
        $zip = new ZipArchive();
        $fullZipPath = Storage::disk($disk)->path($zipPath);

        if (!file_exists($fullZipPath)) {
            $error = "Zip file not found: $fullZipPath";
            Log::error($error);
            return $error;
        }

        $result = $zip->open($fullZipPath);

        if ($result !== TRUE) {
            $error = "Cannot open zip file: $fullZipPath. Error code: $result";
            Log::error($error);
            return $error;
        }

        $files = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $files[] = $zip->getNameIndex($i);
        }

        $zip->close();
        return $files;
    }

    /**
     * Add files to an existing zip archive
     *
     * @param string $zipPath Path to the existing zip file
     * @param array $files Array of file paths to add
     * @param string $disk Storage disk to use (default: 'local')
     * @return bool|string Returns true on success, error message on failure
     */
    public function addToZip(string $zipPath, array $files, string $disk = 'local'): bool|string
    {
        $zip = new ZipArchive();
        $fullZipPath = Storage::disk($disk)->path($zipPath);

        if (!file_exists($fullZipPath)) {
            $error = "Zip file not found: $fullZipPath";
            Log::error($error);
            return $error;
        }

        $result = $zip->open($fullZipPath);

        if ($result !== TRUE) {
            $error = "Cannot open zip file: $fullZipPath. Error code: $result";
            Log::error($error);
            return $error;
        }

        foreach ($files as $file) {
            if (is_array($file)) {
                $filePath = $file[0];
                $fileName = $file[1];
            } else {
                $filePath = $file;
                $fileName = basename($file);
            }

            if (Storage::disk($disk)->exists($filePath)) {
                $fullPath = Storage::disk($disk)->path($filePath);
                $zip->addFile($fullPath, $fileName);
            } else {
                Log::warning("File not found: $filePath");
            }
        }

        $result = $zip->close();

        if (!$result) {
            $error = "Failed to close zip file: $fullZipPath";
            Log::error($error);
            return $error;
        }

        return true;
    }

    /**
     * Get zip file information
     *
     * @param string $zipPath Path to the zip file
     * @param string $disk Storage disk to use (default: 'local')
     * @return array|string Returns array with zip info on success, error message on failure
     */
    public function getZipInfo(string $zipPath, string $disk = 'local'): array|string
    {
        $zip = new ZipArchive();
        $fullZipPath = Storage::disk($disk)->path($zipPath);

        if (!file_exists($fullZipPath)) {
            $error = "Zip file not found: $fullZipPath";
            Log::error($error);
            return $error;
        }

        $result = $zip->open($fullZipPath);

        if ($result !== TRUE) {
            $error = "Cannot open zip file: $fullZipPath. Error code: $result";
            Log::error($error);
            return $error;
        }

        $info = [
            'filename' => $fullZipPath,
            'num_files' => $zip->numFiles,
            'comment' => $zip->comment,
            'size' => filesize($fullZipPath),
            'files' => []
        ];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            $info['files'][] = [
                'name' => $stat['name'],
                'size' => $stat['size'],
                'compressed_size' => $stat['comp_size'],
                'modified_time' => date('Y-m-d H:i:s', $stat['mtime'])
            ];
        }

        $zip->close();
        return $info;
    }
}