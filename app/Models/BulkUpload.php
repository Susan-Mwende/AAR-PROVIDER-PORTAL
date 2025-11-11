<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\User;
use App\Models\BulkUploadValidation;
use App\Models\BulkUploadFile;

class BulkUpload extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'upload_batch_id',
        'archive_filename',
        'excel_filename',
        'archive_path',
        'excel_path',
        'archive_size',
        'excel_size',
        'status',
        'total_files_in_archive',
        'total_rows_in_excel',
        'matched_files_count',
        'missing_files_count',
        'extra_files_count',
        'error_message',
        'processing_metadata',
        'uploaded_at',
        'validation_started_at',
        'validation_completed_at'
    ];

    protected $casts = [
        'archive_size' => 'integer',
        'excel_size' => 'integer',
        'total_files_in_archive' => 'integer',
        'total_rows_in_excel' => 'integer',
        'matched_files_count' => 'integer',
        'missing_files_count' => 'integer',
        'extra_files_count' => 'integer',
        'processing_metadata' => 'json',
        'uploaded_at' => 'datetime',
        'validation_started_at' => 'datetime',
        'validation_completed_at' => 'datetime'
    ];

    /**
     * Get the user who created this bulk upload
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the validation results for this bulk upload
     */
    public function validation(): HasOne
    {
        return $this->hasOne(BulkUploadValidation::class);
    }

    /**
     * Get all files in this bulk upload
     */
    public function files(): HasMany
    {
        return $this->hasMany(BulkUploadFile::class);
    }

    /**
     * Get files with validation issues
     */
    public function filesWithIssues(): HasMany
    {
        return $this->hasMany(BulkUploadFile::class)
                    ->whereIn('validation_status', ['missing', 'warning', 'error']);
    }

    /**
     * Get valid files
     */
    public function validFiles(): HasMany
    {
        return $this->hasMany(BulkUploadFile::class)
                    ->where('validation_status', 'valid');
    }

    /**
     * Get missing files (in Excel but not in archive)
     */
    public function missingFiles(): HasMany
    {
        return $this->hasMany(BulkUploadFile::class)
                    ->where('validation_status', 'missing');
    }

    /**
     * Get extra files (in archive but not in Excel)
     */
    public function extraFiles(): HasMany
    {
        return $this->hasMany(BulkUploadFile::class)
                    ->where('validation_status', 'extra');
    }

    /**
     * Get formatted archive size
     */
    public function getFormattedArchiveSizeAttribute(): string
    {
        return $this->formatBytes($this->archive_size);
    }

    /**
     * Get formatted Excel size
     */
    public function getFormattedExcelSizeAttribute(): string
    {
        return $this->formatBytes($this->excel_size);
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'uploaded' => 'badge-secondary',
            'processing' => 'badge-info',
            'validated' => 'badge-success',
            'has_inconsistencies' => 'badge-warning',
            'validation_failed', 'failed' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get human readable status
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'uploaded' => 'Uploaded',
            'processing' => 'Processing',
            'validated' => 'Validated',
            'has_inconsistencies' => 'Has Issues',
            'validation_failed' => 'Validation Failed',
            'failed' => 'Failed',
            default => ucfirst($this->status)
        };
    }

    /**
     * Check if validation is complete
     */
    public function isValidationComplete(): bool
    {
        return in_array($this->status, ['validated', 'has_inconsistencies', 'validation_failed']);
    }

    /**
     * Check if upload is in progress
     */
    public function isProcessing(): bool
    {
        return in_array($this->status, ['uploaded', 'processing']);
    }

    /**
     * Check if validation passed
     */
    public function hasPassedValidation(): bool
    {
        return $this->status === 'validated';
    }

    /**
     * Check if there are inconsistencies
     */
    public function hasInconsistencies(): bool
    {
        return $this->status === 'has_inconsistencies';
    }

    /**
     * Get processing duration
     */
    public function getProcessingDurationAttribute(): ?string
    {
        if (!$this->validation_started_at || !$this->validation_completed_at) {
            return null;
        }

        $duration = $this->validation_completed_at->diffInSeconds($this->validation_started_at);

        if ($duration < 60) {
            return $duration . ' seconds';
        } elseif ($duration < 3600) {
            return round($duration / 60, 1) . ' minutes';
        } else {
            return round($duration / 3600, 1) . ' hours';
        }
    }

    /**
     * Get archive file download URL
     */
    public function getArchiveDownloadUrlAttribute(): ?string
    {
        if (!$this->archive_path) {
            return null;
        }

        return route('bulk-uploads.download-archive', $this->id);
    }

    /**
     * Get Excel file download URL
     */
    public function getExcelDownloadUrlAttribute(): ?string
    {
        if (!$this->excel_path) {
            return null;
        }

        return route('bulk-uploads.download-excel', $this->id);
    }

    /**
     * Check if archive file exists
     */
    public function archiveExists(): bool
    {
        return $this->archive_path && Storage::disk('local')->exists($this->archive_path);
    }

    /**
     * Check if Excel file exists
     */
    public function excelExists(): bool
    {
        return $this->excel_path && Storage::disk('local')->exists($this->excel_path);
    }

    /**
     * Get validation summary
     */
    public function getValidationSummaryAttribute(): string
    {
        if (!$this->validation) {
            return 'Validation not completed';
        }

        return $this->validation->validation_summary ?? 'No summary available';
    }

    /**
     * Get success rate percentage
     */
    public function getSuccessRateAttribute(): float
    {
        if ($this->total_files_in_archive === 0) {
            return 0;
        }

        return round(($this->matched_files_count / $this->total_files_in_archive) * 100, 1);
    }

    /**
     * Scope for recent uploads
     */
    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('uploaded_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Scope for specific status
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for user uploads
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope with validation issues
     */
    public function scopeWithIssues($query)
    {
        return $query->whereIn('status', ['has_inconsistencies', 'validation_failed']);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(?int $bytes): string
    {
        if (!$bytes) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $factor = floor(log($bytes, 1024));

        return round($bytes / pow(1024, $factor), 2) . ' ' . $units[$factor];
    }

    /**
     * Delete associated files when model is deleted
     */
    protected static function booted(): void
    {
        static::deleting(function (BulkUpload $bulkUpload) {
            // Delete physical files
            if ($bulkUpload->archive_path) {
                Storage::disk('local')->delete($bulkUpload->archive_path);
            }
            if ($bulkUpload->excel_path) {
                Storage::disk('local')->delete($bulkUpload->excel_path);
            }

            // Delete related records (cascade should handle this, but just in case)
            $bulkUpload->validation?->delete();
            $bulkUpload->files()->delete();
        });
    }
}