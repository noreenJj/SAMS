<?php

namespace App\Http\Controllers\users;
use App\Http\Controllers\Controller;
use App\Models\companies;
use App\Models\Companies\CompanyAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use App\Traits\NotificationTrait;

class usersController extends Controller
{
    use NotificationTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct(){

        $this->middleware('auth');
    }
    public function index(Request $request)
    {
        if($request->user()->cannot('view-users',User::class))
        {
            return back()->with('fail',permission_denied_message('view-users'));
        }

        $search = trim((string) $request->query('q', $request->query('userName', '')));
        $userType = (string) $request->query('user_type', '');
        if (!in_array($userType, ['1', '2'], true)) {
            $userType = '';
        }

        $users = User::query()
            ->leftJoin('roles', 'users.role', '=', 'roles.id')
            ->leftJoin('companies', 'users.myCompany', '=', 'companies.companyID')
            ->select([
                'users.id',
                'users.first_name',
                'users.middle_name',
                'users.last_name',
                'users.email',
                'users.user_uuid',
                'users.role',
                'users.phone_number',
                'users.account_status',
                'users.account_type',
                'users.myCompany',
                'roles.name as role_name',
                'companies.companyName',
                'companies.registrationID',
            ])
            ->when($userType !== '', function ($query) use ($userType) {
                $query->where('users.account_type', $userType);
            })
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';
                $query->where(function ($query) use ($like) {
                    $query->where('users.email', 'like', $like)
                        ->orWhere('users.phone_number', 'like', $like)
                        ->orWhere('users.first_name', 'like', $like)
                        ->orWhere('users.middle_name', 'like', $like)
                        ->orWhere('users.last_name', 'like', $like)
                        ->orWhere('roles.name', 'like', $like)
                        ->orWhereRaw("CONCAT_WS(' ', users.first_name, users.middle_name, users.last_name) LIKE ?", [$like]);
                });
            })
            ->orderBy('users.user_created_at', 'DESC')
            ->orderBy('users.first_name', 'ASC')
            ->paginate(25)
            ->appends($request->only(['q', 'user_type']));

        $roles = Role::orderBy('name')->get();

        return view('users.users', compact('users', 'roles', 'search', 'userType'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        if($request->user()->cannot('create-users',User::class))
        {
            return back()->with('fail',permission_denied_message('create-users'));
        }
        $roles=DB::table('roles')->get();
        return view('users.add_user',compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if($request->user()->cannot('create-users',User::class))
        {
            return back()->with('fail',permission_denied_message('create-users'));
        }

        #validating user inputs
        if (!empty($request->TSRN)) {
            $request->validate([
                'TSRN'=>'exists:companies,registrationID',
            ]);
        }
        $request->validate([
            'first_name'=>'required',
            'last_name'=>'required',
            'phone_number'=>'required|numeric|digits:12|unique:users,phone_number',
            'email'=>'required|email|unique:users,email',
            'profile_image'=>'mimes:jpg,png,jpeg',
            'signature_image'=>'mimes:jpg,png,jpeg',   
        ]);
        #end of validation
        try {
         $user_sign=Null; 
         $name=Null;
         $userCompany=Null;
         $accountType=1;
        if(!empty($request->signature_image))
        {
            $user_sign=Str::uuid().".".$request->signature_image->extension(); #if available crates new sign name
            $request->signature_image->move(public_path('signatures'), $user_sign); #move sign to storing folder
        }

        if(!empty($request->profile_image)) #check if profile image submitted
        {
            $name=time().".".$request->profile_image->extension(); #if available crates new image name
            $request->profile_image->move(public_path('profile_images'), $name); #move image to storing folder
        }

             if($request->TSRN){
                $userCompany=companies::where('registrationID',$request->TSRN)->first()->companyID;
                $accountType=2;
             }
             $user_uuid=Str::uuid(); #create user uuid
             $default_password=$request->phone_number;
             $user = User::create(['user_uuid'=>$user_uuid,
             'first_name'=>$request->first_name,
             'middle_name'=>$request->middle_name,
             'last_name'=>$request->last_name,
             'phone_number'=>$request->phone_number,
             'email'=>$request->email,
             'profile_image'=>$name,
             'user_signature'=>$user_sign,
             'role'=>$request->role,
             'account_type'=>$accountType,
             'password'=>hash::make($default_password),
             'myCompany'=>$userCompany,

            ]);
            $user->assignRole($request->role);//assign role to user if selected
            if ($userCompany) {
                CompanyAdmin::create([
                    'referenceId' => Str::uuid(),
                    'adminId' => $user_uuid,
                    'companyId' => $userCompany,
                ]);
            }
         //    end of registration

             #if User creation EmailPasswordNotification with default password.
             if (env('APP_STATUS')==1) {
                $email=$request->email;  $first_name=$request->first_name; $last_name=$request->last_name;
                $this->EmailPasswordNotification($email,$first_name,$last_name,$default_password); // send email.
                $recipients=$request->phone_number;
                $cutomer_name=$first_name.' '.$last_name;
                $this->SendDefaultPassSMS($recipients,$default_password,$cutomer_name); // send Bulk sms
             }
             # end send default password;

            return redirect()->route('users.index')->with('success',"$request->first_name $request->last_name Informations registered successfully!");


        } catch (\Throwable $th) {
            //throw $th;
            return back()->with('fail','Default password Notification Failed, This might be due to internet problems.'.$th->getMessage());
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        //
        if($request->user()->cannot('view-users',User::class))
        {
            return back()->with('fail',permission_denied_message('view-users'));
        }
        else
        {
            return back()->with('fail','We did not understand your request!');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        if($request->user()->cannot('update-users',User::class))
        {
            return back()->with('fail',permission_denied_message('update-users'));
        }
        // return $id;
        // $users=DB::table('users')->leftJoin('roles','users.role','=','roles.id')->where('user_uuid',$id)->get();
        $users=User::LeftJoin('roles','users.role','=','roles.id')->where('users.id',$id)->get(['users.id','user_name','name','email','user_uuid','phone_number','role','user_signature']);
        $roles=DB::table('roles')->get();
        return view('users.edit_user',compact('users','roles'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        if($request->user()->cannot('update-users',User::class))
        {
            return back()->with('fail',permission_denied_message('update-users'));
        }
        $user = User::find($id);
        if (!$user) {
            return back()->with('fail', 'User not found.');
        }

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'phone_number' => 'required|numeric',
            'email' => 'required|email|unique:users,email,'.$id.',id',
            'role_name' => 'required|exists:roles,id',
            'account_status' => 'required|in:0,1,2',
            'TSRN' => 'nullable|exists:companies,registrationID',
        ]);

        try {
            if (!empty($request->TSRN)) {
                $company = companies::where('registrationID', $request->TSRN)->first();
                if ($company) {
                    $exist = CompanyAdmin::where('companyId', $company->companyID)
                        ->where('adminId', $user->user_uuid)
                        ->exists();

                    if (!$exist) {
                        CompanyAdmin::create([
                            'referenceId' => Str::uuid(),
                            'adminId' => $user->user_uuid,
                            'companyId' => $company->companyID,
                        ]);
                    }
                    $user->myCompany = $company->companyID;
                }
            }

            $user->first_name = $request->first_name;
            $user->middle_name = $request->middle_name;
            $user->last_name = $request->last_name;
            $user->phone_number = $request->phone_number;
            $user->email = $request->email;
            $user->role = $request->role_name;
            $user->account_status = $request->account_status;
            $user->save();

            $role = Role::where('id', $request->role_name)->first();
            if ($role) {
                $user->syncRoles([$role->name]);
            }

            return back()->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500').$th->getMessage());
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,$id)
    {
        if($request->user()->cannot('delete-users',User::class))
        {
            return back()->with('fail',permission_denied_message('delete-users'));
        }

        #------- DISABLE ACCOUNT -----#
        try {
            if($request->disable_ccount){
                //disable to disable your own account.
                if($id==Auth::user()->id)
                {
                    return back()->with('fail','Restricted! you can not disable or delete your own Account.');
                }
                //
                $user=User::find($id);
                $user->update(['account_status'=>0]);
                return back()->with('success','Account disabled successfully this terminate user from accessing system!');
            }
        } catch (\Throwable $th) {
            //throw $th;
            return back()->with('fail','Something went wrong: '.$th->getMessage());
        }
        #------- END DISABLE ACCOUNT -----#



        #------- DELETE ACCOUNT -----#
       try {
        if($id==Auth::user()->id)
        {
            return back()->with('fail','Restricted! you can not disable or delete your own Account.');
        }
        //
        $user=User::find($id);
        $user->update(['account_status'=>0]); // sunspend Account.
        return redirect()->back()->with('success','Account Sunspended successfully!');
       } catch (\Throwable $th) {
        //throw $th;
        return redirect()->back()->with('fail','something went wrong!');
       }
       #------- END DELETE ACCOUNT ----- #

    }

 public function SendDefaultPassSMS($recipients,$default_password,$cutomer_name){
$sms_content="Dear , $cutomer_name
You have been registered to SAMS, bellow is your Login Credentials.
Username: Your registered email.
Password: $default_password.";

$datetime = date('Y-m-d H:i:s'); // date time

        $this->Notification($recipients,$sms_content,$datetime);
    }


}
