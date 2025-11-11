<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BulkUploadFile extends Model
{
    protected $fillable = [
        'bulk_upload_id',
        'filename',
        'file_path',
        'file_size',
        'file_extension',
        'file_modified_at',
        'found_in_excel',
        'excel_row_number',
        'patient_name',
        'provider_name',
        'claim_amount',
        'claim_type',
        'date_of_service',
        'validation_status',
        'issue_count',
        'issues_data'
    ];

    protected $casts = [
        'found_in_excel' => 'boolean',
        'file_modified_at' => 'datetime',
        'issues_data' => 'array'
    ];

    /**
     * Get the bulk upload that owns this file
     */
    public function bulkUpload(): BelongsTo
    {
        return $this->belongsTo(BulkUpload::class);
    }

    /**
     * Get formatted file size
     */
    public function getFormattedSizeAttribute(): string
    {
        if (!$this->file_size) {
            return 'N/A';
        }

        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Get file type icon CSS class
     */
    public function getFileTypeIconAttribute(): string
    {
        $icons = [
            'pdf' => 'fas fa-file-pdf text-danger',
            'doc' => 'fas fa-file-word text-primary',
            'docx' => 'fas fa-file-word text-primary',
            'xlsx' => 'fas fa-file-excel text-success',
            'xls' => 'fas fa-file-excel text-success',
            'zip' => 'fas fa-file-archive text-warning',
            'txt' => 'fas fa-file-alt text-secondary',
            'png' => 'fas fa-file-image text-info',
            'jpg' => 'fas fa-file-image text-info',
            'jpeg' => 'fas fa-file-image text-info',
        ];

        return $icons[strtolower($this->file_extension)] ?? 'fas fa-file text-secondary';
    }

    /**
     * Get status badge CSS class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        $classes = [
            'valid' => 'bg-success',
            'warning' => 'bg-warning',
            'missing' => 'bg-danger',
            'extra' => 'bg-info'
        ];

        return $classes[$this->validation_status] ?? 'bg-secondary';
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'valid' => 'Valid',
            'warning' => 'Warning',
            'missing' => 'Missing',
            'extra' => 'Extra'
        ];

        return $labels[$this->validation_status] ?? 'Unknown';
    }

    /**
     * Get formatted claim amount
     */
    public function getFormattedClaimAmountAttribute(): string
    {
        return $this->claim_amount ? number_format($this->claim_amount, 2) : 'N/A';
    }

    /**
     * Check if file has Excel data
     */
    public function hasExcelData(): bool
    {
        return $this->found_in_excel && !empty($this->patient_name);
    }

    /**
     * Check if file can be previewed
     */
    public function canPreview(): bool
    {
        $previewableExtensions = ['pdf', 'txt', 'jpg', 'jpeg', 'png'];
        return in_array(strtolower($this->file_extension), $previewableExtensions);
    }

    /**
     * Get download URL for this file
     */
    public function getDownloadUrlAttribute(): string
    {
        return route('bulk-uploads.download-file', [
            'bulkUploadId' => $this->bulk_upload_id,
            'fileId' => $this->id
        ]);
    }
}