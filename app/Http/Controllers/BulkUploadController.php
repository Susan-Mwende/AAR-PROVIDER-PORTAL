<?php

namespace App\Http\Controllers;

use App\Models\BulkUpload;
use App\Models\BulkUploadFile;
use App\Services\BulkUploadValidationService;
use App\Jobs\ProcessBulkUploadJob;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class BulkUploadController extends Controller
{
    protected BulkUploadValidationService $validationService;

    public function __construct(BulkUploadValidationService $validationService)
    {
        $this->middleware(['auth', 'verified']);
        $this->validationService = $validationService;
    }

    /**
     * Display bulk uploads listing
     */
    public function index(): View
    {
        return view('bulk-uploads.index');
    }

    /**
     * Show bulk upload form
     */
    public function create(): View
    {
        return view('bulk-uploads.create');
    }

    /**
     * Process bulk upload
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'files' => 'required|array|min:2|max:2',
            'files.*' => 'required|file|max:51200' // 50MB max per file
        ], [
            'files.required' => 'Please select both archive and Excel files.',
            'files.min' => 'Both archive and Excel files are required.',
            'files.max' => 'Only 2 files should be uploaded (archive and Excel).',
            'files.*.required' => 'Please ensure both files are selected.',
            'files.*.file' => 'Invalid file format.',
            'files.*.max' => 'File size cannot exceed 50MB.'
        ]);

        try {
            Log::info('Starting bulk upload for user: ' . auth()->user()->name, [
                'user_id' => auth()->id(),
                'files_count' => count($request->file('files'))
            ]);

            $files = $request->file('files');

            // Determine which file is archive and which is Excel
            $archiveFile = null;
            $excelFile = null;

            foreach ($files as $file) {
                $extension = strtolower($file->getClientOriginalExtension());
                $mimeType = $file->getMimeType();

                if (in_array($extension, ['zip', 'rar']) ||
                    str_contains($mimeType, 'zip') ||
                    str_contains($mimeType, 'rar')) {
                    $archiveFile = $file;
                } elseif (in_array($extension, ['xlsx', 'xls']) ||
                         str_contains($mimeType, 'spreadsheet') ||
                         str_contains($mimeType, 'excel')) {
                    $excelFile = $file;
                }
            }

            if (!$archiveFile || !$excelFile) {
                $errors = [];
                if (!$archiveFile) $errors[] = 'Archive file (ZIP/RAR) not found.';
                if (!$excelFile) $errors[] = 'Excel file not found.';

                if ($request->wantsJson()) {
                    return response()->json(['success' => false, 'errors' => $errors], 422);
                }
                return back()->withErrors($errors);
            }

            // Store files
            $uploadBatchId = 'bulk_' . time() . '_' . auth()->id();
            $archivePath = $archiveFile->store('bulk_uploads/archives', 'local');
            $excelPath = $excelFile->store('bulk_uploads/excel', 'local');

            // Create bulk upload record
            $bulkUpload = BulkUpload::create([
                'user_id' => auth()->id(),
                'upload_batch_id' => $uploadBatchId,
                'archive_filename' => $archiveFile->getClientOriginalName(),
                'excel_filename' => $excelFile->getClientOriginalName(),
                'archive_path' => $archivePath,
                'excel_path' => $excelPath,
                'archive_size' => $archiveFile->getSize(),
                'excel_size' => $excelFile->getSize(),
                'status' => 'uploaded',
                'uploaded_at' => now()
            ]);

            // Dispatch processing job
            ProcessBulkUploadJob::dispatch($bulkUpload->id, auth()->id());

            $message = 'Bulk upload started successfully! You will receive email notifications as processing progresses.';

            Log::info('Bulk upload created and job dispatched', [
                'bulk_upload_id' => $bulkUpload->id,
                'user_id' => auth()->id(),
                'archive_size' => $archiveFile->getSize(),
                'excel_size' => $excelFile->getSize()
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'bulk_upload_id' => $bulkUpload->id,
                    'redirect_url' => route('bulk-uploads.show', $bulkUpload->id)
                ]);
            }

            return redirect()
                ->route('bulk-uploads.show', $bulkUpload->id)
                ->with('success', $message);

        } catch (\Exception $e) {
            Log::error('Bulk upload failed during initial processing', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'errors' => ['Upload failed: ' . $e->getMessage()]
                ], 500);
            }

            return back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }

    /**
     * Show bulk upload details and validation results
     */
    public function show(int $id): View
    {
        $bulkUpload = BulkUpload::with(['user', 'validation', 'files'])
            ->findOrFail($id);

        // Check permissions
        if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403, 'Unauthorized access to this bulk upload.');
        }

        $validationDetails = $this->validationService->getValidationDetails($id);

        return view('bulk-uploads.show', compact('bulkUpload', 'validationDetails'));
    }

    /**
     * Get bulk uploads data for DataTable
     */
    public function datatable(Request $request): JsonResponse
    {
        $query = BulkUpload::with(['user', 'validation'])
            ->select('bulk_uploads.*');

        // Filter by user if not admin
        if (!auth()->user()->is_admin) {
            $query->where('user_id', auth()->id());
        }

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('uploaded_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('uploaded_at', '<=', $request->date_to);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('user_name', function (BulkUpload $upload) {
                return $upload->user->name ?? 'Unknown';
            })
            ->addColumn('status_badge', function (BulkUpload $upload) {
                return "<span class='modern-badge {$upload->status_badge_class}'>{$upload->status_label}</span>";
            })
            ->addColumn('file_summary', function (BulkUpload $upload) {
                return "Archive: {$upload->archive_filename}<br>Excel: {$upload->excel_filename}";
            })
            ->addColumn('validation_summary', function (BulkUpload $upload) {
                if (!$upload->validation) {
                    return '<span class="text-muted">Not validated</span>';
                }

                $class = $upload->validation->status_badge_class;
                $status = $upload->validation->status_label;
                $summary = $upload->validation->validation_summary;

                return "<span class='modern-badge {$class}'>{$status}</span><br><small class='text-muted'>{$summary}</small>";
            })
            ->addColumn('file_counts', function (BulkUpload $upload) {
                $archive = $upload->total_files_in_archive ?? 0;
                $excel = $upload->total_rows_in_excel ?? 0;
                return "Archive: {$archive}<br>Excel: {$excel}";
            })
            ->addColumn('actions', function (BulkUpload $upload) {
                $actions = "
                    <div class='btn-group' role='group'>
                        <a href='" . route('bulk-uploads.show', $upload->id) . "' class='btn btn-sm btn-outline-primary' title='View Details'>
                            <i class='fas fa-eye'></i>
                        </a>";

                if ($upload->archiveExists()) {
                    $actions .= "
                        <a href='" . route('bulk-uploads.download-archive', $upload->id) . "' class='btn btn-sm btn-outline-secondary' title='Download Archive'>
                            <i class='fas fa-file-archive'></i>
                        </a>";
                }

                if ($upload->excelExists()) {
                    $actions .= "
                        <a href='" . route('bulk-uploads.download-excel', $upload->id) . "' class='btn btn-sm btn-outline-success' title='Download Excel'>
                            <i class='fas fa-file-excel'></i>
                        </a>";
                }

                if ($upload->isValidationComplete()) {
                    $actions .= "
                        <button onclick='revalidate({$upload->id})' class='btn btn-sm btn-outline-warning' title='Re-validate'>
                            <i class='fas fa-sync-alt'></i>
                        </button>";
                }

                $actions .= "
                        <button onclick='deleteBulkUpload({$upload->id})' class='btn btn-sm btn-outline-danger' title='Delete'>
                            <i class='fas fa-trash'></i>
                        </button>
                    </div>";

                return $actions;
            })
            ->editColumn('uploaded_at', function (BulkUpload $upload) {
                return $upload->uploaded_at ? $upload->uploaded_at->format('M d, Y H:i') : 'N/A';
            })
            ->editColumn('archive_size', function (BulkUpload $upload) {
                return $upload->formatted_archive_size;
            })
            ->rawColumns(['status_badge', 'file_summary', 'validation_summary', 'file_counts', 'actions'])
            ->make(true);
    }

    /**
     * Get files data for a specific bulk upload
     */
    public function filesDataTable(int $id, Request $request): JsonResponse
    {
        $bulkUpload = BulkUpload::findOrFail($id);

        // Check permissions
        if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        $query = BulkUploadFile::where('bulk_upload_id', $id);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('validation_status', $request->status);
        }

        if ($request->filled('found_in_excel')) {
            $query->where('found_in_excel', $request->found_in_excel === 'true');
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('file_icon', function (BulkUploadFile $file) {
                return "<i class='{$file->file_type_icon}'></i>";
            })
            ->addColumn('status_badge', function (BulkUploadFile $file) {
                return "<span class='modern-badge {$file->status_badge_class}'>{$file->status_label}</span>";
            })
            ->addColumn('excel_status', function (BulkUploadFile $file) {
                if ($file->found_in_excel) {
                    return "<i class='fas fa-check text-success'></i> Row {$file->excel_row_number}";
                } else {
                    return "<i class='fas fa-times text-danger'></i> Not found";
                }
            })
            ->addColumn('claim_info', function (BulkUploadFile $file) {
                if (!$file->hasExcelData()) {
                    return '<span class="text-muted">No data</span>';
                }

                return "
                    <strong>Patient:</strong> {$file->patient_name}<br>
                    <strong>Provider:</strong> {$file->provider_name}<br>
                    <strong>Amount:</strong> {$file->formatted_claim_amount}
                ";
            })
            ->addColumn('actions', function (BulkUploadFile $file) {
                $actions = "<div class='btn-group btn-group-sm'>";

                if ($file->canPreview()) {
                    $actions .= "
                        <button onclick='previewFile({$file->id})' class='btn btn-outline-info' title='Preview'>
                            <i class='fas fa-eye'></i>
                        </button>";
                }

                $actions .= "
                    <a href='{$file->download_url}' class='btn btn-outline-primary' title='Download'>
                        <i class='fas fa-download'></i>
                    </a>";

                if ($file->issue_count > 0) {
                    $actions .= "
                        <button onclick='showFileIssues({$file->id})' class='btn btn-outline-warning' title='View Issues'>
                            <i class='fas fa-exclamation-triangle'></i>
                        </button>";
                }

                $actions .= "</div>";

                return $actions;
            })
            ->editColumn('file_size', function (BulkUploadFile $file) {
                return $file->formatted_size;
            })
            ->editColumn('file_modified_at', function (BulkUploadFile $file) {
                return $file->file_modified_at ? $file->file_modified_at->format('M d, Y H:i') : 'N/A';
            })
            ->rawColumns(['file_icon', 'status_badge', 'excel_status', 'claim_info', 'actions'])
            ->make(true);
    }

    /**
     * Download archive file
     */
    public function downloadArchive(int $id)
    {
        $bulkUpload = BulkUpload::findOrFail($id);

        // Check permissions
        if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        if (!$bulkUpload->archiveExists()) {
            abort(404, 'Archive file not found.');
        }

        $filePath = Storage::disk('local')->path($bulkUpload->archive_path);

        return Response::download($filePath, $bulkUpload->archive_filename);
    }

    /**
     * Download Excel file
     */
    public function downloadExcel(int $id)
    {
        $bulkUpload = BulkUpload::findOrFail($id);

        // Check permissions
        if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        if (!$bulkUpload->excelExists()) {
            abort(404, 'Excel file not found.');
        }

        $filePath = Storage::disk('local')->path($bulkUpload->excel_path);

        return Response::download($filePath, $bulkUpload->excel_filename);
    }

    /**
     * Download individual file from archive
     */
    public function downloadFile(int $bulkUploadId, int $fileId)
    {
        $bulkUpload = BulkUpload::findOrFail($bulkUploadId);
        $file = BulkUploadFile::where('bulk_upload_id', $bulkUploadId)->findOrFail($fileId);

        // Check permissions
        if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        // Extract the specific file from archive and serve it
        // This is a simplified implementation - in practice, you'd extract the file temporarily
        abort(501, 'Individual file download not yet implemented.');
    }

    /**
     * Preview file content
     */
    public function previewFile(int $bulkUploadId, int $fileId): View
    {
        $bulkUpload = BulkUpload::findOrFail($bulkUploadId);
        $file = BulkUploadFile::where('bulk_upload_id', $bulkUploadId)->findOrFail($fileId);

        // Check permissions
        if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        return view('bulk-uploads.preview-file', compact('bulkUpload', 'file'));
    }

    /**
     * Re-validate bulk upload
     */
    public function revalidate(int $id): JsonResponse
    {
        try {
            $bulkUpload = BulkUpload::findOrFail($id);

            // Check permissions
            if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
                abort(403);
            }

            $result = $this->validationService->revalidate($id);

            return response()->json([
                'success' => true,
                'message' => 'Re-validation completed successfully.',
                'validation' => $result
            ]);

        } catch (\Exception $e) {
            Log::error('Re-validation failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Re-validation failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete bulk upload
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $bulkUpload = BulkUpload::findOrFail($id);

            // Check permissions
            if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
                abort(403);
            }

            $bulkUpload->delete();

            return response()->json([
                'success' => true,
                'message' => 'Bulk upload deleted successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Bulk upload deletion failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete bulk upload.'
            ], 500);
        }
    }

    /**
     * Get validation statistics
     */
    public function statistics(): JsonResponse
    {
        $query = BulkUpload::query();

        // Filter by user if not admin
        if (!auth()->user()->is_admin) {
            $query->where('user_id', auth()->id());
        }

        $stats = [
            'total_uploads' => $query->count(),
            'recent_uploads' => $query->recent(7)->count(),
            'successful_validations' => $query->withStatus('validated')->count(),
            'uploads_with_issues' => $query->withIssues()->count(),
            'processing_uploads' => $query->whereIn('status', ['uploaded', 'processing'])->count(),
        ];

        // Get status distribution
        $statusDistribution = $query->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $stats['status_distribution'] = $statusDistribution;

        return response()->json($stats);
    }

    /**
     * Export validation report
     */
    public function exportReport(int $id, Request $request)
    {
        $request->validate([
            'format' => 'required|in:excel,pdf,csv'
        ]);

        $bulkUpload = BulkUpload::findOrFail($id);

        // Check permissions
        if ($bulkUpload->user_id !== auth()->id() && !auth()->user()->is_admin) {
            abort(403);
        }

        // Implementation would depend on the specific export format
        // This is a placeholder for the export functionality
        abort(501, 'Export functionality not yet implemented.');
    }
}