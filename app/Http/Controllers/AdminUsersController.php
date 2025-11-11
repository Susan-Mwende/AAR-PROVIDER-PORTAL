<?php

namespace App\Http\Controllers;
use App\PasswordSecurity;
use App\Provider;
use \Carbon\Carbon;
use App\Claim;
use App\User;
use App\cr;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use DB;
use DataTables;

class AdminUsersController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }

    public function index()
    {
        $claims = Claim::orderBy('created_at','DESC')->limit(6)->get();
        return view('admin.home', ['myClaims' => $claims,]);
    }
    public function search(Request $request){
        $search = $request->get('search');
        $users = User::where('pname','like','%'.$search.'%') ->orwhere('email','like','%'.$search.'%')->orwhere('pcode','like','%'.$search.'%') ->toBase()->paginate(25);
        return view('users.index',compact('users'));
    }

    public function add_users_form()
    {
        $providers = DB::table('providers')->pluck("PROVIDER", "id");
        if( \View::exists('users.create') ){
            return view('users.create', compact('providers'));
        }
    }

    public function submit_users_data(Request $request)
    {

        $errorMessage = [
            'name.required'=>'Please enter provider Name',
            'email.required' => 'Please enter provider email address',
            //'password.required' => 'Please enter password',
            //'password.confirmed' => 'Your passwords do not match',
            //'password.regex' => 'Password must contain at least one number, special character and both uppercase and lowercase letters.',
            // 'pid.required'=>'Please enter Provider ID',
            'pcode.required'=>'Please enter Provider Code',
            'ptype.required'=>'Please enter Provider Type',

        ];
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
           // 'password' => ['required', 'string', 'min:4', 'confirmed'],
            'pcode' => 'required',
            // 'pid' => 'required|unique:users',
            'ptype' => 'required',
        ];


        $this->validate($request, $rules, $errorMessage);
        $claimtime = Carbon::now();
        $user = User::create([
            'name' => $request->name,
            'pname' =>$request->name,
            'email' => strtolower($request->email),
            'pcode' => $request->pcode,
            'password'=>Hash::make('password'),
            'ptype' => $request->ptype,
            'role' => $request->role,
            'status' => $request->status,
            'slug' => \Str::slug($request->name."_".$claimtime->toDateTimeString()),
            'email_verified_at' => Carbon::now(),
        ]);
        \LogActivity::addToLog('User  '.auth()->user()->name.' email, '.auth()->user()->email. ' successfully created a new user' .$request->name.' '.$request->email);
        $passwordSecurity = PasswordSecurity::create([
            'user_id' => $user->id,
            'password_expiry_days' => 30,
            'password_updated_at' => Carbon::now(),
        ]);
        //Send Email Notification to the user
        \Mail::send('/emails/NewUser', array(
            'name' => $request->name,
            'pname' =>$request->name,
            'email' => strtolower($request->email),
            'pcode' => $request->pcode,
            'ptype' => $request->ptype,
            'Date' => time(),
        ), function($message) use ($request){
            $message->from('info-alerts@aar.co.ke');
            $message->to($request->email)->subject('WELCOME TO AAR CLAIMS PORTAL');
            \LogActivity::addToLog('Account details sent successfully to the user' .$request->name.' '.$request->email);
        });

        $this->meesage('message','New provider created successfully');
        return redirect()->back();

    }

    public function fetch_all_users()
    {
        $users = User::where('id', '!=', auth()->id())->toBase()->paginate(25);
        return view('users.index',compact('users'));
    }

    public function edit_users_form(User $user)
    {
        return view('users.edit',compact('user'));
    }

    public function edit_users_form_submit(Request $request,$slug)
    {
        $errorMessage = [
            'name.required'=>'Please enter provider Name',
            'email.required' => 'Please enter provider email address',
            'password.required' => 'Please enter password',
            'password.confirmed' => 'Your passwords do not match',
            'password.regex' => 'Password must contain at least one number, special character and both uppercase and lowercase letters.',
            // 'pid.required'=>'Please enter Provider ID',
            'pcode.required'=>'Please enter Provider Code',
            'ptype.required'=>'Please enter Provider Type',

        ];
        $rules = [
            'name' => ['string', 'max:255'],
           'email' => [ 'string', 'email', 'max:255'],
            'password' => ['string', 'min:8', 'confirmed','regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}\S+$/'],
        ];

        $this->validate($request, $rules, $errorMessage);

        $user = User::where('slug',$slug)->first();
        if ($user !== null) {
            $user->update(
                ['role' => request('role'),
                    'status' => request('status'),
                    'email' => request('email'),
                    'sendalert' => request('sendalert')]
            );
        }

        $this->meesage('message','Provider updated successfully!');
        return redirect()->back();
    }

    public function view_single_users(User $user)
    {
        return view('users.view',compact('user'));
    }

    public function delete_users(User $user)
    {
        $user->delete();
        $this->meesage('message','Provider deleted successfully!');
        return redirect()->back();
    }

    public function meesage(string $name = null, string $message = null)
    {
        return session()->flash($name,$message);
    }
    public function autocomplete(Request $request)
    {
        $data = DB::table("providers")->select('PROVIDER')
            ->where("PROVIDER","LIKE","%{$request->input('query')}%")
            ->get();
        return response()->json($data);
    }


    public function getallOtherProviderDetails(Request $request)
    {
        $providercode = DB::table("providers")
            ->where("id", $request->name)
            ->pluck("PROVIDER_CODE", "id");
        return response()->json($providercode);
    }
    public function getUsers(Request $request)
    {
        if ($request->ajax()) {
            $data = User::latest()->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $actionBtn = '<a href="javascript:void(0)" class="edit btn btn-success btn-sm">Edit</a> <a href="javascript:void(0)" class="delete btn btn-danger btn-sm">Delete</a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }
}
