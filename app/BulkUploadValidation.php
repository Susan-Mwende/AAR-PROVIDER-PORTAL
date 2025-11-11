<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BulkUploadValidation extends Model
{
    protected $fillable = [
        'bulk_upload_id',
        'status',
        'total_rows_processed',
        'valid_rows',
        'invalid_rows',
        'files_found',
        'files_missing',
        'validation_summary',
        'validation_details',
        'completed_at'
    ];

    protected $casts = [
        'validation_details' => 'array',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the bulk upload that owns this validation
     */
    public function bulkUpload(): BelongsTo
    {
        return $this->belongsTo(BulkUpload::class);
    }

    /**
     * Get validation status badge CSS class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        $classes = [
            'pending' => 'bg-secondary',
            'validating' => 'bg-info',
            'validated' => 'bg-success',
            'has_inconsistencies' => 'bg-warning',
            'validation_failed' => 'bg-danger',
            'failed' => 'bg-danger'
        ];

        return $classes[$this->status] ?? 'bg-secondary';
    }

    /**
     * Get validation status label
     */
    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'pending' => 'Pending',
            'validating' => 'Validating',
            'validated' => 'Validated',
            'has_inconsistencies' => 'Has Issues',
            'validation_failed' => 'Failed',
            'failed' => 'Failed'
        ];

        return $labels[$this->status] ?? 'Unknown';
    }

    /**
     * Get validation success rate
     */
    public function getSuccessRateAttribute(): float
    {
        if ($this->total_rows_processed <= 0) {
            return 0;
        }

        return round(($this->valid_rows / $this->total_rows_processed) * 100, 2);
    }

    /**
     * Get file match rate
     */
    public function getFileMatchRateAttribute(): float
    {
        $totalFiles = $this->files_found + $this->files_missing;
        if ($totalFiles <= 0) {
            return 0;
        }

        return round(($this->files_found / $totalFiles) * 100, 2);
    }

    /**
     * Check if validation has critical issues
     */
    public function hasCriticalIssuesAttribute(): bool
    {
        return $this->invalid_rows > 0 || $this->files_missing > 0;
    }

    /**
     * Get validation details for a specific category
     */
    public function getValidationDetail(string $category): array
    {
        return $this->validation_details[$category] ?? [];
    }

    /**
     * Get Excel validation details
     */
    public function getExcelValidationAttribute(): array
    {
        return $this->getValidationDetail('excel');
    }

    /**
     * Get file validation details
     */
    public function getFileValidationAttribute(): array
    {
        return $this->getValidationDetail('files');
    }

    /**
     * Get validation errors
     */
    public function getValidationErrors(): array
    {
        $errors = [];

        $excelValidation = $this->getExcelValidation();
        if (!empty($excelValidation['errors'])) {
            $errors = array_merge($errors, $excelValidation['errors']);
        }

        $fileValidation = $this->getFileValidation();
        if (!empty($fileValidation['errors'])) {
            $errors = array_merge($errors, $fileValidation['errors']);
        }

        return $errors;
    }

    /**
     * Get validation warnings
     */
    public function getValidationWarnings(): array
    {
        $warnings = [];

        $excelValidation = $this->getExcelValidation();
        if (!empty($excelValidation['warnings'])) {
            $warnings = array_merge($warnings, $excelValidation['warnings']);
        }

        $fileValidation = $this->getFileValidation();
        if (!empty($fileValidation['warnings'])) {
            $warnings = array_merge($warnings, $fileValidation['warnings']);
        }

        return $warnings;
    }

    /**
     * Get processing duration
     */
    public function getProcessingDurationAttribute(): ?string
    {
        if (!$this->completed_at || !$this->created_at) {
            return null;
        }

        $duration = $this->created_at->diffInMinutes($this->completed_at);

        if ($duration < 1) {
            return 'Less than 1 minute';
        } elseif ($duration < 60) {
            return "{$duration} minutes";
        } else {
            $hours = floor($duration / 60);
            $minutes = $duration % 60;
            return "{$hours}h {$minutes}m";
        }
    }

    /**
     * Scope for validations with specific status
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for completed validations
     */
    public function scopeCompleted($query)
    {
        return $query->whereIn('status', ['validated', 'has_inconsistencies', 'validation_failed']);
    }

    /**
     * Scope for successful validations
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'validated');
    }

    /**
     * Scope for failed validations
     */
    public function scopeFailed($query)
    {
        return $query->whereIn('status', ['validation_failed', 'failed']);
    }
}