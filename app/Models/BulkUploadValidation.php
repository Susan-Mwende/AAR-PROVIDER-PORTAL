<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BulkUploadValidation extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulk_upload_id',
        'validation_status',
        'validation_summary',
        'total_files_in_archive',
        'total_rows_in_excel',
        'critical_issues_count',
        'warning_issues_count',
        'missing_files_count',
        'extra_files_count',
        'data_mismatch_count',
        'inconsistencies_data',
        'archive_contents_data',
        'excel_data',
        'validation_duration_seconds',
        'memory_usage_mb',
        'validation_started_at',
        'validated_at'
    ];

    protected $casts = [
        'total_files_in_archive' => 'integer',
        'total_rows_in_excel' => 'integer',
        'critical_issues_count' => 'integer',
        'warning_issues_count' => 'integer',
        'missing_files_count' => 'integer',
        'extra_files_count' => 'integer',
        'data_mismatch_count' => 'integer',
        'inconsistencies_data' => 'json',
        'archive_contents_data' => 'json',
        'excel_data' => 'json',
        'validation_duration_seconds' => 'integer',
        'memory_usage_mb' => 'integer',
        'validation_started_at' => 'datetime',
        'validated_at' => 'datetime'
    ];

    /**
     * Get the bulk upload this validation belongs to
     */
    public function bulkUpload(): BelongsTo
    {
        return $this->belongsTo(BulkUpload::class);
    }

    /**
     * Get validation status badge class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->validation_status) {
            'passed' => 'badge-success',
            'warning' => 'badge-warning',
            'failed' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get human readable validation status
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->validation_status) {
            'passed' => 'Passed',
            'warning' => 'Passed with Warnings',
            'failed' => 'Failed',
            default => ucfirst($this->validation_status)
        };
    }

    /**
     * Check if validation passed
     */
    public function hasPassed(): bool
    {
        return $this->validation_status === 'passed';
    }

    /**
     * Check if validation failed
     */
    public function hasFailed(): bool
    {
        return $this->validation_status === 'failed';
    }

    /**
     * Check if validation has warnings
     */
    public function hasWarnings(): bool
    {
        return $this->validation_status === 'warning' || $this->warning_issues_count > 0;
    }

    /**
     * Check if validation has critical issues
     */
    public function hasCriticalIssues(): bool
    {
        return $this->critical_issues_count > 0;
    }

    /**
     * Get total issues count
     */
    public function getTotalIssuesCountAttribute(): int
    {
        return $this->critical_issues_count + $this->warning_issues_count;
    }

    /**
     * Get formatted validation duration
     */
    public function getFormattedDurationAttribute(): string
    {
        if (!$this->validation_duration_seconds) {
            return 'Unknown';
        }

        $seconds = $this->validation_duration_seconds;

        if ($seconds < 60) {
            return $seconds . ' seconds';
        } elseif ($seconds < 3600) {
            return round($seconds / 60, 1) . ' minutes';
        } else {
            return round($seconds / 3600, 1) . ' hours';
        }
    }

    /**
     * Get formatted memory usage
     */
    public function getFormattedMemoryUsageAttribute(): string
    {
        if (!$this->memory_usage_mb) {
            return 'Unknown';
        }

        if ($this->memory_usage_mb < 1024) {
            return $this->memory_usage_mb . ' MB';
        } else {
            return round($this->memory_usage_mb / 1024, 1) . ' GB';
        }
    }

    /**
     * Get inconsistencies array
     */
    public function getInconsistenciesAttribute(): array
    {
        return $this->inconsistencies_data ?? [];
    }

    /**
     * Get archive contents array
     */
    public function getArchiveContentsAttribute(): array
    {
        return $this->archive_contents_data ?? [];
    }

    /**
     * Get Excel data array
     */
    public function getExcelRowsAttribute(): array
    {
        return $this->excel_data ?? [];
    }

    /**
     * Get critical issues
     */
    public function getCriticalIssuesAttribute(): array
    {
        $inconsistencies = $this->getInconsistenciesAttribute();
        return $inconsistencies['critical'] ?? [];
    }

    /**
     * Get warning issues
     */
    public function getWarningIssuesAttribute(): array
    {
        $inconsistencies = $this->getInconsistenciesAttribute();
        return $inconsistencies['warnings'] ?? [];
    }

    /**
     * Get missing files
     */
    public function getMissingFilesAttribute(): array
    {
        $inconsistencies = $this->getInconsistenciesAttribute();
        return $inconsistencies['missing_files'] ?? [];
    }

    /**
     * Get extra files
     */
    public function getExtraFilesAttribute(): array
    {
        $inconsistencies = $this->getInconsistenciesAttribute();
        return $inconsistencies['extra_files'] ?? [];
    }

    /**
     * Get data mismatches
     */
    public function getDataMismatchesAttribute(): array
    {
        $inconsistencies = $this->getInconsistenciesAttribute();
        return $inconsistencies['data_mismatches'] ?? [];
    }

    /**
     * Get success rate percentage
     */
    public function getSuccessRateAttribute(): float
    {
        if ($this->total_files_in_archive === 0) {
            return 0;
        }

        $validFiles = $this->total_files_in_archive - $this->missing_files_count;
        return round(($validFiles / $this->total_files_in_archive) * 100, 1);
    }

    /**
     * Get match rate percentage (files that have corresponding Excel entries)
     */
    public function getMatchRateAttribute(): float
    {
        if ($this->total_files_in_archive === 0) {
            return 0;
        }

        $matchedFiles = $this->total_files_in_archive - $this->missing_files_count - $this->extra_files_count;
        return round(($matchedFiles / $this->total_files_in_archive) * 100, 1);
    }

    /**
     * Get validation score (0-100)
     */
    public function getValidationScoreAttribute(): int
    {
        $score = 100;

        // Deduct points for critical issues
        $score -= $this->critical_issues_count * 10;

        // Deduct points for warnings
        $score -= $this->warning_issues_count * 2;

        // Deduct points for missing files
        $score -= $this->missing_files_count * 5;

        // Deduct points for data mismatches
        $score -= $this->data_mismatch_count * 3;

        return max(0, $score);
    }

    /**
     * Get performance metrics
     */
    public function getPerformanceMetricsAttribute(): array
    {
        return [
            'duration' => $this->formatted_duration,
            'memory_usage' => $this->formatted_memory_usage,
            'files_per_second' => $this->validation_duration_seconds > 0
                ? round($this->total_files_in_archive / $this->validation_duration_seconds, 2)
                : 0,
            'rows_per_second' => $this->validation_duration_seconds > 0
                ? round($this->total_rows_in_excel / $this->validation_duration_seconds, 2)
                : 0
        ];
    }

    /**
     * Scope for specific validation status
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('validation_status', $status);
    }

    /**
     * Scope for validations with issues
     */
    public function scopeWithIssues($query)
    {
        return $query->where(function ($q) {
            $q->where('critical_issues_count', '>', 0)
              ->orWhere('warning_issues_count', '>', 0);
        });
    }

    /**
     * Scope for recent validations
     */
    public function scopeRecent($query, int $days = 7)
    {
        return $query->where('validated_at', '>=', now()->subDays($days));
    }
}