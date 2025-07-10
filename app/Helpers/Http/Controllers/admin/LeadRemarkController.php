<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AssignLeadToCJ;
use App\Models\BookInspection;
use App\Models\CE;
use App\Models\FurtherAssigned;
use App\Models\Lead;
use App\Models\LeadAssignToQc;
use App\Models\leadNextCall;
use App\Models\leadStatus;
use App\Models\SraAssign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\AssignedLead;

use App\Models\User as U;

class LeadRemarkController extends Controller
{

    public function index()
    {
    }

    public function store(Request $request)
    {
        $remark = $request->post('remark');
        $status = $request->post('status');
        // first update the status of the further assigned date


        if (leadStatus::insert(['lead_id' => $request->lead_id, 'remark' => $remark, 'status' => $status, 'add_by' => getlogindetail('id'), 'contacted_at' => date('Y-m-d'), 'created_at' => now()])) {
            FurtherAssigned::where('lead_id', $request->lead_id)->where('assigned_user', getlogindetail('id'))->update(['status' => $status]);
            if ($request->inspection_date != '' &&  $status == 'inspection') {

                // check if the inspection of the same date time is already alloted or not if not then insert
                $count =  BookInspection::where([
                    ['lead_id', $request->lead_id],
                    ['inspection_date', $request->inspection_date],
                    ['inspection_time', $request->inspection_time],

                ])->count();
                if ($count == 0) {
                    BookInspection::insert(['lead_id' => $request->lead_id, 'inspection_date' => $request->inspection_date, 'inspection_time' => $request->inspection_time, 'add_by' => getlogindetail('id')]);
                    LeadAssignToQc::insert(['lead_id' => $request->lead_id, 'qc_id' => $request->assign_to, 'assigned_by' => getlogindetail('id'), 'created_at' => now()]);
                    // notification and user info
                    $userInfo = U::where('id', $request->assign_to)->first();
                    $userSchema = ['lead_id' => $request->lead_id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
                    $use = U::where('id', $request->assign_to)->get();
                    Notification::send($use, new AssignedLead($userSchema));
                }
                // next call

            }
            if ($request->nextcall_date != '' &&  $status == 'pending') {

                $nextcall =  leadNextCall::where([
                    ['lead_id', $request->lead_id],
                    ['nextcall_date', $request->nextcall_date],
                    ['nextcall_time', $request->nextcall_time],

                ])->count();
                if ($nextcall  == 0) {
                    leadNextCall::insert(['lead_id' => $request->lead_id, 'nextcall_date' => $request->nextcall_date, 'nextcall_time' => $request->nextcall_time]);
                }
            }


            // get login detail first 
            $loggedinuser = getlogindetail('id');
            $loggedinuserrole = U::Where('id',$loggedinuser)->select('id','role')->first();
            if($loggedinuserrole->role == 'Senior Retail Associate'){
                SraAssign::where('lead_id', $request->lead_id)->update(['status' => $status]);

            }
            if($loggedinuserrole->role == 'Customer Executive'){
                CE::where('lead_id', $request->lead_id)->update(['status' => $status]);
            }
            Lead::where('id',$request->lead_id)->update(['status'=>$request->post('status')]);


            return response()->json(['code' => 200, 'message' => 'Remark added Successfully!']);
        } else {
            return response()->json(['code' => 201, 'message' => 'Something Went wrong']);
        }
    }


    
    public function update()
    {
    }
    public function destroy()
    {
    }
}
