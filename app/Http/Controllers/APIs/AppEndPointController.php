<?php

namespace App\Http\Controllers\APIs;

use App\Http\Controllers\Controller;
use App\Models\settings\events;
use App\Models\Tickets\PosAgent;
use App\Models\Tickets\PosTransaction;
use App\Models\Tickets\VipTicketPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AppEndPointController extends Controller
{
    #--------------- LOGIN ----------#
    public function AppLogin(Request $request)
    {

        try {
            $validator = Validator::make($request->all(), [
                'username' => 'required',
                'password' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => 0,
                    'message' => implode(',', $validator->getMessageBag()->all()),
                ]);
            }
            // if (!Auth::attempt(['email' => $request->username, 'password' => $request->password])) {
            //     return response()->json([
            //         'status' => 0, 'message' => 'Incorect username or password'
            //     ], 200);
            // }

            // return md5($request->password);

            if (!PosAgent::where('userName', $request->username)
                ->where('agentPassword', md5($request->password))->where('agentStatus', 1)->exists()) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Incorect username or password'
                ], 200);
            }

            $token = Str::random(80);
            $agent = PosAgent::where('userName', $request->username)
                ->where('agentPassword', md5($request->password))->first();
            if ($agent->userName == 'G1' || $agent->userName == 'G2' || $agent->userName == 'G3') {
                if ($agent->agentToken == Null) {
                    $agent->update([
                        'agentToken' => $token,
                    ]);
                }
            } else {
                if ($agent->firstLogin == null) {
                    $agent->update([
                        'agentToken' => $token,
                        'firstLogin' => date('Y-m-d h:i:s')
                    ]);
                } else {
                    $agent->update([
                        'agentToken' => $token,
                        'lastLogin' => date('Y-m-d h:i:s')
                    ]);
                }
            }


            $agentData = PosAgent::leftJoin('pos_lists', 'pos_agents.asignedPos', '=', 'pos_lists.posId')
                ->leftJoin('point_of_sales', 'pos_agents.asignedLocation', '=', 'point_of_sales.locationId')
                ->leftJoin('events', 'pos_agents.asignedEvent', '=', 'events.event_id')
                ->leftJoin('companies', 'pos_agents.adminstrativeCompany', '=', 'companies.companyID')
                ->where('agentId', $agent->agentId)
                ->get([
                    'agentId',
                    'agentName',
                    'locationName',
                    'posName',
                    'agentToken',
                    'event_name',
                    'event_start_date',
                    'event_end_date',
                    'event_location',
                    'companyName as adminCompany',
                ]);

            $ticketSecret = date('dm');

            return response()->json([
                'status' => 1,
                'user' => $agentData,
                'ticketSecret' => $ticketSecret,
                'message' => 'Login Successfully!',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 0,
                'message' => 'ERROR OCCURED!' . $th->getMessage(),
            ]);
        }
    }
    #--------------- END LOGIN ----------#

    #------ Resert Password----#
    public function resertPassword(Request $request)
    {
        try {
            $agent = PosAgent::where('agentToken', $request->agentToken)
                ->where('agentPassword', md5($request->oldPassword))->first();
            if (!$agent) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Authentication Error!'
                ]);
            }
            $token = Str::random(80);
            $agent->update([
                'agentPassword' => md5($request->password),
                'agentToken' => $token,
            ]);
            return response()->json([
                'status' => 1,
                'agentToken' => $token,
                'message' => 'Password changes successfully!'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 0,
                'message' => config('Messages.500')
            ]);
        }
    }


    #************** GET VERIFY ADMNISTRATOR PASSWORD  ************#
    public function verifyAdminPassword(Request $request)
    {
        if ($request->adminPassword == date('dmY')) {
            return response()->json([
                'status' => 0,
                'message' => 'success',
            ]);
        }
    }
    #************** GET VERIFY ADMNISTRATOR PASSWORD  ************#


    #************** GET SERVICES ************#
    public function GetServices(Request $request)
    {
        try {
            // return $request;
            $token = $request->token;
            $status = $this->checkTokenValidity($token);
            if ($status == 0) {
                return response()->json([
                    'status' => 100,
                    'message' => 'Authentication Error!',
                ]);
            }
            $userName = PosAgent::where('agentToken', $token)->first();
            if ($userName->userName == 'G1' || $userName->userName == 'G2' || $userName->userName == 'G3') {
                $services = [];
            } elseif ($userName->agentStatus == 0) {
                $services = [];
            } elseif ($userName->agentStatus == 1) {
                $services = VipTicketPackage::where('packageStatus', 1)
                    ->orderBy('package_cost', 'ASC')
                    ->where('package_cost', '!=', '4000')
                    ->get([
                        'vip_package_id',
                        'package_name',
                        'package_discriptions',
                        'package_cost',
                        'currency',
                        'pStatus'
                    ]);
            }

            return response()->json([
                'status' => 1,
                'services' => $services,
                'message' => 'Data available'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 0,
                'message' => 'ERROR OCCURED!',
            ]);
        }
    }

    #************** END GET SERVICES ************#

    #*********** POST TICKETS **********#
    public function postTickets(Request $request)
    {
        try {
            if ($this->checkTokenValidity($request['token']) == 0) {
                return response()->json([
                    'status' => 100,
                    'message' => 'Authentication Error'
                ]);
            }
            $service = VipTicketPackage::where('vip_package_id', $request['serviceId'])->first();
            if ($service->package_cost != $request['ticketAmount']) {
                return response()->json([
                    'status' => 0,
                    'message' => 'Service cost and ticket Amount mismatch!',
                ]);
            }
            $transaction = PosTransaction::where('ticketNO', $request['ticketId'])
                ->oRwhere('ticketId', $request['ticketId'])->first();
            if ($transaction) {
                return response()->json([
                    'status' => 1,
                    'message' => config('Messages.500'),
                ]);
            }
            $agent = PosAgent::find($request['printedBy']);
            $eventId = events::where('event_status', 1)->first()->event_id;
            PosTransaction::create([
                'ticketId' => $request['ticketId'],
                'ticketAmount' => $request['ticketAmount'],
                'serviceId' => $request['serviceId'],
                'printedBy' => $request['printedBy'],
                'locationId' => $agent->asignedLocation,
                'posUsed' => $agent->asignedPos,
                'eventId' => $eventId,
                'ticketNo' => $request['ticketNo'],
                'ticketStatus' => 1,
                'scanStatus' => 0,
                'plateNumber' => str_replace(' ', '', $request['plateNumber'])
            ]);
            return response()->json([
                'status' => 1,
                'message' => config('Messages.200'),
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'status' => 0,
                'message' => config('Messages.500'),
            ]);
        }
    }

    #**************  ************#
    public function checkTokenValidity($token)
    {
        $exist = PosAgent::where('agentToken', $token)->first();
        if ($exist) {
            return 1;
        }
        return 0;
    }
}
