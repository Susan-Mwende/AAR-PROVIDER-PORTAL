<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class BulkUploadFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'bulk_upload_id',
        'filename',
        'file_path',
        'file_size',
        'file_extension',
        'mime_type',
        'file_modified_at',
        'validation_status',
        'found_in_excel',
        'excel_row_number',
        'excel_data',
        'validation_issues',
        'validation_notes',
        'patient_name',
        'provider_name',
        'claim_amount',
        'claim_type',
        'date_of_service',
        'file_checksum'
    ];

    protected $casts = [
        'file_size' => 'integer',
        'file_modified_at' => 'datetime',
        'found_in_excel' => 'boolean',
        'excel_row_number' => 'integer',
        'excel_data' => 'json',
        'validation_issues' => 'json',
        'claim_amount' => 'decimal:2',
        'date_of_service' => 'date'
    ];

    /**
     * Get the bulk upload this file belongs to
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
            'valid' => 'badge-success',
            'warning' => 'badge-warning',
            'missing' => 'badge-danger',
            'extra' => 'badge-info',
            'error' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get human readable validation status
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->validation_status) {
            'valid' => 'Valid',
            'warning' => 'Warning',
            'missing' => 'Missing',
            'extra' => 'Extra',
            'error' => 'Error',
            default => ucfirst($this->validation_status)
        };
    }

    /**
     * Get validation status icon
     */
    public function getStatusIconAttribute(): string
    {
        return match($this->validation_status) {
            'valid' => 'fas fa-check-circle text-success',
            'warning' => 'fas fa-exclamation-triangle text-warning',
            'missing' => 'fas fa-times-circle text-danger',
            'extra' => 'fas fa-info-circle text-info',
            'error' => 'fas fa-exclamation-circle text-danger',
            default => 'fas fa-question-circle text-secondary'
        };
    }

    /**
     * Check if file is valid
     */
    public function isValid(): bool
    {
        return $this->validation_status === 'valid';
    }

    /**
     * Check if file has warnings
     */
    public function hasWarnings(): bool
    {
        return $this->validation_status === 'warning';
    }

    /**
     * Check if file is missing
     */
    public function isMissing(): bool
    {
        return $this->validation_status === 'missing';
    }

    /**
     * Check if file is extra
     */
    public function isExtra(): bool
    {
        return $this->validation_status === 'extra';
    }

    /**
     * Check if file has errors
     */
    public function hasErrors(): bool
    {
        return $this->validation_status === 'error';
    }

    /**
     * Get formatted file size
     */
    public function getFormattedSizeAttribute(): string
    {
        return $this->formatBytes($this->file_size);
    }

    /**
     * Get validation issues array
     */
    public function getIssuesAttribute(): array
    {
        return $this->validation_issues ?? [];
    }

    /**
     * Get Excel data array
     */
    public function getExcelRowDataAttribute(): array
    {
        return $this->excel_data ?? [];
    }

    /**
     * Get formatted claim amount
     */
    public function getFormattedClaimAmountAttribute(): string
    {
        if (!$this->claim_amount) {
            return 'N/A';
        }

        return '$' . number_format($this->claim_amount, 2);
    }

    /**
     * Get formatted date of service
     */
    public function getFormattedDateOfServiceAttribute(): string
    {
        if (!$this->date_of_service) {
            return 'N/A';
        }

        return $this->date_of_service->format('M d, Y');
    }

    /**
     * Get file type icon
     */
    public function getFileTypeIconAttribute(): string
    {
        return match(strtolower($this->file_extension)) {
            'pdf' => 'fas fa-file-pdf text-danger',
            'doc', 'docx' => 'fas fa-file-word text-primary',
            'xls', 'xlsx' => 'fas fa-file-excel text-success',
            'jpg', 'jpeg', 'png', 'gif' => 'fas fa-file-image text-info',
            'zip', 'rar' => 'fas fa-file-archive text-warning',
            'txt' => 'fas fa-file-alt text-secondary',
            default => 'fas fa-file text-secondary'
        };
    }

    /**
     * Get file download URL
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('bulk-uploads.download-file', [$this->bulk_upload_id, $this->id]);
    }

    /**
     * Get file preview URL (if applicable)
     */
    public function getPreviewUrlAttribute(): ?string
    {
        $previewableTypes = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'txt'];

        if (in_array(strtolower($this->file_extension), $previewableTypes)) {
            return route('bulk-uploads.preview-file', [$this->bulk_upload_id, $this->id]);
        }

        return null;
    }

    /**
     * Check if file can be previewed
     */
    public function canPreview(): bool
    {
        return $this->preview_url !== null;
    }

    /**
     * Get validation issue count
     */
    public function getIssueCountAttribute(): int
    {
        return count($this->getIssuesAttribute());
    }

    /**
     * Get validation summary
     */
    public function getValidationSummaryAttribute(): string
    {
        $issues = $this->getIssuesAttribute();

        if (empty($issues)) {
            return $this->isValid() ? 'No issues found' : 'File ' . $this->status_label;
        }

        return count($issues) . ' issue(s) found';
    }

    /**
     * Check if file has Excel data
     */
    public function hasExcelData(): bool
    {
        return $this->found_in_excel && !empty($this->excel_data);
    }

    /**
     * Get Excel data as formatted string
     */
    public function getExcelDataSummaryAttribute(): string
    {
        if (!$this->hasExcelData()) {
            return 'No Excel data';
        }

        $parts = [];

        if ($this->patient_name) {
            $parts[] = "Patient: {$this->patient_name}";
        }

        if ($this->provider_name) {
            $parts[] = "Provider: {$this->provider_name}";
        }

        if ($this->claim_amount) {
            $parts[] = "Amount: {$this->formatted_claim_amount}";
        }

        return implode(' | ', $parts) ?: 'Excel data available';
    }

    /**
     * Scope for specific validation status
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('validation_status', $status);
    }

    /**
     * Scope for files found in Excel
     */
    public function scopeFoundInExcel($query)
    {
        return $query->where('found_in_excel', true);
    }

    /**
     * Scope for files not found in Excel
     */
    public function scopeNotFoundInExcel($query)
    {
        return $query->where('found_in_excel', false);
    }

    /**
     * Scope for files with issues
     */
    public function scopeWithIssues($query)
    {
        return $query->whereIn('validation_status', ['warning', 'missing', 'error']);
    }

    /**
     * Scope for valid files
     */
    public function scopeValid($query)
    {
        return $query->where('validation_status', 'valid');
    }

    /**
     * Scope for specific file types
     */
    public function scopeOfType($query, string $extension)
    {
        return $query->where('file_extension', strtolower($extension));
    }

    /**
     * Scope for files with specific patient
     */
    public function scopeForPatient($query, string $patientName)
    {
        return $query->where('patient_name', 'like', "%{$patientName}%");
    }

    /**
     * Scope for files with specific provider
     */
    public function scopeForProvider($query, string $providerName)
    {
        return $query->where('provider_name', 'like', "%{$providerName}%");
    }

    /**
     * Scope for files with claim amount range
     */
    public function scopeAmountBetween($query, float $min, float $max)
    {
        return $query->whereBetween('claim_amount', [$min, $max]);
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(?int $bytes): string
    {
        if (!$bytes) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $factor = floor(log($bytes, 1024));

        return round($bytes / pow(1024, $factor), 2) . ' ' . $units[$factor];
    }
}