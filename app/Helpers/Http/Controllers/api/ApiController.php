<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Delear;
use App\Models\Auction;
use App\Models\InspectDetail;
use App\Models\InspectedImage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Lead;
use App\Models\Delear as D;



class ApiController extends Controller
{


    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        // now check if the email is regstered or not
        $check =  Delear::where('email', $request->email)->first();
        if ($check) {
            $checkpassword = Hash::check($request->password, $check->password);
            if ($checkpassword) {
                $arr = array('id' => "$check->id", 'role' => $check->role ?? 'dealer', 'name' => $check->name, 'email' => $check->email);
                return response()->json(['code' => 200, 'message' => "Successfully Login", 'data' => $arr]);
                // session()->put('session_admin', $arr);
                // return redirect('/admin/request/create');
            } else {
                return response()->json(['code' => 403, 'message' => "Wrong Password"]);
            }
            // make paswd in hash
        } else {
            return response(['code' => 400, 'message' => 'Email not registered']);
        }
    }


    public function liveauctions(Request $request)
    {
        $auction = Auction::with(['lead' => function ($q) {
            return $q->where('status', 'Auction')->get();
        }])->where('start_date', date('Y-m-d'))->orderby('id', 'desc')->get();

        $new = [];

        if (!empty($auction)) {
            foreach ($auction as $value) {

                if (!empty($value->lead)) {

                    $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id')->first();
                    $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                        $query->where('title', 'like', '%Main%')
                             ->orwhere('title', 'like', '%Tyres%')
                            ->orWhere('title', 'like', '%Front%');
                    })->select('image')->limit('5')->get();

                    $lead['id']  = $value->lead->id ?? '';
                    $lead['brand'] = $value->lead->brand ?? '';
                    $lead['model'] = $value->lead->model ?? '';
                    $lead['colour'] = $value->lead->colour ?? '';
                    $lead['km_driven'] = $value->lead->km_driven ?? '';
                    $lead['city'] = $value->lead->city ?? '';
                    $lead['ownership'] = $value->lead->ownership ?? '';
                    $lead['engine_type'] = $value->lead->engine_type ?? '';
                    $lead['registration_in'] = $value->lead->registration_in ?? '';
                    $lead['transmission'] = $value->lead->transmission ?? '';
                    $lead['images'] = $images;
                    
                    $exist = Auction::where('id', $request->auction_id)->orderBy('id','desc')->select('*')->first();
                     

 $tz = 'Asia/Kolkata';   
   date_default_timezone_set($tz) ;
   array_push($new, array(
                        "id" => $value->id,
                        "fmv_amount" => $value->fmv_amount,
                        "auction_id" => $value->auction_id,
                        "highest_bid" => $exist->bid_amount ?? $value->ancheramount,
                        "lead_id" => $value->lead_id,
                        "ancherpercentage" => $value->ancherpercentage,
                        "ancheramount" => $value->ancheramount,
                        "start_date" => $value->start_date,
                        "start_time" => date('H:i:s' ,strtotime($value->start_time)),
                        "end_time" => date('H:i:s' ,strtotime($value->end_time)),


                        "step_price" => $value->step_price,
                        "created_at" => $value->created_at,
                        "updated_at" => $value->updated_at,
                        "lead" => $lead,
                        
                    ));
                }
            }
        }

        $data['auction'] = $new;
        $data['base_url'] = asset('uploads/inpectedImages/');

        return response(['code' => 200, 'data' => $data]);
    }






    public function auctiondetail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'auction_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        } else {
            
            $auction = Auction::where('id', $request->auction_id)->select('*')->first();
            
            $exist = DB::table('bid_amounts')->where('auction_id', $request->auction_id)->orderBy('id','desc')->select('*')->first();
            $tz = 'Asia/Kolkata';   
             date_default_timezone_set($tz);
            $data['id'] = $auction->id;
            $data['fmv_amount'] = $auction->fmv_amount;
            $data['auction_id'] = $auction->auction_id;
            $data['lead_id'] = $auction->lead_id;
            $data['ancherpercentage'] = $auction->ancherpercentage;
            $data['ancheramount'] = $auction->ancheramount;
            $data['start_date'] = $auction->start_date;
            $data['start_time']= date('H:i:s' ,strtotime($auction->start_time));
            $data['end_time'] =  date('H:i:s' ,strtotime($auction->end_time));


            $data['step_price'] = $auction->step_price;
            $data['created_at'] = $auction->created_at;
            $data['updated_at'] = $auction->updated_at;
            $data['highest_bid'] = $exist->auction_amount ?? $auction->ancherpercentage;
            
            return response(['code' => 200, 'message' => 'Successfully Found', 'data' => $data]);
        }
    }
    
    
    
    
    public function cardetail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lead_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        } else {
            
            $inspect = InspectDetail::where('lead_id', $request->lead_id)->select('*')->first();
            
            
            $parts = $bumper_types = $pillar_det = $dicky_boot = $quarter_panel_det = $running_border_det = $bonnet_types = $roof_subpart_det = $fender_det = $door_det = [];
            
            //bumper
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Front Bumper')->select('image')->get();
            array_push($bumper_types, array('name' => 'Front', 'status' => $inspect->bumper_front_status, 'condition' => $inspect->bumper_front_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Rear Bumper')->select('image')->get();
            array_push($bumper_types, array('name' => 'Rear', 'status' => $inspect->bumper_rear_status, 'condition' => $inspect->bumper_rear_condition, 'image' => $images));
            array_push($parts, array('name' => 'Bumper', 'types' => $bumper_types));
            $insdet = array('part' => $parts);
            
            
            //bonnet
            $images = [];
            array_push($bonnet_types, array('name' => 'Boonet Subpart', 'status' => $inspect->boonet_subpart_status, 'condition' => $inspect->boonet_subpart_condition, 'image' => $images));
            array_push($parts, array('name' => 'Bonnet', 'types' => $bonnet_types));
            $insdet = array('part' => $parts);
            
            
            // roof subpart
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Roof')->select('image')->get();
            array_push($roof_subpart_det, array('name' => 'Roof Subpart', 'status' => $inspect->roof_subpart_status, 'condition' => $inspect->roof_subpart_condition, 'image' => $images));
            array_push($parts, array('name' => 'Roof', 'types' => $roof_subpart_det));
            $insdet = array('part' => $parts);
            
            
            // fender
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS Fender')->select('image')->get();
            array_push($fender_det, array('name' => 'Fender LHS', 'status' => $inspect->fender_lhs_status, 'condition' => $inspect->fender_lhs_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS Fender')->select('image')->get();
            array_push($fender_det, array('name' => 'Fender RHS', 'status' => $inspect->fender_rhs_status, 'condition' => $inspect->fender_rhs_condition, 'image' => $images));
            array_push($parts, array('name' => 'Fender', 'types' => $fender_det));
            $insdet = array('part' => $parts);
            
            
            // door
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS  Front Door')->select('image')->get();
            array_push($door_det, array('name' => 'Door LHS Front', 'status' => $inspect->door_lhs_front_status, 'condition' => $inspect->door_lhs_front_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS Rear Door')->select('image')->get();
            array_push($door_det, array('name' => 'Door RHS Front', 'status' => $inspect->door_lhs_rear_status, 'condition' => $inspect->door_lhs_rear_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS Front Door')->select('image')->get();
            array_push($door_det, array('name' => 'Door LHS Rear', 'status' => $inspect->door_rhs_rear_status, 'condition' => $inspect->door_rhs_rear_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS Rear Door')->select('image')->get();
            array_push($door_det, array('name' => 'Door RHS Rear', 'status' => $inspect->door_rhs_front_status, 'condition' => $inspect->door_rhs_front_condition, 'image' => $images));
            array_push($parts, array('name' => 'Door', 'types' => $door_det));
            $insdet = array('part' => $parts);
            
            
            // pillars 
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS A Piller')->select('image')->get();
            array_push($pillar_det, array('name' => 'Pillar LHS A', 'status' => $inspect->pillar_lhs_a_status, 'condition' => $inspect->pillar_lhs_a_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS B Piller')->select('image')->get();
            array_push($pillar_det, array('name' => 'Pillar LHS B', 'status' => $inspect->pillar_lhs_b_status, 'condition' => $inspect->pillar_lhs_b_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS C Piller')->select('image')->get();
            array_push($pillar_det, array('name' => 'Pillar LHS C', 'status' => $inspect->pillar_lhs_c_status, 'condition' => $inspect->pillar_lhs_c_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS A Piller')->select('image')->get();
            array_push($pillar_det, array('name' => 'Pillar RHS A', 'status' => $inspect->pillar_rhs_a_status, 'condition' => $inspect->pillar_rhs_a_condition, 'image' => $images));
            $images = [];
            array_push($pillar_det, array('name' => 'Pillar RHS B', 'status' => $inspect->pillar_rhs_b_status, 'condition' => $inspect->pillar_rhs_b_condition, 'image' => $images));
            array_push($pillar_det, array('name' => 'Pillar RHS C', 'status' => $inspect->pillar_rhs_c_status, 'condition' => $inspect->pillar_rhs_c_condition, 'image' => $images));
            array_push($pillar_det, array('name' => 'Pillar RHS Rear', 'status' => $inspect->pillar_rhs_rear_status, 'condition' => $inspect->pillar_rhs_rear_condition, 'image' => $images));
            array_push($parts, array('name' => 'Pillars', 'types' => $pillar_det));
            $insdet = array('part' => $parts);
            
            
            // Running Border
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS  Running Border')->select('image')->get();
            array_push($running_border_det, array('name' => 'Running Border LHS', 'status' => $inspect->running_border_lhs_status, 'condition' => $inspect->running_border_lhs_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS  Running Border')->select('image')->get();
            array_push($running_border_det, array('name' => 'Running Border RHS', 'status' => $inspect->running_border_rhs_status, 'condition' => $inspect->running_border_rhs_condition, 'image' => $images));
            array_push($parts, array('name' => 'Running Border', 'types' => $running_border_det));
            $insdet = array('part' => $parts);
            
            
            // Quarter Panel
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS  Quarter Panel')->select('image')->get();
            array_push($quarter_panel_det, array('name' => 'Quarter Panel LHS', 'status' => $inspect->quarter_panel_lhs_status, 'condition' => $inspect->quarter_panel_lhs_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS  Quarter Panel')->select('image')->get();
            array_push($quarter_panel_det, array('name' => 'Quarter Panel RHS', 'status' => $inspect->quarter_panel_rhs_status, 'condition' => $inspect->quarter_panel_rhs_condition, 'image' => $images));
            array_push($parts, array('name' => 'Quarter Panel', 'types' => $quarter_panel_det));
            $insdet = array('part' => $parts);
            
            
            // Dicky Boot 
            $dicky_boot = [];
            $images = [];
            array_push($dicky_boot, array('status' => $inspect->dicky_boot_door_status, 'condition' => $inspect->dicky_boot_door_condition, 'image' => $images));
            array_push($parts, array('name' => 'Dicky Boot', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            // Boot Floor
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Boot Floor')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->boot_floor_status, 'condition' => $inspect->boot_floor_condition, 'image' => $images));
            array_push($parts, array('name' => 'Boot Floor', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            // Apron 
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'like', '%Appron%')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->apron_status, 'condition' => $inspect->apron_condition, 'image' => $images));
            array_push($parts, array('name' => 'Apron', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            // Firewall
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Firewall')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->firewall_status, 'condition' => $inspect->firewall_condition, 'image' => $images));
            array_push($parts, array('name' => 'Firewall', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            // Cowl Top
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Cowl Top')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->cowl_top_status, 'condition' => $inspect->cowl_top_condition, 'image' => $images));
            array_push($parts, array('name' => 'Cowl Top', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            // Lower Cross Member
            $dicky_boot = [];
            $images = [];
            array_push($dicky_boot, array('status' => $inspect->lower_cross_member_status, 'condition' => $inspect->lower_cross_member_condition, 'image' => $images));
            array_push($parts, array('name' => 'Lower Cross Member', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            // Upper Cross Member Bonnet
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Upper Cross Member')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->upper_cross_member_boonet_status, 'condition' => $inspect->upper_cross_member_boonet_condition, 'image' => $images));
            array_push($parts, array('name' => 'Upper Cross Member Bonnet', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            // Head Light Support
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Head Light Support')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->head_light_support_status, 'condition' => $inspect->head_light_support_condition, 'image' => $images));
            array_push($parts, array('name' => 'Head Light Support', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            // Radiator Support
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Radiator Support')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->radiator_support_status, 'condition' => $inspect->radiator_support_condition, 'image' => $images));
            array_push($parts, array('name' => 'Radiator Support', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            // Front Show
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Front Show')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->front_show_status, 'condition' => $inspect->front_show_condition, 'image' => $images));
            array_push($parts, array('name' => 'Front Show', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            // Windshield
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Windsheild Front')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Windshield Front', 'status' => $inspect->windshield_front_status, 'condition' => $inspect->windshield_front_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Windsheild Rear')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Windshield Rear', 'status' => $inspect->windshield_rear_status, 'condition' => $inspect->windshield_rear_condition, 'image' => $images));
            array_push($parts, array('name' => 'Windshield', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            // ORVM
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'like', '%ORVM%')->select('image')->get();
            array_push($dicky_boot, array('status' => $inspect->orvm_status, 'condition' => $inspect->orvm_condition, 'image' => $images));
            array_push($parts, array('name' => 'ORVM', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            // Upper Cross Member Bonnet
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS Headlight')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Light LHS Headlight', 'status' => $inspect->light_lhs_headlight_status, 'condition' => $inspect->light_lhs_headlight_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS Tailight')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Light LHS Taillight', 'status' => $inspect->light_lhs_taillight_stauts, 'condition' => $inspect->light_lhs_taillight_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS Headlight')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Light RHS Headlight', 'status' => $inspect->light_rhs_headlight_status, 'condition' => $inspect->light_rhs_headlight_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS Tailight')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Light RHS Taillight', 'status' => $inspect->light_rhs_taillight_stauts, 'condition' => $inspect->light_rhs_taillight_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS FOG')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Light LHS Foglight', 'status' => $inspect->light_lhs_fog_light_status, 'condition' => $inspect->light_lhs_fog_light_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS FOG')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Light RHS Foglight', 'status' => $inspect->light_rhs_fog_light_status, 'condition' => $inspect->light_rhs_fog_light_condition, 'image' => $images));
            array_push($parts, array('name' => 'Upper Cross Member Bonnet', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            $dicky_boot = [];
            $images = [];
            array_push($dicky_boot, array('status' => $inspect->alloy_wheel_status, 'condition' => $inspect->alloy_wheel_condition, 'image' => $images));
            array_push($parts, array('name' => 'Alloy Wheel', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            $dicky_boot = [];
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','LHS Front Tyre')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Tyre LHS Front', 'status' => $inspect->tyre_lhs_front_status, 'condition' => $inspect->tyre_lhs_front_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','RHS Front Tyre')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Tyre RHS Front', 'status' => $inspect->tyre_rhs_front_status, 'condition' => $inspect->tyre_rhs_front_condition, 'image' => $images));
            $images = [];
            array_push($dicky_boot, array('name' => 'Tyre LHS Rear', 'status' => $inspect->tyre_lhs_rear_status, 'condition' => $inspect->tyre_lhs_rear_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Tyre RHS Rear', 'status' => $inspect->tyre_rhs_rear_status, 'condition' => $inspect->tyre_rhs_rear_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Spare Tyre')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Tyre Spare', 'status' => $inspect->tyre_spare_status, 'condition' => $inspect->tyre_spare_condition, 'image' => $images));
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title','Grill Tyre')->select('image')->get();
            array_push($dicky_boot, array('name' => 'Tyre Grill', 'status' => $inspect->tyre_grill_status, 'condition' => $inspect->tyre_grill_condition, 'image' => $images));
            array_push($parts, array('name' => 'Tyres', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            
            $dicky_boot = [];
            $images = [];
            array_push($dicky_boot, array('name' => 'Steering Suspension Brakes Steering','status' => $inspect->steering_suspension_brakes_steering_status, 'condition' => $inspect->steering_suspension_brakes_steering_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Steering Suspension Brakes Suspension','status' => $inspect->steering_suspension_brakes_suspension_status, 'condition' => $inspect->steering_suspension_brakes_suspension_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Steering Suspension Brakes Braks','status' => $inspect->steering_suspension_brakes_braks_status, 'condition' => $inspect->steering_suspension_brakes_braks_conditionsteering_suspension_brakes_braks_condition, 'image' => $images));
            $insdet = array('part' => $parts);
            
            
            
            $dicky_boot = [];
            array_push($dicky_boot, array('name' => 'Air Conditioning AC Cooling','status' => $inspect->air_coditioning_ac_cooling_status, 'condition' => $inspect->air_coditioning_ac_cooling_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Air Conditioning Heater','status' => $inspect->air_coditioning_heater_status, 'condition' => $inspect->air_coditioning_heater_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Air Conditioning Climate Control','status' => $inspect->air_coditioning_climate_control_ac_status, 'condition' => $inspect->air_coditioning_climate_control_ac_condition, 'image' => $images));
            array_push($parts, array('name' => 'Air Conditioning', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            
            $dicky_boot = [];
            array_push($dicky_boot, array('name' => 'Electrical Interior no power window', 'status' => $inspect->electrical_interior_no_power_window_status, 'condition' => $inspect->electrical_interior_no_power_window_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior airbags', 'status' => $inspect->electrical_interior_airbags_status, 'condition' => $inspect->electrical_interior_airbags_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior power window', 'status' => $inspect->electrical_interior_power_window_status, 'condition' => $inspect->electrical_interior_power_window_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Exterior', 'status' => $inspect->electrical_interior_electrical_status, 'condition' => $inspect->electrical_interior_electrical_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Interior', 'status' => $inspect->electrical_interior_interior_status, 'condition' => $inspect->electrical_interior_interior_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Airbags', 'status' => $inspect->electrical_interior_airbags_feature_status, 'condition' => $inspect->electrical_interior_airbags_feature_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Music', 'status' => $inspect->electrical_interior_music_status, 'condition' => $inspect->electrical_interior_music_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Leather Seat', 'status' => $inspect->electrical_interior_leather_seat_status, 'condition' => $inspect->electrical_interior_leather_seat_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Fabric Seat', 'status' => $inspect->electrical_interior_fabric_seat_status, 'condition' => $inspect->electrical_interior_fabric_seat_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Sunroof', 'status' => $inspect->electrical_interior_sunroof_status, 'condition' => $inspect->electrical_interior_sunroof_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Steering mounter audio', 'status' => $inspect->electrical_interior_steering_mounted_audio_status, 'condition' => $inspect->electrical_interior_steering_mounted_audio_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior ABS', 'status' => $inspect->electrical_interior_abs_status, 'condition' => $inspect->electrical_interior_abs_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Rear Deforgger', 'status' => $inspect->electrical_interior_rear_deforgger_status, 'condition' => $inspect->electrical_interior_rear_deforgger_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Reverse Camera', 'status' => $inspect->electrical_interior_reverse_camera_status, 'condition' => $inspect->electrical_interior_reverse_camera_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical Interior Parking Sensor', 'status' => $inspect->electrical_interior_parking_sensor_status, 'condition' => $inspect->electrical_interior_parking_sensor_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission engine', 'status' => $inspect->electrical_transmission_engine_status, 'condition' => $inspect->electrical_transmission_engine_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission batter', 'status' => $inspect->electrical_transmission_batter_status, 'condition' => $inspect->electrical_transmission_batter_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission engine oil level', 'status' => $inspect->electrical_transmission_engine_oil_level_dipstik_status, 'condition' => $inspect->electrical_transmission_engine_oil_level_dipstik_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission engine oil', 'status' => $inspect->electrical_transmission_engine_oil_status, 'condition' => $inspect->electrical_transmission_engine_oil_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission transmission Coolant', 'status' => $inspect->electrical_transmission_coolant_status, 'condition' => $inspect->electrical_transmission_coolant_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission Engine mounting ', 'status' => $inspect->electrical_transmission_engine_mounting_status, 'condition' => $inspect->electrical_transmission_engine_mounting_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission engine sound', 'status' => $inspect->electrical_transmission_engine_sound_status, 'condition' => $inspect->electrical_transmission_engine_sound_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission Exhaust Smoke', 'status' => $inspect->electrical_transmission_exhaust_smoke_status, 'condition' => $inspect->electrical_transmission_exhaust_smoke_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission Engine Permissible', 'status' => $inspect->electrical_transmission_engine_permissible_status, 'condition' => $inspect->electrical_transmission_engine_permissible_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission Clutch', 'status' => $inspect->electrical_transmission_clutch_status, 'condition' => $inspect->electrical_transmission_clutch_condition, 'image' => $images));
            array_push($dicky_boot, array('name' => 'Electrical transmission GearShifting', 'status' => $inspect->electrical_transmission_gear_shifting_status, 'condition' => $inspect->electrical_transmission_gear_shifting_condition, 'image' => $images));
            array_push($parts, array('name' => 'Electrical', 'types' => $dicky_boot));
            $insdet = array('part' => $parts);
            
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->select('image', 'title')->limit(6)->get();
            $data['images'] = $images;
            $data['details'] = $insdet;
            return response(['code' => 200, 'message' => 'Successfully Found', 'data' => $data]);
        }
    }
    
    
    
    
    
    
    
    public function setbid(Request $request) {
        
        $validator = Validator::make($request->all(), [
            'dealer_id' => 'required',
            'auction_id' => 'required',
            'auction_amount' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        } else {
            
            date_default_timezone_set('Asia/Kolkata');
            $date = date('Y-m-d');
            $time = date('H:i');
            
            $auction_det = Auction::where('id',$request->auction_id)->first();
            
            if($date == $auction_det->start_date) {
                
                if(strtotime($time) >= strtotime($auction_det->start_time) && strtotime($time) <= strtotime($auction_det->end_time)) {
                
                    $exist = DB::table('bid_amounts')->where('auction_id',$request->auction_id)->orderBy('id','desc')->first();
                    
                    if(empty($exist)) {
                        if($request->auction_amount > $auction_det->ancheramount) {
                            
                            $savedata['dealer_id'] = $request->dealer_id;
                            $savedata['auction_id'] = $request->auction_id;
                            $savedata['auction_amount'] = $request->auction_amount;
                            
                            DB::table('bid_amounts')->insert($savedata);
                            
                            return response(['code' => 200, 'message' => 'Bid Placed']); 
                            
                        }else{
                            return response(['code' => 400, 'message' => 'Amount should be greater than highest bid']); 
                        }
                        
                    }else{
                        
                        if($request->auction_amount > $exist->auction_amount) {
                            
                            $mybidexist = DB::table('bid_amounts')->where('auction_id',$request->auction_id)->where('dealer_id',$request->dealer_id)->orderBy('id','desc')->count();
                            
                            if($mybidexist <= 10) {
                                
                                $savedata['dealer_id'] = $request->dealer_id;
                                $savedata['auction_id'] = $request->auction_id;
                                $savedata['auction_amount'] = $request->auction_amount;
                                
                                DB::table('bid_amounts')->insert($savedata);
                                
                                return response(['code' => 200, 'message' => 'Bid Placed']); 
                                
                            }else{
                                return response(['code' => 400, 'message' => 'Limit Crossed']); 
                            }
                        }else{
                            return response(['code' => 400, 'message' => 'Amount should be greater than highest bid ']); 
                        }
                    }
                    
                }else{
                    return response(['code' => 400, 'message' => 'Auction expired']); 
                }
            }else{
                return response(['code' => 400, 'message' => 'Auction expired']);
            }
        }
    }
    
    
    
    
    
    
    
    public function carimages(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'lead_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        } else {
            
            $inspect = InspectDetail::where('lead_id', $request->lead_id)->select('*')->first();
            $images = InspectedImage::where('inspect_detail_id', $inspect->id)->select('image', 'title')->get();
            
            $data['images'] = $images;
            
            return response(['code' => 200, 'message' => 'Successfully Found', 'data' => $data]);
        }
    }






    public function dealerProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dealer_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        } else {
            $dealer =  D::where('id', $request->dealer_id)->first();
            if (!empty($dealer)) {
                $data['id'] = $dealer->id ?? '';
                $data['dealer_code'] = $dealer->dealer_code ?? '';
                $data['name'] = $dealer->name ?? '';
                $data['son'] = $dealer->son ?? '';
                $data['email'] = $dealer->email ?? '';
                $data['dob'] = $dealer->dob ?? '';
                $data['permanent_address'] = $dealer->permanent_address ?? '';
                $data['permanent_pincode'] = $dealer->permanent_pincode ?? '';
                $data['present_address'] = $dealer->present_address ?? '';
                $data['present_pincode'] = $dealer->present_pincode ?? '';
                $data['contact'] = $dealer->contact ?? '';
                $data['aleternate_mobile'] = $dealer->aleternate_mobile ?? '';
                $data['pancard'] = $dealer->pancard ?? '';
                $data['adharcard'] = $dealer->adharcard ?? '';
                $data['name_of_dealership'] = $dealer->name_of_dealership ?? '';
                $data['dealership_type'] = $dealer->dealership_type ?? '';
                $data['dealership_address'] = $dealer->dealership_address ?? '';
                $data['dealership_city'] = $dealer->dealership_city ?? '';
                $data['dealership_state'] = $dealer->dealership_state ?? '';
                $data['dealership_pincode'] = $dealer->dealership_pincode ?? '';
                $data['dealership_pan'] = $dealer->dealership_pan ?? '';
                $data['account_no'] = $dealer->account_no ?? '';
                $data['bank_name'] = $dealer->bank_name ?? '';
                $data['bank_branch_address'] = $dealer->bank_branch_address ?? '';
                $data['ifsc_code'] = $dealer->ifsc_code ?? '';
                $data['nature_of_account'] = $dealer->nature_of_account ?? '';
                $data['status'] = $dealer->status ?? '';

                return response()->json(['code' => 200, 'data' => $data]);
            } else {
                return response()->json(['code' => 400, 'data' > '']);
            }
        }
    }
    
    
    
    
    


    public static function updatepassword(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'user_id' => 'required',
            'current_password' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $currentpassword = DB::table('delears')->where('id', $request->user_id)->first();
            if (!empty($currentpassword)) {


                if (Hash::check($request->post('current_password'), $currentpassword->password)) {

                    if ($request->new_password == $request->confirm_password) {

                        $savedata['password'] = Hash::make($request->new_password);
                        $query = DB::table('delears')->where('id', $request->user_id)->update($savedata);

                        if ($query) {
                            return response()->json(['code' => 200, 'message' => 'Password Changed Successfully']);
                        } else {
                            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                        }
                    } else {
                        return response()->json(['code' => 400, 'message' => 'Password & Confirm Password must be same']);
                    }
                } else {

                    return response()->json(['code' => 400, 'message' => 'Current password wrong']);
                }
            } else {
                return response()->json(['code' => 400, 'message' => 'No dealer found']);
            }
        }
    }
}
