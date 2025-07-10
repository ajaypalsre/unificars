<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AssignLeadToCJ;
use App\Models\AssignToPrecurement;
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
use Illuminate\Support\Facades\DB;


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

        // return $request->all();
        // first update the status of the further assigned date


        if (leadStatus::insert(['lead_id' => $request->lead_id, 'remark' => $remark, 'status' => $status, 'add_by' => getlogindetail('id'), 'contacted_at' => date('Y-m-d'), 'created_at' => now()])) {

            // FurtherAssigned::where('lead_id', $request->lead_id)->where('assigned_user', getlogindetail('id'))->update(['status' => $status]);
            if ($request->inspection_date != '' &&  $status == 'inspection') {

                // check if the inspec tion of the same date time is already alloted or not if not then insert
                $count =  BookInspection::where([
                    ['lead_id', $request->lead_id],
                    ['inspection_date', $request->inspection_date],
                    ['inspection_time', $request->inspection_time],

                ])->count();


                 // send sms to customers
                 $leadinfoforcustomerinfo = DB::table('leads')->where('id',$request->lead_id)->first();
                 date_default_timezone_set('Asia/Kolkata');

                 $inspection_date_time = date('h:i:s a', strtotime($request->inspection_date . ' ' . $request->inspection_time));

                $this->sendFlowMessage('91'.$leadinfoforcustomerinfo->mobile,$leadinfoforcustomerinfo->cli_name ,$request->inspection_date, $inspection_date_time);
                
                $this->bookinspectionwatimessage($leadinfoforcustomerinfo->mobile,$leadinfoforcustomerinfo->cli_name,$request->inspection_date, $inspection_date_time);
                if ($count == 0) {

                    BookInspection::insert(['lead_id' => $request->lead_id, 'inspection_date' => $request->inspection_date, 'inspection_time' => $request->inspection_time, 'add_by' => getlogindetail('id')]);
                    // LeadAssignToQc::insert(['lead_id' => $request->lead_id, 'qc_id' => $request->assign_to, 'assigned_by' => getlogindetail('id'), 'created_at' => now()]);
                    // notification and user info
                    // $userInfo = U::where('id', $request->assign_to)->first();
                    // $userSchema = ['lead_id' => $request->lead_id, 'message' => $userInfo->name . ' you have assigned a new Lead'];
                    // $use = U::where('id', $request->assign_to)->get();
                    // Notification::send($use, new AssignedLead($userSchema));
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
                    leadNextCall::insert(['lead_id' => $request->lead_id, 'nextcall_date' => $request->nextcall_date, 'nextcall_time' => $request->nextcall_time,'add_by'=>getlogindetail('id'),'created_at'=>now()]);
                }
            }


            // get login detail first 
            $loggedinuser = getlogindetail('id');
            $loggedinuserrole = U::Where('id',$loggedinuser)->select('id','role')->first();
            if($loggedinuserrole->role == 'Senior Retail Associate'){
                SraAssign::where('lead_id', $request->lead_id)->update(['status' => $status]);

            }
            if($loggedinuserrole->role == 'Procurement Associate'){
                AssignToPrecurement::where('lead_id', $request->lead_id)->update(['status' => $status]);

            }

            if($loggedinuserrole->role == 'Customer Associate'){
                DB::table('assign_lead_to_fbca')->where('lead_id', $request->lead_id)->update(['status' => $status]);

            }

            if($loggedinuserrole->role =='Drm'){
                DB::table('assign_lead_to_drm')->where('lead_id',$request->lead_id)->update(['status'=>$status]);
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

    function sendFlowMessage($mobile, $var1, $var2,$var3 )
    {
        $curl = curl_init();

        $data = [
            "template_id" => "662b6e20d6fc0538d53a53d2",
            "short_url" => "1",
            "recipients" => [
                [
                    "mobiles" => $mobile,
                    "var1" => $var1,
                    "var2" => $var2,
                    "var3" => $var3,
                ]
            ]
        ];

        $payload = json_encode($data);

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://control.msg91.com/api/v5/flow/",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => [
                "authkey: 386982AXMqYu972F63a0091fP1",
                "content-type: application/JSON"
            ],
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return "cURL Error #:" . $err;
        } else {
            return $response;
        }
    }


    public function bookinspectionwatimessage($mobile ,$name , $date, $time){
        

        $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

        $number = $mobile;
        // $number = '8595529873';

       $shootmessage=  BookInspection::join('leads','book_inspections.lead_id','leads.id')->orderBy('book_inspections.id', 'desc')->select('book_inspections.*','leads.cli_name','leads.unique_id')->first();
        
            $data = [
                "template_name" => "seducledinspectionwithunc",
                "broadcast_name" => "seducledinspectionwithunc_170820241559",
                "parameters" => [
                    [
                        "name" => "name",
                        "value" => $name  ?? '',
                    ],
                    [
                        "name" => "attribute_1",
                        "value" =>  $date,
                    ],
                    [
                        "name" => "attribute_2",
                        "value" =>  $time,
                    ],
                    [
                        "name" => "attribute",
                        "value" =>  $shootmessage->unique_id,
                    ],
                    
                ]
            ];
    
            $data_string = json_encode($data);
    
            $url = 'https://live-mt-server.wati.io/301422/api/v1/sendTemplateMessage?whatsappNumber=' . $number;
    
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt(
                $ch,
                CURLOPT_HTTPHEADER,
                array(
                    'Authorization: Bearer ' . $accessToken,
                    'Content-Type: application/json',
                    'Content-Length: ' . strlen($data_string)
                )
            );
    
             $result = curl_exec($ch);
             curl_close($ch);
        
    }
}
