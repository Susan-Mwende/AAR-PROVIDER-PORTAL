<?php

namespace App\Http\Controllers;

use App\Imports\ClaimImports1;
use App\Imports\UsersImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Response;
use Zip;
use Redirect;
class Claimsbulk1Controller extends Controller
{
    public function importExportView()
    {
        return view('importbulk');
    }
    /**
     * @return \Illuminate\Support\Collection

     */
    public function claimsbulke()

    {
        return Excel::download(new ClaimsExport, 'claims.xlsx');
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function import(Request $request)

    {
        if (!$request->hasFile('file'))
            dd('Please attach an Excel file with data.');

        if (!$request->file('file')->isValid())
            dd('The file attached is not a valid excel file.');

        $file = $request->file('file');
        $user_id = $request->input('user_id');

        $extension = $file->getClientOriginalExtension();


        if ($extension == "csv" || $extension == "CSV" || $extension == "xlsx" || $extension == "XLSX"
            || $extension == "XLS" || $extension == "xls"){}
        else {
            $status = 'sorry this file extension is not allowed';
            return Redirect::back()->with(session()->flash('Error_flash_message', $status));
        }
        Excel::import(new ClaimImports1,request()->file('file'), $user_id);

        $raiser_id = auth()->user()->id;
        File::copy('C:\xampp\htdocs\CURRENT\storage\app\file\\'.$raiser_id.'.zip', 'C:\portal_claims_backup\admin_bulk_claims\\'.$raiser_id.'.zip');
        $zip = Zip::open('C:\xampp\htdocs\CURRENT\storage\app\file\\'.$raiser_id.'.zip');
        $zip->extract('\\fs-04409fd3f7e883400.awsdc.aar\share\SINGLE');
        $zip->close(); // important
        unlink('C:\xampp\htdocs\CURRENT\storage\app\file\\'.$raiser_id.'.zip');
        //$zip = Zip::delete('C:\xampp\htdocs\CURRENT\storage\app\file\\'.$user_id.'.zip');
        return back();
    }
}
