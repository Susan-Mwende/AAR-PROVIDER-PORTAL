<?php

namespace App\Jobs;

use App\BulkUpload;
use App\Claim;
use App\User;
use App\Mail\BulkUploadStatusMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Exception;

class ProcessBulkClaimsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 2;
    public $timeout = 1800; // 30 minutes
    public $failOnTimeout = true;

    protected $bulkUploadId;

    public function __construct(int $bulkUploadId)
    {
        $this->bulkUploadId = $bulkUploadId;
        $this->onQueue('claims-processing');
    }

    public function handle()
    {
        try {
            Log::info("Starting claims processing for bulk upload: {$this->bulkUploadId}");

            $bulkUpload = BulkUpload::find($this->bulkUploadId);
            if (!$bulkUpload) {
                Log::error("Bulk upload not found for claims processing: {$this->bulkUploadId}");
                return;
            }

            $user = $bulkUpload->user;
            if (!$user) {
                Log::error("User not found for bulk upload: {$this->bulkUploadId}");
                return;
            }

            // Update status
            $bulkUpload->update(['status' => 'processing_claims']);

            // Process claims from Excel file
            $result = $this->processClaimsFromExcel($bulkUpload, $user);

            // Update final status
            if ($result['success']) {
                $bulkUpload->update([
                    'status' => 'completed',
                    'validation_completed_at' => now()
                ]);

                $message = "Bulk upload completed successfully! {$result['claims_created']} claims have been created.";
                if ($result['claims_failed'] > 0) {
                    $message .= " {$result['claims_failed']} claims failed to create due to errors.";
                }

                // Send success notification
                Mail::to($user->email)->send(new BulkUploadStatusMail(
                    $bulkUpload->fresh(),
                    'completed',
                    $message
                ));

            } else {
                $bulkUpload->update([
                    'status' => 'processing_failed',
                    'error_message' => $result['error_message']
                ]);

                // Send failure notification
                Mail::to($user->email)->send(new BulkUploadStatusMail(
                    $bulkUpload->fresh(),
                    'processing_failed',
                    'Claims processing failed: ' . $result['error_message']
                ));
            }

            Log::info("Claims processing completed for bulk upload: {$this->bulkUploadId}", [
                'claims_created' => $result['claims_created'],
                'claims_failed' => $result['claims_failed'],
                'success' => $result['success']
            ]);

        } catch (Exception $e) {
            Log::error("Bulk claims processing failed", [
                'bulk_upload_id' => $this->bulkUploadId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $this->handleProcessingFailure($e);
            throw $e;
        }
    }

    private function processClaimsFromExcel(BulkUpload $bulkUpload, User $user): array
    {
        $result = [
            'success' => false,
            'claims_created' => 0,
            'claims_failed' => 0,
            'error_message' => '',
            'failed_rows' => []
        ];

        try {
            if (!$bulkUpload->excelExists()) {
                $result['error_message'] = 'Excel file not found';
                return $result;
            }

            $filePath = Storage::disk('local')->path($bulkUpload->excel_path);
            $spreadsheet = IOFactory::load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestRow();

            // Process each row
            DB::beginTransaction();

            for ($row = 2; $row <= $highestRow; $row++) {
                try {
                    $rowData = $this->extractRowData($worksheet, $row);

                    // Skip empty rows
                    if (empty($rowData['Invoice'])) {
                        continue;
                    }

                    // Create claim
                    $this->createClaimFromRowData($rowData, $user, $bulkUpload);
                    $result['claims_created']++;

                    Log::debug("Created claim for row {$row}", [
                        'invoice' => $rowData['Invoice'],
                        'amount' => $rowData['Amount']
                    ]);

                } catch (Exception $e) {
                    $result['claims_failed']++;
                    $result['failed_rows'][] = [
                        'row' => $row,
                        'error' => $e->getMessage(),
                        'invoice' => $rowData['Invoice'] ?? 'Unknown'
                    ];

                    Log::error("Failed to create claim for row {$row}", [
                        'error' => $e->getMessage(),
                        'row_data' => $rowData ?? []
                    ]);
                }
            }

            DB::commit();

            $result['success'] = true;
            if ($result['claims_failed'] > 0) {
                $result['error_message'] = "Some claims failed to create. Check logs for details.";
            }

        } catch (Exception $e) {
            DB::rollback();
            $result['error_message'] = 'Failed to process Excel file: ' . $e->getMessage();
        }

        return $result;
    }

    private function extractRowData($worksheet, int $row): array
    {
        return [
            'Invoice' => trim($worksheet->getCell('A' . $row)->getCalculatedValue() ?? ''),
            'invoice_date' => trim($worksheet->getCell('B' . $row)->getCalculatedValue() ?? ''),
            'Amount' => trim($worksheet->getCell('C' . $row)->getCalculatedValue() ?? ''),
            'patient_name' => trim($worksheet->getCell('D' . $row)->getCalculatedValue() ?? ''),
            'patient_id' => trim($worksheet->getCell('E' . $row)->getCalculatedValue() ?? ''),
            'provider_name' => trim($worksheet->getCell('F' . $row)->getCalculatedValue() ?? ''),
            'provider_type' => trim($worksheet->getCell('G' . $row)->getCalculatedValue() ?? ''),
            'service_type' => trim($worksheet->getCell('H' . $row)->getCalculatedValue() ?? ''),
            'category' => trim($worksheet->getCell('I' . $row)->getCalculatedValue() ?? ''),
            'description' => trim($worksheet->getCell('J' . $row)->getCalculatedValue() ?? ''),
            'claims_from' => trim($worksheet->getCell('K' . $row)->getCalculatedValue() ?? ''),
            'claims_to' => trim($worksheet->getCell('L' . $row)->getCalculatedValue() ?? ''),
            'supporting_document' => trim($worksheet->getCell('M' . $row)->getCalculatedValue() ?? ''),
            'encounter_number' => trim($worksheet->getCell('N' . $row)->getCalculatedValue() ?? ''),
            'diagnosis_code' => trim($worksheet->getCell('O' . $row)->getCalculatedValue() ?? ''),
            'procedure_code' => trim($worksheet->getCell('P' . $row)->getCalculatedValue() ?? ''),
            'treatment_notes' => trim($worksheet->getCell('Q' . $row)->getCalculatedValue() ?? '')
        ];
    }

    private function createClaimFromRowData(array $rowData, User $user, BulkUpload $bulkUpload): Claim
    {
        // Validate required fields
        $requiredFields = ['Invoice', 'invoice_date', 'Amount', 'patient_name', 'provider_name'];
        foreach ($requiredFields as $field) {
            if (empty($rowData[$field])) {
                throw new Exception("Required field '{$field}' is missing or empty");
            }
        }

        // Validate and format amount
        if (!is_numeric($rowData['Amount']) || $rowData['Amount'] <= 0) {
            throw new Exception("Invalid amount: {$rowData['Amount']}");
        }

        // Validate date format
        try {
            $invoiceDate = \DateTime::createFromFormat('Y-m-d', $rowData['invoice_date']);
            if (!$invoiceDate || $invoiceDate->format('Y-m-d') !== $rowData['invoice_date']) {
                throw new Exception("Invalid date format: {$rowData['invoice_date']}");
            }
        } catch (Exception $e) {
            throw new Exception("Invalid invoice date: {$rowData['invoice_date']}");
        }

        // Check for duplicate invoice number
        $existingClaim = Claim::where('Invoice', $rowData['Invoice'])->first();
        if ($existingClaim) {
            throw new Exception("Duplicate invoice number: {$rowData['Invoice']}");
        }

        // Create claim
        $claimTime = now();
        $claim = new Claim();

        // Basic claim data
        $claim->user_id = $user->id;
        $claim->raiser_id = $user->id;
        $claim->Invoice = str_replace("-", "", $rowData['Invoice']);
        $claim->amount = $rowData['Amount'];
        $claim->invoice_date = $rowData['invoice_date'];
        $claim->serviceType = $rowData['service_type'];
        $claim->providerType = $rowData['provider_type'];
        $claim->category = $rowData['category'];
        $claim->description = $rowData['description'];
        $claim->claimraisedby = $user->email;
        $claim->batchno = 'bulk_' . $bulkUpload->id;

        // Additional fields
        $claim->claims_from = $rowData['claims_from'];
        $claim->claims_to = $rowData['claims_to'];
        $claim->patient_name = $rowData['patient_name'];
        $claim->patient_id = $rowData['patient_id'];
        $claim->provider_name = $rowData['provider_name'];
        $claim->encounter_number = $rowData['encounter_number'];
        $claim->diagnosis_code = $rowData['diagnosis_code'];
        $claim->procedure_code = $rowData['procedure_code'];
        $claim->treatment_notes = $rowData['treatment_notes'];

        // Attachment - store as JSON array with the supporting document filename
        $claim->attachment = json_encode([$rowData['supporting_document']]);

        // Generate slug
        $claim->slug = \Str::slug($rowData['Invoice'] . "_" . $claimTime->toDateTimeString());

        // Set status
        $claim->status = 'pending';

        $claim->save();

        return $claim;
    }

    private function handleProcessingFailure(Exception $exception): void
    {
        try {
            $bulkUpload = BulkUpload::find($this->bulkUploadId);
            if ($bulkUpload) {
                $bulkUpload->update([
                    'status' => 'processing_failed',
                    'error_message' => 'Claims processing failed: ' . $exception->getMessage()
                ]);

                $user = $bulkUpload->user;
                if ($user) {
                    Mail::to($user->email)->send(new BulkUploadStatusMail(
                        $bulkUpload,
                        'processing_failed',
                        'Claims processing encountered an error. Please check your data and try again.'
                    ));
                }
            }
        } catch (Exception $e) {
            Log::error("Failed to handle claims processing failure notification: " . $e->getMessage());
        }
    }

    public function failed(Exception $exception)
    {
        Log::error("ProcessBulkClaimsJob failed permanently", [
            'bulk_upload_id' => $this->bulkUploadId,
            'error' => $exception->getMessage()
        ]);

        $this->handleProcessingFailure($exception);
    }

    public function tags()
    {
        return ['bulk-upload', 'claims-processing', "bulk-upload:{$this->bulkUploadId}"];
    }
}