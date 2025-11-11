<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Services\ZipService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FileController extends Controller
{
    protected ZipService $zipService;

    public function __construct(ZipService $zipService)
    {
        $this->zipService = $zipService;
    }

    /**
     * Display a listing of files
     */
    public function index(): View
    {
        $files = File::latest()->paginate(15);
        return view('files.index', compact('files'));
    }

    public function create(): View
    {
        return view('create');
    }

    /**
     * Display the specified file
     */
    public function show(int $id): View
    {
        $file = File::findOrFail($id);
        return view('files.show', compact('file'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'filename' => 'required|array|min:1',
            'filename.*' => 'required|file|mimes:doc,pdf,docx,zip,txt,xlsx,xls,png,jpg,jpeg|max:10240' // 10MB max
        ]);

        $uploadedFiles = [];
        $errors = [];

        if ($request->hasFile('filename')) {
            foreach ($request->file('filename') as $file) {
                try {
                    // Generate unique filename
                    $originalName = $file->getClientOriginalName();
                    $extension = $file->getClientOriginalExtension();
                    $filename = Str::uuid() . '_' . Str::slug(pathinfo($originalName, PATHINFO_FILENAME)) . '.' . $extension;

                    // Store file using Laravel's storage system
                    $path = $file->storeAs('uploads', $filename, 'public');

                    if ($path) {
                        $uploadedFiles[] = [
                            'original_name' => $originalName,
                            'stored_name' => $filename,
                            'path' => $path,
                            'size' => $file->getSize(),
                            'mime_type' => $file->getMimeType()
                        ];

                        // If it's a zip file, optionally extract it
                        if ($extension === 'zip') {
                            $this->handleZipFile($path, $filename);
                        }
                    }
                } catch (\Exception $e) {
                    $errors[] = "Failed to upload {$file->getClientOriginalName()}: " . $e->getMessage();
                    Log::error("File upload error: " . $e->getMessage());
                }
            }
        }

        if (!empty($uploadedFiles)) {
            $file = File::create([
                'filename' => json_encode($uploadedFiles),
                'upload_count' => count($uploadedFiles),
                'total_size' => collect($uploadedFiles)->sum('size')
            ]);
        }

        if (!empty($errors)) {
            return back()->withErrors($errors)->with('warning', 'Some files could not be uploaded.');
        }

        return back()->with('success', count($uploadedFiles) . ' file(s) have been successfully uploaded.');
    }

    public function download(Request $request, int $fileId): \Symfony\Component\HttpFoundation\BinaryFileResponse|RedirectResponse
    {
        $file = File::findOrFail($fileId);
        $files = json_decode($file->filename, true);

        if (count($files) === 1) {
            // Single file download
            $filePath = Storage::disk('public')->path($files[0]['path']);
            if (file_exists($filePath)) {
                return response()->download($filePath, $files[0]['original_name']);
            }
        } else {
            // Multiple files - create zip
            return $this->downloadAsZip($files, "files_{$fileId}.zip");
        }

        return back()->with('error', 'File not found.');
    }

    public function extractZip(Request $request): JsonResponse
    {
        $request->validate([
            'zip_path' => 'required|string',
            'extract_to' => 'required|string'
        ]);

        $result = $this->zipService->extractZip($request->zip_path, $request->extract_to, 'public');

        if ($result === true) {
            return response()->json(['success' => true, 'message' => 'Zip file extracted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => $result]);
        }
    }

    public function createZip(Request $request): JsonResponse
    {
        $request->validate([
            'files' => 'required|array',
            'zip_name' => 'required|string'
        ]);

        $result = $this->zipService->createZip($request->files, $request->zip_name, 'public');

        if ($result === true) {
            return response()->json(['success' => true, 'message' => 'Zip file created successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => $result]);
        }
    }

    public function listZipContents(Request $request): JsonResponse
    {
        $request->validate([
            'zip_path' => 'required|string'
        ]);

        $result = $this->zipService->listZipContents($request->zip_path, 'public');

        if (is_array($result)) {
            return response()->json(['success' => true, 'files' => $result]);
        } else {
            return response()->json(['success' => false, 'message' => $result]);
        }
    }

    private function handleZipFile(string $zipPath, string $filename): void
    {
        try {
            $extractTo = 'extracted/' . pathinfo($filename, PATHINFO_FILENAME);
            $result = $this->zipService->extractZip($zipPath, $extractTo, 'public');

            if ($result === true) {
                Log::info("Zip file {$filename} extracted to {$extractTo}");
            } else {
                Log::warning("Failed to extract zip file {$filename}: {$result}");
            }
        } catch (\Exception $e) {
            Log::error("Error handling zip file {$filename}: " . $e->getMessage());
        }
    }

    private function downloadAsZip(array $files, string $zipName): \Symfony\Component\HttpFoundation\BinaryFileResponse|RedirectResponse
    {
        try {
            $filePaths = [];
            foreach ($files as $file) {
                $filePaths[] = [$file['path'], $file['original_name']];
            }

            $result = $this->zipService->createZip($filePaths, $zipName, 'public');

            if ($result === true) {
                $zipPath = Storage::disk('public')->path($zipName);
                return response()->download($zipPath, $zipName)->deleteFileAfterSend();
            } else {
                return back()->with('error', 'Failed to create zip file: ' . $result);
            }
        } catch (\Exception $e) {
            Log::error("Error creating zip for download: " . $e->getMessage());
            return back()->with('error', 'Failed to create zip file.');
        }
    }
}
