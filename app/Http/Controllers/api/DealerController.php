<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use App\Models\Dealerenquiry;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;


class DealerController extends Controller
{
    // public function homepage(Request $request)
    // {
    //     $validate = Validator::make($request->all(), [
    //         'name' => 'required',
    //         'email' => 'required',
    //         'mobile' => 'required',
    //     ]);

    //     if ($validate->fails()) {
    //         return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
    //     } else {
            
    //         $data = ClaimModel::insert(); 
            
    //         if(!empty($data)) {
    //             return response()->json(['code' => 200, 'message' => 'Details Submit Successfully']);    
    //         }else{
    //             return response()->json(['code' => 400, 'message' => 'Some Went Wrong']);
    //         }
    //     }
    // }
    public static function dealerenquiries()
    {
        $data['enquiry'] =  Dealerenquiry::where('is_verify','1')->orderBy('id', 'desc')->get();
        return view('admin/dealerenquiry/list', $data);
    }

    public static function dealerexcelenquiry($status)
    {
        if($status == 'all'){
            $data['enquiry'] =  DB::table('dealer_excel_enquiry')->paginate(50);
        }else if($status == 'interested'){
            $data['enquiry'] =  DB::table('dealer_excel_enquiry')->where('status','1')->paginate(50);
        }else if($status == 'not-interested'){
            $data['enquiry'] =  DB::table('dealer_excel_enquiry')->where('status','2')->paginate(50);
        }else if($status == 'hot-leads'){
            $data['enquiry'] =  DB::table('dealer_excel_enquiry')->where('status','3')->paginate(50);
        }else if($status == 'call-back'){
            $data['enquiry'] =  DB::table('dealer_excel_enquiry')->where('status','4')->paginate(50);
        }else if($status == 'materaialised'){
            $data['enquiry'] =  DB::table('dealer_excel_enquiry')->where('status','4')->paginate(50);
        }else{
            $data['enquiry'] =  DB::table('dealer_excel_enquiry')->paginate(50);
        }
        return view('admin/dealer-excel-enquiry/list', $data);
    }

    public function mobileotpsend(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => 'required',
            // 'lname' => 'required',
            'email' => 'required',
            'mobile' => 'required|digits:10',
            'state' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['code' => 401, 'message' => $validator->errors()->toArray()]);
        }else {

            // $check = Dealerenquiry::where('mobile', $request->mobile)->first();

            // if(!empty($check)) {
            //     $rand = rand(111111, 999999);

            //     $msg = urlencode(
            //             $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
            //     );

            //     Http::get('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34');

            //     $updateotp =  Dealerenquiry::where('mobile', $request->mobile)->update(['otp' =>  $rand]);

            //     if ($updateotp) {
            //             return response()->json(['code' => 200, 'message' => 'OTP sent to your mobile, Kindly Verify it']);
            //     } else {
            //             return response()->json(['code' => 400, 'message' => 'something went wrong please try again letter']);
            //     }
    
            // }else{
                
                $data['fname'] = $request->fname;
                // $data['lname'] = $request->lname;
                $data['email'] = $request->email;
                $data['mobile'] = $request->mobile;
                $data['state'] = $request->state;

                $rand = rand(111111, 999999);
                $data['otp'] = $rand;

                $msg = urlencode(
                    $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
                );

                Http::get('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34');

                $inserted = Dealerenquiry::insert($data);
                
                if(!empty($inserted)){
                    return response()->json(['code' => 200, 'message' => 'We send OTP to your mobile, Kindly Verify it']);
                }else{
                    return response()->json(['code' => 400, 'message' => 'Something Went Wrong']);
                }
                
            }
        // }
    }

    public function verifyotp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
            'mobile' => 'required|digits:10',
            'is_verify' => 'required',
        ]);
    
        if ($validator->fails()) {
            return response()->json(['code' => 401, 'message' => $validator->errors()->toArray()]);
        }else {

            $check = Dealerenquiry::where('mobile', $request->mobile)->orderBy('id', 'desc')->first();

            $data['is_verify'] = $request->is_verify;
            if(!empty($check->otp == $request->otp)) {
                $check = Dealerenquiry::where('mobile', $request->mobile)->update($data);
                return response()->json(['code' => 200, 'message' => 'Otp Verify successfully. our team will contact you shortly!']);
            }else{
                return response()->json(['code' => 400, 'message' => 'Incorrect Otp']);
            }
        }
    }

    public function dealerremarks(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'remarks' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $data['dealer_id'] = $request->r_id;
            $data['remarks'] = $request->remarks;
            $data['add_by'] = getlogindetail('id');

            $query = DB::table('dealer_remarks')->insert($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Remark added successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }

    public function checkdealerremarks(Request $request)
    {
        $data['remarks'] = DB::table("dealer_remarks")->where('dealer_id', $request->post('id'))->join('users', 'dealer_remarks.add_by', 'users.id')->select('dealer_remarks.*', 'users.name')->get();
        return view('admin.dealer-excel-enquiry.listremarks', $data);
    }

    public function dealerimportexcel(Request $request)
    {
        $data = Excel::toArray([], request()->file('file'));
        if (!empty($data)) {
            foreach ($data[0] as $key => $row) {
                if ($key >= 1) {

                    if (!empty($row['0'])) {

                        // $dop = $row[8];
                        // $dop = Carbon::createFromDate(1900, 1, 1)->addDays($dop - 2);

                        // $company = LoginModel::where('name', $row[11])->first();
                        // if(!empty($company)){
                        //     $co_id = $company->id;
                        // }else{
                        //     $comp_id = [
                        //         'co_id' => $co_id,
                        //     ];
                        //     LoginModel::insert($comp_id);
                        // }
                        // $headoffice = LoginModel::where('name', $row[12])->first();

                        // if(!empty($headoffice)){
                        //     $ho_id = $headoffice->id;
                        // }else{
                        //     $headoffice_id = [
                        //         'ho_id' => $ho_id,
                        //     ];
                        //     LoginModel::insert($headoffice_id);
                        // }
                        

                        $savedata = [
                            'name' => $row[0],
                            'contact_no' => $row[1],
                            'contact_no2' => $row[2],
                            
                        ];

                        $saved =  DB::table('dealer_excel_enquiry')->insert($savedata);                            
                    }
                }
            }
        }

        if (!empty($saved)) {
            return response()->json(['code' => 200, 'message' =>  'Imported successfully']);
        } else {
            return response()->json(['code' => 400, 'message' =>  'Something went wrong']);
        }
    }

    public function updatedealerstatus(Request $request)
    {
        if (!empty($request->assignid)) {
            $data['status'] = $request->assignid;
            $data['assign_by'] = getlogindetail('id') ?? '';
            $query = DB::table("dealer_excel_enquiry")->where('id', $request->listid)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Assigning successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }
    public function updaterastatus(Request $request)
    {
        if (!empty($request->assignid)) {
            $data['ra_status'] = $request->assignid;
            $query = DB::table("assign_lead_to_ra")->where('lead_id', $request->listid)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Status Update successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }
    public function updatefbleadsstatus(Request $request)
    {
        if (!empty($request->assignid)) {
            $data['ca_status'] = $request->assignid;
            $query = DB::table("assign_lead_to_fbca")->where('lead_id', $request->listid)->update($data);

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Status Update successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        } else {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        }
    }

}
