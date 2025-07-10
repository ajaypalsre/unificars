<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Assign_lead;
use App\Models\inspection;
use App\Models\UsersSecond;
use App\Models\User;
use App\Models\Lead;
use App\Models\FurtherAssigned;
use App\Models\InspectDetail;
use App\Models\InspectedImage;
use App\Models\LeadAssignToQc;
use App\Models\Supervision;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Image;
use App\Models\CurrentLoginAddress;

use  App\Http\Traits\DataTrait;

use GuzzleHttp;
use Illuminate\Support\Facades\DB;
use App\Models\AssignLeadToCJ;
use App\Models\BookInspection;
use Illuminate\Support\Str;

class InspectionController extends Controller
{
    use DataTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)

    {
        // return $request->condition;
        if ($request->condition == 'all') {
            $data['appointments'] =   AssignLeadToCJ::with('Lead')->where('cj_id', getlogindetail('id'))->orderby('id', 'desc')->get();
        } else {
            $data['appointments'] = AssignLeadToCJ::with('Lead')->where('cj_id', getlogindetail('id'))->where('status', $request->condition)->orderBy('id', 'desc')->get();
        }
        // return $data;

        return view('admin.inspection.list', $data);
    }

    public function cjrejcted(Request $request)

    {
           $data['appointments'] =DB::table('inspect_details')->join('leads','leads.id','inspect_details.lead_id')->where('inspect_by',getlogindetail('id'))->select('leads.*','inspect_details.id as reportid','inspect_details.rejectreason')->where('accept_or_reject',2)->get();
        // return $request->condition;
        // if ($request->condition == 'all') {
        //     $data['appointments'] =   AssignLeadToCJ::with('Lead')->where('cj_id', getlogindetail('id'))->orderby('id', 'desc')->get();
        // } else {
        //     $data['appointments'] = AssignLeadToCJ::with('Lead')->where('cj_id', getlogindetail('id'))->where('status', $request->condition)->orderBy('id', 'desc')->get();
        // }

        return view('admin.inspection.rejectlist', $data);
    }


    public function showImage(Request $request)
    {
        if($request->imagename =='Head Light Support'){
            $data['images'] =  InspectedImage::where('inspect_detail_id', $request->post('reportId'))->where(function ($query) use( $request) {
                $query->where('title', 'like', '%' . $request->post('imagename') . '%')
                ->orwhere('title', 'like', '%Headlight Support%');
            })->get();
        }else{
            $data['images'] =  InspectedImage::where('inspect_detail_id', $request->post('reportId'))
            ->where('title', 'like', '%' . $request->post('imagename') . '%')
            ->get();
        }
       
        return view('admin.inspection.viewimages', $data);
    }

    public function inspectionreview(Request $request)
    {
        $request->validate([
            '*' => 'required',
        ]);
        /* first update the status
            then insert the details
        */
        if (InspectDetail::insert(array_merge($request->except('_token', '_method'), ['created_at' => now()]))) {
            AssignLeadToCJ::where('lead_id', $request->lead_id)->update(['status' => 'completed']);

            Lead::where('id', $request->lead_id)->update(['status' => 'inspected']);

            return response()->json(['code' => 200, 'message' => 'Inspection Detail Added']);
        } else {
            return response()->json(['code' => 300, 'message' => 'Something went wrong']);
        }
    }




    public function inspectionreview2(Request $request)
    {

        // first get the form validation type then perform validation according to it
        if ($request->post('formvalidation') == 'bumper') {
            $validate = Validator::make($request->all(), [
                'bumper_front_status' => 'required',
                // 'bumper_front_condition' => 'required',
                'bumper_rear_status' => 'required',
                // 'bumper_rear_condition' => 'required',
                // 'front_bumper' => 'required',
                // 'rear_bumper' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                if ($request->bumper_front_status   == 'notok') {

                    $validate = Validator::make($request->all(), [
                        'bumper_front_condition' => 'required',
                        'front_bumper' => 'required',
                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_bumper', 'rear_bumper');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        if ($request->has('front_bumper')) {
                            $this->imageUpload($data, 'Front Bumper', 'front_bumper');
                        }
                        if ($request->has('rear_bumper')) {
                            $this->imageUpload($data, 'Rear Bumper', 'rear_bumper');
                        }
                        // $this->imageUpload($data, 'Front Bumper', 'front_bumper');
                        // $this->imageUpload($data, 'Rear Bumper', 'rear_bumper');
                    }
                }
                if ($request->bumper_front_status   == 'ok') {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_bumper', 'rear_bumper');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
                if ($request->bumper_rear_status   == 'ok') {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_bumper', 'rear_bumper');

                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }

                if ($request->bumper_rear_status   == 'notok') {


                    $validate = Validator::make($request->all(), [
                        'bumper_rear_condition' => 'required',
                        'rear_bumper' => 'required',
                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_bumper', 'rear_bumper');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        // $this->imageUpload($data, 'Front Bumper', 'front_bumper');

                        if ($request->has('front_bumper')) {
                            $this->imageUpload($data, 'Front Bumper', 'front_bumper');
                        }
                        if ($request->has('rear_bumper')) {
                            $this->imageUpload($data, 'Rear Bumper', 'rear_bumper');
                        }
                    }
                }


                // else{
                //     $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_bumper', 'rear_bumper');
                //     $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);




                // }








            }
        }




        if ($request->post('formvalidation') == 'bonnethood') {
            $validate = Validator::make($request->all(), [
                'boonet_subpart_status' => 'required',
                // 'boonet_subpart_condition' => 'required',
                // 'bonnet_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {

                if ($request->boonet_subpart_status == 'notok') {
                    $validate = Validator::make($request->all(), [
                        'boonet_subpart_condition' => 'required',
                        'bonnet_image' => 'required',
                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'bonnet_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Bonnet Hood', 'bonnet_image');
                    }


                    // 

                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'bonnet_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }







                // $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'bonnet_image');
                // $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                // $this->imageUpload($data, 'Bonnet Hood', 'bonnet_image');
            }
        }


        if ($request->post('formvalidation') == 'roof') {
            $validate = Validator::make($request->all(), [
                'roof_subpart_status' => 'required',
                // 'roof_subpart_condition' => 'required',
                // 'roof_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {


                if ($request->roof_subpart_status == 'notok') {
                    $validate = Validator::make($request->all(), [
                        'roof_subpart_status' => 'required',
                        'roof_subpart_condition' => 'required',
                        'roof_image' => 'required',
                    ]);
                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'roof_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Roof', 'roof_image');
                    }
                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'roof_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
            }
        }



        // fender
        if ($request->post('formvalidation') == 'fender') {
            $validate = Validator::make($request->all(), [
                'fender_lhs_status' => 'required',
                'fender_rhs_status' => 'required',
                // 'fender_lhs_condition' => 'required',
                // 'fender_rhs_condition' => 'required',
                // 'lhs_fender_image' => 'required',
                // 'rhs_fender_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {

                if ($request->fender_lhs_status == 'notok') {
                    $validate = Validator::make($request->all(), [
                        'fender_lhs_condition' => 'required',
                        'lhs_fender_image' => 'required',
                        // 'rhs_fender_image' => 'required',
                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_fender_image', 'rhs_fender_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        if ($request->has('lhs_fender_image')) {
                            $this->imageUpload($data, 'LHS Fender', 'lhs_fender_image');
                        }
                        if ($request->has('rhs_fender_image')) {
                            $this->imageUpload($data, 'RHS Fender', 'rhs_fender_image');
                        }
                    }
                }
                if ($request->fender_lhs_status == 'ok') {

                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_fender_image', 'rhs_fender_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
                if ($request->fender_rhs_status == 'notok') {
                    $validate = Validator::make($request->all(), [
                        'fender_rhs_condition' => 'required',
                        'rhs_fender_image' => 'required',
                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_fender_image', 'rhs_fender_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        if ($request->has('lhs_fender_image')) {
                            $this->imageUpload($data, 'LHS Fender', 'lhs_fender_image');
                        }
                        if ($request->has('rhs_fender_image')) {
                            $this->imageUpload($data, 'RHS Fender', 'rhs_fender_image');
                        }
                    }
                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_fender_image', 'rhs_fender_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
            }
        }

        // door
        if ($request->post('formvalidation') == 'door') {
            $validate = Validator::make($request->all(), [
                'door_lhs_front_status' => 'required',
                'door_lhs_front_condition' => 'required',
                'door_lhs_rear_status' => 'required',
                'door_lhs_rear_condition' => 'required',
                'door_rhs_front_status' => 'required',
                'door_rhs_front_condition' => 'required',
                'door_rhs_rear_status' => 'required',
                'door_rhs_rear_condition' => 'required',
                'lhs_front_image' => 'required',
                'lhs_rear_image' => 'required',
                'rhs_front_image' => 'required',
                'rhs_rear_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_front_image', 'rhs_front_image', 'rhs_rear_image', 'lhs_rear_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'LHS  Front Door', 'lhs_front_image');
                $this->imageUpload($data, 'LHS Rear Door', 'lhs_rear_image');
                $this->imageUpload($data, 'RHS Front Door', 'rhs_front_image');
                $this->imageUpload($data, 'RHS Rear Door', 'rhs_rear_image');
            }
        }
        // quarter-panel
        if ($request->post('formvalidation') == 'quarter-panel') {
            $validate = Validator::make($request->all(), [
                'quarter_panel_rhs_status' => 'required',
                'quarter_panel_lhs_status' => 'required',
                // 'quarter_panel_rhs_condition' => 'required',
                // 'quarter_panel_lhs_condition' => 'required',
                // 'rhs_quarter_panel_image' => 'required',
                // 'lhs_quarter_panel_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {


                if ($request->quarter_panel_lhs_status == 'notok') {
                }




                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'rhs_quarter_panel_image', 'lhs_quarter_panel_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'RHS  Quarter Panel', 'rhs_quarter_panel_image');
                $this->imageUpload($data, 'LHS  Quarter Panel', 'lhs_quarter_panel_image');
            }
        }

        // piller
        if ($request->post('formvalidation') == 'pillar') {
            $validate = Validator::make($request->all(), [
                'pillar_lhs_a_condition' => 'required',
                'pillar_lhs_a_status' => 'required',
                'pillar_lhs_b_status' => 'required',
                'pillar_lhs_b_condition' => 'required',
                'pillar_lhs_c_status' => 'required',
                'pillar_lhs_c_condition' => 'required',
                'pillar_rhs_a_status' => 'required',
                'pillar_rhs_a_condition' => 'required',
                'pillar_rhs_b_status' => 'required',
                'pillar_rhs_b_condition' => 'required',
                'pillar_rhs_c_status' => 'required',
                'pillar_rhs_c_condition' => 'required',
                'lhs_a_piller_image' => 'required',
                'lhs_b_piller_image' => 'required',
                'lhs_c_piller_image' => 'required',
                'rhs_a_piller_image' => 'required',
                'rhs_b_piller_image' => 'required',
                'rhs_c_piller_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_a_piller_image', 'lhs_b_piller_image', 'lhs_c_piller_image', 'rhs_a_piller_image', 'rhs_b_piller_image', 'rhs_c_piller_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'LHS A Pillar', 'lhs_a_piller_image');
                $this->imageUpload($data, 'LHS B Pillar', 'lhs_b_piller_image');
                $this->imageUpload($data, 'LHS C Pillar', 'lhs_c_piller_image');
                $this->imageUpload($data, 'RHS A Pillar', 'rhs_a_piller_image');
                $this->imageUpload($data, 'RHS B Pillar', 'rhs_b_piller_image');
                $this->imageUpload($data, 'RHS C Pillar', 'rhs_c_piller_image');
            }
        }



        // running-border
        if ($request->post('formvalidation') == 'running-border') {
            $validate = Validator::make($request->all(), [
                'running_border_rhs_status' => 'required',
                'running_border_rhs_condition' => 'required',
                'running_border_lhs_status' => 'required',
                'running_border_lhs_condition' => 'required',
                'lhs_running_border_image' => 'required',
                'rhs_running_border_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_running_border_image', 'rhs_running_border_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'RHS  Running Border', 'rhs_running_border_image');
                $this->imageUpload($data, 'LHS  Running Border', 'lhs_running_border_image');
            }
        }
        // dicky-door-boot-door
        if ($request->post('formvalidation') == 'dicky-door-boot-door') {
            $validate = Validator::make($request->all(), [
                'dicky_boot_door_status' => 'required',
                'dicky_boot_door_condition' => 'required',
                'dicky_door_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'dicky_door_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'Dicky Door', 'dicky_door_image');
            }
        }
        // boot-floor
        if ($request->post('formvalidation') == 'boot-floor') {
            $validate = Validator::make($request->all(), [
                'boot_floor_status' => 'required',
                'boot_floor_condition' => 'required',
                'boot_floor_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'boot_floor_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'Boot Floor', 'boot_floor_image');
            }
        }

        // apron

        if ($request->post('formvalidation') == 'apron') {
            $validate = Validator::make($request->all(), [
                'lhs_appron_status' => 'required',
                'lhs_appron_condition' => 'required',
                'rhs_appron_status' => 'required',
                'rhs_appron_condition' => 'required',
                'lhs_appron_leg_status' => 'required',
                'lhs_appron_leg_condition' => 'required',
                'rhs_appron_leg_status' => 'required',
                'rhs_appron_leg_condition' => 'required',
                'lhs_apron_image' => 'required',
                'rhs_apron_image' => 'required',
                'lhs_apron_leg_image' => 'required',
                'rhs_apron_leg_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_apron_image', 'rhs_apron_image', 'lhs_apron_leg_image', 'rhs_apron_leg_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'LHS Appron', 'lhs_apron_image');
                $this->imageUpload($data, 'RHS Appron', 'rhs_apron_image');
                $this->imageUpload($data, 'LHS Appron Leg', 'lhs_apron_leg_image');
                $this->imageUpload($data, 'RHS Appron Leg', 'rhs_apron_leg_image');
            }
        }

        // firewall
        if ($request->post('formvalidation') == 'firewall') {
            $validate = Validator::make($request->all(), [
                'firewall_status' => 'required',
                'firewall_condition' => 'required',
                'firewall_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'firewall_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'Firewall', 'firewall_image');
            }
        }
        // cowl top
        if ($request->post('formvalidation') == 'cowl-top') {
            $validate = Validator::make($request->all(), [
                'cowl_top_status' => 'required',
                // 'cowl_top_condition' => 'required',
                // 'cowl_top_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {

                if ($request->cowl_top_status == 'notok') {

                    $validate = Validator::make($request->all(), [
                        'cowl_top_condition' => 'required',
                        'cowl_top_image' => 'required',

                    ]);
                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {



                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'cowl_top_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Cowl Top', 'cowl_top_image');
                    }
                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', '   ');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }



                // $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'cowl_top_image');
                // $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                // $this->imageUpload($data, 'Cowl Top', 'cowl_top_image');
            }
        }
        // lower-cross-member
        if ($request->post('formvalidation') == 'lower-cross-member') {
            $validate = Validator::make($request->all(), [
                'lower_cross_member_status' => 'required',
                // 'lower_cross_member_condition' => 'required',
                // 'lower_cross_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {

                if ($request->lower_cross_member_status == 'notok') {

                    $validate = Validator::make($request->all(), [
                        'lower_cross_member_status' => 'required',
                        'lower_cross_member_condition' => 'required',
                        'lower_cross_image' => 'required',

                    ]);
                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {
                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lower_cross_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Lower Cross Member', 'lower_cross_image');
                    }
                } else {

                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lower_cross_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
            }
        }

        // upper-cross-member
        if ($request->post('formvalidation') == 'upper-cross-memberbonnet-patti') {
            $validate = Validator::make($request->all(), [
                'upper_cross_member_boonet_status' => 'required',
                // 'upper_cross_member_boonet_condition' => 'required',
                // 'upper_cross_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {


                if ($request->upper_cross_member_boonet_status == 'notok') {
                    $validate = Validator::make($request->all(), [
                        'upper_cross_member_boonet_status' => 'required',
                        'upper_cross_member_boonet_condition' => 'required',
                        'upper_cross_image' => 'required',

                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'upper_cross_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Upper Cross Member', 'upper_cross_image');
                    }
                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'upper_cross_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
            }
        }
        // head-light-support
        if ($request->post('formvalidation') == 'head-light-support') {
            $validate = Validator::make($request->all(), [
                'head_light_support_status' => 'required',
                // 'head_light_support_condition' => 'required',
                // 'head_light_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {

                if ($request->head_light_support_status == 'notok') {
                    $validate = Validator::make($request->all(), [
                        'head_light_support_status' => 'required',
                        'head_light_support_condition' => 'required',
                        'head_light_image' => 'required',

                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'head_light_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Head Light Support', 'head_light_image');
                    }
                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'head_light_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
            }
        }
        // radiator-support
        if ($request->post('formvalidation') == 'radiator-support') {
            $validate = Validator::make($request->all(), [
                'radiator_support_status' => 'required',
                // 'radiator_support_condition' => 'required',
                // 'radiator_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {

                if ($request->radiator_support_status == 'notok') {

                    $validate = Validator::make($request->all(), [
                        'radiator_support_status' => 'required',
                        'radiator_support_condition' => 'required',
                        'radiator_image' => 'required',

                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {
                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'radiator_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Radiator Support', 'radiator_image');
                    }
                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'radiator_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                }
            }
        }

        // front-show
        if ($request->post('formvalidation') == 'front-show') {
            $validate = Validator::make($request->all(), [
                'front_show_status' => 'required',
                // 'front_show_condition' => 'required',
                // 'front_show_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {

                if ($request->front_show_status == 'notok' ) {
                    $validate = Validator::make($request->all(), [
                        'front_show_status' => 'required',
                        'front_show_condition' => 'required',
                        'front_show_image' => 'required',

                    ]);

                    if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                    } else {

                        $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_show_image');
                        $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                        $this->imageUpload($data, 'Front Show', 'front_show_image');
                    }
                } else {
                    $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_show_image');
                    $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                    $this->imageUpload($data, 'Front Show', 'front_show_image');
                }
                // $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'front_show_image');
                // $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                // $this->imageUpload($data, 'Front Show', 'front_show_image');
            }
        }
        // windsheild
        if ($request->post('formvalidation') == 'windshield') {
            $validate = Validator::make($request->all(), [
                'windshield_front_status' => 'required',
                'windshield_front_condition' => 'required',
                'windshield_rear_status' => 'required',
                'windshield_rear_condition' => 'required',
                'wiper_front_status' => 'required',
                'wiper_front_condition' => 'required',
                'wiper_rear_status' => 'required',
                'wiper_rear_condition' => 'required',
                'windhseild_rear_image' => 'required',
                'windhseild_front_image' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'windhseild_front_image', 'windhseild_rear_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'Windsheild Rear', 'windhseild_rear_image');
                $this->imageUpload($data, 'Windsheild Front', 'windhseild_front_image');
            }
        }


        // orvm_status
        if ($request->post('formvalidation') == 'orvm-manual-electrical') {
            $validate = Validator::make($request->all(), [
                'orvm_lhs_status' => 'required',
                'orvm_lhs_condition' => 'required',
                'orvm_rhs_condition' => 'required',
                'orvm_rhs_status' => 'required',



            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_orvm_image', 'rhs_orvm_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'LHS ORVM', 'lhs_orvm_image');
                $this->imageUpload($data, 'RHS ORVM', 'rhs_orvm_image');
            }
        }
        // light
        if ($request->post('formvalidation') == 'light') {
            $validate = Validator::make($request->all(), [
                'light_lhs_headlight_status' => 'required',
                'light_lhs_headlight_condition' => 'required',
                'light_lhs_taillight_stauts' => 'required',
                'light_lhs_taillight_condition' => 'required',
                'light_rhs_headlight_status' => 'required',
                'light_rhs_headlight_condition' => 'required',
                'light_rhs_taillight_stauts' => 'required',
                'light_rhs_taillight_condition' => 'required',
                'light_lhs_fog_light_status' => 'required',
                'light_lhs_fog_light_condition' => 'required',
                'light_rhs_fog_light_status' => 'required',
                'light_rhs_fog_light_condition' => 'required',
                'lhs_headlight_image' => 'required',
                'lhs_tailight_image' => 'required',
                'rhs_headlight_image' => 'required',
                'rhs_tailight_image' => 'required',
                'lhs_fog_image' => 'required',
                'rhs_fog_image' => 'required',


            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_headlight_image', 'lhs_tailight_image', 'rhs_headlight_image', 'rhs_tailight_image', 'lhs_fog_image', 'rhs_fog_image');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'LHS Headlight', 'lhs_headlight_image');
                $this->imageUpload($data, 'LHS Tailight', 'lhs_tailight_image');
                $this->imageUpload($data, 'RHS Headlight', 'rhs_headlight_image');
                $this->imageUpload($data, 'RHS Tailight', 'rhs_tailight_image');
                $this->imageUpload($data, 'LHS FOG', 'lhs_fog_image');
                $this->imageUpload($data, 'RHS FOG', 'rhs_fog_image');
            }
        }
        // alloy-wheel
        if ($request->post('formvalidation') == 'alloy-wheel') {
            $validate = Validator::make($request->all(), [
                'alloy_wheel_status' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
            }
        }
        // tyres
        if ($request->post('formvalidation') == 'tyres') {
            $validate = Validator::make($request->all(), [
                'tyre_lhs_front_status' => 'required',
                'tyre_lhs_front_condition' => 'required',
                'tyre_rhs_front_status' => 'required',
                'tyre_rhs_front_condition' => 'required',
                'tyre_lhs_rear_status' => 'required',
                'tyre_lhs_rear_condition' => 'required',
                'tyre_rhs_rear_status' => 'required',
                'tyre_rhs_rear_condition' => 'required',
                'tyre_rhs_rear_condition' => 'required',
                'tyre_spare_status' => 'required',
                'tyre_spare_condition' => 'required',
                'tyre_grill_status' => 'required',
                'tyre_grill_condition' => 'required',
                'lhs_front_tyre_image' => 'required',
                'rhs_front_tyre_image' => 'required',
                'lhs_rear_tyre_image' => 'required',
                'rhs_rear_tyre_image' => 'required',
                'spare_tyre_image' => 'required',
                'grill_image' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array(
                    '_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'lhs_front_tyre_image', 'rhs_front_tyre_image', 'lhs_rear_tyre_image', 'rhs_rear_tyre_image', 'spare_tyre_image', 'grill_image'
                );
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'LHS Front Tyre', 'lhs_front_tyre_image');
                $this->imageUpload($data, 'RHS Front Tyre', 'rhs_front_tyre_image');
                $this->imageUpload($data, 'LHS Rear Tyre', 'lhs_rear_tyre_image');
                $this->imageUpload($data, 'RHS Rear Tyre', 'rhs_rear_tyre_image');
                $this->imageUpload($data, 'Spare Tyre', 'spare_tyre_image');
                $this->imageUpload($data, 'Grill ', 'grill_image');
            }
        }
        // electricals-interior

        if ($request->post('formvalidation') == 'electricals-interior') {
            $validate = Validator::make($request->all(), [
                'electrical_interior_no_power_window_status' => 'required',
                'electrical_interior_no_power_window_condition' => 'required',
                'electrical_interior_airbags_status' => 'required',
                'electrical_interior_airbags_condition' => 'required',
                'electrical_interior_electrical_status' => 'required',
                'electrical_interior_interior_status' => 'required',
                'electrical_interior_airbags_feature_status' => 'required',
                'electrical_interior_airbags_feature_condition' => 'required',
                'electrical_interior_music_status' => 'required',
                'electrical_interior_music_condition' => 'required',
                'electrical_interior_leather_seat_status' => 'required',
                'electrical_interior_interior_status' => 'required',
                'electrical_interior_interior_condition' => 'required',
                'electrical_interior_electrical_status' => 'required',
                'electrical_interior_leather_seat_condition' => 'required',
                'electrical_interior_fabric_seat_status' => 'required',
                'electrical_interior_fabric_seat_condition' => 'required',
                'electrical_interior_sunroof_status' => 'required',
                'electrical_interior_sunroof_condition' => 'required',
                'electrical_interior_steering_mounted_audio_status' => 'required',
                'electrical_interior_steering_mounted_audio_condition' => 'required',
                'electrical_interior_abs_status' => 'required',
                'electrical_interior_abs_condition' => 'required',
                'electrical_interior_rear_deforgger_status' => 'required',
                'electrical_interior_rear_deforgger_condition' => 'required',
                'electrical_interior_reverse_camera_status' => 'required',
                'electrical_interior_reverse_camera_condition' => 'required',
                'electrical_interior_parking_sensor_status' => 'required',
                'electrical_interior_parking_sensor_condition' => 'required',
                'odometer_image' => 'required',
                'interior_back_seat' => 'required',
                'interior_right' => 'required',
                'interior_rear_right' => 'required',
                // 'interior' => 'required',
                'tpms_light' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'odometer_image', 'interior_back_seat', 'interior_right', 'interior_rear_right', 'interior');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'Odometer', 'odometer_image');
                $this->imageUpload($data, 'Interior Back Seat', 'interior_back_seat');
                $this->imageUpload($data, 'Interior From Right', 'interior_right');
                $this->imageUpload($data, 'Interior From Rear Right', 'interior_rear_right');
                // $this->imageUpload($data, 'Interior', 'interior');
            }
        }
        // engine-transmission

        if ($request->post('formvalidation') == 'engine-transmission') {
            $validate = Validator::make($request->all(), [
                'electrical_transmission_engine_status' => 'required',
                'electrical_transmission_engine_condition' => 'required',
                'electrical_transmission_batter_status' => 'required',
                'electrical_transmission_batter_condition' => 'required',
                'electrical_transmission_engine_oil_level_dipstik_status' => 'required',
                'electrical_transmission_engine_oil_level_dipstik_condition' => 'required',
                'electrical_transmission_engine_oil_status' => 'required',
                'electrical_transmission_engine_oil_condition' => 'required',
                'electrical_transmission_coolant_status' => 'required',
                'electrical_transmission_coolant_condition' => 'required',
                'raditor_status' => 'required',
                'raditor_condition' => 'required',
                'raditor_fan_status' => 'required',
                'electrical_transmission_coolant_condition' => 'required',
                'electrical_transmission_engine_mounting_status' => 'required',
                'electrical_transmission_engine_mounting_condition' => 'required',
                'electrical_transmission_engine_sound_status' => 'required',
                'electrical_transmission_engine_sound_condition' => 'required',
                'electrical_transmission_exhaust_smoke_status' => 'required',
                'electrical_transmission_exhaust_smoke_condition' => 'required',
                'electrical_transmission_engine_permissible_status' => 'required',
                'electrical_transmission_engine_permissible_condition' => 'required',
                'electrical_transmission_clutch_status' => 'required',
                'electrical_transmission_clutch_condition' => 'required',
                'electrical_transmission_gear_shifting_status' => 'required',
                'electrical_transmission_gear_shifting_condition' => 'required',


            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'engine_video');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'Odometer', 'odometer_image');
            }
        }
        if ($request->post('formvalidation') == 'engine-video') {
            $validate = Validator::make($request->all(), [
                'engine_video' => 'required',


            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'engine_video');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                $this->imageUpload($data, 'Engine Video', 'engine_video');
            }
        }

        // steeringsuspension-brakes
        if ($request->post('formvalidation') == 'steeringsuspension-brakes') {
            $validate = Validator::make($request->all(), [
                'steering_suspension_brakes_steering_status' => 'required',
                'steering_suspension_brakes_steering_condition' => 'required',
                'steering_suspension_brakes_suspension_status' => 'required',
                'steering_suspension_brakes_suspension_condition' => 'required',
                'steering_suspension_brakes_braks_status' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
            }
        }
        // air-conditioning
        if ($request->post('formvalidation') == 'air-conditioning') {
            $validate = Validator::make($request->all(), [
                'air_coditioning_ac_cooling_status' => 'required',
                'air_coditioning_ac_cooling_condition' => 'required',
                'air_coditioning_heater_status' => 'required',
                'air_coditioning_heater_condition' => 'required',
                'air_coditioning_climate_control_ac_status' => 'required',
                'air_coditioning_climate_control_ac_condition' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
            }
        }
        // car-document
        if ($request->post('formvalidation') == 'car-document') {
            $validate = Validator::make($request->all(), [
                'rc_availibility' => 'required',
                'mismatched_in_rc' => 'required',
                'rto_noc_issued' => 'required',
                'insaurance_availibility' => 'required',
                'insaurance_availibility_condition' => 'required',
                'hyphothication' => 'required',
                'loan_status' => 'required',
                'insaurance_validity' => 'required',
                'insaurance_availibility_condition' => 'required',
            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'rc_image', 'rto_noc_issued_image', 'insaurance_image', 'loan_closed');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);

                $currenllocation = CurrentLoginAddress::where('lead_id', $request->lead_id)->whereDate('created_at', date('Y-m-d'))->whereNull('end_time')->orderby('id', 'desc')->first();

                if (!empty($currenllocation)) {
                    $newtimestamp = strtotime('+3 minutes', strtotime(date('h:i')));
                    $endtime =  date('h:i:s a', $newtimestamp);

                    CurrentLoginAddress::where('id', $currenllocation->id)->update(['end_time' =>   $endtime]);
                }



                if (!empty($_FILES['rc_image'])) {
                    $this->imageUpload($data, 'RC Image', 'rc_image');
                }
                if (!empty($_FILES['rto_noc_issued_image'])) {
                    $this->imageUpload($data, 'RTO NOC', 'rto_noc_issued_image');
                }
                if (!empty($_FILES['insaurance_image'])) {
                    $this->imageUpload($data, 'Insaurance', 'insaurance_image');
                }
                if (!empty($_FILES['loan_closed'])) {
                    $this->imageUpload($data, 'Loan Closed', 'loan_closed');
                }
            }
        }
        // registration-and-fitness
        if ($request->post('formvalidation') == 'registration-and-fitness') {
            $validate = Validator::make($request->all(), [
                'manufacturing_date' => 'required',
                'registration_date' => 'required',
                'rto' => 'required',
                'fitness_upto' => 'required',
                'cng_lpg_fitment' => 'required',
                'varient' => 'required',
                'front_main' => 'required',
                'front_left' => 'required',
                'rear_main' => 'required',
                'rear_right' => 'required',
                'km_driven' => 'required',
                'registration_number' => 'required',
                'ownership' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'front_main', 'front_left', 'rear_main', 'rear_right', 'img_title', 'image', 'key_id', 'formvalidation', 'rc_image', 'rto_noc_issued_image', 'insaurance_image', 'loan_closed');

                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
                if (!empty($_FILES['loan_closed'])) {
                    $this->imageUpload($data, 'Loan Closed', 'loan_closed');
                }
                if (!empty($_FILES['rto_noc_issued_image'])) {
                    $this->imageUpload($data, 'RTO NOC', 'rto_noc_issued_image');
                }
                if (!empty($_FILES['front_main'])) {
                     $this->imageUpload($data, 'Front Main', 'front_main');
                }
                if (!empty($_FILES['front_left'])) {
                    $this->imageUpload($data, 'Front Left', 'front_left');
                }
                if (!empty($_FILES['rear_main'])) {
                    $this->imageUpload($data, 'Rear Main', 'rear_main');
                }
                if (!empty($_FILES['rear_right'])) {
                    $this->imageUpload($data, 'Rear Right', 'rear_right');
                }
            }
        }
        // other-info
        if ($request->post('formvalidation') == 'other-info') {
            $validate = Validator::make($request->all(), [
                'road_tax_status' => 'required',
                'partipeshi_request' => 'required',
                'chassis_number' => 'required',
                'duplicate_key' => 'required',
                'engine_rating' => 'required',
                'car_type' => 'required',
                'structural_damage' => 'required',

            ]);

            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation', 'duplicate_key_image');

                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);

                if (!empty($_FILES['duplicate_key_image'])) {
                    $this->imageUpload($data, 'Duplicate Key', 'duplicate_key_image');
                }
            }
        }
        // final-commitment
        if ($request->post('formvalidation') == 'final-commitment') {

            $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation');

            $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
        }
        // final submission

        if ($request->post('formvalidation') == 'final') {
            $validate = Validator::make($request->all(), [
                'final_submission' => 'required',
            ]);
            if ($validate->fails()) {
                return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
            } else {
                $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id', 'formvalidation');
                $data = $this->Allexplods($request->all(), $removed_arr, $request->lead_id);
            }
        }


        if ($data) {
            AssignLeadToCJ::where('lead_id', $request->lead_id)->update(['status' => 'completed']);
            Lead::where('id', $request->lead_id)->update(['status' => 'inspected']);

            return response()->json(['code' => 200, 'message' => 'Detail Added', 'key_id' => $request->key_id]);
        } else {
            return response()->json(['code' => 300, 'message' => 'Something went wrong']);
        }


        // return $request->all();
        // $validate = Validator::make($request->all(), [
        //     '*' => 'required'
        // ]);

        // if ($validate->fails()) {
        //     return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        // } else {

        //     $removed_arr = array('_token', '_method', 'img_title', 'image', 'key_id');

        //     if (!empty($request->all())) {
        //         foreach ($request->all() as $key => $vallue) {
        //             if (!in_array($key, $removed_arr)) {
        //                 if (is_array($vallue)) {
        //                     $data[$key] = implode(", ", $vallue);
        //                 } else {
        //                     $data[$key] = $vallue;
        //                 }
        //             }
        //         }
        //     }

        //     $query = InspectDetail::where('lead_id', $request->lead_id)->first();
        //     if (!empty($query)) {
        //         $resp = InspectDetail::where('lead_id', $request->lead_id)->update($data);
        //     } else {
        //         $data['created_at'] = now();
        //         $resp = InspectDetail::insert($data);
        //     }

        //     $full_destination_path = public_path() . '/uploads/inpectedImages/';

        //     if (!empty($_FILES['image'])) {

        //         $image = [];
        //         $myFile = $_FILES['image'];
        //         $rand = rand(1000, 9999);
        //         $fileCount = count($myFile["name"]);

        //         if ($fileCount > 0) {
        //             for ($j = 0; $j < $fileCount; $j++) {

        //                 if (!empty($_FILES['image']['name'][$j])) {
        //                     $file = $rand . $_FILES['image']['name'][$j];
        //                     $image = basename($file);
        //                     move_uploaded_file($_FILES['image']['tmp_name'][$j], $full_destination_path . $file);

        //                     InspectedImage::insert(['inspect_detail_id' => $query->id, 'title' => $request->img_title, 'image' => $image]);
        //                 }
        //             }
        //         }
        //     }

        //     if ($resp) {
        //         AssignLeadToCJ::where('lead_id', $request->lead_id)->update(['status' => 'completed']);
        //         Lead::where('id', $request->lead_id)->update(['status' => 'inspected']);

        //         return response()->json(['code' => 200, 'message' => 'Detail Added', 'key_id' => $request->key_id]);
        //     } else {
        //         return response()->json(['code' => 300, 'message' => 'Something went wrong']);
        //     }
        // }
    }





    public function InspectedImage2(Request $request)
    {
        $full_destination_path = public_path() . '/uploads/inpectedImages/';

        $query = InspectDetail::where('lead_id', $request->lead_id)->first();

        foreach ($request->post('title') as $key => $value) {
            $title = $request->post('title')[$key];
            $file = $request->file('image')[$key];
            $watermark =  Image::make(public_path('images/wm.png'));
            $new_filename = strtolower($file->getClientOriginalName());
            InspectedImage::insert(['inspect_detail_id' => $query->id, 'title' => $title, 'image' => $new_filename]);

            $img = Image::make($file->getRealPath());
            #1
            $watermarkSize = $img->width() - 80; //size of the image minus 20 margins
            //#2
            // $watermarkSize = $img->width() / 2; //half of the image size
            //#3
            $resizePercentage = 30; //70% less then an actual image (play with this value)
            $watermarkSize = round($img->width() * ((100 - $resizePercentage) / 100), 2); //watermark will be $resizePercentage less then the actual width of the image

            $watermark->resize($watermarkSize, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            //insert resized watermark to image center aligned
            $img->insert($watermark, 'center');
            //save new image
            $img->save($full_destination_path . $new_filename);
        }
        return response()->json(['code' => 200, 'message' => 'Images Uploaded Successfully!']);
    }




    public function InspectedImage(Request $request)
    {
        $full_destination_path = public_path() . '/uploads/inpectedImages/';

        foreach ($request->post('title') as $key => $value) {
            $title = $request->post('title')[$key];
            $file = $request->file('image')[$key];
            $watermark =  Image::make(public_path('images/wm.png'));
            $new_filename = strtolower($file->getClientOriginalName());
            InspectedImage::insert(['inspect_detail_id' => $request->post('inspectDeatailId'), 'title' => $title, 'image' => $new_filename]);

            $img = Image::make($file->getRealPath());
            #1
            $watermarkSize = $img->width() - 80; //size of the image minus 20 margins
            //#2
            // $watermarkSize = $img->width() / 2; //half of the image size
            //#3
            $resizePercentage = 30; //70% less then an actual image (play with this value)
            $watermarkSize = round($img->width() * ((100 - $resizePercentage) / 100), 2); //watermark will be $resizePercentage less then the actual width of the image

            $watermark->resize($watermarkSize, null, function ($constraint) {
                $constraint->aspectRatio();
            });
            //insert resized watermark to image center aligned
            $img->insert($watermark, 'center');
            //save new image
            $img->save($full_destination_path . $new_filename);
        }
        return response()->json(['code' => 200, 'message' => 'Images Uploaded Successfully!']);
    }

    // report
    public function report(Request $request)
    {
        $assignleads = AssignLeadToCJ::where('lead_id', $request->id)->get();
        $data['inspector'] = User::where('id', $assignleads[0]->cj_id ?? 0)->get();
        $data['cars'] = Lead::where('id', $request->id)->get();
         $data['report'] = InspectDetail::where('lead_id', $request->id)->where('final_submission', 1)->get();
        $data['leadsdata'] = Lead::where('id', $request->id)->select('id', 'unique_id')->first();

        $data['staff'] =  DB::table('supervisions')
            ->leftJoin('users', 'users.id', '=', 'supervisions.subordinate_id')
            ->where('supervisions.supervisor_id', getlogindetail('id'))
            ->where('users.role', 'Price Discovery')
            ->get();
        //     $data['staff'] = Supervision::table('u')
        //         $data['staff'] = 
        //          Supervision::with(['Users'=>function($q){
        //     return $q->where('role','Price Discovery')->get();
        //   }])->where('supervisor_id', getlogindetail('id'))->get();

        return view('admin.inspection.report', $data);
    }


    public function create(Request $request, $id)
    {
        $data['leadId'] = $id;
        // return UsersSecond::all();
        // return view('admin.inspection.add');
        return view('admin.inspection.form', $data);
    }

    public function create2(Request $request, $id)
    {
        $data['leadId'] = $id;
        $data['item'] = InspectDetail::where('lead_id', $id)->first();

        $data['roles'] = User::where('role', 'Retail Associate')->select('id', 'name', 'email')->get();
        // return UsersSecond::all();
        // return view('admin.inspection.add');
        return view('admin.inspection.form2', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function show(inspection $inspection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function edit(inspection $inspection, $id)
    {
        $data['leadId'] = $id;

        $data['details'] = InspectDetail::where('lead_id', $id)->get();
        return view('admin.inspection.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        // return $request->id;
        // return $request->all();die;
        // return $request->all();
        if (InspectDetail::where('id', $request->id)->update(array_merge($request->except('_token', '_method'), ['created_at' => now()]))) {

            Lead::where('id', $request->lead_id)->update(['status' => 'inspected']);

            return response()->json(['code' => 200, 'message' => 'Inspection Detail updated']);
        } else {
            return response()->json(['code' => 300, 'message' => 'Something went wrong']);
        }
    }
    public function bookAppointment(Request $request)
    {
        if (BookInspection::insert($request->except('_token'))) {
            return response()->json(['code' => 200, 'message' => 'Appointment Added Successfully']);
        } else {
            return response()->json(['code' => 300, 'message' => 'Something went wrong']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\inspection  $inspection
     * @return \Illuminate\Http\Response
     */
    public function destroy(inspection $inspection)
    {
        //
    }



    public function ucpupdate(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'verification' => 'required',
            'ucp_price' => 'required',
            'id' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $savedata['ucp_price'] = $request->ucp_price;
            $savedata['is_verified'] = $request->verification ?? '0';

            $query = InspectDetail::where('id', $request->id)->update($savedata);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Price Updated Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }



    public function updateprocess(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'lead_id' => 'required',
            'id' => 'required',
            'vehicle_number' => 'required',
        ]);


        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $savedata['process'] = $request->process;
            $query = InspectDetail::where('id', $request->id)->update($savedata);

            $sent_to = 'vahaan';

            if ($savedata['process'] == 'Inventory') {

                $details = DB::table('vahaan_details')->where('lead_id', $request->id)->select('*')->first();
                if (empty($details)) {
                    $client = new \GuzzleHttp\Client();
                    $number = "\"$request->vehicle_number\"";

                    $response = $client->request('POST', 'https://api.emptra.com/vehicleRegistrations', [
                        'body' => '{"vehicleNumber": ' . $number . '}',
                        'headers' => [
                            'Content-Type' => 'application/json',
                            'clientId' => 'd0d3422ec6d0ae9e4ed989dda9425204:b94cec676f7fb97bf04173cc262aeb9f',
                            'secretKey' => 'MeCeLbdwp5KCuFuuCcQIuUKDTw5xyHPJT91zovHRmA5d6jBxAficW5kIP1DGvhNXL',
                        ],
                    ]);
                    $codestatus =  $response->getBody();
                    $statusss =  json_decode($codestatus);

                    if (isset($statusss->result->statusCode) && $statusss->result->statusCode == 400) {
                        return response()->json(['code' => 401, "message" => $statusss->result->message]);
                    } else {
                        $vahaan_details['details'] = $response->getBody();
                        $vahaan_details['lead_id'] = $request->lead_id;

                        if (DB::table('vahaan_details')->insert($vahaan_details)) {
                            return response()->json(['code' => 200, 'message' => ' Vahan Api Hit Updated Successfully', 'sent_to' => $sent_to, 'id' => $request->lead_id]);
                        } else {
                            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                        }
                    }
                }
            } else {

                $sent_to = '';
            }

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Price Updated Successfully', 'sent_to' => $sent_to, 'id' => $request->lead_id]);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }

    public function rejectOrImporve(Request $request)
    {

        // first update the report action then update
        $accepted = 0;
        if ($request->post('acceptance') == 'reject') {
            $accepted = 2;
            $message  = 'Report Rejected';
        }
        if ($request->post('acceptance') == 'aprove') {
            $accepted = 1;
            $message  = 'Report Apporved';
        }

        $reason = '';
        if($accepted == 1){

            $reason =  '';

        }else{
            $reason =  $request->rejectreason;

        }

        $query = InspectDetail::where('lead_id', $request->lead_id)
            ->update(array_merge(
                $request->except('lead_id', '_token', '_method', 'acceptance','rejectreason'),
                ['accept_or_reject' => $accepted, 'qc_approve_or_reject_date' => now(),'rejectreason'=>$reason]

            ));



        if ($query) {
            return response()->json(['code' => 200, 'message' => $message]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }
    function loadMore(Request $request)
    {
       
            $imagesnext =  InspectedImage::where('inspect_detail_id', $request->post('reportid'))
            ->where('id', '>', $request->post('loadid'))->where('title','!=','RC Image')
            ->take(15)
            ->get();
        
        $output = '';
        if (!empty($imagesnext)) {
            foreach ($imagesnext as $images) {
                $output .= '<div class="col-md-6 col-12">
                     <img src="';

                     if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                        $url =  str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);


                        $img =  $url;
                    }else{
                         $img =  asset('uploads/inpectedImages/' . $images->image);

                     }

                $output .= $img  . '"  alt="" style="border: 2px solid black;width:100%;object-fit: contain;height:300px;margin-top: 27px;">
                                        <div class="row">
                                            <div class="col-md-12 mt-2 text-center">
                                                <label class="text-center"><b>';

                $output .=    $images->title ?? '';

                $output .=      '</b></label>
                                            </div>
                                        </div>
                                    </div>';
            }

            $output .= '<button type="button" class="btn btn-primary"  onclick="$(this).hide(); loadMore(' . $images->id . ',' . $request->post('reportid') . ')">View More</button>';
        } else {
            $output  .= ' <div class="col-md-6 col-12">NO More Image</div>';
        }

        return response()->json(['message' => $output]);
    }
}
