<?php

namespace App\Mail;

use App\BulkUpload;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BulkUploadStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $bulkUpload;
    public $status;
    public $message;
    public $actionUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(BulkUpload $bulkUpload, string $status, string $message = null)
    {
        $this->bulkUpload = $bulkUpload;
        $this->status = $status;
        $this->message = $message ?? $this->getDefaultMessage($status);
        $this->actionUrl = route('bulk-uploads.show', $bulkUpload->id);

        Log::info("Creating bulk upload status email", [
            'bulk_upload_id' => $bulkUpload->id,
            'status' => $status,
            'user_email' => $bulkUpload->user->email ?? 'unknown'
        ]);
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = $this->getEmailSubject();

        return $this->view('emails.bulk-upload-status')
                    ->subject($subject)
                    ->with([
                        'bulkUpload' => $this->bulkUpload,
                        'status' => $this->status,
                        'message' => $this->message,
                        'actionUrl' => $this->actionUrl,
                        'statusColor' => $this->getStatusColor(),
                        'statusIcon' => $this->getStatusIcon(),
                        'showActionButton' => $this->shouldShowActionButton()
                    ]);
    }

    /**
     * Get email subject based on status
     */
    private function getEmailSubject(): string
    {
        $subjects = [
            'processing' => 'Bulk Upload Processing Started',
            'validating' => 'Bulk Upload Validation in Progress',
            'validated' => 'Bulk Upload Validation Completed',
            'processing_claims' => 'Claims Processing Started',
            'completed' => 'Bulk Upload Completed Successfully',
            'has_inconsistencies' => 'Bulk Upload Validation - Issues Found',
            'validation_failed' => 'Bulk Upload Validation Failed',
            'processing_failed' => 'Bulk Upload Processing Failed',
            'failed' => 'Bulk Upload Failed'
        ];

        $baseSubject = $subjects[$this->status] ?? 'Bulk Upload Status Update';

        return "[Claims System] {$baseSubject} - Upload #{$this->bulkUpload->id}";
    }

    /**
     * Get default message for status
     */
    private function getDefaultMessage(string $status): string
    {
        $messages = [
            'processing' => 'Your bulk upload is being processed. This may take several minutes depending on the file size.',
            'validating' => 'We are validating your uploaded files and cross-referencing the data.',
            'validated' => 'Your bulk upload has been validated successfully and claims are being created.',
            'processing_claims' => 'Claims are being created from your validated data.',
            'completed' => 'Your bulk upload has been completed successfully. All claims have been created.',
            'has_inconsistencies' => 'Your bulk upload has been processed but some issues were found that need your attention.',
            'validation_failed' => 'Your bulk upload validation failed. Please review the errors and try again.',
            'processing_failed' => 'Your bulk upload processing failed. Please check the details and try again.',
            'failed' => 'Your bulk upload failed. Please review the error details and try uploading again.'
        ];

        return $messages[$status] ?? 'Your bulk upload status has been updated.';
    }

    /**
     * Get status color for email styling
     */
    private function getStatusColor(): string
    {
        $colors = [
            'processing' => '#007bff',
            'validating' => '#17a2b8',
            'validated' => '#28a745',
            'processing_claims' => '#ffc107',
            'completed' => '#28a745',
            'has_inconsistencies' => '#ffc107',
            'validation_failed' => '#dc3545',
            'processing_failed' => '#dc3545',
            'failed' => '#dc3545'
        ];

        return $colors[$this->status] ?? '#6c757d';
    }

    /**
     * Get status icon for email
     */
    private function getStatusIcon(): string
    {
        $icons = [
            'processing' => '⚙️',
            'validating' => '🔍',
            'validated' => '✅',
            'processing_claims' => '📋',
            'completed' => '🎉',
            'has_inconsistencies' => '⚠️',
            'validation_failed' => '❌',
            'processing_failed' => '❌',
            'failed' => '❌'
        ];

        return $icons[$this->status] ?? 'ℹ️';
    }

    /**
     * Determine if action button should be shown
     */
    private function shouldShowActionButton(): bool
    {
        return in_array($this->status, [
            'completed',
            'has_inconsistencies',
            'validation_failed',
            'processing_failed',
            'failed'
        ]);
    }

    /**
     * Get action button text
     */
    public function getActionButtonText(): string
    {
        $buttonTexts = [
            'completed' => 'View Results',
            'has_inconsistencies' => 'Review Issues',
            'validation_failed' => 'View Errors',
            'processing_failed' => 'View Details',
            'failed' => 'View Details'
        ];

        return $buttonTexts[$this->status] ?? 'View Upload';
    }

    /**
     * Get additional status information for email
     */
    public function getStatusInfo(): array
    {
        $info = [
            'upload_id' => $this->bulkUpload->id,
            'uploaded_at' => $this->bulkUpload->uploaded_at ? $this->bulkUpload->uploaded_at->format('M d, Y H:i') : 'N/A',
            'archive_filename' => $this->bulkUpload->archive_filename,
            'excel_filename' => $this->bulkUpload->excel_filename,
            'total_files' => $this->bulkUpload->total_files_in_archive ?? 0,
            'total_rows' => $this->bulkUpload->total_rows_in_excel ?? 0
        ];

        // Add validation info if available
        if ($this->bulkUpload->validation) {
            $info['validation'] = [
                'total_rows_processed' => $this->bulkUpload->validation->total_rows_processed ?? 0,
                'valid_rows' => $this->bulkUpload->validation->valid_rows ?? 0,
                'invalid_rows' => $this->bulkUpload->validation->invalid_rows ?? 0,
                'files_found' => $this->bulkUpload->validation->files_found ?? 0,
                'files_missing' => $this->bulkUpload->validation->files_missing ?? 0
            ];
        }

        return $info;
    }

    /**
     * Get processing time information
     */
    public function getProcessingTime(): ?string
    {
        if (!$this->bulkUpload->uploaded_at) {
            return null;
        }

        if ($this->status === 'completed' && $this->bulkUpload->validation_completed_at) {
            $start = $this->bulkUpload->uploaded_at;
            $end = $this->bulkUpload->validation_completed_at;
            $duration = $start->diffInMinutes($end);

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

        // For ongoing processes
        $elapsed = $this->bulkUpload->uploaded_at->diffInMinutes(now());
        return "Processing for {$elapsed} minutes";
    }
}