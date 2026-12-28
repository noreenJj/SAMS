<?php

namespace App\Http\Controllers\company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\sectors;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Intervention\Image\Facades\Image;

class sectorController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function __construct()
    {

        $this->middleware('auth');
    }
    public function index(Request $request)
    {
        if ($request->user()->cannot('manage-sectors')) {
            return back()->with('fail', permission_denied_message('manage-sectors'));
        }
        $sectors = sectors::leftJoin('users', 'sectors.userID', '=', 'users.user_uuid')
            ->get(['sectorID', 'sectorName', 'sectorDate', 'sectorDescription', 'sectorImage', 'sectorStatus']);
        return view('company.sector', compact('sectors'));
    }

    public function create(Request $request){
        $search = $request->get('q');
        $data=sectors::where(function ($query) use ($search) {
            $query->orWhere('sectorName', 'LIKE', '%' . $search . '%');
        })->get(['sectorID','sectorName']);
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            if ($request->user()->cannot('manage-sectors')) {
                return back()->with('fail', permission_denied_message('manage-sectors'));
            }
            //
            $validator = Validator::make($request->all(), [
                'sector_name' => 'required|unique:sectors,sectorName',
                'sectorImage' => 'required|mimes:png,jpg,jpeg'
            ]);
            if ($validator->fails()) {
                return back()->with('fail', implode(',', $validator->getMessageBag()->all()));
            }

            $image_name = str_replace(' ', '', $request->sector_name) . date('Y') . "." . $request->sectorImage->extension(); # if available creates new sign name  
            $image = Image::make($request->sectorImage)->resize(200, 200);
            #---- RESIZE IMAGE -----#
            $path = public_path('VirtualImages/');
            $image->save($path . $image_name);
            #---- RESIZE IMAGE -----#
            sectors::create([
                'sectorID' => Str::uuid(),
                'userID' => Auth::user()->user_uuid,
                'sectorName' => $request->sector_name,
                'sectorDescription' => $request->sectorDescription,
                'sectorImage' => $image_name,
                'sectorStatus' => 1,
            ]);
            return back()->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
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
        try {
            if ($request->user()->cannot('manage-sectors')) {
                return back()->with('fail', permission_denied_message('manage-sectors'));
            }
            //
            $validator = Validator::make($request->all(), [
                'sector_name' => 'required',
                'sectorImage' => 'mimes:png,jpg,jpeg'
            ]);
            if ($validator->fails()) {
                return back()->with('fail', implode(',', $validator->getMessageBag()->all()));
            }

            $sector = sectors::find($id);
            $image_name = $sector->sectorImage;
            if ($request->sectorImage) {
                File::delete(public_path('VirtualImages/' . $image_name));
                $image_name = str_replace(' ', '', $request->sector_name) . date('Y') . "." . $request->sectorImage->extension(); # if available creates new sign name  
                $image = Image::make($request->sectorImage)->resize(200, 200);
                #---- RESIZE IMAGE -----#
                $path = public_path('VirtualImages/');
                $image->save($path . $image_name);
                #---- RESIZE IMAGE -----#
            }

            $sector->update([
                'userID' => Auth::user()->user_uuid,
                'sectorName' => $request->sector_name,
                'sectorDescription' => $request->sectorDescription,
                'sectorImage' => $image_name,
                'sectorStatus' => $request->sectorStatus,

            ]);
            return back()->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        try {
            if ($request->user()->cannot('delete-sector')) {
                return back()->with('fail', permission_denied_message('delete-sector'));
            }
            $sector = sectors::find($id);
            File::delete(public_path('VirtualImages/' . $sector->sectorImage));
            $sector->delete();
            return back()->with('success', config('Messages.200'));
        } catch (\Throwable $th) {
            return back()->with('fail', config('Messages.500'));
        }
    }
}
