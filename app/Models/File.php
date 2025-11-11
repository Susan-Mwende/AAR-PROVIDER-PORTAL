<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class File extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'filename',
        'upload_count',
        'total_size',
        'upload_ip',
        'uploaded_by'
    ];

    protected $casts = [
        'filename' => 'json',
        'upload_count' => 'integer',
        'total_size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $attributes = [
        'upload_count' => 0,
        'total_size' => 0
    ];

    /**
     * Get the human readable file size
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->total_size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Get files as an array
     */
    public function getFilesAttribute(): array
    {
        return is_string($this->filename) ? json_decode($this->filename, true) : $this->filename;
    }

    /**
     * Check if upload contains zip files
     */
    public function hasZipFiles(): bool
    {
        $files = $this->getFilesAttribute();

        if (!is_array($files)) {
            return false;
        }

        foreach ($files as $file) {
            if (isset($file['mime_type']) && $file['mime_type'] === 'application/zip') {
                return true;
            }
            if (isset($file['path']) && str_ends_with(strtolower($file['path']), '.zip')) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get zip files from the upload
     */
    public function getZipFiles(): array
    {
        $files = $this->getFilesAttribute();
        $zipFiles = [];

        if (!is_array($files)) {
            return $zipFiles;
        }

        foreach ($files as $file) {
            if (isset($file['mime_type']) && $file['mime_type'] === 'application/zip') {
                $zipFiles[] = $file;
            } elseif (isset($file['path']) && str_ends_with(strtolower($file['path']), '.zip')) {
                $zipFiles[] = $file;
            }
        }

        return $zipFiles;
    }

    /**
     * Get first file from upload
     */
    public function getFirstFile(): ?array
    {
        $files = $this->getFilesAttribute();
        return is_array($files) && !empty($files) ? $files[0] : null;
    }

    /**
     * Scope for recent uploads
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Scope for large files
     */
    public function scopeLargeFiles($query, int $minSizeInMB = 10)
    {
        return $query->where('total_size', '>=', $minSizeInMB * 1024 * 1024);
    }

    /**
     * Scope for files with zip content
     */
    public function scopeWithZips($query)
    {
        return $query->whereRaw("JSON_SEARCH(filename, 'one', 'application/zip') IS NOT NULL OR filename LIKE '%\".zip\"%'");
    }
}