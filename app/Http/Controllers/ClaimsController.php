<?php

namespace App\Http\Controllers;

use \Carbon\Carbon;
use App\Claim;
use DB;
use Illuminate\Support\Facades\Input;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DataTables;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ClaimsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    public function claimslist(ClaimsDataTable $dataTable)
    {
        Log::info("Rendering claims list view.");
        return $dataTable->render('claimslist');
    }

    public function userindex(Request $request)
    {
        if ($request->ajax()) {
            Log::info("Processing AJAX request for user index.");
            $model = Claim::with('users');
            return DataTables::eloquent($model)
                ->addColumn('users', function (Claim $claim) {
                    return $claim->users->name;
                })
                ->toJson();
        }
        Log::info("Rendering user index view.");
        return view('users');
    }

    public function index()
    {
        $user_id = auth()->user()->id;
        Log::info("Fetching claims for user ID: $user_id.");
        $myClaims = Claim::where('user_id', $user_id)->orderBy('id', 'desc')->paginate(25);
        return view('Claims/index', compact('myClaims'));
    }

    public function search(Request $request)
    {
        $search = $request->get('search');
        Log::info("Searching claims with keyword: $search.");
        $claims = Claim::where('Invoice', 'like', '%' . $search . '%')
            ->orWhere('invoice_date', 'like', '%' . $search . '%')
            ->orWhere('amount', 'like', '%' . $search . '%')
            ->paginate(25);
        return view('Claims/index', ['myClaims' => $claims]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        Log::info("Rendering create claim form.");
        return view('Claims/create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Log::info("Starting claim store process.");
        $this->validate($request, [
            'Amount' => 'required|numeric|gt:0|max:99999999',
            'Invoice' => 'required|unique:Claims',
            'serviceType' => 'required',
            'providerType' => 'required',
            'attachments' => 'required|array|min:1',
            'invoice_date' => 'required|date|before_or_equal:today',
            'claimraisedby' => 'required',
            'attachments.*' => 'mimes:pdf,docx,doc,zip,jpg,jpeg,png|max:5120',
            'claims_from' => 'required|date',
            'claims_to' => 'required|date|after_or_equal:claims_from',
            'category' => 'required',
            'description' => 'nullable|string|max:1000',
        ], [
            'Amount.required' => 'The claim amount field is required.',
            'Amount.numeric' => 'The claim amount must be a valid number.',
            'Amount.gt' => 'The claim amount must be greater than 0 KES.',
            'Amount.max' => 'The claim amount cannot exceed 99,999,999 KES.',
            'invoice_date.before_or_equal' => 'The invoice date cannot be in the future.',
            'invoice_date.required' => 'The invoice date field is required.',
            'serviceType.required' => 'The service type field is required.',
            'providerType.required' => 'The provider type field is required.',
            'attachments.required' => 'At least one supporting document is required.',
            'attachments.min' => 'At least one supporting document must be uploaded.',
            'attachments.*.mimes' => 'Each file must be a PDF, Word document, or image (JPG, PNG).',
            'attachments.*.max' => 'Each file must not exceed 5MB.',
            'claimraisedby.required' => 'The claim raised by field is required.',
            'claims_from.required' => 'The claims from field is required.',
            'claims_to.required' => 'The claims to field is required.',
            'category.required' => 'The category field is required.',
        ]);

        $userName = auth()->user()->name;
        // Cross-platform path that works on both Windows and Linux
        $providerPath = storage_path('app' . DIRECTORY_SEPARATOR . 'claims' . DIRECTORY_SEPARATOR . $userName);

        // Create the folder if it doesn't exist
        if (!file_exists($providerPath)) {
            mkdir($providerPath, 0777, true);
            Log::info("User $userName created directory: $providerPath");
        }

        $data = [];
        if ($request->hasfile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $name = $file->getClientOriginalName();
                // Store in user's folder
                $file->move($providerPath, $name);
                $data[] = $name;
                Log::info("User $userName uploaded file: $providerPath" . DIRECTORY_SEPARATOR . "$name");
            }
        }

        // Check if alerts are set to true
        $alertstobesend = auth()->user()->sendalert;
        // Defining a common path for the files
        $claimtime = Carbon::now();
        $claim = new Claim();
        $claim->user_id = auth()->user()->id;
        $claim->raiser_id = auth()->user()->id;
        $claim->Invoice = str_replace("-", "", $request->input('Invoice'));
        $claim->Amount = $request->input('Amount');
        $claim->batchno = 'single';
        $claim->serviceType = $request->input('serviceType');
        $claim->providerType = $request->input('providerType');
        $claim->invoice_date = $request->input('invoice_date');
        $claim->claimraisedby = $request->input('claimraisedby');
        $claim->attachment = json_encode($data);
        $claim->slug = \Str::slug($request->Invoice . "_" . $claimtime->toDateTimeString());
        $claim->save();

        Log::info("User $userName stored claim: Invoice - " . $claim->Invoice . ", Amount - " . $claim->Amount);

        if ($alertstobesend === '1') {
            // Send Email Notification to the user
            \Mail::send('/emails/singleclaimprovidermail', [
                'Invoice' => $request->input('Invoice'),
                'Amount' => $request->get('Amount'),
                'serviceType' => $request->get('serviceType'),
                'providerType' => $request->get('providerType'),
                'invoice_date' => $request->get('invoice_date'),
                'Date' => time(),
            ], function ($message) use ($request) {
                $message->from('info-alerts@aar.co.ke');
                $message->to(auth()->user()->email)->subject('A NEW SINGLE CLAIM FROM PORTAL');
            });

            // Send Email Notification to the Admin
            \Mail::send('/emails/singleclaimprovidermail1', [
                'Invoice' => $request->input('Invoice'),
                'Amount' => $request->get('Amount'),
                'serviceType' => $request->get('serviceType'),
                'providerType' => $request->get('providerType'),
                'invoice_date' => $request->get('invoice_date'),
                'Date' => time(),
            ], function ($message) use ($request) {
                $message->from('info-alerts@aar.co.ke');
                $message->to('info-alerts@aar.co.ke')->subject('A NEW SINGLE CLAIM FROM PORTAL');
            });

            Log::info("User $userName sent email alerts for claim: " . $claim->Invoice);
        }

        return redirect('/Claims')->with('success', 'Your claim has been submitted successfully. Thank you.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Claim  $claims
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $slug)
    {
        set_time_limit(0);
        Log::info("Fetching details for claim with slug: $slug.");
        $myClaim = Claim::where('slug', $slug)->first();
        return view('Claims.show', compact('myClaim'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Claim  $claims
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $slug)
    {
        set_time_limit(0);
        Log::info("Fetching claim with slug: $slug for editing.");
        $myClaim = Claim::where('slug', $slug)->first();
        return view('Claims.edit', compact('myClaim'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Claim  $claims
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $slug)
    {
        Log::info("Update function called for claim slug: $slug");

        // Find the claim
        $claim = Claim::where('slug', $slug)->first();

        if (!$claim) {
            Log::warning("Claim not found for update: $slug");
            return redirect()->route('claims.index')->with('error', 'Claim not found.');
        }

        // Check if user owns the claim
        if ($claim->user_id !== auth()->user()->id) {
            Log::warning("Unauthorized update attempt for claim $slug by user " . auth()->user()->id);
            return redirect()->route('claims.index')->with('error', 'You do not have permission to edit this claim.');
        }

        // Check if claim can be edited (only pending claims)
        if (($claim->status ?? 'pending') !== 'pending') {
            Log::warning("Attempt to edit non-pending claim $slug with status: " . $claim->status);
            return redirect()->route('claims.show', $slug)->with('error', 'Only pending claims can be edited.');
        }

        // Validate the request
        $this->validate($request, [
            'Amount' => 'required|numeric|gt:0|max:99999999',
            'Invoice' => 'required|unique:Claims,Invoice,' . $claim->id . ',id',
            'serviceType' => 'required',
            'providerType' => 'required',
            'attachments' => 'sometimes|array',
            'invoice_date' => 'required|date|before_or_equal:today',
            'claimraisedby' => 'required',
            'attachments.*' => 'mimes:pdf,docx,doc,zip,jpg,jpeg,png|max:5120',
            'claims_from' => 'required|date',
            'claims_to' => 'required|date|after_or_equal:claims_from',
            'category' => 'required',
            'description' => 'nullable|string|max:1000',
        ], [
            'Amount.required' => 'The claim amount field is required.',
            'Amount.numeric' => 'The claim amount must be a valid number.',
            'Amount.gt' => 'The claim amount must be greater than 0 KES.',
            'Amount.max' => 'The claim amount cannot exceed 99,999,999 KES.',
            'Invoice.unique' => 'This invoice number is already in use by another claim.',
            'invoice_date.before_or_equal' => 'The invoice date cannot be in the future.',
            'serviceType.required' => 'The service type field is required.',
            'providerType.required' => 'The provider type field is required.',
            'attachments.*.mimes' => 'Each file must be a PDF, Word document, or image (JPG, PNG).',
            'attachments.*.max' => 'Each file must not exceed 5MB.',
            'claimraisedby.required' => 'The claim raised by field is required.',
            'claims_from.required' => 'The claims from field is required.',
            'claims_to.required' => 'The claims to field is required.',
            'category.required' => 'The category field is required.',
        ]);

        $userName = auth()->user()->name;
        $providerPath = storage_path('app' . DIRECTORY_SEPARATOR . 'claims' . DIRECTORY_SEPARATOR . $userName);

        // Handle new file uploads
        $existingAttachments = [];
        if ($claim->attachment) {
            $existingAttachments = is_string($claim->attachment) ? json_decode($claim->attachment, true) : $claim->attachment;
        }

        $newAttachments = [];
        if ($request->hasfile('attachments')) {
            // Create the folder if it doesn't exist
            if (!file_exists($providerPath)) {
                mkdir($providerPath, 0777, true);
                Log::info("User $userName created directory: $providerPath");
            }

            foreach ($request->file('attachments') as $file) {
                $name = $file->getClientOriginalName();
                // Store in user's folder
                $file->move($providerPath, $name);
                $newAttachments[] = $name;
                Log::info("User $userName uploaded new file: $providerPath" . DIRECTORY_SEPARATOR . "$name");
            }
        }

        // Combine existing and new attachments
        $allAttachments = array_merge($existingAttachments, $newAttachments);

        // Update the claim
        $claim->Invoice = str_replace("-", "", $request->input('Invoice'));
        $claim->amount = $request->input('Amount');
        $claim->serviceType = $request->input('serviceType');
        $claim->providerType = $request->input('providerType');
        $claim->invoice_date = $request->input('invoice_date');
        $claim->claimraisedby = $request->input('claimraisedby');
        $claim->category = $request->input('category');
        $claim->description = $request->input('description');
        $claim->claims_from = $request->input('claims_from');
        $claim->claims_to = $request->input('claims_to');
        $claim->attachment = json_encode($allAttachments);
        $claim->save();

        Log::info("User $userName updated claim: Invoice - " . $claim->Invoice . ", Amount - " . $claim->amount);

        return redirect()->route('claims.show', $claim->slug)->with('success', 'Your claim has been updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Claim  $claims
     * @return \Illuminate\Http\Response
     */
    public function destroy(Claim $claims)
    {
        Log::info("Destroy function called for claim.");
        // Implement destroy logic here
    }

    /**
     * Download claim attachments
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function download($id)
    {
        Log::info("Download function called for claim ID: $id");

        // Find the claim
        $claim = Claim::find($id);

        if (!$claim) {
            Log::warning("Claim not found for download request: $id");
            return redirect()->back()->with('error', 'Claim not found.');
        }

        // Check if user owns the claim or is admin
        if ($claim->user_id !== auth()->user()->id && !auth()->user()->admin) {
            Log::warning("Unauthorized download attempt for claim $id by user " . auth()->user()->id);
            return redirect()->back()->with('error', 'You do not have permission to download this claim.');
        }

        // Get attachments
        $attachments = [];
        if ($claim->attachment) {
            $attachments = is_string($claim->attachment) ? json_decode($claim->attachment, true) : $claim->attachment;
        }

        if (empty($attachments) || !is_array($attachments)) {
            Log::info("No attachments found for claim $id");
            return redirect()->back()->with('error', 'No attachments found for this claim.');
        }

        $userName = auth()->user()->name;
        $userPath = storage_path('app' . DIRECTORY_SEPARATOR . 'claims' . DIRECTORY_SEPARATOR . $userName);

        // If only one attachment, download it directly
        if (count($attachments) === 1) {
            $filename = $attachments[0];
            $filePath = $userPath . DIRECTORY_SEPARATOR . $filename;

            if (file_exists($filePath)) {
                Log::info("Downloading single file: $filename for claim $id");
                return response()->download($filePath, $filename);
            } else {
                Log::error("Attachment file not found: $filePath");
                return redirect()->back()->with('error', 'Attachment file not found.');
            }
        }

        // Multiple attachments - create ZIP file
        $zipFileName = 'claim_' . $claim->Invoice . '_attachments.zip';
        $zipPath = storage_path('app' . DIRECTORY_SEPARATOR . 'temp' . DIRECTORY_SEPARATOR . $zipFileName);

        // Ensure temp directory exists
        $tempDir = storage_path('app' . DIRECTORY_SEPARATOR . 'temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $zip = new \ZipArchive();

        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) {
            $filesAdded = 0;

            foreach ($attachments as $filename) {
                $filePath = $userPath . DIRECTORY_SEPARATOR . $filename;

                if (file_exists($filePath)) {
                    $zip->addFile($filePath, $filename);
                    $filesAdded++;
                    Log::info("Added file to zip: $filename");
                } else {
                    Log::warning("File not found when creating zip: $filePath");
                }
            }

            $zip->close();

            if ($filesAdded > 0) {
                Log::info("Created ZIP file with $filesAdded files for claim $id");

                // Download the ZIP file and delete it after download
                return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
            } else {
                Log::error("No files found to add to ZIP for claim $id");
                if (file_exists($zipPath)) {
                    unlink($zipPath);
                }
                return redirect()->back()->with('error', 'No attachment files could be found.');
            }
        } else {
            Log::error("Could not create ZIP file for claim $id");
            return redirect()->back()->with('error', 'Could not create download archive.');
        }
    }

    //////Search and Filtering
    public function gettheclaimsprovider()
    {
        Log::info("Rendering claims report for provider view.");
        return view('claimsreportforprovider');
    }

    public function getClaimsprovider(Request $request)
    {
        $user_id = auth()->user()->id;
        Log::info("Fetching claims for provider with user ID: $user_id.");
        if ($request->ajax()) {
            $data = Claim::where('user_id', $user_id)->latest()->get();
            return Datatables::of($data)
                ->editColumn('created_at', function ($request) {
                    return $request->created_at->format('Y/m/d'); // human readable format
                })
                ->addIndexColumn()
                ->make(true);
        }
    }
}
