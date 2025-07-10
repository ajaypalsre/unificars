<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Models\VehicalchallanModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;




class VehicalchallanController extends Controller
{

    public function getbasicinfo($table ,$condition , $id,$columns){
        return DB::table($table)->where($condition,$id)->select($columns)->first();
        
    }
    public function vehicalchallan(Request $request)
    {
        $leadid = $request->lead_id;

        $data['vehicallist'] = VehicalchallanModel::where('lead_id',  $leadid)->first();
        $data['lead_id'] =  $leadid;
         $data['getregistrationnumber'] = Self::getbasicinfo('inspect_details','lead_id',$leadid,['registration_number']);

        return view('admin.vehicalchallan.list', $data);
    }


    public function deals(Request $request)
    {
        if ($request->status == 'all') {
            $data['name'] = 'Payments Records';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'pending') {
            $data['name'] = 'Pending Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 0)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'declinedtoken') {
            $data['name'] = 'Declined Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 3)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'confirmed') {
            $data['name'] = 'Confirmed Tokens';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 1)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'notified') {
            $data['name'] = 'Notified Drm for remaining amount!';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 2)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'remaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 4)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'declinedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 5)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'confirmedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 6)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }

        return view('admin.deals.list', $data);
    }

    public function token(Request $request)
    {
        if ($request->status == 'clienttoken') {
            $data['deals'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '1')->select('vehiclechallan.*','leads.unique_id','users.name')->paginate(40);
        }
        if ($request->status == 'all') {
            $data['deals'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '!=', '0')->select('vehiclechallan.*','leads.unique_id','users.name')->paginate(40);
        }
        if ($request->status == 'released') {
            $data['deals'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '2')->select('vehiclechallan.*','leads.unique_id','users.name')->paginate(40);
        }

        if ($request->status == 'pendingreleased') {
            $data['deals'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '3')->select('vehiclechallan.*','leads.unique_id','users.name')->paginate(40);
        }
        if ($request->status == 'remainingrelased') {
            $data['deals'] = DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads','leads.id','vehiclechallan.lead_id')->where('vehiclechallan.notify', '=', '4')->select('vehiclechallan.*','leads.unique_id','users.name')->paginate(40);
        }
        return view('admin.token.list', $data);
    }

    public function verifytoken($status)
    {
        //  return $request->all();
         $data['tokensummary'] =  DB::table('vehiclechallan')->join('users', 'vehiclechallan.token_raised_by', '=', 'users.id')->join('leads', 'vehiclechallan.lead_id', 'leads.id')->where('lead_id', $status)->select('vehiclechallan.*', 'users.name', 'leads.cli_name')->first();
        $data['vehicallist'] = VehicalchallanModel::where('lead_id', $status)->first();
        $data['customer_price'] = 0;
        $checkIFThisCarIsInAuction = DB::table('auctions')->where('lead_id', $status)->exists();
        if ($checkIFThisCarIsInAuction) {
            // step 2 if the  This is lead is in auction so then auction has been  stoped or not
            $checkstartorendtime =  DB::table('auctions')->where('lead_id', $status)->select(['id','start_date','start_time','end_time','magin'])->first();
            $currentDate =  date('Y-m-d H:i');

            // checking  if auction is stoped or not 
            $convertedTime = date('Y-m-d H:i', strtotime(date('h:i a')));

            if($currentDate >=  $convertedTime){
            // that means auction has been over and now calculate the unificars price
            $highestbid = DB::select("SELECT MAX(auction_amount) as auction_amount,dealer_id,id FROM `bid_amounts` WHERE auction_id=$checkstartorendtime->id ");

            $dealer_id  = DB::table('bid_amounts')->where('auction_amount', $highestbid[0]->auction_amount)->first();
            if (!empty($highestbid)) {

                $higeshtbidonthiscarr = $highestbid[0]->auction_amount;
                // calculate the margin on this deal
                if ($higeshtbidonthiscarr > 0 && $higeshtbidonthiscarr <= 100000) {
                    $marginamount = 10000;
                }
                if ($higeshtbidonthiscarr > 100000 && $higeshtbidonthiscarr <= 300000) {
                    $marginamount = 25000;
                }
                if ($higeshtbidonthiscarr > 300000 && $higeshtbidonthiscarr <= 500000) {
                    $marginamount = 35000;
                }
                if ($higeshtbidonthiscarr > 500000 && $higeshtbidonthiscarr <= 1000000) {
                    $marginamount = 45000;
                }
                if ($higeshtbidonthiscarr > 1000000) {
                    $marginamount = 1000000;
                }
                // check if the margin is already set \
                $checkmarhin  = DB::table('auctions')->where('id', $checkstartorendtime->id)->first();
                if ($checkmarhin->magin != 0) {
                    $marginamount = $checkmarhin->magin;
                }
                $customerprice = $higeshtbidonthiscarr - $marginamount;
                $data['customer_price'] =  $customerprice;
            } else {
                $data['customer_price'] = 0;
            }

            }else {
                // auction is still proceessing
                $data['customer_price'] = 0;
            }
            
        }
        return view('admin.token.verify', $data);
    }

    public function yourdeals(Request $request)
    {
        if ($request->status == 'all') {
            $data['name'] = 'Payments Records';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'pending') {
            $data['name'] = 'Pending Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 0)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'declinedtoken') {
            $data['name'] = 'Declined Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 3)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'confirmed') {
            $data['name'] = 'Confirmed Tokens';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 1)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'notified') {
            $data['name'] = 'Notified Drm for remaining amount!';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 2)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'remaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 4)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'declinedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 5)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'confirmedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 6)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }

        if($request->status  =='bid-increment'){
            $data['name'] = 'Request for bid increment!';

            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 6)->where('tokenconfirmation.raisedby', getlogindetail('id'))->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);



            return "Sas";
        }

        return view('admin.deals.list', $data);
    }


    public function currentdrmdeals(Request $request)
    {
        if ($request->status == 'all') {
            $data['name'] = 'Payments Records';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'pending') {
            $data['name'] = 'Pending Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 0)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'declinedtoken') {
            $data['name'] = 'Declined Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 3)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'confirmed') {
            $data['name'] = 'Confirmed Tokens';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 1)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'notified') {
            $data['name'] = 'Notified Drm for remaining amount!';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 2)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'remaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 4)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'declinedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 5)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }
        if ($request->status == 'confirmedremaining-amount') {
            $data['name'] = 'Confirmed Token confirmation Request';
            $data['deals'] = DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('confirm_by', 6)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->orderby('tokenconfirmation.id', 'desc')->paginate(40);
        }

        return view('admin.alldrmdeals.list', $data);
    }



    public function verify(Request $request)
    {
        $data['tokensummary'] =  DB::table('tokenconfirmation')->join('leads', 'leads.id', 'tokenconfirmation.lead_id')->join('users', 'users.id', 'tokenconfirmation.raisedby')->where('lead_id', $request->id)->select('tokenconfirmation.*', 'users.name', 'users.role', 'leads.unique_id')->first();
        return view('admin.deals.verify', $data);
    }

    public function getchallan(Request $request)
    {



        // print_r($request->all);
        // $validate = Validator::make($request->all(), [
        //     'vehicalno' => 'required',
        //     'chassisno' => 'required',
        // ]);
        // if ($validate->fails()) {
        //     return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        // } else {

        if (!empty($request)) {
            $response = Http::withHeaders([
                'clientId' => '932bee8472f77a75f9a328430973d1ab:87937c1398e424117fe02fcf3f070290',
                'secretKey' => 'rt50rd1OViWQyA6pv40WbWJJmHCwIvGUBEAM6OLmaqTyhE61RiJ8whOOQDHdslXVT',
                'Content-Type' => 'application/json',
            ])->post('https://api.invincibleocean.com/invincible/vehicleChallanData', [
                    "vehicleNumber" => (string)$request->vehicalno,
                    "chassisNumber" => $request->chassisno,
                    "advanceSearch" => true
                ]);



            // Check if the response was successful

            if($response['code'] != 404) {

                $result = $response->json();

                if($result['code'] ==  200) {
                    return view('admin.vehicalchallan.get', ['jsonData' => $response['result'], 'chassisno' => $request->chassisno, 'lead_id' => $request->lead_id]);
                }
                // Convert the array to JSON string
                // $jsonData = $data['challan_details']);

                // Store JSON data in the database
                // $insertid = VehicalchallanModel::insertGetId(['challan_details' => $jsonData]);

                // Retrieve inserted data
                // $challan['get'] = VehicalchallanModel::where('id', $insertid)->first();

            }elseif($response['code'] == 403) {

                return response()->json(['code' => 403, 'message' => 'The problem lies with the end of your vehicle challan service.']);
            
            }elseif($response['code'] == 404) {

                    return response()->json(['code' => 400, 'message' => 'Challan Not Found']);
                }else {
            
        
                return response()->json(['code' => 400, 'message' => $response['message']]);
            }
        }

        // }
    }

    public function submitchallan(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'challan_details' => 'required',
            'chassisno' => 'required',
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $data['chassisno'] = $request->chassisno;
            $data['challan_details'] = $request->challan_details;
            $data['lead_id'] = $request->lead_id;
            $data['vehcile_no'] = $request->vehicalno;

            $match = VehicalchallanModel::where('lead_id', $request->lead_id)->first();

            if (!empty($match)) {
                $query = VehicalchallanModel::where('lead_id', $request->lead_id)->update($data);
            } else {
                $query = VehicalchallanModel::insert($data);
            }

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Data insert Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
            // return view('admin.vehicalchallan.list');
        }

        // return $responseData;
    }

    public function submitchallandetails(Request $request)
    {
        $validate = Validator::make($request->all(), [
            "hypothecation" => "required",
            "hypothecation_bank_name" => "required_if:hypothecation,1",
            "hypothecation_amount" => "required_if:hypothecation,1",
            "theft" => "required",
            "top_up_load" => "required",
            "top_up_load_bank_name" => "required_if:top_up_load,1",
            "top_up_load_amount" => "required_if:top_up_load,1",
            "party_pheshi" => "required",
            "partypeshi_amount" => "required_if:party_pheshi,1",
            "noc_availiblity" => "required",
            "noc_amount" => "required_if:noc_availiblity,2",
            "noc_availiblity_image" => "required_if:noc_availiblity,1",
            "otherchallan"=>"required",
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $data['hypothecation'] = $request->hypothecation;
            $data['hypothecation_bank_name'] = $request->hypothecation_bank_name;
            $data['hypothecation_amount'] = $request->hypothecation_amount;
            $data['theft'] = $request->theft;
            $data['top_up_load'] = $request->top_up_load;
            $data['top_up_load_bank_name'] = $request->top_up_load_bank_name;
            $data['top_up_load_amount'] = $request->top_up_load_amount;
            $data['party_pheshi'] = $request->party_pheshi;
            $data['party_pheshi_amount'] = $request->partypeshi_amount;
            $data['noc_availiblity'] = $request->noc_availiblity;
            $data['lead_id']  = $request->lead_id;
            $data['noc_availiblity_amount'] = $request->noc_amount ?? 0;
            $data['other_challan'] = $request->otherchallan ?? 0;

            if ($request->has('noc_availiblity_image')) {
                $file = $request->file('noc_availiblity_image');
                date_default_timezone_set('Asia/Kolkata');
                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/noc_image/'), $filename);
                $data['noc_availiblity_image'] = $filename;
            }
            //    updayte the info 
            DB::table('legalcheckrequest')->where('lead_id', $request->lead_id)->update(['status' => 'Sucess']);

            // $data['noc_availiblity_image'] = $request->noc_availiblity_image;
            // $data['service_charge'] = $request->service_charge;
            $getlead = VehicalchallanModel::where('lead_id', $request->lead_id)->first();

            if (!empty($getlead)) {
                $query = VehicalchallanModel::where('lead_id', $request->lead_id)->update($data);
            } else {
                $data['challan_details']  = "No challan Found!";
                $query = VehicalchallanModel::insert($data);
            }

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Data insert Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
            // return view('admin.vehicalchallan.list');
        }

        // return $responseData;
    }

    public function saveservicecharge(Request $request)
    {
        if($request->status == 1){
            $data['status'] = 1;
        }elseif($request->status == 2){
            $data['status'] = 2;
        }else{
            $data['status'] = 0;
        }
        if($request->challanstatus == '1'){
            $data['challan_status'] = 'Deduction';
        }elseif($request->challanstatus == '2'){
            $data['challan_status'] = 'Hold Back';
        }else{
            $data['challan_status'] = null;
        }
        $data['service_charge'] = $request->service_charge ?? 0;
        $data['final_settlement'] = $request->final_settlement ?? 0;
        $data['totalfinalamount'] = $request->totalfinalamount ?? 0;
        $data['customer_expected_price'] = $request->customer_expected_price ?? 0;
        $data['rc_lost_amount'] = $request->rc_lost ?? 0;
        $data['token_raised_by'] =getlogindetail('id');
        // $data['challan_amount'] = $request->challan_amount ?? 0;
        $data['insurance_expire_amount'] = $request->insurance_expected ?? 0;
        $data['second_key_lost_amount'] = trim($request->second_key_lost ) ?? 0;
        $data = VehicalchallanModel::where('lead_id', $request->lead_id)->update($data);

        if ($data) {
            return response()->json(['code' => 200, 'message' => 'Service charge and  Final Settlement amount from customer has been added']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
        // return view('admin.vehicalchallan.list', $data);
    }

    public function customerexpected(Request $request)
    {
        if($request->status == 1){
            $data['status'] = $request->status;
            $msg = $request->status == 1 ? 'Approved Successfully!' : 'Rejected Successfully!';
            $data['user_id'] = getlogindetail('id');
            $data['created_at']  = now();
            $data['lead_id']=  $request->lead_id;

        }else if($request->status == 2){
            $data['status'] = $request->status;
            $msg = $request->status == 1 ? 'Approved Successfully!' : 'Rejected Successfully!';
            $data['user_id'] = getlogindetail('id');
            $data['created_at']  = now();
            $data['expected_price']  = $request->expected_price;
            $data['lead_id']=  $request->lead_id;
        }else{
            $data['status'] = $request->status;
            $msg = $request->status == 1 ? 'Approved Successfully!' : 'Rejected Successfully!';
            $data['user_id'] = getlogindetail('id');
            $data['created_at']  = now();
            $data['lead_id']=  $request->lead_id;
        }
        $checkdeals = DB::table('radeals')->where('lead_id',$request->lead_id)->exists();
        if($checkdeals == 0){
            $q  =    DB::table('radeals')->insert($data);
            if ($q) {
                return response()->json(['code' => 200, 'message' => $msg ]);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }else{
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);

        }

        

        // return 
        
        $data = VehicalchallanModel::where('lead_id', $request->lead_id)->update($data);

        if ($data) {
            return response()->json(['code' => 200, 'message' => $msg]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
        // return view('admin.vehicalchallan.list', $data);
    }

    public function finalsettlement(Request $request)
    {
        $data['final_settlement'] = $request->final_settlement;
        $data = VehicalchallanModel::where('lead_id', $request->lead_id)->update($data);

        if ($data) {
            return response()->json(['code' => 200, 'message' => 'Data insert Successfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }


    public function totalamountsubmit(Request $request)
    {
        $data['total_amount'] = $request->totalamount;
        $data = VehicalchallanModel::where('lead_id', $request->lead_id)->update($data);

        if ($data) {
            return response()->json(['code' => 200, 'message' => 'Send Request Successfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }

    public function notifyaccounts(Request $request)
    {
        if($request->notify == 3){
            $data['notify'] = '3';
            $data['token_raised_by'] = getlogindetail('id');
            $data = VehicalchallanModel::where('lead_id', $request->leadid)->update($data);
             
        }else{
            $data['notify'] = '1';
            $data['token_raised_by'] = getlogindetail('id');
            $data = VehicalchallanModel::where('lead_id', $request->leadid)->update($data);
        }

        if ($data) {
            return response()->json(['code' => 200, 'message' => 'Send Request Successfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }


    public function clienttokenverify(Request $request)
    {
        $data['notify'] = '2';
        $data = VehicalchallanModel::where('lead_id', $request->lead_id)->update($data);

        if ($data) {
            return response()->json(['code' => 200, 'message' => 'Send Request Successfully']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }

    public function verifytokenupdate(Request $request)
    {
        $data['confirm_by'] =  $request->status;
        $msg = 'Token confirmation Approved Successfully';

        $data['statusupdated_at'] = now();
        if ($request->status  == 3 ||  $request->status  == 5) {
            // tokken confimation request has been rejected
            $data['reason'] = $reason =  $request->post('reason');
            if ($reason == '') {
                return response()->json(['code' => 201, 'message' => 'Reject reason is required!']);
            }
            $msg = 'Token confirmation rejected Successfully';
        }
        if ($request->status  == 2) {
            $msg = 'Notify Drm successfully for the remaining amount';
        }
        if ($request->status  == 6) {
            $msg = 'Remaining Amount confirmed successfully';
        }

        $update  = DB::table('vehiclechallan')->where('lead_id', $request->lead_id)->update($data);
        if ($update) {
            return response()->json(['code' => 200, 'message' => $msg]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }


    public function delasstatus(Request $request)
    {
        $data['confirm_by'] =  $request->status;
        $msg = 'Token confirmation Approved Successfully';

        $data['statusupdated_at'] = now();
        if ($request->status  == 3 ||  $request->status  == 5) {
            // tokken confimation request has been rejected
            $data['reason'] = $reason =  $request->post('reason');
            if ($reason == '') {
                return response()->json(['code' => 201, 'message' => 'Reject reason is required!']);
            }
            $msg = 'Token confirmation rejected Successfully';
        }
        if ($request->status  == 2) {
            $msg = 'Notify Drm successfully for the remaining amount';
        }
        if ($request->status  == 6) {
            $msg = 'Remaining Amount confirmed successfully';
        }

        $update  = DB::table('tokenconfirmation')->where('lead_id', $request->lead_id)->update($data);
        if ($update) {
            return response()->json(['code' => 200, 'message' => $msg]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }
    public function delasstatus1(Request $request)
    {
        $data['confirm_by'] =  $request->status;
        $msg = 'Token confirmation Approved Successfully';

        $data['statusupdated_at'] = now();
        if ($request->status  == 3 ||  $request->status  == 5) {
            // tokken confimation request has been rejected
            $data['reason'] = $reason =  $request->post('reason');
            if ($reason == '') {
                return response()->json(['code' => 201, 'message' => 'Reject reason is required!']);
            }
            $msg = 'Token confirmation rejected Successfully';
        }
        if ($request->status  == 2) {
            $msg = 'Notify Drm successfully for the remaining amount';
        }
        if ($request->status  == 6) {
            $msg = 'Remaining Amount confirmed successfully';
        }

        $update  = DB::table('tokenconfirmation')->where('lead_id', $request->lead_id)->update($data);
        if ($update) {
            return response()->json(['code' => 200, 'message' => $msg]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }

    public function uploadremaingbalance(Request $request)
    {
        $data['confirm_by'] =  4;
        $msg = 'Receipt Uploaded Successfully!';

        if ($request->has('remainigreceiptimage')) {
            $file = $request->file('remainigreceiptimage');
            date_default_timezone_set('Asia/Kolkata');
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/noc_image/'), $filename);
            $data['remainigreceiptimage'] = $filename;
        }

        $update  = DB::table('tokenconfirmation')->where('lead_id', $request->lead_id)->update($data);
        if ($update) {
            return response()->json(['code' => 200, 'message' => $msg]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
        return $request->all();
    }

    // client section function
    public function clienttokenrelease(Request $request)
    {
        $contentTypeforadhar = $request->tokenrelease->getMimeType();
        $tokenreleaseName = time() . '1.' . $request->tokenrelease->extension();
        $tokenreleasepathnew = $request->tokenrelease->storeAs('token', $tokenreleaseName, 's3', ['ContentType' => $contentTypeforadhar]);
        $data['tokenrelease'] = Storage::disk('s3')->url($tokenreleasepathnew);
        $data['tokenrelease_date'] =  now();
        $data['token_release_amount'] = $request->post('token_release');
        $data['notify']=2;
        $update  = DB::table('vehiclechallan')->where('lead_id', $request->lead_id)->update($data);
        if ($update) {
            return back()->with('successmessage','Token Realease successfully!');
        } else {
            return back()->with('errormessage','Something went wrong');

        }
    }

    public function clienttokenreceipts(Request $request)
    {
        $contentTypeforadhar = $request->remaining_receipts->getMimeType();
        $tokenreleaseName = time() . '1.' . $request->remaining_receipts->extension();
        $tokenreleasepathnew = $request->remaining_receipts->storeAs('token', $tokenreleaseName, 's3', ['ContentType' => $contentTypeforadhar]);
        $data['remaining_receipt'] = Storage::disk('s3')->url($tokenreleasepathnew);
        $data['tokenrelease_date'] =  now();
        $data['remaining_amount'] = $request->remaining_amount;
        $data['notify']='4';
        $update  = DB::table('vehiclechallan')->where('lead_id', $request->lead_id)->update($data);
        if ($update) {
            return back()->with('successmessage','Reamaining amount paid successfully!');
        } else {
            return back()->with('errormessage','Something went wrong');

        }
    }
}
