<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Delear;
use Carbon\Carbon;
use App\Events\LatestAuctionBid;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Passport;
use Laravel\Passport\Token;

use App\Models\Auction;
use App\Models\InspectDetail;
use App\Models\InspectedImage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Lead;
use App\Models\Delear as D;
use stdClass;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

use App\Models\AssignLeadToCJ;
use App\Models\UnifiUserModel;
use App\Models\Brand;
use Illuminate\Database\QueryException;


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
                        } else {
                                return response()->json(['code' => 403, 'message' => "Wrong Password"]);
                        }
                        // make paswd in hash
                } else {
                        return response(['code' => 400, 'message' => 'Email not registered']);
                }
        }



        // otp
        // public  function otplogin(Request $request)
        // {

        //         $validator = Validator::make($request->all(), [
        //                 'mobile' => 'required|numeric|min:10',
        //         ]);
        //         if ($validator->fails()) {
        //                 return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        //         } else {


        //                 $dealerinfo = Delear::where('contact', $request->mobile)->first();

        //                 if (!empty($dealerinfo)) {

        //                         // check if the is  active or blocked
        //                         if ($dealerinfo->is_active == 1) {

        //                                 $rand = rand(111111, 999999);

        //                                 if ($request->mobile == '8595529873') {
        //                                         $rand = '666666';
        //                                 }
        //                                 $msg = urlencode(
        //                                         $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
        //                                 );
        //                                 if (Http::get('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {

        //                                         $updateotp  =  Delear::where('contact', $request->mobile)->update(['otp' =>  $rand]);
        //                                         if ($updateotp) {
        //                                                 return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile']);
        //                                         } else {
        //                                                 return response()->json(['code' => 401, 'status' => 'something went wrong please try again letter']);
        //                                         }
        //                                 } else {
        //                                         return response()->json(['code' => 401, 'status' => 'something went wrong']);
        //                                 }
        //                         } else {
        //                                 return response()->json(['code' => 401, 'status' => 'Dealer Blocked']);
        //                         }
        //                 } else {
        //                         return response()->json(['code' => 401, 'status' => 'No user found ']);
        //                 }
        //         }

        //         //  // hit the mobile api




        // }


        public function otplogin(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                }

                $dealerinfo = Delear::where('contact', $request->mobile)->first();

                if ($dealerinfo) {
                        if ($dealerinfo->is_active == 1) {
                                $rand = rand(111111, 999999);
                                // $rand =222222;
                                // if ($request->mobile == '8595529873') {
                                //         $rand = '666666';
                                // }
                                // if ($request->mobile == '9911771977') {
                                //         $rand = '123456';
                                // }

                                $msg = urlencode($rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.');

                                // Consider using Laravel HTTP Client for asynchronous calls.
                                $response = Http::get('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34');

                                // Simulating the API response.
                                $response = true;

                                if ($response) {
                                        $updateotp  =  Delear::where('contact', $request->mobile)->update(['otp' =>  $rand]);
                                        if ($updateotp) {
                                                return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile']);
                                        } else {
                                                return response()->json(['code' => 401, 'status' => 'something went wrong please try again later']);
                                        }
                                } else {
                                        return response()->json(['code' => 401, 'status' => 'something went wrong']);
                                }
                        } else {
                                return response()->json(['code' => 401, 'status' => 'Dealer Blocked']);
                        }
                } else {
                        return response()->json(['code' => 401, 'status' => 'No user found ']);
                }
        }
        public function otplogintest(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                }

                $dealerinfo = Delear::where('contact', $request->mobile)->first();

                if ($dealerinfo) {
                        if ($dealerinfo->is_active == 1) {
                                $rand = rand(111111, 999999);
                                // $rand =222222;
                                // if ($request->mobile == '8595529873') {
                                //         $rand = '666666';
                                // }
                                // if ($request->mobile == '8433217133') {
                                //         $rand = '666666';
                                // }
                                // if ($request->mobile == '9911771977') {
                                //         $rand = '123456';
                                // }

                                $msg = urlencode($rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.');

                                // Consider using Laravel HTTP Client for asynchronous calls.
                                $response = Http::get('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34');

                                // Simulating the API response.
                                $response = true;

                                if ($response) {
                                        $updateotp  =  Delear::where('contact', $request->mobile)->update(['otp' =>  $rand]);

                                        $check = Delear::where('contact', $request->mobile)->first();

                                        $accessToken = $check->createToken('dealertoken')->accessToken;

                                        $arr = [
                                                'id' => $check->id,
                                                'role' => $check->role ?? 'dealer',
                                                'name' => $check->name,
                                                'email' => $check->email,
                                                'token' => $accessToken
                                        ];


                                        if ($updateotp) {
                                                return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile', 'data' => $arr]);
                                        } else {
                                                return response()->json(['code' => 401, 'status' => 'something went wrong please try again later']);
                                        }
                                } else {
                                        return response()->json(['code' => 401, 'status' => 'something went wrong']);
                                }
                        } else {
                                return response()->json(['code' => 401, 'status' => 'Dealer Blocked']);
                        }
                } else {
                        return response()->json(['code' => 401, 'status' => 'No user found ']);
                }
        }


        // otp verfied
        public  function otpverify(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                        'otp' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {


                        $dealerinfo = Delear::where('contact', $request->mobile)->first();

                        if (!empty($dealerinfo)) {

                                if ($dealerinfo->otp == $request->otp) {
                                        // return $request->all();

                                        $token = $request->token ??  '';

                                        $update = Delear::where('contact', $request->mobile)->update(['otp_verified' => 1, 'token' => $token]);
                                        if ($update) {
                                                $check = Delear::where('contact', $request->mobile)->first();

                                                $arr = array('id' => $check->id, 'role' => $check->role ?? 'dealer', 'name' => $check->name, 'email' => $check->email);

                                                return response()->json(['code' => 200, 'status' => 'OTP verified', 'data' => $arr]);
                                        } else {
                                                return response()->json(['code' => 400, 'status' => 'Something went wrong']);
                                        }
                                } else {
                                        return response()->json(['code' => 400, 'status' => 'Wrong OTP']);
                                }
                        } else {
                                return response()->json(['code' => 401, 'status' => 'No user found ']);
                        }
                }

                //  // hit the mobile api



        }

        public function otpverifytest(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                        'otp' => 'required',
                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'Validation error', 'errors' => $validator->errors()], 401);
                } else {
                        $dealerinfo = Delear::where('contact', $request->mobile)->first();

                        if (!empty($dealerinfo)) {
                                if ($dealerinfo->otp == $request->otp) {
                                        $token = $request->token ?? '';

                                        $deviceid =  $request->device_id ?? '';
                                        $location =  $request->location ?? '';
                                        $model =  $request->model ?? '';
                                        $brand =  $request->brand ?? '';
                                        $version =  $request->version ?? '';



                                        $update = Delear::where('contact', $request->mobile)->update(
                                                [
                                                        'otp_verified' => 1,
                                                        'device_id' => $deviceid,
                                                        'location' => $location,
                                                        'model' => $model,
                                                        'brand' => $brand,
                                                        'version' => $version,
                                                        'logged_time' => date('Y-m-d h:i:s'),
                                                        'token' => $token
                                                ]
                                        );

                                        if ($update) {
                                                $check = Delear::where('contact', $request->mobile)->first();
                                                // $accessToken = $check->createToken('dealertoken')->accessToken;

                                                $arr = [
                                                        'id' => $check->id,
                                                        'role' => $check->role ?? 'dealer',
                                                        'name' => $check->name,
                                                        'email' => $check->email,
                                                ];

                                                // Generate token

                                                return response()->json(['code' => 200, 'status' => 'OTP verified', 'data' => $arr]);
                                        } else {
                                                return response()->json(['code' => 400, 'status' => 'Something went wrong']);
                                        }
                                } else {
                                        return response()->json(['code' => 400, 'status' => 'Wrong OTP']);
                                }
                        } else {
                                return response()->json(['code' => 401, 'status' => 'No user found']);
                        }
                }
        }

        public function verifydeviceid(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'device_id' => 'required',
                        'mobile' => 'required',

                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'Validation error', 'errors' => $validator->errors()], 401);
                }


                // check if the device id is same or not
                if ($request->has('user')) {

                        $deviceidinfo =    DB::table('unifiusers')->where('phone', $request->mobile)->first();
                        if (!empty($deviceidinfo) && $deviceidinfo->device_id != '') {

                                // verify the id that is comming from the phone
                                if ($deviceidinfo->device_id == $request->device_id) {
                                        return response()->json(['code' => 200, 'status' => 'This device is same as previous logged In device']);
                                } else {
                                        return response()->json(['code' => 401, 'status' => 'This device is already login in ' . $deviceidinfo->brand . ' ' . $deviceidinfo->model]);
                                }
                        } else {
                                return response()->json(['code' => 200, 'status' => 'First Time Login!']);
                        }
                } else {

                        $deviceidinfo =    DB::table('delears')->where('contact', $request->mobile)->first();

                        if ($deviceidinfo->device_id != '') {

                                // verify the id that is comming from the phone
                                if ($deviceidinfo->device_id == $request->device_id) {
                                        return response()->json(['code' => 200, 'status' => 'This device is same as previous logged In device']);
                                } else {
                                        return response()->json(['code' => 401, 'status' => 'This device is already login in ' . $deviceidinfo->brand . ' ' . $deviceidinfo->model]);
                                }
                        } else {
                                return response()->json(['code' => 200, 'status' => 'First Time Login!']);
                        }
                }
        }
        public function checktoken(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'dealer_id' => 'required',

                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'Validation error', 'errors' => $validator->errors()], 401);
                }

                // Extract token from request header
                // $token = $request->bearerToken();

                // if (!$token) {
                //         return response()->json(['code' => 401, 'status' => 'Token not provided']);
                // }

                // $tokenParts = explode(".", $token);
                // $tokenPayload = base64_decode($tokenParts[1]);
                // $payloadArray = json_decode($tokenPayload, true)['jti'];




                // Extract token from request header
                // $userid =    Token::where('id', $payloadArray)->first();

                // if (!$userid) {
                //         return response()->json(['code' => 401, 'status' => 'Invalid User']);
                // }

                // check if the device id is same or not
                $deviceidinfo =    DB::table('delears')->where('id', $request->dealer_id)->first();

                if ($deviceidinfo->device_id != '') {

                        return response()->json(['code' => 200, 'status' => true, 'message' => 'Continue this device']);

                        // verify the id that is comming from the phone

                } else {
                        return response()->json(['code' => 200, 'status' => false, 'message' => 'Logout this device']);
                }
        }

        public function checktoken2(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'dealer_id' => 'required',
                        'device_id' => 'required',

                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'Validation error', 'errors' => $validator->errors()], 401);
                }

                if ($request->has('user')) {
                        // check if the device id is same or not
                        $deviceidinfo =    DB::table('unifiusers')->where('id', $request->dealer_id)->first();

                        if ($deviceidinfo->device_id != ''  && ($deviceidinfo->device_id  == $request->device_id)) {

                                return response()->json(['code' => 200, 'status' => true, 'message' => 'Continue this device']);

                                // verify the id that is comming from the phone

                        } else {
                                return response()->json(['code' => 200, 'status' => false, 'message' => 'Logout this device']);
                        }
                } else {
                        // check if the device id is same or not
                        $deviceidinfo =    DB::table('delears')->where('id', $request->dealer_id)->first();

                        if ($deviceidinfo->device_id != ''  && ($deviceidinfo->device_id  == $request->device_id)) {

                                return response()->json(['code' => 200, 'status' => true, 'message' => 'Continue this device']);

                                // verify the id that is comming from the phone

                        } else {
                                return response()->json(['code' => 200, 'status' => false, 'message' => 'Logout this device']);
                        }
                }
        }


        // public function logoutauctionapp(){


        // }






        public function withdrawel(Request $request)
        {

                $validate =  Validator::make($request->all(), [
                        'delear_id' => 'required',
                        'amount' => 'required',
                        'type' => 'required|in:1,0',
                ]);
                if ($validate->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validate->errors()], 401);
                }

                $data['delear_id'] = $this->getpostParamsValuse($request->all(), 'delear_id');
                $data['tansaction_id'] = 'Withdrawel Request by app';
                $data['status'] = 'pending';
                $data['deposit_or_withdrawel'] = 1;
                $data['amount'] = $this->getpostParamsValuse($request->all(), 'amount');
                $data['created_at'] = now();
                $data['type'] = $this->getpostParamsValuse($request->all(), 'type');
                $insertTransaction =   DB::table('transactions')->insert($data);
                if ($insertTransaction) {
                        return response()->json(['code' => 200, 'message' => 'Inserted Successfully'], 200);
                } else {
                        return response()->json(['code' => 500, 'message' => 'Something went wrong!'], 500);
                }
        }
        public function fetechwithdrawel(Request $request)
        {

                $validate =  Validator::make($request->all(), [
                        'delear_id' => 'required',
                        'type' => 'required|in:1,0',
                ]);
                if ($validate->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validate->errors()], 401);
                }
                $insertTransaction =   DB::table('withrawel')->where('delear_id', $request->post('delear_id'))->where('type_id', $request->type)->orderby('id', 'desc');
                if ($insertTransaction) {
                        return response()->json(['code' => 200, 'message' => 'Fetched Successfully', 'data' => $insertTransaction], 200);
                } else {
                        return response()->json(['code' => 500, 'message' => 'Something went wrong!'], 500);
                }
        }

        public function verifytokenAlongwithDeviceID(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'device_id' => 'required',
                        'location' => 'required',
                        'model' => 'required',
                        'brand' => 'required',
                        'version' => 'required',
                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'Validation error', 'errors' => $validator->errors()], 401);
                }



                // Extract token from request header
                $token = $request->bearerToken();

                if (!$token) {
                        return response()->json(['code' => 401, 'status' => 'Token not provided']);
                }

                $tokenParts = explode(".", $token);
                $tokenPayload = base64_decode($tokenParts[1]);
                $payloadArray = json_decode($tokenPayload, true)['jti'];






                // Extract token from request header
                $userid =    Token::where('id', $payloadArray)->first();

                if (!$userid) {
                        return response()->json(['code' => 401, 'status' => 'Invalid User']);
                }

                // return $request->all();


                // now update delers  
                $update = DB::table('delears')->where('id', $userid->user_id)->update(['device_id' => $request->device_id, 'location' => $request->location, 'brand' => $request->brand, 'model' => $request->model, 'version' => $request->version, 'logged_time' => date('Y-m-d h:i:s')]);


                // ->update(['device_id'=>$request->post('device_id'),'location'=>])

                // Save device information
                //     $user->device_id = $request->device_id;
                //     $user->save();

                return response()->json(['code' => 200, 'status' => 'Token verified and device ID saved']);
        }







        public function updateauctionstatus(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'auction_id' => 'required',
                        'status' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        if ($request->status == 1 || $request->status == 2 || $request->status == 3) {

                                $query = Auction::where('id', $request->auction_id)->update(['status' => $request->status]);

                                if ($query) {
                                        return response(['code' => 200, 'message' => 'Auction status updated successfully!']);
                                } else {
                                        return response(['code' => 400, 'message' => 'Something went wrong']);
                                }
                        } else {
                                return response()->json(['code' => 403, 'message' => 'status can only be 1 ,2 and 3']);
                        }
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
                }])
                        ->where('start_date', date('Y-m-d'))
                        ->where('ocb', '0')
                        ->where('readed', '=', '0')
                        ->orderBy('auctions.updated_at', 'desc')
                        ->cursor();


                $new = [];

                if (!empty($auction)) {
                        foreach ($auction as $value) {
                                if (!empty($value->lead)) {

                                        $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'registration_number', 'manufacturing_date', 'rc_availibility')->first();
                                        $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {

                                                $query->where('title', 'like', '%Front Main%')
                                                        ->orwhere('title', 'like', '%Front Left%')
                                                        ->orWhere('title', 'like', '%Rear Main%')
                                                        ->orWhere('title', 'like', '%Rear Right%');
                                        })->select('image', 'title')->limit('5')->cursor();
                                        $newimagearray = [];
                                        foreach ($images as $newimageslist) {

                                                if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                                }

                                                array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title ?? '']);



                                                // array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image, 'title' => $newimageslist->title]);
                                        }
                                        // return   $newimagearray;
                                        $lead['id']  = $value->lead->id ?? '';
                                        $lead['unc']  = $value->lead->unique_id ?? '';
                                        $lead['brand'] = $value->lead->brand ?? '';
                                        $lead['model'] = $value->lead->model ?? '';
                                        $lead['colour'] = $value->lead->colour ?? '';
                                        $lead['km_driven'] = $inspect->km_driven ?? '';
                                        $lead['city'] = $value->lead->city ?? '';
                                        $lead['ownership'] = $value->lead->ownership ?? '';
                                        $lead['engine_type'] = $value->lead->engine_type ?? '';
                                        $lead['registration_in'] = substr($inspect->registration_number, 0, 4) . 'XXX' ?? '';
                                        $lead['transmission'] = $value->lead->transmission ?? '';
                                        $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                        $lead['car_type'] = $inspect->car_type ?? '';
                                        $lead['rc_availibility'] = $inspect->rc_availibility ?? '';
                                        $lead['manufacturing_date'] = $inspect->manufacturing_date ?? '';

                                        if ($inspect->structural_damage != '') {
                                                if ($inspect->structural_damage == 'No Structural damage') {
                                                        $lead['structural_damage'] = 'Non Accidental';
                                                } else {
                                                        $lead['structural_damage'] = ' Accidental';
                                                }
                                        } else {
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                        }

                                        $lead['images'] = $newimagearray;

                                        $myhigh = 2;
                                        $mybid = DB::table('bid_amounts')->where('auction_id',  $value->id)->where('dealer_id', $request->user_id)->first();
                                        $highestbid = '';
                                        if (!empty($mybid)) {

                                                $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                //  $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id= $value->id)");

                                                if (!empty($exist)) {
                                                        if ($exist->auction_amount != null) {
                                                                $highestbid = $exist->auction_amount;

                                                                if ($exist[0]->dealer_id == $request->user_id) {
                                                                        $myhigh = 1;
                                                                } else {
                                                                        $myhigh = 0;
                                                                }
                                                        }
                                                }
                                        } else {

                                                $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();
                                                // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                // $exist = DB::table('bid_amounts')->where('auction_id',$value->id)->orderby('id','desc')->limit(1)->get();

                                                if (!empty($exist)) {
                                                        if ($exist->auction_amount != null) {
                                                                $highestbid = $exist->auction_amount;
                                                        }
                                                }
                                        }


                                        array_push($new, array(
                                                "id" => $value->id,
                                                "fmv_amount" => $value->fmv_amount,
                                                "auction_id" => $value->auction_id,
                                                "highest_bid" => empty($highestbid) ?  $value->ancheramount : $highestbid,
                                                "lead_id" => $value->lead_id,
                                                'my_highest' => $myhigh,
                                                "ancherpercentage" => $value->ancherpercentage,
                                                "ancheramount" => $value->ancheramount,
                                                "start_date" => $value->start_date,
                                                "start_time" => date('H:i:s', strtotime($value->start_time)),
                                                "end_time" => date('H:i:s', strtotime($value->end_time)),
                                                "step_price" => $value->step_price,
                                                "created_at" => $value->created_at,
                                                "updated_at" => $value->updated_at,
                                                "lead" => $lead
                                        ));
                                }
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }



        public function mybids(Request $request)
        {
                $auction = Auction::with(['lead' => function ($q) {
                        return $q->where('status', 'Auction')->get();
                }])->where('start_date', date('Y-m-d'))->where('ocb', '0')->where('readed', '0')->orderby('id', 'desc')->get();

                $new = [];

                if (!empty($auction)) {
                        foreach ($auction as $value) {
                                if (!empty($value->lead)) {

                                        $mybids = DB::table('bid_amounts')->where('auction_id', $value->id)->where('dealer_id', $request->user_id)->first();

                                        if (!empty($mybids)) {

                                                $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id', 'engine_rating', 'car_type', 'structural_damage')->first();
                                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                                        $query->where('title', 'like', '%Front Main%')
                                                                ->orwhere('title', 'like', '%Front Left%')
                                                                ->orWhere('title', 'like', '%Rear Main%')
                                                                ->orWhere('title', 'like', '%Rear Right%');
                                                })->select('image', 'title')->limit('5')->cursor();
                                                $newimagearray = [];
                                                foreach ($images as $newimageslist) {

                                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                        } else {
                                                                $url = url('uploads/inpectedImages/' . $newimageslist->image);
                                                        }

                                                        array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title]);
                                                }
                                                // return   $newimagearray;
                                                $lead['id']  = $value->lead->id ?? '';
                                                $lead['unc']  = $value->lead->unique_id ?? '';
                                                $lead['brand'] = $value->lead->brand ?? '';
                                                $lead['model'] = $value->lead->model ?? '';
                                                $lead['colour'] = $value->lead->colour ?? '';
                                                $lead['km_driven'] = $value->lead->km_driven ?? '';
                                                $lead['city'] = $value->lead->city ?? '';
                                                $lead['ownership'] = $value->lead->ownership ?? '';
                                                $lead['engine_type'] = $value->lead->engine_type ?? '';
                                                $lead['registration_in'] = $value->lead->registration_in ?? '';
                                                $lead['transmission'] = $value->lead->transmission ?? '';
                                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                                $lead['car_type'] = $inspect->car_type ?? '';
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                                $lead['images'] = $newimagearray;

                                                $myhigh = 2;
                                                $mybid = DB::table('bid_amounts')->where('auction_id', $value->id)->where('dealer_id', $request->user_id)->first();
                                                $highestbid = '';

                                                if (!empty($mybid)) {


                                                        $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                                        if (!empty($exist)) {
                                                                if ($exist->auction_amount != null) {
                                                                        $highestbid = $exist->auction_amount;

                                                                        if ($exist->dealer_id == $request->user_id) {
                                                                                $myhigh = 1;
                                                                        } else {
                                                                                $myhigh = 0;
                                                                        }
                                                                }
                                                        }
                                                } else {
                                                        $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE  auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                                        if (!empty($exist)) {
                                                                if ($exist->auction_amount != null) {
                                                                        $highestbid = $exist->auction_amount;
                                                                }
                                                        }
                                                }


                                                // if (!empty($mybid)) {

                                                //         $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                //         if (!empty($exist)) {
                                                //                 if ($exist[0]->auction_amount != null) {
                                                //                         $highestbid = $exist[0]->auction_amount;

                                                //                         if ($exist[0]->dealer_id == $request->user_id) {
                                                //                                 $myhigh = 1;
                                                //                         } else {
                                                //                                 $myhigh = 0;
                                                //                         }
                                                //                 }
                                                //         }
                                                // } else {
                                                //         $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                //         if (!empty($exist)) {
                                                //                 if ($exist[0]->auction_amount != null) {
                                                //                         $highestbid = $exist[0]->auction_amount;
                                                //                 }
                                                //         }
                                                // }

                                                array_push($new, array(
                                                        "id" => $value->id,
                                                        "fmv_amount" => $value->fmv_amount,
                                                        "auction_id" => $value->auction_id,
                                                        "highest_bid" => empty($highestbid) ?  $value->ancheramount : $highestbid,
                                                        "lead_id" => $value->lead_id,
                                                        'my_highest' => $myhigh,
                                                        "ancherpercentage" => $value->ancherpercentage,
                                                        "ancheramount" => $value->ancheramount,
                                                        "start_date" => $value->start_date,
                                                        "start_time" => date('H:i:s', strtotime($value->start_time)),
                                                        "end_time" => date('H:i:s', strtotime($value->end_time)),
                                                        "step_price" => $value->step_price,
                                                        "created_at" => $value->created_at,
                                                        "updated_at" => $value->updated_at,
                                                        "lead" => $lead
                                                ));
                                        }
                                }
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }





        public function searchauction(Request $request)
        {
                $name = $request->keyword;

                $auction = Auction::with(['lead' => function ($q) {
                        return $q->where('status', 'Auction')->get();
                }])->whereHas('lead', function ($query) use ($name) {
                        $query->where('brand', 'like', '%' . $name . '%')
                                ->orwhere('unique_id', 'like', '%' . $name . '%');
                })->where('start_date', date('Y-m-d'))->where('ocb', '0')->orderby('id', 'desc')->get();

                $new = [];
                if ($name != '') {
                        if (!empty($auction)) {
                                foreach ($auction as $value) {

                                        if (!empty($value->lead)) {

                                                $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id', 'engine_rating', 'car_type', 'structural_damage')->first();
                                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                                        $query->where('title', 'like', '%Main%')
                                                                ->orwhere('title', 'like', '%Tyres%')
                                                                ->orWhere('title', 'like', '%Front%');
                                                })->select('image')->limit('5')->get();
                                                $newimagearray = [];
                                                foreach ($images as $newimageslist) {

                                                        array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                                }
                                                // return   $newimagearray;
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
                                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                                $lead['car_type'] = $inspect->car_type ?? '';
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                                $lead['images'] = $newimagearray;

                                                $exist = DB::select("SELECT MAX(auction_amount) as auction_amounts FROM `bid_amounts` WHERE auction_id=$value->id ");
                                                $highestbid = '';
                                                if ($exist[0]->auction_amounts != null) {
                                                        $highestbid = $exist[0]->auction_amounts;
                                                }
                                                $myhigh = 2;
                                                $mybid = DB::table('bid_amounts')->where('auction_id', $value->id)->where('dealer_id', $request->user_id)->first();
                                                $highestbid = '';
                                                if (!empty($mybid)) {

                                                        $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                        if (!empty($exist)) {
                                                                if ($exist[0]->auction_amount != null) {
                                                                        $highestbid = $exist[0]->auction_amount;

                                                                        if ($exist[0]->dealer_id == $request->user_id) {
                                                                                $myhigh = 1;
                                                                        } else {
                                                                                $myhigh = 0;
                                                                        }
                                                                }
                                                        }
                                                } else {
                                                        $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                        // $exist = DB::table('bid_amounts')->where('auction_id',$value->id)->orderby('id','desc')->limit(1)->get();

                                                        if (!empty($exist)) {
                                                                if ($exist[0]->auction_amount != null) {
                                                                        $highestbid = $exist[0]->auction_amount;
                                                                }
                                                        }
                                                }



                                                //  $order = DB::whereRaw('id = (select max(`id`) from orders)')->get();


                                                // $exist = Auction::where('id', $request->auction_id)->orderBy('id','desc')->select('*')->first();
                                                array_push($new, array(
                                                        "id" => $value->id,
                                                        "fmv_amount" => $value->fmv_amount,
                                                        "auction_id" => $value->auction_id,
                                                        "highest_bid" => empty($highestbid) ?  $value->ancheramount : $highestbid,
                                                        "lead_id" => $value->lead_id,
                                                        "ancherpercentage" => $value->ancherpercentage,
                                                        "ancheramount" => $value->ancheramount,
                                                        "start_date" => $value->start_date,
                                                        "start_time" => date('H:i:s', strtotime($value->start_time)),
                                                        "end_time" => date('H:i:s', strtotime($value->end_time)),
                                                        "step_price" => $value->step_price,
                                                        "created_at" => $value->created_at,
                                                        "updated_at" => $value->updated_at,
                                                        "lead" => $lead
                                                ));
                                        }
                                }
                        }
                }



                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }



        public function filterauction(Request $request)
        {
                $currentDateTime = date('Y-m-d H:i:s');

                $fromDate = date('Y-m-d');
                $array = $request->model ?? [];
                $owner = $request->owner ?? '';
                $year = $request->year ?? '';
                $transmission = $request->transmission ?? '';
                $regis = $request->regisCity ?? '';
                $type = $request->type ?? '';
                $kmRange = explode(",", $request->km ?? '0,400000000');
                $min = $kmRange[0];
                $max = $kmRange[1];

                $auctionQuery = DB::table('leads')
                        ->select('auctions.*', 'leads.brand', 'leads.ownership', 'leads.km_driven', 'leads.transmission', 'leads.model', 'leads.engine_type', 'leads.unique_id')
                        ->join('auctions', 'leads.id', '=', 'auctions.lead_id')
                        ->where('leads.status', '=', 'Auction')
                        ->where('auctions.ocb', '=', '0')
                        ->where('auctions.readed', '=', '0')
                        ->where(function ($query) use ($fromDate) {
                                $query->whereDate('auctions.start_date', '=', $fromDate)
                                        ->orWhereDate('auctions.created_at', '>=', $fromDate)
                                        ->orWhereDate('auctions.updated_at', '>=', $fromDate);
                        });



                if (!empty($array)) {
                        $auctionQuery->where(function ($query) use ($array) {
                                foreach ($array as $brand) {
                                        $query->orWhere('leads.brand', 'LIKE', '%' . $brand . '%');
                                }
                        });
                }

                if (!empty($owner)) {
                        $auctionQuery->where('leads.ownership', 'LIKE', $owner . '%');
                }
                if (!empty($year)) {
                        $auctionQuery->where('leads.model', 'LIKE', '%' . $year . '%');
                }
                if (!empty($transmission)) {
                        $auctionQuery->where('leads.transmission', 'LIKE', '%' . $transmission . '%');
                }
                if (!empty($type)) {
                        $auctionQuery->where('leads.engine_type', 'LIKE', '%' . $type . '%');
                }
                if (!empty($regis)) {
                        $auctionQuery->where('leads.registration_in', 'LIKE', $regis . '%');
                }
                $currentTime = date('H:i:s');

                // $auctionQuery->whereRaw("CAST(REPLACE(REPLACE(REPLACE(leads.km_driven,' km', ''), 'k', ''), ',', '') AS SIGNED) BETWEEN $min AND $max");

                $auctionQuery->orderByRaw("CASE WHEN CONCAT(auctions.start_date, ' ', auctions.end_time) <= ? THEN 1 ELSE 0 END, auctions.id DESC", [$currentDateTime]);

                $auctions = $auctionQuery->get();

                $data = ['auction' => [], 'base_url' => "https://crm.unificars.com/uploads/inpectedImages/"];

                if ($auctions->isNotEmpty()) {
                        $leadIds = $auctions->pluck('lead_id')->toArray();

                        $inspectDetails = InspectDetail::whereIn('lead_id', $leadIds)->get()->keyBy('lead_id');

                        // $inspectedImages = InspectedImage::whereIn('inspect_detail_id', $inspectDetails->pluck('id'))
                        //         ->whereIn('title', [
                        //                 'Front Main', 'Front Left', 'Rear Main', 'Rear Right', 'LHS Rear Door',
                        //                 'LHS B Pillar', 'Spare Tyre', 'RHS A Pillar', 'LHS C Pillar', 'Dicky Door',
                        //                 'RHS Tailight', 'RHS Headlight', 'Interior From Rear Right', 'LHS Apron',
                        //                 'RHS Apron', 'Interior Back Seat', 'Interior From Right', 'Roof', 'Front Bumper',
                        //                 'LHS A Pillar', 'Odometer', 'LHS Running Border', 'RHS Running Border', 'Windsheild Rear'
                        //         ])
                        //         ->select('image', 'title', 'inspect_detail_id')
                        //         ->orderBy('title', 'asc')
                        //         ->get()
                        //         ->groupBy('inspect_detail_id');

                        $inspectedImages = InspectedImage::whereIn('inspect_detail_id', $inspectDetails->pluck('id'))
                                ->whereIn('title', [
                                        'Front Main',
                                        'Front Left',
                                        'Rear Main',
                                        'Rear Right'

                                ])
                                ->select('image', 'title', 'inspect_detail_id')
                                ->orderBy('title', 'asc')
                                ->get()
                                ->groupBy('inspect_detail_id');



                        foreach ($auctions as $auction) {
                                $inspect = $inspectDetails[$auction->lead_id] ?? null;
                                if (!$inspect) {
                                        continue;
                                }
                                $getkm = InspectDetail::where('lead_id', $auction->lead_id)->select('km_driven')->first();


                                $images = $inspectedImages[$inspect->id] ?? collect();
                                $imageArray = $images->map(function ($image) {
                                        $url = strpos($image->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false
                                                ? str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $image->image)
                                                : url('uploads/inpectedImages/' . $image->image);

                                        return ['image' => $url, 'title' => $image->title ?? ''];
                                })->toArray();

                                // Ensure "Front Main" images come first
                                usort($imageArray, function ($a, $b) {
                                        return ($a['title'] === 'Front Main') ? -1 : (($b['title'] === 'Front Main') ? 1 : 0);
                                });

                                $mandate = !empty($inspect->manufacturing_date)
                                        ? (strpos($inspect->manufacturing_date, '/') !== false ? $inspect->manufacturing_date : date('m/Y', strtotime($inspect->manufacturing_date)))
                                        : '';

                                $rccondition = match ($inspect->rc_availibility) {
                                        'Orignal Condition', 'Ok' => 'Original',
                                        'Not Ok' => 'Lost',
                                        'Duplicate' => 'Duplicate',
                                        default => 'Original',
                                };

                                $lead = [
                                        'id' => $auction->lead_id ?? '',
                                        'unc' => $auction->unique_id ?? '',
                                        'brand' => $auction->brand ?? '',
                                        'model' => $auction->model ?? '',
                                        'colour' => $auction->colour ?? '',
                                        'km_driven' => $getkm->km_driven ?? '',
                                        'city' => $auction->city ?? '',
                                        'ownership' => $auction->ownership ?? '',
                                        'engine_type' => $auction->engine_type ?? '',
                                        'registration_in' => substr($inspect->registration_number, 0, 4) . 'XXX' ?? '',
                                        'transmission' => $auction->transmission ?? '',
                                        'engine_rating' => $inspect->engine_rating ?? '',
                                        'car_type' => $inspect->car_type ?? '',
                                        'rc_availibility' => $rccondition,
                                        'manufacturing_date' => $mandate,
                                        'final_comment' => $inspect->final_comment ?? '',
                                        'structural_damage' => isset($inspect->structural_damage) ? ($inspect->structural_damage != 'No Structural damage' ? 'Accidental' : 'Non Accidental') : ''
                                ];

                                $myhigh = 2;
                                $mybid = DB::table('bid_amounts')->where('auction_id', $auction->id)->where('dealer_id', $request->user_id)->first();
                                $highestbid = '';
                                if ($mybid) {
                                        $exist = DB::table('bid_amounts')->where('auction_id', $auction->id)->orderBy('id', 'desc')->first();
                                        if ($exist && $exist->auction_amount != null) {
                                                $highestbid = $exist->auction_amount;
                                                $myhigh = $exist->dealer_id == $request->user_id ? 1 : 0;
                                        }
                                } else {
                                        $exist = DB::table('bid_amounts')->where('auction_id', $auction->id)->orderBy('id', 'desc')->first();
                                        if ($exist && $exist->auction_amount != null) {
                                                $highestbid = $exist->auction_amount;
                                        }
                                }

                                $lead['images'] = $imageArray;

                                $data['auction'][] = [
                                        "id" => $auction->id,
                                        "fmv_amount" => $auction->fmv_amount,
                                        "auction_id" => $auction->auction_id,
                                        "highest_bid" => empty($highestbid) ? $auction->ancheramount : $highestbid,
                                        "lead_id" => $auction->lead_id,
                                        'my_highest' => $myhigh,
                                        "ancherpercentage" => $auction->ancherpercentage,
                                        "ancheramount" => $auction->ancheramount,
                                        "start_date" => $auction->start_date,
                                        "start_time" => date('H:i:s', strtotime($auction->start_time)),
                                        "end_time" => date('H:i:s', strtotime($auction->end_time)),
                                        "step_price" => $auction->step_price,
                                        "created_at" => $auction->created_at,
                                        "updated_at" => $auction->updated_at,
                                        "lead" => $lead
                                ];
                        }
                }

                return response(['code' => 200, 'message' => 'Successfully Found', 'data' => $data]);
        }




        public function fetch_ocb_data()
        {

                $auction =  Auction::join('leads', 'leads.id', 'auctions.lead_id')->where('readed', 0)->whereDate('ocb_send_date', '!=', '')->where('ocb', 1)->select('auctions.*', 'leads.*', 'leads.id as LID', 'auctions.id as AID')->orderby('ocb_send_date', 'desc')->get();


                // $auction = Auction::with(['lead' => function ($q) {
                //         return $q->where('status', 'Auction')->get();
                // }])->where('ocb', '1')->where('readed', 0)->orderby('id', 'desc')->get();

                $new = [];

                if (!empty($auction)) {
                        foreach ($auction as $value) {

                                if (!empty($value->lead)) {



                                        $inspect = InspectDetail::where('lead_id', $value->lead_id)->first();
                                        $images = InspectedImage::where('inspect_detail_id', $inspect->id)->whereIn('title', [
                                                'Front Main',
                                                'Front Left',
                                                'Rear Main',
                                                'Rear Right'

                                        ])->select('image', 'title')->limit('4')->cursor();
                                        $newimagearray = [];
                                        foreach ($images as $newimageslist) {

                                                if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                                }

                                                array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title ?? '']);



                                                // array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image, 'title' => $newimageslist->title]);
                                        }
                                        $rccondition = match ($inspect->rc_availibility) {
                                                'Orignal Condition', 'Ok' => 'Original',
                                                'Not Ok' => 'Lost',
                                                'Duplicate' => 'Duplicate',
                                                default => 'Original',
                                        };


                                        $lead['id']  = $value->LID ?? '';
                                        $lead['brand'] = $value->brand ?? '';
                                        $lead['model'] = $value->model ?? '';
                                        $lead['colour'] = $value->colour ?? '';

                                        $lead['km_driven'] = $value->km_driven ?? '';
                                        $lead['city'] = $value->city ?? '';
                                        $lead['ownership'] = $value->ownership ?? '';
                                        $lead['rc_availibility'] = $rccondition ?? '';
                                        $lead['engine_type'] = $value->engine_type ?? '';
                                        $lead['registration_in'] = $value->registration_in ?? '';
                                        $lead['transmission'] = $value->transmission ?? '';
                                        $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                        $lead['car_type'] = $inspect->car_type ?? '';
                                        $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                        $lead['images'] = $newimagearray;
                                        if ($inspect->structural_damage != '') {
                                                if ($inspect->structural_damage == 'No Structural damage') {
                                                        $lead['structural_damage'] = 'Non Accidental';
                                                } else {
                                                        $lead['structural_damage'] = ' Accidental';
                                                }
                                        } else {
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                        }

                                        array_push($new, array(
                                                "id" => $value->AID,
                                                "auction_id" => $value->auction_id,
                                                "lead_id" => $value->lead_id,
                                                "closure_amount" => $value->closure_amount,
                                                "created_at" => $value->created_at,
                                                "updated_at" => $value->updated_at,
                                                "lead" => $lead,
                                        ));
                                }
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                if (!empty($auction)) {
                        return response(['code' => 200, 'message' => 'Fetching OCB Data', 'data' => $data]);
                } else {
                        $data = array();
                        return response(['code' => 400, 'message' => 'Fetching OCB Data', 'data' => $data]);
                }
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
                        $inspect = InspectDetail::where('lead_id', $auction->lead_id)->first();

                        // $exist = DB::table('bid_amounts')->where('auction_id', $request->auction_id)->orderBy('id','desc')->select('*')->first();

                        $data['id'] = $auction->id;
                        $data['fmv_amount'] = $auction->fmv_amount;
                        $data['auction_id'] = $auction->auction_id;
                        $data['lead_id'] = $auction->lead_id;
                        $data['ancherpercentage'] = $auction->ancherpercentage;
                        $data['ancheramount'] = $auction->ancheramount;
                        $data['start_date'] = $auction->start_date;
                        $data['start_time'] = date('H:i:s', strtotime($auction->start_time));
                        $data['end_time'] = date('H:i:s', strtotime($auction->end_time));
                        $data['step_price'] = $auction->step_price;
                        $data['created_at'] = $auction->created_at;
                        $data['updated_at'] = $auction->updated_at;


                        $myhigh = 2;
                        $mybid = DB::table('bid_amounts')->where('auction_id', $auction->id)->where('dealer_id', $request->user_id)->first();
                        $highestbid = '';
                        if ($auction->readed == 0) {
                                if (!empty($mybid)) {
                                        $exist =   DB::table('bid_amounts')->where('auction_id', $auction->id)->orderby('id', 'desc')->first();

                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                        if (!empty($exist)) {
                                                if ($exist->auction_amount != null) {
                                                        $highestbid = $exist->auction_amount;

                                                        if ($exist->dealer_id == $request->user_id) {
                                                                $myhigh = 1;
                                                        } else {
                                                                $myhigh = 0;
                                                        }
                                                }
                                        }
                                } else {
                                        $exist =   DB::table('bid_amounts')->where('auction_id', $auction->id)->orderby('id', 'desc')->first();

                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE  auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                        if (!empty($exist)) {
                                                if ($exist->auction_amount != null) {
                                                        $highestbid = $exist->auction_amount;
                                                }
                                        }
                                }
                        }

                        $data['my_highest'] = $myhigh;
                        $data['highest_bid'] =  empty($highestbid) ?  $auction->ancheramount : $highestbid;

                        $lead = DB::table('leads')->where('id', $auction->lead_id)->select('*')->first();

                        $data['brand'] = $lead->brand ?? '';
                        $data['model'] = $lead->model ?? '';
                        $data['colour'] = $lead->colour ?? '';
                        $data['km_driven'] = $lead->km_driven ?? '';
                        $data['city'] = $lead->city ?? '';
                        $data['ownership'] = $lead->ownership ?? '';
                        $data['engine_type'] = $lead->engine_type ?? '';
                        $data['registration_in'] = !empty($inspect->registration_number) ? substr($inspect->registration_number, 0, 4) . 'XXX' : '';
                        $data['transmission'] = $lead->transmission ?? '';
                        $data['engine_rating'] = $inspect->engine_rating ?? '';
                        $data['car_type'] = $inspect->car_type ?? '';
                        $data['structural_damage'] = $inspect->structural_damage ?? '';


                        return response(['code' => 200, 'message' => 'Successfully Found', 'data' => $data]);
                }
        }


        public function cardetail(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'auction_id' => 'required',
                ]);

                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                }

                $auction = Auction::where('id', $request->auction_id)->first();
                if (!$auction) {
                        return response()->json(['code' => 400, 'message' => 'No Lead Found']);
                }

                $inspect = InspectDetail::where('lead_id', $auction->lead_id)->first();
                $lead = DB::table('leads')->where('id', $auction->lead_id)->first();

                $myhigh = 2;
                $highestbid = '';

                $mybid = DB::table('bid_amounts')->where('auction_id', $auction->id)->where('dealer_id', $request->user_id)->first();

                if ($auction->readed == 0) {
                        $exist = DB::table('bid_amounts')->where('auction_id', $auction->id)->orderby('id', 'desc')->first();
                        if (!empty($exist) && $exist->auction_amount != null) {
                                $highestbid = $exist->auction_amount;
                                $myhigh = $exist->dealer_id == $request->user_id ? 1 : 0;
                        }
                }

                $data23 = [
                        'id' => $auction->id,
                        'fmv_amount' => $auction->fmv_amount,
                        'auction_id' => $auction->auction_id,
                        'lead_id' => $auction->lead_id,
                        'ancherpercentage' => $auction->ancherpercentage,
                        'ancheramount' => $auction->ancheramount,
                        'start_date' => $auction->start_date,
                        'start_time' => date('H:i:s', strtotime($auction->start_time)),
                        'end_time' => date('H:i:s', strtotime($auction->end_time)),
                        'step_price' => $auction->step_price,
                        'created_at' => $auction->created_at,
                        'updated_at' => $auction->updated_at,
                        'my_highest' => $myhigh,
                        'highest_bid' => empty($highestbid) ? $auction->ancheramount : $highestbid,
                        'brand' => $lead->brand ?? '',
                        'model' => $lead->model ?? '',
                        'colour' => $lead->colour ?? '',
                        'city' => $lead->city ?? '',
                        'ownership' => $lead->ownership ?? '',
                        'engine_type' => $lead->engine_type ?? '',
                        'registration_in' => !empty($inspect->registration_number) ? substr($inspect->registration_number, 0, 4) . 'XXX' : '',
                        'transmission' => $lead->transmission ?? '',
                        'engine_rating' => $inspect->engine_rating ?? '',
                        'car_type' => $inspect->car_type ?? '',
                        'final_comment' => $inspect->final_comment ?? '',
                        'structural_damage' => $inspect->structural_damage == 'No Structural damage' ? 'Non Accidental' : ($inspect->structural_damage ?? ''),
                        'rc_availibility' => $this->getRcAvailability($inspect->rc_availibility),
                        'manufacturing_date' => !empty($inspect->manufacturing_date) && strpos($inspect->manufacturing_date, '/') === false ? date('m/Y', strtotime($inspect->manufacturing_date)) : $inspect->manufacturing_date,
                        'km_driven' => $inspect->km_driven ?? '',
                ];

                $data = [
                        'lead' => [
                                'id' => $auction->lead_id,
                                'unique_id' => $lead->unique_id,
                                'brand' => $lead->brand,
                                'model' => $lead->model,
                                'colour' => $lead->colour,
                                'km_driven' => $lead->km_driven,
                                'ownership' => $lead->ownership,
                                'engine_type' => $lead->engine_type,
                                'registration_in' => $lead->registration_in
                        ],
                        'exterior' => $this->getImages2($inspect->id, 'exterior'),
                        'interior' => $this->getImages2($inspect->id, 'interior'),
                        'auctiondetail' => $data23,
                        'detaiapi' => $this->getDetailApi($inspect),
                        'images' => $this->getImages2($inspect->id),
                ];

                return response()->json(['code' => 200, 'message' => 'Successfully Found', 'data' => $data]);
        }







        private function getImages2($inspectId, $type = null)
        {
                $query = InspectedImage::where('inspect_detail_id', $inspectId);
                $titles = [];

                if ($type === 'exterior') {
                        $titles = [
                                'Front Bumper',
                                'Rear Bumper',
                                'Roof',
                                'Bonnet Hood',
                                'LHS Fender',
                                'RHS Fender',
                                'RHS Quarter Panel',
                                'LHS Quarter Panel',
                                'LHS Front Door',
                                'LHS Rear Door',
                                'RHS Front Door',
                                'RHS Rear Door',
                                'LHS Front Tyre',
                                'RHS Front Tyre',
                                'Spare Tyre',
                                'Grill',
                                'LHS Headlight',
                                'RHS Headlight',
                                'RHS Taillight',
                                'LHS Taillight',
                                'Windsheild Rear',
                                'Upper Cross Member',
                                'Lower Cross Member',
                                'RHS A Pillar',
                                'RHS B Pillar',
                                'RHS C Pillar',
                                'LHS A Pillar',
                                'LHS B Pillar',
                                'LHS C Pillar',
                                'Boot Floor',
                                'ORVM RHS',
                                'ORVM LHS'
                        ];
                } elseif ($type === 'interior') {
                        $titles = [
                                'Odometer',
                                'Interior From Rear Right',
                                'Interior Back Seat',
                                'Interior From Right',
                                'LHS Appron Leg',
                                'RHS Appron Leg',
                                'LHS Appron',
                                'RHS Appron',
                                'Lower Cross Member'
                        ];
                } else {
                        $titles = [
                                'Front Main',
                                'Front Left',
                                'Rear Main',
                                'Rear Right',
                                'Dicky Door'
                        ];
                }

                return $query->whereIn('title', $titles)
                        ->select('image', 'title')
                        ->get()
                        ->map(function ($image) {
                                $url = $this->getImageUrl($image->image);
                                return ['image' => $url, 'title' => $image->title];
                        })
                        ->toArray();
        }

        private function getImageUrl($image)
        {
                if (strpos($image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                        return str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $image);
                }
                return 'https://crm.unificars.com/uploads/inpectedImages/' . $image;
        }

        private function getRcAvailability($rcAvailibility)
        {
                switch ($rcAvailibility) {
                        case 'Orignal Condition':
                                return 'Original';
                        case 'Not Ok':
                                return 'Lost';
                        case 'Ok':
                                return 'Original';
                        case 'Duplicate':
                                return 'Duplicate';
                        default:
                                return 'Original';
                }
        }

        private function getDetailApi($inspect)
        {
                return [
                        $this->createCategory('Document', 'file-outline', [], $this->getDocumentDetails($inspect)),
                        $this->createCategory('Exterior', 'file-outline', [
                                ['name' => 'Exterior Panel', 'car_detail' => $this->getExteriorPanels($inspect)],
                                ['name' => 'Pillars', 'car_detail' => $this->getPillars($inspect)],
                                ['name' => 'Tyres', 'car_detail' => $this->getTyres($inspect)],
                                ['name' => 'Windshield & Lights', 'car_detail' => $this->getWindshieldAndLights($inspect)]
                        ], []),
                        $this->createCategory('Engine', 'file-outline', [], $this->getEngineDetails($inspect)),
                        $this->createCategory('AC', 'file-outline', [], $this->getAcDetails($inspect)),
                        $this->createCategory('Steering', 'file-outline', [], $this->getSteeringDetails($inspect)),
                        $this->createCategory('Final Overview', 'file-outline', [], $this->getFinalOverview($inspect)),
                ];
        }

        private function createDetail($name, $status, $condition, $image = [], $video = '')
        {
                return [
                        'name' => $name,
                        'status' => $status,
                        'condition' => $condition,
                        'image' => $image,
                        'video' => $video,
                ];
        }

        private function createCategory($name, $iconName, $subpart, $carDetails)
        {
                return [
                        'name' => $name,
                        'icon_name' => $iconName,
                        'subpart' => $subpart,
                        'car_details' => $carDetails,
                ];
        }

        private function getDocumentDetails($inspect)
        {
                if (strpos($inspect->registration_date, '/') !== false) {
                        $registration = date('Y-M', strtotime(str_replace('/', '-', $inspect->registration_date)));
                } else {
                        $registration = $inspect->registration_date ? date('Y-M', strtotime($inspect->registration_date)) : 'Not Available';
                }

                return [
                        $this->createDetail('RC Availability', 'Ok', $inspect->rc_availibility, []),
                        $this->createDetail('Registration', 'Ok', $registration !== 'Not Available' ? $registration : 'Not Available', []),
                        $this->createDetail('Insurance type', $inspect->insaurance_availibility, $inspect->insaurance_availibility_condition, []),
                        $this->createDetail('Insurance Validity', 'ok', (!empty($inspect->insaurance_validity) && ($inspect->insaurance_validity != 0)) ?  date('d-m-Y', strtotime($inspect->insaurance_validity)) : 'Not Valid', []),
                        $this->createDetail('RC Mismatch ', $inspect->mismatched_in_rc ?? '', $inspect->mismatched_in_rc ?? '', []),
                        $this->createDetail('Loan Status ', $inspect->loan_status, $inspect->loan_status, []),
                        $this->createDetail('Car Segment', $inspect->car_type ?? '', $inspect->car_type ?? '', []),
                        $this->createDetail('Chasis number embossing', 'Ok', $inspect->chassis_number_error, []),
                        $this->createDetail('Duplicate Key', $inspect->duplicate_key ?? '', $inspect->duplicate_key ?? '', []),
                ];
        }

        private function getExteriorPanels($inspect)
        {
                $images = InspectedImage::where('inspect_detail_id', $inspect->id)
                        ->whereIn('title', [
                                'Front Bumper',
                                'Rear Bumper',
                                'Bonnet',
                                'LHS Fender',
                                'RHS Fender',
                                'LHS Front Door',
                                'LHS Rear Door',
                                'RHS Front Door',
                                'RHS Rear Door',
                                'LHS Quarter Panel',
                                'RHS Quarter Panel',
                                'Boot Floor',
                                'Roof',
                                'LHS Appron',
                                'RHS Appron',
                                'LHS Appron Leg',
                                'RHS Appron Leg',
                                'LHS Running Board',
                                'RHS Running Board',
                                'Firewall',
                                'Dicky Door',
                                'Upper Cross Member',
                                'Bonet Hood',
                                'LHS ORVM',
                                'RHS ORVM'
                        ])
                        ->groupBy('title')
                        ->get(['image', 'title']);

                $statusConditionMap = [
                        'Front Bumper' => ['bumper_front_status', 'bumper_front_condition'],
                        'Rear Bumper' => ['bumper_rear_status', 'bumper_rear_condition'],
                        'LHS Fender' => ['fender_lhs_status', 'fender_lhs_condition'],
                        'RHS Fender' => ['fender_rhs_status', 'fender_rhs_condition'],
                        'LHS Front Door' => ['door_lhs_front_status', 'door_lhs_front_condition'],
                        'LHS Rear Door' => ['door_lhs_rear_status', 'door_lhs_rear_condition'],
                        'RHS Front Door' => ['door_rhs_front_status', 'door_rhs_front_condition'],
                        'RHS Rear Door' => ['door_rhs_rear_status', 'door_rhs_rear_condition'],
                        'LHS Quarter Panel' => ['quarter_panel_lhs_status', 'quarter_panel_lhs_condition'],
                        'RHS Quarter Panel' => ['quarter_panel_rhs_status', 'quarter_panel_rhs_condition'],
                        'Boot Floor' => ['boot_floor_status', 'boot_floor_condition'],
                        'Roof' => ['roof_subpart_status', 'roof_subpart_condition'],
                        'LHS Appron' => ['lhs_appron_status', 'lhs_appron_condition'],
                        'RHS Appron' => ['rhs_appron_status', 'rhs_appron_condition'],
                        'LHS Appron Leg' => ['lhs_appron_leg_status', 'lhs_appron_leg_condition'],
                        'RHS Appron Leg' => ['rhs_appron_leg_status', 'rhs_appron_leg_condition'],
                        'LHS Running Board' => ['running_border_lhs_status', 'running_border_lhs_condition'],
                        'RHS Running Board' => ['running_border_rhs_status', 'running_border_rhs_condition'],
                        'Firewall' => ['firewall_status', 'firewall_condition'],
                        'Upper Cross Member' => ['upper_cross_member_boonet_status', 'upper_cross_member_boonet_condition'],
                        'Dicky Door' => ['dicky_boot_door_status', 'dicky_boot_door_condition'],
                        'Bonet Hood' => ['boonet_subpart_status', 'boonet_subpart_condition'],
                        'RHS ORVM' => ['orvm_rhs_status', 'orvm_rhs_condition'],
                        'LHS ORVM' => ['orvm_rhs_status', 'orvm_rhs_condition'],
                ];

                return $images->map(function ($image) use ($inspect, $statusConditionMap) {
                        list($statusField, $conditionField) = $statusConditionMap[$image->title];
                        $status = $inspect->$statusField ?? 'Not Ok';
                        $condition = $inspect->$conditionField ?? 'Dented, Faded, Repainted, Repaired, Scratched';

                        return $this->createDetail($image->title, $status, $condition, [['image' => $this->getImageUrl($image->image)]]);
                })->toArray();
        }

        private function getPillars($inspect)
        {
                $pillarTitles = ['LHS A Pillar', 'LHS B Pillar', 'LHS C Pillar', 'RHS A Pillar', 'RHS B Pillar', 'RHS C Pillar'];
                // $pillarImages = InspectedImage::where('inspect_detail_id', $inspect->id)
                //         ->
                //         ->whereIn('title', $pillarTitles)
                //         ->pluck('image', 'title');

                $pillarImages = InspectedImage::where('inspect_detail_id', $inspect->id)
                        ->whereIn('title', $pillarTitles)
                        ->distinct()
                        ->get(['title', 'image'])
                        ->pluck('image', 'title');

                $statusConditionMap = [
                        'LHS A Pillar' => ['pillar_lhs_a_status', 'pillar_lhs_a_condition'],
                        'LHS B Pillar' => ['pillar_lhs_b_status', 'pillar_lhs_b_condition'],
                        'LHS C Pillar' => ['pillar_lhs_c_status', 'pillar_lhs_c_condition'],
                        'RHS A Pillar' => ['pillar_rhs_a_status', 'pillar_rhs_a_condition'],
                        'RHS B Pillar' => ['pillar_rhs_b_status', 'pillar_rhs_b_condition'],
                        'RHS C Pillar' => ['pillar_rhs_c_status', 'pillar_rhs_c_condition']
                ];

                $pillarDetails = [];
                foreach ($pillarTitles as $title) {
                        list($statusField, $conditionField) = $statusConditionMap[$title];
                        $status = $inspect->$statusField ?? '21212';
                        $condition = $inspect->$conditionField ?? '';

                        $image = [];
                        if ($pillarImages->has($title)) {
                                $image[] = ['image' => $this->getImageUrl($pillarImages[$title])];
                        }

                        $pillarDetails[] = $this->createDetail($title, $status, $condition, $image, '');
                }

                return $pillarDetails;
        }

        private function getTyres($inspect)
        {
                $tyreImages = InspectedImage::where('inspect_detail_id', $inspect->id)
                        ->whereIn('title', ['LHS Front Tyre', 'RHS Front Tyre', 'LHS Rear Tyre', 'RHS Rear Tyre'])
                        ->distinct()
                        ->get(['title', 'image'])

                        ->pluck('image', 'title');

                $tyreDetails = [
                        'LHS Front Tyre' => ['tyre_lhs_front_status', 'tyre_lhs_front_condition'],
                        'RHS Front Tyre' => ['tyre_rhs_front_status', 'tyre_rhs_front_condition'],
                        'LHS Rear Tyre' => ['tyre_lhs_rear_status', 'tyre_lhs_rear_condition'],
                        'RHS Rear Tyre' => ['tyre_rhs_rear_status', 'tyre_rhs_rear_condition']
                ];

                return collect($tyreDetails)->map(function ($fields, $title) use ($inspect, $tyreImages) {
                        list($statusField, $conditionField) = $fields;
                        $status = $inspect->$statusField ?? '';
                        $condition = ($inspect->$conditionField ?? '') . ' ' . (strpos($status, 'mm') === false ? $status . ' mm' : '');
                        $image = $tyreImages->has($title) ? [['image' => $this->getImageUrl($tyreImages[$title])]] : [];

                        return $this->createDetail($title, $status, $condition, $image);
                })->values()->toArray(); // Use values() to ensure the collection is converted to an array without keys
        }

        private function getWindshieldAndLights($inspect)
        {
                $windshieldAndLightsImages = InspectedImage::where('inspect_detail_id', $inspect->id)
                        ->whereIn('title', ['Windshield Front', 'Windshield Rear', 'LHS Headlight', 'RHS Headlight', 'LHS Tailight', 'RHS Tailight', 'LHS FOG', 'RHS FOG'])
                        ->distinct()
                        ->get(['title', 'image'])
                        ->pluck('image', 'title');

                $imageFields = [
                        'Windshield Front' => 'windshield_front',
                        'Windshield Rear' => 'windshield_rear',
                        'LHS Headlight' => 'light_lhs_headlight',
                        'RHS Headlight' => 'light_rhs_headlight',
                        'LHS Tailight' => 'light_lhs_taillight',
                        'RHS Tailight' => 'light_rhs_taillight',
                        'LHS FOG' => 'light_lhs_fog_light',
                        'RHS FOG' => 'light_rhs_fog_light'
                ];

                return collect($imageFields)->map(function ($field, $title) use ($inspect, $windshieldAndLightsImages) {
                        $statusField = $field . '_status';
                        $conditionField = $field . '_condition';

                        $status = $inspect->$statusField ?? 'Ok';
                        $condition = $inspect->$conditionField ?? '';

                        $image = $windshieldAndLightsImages->has($title) ? [['image' => $this->getImageUrl($windshieldAndLightsImages[$title])]] : [];

                        return $this->createDetail($title, $status, $condition, $image);
                })->values()->toArray(); // Use values() to ensure the collection is converted to an array without keys
        }

        private function getEngineDetails($inspect)
        {
                $details = [
                        'Engine' => ['electrical_transmission_engine_status', 'electrical_transmission_engine_condition'],
                        'Battery' => ['electrical_transmission_battery_status', 'electrical_transmission_battery_condition'],
                        'Engine Oil Level Dipstick' => ['electrical_transmission_engine_oil_level_dipstick_status', 'electrical_transmission_engine_oil_level_dipstick_condition'],
                        'Engine Oil' => ['electrical_transmission_engine_oil_status', 'electrical_transmission_engine_oil_condition'],
                        'Coolant' => ['electrical_transmission_coolant_status', 'electrical_transmission_coolant_condition'],
                        'Radiator' => ['radiator_status', 'radiator_condition'],
                        'Radiator Fan' => ['radiator_fan_status', 'radiator_fan_condition'],
                        'Engine Mounting' => ['electrical_transmission_engine_mounting_status', 'electrical_transmission_engine_mounting_condition'],
                        'Exhaust Smoke' => ['electrical_transmission_exhaust_smoke_status', 'electrical_transmission_exhaust_smoke_condition'],
                        'Engine Permissible Blow by (Back Compression)' => ['electrical_transmission_engine_permissible_status', 'electrical_transmission_engine_permissible_condition'],
                        'Clutch' => ['electrical_transmission_clutch_status', 'electrical_transmission_clutch_condition'],
                        'Engine Video' => ['engine_video_status', 'engine_video_condition', 'engine_video_url']
                ];

                return collect($details)->map(function ($fields, $title) use ($inspect) {
                        list($statusField, $conditionField, $urlField) = array_pad($fields, 3, null);
                        $status = $inspect->$statusField ?? 'Ok';
                        $condition = $inspect->$conditionField ?? 'Ok';
                        $url = '';

                        if ($title === 'Engine Video') {
                                $urlName = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', $title)->first();
                                if (!empty($urlName)) {
                                        if (strpos($urlName->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $urlName->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $urlName->image;
                                        }
                                }
                        }

                        return $this->createDetail($title, $status, $condition, [], $url ?  $url : "");
                })->values()->toArray(); // Use values() to ensure the collection is converted to an array without keys
        }


        private function getAcDetails($inspect)
        {
                return [
                        $this->createDetail(
                                'AC Cooling',
                                $inspect->air_coditioning_ac_cooling_status ?? '',
                                $inspect->air_coditioning_ac_cooling_condition ?? '',
                                [],
                                ''
                        ),
                        $this->createDetail(
                                'AC Heater',
                                $inspect->air_coditioning_heater_status ?? '',
                                $inspect->air_coditioning_heater_condition ?? '',
                                [],
                                ''
                        ),
                        $this->createDetail(
                                'Climate Control AC',
                                $inspect->air_coditioning_climate_control_ac_status ?? '',
                                $inspect->air_coditioning_climate_control_ac_condition ?? '',
                                [],
                                ''
                        )
                ];
        }

        private function getSteeringDetails($inspect)
        {
                return [
                        $this->createDetail(
                                'Steering',
                                $inspect->steering_suspension_brakes_steering_status ?? '',
                                $inspect->steering_suspension_brakes_steering_condition ?? '',
                                [],
                                ''
                        ),
                        $this->createDetail(
                                'Suspension',
                                $inspect->steering_suspension_brakes_suspension_status ?? '',
                                $inspect->steering_suspension_brakes_suspension_condition ?? '',
                                [],
                                ''
                        ),
                        $this->createDetail(
                                'Brake',
                                $inspect->steering_suspension_brakes_braks_status ?? '',
                                $inspect->steering_suspension_brakes_braks_condition ?? '',
                                [],
                                ''
                        )
                ];
        }

        private function getFinalOverview($inspect)
        {
                return [
                        $this->createDetail('Final Overview', '', $inspect->final_comment ?? 'No final comment provided', [])
                ];
        }







        public function cardetailweb(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'lead_id' => 'required',
                        'assured' => 'required'
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        $leads =  Lead::where('id', $request->lead_id)->select('id', 'unique_id', 'brand', 'model', 'colour', 'km_driven', 'ownership', 'engine_type', 'registration_in', 'cwebsite_price', 'website_price', 'refurbished_price')->first();

                        if (!empty($leads)) {
                                $inspect = InspectDetail::where('lead_id', $request->lead_id)->first();

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                        //  $query->where('title', 'like', '%Front Main%')
                                        //          ->orwhere('title', 'like', '%Front Left%')
                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                        $query->where('title', 'Front Main')
                                                ->orwhere('title', 'Front Left')
                                                ->orWhere('title', 'Rear Main')
                                                ->orWhere('title', 'Rear Right');
                                })->select('image')->limit('5')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {


                                        $url = strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false ?
                                                str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image) :
                                                'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;






                                        array_push($newimagearray, ['image' => $url]);
                                }


                                // website  ima
                                $webimages =  DB::table('websites')->where('lead_id', $request->lead_id)->where('title', 'exterior')->select('image')->get();
                                $newimagearray1 = [];
                                foreach ($webimages as $webimageslist) {


                                        $url = strpos($webimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false ?
                                                str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $webimageslist->image) :
                                                'https://crm.unificars.com/uploads/inpectedImages/' . $webimageslist->image;

                                        array_push($newimagearray1, ['image' => $url]);
                                }

                                $leadsss = [];
                                if ($request->assured == 1) {
                                        $price =  $leads->website_price;
                                } else {
                                        $price =  $leads->cwebsite_price;
                                }

                                array_push($leadsss, [
                                        'refurbished_price' => $leads->refurbished_price,
                                        'Colour' => $leads->colour,
                                        'Brand' => $leads->brand ?? '',
                                        'Model' => $leads->model ?? '',
                                        'Registration In' => $leads->registration_in ?? '',
                                        'Ownership' => $leads->ownership ?? '',
                                        'Km Driven' => $leads->km_driven ?? '',
                                        'Amount' => $price ?? '',
                                        'Fuel Type' => $leads->engine_type ?? '',
                                        'varient' => $inspect->varient ?? '',
                                        'unique_code' => $leads->unique_id ?? '',
                                        'transmission' => $leads->transmission ?? 'Manual',
                                        'manufacturing_date' => !empty($inspect->manufacturing_date) && strpos($inspect->manufacturing_date, '/') === false ? date('m/Y', strtotime($inspect->manufacturing_date)) : $inspect->manufacturing_date,
                                        'registration_year' => $inspect->registration_date ?? '',
                                        'rto' => $inspect->rto ?? '',
                                        'insaurance' => $inspect->insaurance_availibility_condition ?? '',
                                        'engine_rating' => $inspect->engine_rating ?? '',
                                        'spare_key' => $inspect->tyre_spare_status ?? '',
                                        'unique_id' => $leads->unique_id ?? '',





                                ]);

                                $data['lead'] =  $leadsss;

                                if ($request->assured == 1) {
                                        $newimagearray = [];
                                } else {
                                        $newimagearray1 = [];
                                }



                                // get the features
                                $features = [];
                                $specifications = [];

                                $featuresscheck = DB::table('features')->where('lead_id', $request->lead_id)->first();
                                $specificationscheck = DB::table('specification')->where('lead_id', $request->lead_id)->first();
                                if (!empty($featuresscheck)) {
                                        $inertiroarray['comfort_and_convenience'] = [



                                                ['name' => 'Power Streeing', 'power_streeing' => $featuresscheck->power_streeing],
                                                ['name' => 'Power Window Front', 'power_window_front' => $featuresscheck->power_window_front],
                                                ['name' => 'Remote Trunk Opener', 'remote_trunk_opener' => $featuresscheck->remote_trunk_opener],
                                                [
                                                        'name' => 'Rempte Fuel Lid Opener',
                                                        'remote_fuel_lid_opener' => $featuresscheck->remote_trunk_opener
                                                ],
                                                [
                                                        'name' => 'Rear Seat Headrest',
                                                        'rear_seat_headrest' => $featuresscheck->rear_seat_headrest
                                                ]
                                        ];

                                        $inertiroarray['interior'] = [
                                                [
                                                        'name' => 'Air Conditioner',
                                                        'air_conditioner' => $featuresscheck->air_conditioner,
                                                ],
                                                [
                                                        'name' => 'Heater',
                                                        'heater' => $featuresscheck->heater
                                                ],
                                                [
                                                        'name' => 'Fabric Upnolstery',
                                                        'fabric_upholstery' => $featuresscheck->fabric_upholstery
                                                ],
                                                [
                                                        'name' => 'Glove Compartment',
                                                        'glove_compartment' => $featuresscheck->glove_compartment
                                                ],
                                                [
                                                        'name' => 'Digital Clock',
                                                        'digital_clock' => $featuresscheck->digital_clock
                                                ],
                                                [
                                                        'name' => 'Dual Tone Dashboard',
                                                        'dual_tone_dashboard' => $featuresscheck->dual_tone_dashboard
                                                ],

                                        ];
                                        $inertiroarray['exterior'] = [
                                                [
                                                        'name' => 'Adjustable Headlights',
                                                        'adjustable_head_lights' => $featuresscheck->adjustable_head_lights,
                                                ],
                                                [
                                                        'name' => 'Manually Adjustable Exterior Rear View',
                                                        'manually_adjustable_exterior_rear_view' => $featuresscheck->manually_adjustable_exterior_rear_view
                                                ],
                                                [
                                                        'name' => 'Wheel Cover',
                                                        'wheel_covers' => $featuresscheck->wheel_covers
                                                ],
                                                [
                                                        'name' => 'Halogen Headlamps',
                                                        'halogen_headlamps' => $featuresscheck->halogen_headlamps
                                                ],


                                        ];
                                        $inertiroarray['safety'] = [
                                                [
                                                        'name' => 'Child Safety Locks',
                                                        'child_safety_locks' => $featuresscheck->child_safety_locks,
                                                ],
                                                [
                                                        'name' => 'Driver Air Bags',
                                                        'driver_air_bag' => $featuresscheck->driver_air_bag
                                                ],
                                                [
                                                        'name' => 'Passenger Side Rear View Mirror',
                                                        'passenger_side_rear_view_mirror' => $featuresscheck->passenger_side_rear_view_mirror
                                                ],
                                                [
                                                        'name' => 'Rear Seat Belts',
                                                        'rear_seat_belts' => $featuresscheck->rear_seat_belts
                                                ],
                                                [
                                                        'name' => 'Seat Belt Warning',
                                                        'seat_belt_warning' => $featuresscheck->seat_belt_warning
                                                ],
                                                [
                                                        'name' => 'Adjustable Seats',
                                                        'adjustable_seats' => $featuresscheck->adjustable_seats
                                                ],
                                                [
                                                        'name' => 'Engine Immoblizer',
                                                        'engine_immobilzer' => $featuresscheck->engine_immobilzer
                                                ],
                                                [
                                                        'name' => 'Crash Sensor',
                                                        'crash_sensor' => $featuresscheck->crash_sensor
                                                ],
                                                [
                                                        'name' => 'EBD',
                                                        'ebd' => $featuresscheck->ebd
                                                ],
                                                [
                                                        'name' => 'Speed Alert',
                                                        'speed_alert' => $featuresscheck->speed_alert
                                                ],
                                                [
                                                        'name' => 'No Of Airbags',
                                                        'no_of_airbags' => $featuresscheck->no_of_airbags
                                                ],


                                        ];
                                        array_push($features, $inertiroarray);
                                }
                                if (!empty($specificationscheck)) {
                                        $specarray['engine_and_tranmission'] = [



                                                [
                                                        'name' => 'Engine Type',
                                                        'engine_type' => $specificationscheck->engine_type
                                                ],
                                                ['name' => 'Displacement', 'displacement' => $specificationscheck->displacement],
                                                ['name' => 'Cylinder', 'cylinder' => $specificationscheck->cylinder],
                                                [
                                                        'name' => 'Turbo Charger',
                                                        'turbo_charger' => $specificationscheck->turbo_charger
                                                ],
                                                [
                                                        'name' => 'Super Charger',
                                                        'super_charger' => $specificationscheck->super_charger
                                                ]
                                        ];

                                        $specarray['dimensions_and_capacity'] = [
                                                [
                                                        'name' => 'Length',
                                                        'length' => $specificationscheck->length,
                                                ],
                                                [
                                                        'name' => 'Width',
                                                        'width' => $specificationscheck->width
                                                ],
                                                [
                                                        'name' => 'Height',
                                                        'height' => $specificationscheck->height
                                                ],
                                                [
                                                        'name' => 'Wheel Base',
                                                        'wheel_base' => $specificationscheck->wheel_base
                                                ],
                                                [
                                                        'name' => 'Front Tread',
                                                        'front_tread' => $specificationscheck->front_tread
                                                ],
                                                [
                                                        'name' => 'Rear Tread',
                                                        'rear_tread' => $specificationscheck->rear_tread
                                                ],
                                                [
                                                        'name' => 'Kerb Weight',
                                                        'kerb_weight' => $specificationscheck->kerb_weight
                                                ],

                                        ];
                                        $specarray['miscellaneous'] = [
                                                [
                                                        'name' => 'Gear Box',
                                                        'gear_box' => $specificationscheck->gear_box,
                                                ],
                                                [
                                                        'name' => 'Seating Capacity',
                                                        'seatin_capacity' => $specificationscheck->seatin_capacity
                                                ],
                                                [
                                                        'name' => 'Front Break Type',
                                                        'front_break_type' => $specificationscheck->front_break_type
                                                ],
                                                [
                                                        'name' => 'Doors',
                                                        'doors' => $specificationscheck->doors
                                                ],


                                        ];

                                        array_push($specifications, $specarray);
                                }




                                // end features



                                $data['images'] = $newimagearray;
                                $data['assuredimages'] = $newimagearray1;
                                $data['features'] = $features;
                                $data['specifications'] = $specifications;




                                $inspect = InspectDetail::where('lead_id', $request->lead_id)->select('*')->first();

                                $parts = $bumper_types = $pillar_det = $dicky_boot = $quarter_panel_det = $running_border_det = $bonnet_types = $roof_subpart_det = $fender_det = $door_det = $exterialarr1 = $interiorarr1 = [];

                                $data23['km_driven'] = $inspect->km_driven ?? '';


                                //bumper
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Front Bumper')->select('image')->cursor();


                                $titles = [
                                        'Front Bumper',
                                        'Rear Bumper',
                                        'Roof',
                                        'Bonnet Hood',
                                        'LHS Fender',
                                        'RHS Fender',
                                        'RHS Quarter Panel',
                                        'LHS Quarter Panel',
                                        'LHS Front Door',
                                        'LHS Rear Door',
                                        'RHS Front Door',
                                        'LHS Front Tyre',
                                        'RHS Front Tyre',
                                        'Spare Tyre',
                                        'Grill',
                                        'LHS Headlight',
                                        'RHS Headlight',
                                        'RHS Taillight',
                                        'LHS Headlight',
                                        'Windsheild Rear',
                                        'Upper Cross Member',
                                        'Lower Cross Member',
                                        'RHS A Pillar',
                                        'RHS B Pillar',
                                        'RHS C Pillar',
                                        'LHS A Pillar',
                                        'LHS B Pillar',
                                        'LHS C Pillar',
                                        'Bonnet Hood',
                                        'Boot Floor',

                                ];

                                $interiortitle = [
                                        'Odometer',
                                        'Interior From Rear Right',
                                        'Interior Back Seat',
                                        'Interior From Right',
                                        'LHS Appron Leg',
                                        'RHS Appron',
                                        'LHS Appron',
                                        'RHS Appron Leg',
                                        'Boot Floor',
                                        'Lower Cross Member',

                                ];

                                $exterialarr = InspectedImage::whereIn('title', $titles)->where('inspect_detail_id', $inspect->id) // Add the additional condition here
                                        ->groupBy('title')
                                        ->cursor();
                                $interiorarr = InspectedImage::whereIn('title', $interiortitle)->where('inspect_detail_id', $inspect->id) // Add the additional condition here
                                        ->groupBy('title')
                                        ->cursor();

                                foreach ($interiorarr as $interiorarrlist) {

                                        if (strpos($interiorarrlist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url =  $interiorarrlist->image;
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $interiorarrlist->image;
                                        }



                                        array_push($interiorarr1, ['image' => $url, 'title' => $interiorarrlist->title ?? '']);
                                }

                                foreach ($exterialarr as $exterialarrlist) {


                                        if (strpos($exterialarrlist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url =  $exterialarrlist->image;
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $exterialarrlist->image;
                                        }


                                        array_push($exterialarr1, ['image' =>  $url, 'title' => $exterialarrlist->title ?? '']);
                                }

                                $newimagearray = [];
                                $frontbumperimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        array_push($frontbumperimages, ['image' => $url]);
                                }

                                array_push($bumper_types, array('name' => 'Front', 'status' => $inspect->bumper_front_status, 'condition' => $inspect->bumper_front_condition, 'image' => $newimagearray));


                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Rear Bumper')->select('image')->cursor();
                                $newimagearray = [];
                                $rearbumperimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rearbumperimages, ['image' => $url]);
                                }
                                array_push($bumper_types, array('name' => 'Rear', 'status' => $inspect->bumper_rear_status, 'condition' => $inspect->bumper_rear_condition, 'image' => $newimagearray));
                                array_push($parts, array('name' => 'Bumper', 'types' => $bumper_types));
                                $insdet = array('part' => $parts);





                                // roof subpart
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Bonnet Hood')->select('image')->get();
                                $newimagearray = [];
                                $bonnetimagearray = [];
                                foreach ($images as $newimageslist) {
                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        array_push($bonnetimagearray, ['image' => $url]);
                                }
                                array_push($roof_subpart_det, array('name' => 'Roof Subpart', 'status' => $inspect->roof_subpart_status, 'condition' => $inspect->roof_subpart_condition, 'image' => $newimagearray));
                                array_push($parts, array('name' => 'Roof', 'types' => $roof_subpart_det));
                                $insdet = array('part' => $parts);




                                // door



                                // roof
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Dicky Door')->orwhere('title', 'Dicky Door / Boot Door')->select('image')->get();
                                $dickydoorimages = [];
                                $dickydoorimages1 = [];
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        array_push($dickydoorimages1, ['image' => $url]);
                                }





                                //door end


                                // fender
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS Fender')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsfenderimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }




                                        array_push($lhsfenderimages, ['image' => $url]);
                                }
                                array_push($fender_det, array('name' => 'Fender LHS', 'status' => $inspect->fender_lhs_status, 'condition' => $inspect->fender_lhs_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Fender')->select('image')->cursor();
                                $newimagearray = [];
                                $rhsfenderimages = [];

                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsfenderimages, ['image' => $url]);
                                }
                                array_push($fender_det, array('name' => 'Fender RHS', 'status' => $inspect->fender_rhs_status, 'condition' => $inspect->fender_rhs_condition, 'image' => $newimagearray));
                                array_push($parts, array('name' => 'Fender', 'types' => $fender_det));
                                $insdet = array('part' => $parts);


                                // door
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS  Rear Door')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsreardoorarray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsreardoorarray, ['image' => $url]);
                                }
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS  Front Door')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsfrontdoorarray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsfrontdoorarray, ['image' => $url]);
                                }
                                array_push($door_det, array('name' => 'Door LHS Front', 'status' => $inspect->door_lhs_front_status, 'condition' => $inspect->door_lhs_front_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS Rear Door')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsreardoorarray = [];

                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        array_push($lhsreardoorarray, ['image' => $url]);
                                }
                                array_push($door_det, array('name' => 'Door RHS Front', 'status' => $inspect->door_lhs_rear_status, 'condition' => $inspect->door_lhs_rear_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Front Door')->select('image')->get();
                                $newimagearray = [];
                                $rhsfrontdoorarray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        array_push($rhsfrontdoorarray, ['image' => $url]);
                                }
                                array_push($door_det, array('name' => 'Door LHS Rear', 'status' => $inspect->door_rhs_rear_status, 'condition' => $inspect->door_rhs_rear_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Rear Door')->select('image')->get();
                                $newimagearray = [];
                                $rhsreardoorarray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsreardoorarray, ['image' => $url]);
                                }
                                array_push($door_det, array(
                                        'name' => 'Door RHS Rear',
                                        'status' => $inspect->door_rhs_front_status,
                                        'condition' => $inspect->door_rhs_front_condition,
                                        'image' => $newimagearray
                                ));
                                array_push($parts, array('name' => 'Door', 'types' => $door_det));
                                $insdet = array('part' => $parts);


                                // lhs LHS Appron
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS Appron')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsapronimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsapronimages, ['image' => $url]);
                                }
                                // lhs RHS Appron
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Appron')->select('image')->cursor();
                                $newimagearray = [];
                                $rhsappronimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsappronimages, ['image' => $url]);
                                }

                                // LHS Appron Leg
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS Appron Leg')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsappronLEGimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsappronLEGimages, ['image' => $url]);
                                }
                                // RHS Appron Leg
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Appron Leg')->select('image')->cursor();
                                $newimagearray = [];
                                $rhsappronLEGimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsappronLEGimages, ['image' => $url]);
                                }


                                // pillars
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS A Piller')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsapillar = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsapillar, ['image' => $url]);
                                }
                                array_push($pillar_det, array('name' => 'Pillar LHS A', 'status' => $inspect->pillar_lhs_a_status, 'condition' => $inspect->pillar_lhs_a_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS B Piller')->select('image')->cursor();
                                $newimagearray = [];
                                $lhsbpillar = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsbpillar, ['image' => $url]);
                                }
                                array_push($pillar_det, array('name' => 'Pillar LHS B', 'status' => $inspect->pillar_lhs_b_status, 'condition' => $inspect->pillar_lhs_b_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS C Piller')->select('image')->cursor();
                                $newimagearray = [];
                                $lhscpillar = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhscpillar, ['image' => $url]);
                                }
                                array_push($pillar_det, array('name' => 'Pillar LHS C', 'status' => $inspect->pillar_lhs_c_status, 'condition' => $inspect->pillar_lhs_c_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS A Piller')->select('image')->cursor();
                                $newimagearray = [];
                                $rhsapillar = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsapillar, ['image' => $url]);
                                }
                                array_push($pillar_det, array('name' => 'Pillar RHS A', 'status' => $inspect->pillar_rhs_a_status, 'condition' => $inspect->pillar_rhs_a_condition, 'image' => $newimagearray));
                                $images = [];
                                $newimagearray = [];
                                $rhsbpillar = [];
                                foreach ($images as $newimageslist) {
                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsbpillar, ['image' =>  $url]);
                                }
                                array_push($pillar_det, array('name' => 'Pillar RHS B', 'status' => $inspect->pillar_rhs_b_status, 'condition' => $inspect->pillar_rhs_b_condition, 'image' => $newimagearray));
                                array_push($pillar_det, array('name' => 'Pillar RHS C', 'status' => $inspect->pillar_rhs_c_status, 'condition' => $inspect->pillar_rhs_c_condition, 'image' => $newimagearray));
                                array_push($pillar_det, array('name' => 'Pillar RHS Rear', 'status' => $inspect->pillar_rhs_rear_status, 'condition' => $inspect->pillar_rhs_rear_condition, 'image' => $newimagearray));
                                array_push($parts, array('name' => 'Pillars', 'types' => $pillar_det));
                                $insdet = array('part' => $parts);


                                // Running Border
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS  Running Border')->select('image')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($newimagearray, ['image' => $url]);
                                }

                                array_push($running_border_det, array('name' => 'Running Border LHS', 'status' => $inspect->running_border_lhs_status, 'condition' => $inspect->running_border_lhs_condition, 'image' => $newimagearray));

                                $dicky_boot = [];

                                // Windshield
                                $dicky_boot = [];
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Windsheild Rear')->select('image')->get();
                                $newimagearray = [];
                                $windsheildrearimages = [];
                                foreach ($images as $newimageslist) {
                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($windsheildrearimages, ['image' => $url]);
                                }
                                array_push($dicky_boot, array('name' => 'Windshield Front', 'status' => $inspect->windshield_front_status, 'condition' => $inspect->windshield_front_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Windsheild Front')->select('image')->get();
                                $newimagearray = [];
                                $winsheildfronimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($winsheildfronimages, ['image' => $url]);
                                }
                                array_push($dicky_boot, array('name' => 'Windshield Rear', 'status' => $inspect->windshield_rear_status, 'condition' => $inspect->windshield_rear_condition, 'image' => $newimagearray));
                                array_push($parts, array('name' => 'Windshield', 'types' => $dicky_boot));
                                $insdet = array('part' => $parts);



                                // Upper Cross Member Bonnet
                                $dicky_boot = [];
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS Headlight')->select('image')->get();
                                $newimagearray = [];
                                $lhshealightimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        array_push($lhshealightimages, ['image' => $url]);
                                }
                                array_push($dicky_boot, array('name' => 'Light LHS Headlight', 'status' => $inspect->light_lhs_headlight_status, 'condition' => $inspect->light_lhs_headlight_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS Tailight')->select('image')->get();
                                $newimagearray = [];
                                $lhstailightimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        array_push($lhstailightimages, ['image' => $url]);
                                }
                                array_push($dicky_boot, array('name' => 'Light LHS Taillight', 'status' => $inspect->light_lhs_taillight_stauts, 'condition' => $inspect->light_lhs_taillight_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Headlight')->select('image')->get();
                                $newimagearray = [];
                                $rhsheadlightimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsheadlightimages, ['image' => $url]);
                                }
                                array_push($dicky_boot, array('name' => 'Light RHS Headlight', 'status' => $inspect->light_rhs_headlight_status, 'condition' => $inspect->light_rhs_headlight_condition, 'image' => $newimagearray));

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Tailight')->select('image')->get();
                                $newimagearray = [];
                                $rhsitaillightimahes = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsitaillightimahes, ['image' => $url]);
                                }
                                array_push($dicky_boot, array('name' => 'Light RHS Taillight', 'status' => $inspect->light_rhs_taillight_stauts, 'condition' => $inspect->light_rhs_taillight_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS FOG')->select('image')->get();
                                $newimagearray = [];
                                $lhsgofimages = [];
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsgofimages, ['image' => $url]);
                                }
                                array_push($dicky_boot, array('name' => 'Light LHS Foglight', 'status' => $inspect->light_lhs_fog_light_status, 'condition' => $inspect->light_lhs_fog_light_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS FOG')->select('image')->get();
                                $newimagearray = [];
                                $rhsfogimages = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsfogimages, ['image' => $url]);
                                }


                                // roof

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Roof')->select('image')->get();
                                $newimagearray = [];
                                $roofarrimage = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($roofarrimage, ['image' => $url]);
                                }
                                // LHS Running Border

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS  Running Border')->select('image')->get();
                                $newimagearray = [];
                                $lhsrunningborerimagearr = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsrunningborerimagearr, ['image' => $url]);
                                }
                                // RHS Running Border

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS  Running Border')->select('image')->get();
                                $newimagearray = [];
                                $rhsrunningborerimagearr = [];
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsrunningborerimagearr, ['image' => $url]);
                                }
                                // LHS QUATER PANNEL

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS  Quarter Panel')->select('image')->get();
                                $newimagearray = [];
                                $lhsquaterpannelimagearr = [];
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsquaterpannelimagearr, ['image' => $url]);
                                        // array_push($lhsquaterpannelimagearr, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }
                                // RHS QUATER PANNEL

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS  Quarter Panel')->select('image')->get();
                                $newimagearray = [];
                                $rhsquaterpannelimagearr = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsquaterpannelimagearr, ['image' => $url]);

                                        // array_push($rhsquaterpannelimagearr, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Boot Floor')->select('image')->get();
                                $newimagearray = [];
                                $bootfloorimagesarr = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($bootfloorimagesarr, ['image' => $url]);


                                        // array_push($bootfloorimagesarr, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Firewall')->select('image')->get();
                                $newimagearray = [];
                                $firewallimagesarr = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($firewallimagesarr, ['image' => $url]);

                                        // array_push($firewallimagesarr, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }








                                // $dicky_boot = [];
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'LHS Front Tyre')->select('image')->get();
                                $newimagearray = [];
                                $lhsfronttyre = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($lhsfronttyre, ['image' => $url]);


                                        // array_push($lhsfronttyre, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }
                                array_push($dicky_boot, array('name' => 'Tyre LHS Front', 'status' => $inspect->tyre_lhs_front_status, 'condition' => $inspect->tyre_lhs_front_condition, 'image' => $images));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'RHS Front Tyre')->select('image')->get();
                                $newimagearray = [];
                                $rhsfronttyre = [];

                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($rhsfronttyre, ['image' => $url]);

                                        // array_push($rhsfronttyre, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }
                                array_push($dicky_boot, array('name' => 'Tyre RHS Front', 'status' => $inspect->tyre_rhs_front_status, 'condition' => $inspect->tyre_rhs_front_condition, 'image' => $newimagearray));
                                $images = [];
                                array_push($dicky_boot, array('name' => 'Tyre LHS Rear', 'status' => $inspect->tyre_lhs_rear_status, 'condition' => $inspect->tyre_lhs_rear_condition, 'image' => $images));
                                array_push($dicky_boot, array('name' => 'Tyre RHS Rear', 'status' => $inspect->tyre_rhs_rear_status, 'condition' => $inspect->tyre_rhs_rear_condition, 'image' => $images));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Spare Tyre')->select('image')->get();
                                $newimagearray = [];
                                $spartyreimages = [];
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($spartyreimages, ['image' => $url]);

                                        // array_push($spartyreimages, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }
                                array_push($dicky_boot, array('name' => 'Tyre Spare', 'status' => $inspect->tyre_spare_status, 'condition' => $inspect->tyre_spare_condition, 'image' => $newimagearray));
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', 'Grill Tyre')->select('image')->get();
                                $newimagearray = [];
                                $grilltypreimages = [];
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($grilltypreimages, ['image' => $url]);

                                        // array_push($grilltypreimages, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }

                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)
                                        ->where(function ($query) {
                                                $query->orwhere('title', 'Front Main');
                                                $query->orwhere('title', 'Front Left');
                                                $query->orWhere('title', 'Rear Main');
                                                $query->orWhere('title', 'Rear Right');
                                        })
                                        ->select('image', 'title')->orderby('title', 'asc')->groupby('title')->limit(40)->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title ?? '']);



                                        // array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image, 'title' => $newimageslist->title ?? '']);
                                }


                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)
                                        ->where(function ($query) {


                                                $query->orWhere('title', 'LHS Rear Door');
                                                $query->orWhere('title', 'LHS B Pillar');
                                                $query->orWhere('title', 'Spare Tyre');
                                                $query->orWhere('title', 'RHS A Pillar');
                                                $query->orWhere('title', 'LHS B Pillar');
                                                $query->orWhere('title', 'LHS C Pillar');
                                                $query->orWhere('title', 'Dicky Door');
                                                $query->orWhere('title', 'RHS Tailight');
                                                $query->orWhere('title', 'RHS Headlight');
                                                $query->orWhere('title', 'Interior From Rear Right');
                                                $query->orWhere('title', 'LHS Apron');
                                                $query->orWhere('title', 'RHS Apron');
                                                $query->orWhere('title', 'Interior Back Seat');
                                                $query->orWhere('title', 'Interior From Right');
                                                $query->orWhere('title', 'Interior From Rear Right');
                                                $query->orWhere('title', 'Roof');
                                                $query->orWhere('title', 'Front Bumper');
                                                $query->orWhere('title', 'LHS A Pillar');
                                                $query->orWhere('title', 'Odometer');
                                                $query->orWhere('title', 'LHS Running Border');
                                                $query->orWhere('title', 'RHS Running Border');
                                                $query->orWhere('title', 'Windsheild Rear');
                                        })
                                        ->select('image', 'title')->orderby('title', 'asc')->groupby('title')->limit(40)->get();
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title ?? '']);


                                        // array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image, 'title' => $newimageslist->title ?? '']);
                                }

                                $video = InspectedImage::where('inspect_detail_id', $inspect->id)->where('title', '=', 'Engine Video')->select('image')->first();

                                if (!empty($video)) {
                                        $ext = explode(".", $video->image);
                                        $arr = array('mp4', 'webm', 'mkv', 'flv');

                                        if (strpos($video->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $video->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $video->image;
                                        }





                                        $enginevideo = $url;
                                } else {
                                        $enginevideo = "";
                                }


                                // document wise array 

                                $documentarra = $exteriorpannels = $acarrays = [];
                                $cardetailapiarraya = InspectDetail::where('lead_id', $request->lead_id)->select('*')->first();
                                array_push(
                                        $documentarra,
                                        [
                                                'name' => 'RC Availability',
                                                'status' => 'Ok',
                                                'condition' => $cardetailapiarraya->rc_availibility ?? '',
                                                'image' => [],
                                                'video' => '',
                                        ],
                                        [
                                                'name' => 'Registration',
                                                'status' => 'Ok',
                                                'condition' => !empty($cardetailapiarraya->registration_date) ? date('Y-M', strtotime($cardetailapiarraya->registration_date)) : '',
                                                'image' => [],
                                                'video' => '',
                                        ],

                                        [
                                                'name' => 'Insurance type',
                                                'status' => $cardetailapiarraya->insaurance_availibility ?? '',
                                                'condition' => $cardetailapiarraya->insaurance_availibility_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'Insurance Validity',
                                                'status' => 'ok',
                                                'condition' => (!empty($cardetailapiarraya->insaurance_validity) && ($cardetailapiarraya->insaurance_validity != 0)) ?  date('d-m-Y', strtotime($cardetailapiarraya->insaurance_validity)) : 'Not Valid',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'RC Mismatch ',
                                                'status' => $cardetailapiarraya->mismatched_in_rc ?? '',
                                                'condition' =>  $cardetailapiarraya->mismatched_in_rc ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],

                                        [
                                                'name' => 'Loan Status ',
                                                'status' => $cardetailapiarraya->loan_status ?? '',
                                                'condition' =>  $cardetailapiarraya->loan_status ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        // [
                                        //         'name' => 'Road Tax Paid status ',
                                        //         'status' => $cardetailapiarraya->road_tax_status ?? '',
                                        //         'condition' =>  $cardetailapiarraya->road_tax_status ?? '',
                                        // ],
                                        // [
                                        //         'name' => 'Partipeshi Request',
                                        //         'status' => $cardetailapiarraya->partipeshi_request ?? '',
                                        //         'condition' => $cardetailapiarraya->partipeshi_request ?? '',
                                        //         'image' => [],
                                        //         'video' => '',

                                        // ],

                                        [
                                                'name' => 'Car Segment',
                                                'status' => $cardetailapiarraya->car_type ?? '',
                                                'condition' =>  $cardetailapiarraya->car_type ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'Chasis number embossing',
                                                'status' => $cardetailapiarraya->chassis_number_error ?? '',
                                                'condition' => $cardetailapiarraya->chassis_number_error ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'Duplicate Key',
                                                'status' => $cardetailapiarraya->duplicate_key ?? '',
                                                'condition' => $cardetailapiarraya->duplicate_key ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],


                                );

                                $pillaryaray = $tyresarray = $windsheildarray = $enginarray = $steeringarray = [];

                                array_push(
                                        $steeringarray,
                                        [
                                                'name' => 'Steering',
                                                'status' => $cardetailapiarraya->steering_suspension_brakes_steering_status ?? '',
                                                'condition' => $cardetailapiarraya->steering_suspension_brakes_steering_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'Suspension',
                                                'status' => $cardetailapiarraya->steering_suspension_brakes_suspension_status ?? '',
                                                'condition' => $cardetailapiarraya->steering_suspension_brakes_suspension_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'Brake',
                                                'status' => $cardetailapiarraya->steering_suspension_brakes_braks_status ?? '',
                                                'condition' => $cardetailapiarraya->steering_suspension_brakes_braks_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],

                                );

                                array_push(
                                        $enginarray,
                                        [

                                                'name' => 'Engine',
                                                'status' => $cardetailapiarraya->electrical_transmission_engine_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_engine_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],

                                        [

                                                'name' => 'Battery',
                                                'status' => $cardetailapiarraya->electrical_transmission_batter_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_batter_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Engine Oil Level Dipstik',
                                                'status' => $cardetailapiarraya->electrical_transmission_engine_oil_level_dipstik_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_engine_oil_level_dipstik_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Engine Oil',
                                                'status' => $cardetailapiarraya->electrical_transmission_engine_oil_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_engine_oil_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Coolant',
                                                'status' => $cardetailapiarraya->electrical_transmission_coolant_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_coolant_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Radiator',
                                                'status' => $cardetailapiarraya->raditor_status ?? '',
                                                'condition' => $cardetailapiarraya->raditor_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Radiator Fan',
                                                'status' => $cardetailapiarraya->raditor_fan_status ?? '',
                                                'condition' => $cardetailapiarraya->raditor_fan_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Engine Mounting',
                                                'status' => $cardetailapiarraya->electrical_transmission_engine_mounting_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_engine_mounting_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Exhaust Smoke',
                                                'status' => $cardetailapiarraya->electrical_transmission_exhaust_smoke_status  ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_exhaust_smoke_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Engine Permissible Blow by (Back Compression)',
                                                'status' => $cardetailapiarraya->electrical_transmission_engine_permissible_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_engine_permissible_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Clutch',
                                                'status' => $cardetailapiarraya->electrical_transmission_clutch_status ?? '',
                                                'condition' => $cardetailapiarraya->electrical_transmission_clutch_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [

                                                'name' => 'Engine Video',
                                                'status' => 'Ok',
                                                'condition' => 'Ok',
                                                'image' => [],
                                                'video' => $enginevideo ?? '',
                                        ],

                                );

                                array_push(
                                        $acarrays,
                                        [
                                                'name' => 'AC Cooling',
                                                'status' => $cardetailapiarraya->air_coditioning_ac_cooling_status ?? '',
                                                'condition' => $cardetailapiarraya->air_coditioning_ac_cooling_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'AC Heater',
                                                'status' => $cardetailapiarraya->air_coditioning_heater_status ?? '',
                                                'condition' => $cardetailapiarraya->air_coditioning_heater_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ],
                                        [
                                                'name' => 'Climate Control AC',
                                                'status' => $cardetailapiarraya->air_coditioning_climate_control_ac_status ?? '',
                                                'condition' => $cardetailapiarraya->air_coditioning_climate_control_ac_condition ?? '',
                                                'image' => [],
                                                'video' => '',

                                        ]
                                );




                                array_push(
                                        $exteriorpannels,

                                        [
                                                'name' => 'Front Bumper',
                                                'status' => $cardetailapiarraya->bumper_front_status ?? '',
                                                'condition' => $cardetailapiarraya->bumper_front_condition ?? '',
                                                'image' => $frontbumperimages
                                        ],
                                        [
                                                'name' => 'Rear Bumper',
                                                'status' => $cardetailapiarraya->bumper_rear_status ?? '',
                                                'condition' => $cardetailapiarraya->bumper_rear_condition ?? '',
                                                'image' => $rearbumperimages
                                        ],
                                        [
                                                'name' => 'Bonnet',
                                                'status' => $cardetailapiarraya->boonet_subpart_status ?? '',
                                                'condition' => $cardetailapiarraya->boonet_subpart_condition ?? '',
                                                'image' => $bonnetimagearray
                                        ],


                                        [
                                                'name' => 'LHS Fender',
                                                'status' => $cardetailapiarraya->fender_lhs_status ?? '',
                                                'condition' => $cardetailapiarraya->fender_lhs_condition ?? '',
                                                'image' => $lhsfenderimages
                                        ],
                                        [
                                                'name' => 'RHS Fender',
                                                'status' => $cardetailapiarraya->fender_rhs_status ?? '',
                                                'condition' => $cardetailapiarraya->fender_rhs_condition ?? '',
                                                'image' => $rhsfenderimages
                                        ],
                                        [
                                                'name' => 'LHS Front Door',
                                                'status' => $cardetailapiarraya->door_lhs_front_status ?? '',
                                                'condition' => $cardetailapiarraya->door_lhs_front_condition ?? '',
                                                'image' => $lhsfrontdoorarray
                                        ],
                                        [
                                                'name' => 'LHS Rear Door',
                                                'status' => $cardetailapiarraya->door_lhs_rear_status ?? '',
                                                'condition' => $cardetailapiarraya->door_lhs_rear_condition ?? '',
                                                'image' => $lhsreardoorarray
                                        ],

                                        [
                                                'name' => 'RHS Front Door',
                                                'status' => $cardetailapiarraya->door_rhs_front_status ?? '',
                                                'condition' => $cardetailapiarraya->door_rhs_front_condition ?? '',
                                                'image' => $rhsfrontdoorarray
                                        ],

                                        [
                                                'name' => 'RHS Rear Door',
                                                'status' => $cardetailapiarraya->door_rhs_rear_status ?? '',
                                                'condition' => $cardetailapiarraya->door_rhs_rear_condition ?? '',
                                                'image' => $rhsreardoorarray
                                        ],
                                        [
                                                'name' => 'LHS Quarter Panel',
                                                'status' => $cardetailapiarraya->quarter_panel_lhs_status ?? '',
                                                'condition' => $cardetailapiarraya->quarter_panel_lhs_condition ?? '',
                                                'image' => $lhsquaterpannelimagearr ??  [],
                                        ],
                                        [
                                                'name' => 'RHS Quarter Panel',
                                                'status' => $cardetailapiarraya->quarter_panel_rhs_status ?? '',
                                                'condition' => $cardetailapiarraya->quarter_panel_rhs_condition ?? '',
                                                'image' => $rhsquaterpannelimagearr ??  [],
                                        ],
                                        [
                                                'name' => 'Dicky Door',
                                                'status' => $cardetailapiarraya->dicky_boot_door_status ?? '',
                                                'condition' => $cardetailapiarraya->dicky_boot_door_condition ?? '',
                                                'image' => $dickydoorimages ?? [],
                                        ],
                                        [
                                                'name' => 'Bonet Patti',
                                                'status' => $cardetailapiarraya->upper_cross_member_boonet_status ?? '',
                                                'condition' => $cardetailapiarraya->upper_cross_member_boonet_condition ?? '',
                                                'image' => $dickydoorimages ?? [],
                                        ],
                                        [
                                                'name' => 'LHS Apron',
                                                'status' => $cardetailapiarraya->lhs_appron_status ?? '',
                                                'condition' => $cardetailapiarraya->lhs_appron_condition ?? '',
                                                'image' => $lhsapronimages ?? [],
                                        ],
                                        [
                                                'name' => 'RHS Apron',
                                                'status' => $cardetailapiarraya->rhs_appron_status ?? '',
                                                'condition' => $cardetailapiarraya->rhs_appron_condition ?? '',
                                                'image' => $rhsappronimages ?? [],
                                        ],
                                        [
                                                'name' => 'LHS Apron Leg',
                                                'status' => $cardetailapiarraya->lhs_appron_leg_status ?? '',
                                                'condition' => $cardetailapiarraya->lhs_appron_leg_condition ?? '',
                                                'image' => $lhsappronLEGimages ??  [],
                                        ],
                                        [
                                                'name' => 'RHS Apron Leg',
                                                'status' => $cardetailapiarraya->rhs_appron_leg_status ?? '',
                                                'condition' => $cardetailapiarraya->rhs_appron_leg_condition ?? '',
                                                'image' => $rhsappronLEGimages ??  [],
                                        ],
                                        [
                                                'name' => 'Roof',
                                                'status' => $cardetailapiarraya->roof_subpart_status ?? '',
                                                'condition' => $cardetailapiarraya->roof_subpart_condition ?? '',
                                                'image' => $roofarrimage ??  [],
                                        ],
                                        [
                                                'name' => 'LHS Running Board',
                                                'status' => $cardetailapiarraya->running_border_lhs_status ?? '',
                                                'condition' => $cardetailapiarraya->running_border_lhs_condition ?? '',
                                                'image' => $lhsrunningborerimagearr ??  [],
                                        ],
                                        [
                                                'name' => 'RHS Running Board',
                                                'status' => $cardetailapiarraya->running_border_rhs_status ?? '',
                                                'condition' => $cardetailapiarraya->running_border_rhs_condition ?? '',
                                                'image' => $rhsrunningborerimagearr ??  [],
                                        ],

                                        [
                                                'name' => 'Boot Floor',
                                                'status' => $cardetailapiarraya->boot_floor_status ?? '',
                                                'condition' => $cardetailapiarraya->boot_floor_condition ?? '',
                                                'image' => $bootfloorimagesarr ??  [],
                                        ],
                                        [
                                                'name' => 'Firewall',
                                                'status' => $cardetailapiarraya->firewall_status ?? '',
                                                'condition' => $cardetailapiarraya->firewall_condition ?? '',
                                                'image' => $firewallimagesarr ??  [],
                                        ],


                                );
                                $detailapi = [];

                                array_push(
                                        $windsheildarray,
                                        [
                                                'name' => 'Front Windshield',
                                                'status' => $cardetailapiarraya->windshield_front_status ?? '',
                                                'condition' => $cardetailapiarraya->windshield_front_condition ?? '',
                                                'image' => $winsheildfronimages

                                        ],
                                        [
                                                'name' => 'Rear Windshield',
                                                'status' => $cardetailapiarraya->windshield_rear_status ?? '',
                                                'condition' => $cardetailapiarraya->windshield_rear_condition ?? '',
                                                'image' => $windsheildrearimages

                                        ],
                                        [
                                                'name' => 'LHS Headlight',
                                                'status' => $cardetailapiarraya->light_lhs_headlight_status ?? '',
                                                'condition' => $cardetailapiarraya->light_lhs_headlight_condition ?? '',
                                                'image' => $lhshealightimages

                                        ],
                                        [
                                                'name' => 'LHS Taillight',
                                                'status' => $cardetailapiarraya->light_lhs_taillight_stauts ?? '',
                                                'condition' => $cardetailapiarraya->light_lhs_taillight_condition ?? '',
                                                'image' => $lhstailightimages

                                        ],
                                        [
                                                'name' => 'RHS Taillight',
                                                'status' => $cardetailapiarraya->light_rhs_headlight_status ?? '',
                                                'condition' => $cardetailapiarraya->light_rhs_headlight_condition ?? '',
                                                'image' => $rhsitaillightimahes

                                        ],
                                        [
                                                'name' => 'LHS FOG light',
                                                'status' => $cardetailapiarraya->light_lhs_fog_light_status ?? '',
                                                'condition' => $cardetailapiarraya->light_lhs_fog_light_condition ?? '',
                                                'image' => $lhsgofimages

                                        ],
                                        [
                                                'name' => 'RHS FOG light',
                                                'status' => $cardetailapiarraya->light_rhs_fog_light_status ?? '',
                                                'condition' => $cardetailapiarraya->light_rhs_fog_light_condition ?? '',
                                                'image' => $rhsfogimages

                                        ],
                                );

                                array_push(
                                        $tyresarray,
                                        [
                                                'name' => 'LHS Front tyre',
                                                'status' => $cardetailapiarraya->tyre_lhs_front_status  ?? '',
                                                'condition' => $cardetailapiarraya->tyre_lhs_front_condition . ' ' . $cardetailapiarraya->tyre_lhs_front_status .= (strpos($cardetailapiarraya->tyre_lhs_front_status, 'mm') === false) ? ' mm' : '',

                                                'image' => $lhsfronttyre
                                        ],

                                        [
                                                'name' => 'RHS Front tyre',
                                                'status' => $cardetailapiarraya->tyre_rhs_front_status ?? '',
                                                'condition' => $cardetailapiarraya->tyre_rhs_front_condition . ' ' . $cardetailapiarraya->tyre_rhs_front_status .= (strpos($cardetailapiarraya->tyre_rhs_front_status, 'mm') === false) ? ' mm' : '',
                                                'image' => $rhsfronttyre
                                        ],

                                        [
                                                'name' => 'LHS Rear tyre',
                                                'status' => $cardetailapiarraya->tyre_lhs_rear_status ?? '',
                                                'condition' => $cardetailapiarraya->tyre_lhs_rear_condition . ' ' . $cardetailapiarraya->tyre_lhs_rear_status .= (strpos($cardetailapiarraya->tyre_lhs_rear_status, 'mm') === false) ? ' mm' : '',
                                                'image' => $lhsfronttyre
                                        ],
                                        [
                                                'name' => 'RHS Rear tyre',
                                                'status' => $cardetailapiarraya->tyre_rhs_rear_status ?? '',
                                                'condition' => $cardetailapiarraya->tyre_rhs_rear_condition . ' ' . $cardetailapiarraya->tyre_rhs_rear_status .= (strpos($cardetailapiarraya->tyre_rhs_rear_status, 'mm') === false) ? ' mm' : '',
                                                'image' => $rhsfronttyre
                                        ],


                                );



                                array_push(
                                        $pillaryaray,
                                        [
                                                'name' => 'LHS Pillar A',
                                                'status' => $cardetailapiarraya->pillar_lhs_a_status ?? '',
                                                'condition' => $cardetailapiarraya->pillar_lhs_a_condition ?? '',
                                                'image' => $lhsapillar,
                                        ],
                                        [
                                                'name' => 'LHS Pillar B',
                                                'status' => $cardetailapiarraya->pillar_lhs_b_status ?? '',
                                                'condition' => $cardetailapiarraya->pillar_lhs_b_condition ?? '',
                                                'image' => $lhsbpillar,
                                        ],
                                        [
                                                'name' => 'LHS Pillar C',
                                                'status' => $cardetailapiarraya->pillar_lhs_c_status ?? '',
                                                'condition' => $cardetailapiarraya->pillar_lhs_c_condition ?? '',
                                                'image' => $lhscpillar,
                                        ],
                                        [
                                                'name' => 'RHS Pillar A',
                                                'status' => $cardetailapiarraya->pillar_rhs_a_status ?? '',
                                                'condition' => $cardetailapiarraya->pillar_rhs_a_condition ?? '',
                                                'image' => $rhsapillar,
                                        ],
                                        [
                                                'name' => 'RHS Pillar B',
                                                'status' => $cardetailapiarraya->pillar_rhs_b_status ?? '',
                                                'condition' => $cardetailapiarraya->pillar_rhs_b_condition ?? '',
                                                'image' => $rhsbpillar,
                                        ],
                                        [
                                                'name' => 'RHS Pillar C',
                                                'status' => $cardetailapiarraya->pillar_rhs_c_status ?? '',
                                                'condition' => $cardetailapiarraya->pillar_rhs_c_condition ?? '',
                                                'image' => [],
                                                'video' => '',
                                        ],

                                );

                                array_push(
                                        $detailapi,
                                        [
                                                'name' => 'Document',
                                                'icon_name' => 'file-outline',
                                                'subpart' => [],
                                                'car_details' => $documentarra
                                        ],
                                        [
                                                'name' => 'Exterior',
                                                'icon_name' => 'file-outline',
                                                'subpart' => [
                                                        ['name' => 'Exterior Pannel', 'car_detail' => $exteriorpannels],
                                                        ['name' => 'Pillars', 'car_detail' => $pillaryaray],
                                                        ['name' => 'Tyres', 'car_detail' => $tyresarray],
                                                        ['name' => 'Windshield & Lights', 'car_detail' => $windsheildarray]
                                                ],
                                                'car_details' => [],

                                        ],
                                        [
                                                'name' => 'Engine',
                                                'icon_name' => 'file-outline',
                                                'subpart' => [],
                                                'car_details' => $enginarray
                                        ],
                                        [
                                                'name' => 'AC',
                                                'icon_name' => 'file-outline',
                                                'subpart' => [],
                                                'car_details' => $acarrays
                                        ],
                                        [
                                                'name' => 'Steering',
                                                'icon_name' => 'file-outline',
                                                'subpart' => [],
                                                'car_details' => $steeringarray
                                        ],


                                );

                                $data['detaiapi'] = $detailapi;









                                // $inspect = InspectDetail::where('lead_id', $request->lead_id)->first();

                                // $data['cjleadinfo'] = $inspect;


                                //now found the related cars
                                // first get name  
                                $getleaddata =  Lead::where('id', $request->lead_id)->first();
                                $string =   $getleaddata->brand;
                                $extractedBrand =  '';
                                if (strpos($string, ' ') !== false) {
                                        $parts = explode(' ', $string);
                                        $extractedBrand  =  $parts[0]; // returns array of words
                                } else {
                                        $extractedBrand =  $string; // returns the original string (no space found)
                                }

                                $leads = Lead::where('cwebsite_sent_status', 1)->where('id', '!=', $request->lead_id)->where('brand', 'LIKE', $extractedBrand . '%')->get();

                                $new2 = [];

                                if (!empty($leads)) {
                                        foreach ($leads as $value) {

                                                $inspect = InspectDetail::where('lead_id', $value->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'varient')->first();
                                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                                        //  $query->where('title', 'like', '%Front Main%')
                                                        //          ->orwhere('title', 'like', '%Front Left%')
                                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                                        $query->where('title', 'Front Main');
                                                })->select('image')->limit('50')->get();
                                                $newimagearray = [];
                                                foreach ($images as $newimageslist) {


                                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                        } else {
                                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                                        }

                                                        array_push($newimagearray, ['image' => $url]);
                                                }
                                                // return   $newimagearray;
                                                $lead['id']  = $value->id ?? '';
                                                $lead['brand'] = $value->brand ?? '';
                                                $lead['model'] = $value->model ?? '';
                                                $lead['colour'] = $value->colour ?? '';
                                                $lead['km_driven'] = $value->km_driven ?? '';
                                                $lead['varient'] = $inspect->varient ?? '';

                                                $lead['city'] = $value->city ?? '';
                                                $lead['ownership'] = $value->ownership ?? '';
                                                $lead['engine_type'] = $value->engine_type ?? '';
                                                $lead['registration_in'] = $value->registration_in ?? '';
                                                $lead['transmission'] = $value->transmission ?? '';
                                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                                $lead['car_type'] = $inspect->car_type ?? '';
                                                $lead['selling_amount'] = $value->cwebsite_price ?? '';
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                                $lead['refurbished_price'] = $value->refurbished_price ?? '';
                                                $lead['images'] = $newimagearray;


                                                array_push($new2, $lead);
                                        }
                                }

                                $relatedCars['relatedCars'] = $new2;
                                $relatedCars['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                                return response(['code' => 200, 'message' => 'Successfully Found', 'data' => $data, 'relatedcars' => $relatedCars]);
                        } else {
                                return response(['code' => 400, 'message' => 'No Lead Found']);
                        }
                }
        }






























        public function cardetailassuredweb(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'lead_id' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        $leads =  Lead::where('id', $request->lead_id)->select('id', 'unique_id', 'brand', 'model', 'colour', 'km_driven', 'ownership', 'engine_type', 'registration_in', 'cwebsite_price', 'website_price', 'transmission')->first();

                        if (!empty($leads)) {
                                $inspect = InspectDetail::where('lead_id', $request->lead_id)->select('*')->first();




                                $images = DB::table('websites')
                                        ->where('lead_id', $request->lead_id)
                                        ->select('image', 'title')
                                        ->get();

                                $newimagearray = [];
                                foreach ($images as $newimageslist) {
                                        array_push($newimagearray, [
                                                'image' => 'https://crm.unificars.com/uploads/website/' . $newimageslist->image,
                                                'title' => $newimageslist->title
                                        ]);
                                }

                                // Sort the images
                                usort($newimagearray, function ($a, $b) {
                                        $order = [
                                                'Front Main' => 1,
                                                'exterior' => 2,
                                                'interior' => 3
                                        ];
                                        return $order[$a['title']] <=> $order[$b['title']];
                                });
                                $leadsss = [];

                                array_push($leadsss, ['Colour' => $leads->colour, 'Brand' => $leads->brand ?? '', 'Model' => $leads->model ?? '', 'Registration In' => $leads->registration_in ?? '', 'Ownership' => $leads->ownership ?? '', 'Km Driven' => $leads->km_driven ?? '', 'refurbished_price' => $leads->website_price ?? '', 'Fuel Type' => $leads->engine_type ?? '', 'transmission' => $leads->transmission ?? '', 'engine_rating' => $inspect->engine_rating ?? '', 'registration_year' =>   $inspect->registration_date ?? '']);

                                $data['lead'] =  $leadsss;



                                // get the features
                                $features = [];
                                $specifications = [];

                                $featuresscheck = DB::table('features')->where('lead_id', $request->lead_id)->first();
                                $specificationscheck = DB::table('specification')->where('lead_id', $request->lead_id)->first();
                                if (!empty($featuresscheck)) {
                                        $inertiroarray['comfort_and_convenience'] = [



                                                ['name' => 'Power Streeing', 'power_streeing' => $featuresscheck->power_streeing],
                                                ['name' => 'Power Window Front', 'power_window_front' => $featuresscheck->power_window_front],
                                                ['name' => 'Remote Trunk Opener', 'remote_trunk_opener' => $featuresscheck->remote_trunk_opener],
                                                [
                                                        'name' => 'Rempte Fuel Lid Opener',
                                                        'remote_fuel_lid_opener' => $featuresscheck->remote_trunk_opener
                                                ],
                                                [
                                                        'name' => 'Rear Seat Headrest',
                                                        'rear_seat_headrest' => $featuresscheck->rear_seat_headrest
                                                ]
                                        ];

                                        $inertiroarray['interior'] = [
                                                [
                                                        'name' => 'Air Conditioner',
                                                        'air_conditioner' => $featuresscheck->air_conditioner,
                                                ],
                                                [
                                                        'name' => 'Heater',
                                                        'heater' => $featuresscheck->heater
                                                ],
                                                [
                                                        'name' => 'Fabric Upnolstery',
                                                        'fabric_upholstery' => $featuresscheck->fabric_upholstery
                                                ],
                                                [
                                                        'name' => 'Glove Compartment',
                                                        'glove_compartment' => $featuresscheck->glove_compartment
                                                ],
                                                [
                                                        'name' => 'Digital Clock',
                                                        'digital_clock' => $featuresscheck->digital_clock
                                                ],
                                                [
                                                        'name' => 'Dual Tone Dashboard',
                                                        'dual_tone_dashboard' => $featuresscheck->dual_tone_dashboard
                                                ],

                                        ];
                                        $inertiroarray['exterior'] = [
                                                [
                                                        'name' => 'Adjustable Headlights',
                                                        'adjustable_head_lights' => $featuresscheck->adjustable_head_lights,
                                                ],
                                                [
                                                        'name' => 'Manually Adjustable Exterior Rear View',
                                                        'manually_adjustable_exterior_rear_view' => $featuresscheck->manually_adjustable_exterior_rear_view
                                                ],
                                                [
                                                        'name' => 'Wheel Cover',
                                                        'wheel_covers' => $featuresscheck->wheel_covers
                                                ],
                                                [
                                                        'name' => 'Halogen Headlamps',
                                                        'halogen_headlamps' => $featuresscheck->halogen_headlamps
                                                ],


                                        ];
                                        $inertiroarray['safety'] = [
                                                [
                                                        'name' => 'Child Safety Locks',
                                                        'child_safety_locks' => $featuresscheck->child_safety_locks,
                                                ],
                                                [
                                                        'name' => 'Driver Air Bags',
                                                        'driver_air_bag' => $featuresscheck->driver_air_bag
                                                ],
                                                [
                                                        'name' => 'Passenger Side Rear View Mirror',
                                                        'passenger_side_rear_view_mirror' => $featuresscheck->passenger_side_rear_view_mirror
                                                ],
                                                [
                                                        'name' => 'Rear Seat Belts',
                                                        'rear_seat_belts' => $featuresscheck->rear_seat_belts
                                                ],
                                                [
                                                        'name' => 'Seat Belt Warning',
                                                        'seat_belt_warning' => $featuresscheck->seat_belt_warning
                                                ],
                                                [
                                                        'name' => 'Adjustable Seats',
                                                        'adjustable_seats' => $featuresscheck->adjustable_seats
                                                ],
                                                [
                                                        'name' => 'Engine Immoblizer',
                                                        'engine_immobilzer' => $featuresscheck->engine_immobilzer
                                                ],
                                                [
                                                        'name' => 'Crash Sensor',
                                                        'crash_sensor' => $featuresscheck->crash_sensor
                                                ],
                                                [
                                                        'name' => 'EBD',
                                                        'ebd' => $featuresscheck->ebd
                                                ],
                                                [
                                                        'name' => 'Speed Alert',
                                                        'speed_alert' => $featuresscheck->speed_alert
                                                ],
                                                [
                                                        'name' => 'No Of Airbags',
                                                        'no_of_airbags' => $featuresscheck->no_of_airbags
                                                ],


                                        ];
                                        array_push($features, $inertiroarray);
                                }
                                if (!empty($specificationscheck)) {
                                        $specarray['engine_and_tranmission'] = [



                                                [
                                                        'name' => 'Engine Type',
                                                        'engine_type' => $specificationscheck->engine_type
                                                ],
                                                ['name' => 'Displacement', 'displacement' => $specificationscheck->displacement],
                                                ['name' => 'Cylinder', 'cylinder' => $specificationscheck->cylinder],
                                                [
                                                        'name' => 'Turbo Charger',
                                                        'turbo_charger' => $specificationscheck->turbo_charger
                                                ],
                                                [
                                                        'name' => 'Super Charger',
                                                        'super_charger' => $specificationscheck->super_charger
                                                ]
                                        ];

                                        $specarray['dimensions_and_capacity'] = [
                                                [
                                                        'name' => 'Length',
                                                        'length' => $specificationscheck->length,
                                                ],
                                                [
                                                        'name' => 'Width',
                                                        'width' => $specificationscheck->width
                                                ],
                                                [
                                                        'name' => 'Height',
                                                        'height' => $specificationscheck->height
                                                ],
                                                [
                                                        'name' => 'Wheel Base',
                                                        'wheel_base' => $specificationscheck->wheel_base
                                                ],
                                                [
                                                        'name' => 'Front Tread',
                                                        'front_tread' => $specificationscheck->front_tread
                                                ],
                                                [
                                                        'name' => 'Rear Tread',
                                                        'rear_tread' => $specificationscheck->rear_tread
                                                ],
                                                [
                                                        'name' => 'Kerb Weight',
                                                        'kerb_weight' => $specificationscheck->kerb_weight
                                                ],

                                        ];
                                        $specarray['miscellaneous'] = [
                                                [
                                                        'name' => 'Gear Box',
                                                        'gear_box' => $specificationscheck->gear_box,
                                                ],
                                                [
                                                        'name' => 'Seating Capacity',
                                                        'seatin_capacity' => $specificationscheck->seatin_capacity
                                                ],
                                                [
                                                        'name' => 'Front Break Type',
                                                        'front_break_type' => $specificationscheck->front_break_type
                                                ],
                                                [
                                                        'name' => 'Doors',
                                                        'doors' => $specificationscheck->doors
                                                ],


                                        ];

                                        array_push($specifications, $specarray);
                                }

                                // end features



                                $data['images'] = $newimagearray;
                                $data['features'] = $features;
                                $data['specifications'] = $specifications;
                                // $inspect = InspectDetail::where('lead_id', $request->lead_id)->first();

                                // $data['cjleadinfo'] = $inspect;

                                return response(['code' => 200, 'message' => 'Successfully Found', 'data' => $data]);
                        } else {
                                return response(['code' => 400, 'message' => 'No Lead Found']);
                        }
                }
        }







        public function setbid(Request $request)
        {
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
                        $time = date('H:i:s');

                        // check dealer exist

                        $existenseofdealer =  DB::table('delears')->where('id', $request->dealer_id)->exists();
                        if ($request->has('is_delear')) {
                                $existenseofdealer =  true;
                        }

                        if ($existenseofdealer) {
                                if ($request->has('is_delear')) {
                                        if ($request->is_delear  == 1) {
                                                $savedata['is_delear'] = 1; // means that is user

                                        }
                                }

                                // check delaer paid status 
                                $checkpaidstatus =  DB::table('delears')->where('id', $request->dealer_id)->first();
                                $true =  false;

                                if ($request->has('is_delear')) {
                                        $true =  true;
                                }
                                if ($checkpaidstatus->status == 1) {
                                        if ($true == true ||  $checkpaidstatus->is_active == 1) {
                                                $auction_det = Auction::where('id', $request->auction_id)->first();

                                                if ($date == $auction_det->start_date) {

                                                        if (strtotime($time) >= strtotime($auction_det->start_time) && strtotime($time) <= strtotime($auction_det->end_time)) {

                                                                $exist = DB::table('bid_amounts')->where('auction_id', $request->auction_id)->orderBy('id', 'desc')->first();

                                                                if (empty($exist)) {
                                                                        if ($request->auction_amount > $auction_det->ancheramount) {

                                                                                $savedata['dealer_id'] = $request->dealer_id;
                                                                                $savedata['auction_id'] = $request->auction_id;
                                                                                $savedata['auction_amount'] = $request->auction_amount;
                                                                                $savedata['bidtime'] =  date("Y-m-d H:i:s");

                                                                                DB::table('bid_amounts')->insert($savedata);

                                                                                if (strtotime($auction_det->end_time) - strtotime(date('H:i:s')) < 90) {
                                                                                        $new_time = strtotime($auction_det->end_time) + 120;
                                                                                        $savedataauction['end_time'] = date("H:i", $new_time);
                                                                                        DB::table('auctions')->where('id', $auction_det->id)->update($savedataauction);
                                                                                }

                                                                                return response(['code' => 200, 'message' => 'Bid Placed']);
                                                                        } else {
                                                                                return response(['code' => 400, 'message' => 'Amount should be greater than highest bid']);
                                                                        }
                                                                } else {

                                                                        if ((int)$request->auction_amount > (int) $exist->auction_amount) {

                                                                                $mybidexist = DB::table('bid_amounts')->where('auction_id', $request->auction_id)->where('dealer_id', $request->dealer_id)->orderBy('id', 'desc')->count();

                                                                                // if ($mybidexist <= 10) {

                                                                                $savedata['dealer_id'] = $request->dealer_id;
                                                                                $savedata['auction_id'] = $request->auction_id;
                                                                                $savedata['auction_amount'] = $request->auction_amount;

                                                                                DB::table('bid_amounts')->insert($savedata);

                                                                                if (strtotime($auction_det->end_time) - strtotime(date('H:i:s')) < 90) {
                                                                                        $new_time = strtotime($auction_det->end_time) + 120;
                                                                                        $savedataauction['end_time'] = date("H:i", $new_time);
                                                                                        DB::table('auctions')->where('id', $auction_det->id)->update($savedataauction);
                                                                                }

                                                                                $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction_det->id)");

                                                                                if (!empty($exist)) {
                                                                                        if ($exist[0]->auction_amount != null) {
                                                                                                $highestbid = $exist[0]->auction_amount;

                                                                                                if ($exist[0]->dealer_id == $request->dealer_id) {
                                                                                                        $myhigh = 1;
                                                                                                } else {
                                                                                                        $myhigh = 0;
                                                                                                }
                                                                                        }
                                                                                }
                                                                                $fetchdata =  DB::table('bid_amounts')->join('auctions', 'auctions.id', 'bid_amounts.auction_id')->join('leads', 'leads.id', 'auctions.lead_id')->select('bid_amounts.*', 'auctions.auction_id', 'leads.unique_id', 'leads.brand', 'auctions.id as auid')->orderby('bid_amounts.id', 'desc')->first();


                                                                                //   get lead id 
                                                                                $leadid =  DB::table('auctions')->where('id', $fetchdata->auid)->select('lead_id')->first();

                                                                                if ($fetchdata->auction_amount > 0 && $fetchdata->auction_amount <= 100000) {
                                                                                        $marginamount1 = 10000;
                                                                                }
                                                                                if ($fetchdata->auction_amount > 100000 && $fetchdata->auction_amount <= 300000) {
                                                                                        $marginamount1 = 25000;
                                                                                }
                                                                                if ($fetchdata->auction_amount > 300000 && $fetchdata->auction_amount <= 500000) {
                                                                                        $marginamount1 = 35000;
                                                                                }
                                                                                if ($fetchdata->auction_amount > 500000 && $fetchdata->auction_amount <= 1000000) {
                                                                                        $marginamount1 = 45000;
                                                                                }
                                                                                if ($fetchdata->auction_amount > 1000000) {
                                                                                        $marginamount1 = 1000000;
                                                                                }

                                                                                $raamount = $fetchdata->auction_amount -  $marginamount1;

                                                                                $bidData = [
                                                                                        'ocb' => false,
                                                                                        'auction_amount' => $fetchdata->auction_amount ?? '',
                                                                                        'unique_id' => $fetchdata->unique_id ?? '',
                                                                                        'brand' => $fetchdata->brand ?? '',
                                                                                        'auction_id' => strtolower($fetchdata->auction_id) ?? '',
                                                                                        'raamount' => $raamount ?? 0,
                                                                                        'lead_id' => $leadid->lead_id ?? ''

                                                                                        // other bid data...
                                                                                ];

                                                                                DB::table('bidnotifications')->insert(['bid_id' => $fetchdata->id, 'created_at' => now(), 'raamount' => $raamount]);




                                                                                event(new LatestAuctionBid($bidData));

                                                                                return response(['code' => 200, 'message' => 'Bid Placed', 'currentpricing' => $highestbid]);
                                                                                // } else {
                                                                                //         return response(['code' => 400, 'message' => 'Limit Crossed']);
                                                                                // }
                                                                        } else {
                                                                                return response(['code' => 400, 'message' => 'Amount should be greater than highest bid ']);
                                                                        }
                                                                }
                                                        } else {
                                                                return response(['code' => 400, 'message' => 'Auction expired']);
                                                        }
                                                } else {
                                                        return response(['code' => 400, 'message' => 'Auction expired']);
                                                }
                                        } else {
                                                return response(['code' => 400, 'message' => 'This You are blocked by unificars!']);
                                        }
                                } else {
                                        return response(['code' => 400, 'message' => 'This is a demo Account']);
                                }
                        } else {
                                return response(['code' => 400, 'message' => 'You are removed by unificars']);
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
                        $dealer =  DB::table('delears')->where('id', $request->dealer_id)->first();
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
                                if (Hash::check($request->current_password, $currentpassword->password)) {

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








        public function gethighestbiddealer()
        {
                // return  true;

                // die;

                date_default_timezone_set('Asia/Kolkata');
                $current_date = date('Y-m-d');
                $current_time = date('H:i');
                //  return $auction = Auction::where('start_date', "$current_date") ->where('end_time', '<', "$current_time")->get();
                // //  ->where('end_time', '<', "$current_time")->where('readed', '0')->get();

                $auction = Auction::where('start_date', "$current_date")->where('end_time', '<=', "$current_time")->where('readed', '0')->get();

                if (!empty($auction)) {
                        foreach ($auction as $value) {
                                $max_amount = DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();
                                // DB::select("SELECT dealer_id,auction_amount,id ,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts  where auction_id=$value->id)");

                                // $amount = DB::select("SELECT max(auction_amount) as auction_amount FROM bid_amounts  where auction_id=" . $value->id);
                                // get the dealer

                                if (!empty($max_amount)) {
                                        $savedata['winner'] = $max_amount->dealer_id;
                                        $savedata['token_amount'] = $max_amount->auction_amount * 0.1;
                                        $savedata['readed'] = '1';
                                        $savedata['winner_type'] = $max_amount->is_delear;
                                        $savedata['status'] = '1';
                                        $savedata['winner_date'] = now();
                                        // Declare a date
                                        $Date = date('Y-m-d');

                                        // Add days to date and display it
                                        $savedata['closure_by'] =  date('Y-m-d', strtotime($Date . ' + 3 days'));
                                        $savedata['status'] = '1';
                                        $savedata['winner_amount'] = $max_amount->auction_amount;
                                        Auction::where('id', $value->id)->update($savedata);

                                        $fcm = DB::table('delears')->where('id', $max_amount->dealer_id)->first();

                                        if (!empty($fcm->token)) {

                                                $inspect = DB::table('inspect_details')->where('lead_id', $value->lead_id)->first();
                                                $inspect_image = DB::table('inspected_images')->where('inspect_detail_id', $inspect->id)->where('title', 'Front Main')->first();

                                                if (!empty($inspect_image)) {
                                                        $image = 'https://crm.unificars.com/uploads/inpectedImages/' . $inspect_image->image;
                                                } else {
                                                        $image = "https://crm.unificars.com/admin/images/Taca-logo.png";
                                                }

                                                $access_key = 'AAAApcVF31Q:APA91bE2c4a7o4GODhDPXKc59Sf9SNmcKoTTgJQurMeQEvd1MyqALkipNi2qRyPf_Ig1WaF69NUUG6h18uNUADMkHOHTOpMxO41EV-qi2O1Zov499I2wS9fQbeYR4llbx4KRlWL10fV6';

                                                $msg = array(
                                                        'body' => "You are the winner for " . $value->auction_id,
                                                        'title' => "Congratulations",
                                                        'style' => 'picture',
                                                        'image' => $image,
                                                        'vibrate' => 1,
                                                        'sound' => "https://crm.unificars.com/images/notification-sound.mp3"
                                                );
                                                $fields = array(
                                                        'to' => $fcm->token,
                                                        'notification' => $msg,
                                                );
                                                $headers = array(
                                                        'Authorization: key=' . $access_key,
                                                        'Content-Type: application/json',
                                                );
                                                #Send Reponse To FireBase Server
                                                $ch = curl_init();
                                                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                                                curl_setopt($ch, CURLOPT_POST, true);
                                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                                                $result = curl_exec($ch);
                                                curl_close($ch);
                                                return response()->json(['code' => 200, 'message' => 'Winner Anouned']);
                                        }
                                }
                        }
                }
        }




        public function auctionstatus(Request $request)
        {

                $validate = Validator::make($request->all(), [
                        'user_id' => 'required',
                        'status' => 'required'
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        if ($request->status >= 3) {
                                $auction = Auction::where('winner', $request->user_id)->where('status', '>=', $request->status)->orderby('winner_date', 'desc')->get();
                        } else {
                                $auction = Auction::where('winner', $request->user_id)->where('status', $request->status)->orderby('winner_date', 'desc')->get();
                        }

                        $new = [];
                        if (!empty($auction)) {
                                foreach ($auction as $value) {

                                        if (!empty($value->lead)) {

                                                $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id')->first();
                                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                                        $query->where('title', 'Front Main')
                                                                ->orwhere('title', 'Front Left')
                                                                ->orWhere('title', 'Rear Main')
                                                                ->orWhere('title', 'Rear Right');
                                                })->select('image')->limit('5')->get();
                                                $newimagearray = [];

                                                if (!empty($images)) {
                                                        foreach ($images as $newimageslist) {


                                                                if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                                } else {
                                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                                                }

                                                                array_push($newimagearray, ['image' => $url]);
                                                        }
                                                }
                                                // return   $newimagearray;

                                                $lead['id']  = $value->lead->id ?? '';
                                                $lead['winning_date']  = $value->winner_date ?? '';
                                                $lead['brand'] = $value->lead->brand ?? '';
                                                $lead['model'] = $value->lead->model ?? '';
                                                $lead['colour'] = $value->lead->colour ?? '';
                                                $lead['km_driven'] = $value->lead->km_driven ?? '';
                                                $lead['city'] = $value->lead->city ?? '';
                                                $lead['ownership'] = $value->lead->ownership ?? '';
                                                $lead['engine_type'] = $value->lead->engine_type ?? '';
                                                $lead['registration_in'] = $value->lead->registration_in ?? '';
                                                $lead['transmission'] = $value->lead->transmission ?? '';
                                                $lead['images'] = $newimagearray;
                                                $lead['closure_by'] = $value->closure_by ?? '';

                                                if ($value->status == 1) {
                                                        $lead['car_status'] = 'In Negotiation';
                                                }
                                                if ($value->status == 2) {
                                                        $lead['car_status'] = 'Procured';
                                                }
                                                if ($value->status == 3) {
                                                        $lead['car_status'] = 'RC Transfer';
                                                }

                                                if ($value->status == 4) {
                                                        $lead['car_status'] = 'Out For Delivery';
                                                }

                                                $lead['car_alphabetic_status'] = $value->status;
                                                $lead['numericstatus'] = $value->status;
                                                $lead['hold_amount'] = $value->hold_amount ?? '';
                                                $lead['next_penalty'] = $value->next_penalty ?? '';
                                                $lead['hold_amount'] = $value->hold_amount ?? '';
                                                if ($value->rc_image_status == 0) {
                                                        $lead['rc_image_alphabaticstatus'] = "Not Uploaded";
                                                } else {
                                                        $lead['rc_image_alphabaticstatus'] = "Uploaded";
                                                }

                                                $lead['rc_image_status'] = $value->rc_image_status;

                                                $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();
                                                // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                // $exist = DB::table('bid_amounts')->where('auction_id',$value->id)->orderby('id','desc')->limit(1)->get();

                                                if (!empty($exist)) {
                                                        if ($exist->auction_amount != null) {
                                                                $highestbid = $exist->auction_amount;
                                                        }
                                                }






                                                // $exist = DB::select('SELECT * FROM bid_amounts where auction_id=' . $value->id . ' and auction_amount=(SELECT   MAX(auction_amount) FROM `bid_amounts`)');
                                                // $exist = Auction::where('id', $request->auction_id)->orderBy('id','desc')->select('*')->first();

                                                array_push($new, array(
                                                        "id" => $value->id,
                                                        "fmv_amount" => $value->fmv_amount,
                                                        "auction_id" => $value->auction_id,
                                                        "highest_bid" => $value->winner_amount ?? 0,
                                                        "lead_id" => $value->lead_id,
                                                        "ancherpercentage" => $value->ancherpercentage,
                                                        "ancheramount" => $value->ancheramount,
                                                        "token_amount" => $value->token_amount,
                                                        "start_date" => $value->start_date,
                                                        "start_time" => date('H:i:s', strtotime($value->start_time)),
                                                        "end_time" => date('H:i:s', strtotime($value->end_time)),
                                                        "step_price" => $value->step_price,
                                                        "created_at" => $value->created_at,
                                                        "updated_at" => $value->updated_at,
                                                        "lead" => $lead,
                                                ));
                                        } else {
                                                return response(['code' => 400, 'message' => 'No Data found in Lead']);
                                        }
                                }

                                return response(['code' => 200, 'message' => 'Lead Found', 'data' => $new]);
                        } else {
                                return response(['code' => 400, 'message' => 'No Data found in negotiation']);
                        }
                }
        }

        public function upload(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'file' => 'required|mimes:doc,docx,pdf,txt,csv,jpg,jpeg,png|max:2048',
                        'auction_id' => 'required',
                ]);

                if ($validator->fails()) {

                        return response()->json(['error' => $validator->errors()], 401);
                }


                if ($file = $request->file('file')) {


                        // $request->image->move(public_path('uploads/rcimages'), $imageName);

                        // $path = $file->store('public/uploads/rcimages');

                        $name = $file->getClientOriginalName();
                        if ($file->move(public_path('uploads/rcimages'), $name)) {
                                $query = Auction::where('id', $request->auction_id)->update(['rc_image' => $name, 'rc_image_status' => 1]);
                                if ($query) {
                                        return response(['code' => 200, 'message' => 'File successfully uploaded',  "success" => true]);
                                } else {
                                        return response(['code' => 400, 'message' => 'Something went wrong']);
                                }
                        } else {
                                return response(['code' => 400, 'message' => 'Something went wrong']);
                        }


                        $query = Auction::where('id', $request->auction_id)->update(['rc_image' => $name, 'rc_image_status' => 1]);
                        if ($query) {
                                return response(['code' => 400, 'message' => 'File successfully uploaded',  "success" => true]);
                        } else {
                                return response(['code' => 400, 'message' => 'No Data found in negotiation']);
                        }
                }
        }


        public function newhash(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'key' => 'required',
                        'txnid' => 'required',
                        'amount' => 'required',
                        'productinfo' => 'required',
                        'firstname' => 'required',
                        'email' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {

                        $key = $request->key;
                        $txnid = $request->txnid;
                        $amount = $request->amount;
                        $productinfo = $request->productinfo;
                        $firstname = $request->firstname;
                        $email = $request->email;

                        $salt = "LdETVbGZvcs94QM9XcHIFzYjTkz0frZ8"; //Please change the value with the live salt for production environment
                        //hash sequence

                        //String hashSequence = key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5||||||salt;
                        $hashSeq = $salt . '|' . $txnid . '|' . $amount . '|' . $productinfo . '|' . $firstname . '|' . $email . '|' . '|||||||||||' . $key;
                        $hash = hash("sha512", $hashSeq);
                        // error_log("all posted variables:".print_r($_POST,true));
                        // echo $hash;
                        return response(['code' => 200, 'message' => 'Successfully generated', 'data' => $hash]);
                }
        }



        public function responsehash(Request $request)
        {


                $validator = Validator::make($request->all(), [
                        'key' => 'required',
                        'txnid' => 'required',
                        'amount' => 'required',
                        'productinfo' => 'required',
                        'firstname' => 'required',
                        'email' => 'required',
                        'status' => 'required',
                        'hashvalues' => 'required',
                        'mobile' => 'required',

                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {

                        $key = $request->key;
                        $txnid = $request->txnid;
                        $amount = $request->amount;
                        $productinfo = $request->productinfo;
                        $firstname = $request->firstname;
                        $status = $request->status;
                        $email = $request->email;
                        $postedhash = $request->hashvalues;
                        $mobile = $request->mobile;

                        $salt = "LdETVbGZvcs94QM9XcHIFzYjTkz0frZ8"; //Please change the value with the live salt for production environment
                        //hash sequence


                        $responseHashSeq = $salt . '|' . $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key . '|' . $mobile;

                        $calculated_hash = hash("sha512", $responseHashSeq);
                        // error_log("all posted variables:".print_r($_POST,true));
                        // error_log("calculated hash:".$calculated_hash);

                        if ($calculated_hash == $postedhash) {
                                return response(['code' => 200, 'message' => 'transaction is valid', 'data' => $calculated_hash]);
                        } else {
                                return response(['code' => 400, 'message' => 'transaction tampered', 'data' => $calculated_hash]);
                        }
                }
        }




        public function submittokenamount(Request $request)
        {
                $validate = Validator::make($request->all(), [
                        'auction_id' => 'required',
                        'txn_id' => 'required',
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {
                        $data['txn_id'] = $request->txn_id;

                        date_default_timezone_set('Asia/Kolkata');
                        $data['txn_time'] = date('Y-m-d H:i:s');
                        $data['token_paid'] = '1';
                        $data['status'] = '3';

                        DB::table('auctions')->where('id', $request->auction_id)->update($data);

                        $details = DB::table('auctions')->where('id', $request->auction_id)->first();
                        $dealer = DB::table('delears')->where('id', $details->winner)->first();

                        $msgx = "You have successfully paid the token amount. Kindly pay the remaining payment and upload RC to get the car";

                        if (!empty($dealer->token)) {
                                $access_key = 'AAAApcVF31Q:APA91bE2c4a7o4GODhDPXKc59Sf9SNmcKoTTgJQurMeQEvd1MyqALkipNi2qRyPf_Ig1WaF69NUUG6h18uNUADMkHOHTOpMxO41EV-qi2O1Zov499I2wS9fQbeYR4llbx4KRlWL10fV6';

                                $msg = array(
                                        'body' => $msgx,
                                        'title' => "Congratulations",
                                );
                                $fields = array(
                                        'to' => $dealer->token,
                                        'notification' => $msg,
                                );
                                $headers = array(
                                        'Authorization: key=' . $access_key,
                                        'Content-Type: application/json',
                                );
                                #Send Reponse To FireBase Server
                                $ch = curl_init();
                                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                                curl_setopt($ch, CURLOPT_POST, true);
                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                                $result = curl_exec($ch);
                                curl_close($ch);
                        }

                        return response()->json(['code' => 200, 'status' => 'Payment Received']);
                }
        }

        public function ocbwinner(Request $request)
        {


                $validate = Validator::make($request->all(), [
                        'auction_id' => 'required',
                        'dealer_id' => 'required',
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {
                        $data['winner'] = $request->dealer_id;

                        $details = DB::table('auctions')->where('id', $request->auction_id)->first();

                        $data['status'] = '2';
                        $data['readed'] = '1';
                        $data['winner_amount'] = (int)$details->closure_amount;
                        $data['token_amount'] = (int)$details->closure_amount  / 10;
                        $data['is_ocb'] = 1;
                        $data['winner_date'] = now();
                        // TOKEN AMOUNT
                        if ($request->has('is_delear')) {
                                if ($request->is_delear  == 1) {
                                        $data['winner_type'] = 1; // means that is user

                                }
                        }

                        DB::table('auctions')->where('id', $request->auction_id)->update($data);

                        $dealer = DB::table('delears')->where('id', $details->winner)->first();

                        $msgx = "Congratulations!  your just accepted the  quick buy for the  $details->auction_id";

                        if (!empty($dealer->token)) {
                                $access_key = 'AAAAnJypePA:APA91bFlebv6Wg-M-RdR5F9EcLOQrvXqpwEtzA3VWSDMi9l0oMBNOkvmh4QWoylPHTOjHMKCAkL3SjZe5wVmAbSRe7cnWX6aLQVJnVOBjrooeUct5mPxRaeUMbhWyTK-86F8hVrf829I';

                                $msg = array(
                                        'body' => $msgx,
                                        'title' => "Congratulations",
                                );
                                $fields = array(
                                        'to' => $dealer->token,
                                        'notification' => $msg,
                                );
                                $headers = array(
                                        'Authorization: key=' . $access_key,
                                        'Content-Type: application/json',
                                );
                                #Send Reponse To FireBase Server
                                $ch = curl_init();
                                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                                curl_setopt($ch, CURLOPT_POST, true);
                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                                $result = curl_exec($ch);
                                curl_close($ch);
                        }






                        $fetchdata = DB::table('auctions')->join('leads', 'leads.id', 'auctions.lead_id')->select('winner', 'winner_amount', 'leads.*', 'auction_id')->where('auctions.id', $request->auction_id)->first();

                        // $fetchdata =  DB::table('bid_amounts')->join('auctions', 'auctions.id', 'bid_amounts.auction_id')->join('leads', 'leads.id', 'auctions.lead_id')->select('bid_amounts.*', 'auctions.auction_id', 'leads.unique_id', 'leads.brand', 'auctions.id as auid')->latest()->first();

                        //   get lead id 

                        // if ($fetchdata->auction_amount > 0 && $fetchdata->auction_amount <= 100000) {
                        //     $marginamount1 = 10000;
                        // }
                        // if ($fetchdata->auction_amount > 100000 && $fetchdata->auction_amount <= 300000) {
                        //     $marginamount1 = 25000;
                        // }
                        // if ($fetchdata->auction_amount > 300000 && $fetchdata->auction_amount <= 500000) {
                        //     $marginamount1 = 35000;
                        // }
                        // if ($fetchdata->auction_amount > 500000 && $fetchdata->auction_amount <= 1000000) {
                        //     $marginamount1 = 45000;
                        // }
                        // if ($fetchdata->auction_amount > 1000000) {
                        //     $marginamount1 = 1000000;
                        // }



                        $raamount = $fetchdata->winner_amount;

                        $bidData = [
                                'ocb' => true,
                                'auction_amount' => $raamount ?? '',
                                'unique_id' => $fetchdata->unique_id ?? '',
                                'brand' => $fetchdata->brand ?? '',
                                'auction_id' => strtolower($fetchdata->auction_id) ?? '',
                                'raamount' => $raamount ?? 0,
                                'lead_id' => $fetchdata->id ?? ''

                                // other bid data...
                        ];



                        return event(new LatestAuctionBid($bidData));

                        return response()->json(['code' => 200, 'status' => 'OCB Winner']);
                }
        }





        public function myauctioncarstatus(Request $request)
        {
                $validate = Validator::make($request->all(), [
                        'auction_id' => 'required',
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        $details = DB::table('auctions')->where('id', $request->auction_id)->first();

                        $data = new stdClass;
                        $data->auction_won_date = $details->winner_date;

                        if ($details->token_paid) {
                                $data->procured_paid_status = "Paid";
                        } else {
                                $data->procured_paid_status = "";
                        }


                        return response()->json(['code' => 200, 'status' => 'OCB Winner', 'data' => $data]);
                }
        }



        public function allstates(Request $request)
        {
                $validate = Validator::make($request->all(), [
                        'dealer_id' => 'required',
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        $details = DB::table('states')->where('country_id', '101')->get();
                        $data = [];

                        if (!empty($details)) {
                                foreach ($details as $values) {
                                        $selected = 0;

                                        $selec = DB::table('delears')->whereRaw('FIND_IN_SET("' . $values->name . '", my_states)')->where('id', $request->dealer_id)->first();
                                        if (!empty($selec)) {
                                                $selected = 1;
                                        }

                                        array_push($data, array('name' => $values->name, 'selected' => $selected));
                                }
                        }

                        return response()->json(['code' => 200, 'status' => 'States Found', 'data' => $data]);
                }
        }



        public function updatestates(Request $request)
        {
                $validate = Validator::make($request->all(), [
                        'dealer_id' => 'required',
                        'states' => 'required',
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        $data['my_states'] = $request->states;
                        $details = DB::table('delears')->where('id', $request->dealer_id)->update($data);

                        return response()->json(['code' => 200, 'status' => 'States Updated']);
                }
        }




        public function auctionstatusoverview(Request $request)
        {

                $validate = Validator::make($request->all(), [
                        'dealer_id' => 'required',
                        'auction_id' => 'required'
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        $auction = Auction::where('id', $request->auction_id)->first();

                        $details = new stdClass();
                        $details->winner_date = $auction->winner_date ?? '';
                        $details->procured_paid = ($auction->token_paid == '1') ? '1' : '0';
                        $details->current_status = '';

                        if ($auction->status == 1) {
                                $details->current_status = 'In Negotiation';
                        }
                        if ($auction->status == 2) {
                                $details->current_status = 'Procured';
                        }
                        if ($auction->status == 3) {
                                $details->current_status = 'RC Transfer';
                        }

                        if ($auction->status == 4) {
                                $details->current_status = 'Out For Delivery';
                        }

                        return response(['code' => 200, 'message' => 'Lead Found', 'data' => $details]);
                }
        }


        // website

        public function getcustomercars(Request $request)
        {


                $leads = Lead::where('cwebsite_sent_status', 1)->orderby('id', 'desc')->ordery('id', 'desc')->limit(100)->get();

                $new = [];

                if (!empty($leads)) {
                        foreach ($leads as $value) {

                                $inspect = InspectDetail::where('lead_id', $value->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'varient')->first();
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                        //  $query->where('title', 'like', '%Front Main%')
                                        //          ->orwhere('title', 'like', '%Front Left%')
                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                        $query->where('title', 'Front Main');
                                        // ->orwhere('title', 'Front Left')
                                        // ->orWhere('title', 'Rear Main')
                                        // ->orWhere('title', 'Rear Right');
                                })->select('image')->limit('1')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                }
                                // return   $newimagearray;
                                $lead['id']  = $value->id ?? '';
                                $lead['brand'] = $value->brand ?? '';
                                $lead['model'] = $value->model ?? '';
                                $lead['colour'] = $value->colour ?? '';
                                $lead['km_driven'] = $value->km_driven ?? '';
                                $lead['city'] = $value->city ?? '';
                                $lead['ownership'] = $value->ownership ?? '';
                                $lead['varient'] = $inspect->varient ?? '';
                                $lead['engine_type'] = $value->engine_type ?? '';
                                $lead['registration_in'] = $value->registration_in ?? '';
                                $lead['transmission'] = $value->transmission ?? '';
                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                $lead['car_type'] = $inspect->car_type ?? '';
                                $lead['selling_amount'] = $value->cwebsite_price ?? '';
                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                $lead['images'] = $newimagearray;
                                $lead['assured']  = 0;


                                array_push($new, array("lead" => $lead));
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }
        public function assuredcars(Request $request)
        {


                $leads = Lead::where('website_sent_status', 1)->orderby('id', 'desc')->get();

                $new = [];

                if (!empty($leads)) {
                        foreach ($leads as $value) {

                                $inspect = InspectDetail::where('lead_id', $value->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'varient')->first();
                                $images = DB::table('websites')->where('lead_id', $value->id)->where(function ($query) {
                                        //  $query->where('title', 'like', '%Front Main%')
                                        //          ->orwhere('title', 'like', '%Front Left%')
                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                        $query->where('title', 'Front Main');
                                })->select('image')->limit('5')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/website/' . $newimageslist->image]);
                                }
                                // return   $newimagearray;
                                $lead['id']  = $value->id ?? '';
                                $lead['brand'] = $value->brand ?? '';
                                $lead['model'] = $value->model ?? '';
                                $lead['colour'] = $value->colour ?? '';
                                $lead['km_driven'] = $value->km_driven ?? '';
                                $lead['city'] = $value->city ?? '';
                                $lead['ownership'] = $value->ownership ?? '';
                                $lead['varient'] = $inspect->varient ?? '';
                                $lead['engine_type'] = $value->engine_type ?? '';
                                $lead['registration_in'] = $value->registration_in ?? '';
                                $lead['transmission'] = $value->transmission ?? '';
                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                $lead['car_type'] = $inspect->car_type ?? '';
                                $lead['selling_amount'] = $value->website_price ?? '';
                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                $lead['images'] = $newimagearray;
                                $lead['assured']  = 1;


                                array_push($new, array("lead" => $lead));
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/website/";

                return response(['code' => 200, 'data' => $data]);
        }



        public function getcustomerrelatedcars(Request $request)
        {

                // first get name  
                $getleaddata =  Lead::where('id', $request->lead_id)->first();

                $leads = Lead::where('cwebsite_sent_status', 1)->where('id', '!=', $request->lead_id)->where('brand', 'LIKE', $request->brand . '%')->get();

                $new = [];

                if (!empty($leads)) {
                        foreach ($leads as $value) {

                                $inspect = InspectDetail::where('lead_id', $value->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'varient')->first();
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                        //  $query->where('title', 'like', '%Front Main%')
                                        //          ->orwhere('title', 'like', '%Front Left%')
                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                        $query->where('title', 'Front Main');
                                })->select('image')->limit('50')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {


                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }

                                        array_push($newimagearray, ['image' => $url]);
                                }
                                // return   $newimagearray;
                                $lead['id']  = $value->id ?? '';
                                $lead['brand'] = $value->brand ?? '';
                                $lead['model'] = $value->model ?? '';
                                $lead['colour'] = $value->colour ?? '';
                                $lead['km_driven'] = $value->km_driven ?? '';
                                $lead['varient'] = $inspect->varient ?? '';

                                $lead['city'] = $value->city ?? '';
                                $lead['ownership'] = $value->ownership ?? '';
                                $lead['engine_type'] = $value->engine_type ?? '';
                                $lead['registration_in'] = $value->registration_in ?? '';
                                $lead['transmission'] = $value->transmission ?? '';
                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                $lead['car_type'] = $inspect->car_type ?? '';
                                $lead['selling_amount'] = $value->cwebsite_price ?? '';
                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                $lead['refurbished_price'] = $value->refurbished_price ?? '';
                                $lead['images'] = $newimagearray;


                                array_push($new, array("lead" => $lead));
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }
        public function getassuredrelatedcars(Request $request)
        {

                // first get name  
                $getleaddata =  Lead::where('id', $request->lead_id)->first();

                $leads = Lead::where('website_sent_status', 1)->where('id', '!=', $request->lead_id)->where('brand', 'LIKE', $request->brand . '%')->orderby('id', 'desc')->get();

                $new = [];

                if (!empty($leads)) {
                        foreach ($leads as $value) {

                                $inspect = InspectDetail::where('lead_id', $value->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'varient')->first();
                                $images = DB::table('websites')->where('lead_id', $value->id)->where('title', 'Front Main')->select('image')->limit('5')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/website/' . $newimageslist->image]);
                                }
                                // return   $newimagearray;
                                $lead['id']  = $value->id ?? '';
                                $lead['brand'] = $value->brand ?? '';
                                $lead['model'] = $value->model ?? '';
                                $lead['colour'] = $value->colour ?? '';
                                $lead['km_driven'] = $value->km_driven ?? '';
                                $lead['varient'] = $inspect->varient ?? '';

                                $lead['city'] = $value->city ?? '';
                                $lead['ownership'] = $value->ownership ?? '';
                                $lead['engine_type'] = $value->engine_type ?? '';
                                $lead['registration_in'] = $value->registration_in ?? '';
                                $lead['transmission'] = $value->transmission ?? '';
                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                $lead['car_type'] = $inspect->car_type ?? '';
                                $lead['selling_amount'] = $value->website_price ?? '';
                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                $lead['images'] = $newimagearray;


                                array_push($new, array("lead" => $lead));
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/website/";

                return response(['code' => 200, 'data' => $data]);
        }


        public function  webotp(Request $request)
        {
                // otp

                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                        'lead_id' => 'required'
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'status' => $validator->errors()], 401);
                } else {


                        $customerinfo = DB::table('customerrequest')->where('mobile', $request->mobile)->where('lead_id', $request->lead_id)->first();
                        $rand = rand(111111, 999999);
                        // $rand = 222222;

                        if ($request->mobile == '8595529873') {
                                $rand = '666666';
                        }

                        $msg = urlencode(
                                $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
                        );


                        if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {

                                if (!empty($customerinfo)) {
                                        $updateotp  =  DB::table('customerrequest')->where('mobile', $request->mobile)->where('lead_id', $request->lead_id)->update(['otp' =>  $rand]);
                                        return response()->json(['code' => 200, 'status' => ['OTP sent to your mobile']]);




                                        // check if the is  active or blocked



                                } else {


                                        $updateotp  =  DB::table('customerrequest')->insert(['mobile' => $request->mobile, 'otp' => $rand, 'lead_id' => $request->lead_id, 'created_at' => now()]);
                                        if ($updateotp) {
                                                return response()->json(['code' => 200, 'status' => ['OTP sent to your mobile']]);
                                        } else {
                                                return response()->json(['code' => 401, 'status' => ['something went wrong please try again letter']]);
                                        }

                                        return response()->json(['code' => 401, 'status' => 'Dealer Blocked']);
                                }
                        } else {
                                return response()->json(['code' => 401, 'status' => 'No user found ']);
                        }









                        //         if ($updateotp) {
                        //                 return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile']);
                        //         } else {
                        //                 return response()->json(['code' => 401, 'status' => 'something went wrong please try again letter']);
                        //         }
                        // } else {
                        //         return response()->json(['code' => 401, 'status' => 'something went wrong']);
                        // }


                }



                //  // hit the mobile api






        }


        public  function webotpverify(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                        'otp' => 'required',
                        'lead_id' => 'required'
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {


                        $customerinfo =  DB::table('customerrequest')->where('mobile', $request->mobile)->where('lead_id', $request->lead_id)->first();

                        if (!empty($customerinfo)) {

                                if ($customerinfo->otp == $request->otp) {

                                        // $token = $request->token ??  '';

                                        $update = DB::table('customerrequest')->where('mobile', $request->mobile)->where('lead_id', $request->lead_id)->update(['is_verified' => 1]);



                                        return response()->json(['code' => 200, 'status' => ['OTP verified'], 'link' => "https://crm.unificars.com/api/downloadPDF/inspection-report/" . $request->lead_id]);
                                } else {
                                        return response()->json(['code' => 401, 'status' => ['Wrong OTP']]);
                                }
                        } else {
                                return response()->json(['code' => 401, 'status' => ['No user found ']]);
                        }
                }

                //  // hit the mobile api



        }



        public function filterswebpricesidebar(Request $request)
        {

                $array = $request->model;

                $leads = Lead::where('cwebsite_sent_status', 1)->where('ownership', 'LIKE',  $request->owner . '%')
                        ->where('engine_type', 'LIKE',  $request->type . '%')
                        ->where('model', 'LIKE', $request->year . '%')
                        ->where('brand', 'LIKE', '%' . $request->brand . '%')
                        ->where(function ($query) use ($array) {
                                for ($i = 0; $i < count($array); $i++) {
                                        $query->orwhere('brand', 'like',  '%' . $array[$i] . '%');
                                }
                        })
                        ->whereBetween('cwebsite_price', [$request->min_price, $request->max_price])
                        ->orderby('id', 'desc')

                        ->paginate(13);


                $new = [];

                if (!empty($leads)) {
                        foreach ($leads as $value) {

                                $inspect = InspectDetail::where('lead_id', $value->id)->first();
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                        //  $query->where('title', 'like', '%Front Main%')
                                        //          ->orwhere('title', 'like', '%Front Left%')
                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                        $query->where('title', 'Front Main');
                                        // ->orwhere('title', 'Front Left')
                                        // ->orWhere('title', 'Rear Main')
                                        // ->orWhere('title', 'Rear Right');
                                })->select('image')->limit('1')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        // array_push($lhstailightimages, ['image' =>$url]);




                                        array_push($newimagearray, ['image' => $url]);
                                }


                                $mandate = !empty($inspect->manufacturing_date)
                                        ? (strpos($inspect->manufacturing_date, '/') !== false ? $inspect->manufacturing_date : date('m/Y', strtotime($inspect->manufacturing_date)))
                                        : '';
                                // return   $newimagearray;
                                $lead['id']  = $value->id ?? '';
                                $lead['brand'] = $value->brand ?? '';
                                $lead['model'] = $value->model ?? '';
                                $lead['colour'] = $value->colour ?? '';
                                $lead['km_driven'] = $value->km_driven ?? '';
                                $lead['city'] = $value->city ?? '';
                                $lead['varient'] = $inspect->varient ?? '';
                                $lead['ownership'] = $value->ownership ?? '';
                                $lead['engine_type'] = $value->engine_type ?? '';
                                $lead['registration_in'] = $value->registration_in ?? '';


                                $lead['manufacturing_date'] = $mandate ?? '';

                                $lead['transmission'] = $value->transmission ?? '';
                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                $lead['car_type'] = $inspect->car_type ?? '';
                                $lead['refurbished_price'] = $value->refurbished_price ?? '';
                                $lead['selling_amount'] = $value->cwebsite_price ?? '';
                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                $lead['images'] = $newimagearray;


                                array_push($new, array("lead" => $lead));
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }


        public function featuredcars(Request $request)
        {

                // $array = $request->model;

                $new = [];

                $leads = Lead::where('featured', 1)
                        ->orderby('id', 'desc')->get();


                if (!empty($leads)) {
                        foreach ($leads as $value) {

                                $inspect = InspectDetail::where('lead_id', $value->id)->first();
                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                        //  $query->where('title', 'like', '%Front Main%')
                                        //          ->orwhere('title', 'like', '%Front Left%')
                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                        $query->where('title', 'Front Main');
                                        // ->orwhere('title', 'Front Left')
                                        // ->orWhere('title', 'Rear Main')
                                        // ->orWhere('title', 'Rear Right');
                                })->select('image')->limit('1')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                        } else {
                                                $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                        }


                                        // array_push($lhstailightimages, ['image' =>$url]);




                                        array_push($newimagearray, ['image' => $url]);
                                }


                                $mandate = !empty($inspect->manufacturing_date)
                                        ? (strpos($inspect->manufacturing_date, '/') !== false ? $inspect->manufacturing_date : date('m/Y', strtotime($inspect->manufacturing_date)))
                                        : '';
                                // return   $newimagearray;
                                $lead['id']  = $value->id ?? '';
                                $lead['brand'] = $value->brand ?? '';
                                $lead['model'] = $value->model ?? '';
                                $lead['colour'] = $value->colour ?? '';
                                $lead['km_driven'] = $value->km_driven ?? '';
                                $lead['city'] = $value->city ?? '';
                                $lead['varient'] = $inspect->varient ?? '';
                                $lead['ownership'] = $value->ownership ?? '';
                                $lead['engine_type'] = $value->engine_type ?? '';
                                $lead['registration_in'] = $value->registration_in ?? '';


                                $lead['manufacturing_date'] = $mandate ?? '';

                                $lead['transmission'] = $value->transmission ?? '';
                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                $lead['car_type'] = $inspect->car_type ?? '';
                                $lead['refurbished_price'] = $value->refurbished_price ?? '';
                                $lead['selling_amount'] = $value->cwebsite_price ?? '';
                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                $lead['images'] = $newimagearray;


                                array_push($new, array("lead" => $lead));
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }


        public function filterswebpricesidebar2(Request $request)
        {
                $models = $request->input('model', []);
                $owners = $request->input('owner', []);
                $types = $request->input('type', []);
                $years = $request->input('year', []);
                $brands = $request->input('brand', []);
                $minPrice = $request->input('min_price', 0);
                $maxPrice = $request->input('max_price', 9999999);
                $limit = $request->input('limit', 200);

                // Eager load inspectDetail and images with filter on images title 'Front Main'
                $leadsQuery = Lead::with(['inspectDetail.images' => function ($query) {
                        $query->where('title', 'Front Main')->select('inspect_detail_id', 'image');
                }])->where('cwebsite_sent_status', 1);

                if (!empty($owners)) {
                        $leadsQuery->whereIn('ownership', $owners);
                }
                if (!empty($types)) {
                        $leadsQuery->whereIn('engine_type', $types);
                }
                if (!empty($years)) {
                        $leadsQuery->whereIn('model', $years);
                }
                if (!empty($brands)) {
                        $leadsQuery->whereIn('brand', $brands);
                }
                if (!empty($models)) {
                        $leadsQuery->where(function ($query) use ($models) {
                                foreach ($models as $model) {
                                        $query->orWhere('brand', 'like', '%' . $model . '%');
                                }
                        });
                }

                $leads = $leadsQuery->whereBetween('cwebsite_price', [$minPrice, $maxPrice])
                        ->orderBy('id', 'desc')
                        ->paginate($limit);

                $new = [];

                foreach ($leads as $value) {
                        $inspect = $value->inspectDetail;

                        // Use eager loaded images, limit to 1
                        $images = $inspect ? $inspect->images->take(1) : collect();

                        $newimagearray = [];
                        foreach ($images as $newimageslist) {
                                $url = strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false
                                        ? str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image)
                                        : 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                array_push($newimagearray, ['image' => $url]);
                        }

                        $mandate = !empty($inspect->manufacturing_date)
                                ? (strpos($inspect->manufacturing_date, '/') !== false ? $inspect->manufacturing_date : date('m/Y', strtotime($inspect->manufacturing_date)))
                                : '';

                        $lead = [
                                'id' => $value->id ?? '',
                                'brand' => $value->brand ?? '',
                                'model' => $value->model ?? '',
                                'colour' => $value->colour ?? '',
                                'km_driven' => $value->km_driven ?? '',
                                'city' => $value->city ?? '',
                                'varient' => $inspect->varient ?? '',
                                'ownership' => $value->ownership ?? '',
                                'engine_type' => $value->engine_type ?? '',
                                'registration_in' => $value->registration_in ?? '',
                                'manufacturing_date' => $mandate ?? '',
                                'transmission' => $value->transmission ?? '',
                                'engine_rating' => $inspect->engine_rating ?? '',
                                'car_type' => $inspect->car_type ?? '',
                                'refurbished_price' => $value->refurbished_price ?? '',
                                'selling_amount' => $value->cwebsite_price ?? '',
                                'structural_damage' => $inspect->structural_damage ?? '',
                                'images' => $newimagearray
                        ];

                        array_push($new, ['lead' => $lead]);
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response()->json([
                        'code' => 200,
                        'data' => $data,
                        'pagination' => [
                                'total' => $leads->total(),
                                'per_page' => $leads->perPage(),
                                'current_page' => $leads->currentPage(),
                                'last_page' => $leads->lastPage(),
                                'from' => $leads->firstItem(),
                                'to' => $leads->lastItem(),
                        ]
                ]);
        }






        public function filtersassuredsidebar(Request $request)
        {

                $array = $request->model;

                // if ($request->min_price  == '100000' && $request->max_price  == '2400000' ) {
                //         $leads = Lead::where('website_sent_status', 1)->orderby('id', 'desc')->get();
                // } else {
                $leads = Lead::where('website_sent_status', 1)->where('ownership', 'LIKE',  $request->owner . '%')
                        ->where('engine_type', 'LIKE',  $request->type . '%')
                        ->where('model', 'LIKE', $request->year . '%')
                        ->where('brand', 'LIKE', '%' . $request->brand . '%')
                        ->where(function ($query) use ($array) {
                                for ($i = 0; $i < count($array); $i++) {
                                        $query->orwhere('brand', 'like',  '%' . $array[$i] . '%');
                                }
                        })
                        ->whereBetween('website_price', [$request->min_price, $request->max_price])

                        ->orderby('id', 'desc')

                        ->get();
                // }



                //  ->where(function($query) use ($request){
                //         return 
                //         $query->where('ownership', 'LIKE',  $request->owner . '%')
                //         ->where('engine_type', 'LIKE',  $request->type. '%')
                //         ->where('model', 'LIKE',$request->year. '%')
                //         ->where('brand', 'LIKE', '%' .$request->brand. '%')
                //         ->whereBetween('cwebsite_price', [$request->min_price, $request->max_price]);
                // })


                //         if (!empty($request->min_price) && ($request->owner  == "") && $request->year == ''  && $request->type  =='') {
                //                 $leads = Lead::where('cwebsite_sent_status', 1)->whereBetween('cwebsite_price', [$request->min_price, $request->max_price])->get();
                //         }

                //         if (!empty($request->owner)  && ($request->min_price == '' && $request->year == '')  && $request->type  =='') {

                //                 $leads = Lead::where('cwebsite_sent_status', 1)->where('ownership', 'LIKE', '%' . $request->owner . '%')->get();
                //         }


                //         if (!empty($request->min_price) && ($request->owner  != "")  && $request->year != '' && $request->type  =='') {

                //                 $leads = Lead::where('cwebsite_sent_status', 1)->where('model', $request->year)->whereBetween('cwebsite_price', [$request->min_price, $request->max_price])->where('ownership', 'LIKE', '%' . $request->owner . '%')->get();
                //         }
                //         if (!empty($request->min_price) && ($request->owner  != "")  && $request->year == ''  && $request->type  =='') {

                //                 $leads = Lead::where('cwebsite_sent_status', 1)->whereBetween('cwebsite_price', [$request->min_price, $request->max_price])->where('ownership', 'LIKE', '%' . $request->owner . '%')->get();
                //         }

                //         if (!empty($request->min_price) && ($request->owner  == "")  && $request->year != ''  && $request->type  =='') {

                //                 $leads = Lead::where('cwebsite_sent_status', 1)->where('model', $request->year)->whereBetween('cwebsite_price', [$request->min_price, $request->max_price])->get();
                //         }

                //         if (!empty($request->type) && ($request->year  != "")  && ($request->owner  == "")&&  $request->min_price == ''){

                //                 $leads = Lead::where('cwebsite_sent_status', 1)->where('engine_type', $request->type)->where('model',$request->year)->get();
                //         }
                //         if (($request->type !='') && ($request->year  != "")  && ($request->owner  == "") &&  ($request->min_price !='') ){

                //                 $leads = Lead::where('cwebsite_sent_status', 1)
                //                 ->where(function($query) use ($request){
                //                         return 
                //                         $query->where('engine_type', $request->type)->where('model',$request->year)->whereBetween('cwebsite_price', [$request->min_price, $request->max_price]);
                //                 })->get();
                //         }
                //         if (($request->type !='') && ($request->year  == "")  && ($request->owner  != "") &&  ($request->min_price !='') ){

                //                 $leads = Lead::where('cwebsite_sent_status', 1)->where('engine_type', $request->type)
                //                 ->where(function($query) use ($request){
                //                         return 

                //                         $query->where('ownership', 'LIKE', '%' . $request->owner . '%')
                //                         ->whereBetween('cwebsite_price', [$request->min_price, $request->max_price]);
                //                 })->get();
                //         }
                //         if (($request->type !='') && ($request->year  == "")  && ($request->owner  == "") &&  ($request->min_price =='') ){

                //                 $leads = Lead::where('cwebsite_sent_status', 1)
                //                 ->where('engine_type', $request->type)
                //                 ->get();
                //         }
                //         if (($request->type !='') && ($request->year  == "")  && ($request->owner  == "") &&  ($request->min_price !='') ){

                //                  $leads = Lead::where('cwebsite_sent_status', 1)
                //                 ->where(function($query) use ($request){
                //                         return $query->where('engine_type', $request->type)
                //                         ->whereBetween('cwebsite_price', [$request->min_price, $request->max_price]);
                //                 })->get();

                //         }
                //         if (($request->type !='') && ($request->year  != "")  && ($request->owner  != "") &&  ($request->min_price !='') ){

                //                  $leads = Lead::where('cwebsite_sent_status', 1)->where('model',$request->year)->where('ownership', 'LIKE', '%' . $request->owner . '%')
                //                 ->where(function($query) use ($request){
                //                         return $query->where('engine_type', $request->type)


                //                         ->whereBetween('cwebsite_price', [$request->min_price, $request->max_price]);
                //                 })->get();

                //         }
                //         if (($request->type !='') && ($request->year  != "")  && ($request->owner  == "") &&  ($request->min_price !='') ){

                //                 $leads = Lead::where('cwebsite_sent_status', 1)
                //                ->where(function($query) use ($request){
                //                        return $query->where('engine_type', $request->type)


                //                        ->whereBetween('cwebsite_price', [$request->min_price, $request->max_price]);
                //                })->get();

                //        }
                //        return count($leads);





                $new = [];

                if (!empty($leads)) {
                        foreach ($leads as $value) {

                                $inspect = InspectDetail::where('lead_id', $value->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'varient')->first();
                                // $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                //         //  $query->where('title', 'like', '%Front Main%')
                                //         //          ->orwhere('title', 'like', '%Front Left%')
                                //         //          ->orWhere('title', 'like', '%Rear Main%')
                                //         //          ->orWhere('title', 'like', '%Rear Right%');
                                //         $query->where('title', 'Front Main')
                                //                 ->orwhere('title', 'Front Left')
                                //                 ->orWhere('title', 'Rear Main')
                                //                 ->orWhere('title', 'Rear Right');
                                // })->select('image')->limit('5')->get();
                                // $newimagearray = [];
                                // foreach ($images as $newimageslist) {

                                //         array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image]);
                                // }

                                $images = DB::table('websites')->where('lead_id', $value->id)->where(function ($query) {
                                        //  $query->where('title', 'like', '%Front Main%')
                                        //          ->orwhere('title', 'like', '%Front Left%')
                                        //          ->orWhere('title', 'like', '%Rear Main%')
                                        //          ->orWhere('title', 'like', '%Rear Right%');
                                        $query->where('title', 'Front Main');
                                })->select('image')->limit('5')->get();
                                $newimagearray = [];
                                foreach ($images as $newimageslist) {

                                        array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/website/' . $newimageslist->image]);
                                }


                                // return   $newimagearray;
                                $lead['id']  = $value->id ?? '';
                                $lead['brand'] = $value->brand ?? '';
                                $lead['model'] = $value->model ?? '';
                                $lead['colour'] = $value->colour ?? '';
                                $lead['km_driven'] = $value->km_driven ?? '';
                                $lead['city'] = $value->city ?? '';
                                $lead['varient'] = $inspect->varient ?? '';

                                $lead['ownership'] = $value->ownership ?? '';
                                $lead['engine_type'] = $value->engine_type ?? '';
                                $lead['registration_in'] = $value->registration_in ?? '';
                                $lead['transmission'] = $value->transmission ?? '';
                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                $lead['car_type'] = $inspect->car_type ?? '';
                                $lead['selling_amount'] = $value->website_price ?? '';
                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                $lead['images'] = $newimagearray;


                                array_push($new, array("lead" => $lead));
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/website/";

                return response(['code' => 200, 'data' => $data]);
        }



        public   function booktestsendotp(Request $request)
        {


                $validator = Validator::make($request->all(), [
                        'phone' => 'required',
                        'name' => 'required',
                        'email' => 'required',
                        'lead_id' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {

                        //  // hit the mobile api 
                        $rand = rand(111111, 999999);
                        // $rand = 222222;
                        $msg = urlencode(
                                $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
                        );
                        if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->phone . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {
                                if (DB::table('customerrequests')->where('phone', $request->phone)->count() > 0) {
                                        DB::table('customerrequests')->where('phone', $request->phone)->update(['otp' => $rand, 'is_verified' => 0, 'updated_at' => now()]);
                                        // if user exist then update the current otp here and recode the data in  history

                                } else {
                                        DB::table('customerrequests')->insert([
                                                'phone' => $request->phone,
                                                'otp' => $rand,
                                                'name' => $request->name,
                                                'email' => $request->email,
                                                'created_at' => now(),
                                        ]);
                                }
                                DB::table('customerrequestshistory')->insert(
                                        [
                                                'phone' => $request->phone,
                                                'otp' => $rand,
                                                'name' => $request->name,
                                                'email' => $request->email,
                                                'created_at' => now(),
                                                'lead_id' => $request->lead_id,

                                        ]
                                );

                                // now look on the enquiry part
                                $getlastid = DB::table('leads')->where('pdi', 0)->orderBy('id', 'desc')->select('id', 'unique_id', 'mobile')->first();
                                if (!empty($getlastid->unique_id)) {
                                        $unique_id = str_replace("UNC-", "", $getlastid->unique_id);
                                        $code = "UNC-" . ($unique_id + 1);
                                } else {
                                        $code = "UNC-100";
                                }

                                // NOW GET THE LEAD DETAIL FIRST
                                $leaddetail =  DB::table('leads')->where('id', $request->lead_id)->first();
                                $latestid =  Lead::insertGetId(
                                        [
                                                'mobile' => $request->phone,
                                                'email' => $request->email,
                                                'cli_name' => $request->name,
                                                'email' => $request->email,
                                                'unique_id' => $code,
                                                'brand' => $leaddetail->brand,
                                                'model' => $leaddetail->model,
                                                'colour' => $leaddetail->colour,
                                                'km_driven' => $leaddetail->km_driven,
                                                'ownership' => $leaddetail->ownership,
                                                'engine_type' => $leaddetail->engine_type,
                                                'registration_in' => $leaddetail->registration_in,
                                                'transmission' => $leaddetail->transmission,
                                                'request_for' => 'Buy',
                                                'source' => 'Web Enquiry',
                                                'created_at' => now(),

                                        ]
                                );


                                $brandName = $leaddetail->model . ' ' . $leaddetail->brand;
                                $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

                                // $number = $mobile;
                                $number = $request->phone;
                                // $number = '8595529873';


                                $data = [
                                        "template_name" => "greeting_message",
                                        "broadcast_name" => "greeting_message_280120251324",
                                        "parameters" => [
                                                [
                                                        "name" => "name",
                                                        "value" => $brandName,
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




                                // DB::table('assign_leads')->insert(['lead_id' => $latestid, 'user_id' => 124, 'team_id' => 1, 'created_at' => now(), 'asigned_by' =>'1']);

                                // now assigned to sonia 
                                $getuserid =  DB::table('users')->where('role', 'Customer Associate')->orderby('id', 'desc')->first();


                                DB::table('assign_lead_to_fbca')->insert(['lead_id' => $latestid, 'ca_id' => $getuserid->id, 'assigned_by' => 1, 'status' => 'pending', 'created_at' => now()]);



                                return response()->json(['code' => 200, 'status' => ['OTP sent to your mobile']]);
                        } else {
                                return response()->json(['code' => 401, 'status' => ['something went wrong']]);
                        }
                }
        }

        public function verifybooktestdrive(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'phone' => 'required',
                        'otp' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        // get the otp from the db then validate  the otp 
                        $otp =   DB::table('customerrequests')->where('phone', $request->phone)->get(['id', 'otp']);
                        if ($otp[0]->otp == $request->otp) {
                                $users = DB::table('customerrequests')->where('phone', $request->phone)->update(['is_verified' => 1]);
                                // check if the record already exist like name and email  so redirect to profile page directory 
                                /* if exist 
                        then redirect to profile
                            else
                                else other feilds open while registration
                    */
                                // here 199 is just refrence means if email not exist then we open the other feilds
                                // return Config::get('app.downloadlink').$request->post('lead_id');

                                return response()->json(['code' => 200, 'message' => ['OTP verfied successfully']]);
                        } else {
                                return response()->json(['code' => 401, 'message' => ['Wrong OTP']]);
                        }
                }
        }



        public function getallbrandsdropdown2(Request $request)
        {
                $brands =  DB::table("makes")
                        ->join("makemodels", "makemodels.make_id", '=', 'makes.id')
                        ->where('makes.make', 'like', "%$request->brand_name%")
                        ->orwhere('makemodels.model', 'like', "%$request->brand_name%")
                        ->select('makes.id', 'makes.make', 'makemodels.id as modelid', 'makemodels.model')
                        ->limit(5)->get();

                $output = '';
                $arr = [];


                if (!empty($brands)) {
                        foreach ($brands  as $list) {
                                array_push($arr, ucfirst($list->make) . ucfirst($list->model));
                        }
                        return response()->json(['code' => 200, 'result' => $arr]);
                }
        }


        public function getbrandsss(Request $request)
        {
                $brands =  DB::table("makes")->get();
                $brandarray = [];
                $modelarr = [];
                $arry = [];
                foreach ($brands as $newname) {

                        // get the  model of the brand
                        $model =  DB::table("makemodels")->where('make_id', $newname->id)->get();
                        foreach ($model as $modelname) {
                                array_push($modelarr, [$modelname->model ?? '']);

                                // array_push( $modelarr  ,['model'=>$modelname->model ?? '']);


                        }
                        array_push($brandarray, ['brand_name' => $newname->make ?? '', 'model' => $modelarr]);
                        $modelarr = [];
                }
                $data['brand'] = $brandarray;
                // $data['model'] = $modelarr;

                array_push($arry, $data);

                return response()->json(['code' => 200, 'result' => $arry]);
        }









        //  car jockey api's


        public function cjlogin(Request $request)
        {

                if (trim($request->email)  == '') {
                        return response()->json(['code' => 403, 'message' => "Email is required!"]);
                }
                if (trim($request->password)  == '') {
                        return response()->json(['code' => 403, 'message' => "Password is required!"]);
                }


                // now check if the email is regstered or not
                $check =  DB::table('users')->where('email', $request->email)->where('role', 'Car Jockey')->first();
                if ($check) {
                        $checkpassword = Hash::check($request->password, $check->password);
                        if ($checkpassword) {
                                $arr = array('id' => "$check->id", 'role' => $check->role, 'name' => $check->name, 'email' => $check->email, 'address' => $check->address ?? '', 'branch' => 'Delhi', 'department' => 'C2B Department', 'phone' => "$check->phone");





                                return response()->json(['code' => 200, 'message' => "Successfully Login", 'data' => $arr]);
                        } else {
                                return response()->json(['code' => 403, 'message' => "Wrong Password"]);
                        }
                        // make paswd in hash
                } else {
                        return response(['code' => 400, 'message' => 'No User Found']);
                }
        }






        public function todayinspection(Request $request)
        {


                $validator = Validator::make($request->all(), [
                        'cj_id' => 'required',
                        'status' => 'required'
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        $arr = [];

                        $currentMonth = Carbon::now()->month;
                        $currentYear = Carbon::now()->year;
                        $previousMonth = now()->subMonth()->month;
                        $previousMonthYear = now()->subMonth()->year;

                        if ($request->status == 'pending' || $request->status == 'all' || $request->status == 'today' || $request->status == 'completed' ||  $request->status == 'miss') {

                                if ($request->status == 'pending') {
                                        $data = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)

                                                ->whereMonth('created_at', $currentMonth)
                                                ->whereYear('created_at', $currentYear)
                                                ->orderBy('id', 'desc')
                                                ->get();
                                }
                                if ($request->status == 'all') {
                                        $data = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)

                                                ->where(function ($query) use ($currentMonth, $currentYear, $previousMonth, $previousMonthYear) {
                                                        $query->where(function ($subQuery) use ($currentMonth, $currentYear) {
                                                                $subQuery->whereMonth('created_at', $currentMonth)
                                                                        ->whereYear('created_at', $currentYear);
                                                        })
                                                                ->orWhere(function ($subQuery) use ($previousMonth, $previousMonthYear) {
                                                                        $subQuery->whereMonth('created_at', $previousMonth)
                                                                                ->whereYear('created_at', $previousMonthYear);
                                                                });
                                                })
                                                ->orderBy('id', 'desc')
                                                ->get();
                                }

                                if ($request->status == 'today') {
                                        $data = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)
                                                ->whereDate('created_at', now())

                                                ->orderBy('id', 'desc')->get();
                                }

                                if ($request->status == 'completed' || $request->status == 'miss') {
                                        // $data = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->whereMonth('created_at', $currentMonth)
                                        //         ->whereYear('created_at', $currentYear)
                                        //         ->orderBy('id', 'desc')
                                        //         ->get();

                                        $data = AssignLeadToCJ::with('Lead')
                                                ->where('cj_id', $request->cj_id)
                                                ->where(function ($query) use ($currentMonth, $currentYear, $previousMonth, $previousMonthYear) {
                                                        $query->where(function ($subQuery) use ($currentMonth, $currentYear) {
                                                                $subQuery->whereMonth('created_at', $currentMonth)
                                                                        ->whereYear('created_at', $currentYear);
                                                        })
                                                                ->orWhere(function ($subQuery) use ($previousMonth, $previousMonthYear) {
                                                                        $subQuery->whereMonth('created_at', $previousMonth)
                                                                                ->whereYear('created_at', $previousMonthYear);
                                                                });
                                                })
                                                ->orderBy('id', 'desc')
                                                ->get();
                                }



                                if ($request->status == 'completed') {

                                        if (!empty($data)) {

                                                foreach ($data as $inspections) {
                                                        $list['id'] = $inspections->lead->id ?? '';
                                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                                        $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                                        // $list['custmer_mobile'] = 123456789;
                                                        // $list['custmer_mobile'] = 123456789;
                                                        $list['brand'] = $inspections->lead->brand ?? '';
                                                        $list['model'] = $inspections->lead->model ?? '';
                                                        $list['color'] = $inspections->lead->colour ?? '';
                                                        $list['address'] = $inspections->lead->address ?? '';
                                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                                        // get the status of the lead  
                                                        $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                                        if (!empty($exist)) {
                                                                if ($exist->final_submission == 1) {
                                                                        $list['status'] = 1;  //completed
                                                                } else {
                                                                        $list['status'] = 0;   //pending

                                                                }
                                                                if ($exist->accept_or_reject == 0) {
                                                                        $list['approvstatus'] = 0;  //No Action Taken

                                                                }
                                                                if ($exist->accept_or_reject == 1) {
                                                                        $list['approvstatus'] = 1;  //accepted

                                                                }
                                                                if ($exist->accept_or_reject == 2) {
                                                                        $list['approvstatus'] = 2;  //rejected

                                                                }
                                                        } else {
                                                                $list['status'] = 0; //pending
                                                                $list['approvstatus'] = 0;  //no action taken

                                                        }

                                                        if (!empty($exist) && $exist->final_submission == 1) {
                                                                array_push($arr, $list);
                                                        }
                                                }
                                        }
                                } else {

                                        if ($request->status == 'miss') {


                                                if (!empty($data)) {

                                                        foreach ($data as $inspections) {
                                                                $list['id'] = $inspections->lead->id ?? '';
                                                                $list['unc'] = $inspections->lead->unique_id ?? '';
                                                                $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                                                $list['custmer_email'] = $inspections->lead->email ?? '';
                                                                $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                                                // $list['custmer_mobile'] = 123456789;
                                                                // $list['custmer_mobile'] = 123456789 ?? '';
                                                                $list['brand'] = $inspections->lead->brand ?? '';
                                                                $list['model'] = $inspections->lead->model ?? '';
                                                                $list['color'] = $inspections->lead->colour ?? '';
                                                                $list['address'] = $inspections->lead->address ?? '';
                                                                $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                                                // get the status of the lead  
                                                                $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                                                if (!empty($exist)) {
                                                                        if ($exist->final_submission == 1) {
                                                                                $list['status'] = 1;  //completed
                                                                        } else {
                                                                                $list['status'] = 0;   //pending

                                                                        }
                                                                        if ($exist->accept_or_reject == 0) {
                                                                                $list['approvstatus'] = 0;  //No Action Taken

                                                                        }
                                                                        if ($exist->accept_or_reject == 1) {
                                                                                $list['approvstatus'] = 1;  //accepted

                                                                        }
                                                                        if ($exist->accept_or_reject == 2) {
                                                                                $list['approvstatus'] = 2;  //rejected

                                                                        }
                                                                } else {
                                                                        $list['status'] = 0; //pending
                                                                        $list['approvstatus'] = 0;  //no action taken

                                                                }

                                                                if (!empty($exist) && $exist->accept_or_reject == 2) {
                                                                        array_push($arr, $list);
                                                                }
                                                        }
                                                }
                                        } else {


                                                if ($request->status  == 'pending') {
                                                        if (!empty($data)) {
                                                                foreach ($data as $inspections) {
                                                                        $list['id'] = $inspections->lead->id ?? '';
                                                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                                                        $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                                                        // // $list['custmer_mobile'] = 123456789;
                                                                        // $list['custmer_mobile'] = 123456789;
                                                                        $list['brand'] = $inspections->lead->brand ?? '';
                                                                        $list['model'] = $inspections->lead->model ?? '';
                                                                        $list['color'] = $inspections->lead->colour ?? '';
                                                                        $list['address'] = $inspections->lead->address ?? '';
                                                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                                                        // get the status of the lead  
                                                                        $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                                                        if (!empty($exist)) {
                                                                                if ($exist->final_submission == 1) {
                                                                                        $list['status'] = 1;  //completed
                                                                                } else {
                                                                                        $list['status'] = 0;   //pending

                                                                                }
                                                                                if ($exist->accept_or_reject == 0) {
                                                                                        $list['approvstatus'] = 0;  //No Action Taken

                                                                                }
                                                                                if ($exist->accept_or_reject == 1) {
                                                                                        $list['approvstatus'] = 1;  //accepted

                                                                                }
                                                                                if ($exist->accept_or_reject == 2) {
                                                                                        $list['approvstatus'] = 2;  //rejected

                                                                                }
                                                                        } else {
                                                                                $list['status'] = 0; //pending
                                                                                $list['approvstatus'] = 0;  //no action taken

                                                                        }


                                                                        if ($list['status'] == 0) {
                                                                                array_push($arr, $list);
                                                                        }
                                                                }
                                                        }
                                                } else {
                                                        if (!empty($data)) {
                                                                foreach ($data as $inspections) {
                                                                        $list['id'] = $inspections->lead->id ?? '';
                                                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                                                        $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                                                        // $list['custmer_mobile'] = 123456789;
                                                                        // $list['custmer_mobile'] = 123456789;
                                                                        $list['brand'] = $inspections->lead->brand ?? '';
                                                                        $list['model'] = $inspections->lead->model ?? '';
                                                                        $list['color'] = $inspections->lead->colour ?? '';
                                                                        $list['address'] = $inspections->lead->address ?? '';
                                                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                                                        if ($inspections->lead !== null) {

                                                                                // get the status of the lead  
                                                                                $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                                                                if (!empty($exist)) {
                                                                                        if ($exist->final_submission == 1) {
                                                                                                $list['status'] = 1;  //completed
                                                                                        } else {
                                                                                                $list['status'] = 0;   //pending

                                                                                        }
                                                                                        if ($exist->accept_or_reject == 0) {
                                                                                                $list['approvstatus'] = 0;  //No Action Taken

                                                                                        }
                                                                                        if ($exist->accept_or_reject == 1) {
                                                                                                $list['approvstatus'] = 1;  //accepted

                                                                                        }
                                                                                        if ($exist->accept_or_reject == 2) {
                                                                                                $list['approvstatus'] = 2;  //rejected

                                                                                        }
                                                                                } else {
                                                                                        $list['status'] = 0; //pending
                                                                                        $list['approvstatus'] = 0;  //no action taken

                                                                                }
                                                                        } else {
                                                                                $list['status'] = 0; //pending
                                                                                $list['approvstatus'] = 0;  //no action taken

                                                                        }

                                                                        // if($list['status'] == 0){
                                                                        array_push($arr, $list);

                                                                        // }

                                                                }
                                                        }
                                                }
                                        }
                                }


                                return response()->json(['code' => 200, 'data' => $arr]);
                        } else {
                                return response()->json(['code' => 401, 'message' => 'Status can be pending or all']);
                        }
                }
        }


        public  function inspectionappbar(Request $request)
        {


                $validator = Validator::make($request->all(), [
                        'cj_id' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {


                        $arr = [];



                        $pending = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->orderBy('id', 'desc')->get();

                        $all = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->orderBy('id', 'desc')->get();


                        $today = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)
                                ->whereDate('created_at', now())

                                ->orderBy('id', 'desc')->get();


                        $completed = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->orderBy('id', 'desc')->get();
                        $miss = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->orderBy('id', 'desc')->get();




                        $completedcount = 0;
                        $misscount = 0;
                        $pendingcount = 0;
                        $allcount = 0;

                        if (!empty($completed)) {

                                foreach ($completed as $inspections) {
                                        $list['id'] = $inspections->lead->id ?? '';
                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                        $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                        // $list['custmer_mobile'] = 123456789;
                                        // $list['custmer_mobile'] = 123456789;
                                        $list['brand'] = $inspections->lead->brand ?? '';
                                        $list['model'] = $inspections->lead->model ?? '';
                                        $list['color'] = $inspections->lead->colour ?? '';
                                        $list['address'] = $inspections->lead->address ?? '';
                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                        // get the status of the lead  
                                        $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                        if (!empty($exist)) {
                                                if ($exist->final_submission == 1) {
                                                        $list['status'] = 1;  //completed
                                                } else {
                                                        $list['status'] = 0;   //pending

                                                }
                                                if ($exist->accept_or_reject == 0) {
                                                        $list['approvstatus'] = 0;  //No Action Taken

                                                }
                                                if ($exist->accept_or_reject == 1) {
                                                        $list['approvstatus'] = 1;  //accepted
                                                }
                                                if ($exist->accept_or_reject == 2) {
                                                        $list['approvstatus'] = 2;  //rejected

                                                }
                                        } else {
                                                $list['status'] = 0; //pending
                                                $list['approvstatus'] = 0;  //no action taken

                                        }

                                        if (!empty($exist) && $exist->final_submission == 1) {
                                                $completedcount++;
                                        }
                                }
                        }
                        if (!empty($miss)) {
                                foreach ($miss as $inspections) {
                                        $list['id'] = $inspections->lead->id ?? '';
                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                        $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                        // $list['custmer_mobile'] = 123456789;
                                        // $list['custmer_mobile'] = 123456789;
                                        $list['brand'] = $inspections->lead->brand ?? '';
                                        $list['model'] = $inspections->lead->model ?? '';
                                        $list['color'] = $inspections->lead->colour ?? '';
                                        $list['address'] = $inspections->lead->address ?? '';
                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                        // get the status of the lead  
                                        $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                        if (!empty($exist)) {
                                                if ($exist->final_submission == 1) {
                                                        $list['status'] = 1;  //completed
                                                } else {
                                                        $list['status'] = 0;   //pending

                                                }
                                                if ($exist->accept_or_reject == 0) {
                                                        $list['approvstatus'] = 0;  //No Action Taken

                                                }
                                                if ($exist->accept_or_reject == 1) {
                                                        $list['approvstatus'] = 1;  //accepted

                                                }
                                                if ($exist->accept_or_reject == 2) {
                                                        $list['approvstatus'] = 2;  //rejected

                                                }
                                        } else {
                                                $list['status'] = 0; //pending
                                                $list['approvstatus'] = 0;  //no action taken

                                        }

                                        if (!empty($exist) && $exist->accept_or_reject == 2) {
                                                $misscount++;
                                        }
                                }
                        }


                        if (!empty($pending)) {
                                foreach ($pending as $inspections) {
                                        $list['id'] = $inspections->lead->id ?? '';
                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                        $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                        // $list['custmer_mobile'] = 123456789;
                                        // $list['custmer_mobile'] = 123456789;
                                        $list['brand'] = $inspections->lead->brand ?? '';
                                        $list['model'] = $inspections->lead->model ?? '';
                                        $list['color'] = $inspections->lead->colour ?? '';
                                        $list['address'] = $inspections->lead->address ?? '';
                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                        // get the status of the lead  
                                        $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                        if (!empty($exist)) {
                                                if ($exist->final_submission == 1) {
                                                        $list['status'] = 1;  //completed
                                                } else {
                                                        $list['status'] = 0;   //pending

                                                }
                                                if ($exist->accept_or_reject == 0) {
                                                        $list['approvstatus'] = 0;  //No Action Taken

                                                }
                                                if ($exist->accept_or_reject == 1) {
                                                        $list['approvstatus'] = 1;  //accepted

                                                }
                                                if ($exist->accept_or_reject == 2) {
                                                        $list['approvstatus'] = 2;  //rejected

                                                }
                                        } else {
                                                $list['status'] = 0; //pending
                                                $list['approvstatus'] = 0;  //no action taken

                                        }


                                        if ($list['status'] == 0) {
                                                $pendingcount++;
                                        }
                                }
                        }


                        if (!empty($all)) {
                                foreach ($data as $inspections) {
                                        $list['id'] = $inspections->lead->id ?? '';
                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                        $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                        // $list['custmer_mobile'] = 123456789;
                                        // $list['custmer_mobile'] = 123456789 ?? '';
                                        $list['brand'] = $inspections->lead->brand ?? '';
                                        $list['model'] = $inspections->lead->model ?? '';
                                        $list['color'] = $inspections->lead->colour ?? '';
                                        $list['address'] = $inspections->lead->address ?? '';
                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                        // get the status of the lead  
                                        $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                        if (!empty($exist)) {
                                                if ($exist->final_submission == 1) {
                                                        $list['status'] = 1;  //completed
                                                } else {
                                                        $list['status'] = 0;   //pending

                                                }
                                                if ($exist->accept_or_reject == 0) {
                                                        $list['approvstatus'] = 0;  //No Action Taken

                                                }
                                                if ($exist->accept_or_reject == 1) {
                                                        $list['approvstatus'] = 1;  //accepted

                                                }
                                                if ($exist->accept_or_reject == 2) {
                                                        $list['approvstatus'] = 2;  //rejected

                                                }
                                        } else {
                                                $list['status'] = 0; //pending
                                                $list['approvstatus'] = 0;  //no action taken

                                        }


                                        // if($list['status'] == 0){
                                        $allcount++;

                                        // }

                                }
                        }

                        $arr['all'] = $allcount;
                        $arr['completed'] = $completedcount;
                        $arr['pending'] = $pendingcount;
                        $arr['miss'] = $misscount;
                }






                return response()->json(['code' => 200, 'data' => $arr]);
        }



        public function todayinspectioncount(Request $request)
        {


                $validator = Validator::make($request->all(), [
                        'cj_id' => 'required',
                        'status' => 'required'
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        $arr = [];

                        if ($request->status == 'x' || $request->status == 'all' || $request->status == 'today' || $request->status == 'completed' ||  $request->status == 'miss') {

                                if ($request->status == 'pending') {
                                        $data['pending'] = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->where('status', $request->status)->orderBy('id', 'desc')->count();
                                }
                                if ($request->status == 'all') {
                                        $data['all'] = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->orderBy('id', 'desc')->count();
                                }

                                if ($request->status == 'today') {
                                        $data['today'] = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)
                                                ->whereDate('created_at', now())

                                                ->orderBy('id', 'desc')->count();
                                }

                                if ($request->status == 'completed' || $request->status == 'miss') {
                                        $data = AssignLeadToCJ::with('Lead')->where('cj_id', $request->cj_id)->orderBy('id', 'desc')->get();
                                }




                                $completed = 0;
                                $miss = 0;

                                if ($request->status == 'completed') {

                                        if (!empty($data)) {

                                                foreach ($data as $inspections) {
                                                        $list['id'] = $inspections->lead->id ?? '';
                                                        $list['unc'] = $inspections->lead->unique_id ?? '';
                                                        $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                                        $list['custmer_email'] = $inspections->lead->email ?? '';
                                                        // $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                                        // $list['custmer_mobile'] = 123456789;
                                                        $list['brand'] = $inspections->lead->brand ?? '';
                                                        $list['model'] = $inspections->lead->model ?? '';
                                                        $list['color'] = $inspections->lead->colour ?? '';
                                                        $list['address'] = $inspections->lead->address ?? '';
                                                        $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                                        // get the status of the lead  
                                                        $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                                        if (!empty($exist)) {
                                                                if ($exist->final_submission == 1) {
                                                                        $list['status'] = 1;  //completed
                                                                } else {
                                                                        $list['status'] = 0;   //pending

                                                                }
                                                                if ($exist->accept_or_reject == 0) {
                                                                        $list['approvstatus'] = 0;  //No Action Taken

                                                                }
                                                                if ($exist->accept_or_reject == 1) {
                                                                        $list['approvstatus'] = 1;  //accepted

                                                                }
                                                                if ($exist->accept_or_reject == 2) {
                                                                        $list['approvstatus'] = 2;  //rejected

                                                                }
                                                        } else {
                                                                $list['status'] = 0; //pending
                                                                $list['approvstatus'] = 0;  //no action taken

                                                        }

                                                        if (!empty($exist) && $exist->final_submission == 1) {
                                                                $completed++;
                                                                array_push($arr, $list);
                                                        }
                                                }


                                                $data['complted'] = $completed;
                                        }
                                } else {

                                        if ($request->status == 'miss') {


                                                if (!empty($data)) {

                                                        foreach ($data as $inspections) {
                                                                $list['id'] = $inspections->lead->id ?? '';
                                                                $list['unc'] = $inspections->lead->unique_id ?? '';
                                                                $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                                                $list['custmer_email'] = $inspections->lead->email ?? '';
                                                                // $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                                                // $list['custmer_mobile'] = 123456789;
                                                                $list['brand'] = $inspections->lead->brand ?? '';
                                                                $list['model'] = $inspections->lead->model ?? '';
                                                                $list['color'] = $inspections->lead->colour ?? '';
                                                                $list['address'] = $inspections->lead->address ?? '';
                                                                $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                                                // get the status of the lead  
                                                                $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                                                if (!empty($exist)) {
                                                                        if ($exist->final_submission == 1) {
                                                                                $list['status'] = 1;  //completed
                                                                        } else {
                                                                                $list['status'] = 0;   //pending

                                                                        }
                                                                        if ($exist->accept_or_reject == 0) {
                                                                                $list['approvstatus'] = 0;  //No Action Taken

                                                                        }
                                                                        if ($exist->accept_or_reject == 1) {
                                                                                $list['approvstatus'] = 1;  //accepted

                                                                        }
                                                                        if ($exist->accept_or_reject == 2) {
                                                                                $list['approvstatus'] = 2;  //rejected

                                                                        }
                                                                } else {
                                                                        $list['status'] = 0; //pending
                                                                        $list['approvstatus'] = 0;  //no action taken

                                                                }

                                                                if (!empty($exist) && $exist->accept_or_reject == 2) {
                                                                        array_push($arr, $list);
                                                                        $miss++;
                                                                }
                                                        }

                                                        $data['miss'] = $miss;
                                                }
                                        } else {
                                                if (!empty($data)) {
                                                        foreach ($data as $inspections) {
                                                                $list['id'] = $inspections->lead->id ?? '';
                                                                $list['unc'] = $inspections->lead->unique_id ?? '';
                                                                $list['custmer_name'] = $inspections->lead->cli_name ?? '';
                                                                $list['custmer_email'] = $inspections->lead->email ?? '';
                                                                // $list['custmer_mobile'] = $inspections->lead->mobile ?? '';
                                                                // $list['custmer_mobile'] = 123456789;
                                                                $list['brand'] = $inspections->lead->brand ?? '';
                                                                $list['model'] = $inspections->lead->model ?? '';
                                                                $list['color'] = $inspections->lead->colour ?? '';
                                                                $list['address'] = $inspections->lead->address ?? '';
                                                                $list['assigndate'] = date('Y-m-d', strtotime($inspections->created_at)) ?? '';


                                                                // get the status of the lead  
                                                                $exist =  DB::table('inspect_details')->where('lead_id', $inspections->lead->id)->first();


                                                                if (!empty($exist)) {
                                                                        if ($exist->final_submission == 1) {
                                                                                $list['status'] = 1;  //completed
                                                                        } else {
                                                                                $list['status'] = 0;   //pending

                                                                        }
                                                                        if ($exist->accept_or_reject == 0) {
                                                                                $list['approvstatus'] = 0;  //No Action Taken

                                                                        }
                                                                        if ($exist->accept_or_reject == 1) {
                                                                                $list['approvstatus'] = 1;  //accepted

                                                                        }
                                                                        if ($exist->accept_or_reject == 2) {
                                                                                $list['approvstatus'] = 2;  //rejected

                                                                        }
                                                                } else {
                                                                        $list['status'] = 0; //pending
                                                                        $list['approvstatus'] = 0;  //no action taken

                                                                }


                                                                array_push($arr, $list);
                                                        }
                                                }
                                        }
                                }


                                return response()->json(['code' => 200, 'data' => $data]);
                        } else {
                                return response()->json(['code' => 401, 'message' => 'Status can be pending or all']);
                        }
                }
        }


        public function cjprofile(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'cj_id' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        // now check if the email is regstered or not
                        $check =  DB::table('users')->where('id', $request->cj_id)->where('role', 'Car Jockey')->first();
                        if ($check) {
                                $arr = [];

                                $data['id'] = "$check->id" ?? '';
                                $data['role'] = $check->role ?? '';
                                $data['name'] = $check->name ?? '';
                                $data['email'] = $check->email  ?? '';
                                $data['address'] = $check->address  ?? '';
                                $data['branch'] = 'Delhi';
                                $data['department'] = 'C2B Department';
                                array_push($arr, $data);


                                return response()->json(['code' => 200, 'data' => $arr]);

                                // make paswd in hash
                        } else {
                                return response(['code' => 400, 'message' => 'No User Found']);
                        }
                }
        }

        public function cjinspection(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'lead_id' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        $fendercondition = ['Dented', 'Faded', 'Ok', 'Repainted', 'Repaired', 'Replaced', 'Scratched', 'Rusted', 'Damage'];
                        $qpcondition = ['Dented', 'Faded', 'Ok', 'Repainted', 'Repaired', 'Replaced', 'Scratched', 'Rusted', 'Damage'];
                        $transmissionArray = ['Abnormal Noise', 'Tappet Noise', 'Timming Noise', 'repaired', 'ok', 'Over Heating'];
                        $batterySArray = ['Good', 'Dead', 'Weak'];
                        $dipstcikArray = ['Broken', 'ok', 'Good'];
                        $oilArray = ['Low', 'Dirty', 'Leakage', 'ok'];
                        $radiatorArray = ['Ok', 'Leakage', 'Over Heating'];
                        $radiatorFanArray = ['Ok', 'Noise', 'Not Working'];
                        $mountingArray = ['Good', 'Excess Vibration'];
                        $engineSoundArray = ['Abnormal Noise', 'No Engine Sound'];
                        $smokeArray = ['Blue Smoke', 'Black Smoke', 'White Smoke', 'No Smoke'];
                        $PermissibleArray = ['Yes', 'No', 'Permissible Blow'];
                        $clutchArray = ['Good', 'spongy', 'Hard', 'Weak'];
                        $GearShiftingArray = ['Hard', 'Normal', 'Gear Not Engaging', 'Jerking', 'Gear Delay'];
                        $common21 = ['Ok', 'Not Ok'];


                        // get the detail  of the inspection 
                        $exist =  DB::table('inspect_details')->where('lead_id', $request->post('lead_id'))->first();

                        $doc = [];
                        $exterior = [];
                        $exteriorfront = [];
                        $exteriorlhs = [];
                        $exteriorrear = [];
                        $exteriorrhs = [];
                        $interior = [];
                        $ovrncondition = ['Broken', 'Mirror Missing', 'Ok', 'Scratched'];
                        $tyrecondition = ['Average', 'Good ', 'Very Good ', 'Damage'];

                        // if exist then get the inspected detail id 
                        // make array docs


                        $docuementarr = [];


                        $document['icon'] = 'file';
                        $document['title'] = 'Documents  and Main Photos';
                        $document['feilds'] =
                                [
                                        [
                                                "name" => 'Registration and Fitness',
                                                "subfeilds" =>
                                                [



                                                        [

                                                                'placeholder' => 'Manufacturing Date',
                                                                'name' => 'manufacturing_date',
                                                                'type' => 'date',
                                                                'elements' => [],
                                                                'value' => $exist->manufacturing_date ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Registration Date',
                                                                'name' => 'registration_date',
                                                                'type' => 'date',
                                                                'elements' => [],
                                                                'value' => $exist->registration_date ?? '',



                                                        ],
                                                        [
                                                                'placeholder' => 'Kilometer Driven',
                                                                'name' => 'km_driven',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->km_driven ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'RTO',
                                                                'name' => 'rto',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->rto ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Ownership',
                                                                'name' => 'ownership',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        '1st Owner',
                                                                        '2nd Owner',
                                                                        '3rd Owner',
                                                                        '4th Owner',
                                                                        '5th Owner',
                                                                        '6th Owner'

                                                                ],
                                                                'value' => $exist->ownership ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'Registration Number',
                                                                'name' => 'registration_number',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->registration_number ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'Fitness Upto',
                                                                'name' => 'fitness_upto',
                                                                'type' => 'date',
                                                                'elements' => [],
                                                                'value' => $exist->fitness_upto ?? '',
                                                        ],

                                                        [
                                                                'placeholder' => 'CNG/LPG fitment in RC',
                                                                'name' => 'cng_lpg_fitment',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Available',
                                                                        'Not Available'
                                                                ],
                                                                'value' => $exist->cng_lpg_fitment ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Varient',
                                                                'name' => 'varient',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->varient ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RC Availiblity',
                                                                'name' => 'rc_availibility',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Orignal Condition',
                                                                        'Not Ok',
                                                                        'Ok',
                                                                        'Rc Lost',
                                                                        'Duplicate',
                                                                ],
                                                                'value' => $exist->rc_availibility ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RC Image',
                                                                'name' => 'rc_image',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RC Image') : [],
                                                        ],
                                                        [
                                                                'placeholder' => 'Mismatch In RC',
                                                                'name' => 'mismatched_in_rc',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'No Mismatch',
                                                                        'Mismatch',

                                                                ],
                                                                'value' => $exist->mismatched_in_rc ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Insurance Availiblity',
                                                                'name' => 'insaurance_availibility',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Available',
                                                                        'Not Available',


                                                                ],
                                                                'value' => $exist->insaurance_availibility ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Insurance Availiblity Condition',
                                                                'name' => 'insaurance_availibility_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Comprehensive',
                                                                        'Third Party',
                                                                        'Zero Dept',
                                                                        'Expired',

                                                                ],
                                                                'value' => $exist->insaurance_availibility_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Under Hyphothication ',
                                                                'name' => 'hyphothication',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Yes',
                                                                        'No',


                                                                ],
                                                                'value' => $exist->hyphothication ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Loan Status  ',
                                                                'name' => 'loan_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Open',
                                                                        'Closed',


                                                                ],
                                                                'value' => $exist->loan_status ?? '',
                                                        ],

                                                        // [
                                                        //         'placeholder' => 'Road Tax Paid status',
                                                        //         'name' => 'road_tax_status',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'OTT/LTT',
                                                        //                 'Limited',


                                                        //         ],
                                                        //         'value' => $exist->road_tax_status ?? '',
                                                        // ],
                                                        // [
                                                        //         'placeholder' => 'Partipeshi Request',
                                                        //         'name' => 'partipeshi_request',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'Yes(For 100 Days)',
                                                        //                 'Not Required',


                                                        //         ],
                                                        //         'value' => $exist->partipeshi_request ?? '',
                                                        // ],

                                                        [
                                                                'placeholder' => 'Chasis number embossingg',
                                                                'name' => 'chassis_number',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',
                                                                        'Rusted',
                                                                        'Not Tracesable',



                                                                ],
                                                                'value' => $exist->chassis_number ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Duplicate Key',
                                                                'name' => 'duplicate_key',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'No',
                                                                        'Yes',




                                                                ],
                                                                'value' => $exist->duplicate_key ?? '',
                                                        ],
                                                        // [
                                                        //         'placeholder' => 'Duplicate Key Image',
                                                        //         'name' => 'duplicate_key_image',
                                                        //         'type' => 'file',
                                                        //         'elements' => [],
                                                        //         'value' => !empty($exist) ? self::getimages($exist->id, 'Duplicate Key Image') : [],
                                                        // ],





                                                ]



                                        ],
                                        [
                                                "name" => 'Main Photos',
                                                "subfeilds" =>   [



                                                        [
                                                                'placeholder' => 'Front Main',
                                                                'name' => 'front_main',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Main')  : [],
                                                        ],
                                                        [
                                                                'placeholder' => 'Front  Left ',
                                                                'name' => 'front_left',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Left')  :  [],
                                                        ],

                                                        [
                                                                'placeholder' => 'Rear Main',
                                                                'name' => 'rear_main',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Rear Main')  :  [],
                                                        ],
                                                        [
                                                                'placeholder' => 'Rear Right',
                                                                'name' => 'rear_right',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Rear Right') : [],
                                                        ],









                                                ]
                                        ]

                                ];


                        array_push($docuementarr, $document);








                        // exterior

                        $bumperstatusarray = [
                                'Damaged',
                                'Dented',
                                'Faded',
                                'Ok',
                                'Repainted',
                                'Repaired',
                                'Replaced',
                                'Scratched'
                        ];

                        $bootfloorcondition = [
                                'Damaged',
                                'Dented',
                                'Faded',
                                'Ok',
                                'Rusting',
                                'Repainted',
                                'Repaired',
                                'Replaced',
                                'Scratched'
                        ];
                        $headlightcondition = [
                                'Scratched',
                                'Rusting',
                                'Repainted',
                                'Replaced',
                                'Repaired',
                                'Ok',
                                'NA',
                                'Dented',
                                'Damaged',
                                'Broken',
                                'Faded',
                        ];
                        $commoinstatus = ['Ok', 'Not Ok'];




                        $windsheildelement  = ['Broken', 'Ok', 'Replaced', 'Scratched', 'Spot'];

                        $exteriorfront['icon'] = 'car-lifted-pickup';
                        $exteriorfront['title'] = 'Front';
                        $exteriorfront['feilds'] =
                                [

                                        [
                                                "name" => 'Bumper',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Bumper ',
                                                                'name' => 'bumper_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->bumper_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Bumper Conditon',
                                                                'name' => 'bumper_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $bumperstatusarray,
                                                                'value' => $exist->bumper_front_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Bumber Image',
                                                                'name' => 'front_bumper',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Bumper') :  [],

                                                        ],

                                                ],
                                        ],
                                        [

                                                "name" => 'Windshield',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status ',
                                                                'name' => 'windshield_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->windshield_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Windshield Conditon',
                                                                'name' => 'windshield_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $windsheildelement,
                                                                'value' => $exist->windshield_front_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Windshield Image',
                                                                'name' => 'windshield_front',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Windshield Front') :  [],

                                                        ],
                                                ]

                                        ],

                                        [
                                                "name" => 'Bonnet',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Bonnet Subpart ',
                                                                'name' => 'boonet_subpart_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->boonet_subpart_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Bonnet Conditon',
                                                                'name' => 'boonet_subpart_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damage', 'Dented', 'Faded', 'Ok', 'Repainted', 'Repaired', 'Replaced', 'Rusting', 'Scratched'],
                                                                'value' => $exist->boonet_subpart_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Bonnet Image',
                                                                'name' => 'bonet_hood',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Bonet Hood') :  [],

                                                        ]
                                                ]
                                        ],

                                        [
                                                "name" => 'Headlight',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS Headlight Status',
                                                                'name' => 'light_lhs_headlight_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_lhs_headlight_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Headlight Condition',
                                                                'name' => 'light_lhs_headlight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_lhs_headlight_condition ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Headlight Status',
                                                                'name' => 'light_rhs_headlight_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_rhs_headlight_status ?? '',




                                                        ],

                                                        [
                                                                'placeholder' => 'RHS Headlight Condtition',
                                                                'name' => 'light_rhs_headlight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_rhs_headlight_condition ?? '',

                                                        ],

                                                        [
                                                                'placeholder' => 'LHS Fog Light',
                                                                'name' => 'light_lhs_fog_light_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_lhs_fog_light_status ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Fog Light',
                                                                'name' => 'light_rhs_fog_light_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_rhs_fog_light_status ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'LHS Headlight Image',
                                                                'name' => 'lhs_headlight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Headlight') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Headlight Image',
                                                                'name' => 'rhs_headlight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Headlight') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Fog Light Image',
                                                                'name' => 'lhs_fog',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Fog') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Fog Light Image',
                                                                'name' => 'rhs_fog',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Fog') :  [],

                                                        ],




                                                ]
                                        ],


                                        // uppercross member

                                        [
                                                "name" => 'Upper Cross Member(Bonnet Patti)',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Upper Cross Member(Bonnet Patti) status',
                                                                'name' => 'upper_cross_member_boonet_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->upper_cross_member_boonet_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'upper_cross_member_boonet_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting', 'Dented'],
                                                                'value' => $exist->upper_cross_member_boonet_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'upper_cross_member',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Upper Cross Member') :  [],

                                                        ],





                                                ]
                                        ],



                                        // lower cross

                                        [
                                                "name" => 'Lower Cross Member',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'lower_cross_member_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->lower_cross_member_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'lower_cross_member_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->lower_cross_member_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'lower_cross_member',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Lower Cross Member') :  [],

                                                        ],





                                                ]
                                        ],
                                        // rADITOOR SUPPORT
                                        [
                                                "name" => 'Radiator Support',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'radiator_support_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->radiator_support_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'radiator_support_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->radiator_support_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'radiator_support',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => $exist->radiator_support ?? '',

                                                        ],





                                                ]
                                        ],

                                        // cowl top
                                        [
                                                "name" => 'Cowl Top',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'cowl_top_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->cowl_top_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'cowl_top_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting', 'NA'],
                                                                'value' => $exist->cowl_top_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'cowl_top',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Cowl Top') :  [],

                                                        ],

                                                        [
                                                                'placeholder' => 'Front show Status',
                                                                'name' => 'front_show_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->front_show_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Front show Condition',
                                                                'name' => 'front_show_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Ok', 'Not Ok', 'NA'],
                                                                'value' => $exist->front_show_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Front Show Image',
                                                                'name' => 'front_show',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Show') :  [],

                                                        ],





                                                ]
                                        ],


                                        // Firewall 
                                        [
                                                "name" => 'Firewall',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'firewall_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->firewall_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'firewall_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->cowl_top_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'firewall',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Firewall') :  [],

                                                        ],





                                                ]
                                        ],





                                        // Roof 
                                        [
                                                "name" => 'Roof',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Subpart',
                                                                'name' => 'roof_subpart_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->roof_subpart_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'roof_subpart_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting', 'Dented', 'Scratched', 'Tapeing', 'Wrapping'],
                                                                'value' => $exist->roof_subpart_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'roof',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Roof') :  [],

                                                        ],





                                                ]
                                        ],




                                        // appron

                                        [
                                                "name" => 'Appron',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS',
                                                                'name' => 'lhs_appron_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->lhs_appron_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Condition',
                                                                'name' => 'lhs_appron_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->lhs_appron_condition ?? '',

                                                        ],

                                                        [
                                                                'placeholder' => 'RHS',
                                                                'name' => 'rhs_appron_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->rhs_appron_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Condition',
                                                                'name' => 'rhs_appron_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->rhs_appron_condition ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'LHS Image',
                                                                'name' => 'lhs_appron',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Appron') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Image',
                                                                'name' => 'rhs_appron',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Appron') :  [],

                                                        ]





                                                ]
                                        ],

                                        // appron

                                        [
                                                "name" => 'Appron Legs',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS',
                                                                'name' => 'lhs_appron_leg_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->lhs_appron_leg_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Condition',
                                                                'name' => 'lhs_appron_leg_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->lhs_appron_leg_condition ?? '',

                                                        ],

                                                        [
                                                                'placeholder' => 'RHS',
                                                                'name' => 'rhs_appron_leg_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->rhs_appron_leg_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Condition',
                                                                'name' => 'rhs_appron_leg_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->rhs_appron_leg_condition ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'LHS Image',
                                                                'name' => 'lhs_appron_leg',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Appron Leg') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Image',
                                                                'name' => 'rhs_appron_leg',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Appron Leg') :  [],

                                                        ]





                                                ]
                                        ],



                                        // headlight support 


                                        [
                                                "name" => 'Head Light Support',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'head_light_support_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->head_light_support_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Condition',
                                                                'name' => 'head_light_support_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->head_light_support_condition ?? '',

                                                        ],




                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'headlight_support',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Headlight Support') :  [],

                                                        ],






                                                ]
                                        ],




                                        // wiper

                                        [
                                                "name" => 'Wiper',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'wiper_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->wiper_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'wiper_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Not Working', 'Rusting'],
                                                                'value' => $exist->wiper_front_condition ?? '',

                                                        ],







                                                ]
                                        ],






                                ];




                        $exteriorlhs['icon'] = 'car-lifted-pickup';
                        $exteriorlhs['title'] = 'LHS';
                        $exteriorlhs['feilds'] =
                                [

                                        [
                                                "name" => 'Fender',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'LHS Fender Status ',
                                                                'name' => 'fender_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->fender_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' LHS Fender Conditon',
                                                                'name' => 'fender_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->fender_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_fender',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Fender') :  [],

                                                        ],

                                                ],
                                        ],
                                        [

                                                "name" => 'Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Front Status',
                                                                'name' => 'door_lhs_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_lhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Front Conditon',
                                                                'name' => 'door_lhs_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_lhs_front_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Front Image',
                                                                'name' => 'lhs_front_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => $exist->lhs_front_door ?? '',

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'LHS Rear Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Status',
                                                                'name' => 'door_lhs_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_lhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Conditon',
                                                                'name' => 'door_lhs_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_lhs_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_rear_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => $exist->lhs_rear_door ?? '',

                                                        ],
                                                ]

                                        ],
                                        [

                                                "name" => 'Quarter Panel',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Status',
                                                                'name' => 'quarter_panel_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->quarter_panel_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'quarter_panel_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->quarter_panel_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_quarter_panel',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => $exist->lhs_quarter_panel ?? '',

                                                        ],
                                                ]

                                        ],





                                        [

                                                "name" => 'LHS Pillars',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'A Status',
                                                                'name' => 'pillar_lhs_a_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_lhs_a_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'A Condition',
                                                                'name' => 'pillar_lhs_a_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_lhs_a_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'A Image',
                                                                'name' => 'lhs_a_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS A Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'B Status',
                                                                'name' => 'pillar_lhs_b_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_lhs_b_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'B Condition',
                                                                'name' => 'pillar_lhs_b_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_lhs_b_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'B Image',
                                                                'name' => 'lhs_b_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS B Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'C Status',
                                                                'name' => 'pillar_lhs_c_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_lhs_c_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'C Condition',
                                                                'name' => 'pillar_lhs_c_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_lhs_c_condition ?? '',




                                                        ],


                                                        [
                                                                'placeholder' => 'C Image',
                                                                'name' => 'lhs_c_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS C Pillar') :  [],

                                                        ]



                                                ]

                                        ],





                                        [

                                                "name" => 'Running Border',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Subpart',
                                                                'name' => 'running_border_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->running_border_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'running_border_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->running_border_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_running_border',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Running Border') :  [],

                                                        ],
                                                ]

                                        ],

                                        [

                                                "name" => 'ORVM - Manual / Electrical',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Subpart',
                                                                'name' => 'orvm_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->orvm_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'orvm_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $ovrncondition,
                                                                'value' => $exist->orvm_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_orvm',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS ORVM') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Tyres',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Front Tyre ie 4 mm',
                                                                'name' => 'tyre_lhs_front_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_lhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Front Tyre Condition',
                                                                'name' => 'tyre_lhs_front_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_lhs_front_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'LHS Front Tyre Image',
                                                                'name' => 'lhs_front_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => $exist->lhs_front_tyre ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'Rear Tyre ie 4 mm',
                                                                'name' => 'tyre_lhs_rear_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_lhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Rear Tyre Condition',
                                                                'name' => 'tyre_lhs_rear_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_lhs_rear_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'LHS Rear Tyre Image',
                                                                'name' => 'lhs_rear_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => $exist->lhs_rear_tyre ?? '',

                                                        ],
                                                ]

                                        ],
                                ];




                        $exteriorrhs['icon'] = 'car-lifted-pickup';
                        $exteriorrhs['title'] = 'RHS';
                        $exteriorrhs['feilds'] =
                                [

                                        [
                                                "name" => 'Rhs Fender',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Status ',
                                                                'name' => 'fender_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->fender_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'fender_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->fender_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'rhs_fender',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Fender') :  [],

                                                        ],

                                                ],
                                        ],
                                        [

                                                "name" => 'Rhs Front Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Front Status',
                                                                'name' => 'door_rhs_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_rhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Front Conditon',
                                                                'name' => 'door_rhs_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_rhs_front_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Front Image',
                                                                'name' => 'rhs_front_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?  self::getimages($exist->id, 'RHS Front Door') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Rhs Rear Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'RHS Rear Status',
                                                                'name' => 'door_rhs_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_rhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RHS  Rear Conditon',
                                                                'name' => 'door_rhs_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_rhs_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Rhs Rear  Door Image',
                                                                'name' => 'rhs_rear_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Rear Door') :  [],

                                                        ],
                                                ]

                                        ],
                                        [

                                                "name" => 'Rhs Quarter Panel',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Rhs Quarter Panel Status',
                                                                'name' => 'quarter_panel_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->quarter_panel_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Rhs Quarter Panel Condition',
                                                                'name' => 'quarter_panel_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->quarter_panel_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'rhs_quarter_panel',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Quarter Panel') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Rhs Pillars',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'A Status',
                                                                'name' => 'pillar_rhs_a_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_rhs_a_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'A Condition',
                                                                'name' => 'pillar_rhs_a_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_rhs_a_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'A Image',
                                                                'name' => 'rhs_a_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS A Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'B Status',
                                                                'name' => 'pillar_rhs_b_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_rhs_b_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'B Condition',
                                                                'name' => 'pillar_rhs_b_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_rhs_b_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'B Image',
                                                                'name' => 'rhs_b_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS B Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'C Status',
                                                                'name' => 'pillar_rhs_c_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_rhs_c_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'C Condition',
                                                                'name' => 'pillar_rhs_c_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_rhs_c_condition ?? '',




                                                        ],


                                                        [
                                                                'placeholder' => 'C Image',
                                                                'name' => 'rhs_c_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS C Pillar') :  [],

                                                        ]



                                                ]

                                        ],





                                        [

                                                "name" => 'Rhs Running Border',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Subpart',
                                                                'name' => 'running_border_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->running_border_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'running_border_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->running_border_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'rhs_running_border',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Running Border') :  [],

                                                        ],
                                                ]

                                        ],

                                        [

                                                "name" => 'Rhs ORVM - Manual / Electrical',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Subpart',
                                                                'name' => 'orvm_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->orvm_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'orvm_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $ovrncondition,
                                                                'value' => $exist->orvm_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'rhs_orvm',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS ORVM') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Rhs Tyres',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Front Tyre',
                                                                'name' => 'tyre_rhs_front_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_rhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Front Tyre Condition',
                                                                'name' => 'tyre_rhs_front_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_rhs_front_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'RHS Front Tyre Image',
                                                                'name' => 'rhs_front_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Front Tyre') :  [],

                                                        ],



                                                        [
                                                                'placeholder' => 'Rear Tyre',
                                                                'name' => 'tyre_rhs_rear_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_rhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Rear Tyre Condition',
                                                                'name' => 'tyre_rhs_rear_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_rhs_rear_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'LHS Rear Tyre Image',
                                                                'name' => 'rhs_rear_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Rear Tyre') :  [],

                                                        ],
                                                ]

                                        ],
                                ];








                        // rear
                        $exteriorrear['icon'] = 'car-lifted-pickup';
                        $exteriorrear['title'] = 'Rear';
                        $exteriorrear['feilds'] =
                                [

                                        [
                                                "name" => 'Rear Windshield',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => ' Status ',
                                                                'name' => 'windshield_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->windshield_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Windshield Conditon',
                                                                'name' => 'windshield_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $windsheildelement,
                                                                'value' => $exist->windshield_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Windshield Image',
                                                                'name' => 'windshield_rear',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?  self::getimages($exist->id, 'Windshield Rear') :  [],

                                                        ],

                                                ],
                                        ],

                                        [
                                                "name" => 'Rear Bumper',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Bumper ',
                                                                'name' => 'bumper_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->bumper_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Bumper Conditon',
                                                                'name' => 'bumper_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $bumperstatusarray,
                                                                'value' => $exist->bumper_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Bumber Image',
                                                                'name' => 'rear_bumper',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Rear Bumper') :  [],

                                                        ],

                                                ],
                                        ],



                                        [
                                                "name" => 'Boot Floor',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Status ',
                                                                'name' => 'boot_floor_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->boot_floor_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Conditon',
                                                                'name' => 'boot_floor_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $bootfloorcondition,
                                                                'value' => $exist->boot_floor_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'boot_floor',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Boot Floor') :  [],

                                                        ],

                                                ],
                                        ],


                                        [
                                                "name" => 'Rear Tyres ',
                                                "subfeilds" => [
                                                        // bumper


                                                        [
                                                                'placeholder' => 'Spare Tyre  Status',
                                                                'name' => 'tyre_spare_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_spare_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Spare Tyre Condition',
                                                                'name' => 'tyre_spare_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_spare_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'Spare Tyre Image',
                                                                'name' => 'spare_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Spare Tyre') :  [],

                                                        ],

                                                ],
                                        ],

                                        [
                                                "name" => 'Lights',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS  Taillight  Status',
                                                                'name' => 'light_lhs_taillight_stauts',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_lhs_taillight_stauts ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Taillight Condition',
                                                                'name' => 'light_lhs_taillight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_lhs_taillight_condition ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Taillight Status',
                                                                'name' => 'light_rhs_taillight_stauts',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_rhs_taillight_stauts ?? '',




                                                        ],

                                                        [
                                                                'placeholder' => 'RHS Taillight Condtition',
                                                                'name' => 'light_rhs_taillight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_rhs_taillight_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'LHS  Taillight Light Image',
                                                                'name' => 'lhs_tailight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Tailight') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Taillight Light Image',
                                                                'name' => 'rhs_tailight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Tailight') :  [],

                                                        ],




                                                ]
                                        ],
                                        [
                                                "name" => 'Dicky Door / Boot Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Dicky Door / Boot Door',
                                                                'name' => 'dicky_boot_door_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->dicky_boot_door_status ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Dicky Door  Condtition',
                                                                'name' => 'dicky_boot_door_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->dicky_boot_door_condition ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'Dicky Door Image',
                                                                'name' => 'dicky_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Dicky Door') :  [],

                                                        ],




                                                ]
                                        ],




                                ];

                        array_push($exterior, $exteriorfront, $exteriorlhs, $exteriorrear, $exteriorrhs);

                        // interior

                        $interiroelectricals = [];

                        $interiroelectricals['icon'] = 'car-child-seat';
                        $interiroelectricals['title'] = 'Interior';
                        $interiroelectricals['feilds'] =
                                [
                                        [
                                                "name" => 'Interior  + Electrical',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'No. Of Power Windows',
                                                                'name' => 'electrical_interior_no_power_window_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->electrical_interior_no_power_window_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'No. Of Power Windows Condition',
                                                                'name' => 'electrical_interior_no_power_window_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Not Available', 'Not Working', 'Switch Broken', 'Working'],
                                                                'value' => $exist->electrical_interior_no_power_window_condition ?? '',



                                                        ],
                                                        [
                                                                'placeholder' => 'No. Of Airbags ',
                                                                'name' => 'electrical_interior_airbags_status',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Air Bag Deployed', 'Air Bag Light On', 'Air Bag Light Off', 'Ok'],
                                                                'value' => $exist->electrical_interior_airbags_status ?? '',


                                                        ],

                                                        // [
                                                        //         'placeholder' => 'Electrical',
                                                        //         'name' => 'electrical_interior_electrical_status',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'Ok',
                                                        //                 'Not Ok',


                                                        //         ],
                                                        //         'value' => $exist->electrical_interior_electrical_status ?? '',

                                                        // ],

                                                        // [
                                                        //         'placeholder' => 'Electrical Condition',
                                                        //         'name' => 'electrical_interior_electrical_condition',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'Ok',
                                                        //                 'Damage',


                                                        //         ],
                                                        //         'value' => $exist->electrical_interior_electrical_condition ?? '',

                                                        // ],

                                                        [
                                                                'placeholder' => 'Interior Dashboard ',
                                                                'name' => 'electrical_interior_interior_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_interior_status ?? '',
                                                        ],

                                                        [
                                                                'placeholder' => 'Interior Dashboard  Conditon',
                                                                'name' => 'electrical_interior_interior_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Ok', 'Broken', 'Scratched', 'Faded'],
                                                                'value' => $exist->electrical_interior_interior_condition ?? '',




                                                        ],


                                                        [
                                                                'placeholder' => 'Airbag Feature  ',
                                                                'name' => 'electrical_interior_airbags_feature_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_airbags_feature_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Airbag Feature  Condition ',
                                                                'name' => 'electrical_interior_airbags_feature_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Availale', 'Not Availale', 'Working', 'Not Working'],
                                                                'value' => $exist->electrical_interior_airbags_feature_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Music System',
                                                                'name' => 'electrical_interior_music_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_music_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Music System Condition ',
                                                                'name' => 'electrical_interior_music_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Availale', 'Not Availale', 'Working', 'Not Working'],
                                                                'value' => $exist->electrical_interior_music_condition ?? '',
                                                        ],





                                                        [
                                                                'placeholder' => 'Leather Seat',
                                                                'name' => 'electrical_interior_leather_seat_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_leather_seat_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Leather Seat Condition ',
                                                                'name' => 'electrical_interior_leather_seat_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['NA', 'Torn', 'Ok'],
                                                                'value' => $exist->electrical_interior_leather_seat_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Fabric Seat',
                                                                'name' => 'electrical_interior_fabric_seat_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_fabric_seat_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Fabric Seat Condition ',
                                                                'name' => 'electrical_interior_fabric_seat_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['NA', 'Torn', 'Ok'],
                                                                'value' => $exist->electrical_interior_fabric_seat_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Sunroof',
                                                                'name' => 'electrical_interior_sunroof_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_sunroof_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Sunroof Condition ',
                                                                'name' => 'electrical_interior_sunroof_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Not Available', 'Available', 'Working', 'Not Working', 'Noise', 'Damage'],
                                                                'value' => $exist->electrical_interior_sunroof_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Steering Mounted Audio Control',
                                                                'name' => 'electrical_interior_steering_mounted_audio_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_steering_mounted_audio_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Steering Mounted Audio Control Condition ',
                                                                'name' => 'electrical_interior_steering_mounted_audio_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Broken', 'OK', 'Working', 'Not Working', 'NA'],
                                                                'value' => $exist->electrical_interior_steering_mounted_audio_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'ABS',
                                                                'name' => 'electrical_interior_abs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_abs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'ABS Condition ',
                                                                'name' => 'electrical_interior_abs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['ABS Light On', 'ABS Light Off', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_abs_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Rear Defogger',
                                                                'name' => 'electrical_interior_rear_deforgger_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_rear_deforgger_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Rear Defogger Condition ',
                                                                'name' => 'electrical_interior_rear_deforgger_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Working', 'Not Working', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_rear_deforgger_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Reverse Camera',
                                                                'name' => 'electrical_interior_reverse_camera_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_reverse_camera_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Reverse Camera Condition ',
                                                                'name' => 'electrical_interior_reverse_camera_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Working', 'Not Working', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_reverse_camera_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Parking Sensor ',
                                                                'name' => 'electrical_interior_parking_sensor_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_parking_sensor_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Parking Sensor Condition ',
                                                                'name' => 'electrical_interior_parking_sensor_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Working', 'Not Working', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_parking_sensor_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'TPMS ',
                                                                'name' => 'tpms_light',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'NA',
                                                                        'Light Glowing',


                                                                ],
                                                                'value' => $exist->tpms_light ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Odometer',
                                                                'name' => 'odometer',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Odometer')  :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'Interior From Back Seat ',
                                                                'name' => 'interior_back_seat',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Interior Back Seat')  :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'Interior From  Right ',
                                                                'name' => 'interior_from_right',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Interior From Right')  :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'Interior From Rear Right ',
                                                                'name' => 'interior_from_rear_right',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Interior From Rear Right')  :  [],

                                                        ],



                                                        [
                                                                'placeholder' => 'AC Cooling',
                                                                'name' => 'air_coditioning_ac_cooling_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->air_coditioning_ac_cooling_status ?? '',
                                                        ],
                                                        // [
                                                        //         'placeholder' => 'AC Cooling Condition ',
                                                        //         'name' => 'air_coditioning_ac_cooling_condition',
                                                        //         'type' => 'multipleselect',
                                                        //         'elements' => ['Ac fan Noise', 'Blower noise', 'Compressor Noise', 'Effective', 'Not Effective'],
                                                        //         'value' => $exist->air_coditioning_ac_cooling_condition ?? '',
                                                        // ],
                                                        // [
                                                        //         'placeholder' => 'Heater ',
                                                        //         'name' => 'air_coditioning_heater_status',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'Ok',
                                                        //                 'Not Ok',


                                                        //         ],
                                                        //         'value' => $exist->air_coditioning_heater_status ?? '',
                                                        // ],
                                                        // [
                                                        //         'placeholder' => 'AC Cooling Condition ',
                                                        //         'name' => 'air_coditioning_heater_condition',
                                                        //         'type' => 'multipleselect',
                                                        //         'elements' => ['Effective', 'Not Effective'],
                                                        //         'value' => $exist->air_coditioning_heater_condition ?? '',
                                                        // ],
                                                        [
                                                                'placeholder' => 'Climate Control AC  ',
                                                                'name' => 'air_coditioning_climate_control_ac_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->air_coditioning_climate_control_ac_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Climate Control AC  Condition ',
                                                                'name' => 'air_coditioning_climate_control_ac_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Available', 'Not Available'],
                                                                'value' => $exist->air_coditioning_climate_control_ac_condition ?? '',
                                                        ],


                                                ],





                                        ],
                                        [
                                                "name" => 'Steering/Suspension + Brakes',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'Steering',
                                                                'name' => 'steering_suspension_brakes_steering_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->steering_suspension_brakes_steering_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Steering Condition',
                                                                'name' => 'steering_suspension_brakes_steering_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Good', 'Hard', 'Noise'],
                                                                'value' => $exist->steering_suspension_brakes_steering_condition ?? '',



                                                        ],

                                                        [

                                                                'placeholder' => 'Suspension ',
                                                                'name' => 'steering_suspension_brakes_suspension_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->steering_suspension_brakes_suspension_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Suspension Condition',
                                                                'name' => 'steering_suspension_brakes_suspension_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Abnormal Noise', 'Good'],
                                                                'value' => $exist->steering_suspension_brakes_suspension_condition ?? '',



                                                        ],
                                                        [

                                                                'placeholder' => 'Brake ',
                                                                'name' => 'steering_suspension_brakes_braks_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->steering_suspension_brakes_braks_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Brake Condition',
                                                                'name' => 'steering_suspension_brakes_braks_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Effective', 'Not Effective', 'Noise'],
                                                                'value' => $exist->steering_suspension_brakes_braks_condition ?? '',



                                                        ],

                                                ]
                                        ]
                                ];




                        $enginwhole = [];


                        $enginarr['icon'] = 'file';
                        $enginarr['title'] = 'Engine';
                        $enginarr['feilds'] =
                                [
                                        [
                                                "name" => 'Engine + Transmission',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'Engine Status',
                                                                'name' => 'electrical_transmission_engine_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Condition',
                                                                'name' => 'electrical_transmission_engine_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $transmissionArray,
                                                                'value' => $exist->electrical_transmission_engine_condition ?? '',



                                                        ],
                                                        [

                                                                'placeholder' => 'Battery Status',
                                                                'name' => 'electrical_transmission_batter_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_batter_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Battery Condition',
                                                                'name' => 'electrical_transmission_batter_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $batterySArray,
                                                                'value' => $exist->electrical_transmission_batter_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Engine Oil Level Dipstik Status',
                                                                'name' => 'electrical_transmission_engine_oil_level_dipstik_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_oil_level_dipstik_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Oil Level Dipstik  Condition',
                                                                'name' => 'electrical_transmission_engine_oil_level_dipstik_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $dipstcikArray,
                                                                'value' => $exist->electrical_transmission_engine_oil_level_dipstik_condition ?? '',



                                                        ],



                                                        [

                                                                'placeholder' => 'Engine Oil Status',
                                                                'name' => 'electrical_transmission_engine_oil_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_oil_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Oil   Condition',
                                                                'name' => 'electrical_transmission_engine_oil_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $oilArray,
                                                                'value' => $exist->electrical_transmission_engine_oil_condition ?? '',



                                                        ],



                                                        [

                                                                'placeholder' => 'Coolant Status',
                                                                'name' => 'electrical_transmission_coolant_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_coolant_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Coolant Condition',
                                                                'name' => 'electrical_transmission_coolant_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $oilArray,
                                                                'value' => $exist->electrical_transmission_coolant_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Radiator Status',
                                                                'name' => 'raditor_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->raditor_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Radiator Condition',
                                                                'name' => 'raditor_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $radiatorArray,
                                                                'value' => $exist->raditor_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Radiator Fan',
                                                                'name' => 'raditor_fan_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->raditor_fan_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Radiator Fan  Condition',
                                                                'name' => 'raditor_fan_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $radiatorFanArray,
                                                                'value' => $exist->raditor_fan_condition ?? '',



                                                        ],





                                                        [

                                                                'placeholder' => 'Engine Mounting Status',
                                                                'name' => 'electrical_transmission_engine_mounting_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_mounting_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Mounting Condition',
                                                                'name' => 'electrical_transmission_engine_mounting_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $mountingArray,
                                                                'value' => $exist->electrical_transmission_engine_mounting_condition ?? '',



                                                        ],



                                                        [

                                                                'placeholder' => 'Engine Sound Status',
                                                                'name' => 'electrical_transmission_engine_sound_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_sound_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Sound Condition',
                                                                'name' => 'electrical_transmission_engine_sound_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $engineSoundArray,
                                                                'value' => $exist->electrical_transmission_engine_sound_condition ?? '',



                                                        ],





                                                        [

                                                                'placeholder' => 'Exhaust Smoke Status',
                                                                'name' => 'electrical_transmission_exhaust_smoke_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_exhaust_smoke_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Exhaust Smoke Condition',
                                                                'name' => 'electrical_transmission_exhaust_smoke_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $smokeArray,
                                                                'value' => $exist->electrical_transmission_exhaust_smoke_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Engine Permissible Blow by (Back Compression) Status',
                                                                'name' => 'electrical_transmission_engine_permissible_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_permissible_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Permissible Blow by (Back Compression) Condition',
                                                                'name' => 'electrical_transmission_engine_permissible_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $PermissibleArray,
                                                                'value' => $exist->electrical_transmission_engine_permissible_condition ?? '',



                                                        ],
                                                        [

                                                                'placeholder' => 'Clutch Status',
                                                                'name' => 'electrical_transmission_clutch_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_clutch_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Clutch Condition',
                                                                'name' => 'electrical_transmission_clutch_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $clutchArray,
                                                                'value' => $exist->electrical_transmission_clutch_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Gear Shifting  Status',
                                                                'name' => 'electrical_transmission_gear_shifting_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Manual', 'Automatic'],
                                                                'value' => $exist->electrical_transmission_gear_shifting_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Gear Shifting Condition',
                                                                'name' => 'electrical_transmission_gear_shifting_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $GearShiftingArray,
                                                                'value' => $exist->electrical_transmission_gear_shifting_condition ?? '',



                                                        ],
                                                        [
                                                                'placeholder' => 'Structural damage',
                                                                'name' => 'structural_damage',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Structural damage',
                                                                        'No Structural damage',


                                                                ],
                                                                'value' => $exist->structural_damage ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Car Type',
                                                                'name' => 'car_type',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Normal',
                                                                        'Scrap',


                                                                ],
                                                                'value' => $exist->car_type ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Rating',
                                                                'name' => 'engine_rating',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        '1',
                                                                        '1.5',
                                                                        '2',
                                                                        '2.5',
                                                                        '3',
                                                                        '3.5',
                                                                        '4',
                                                                        '4.5',
                                                                        '5',


                                                                ],
                                                                'value' => $exist->engine_rating ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Final Comment about engine section',
                                                                'name' => 'engine_comments',
                                                                'type' => 'textarea',
                                                                'elements' => [],
                                                                'value' => $exist->engine_comments ?? '',



                                                        ],



                                                ],





                                        ],

                                        [
                                                "name" => 'Engine Video',
                                                "subfeilds" =>
                                                [

                                                        [

                                                                'placeholder' => 'Engine Video',
                                                                'name' => 'engine_video',
                                                                'type' => 'video',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?   self::getimages($exist->id, 'Engine Video')  :  [],


                                                        ],
                                                ]
                                        ]
                                ];


                        array_push($interior, $interiroelectricals);
                        array_push($enginwhole, $enginarr);

                        $finalcommit = [];
                        $oneorzero = '';

                        if ($exist->final_submission == 1) {
                                $oneorzero = 'Yes';
                        }
                        if ($exist->final_submission == 0) {
                                $oneorzero = 'No';
                        }




                        $finalarr['icon'] = 'file';
                        $finalarr['title'] = 'Final Commitment';
                        $finalarr['feilds'] =


                                [
                                        [
                                                "name" => 'Final Comment About if any ?',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'Final Comment Abou this car  ',
                                                                'name' => 'final_comment',
                                                                'type' => 'textarea',
                                                                'elements' => [],
                                                                'value' => $exist->final_comment ?? '',
                                                        ],



                                                ]




                                        ],

                                        [
                                                "name" => 'Final Submission',
                                                "subfeilds" =>
                                                [

                                                        [

                                                                'placeholder' => 'Are you sure do you want to submit this report?',
                                                                'name' => 'final_submission',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Yes', 'No'],
                                                                'value' => $oneorzero



                                                        ]
                                                ]





                                        ]


                                ];


                        array_push($finalcommit, $finalarr);


                        array_push($doc, ['documents' => $docuementarr, 'exterior' => $exterior, 'interior' => $interior, 'engine' => $enginwhole, 'final' => $finalcommit]);


                        if ($request->type == 'document') {
                                return response(['code' => 200, 'data' => $document['feilds']]);
                        }

                        // if($request->type =='exterior'){
                        //         return response(['code' => 200, 'data' => $exterior['feilds']]);
                        // }


                        return response(['code' => 200, 'data' => $doc]);
                }
        }







        public  function  submitbyinspection(Request $request)
        {

                $validator = Validator::make($request->all(), [
                        'lead_id' => 'required',
                        'user_id' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {


                        if ($request->form_type == '') {
                                return response()->json(['code' => 401, 'message' => 'Form type is required!']);
                        } else {
                                $inspectioncheck =  DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();
                                $data['inspect_by'] = $request->user_id;
                                $data['lead_id'] = $request->lead_id;


                                if ($request->form_type == 'Registration and Fitness') {

                                        $this->insertIntemp($request, $request->form_type, $request->user_id, $request->lead_id);
                                        $subfields = [
                                                "manufacturing_date",
                                                "registration_date",
                                                "km_driven",
                                                "rto",
                                                "ownership",
                                                "registration_number",
                                                "fitness_upto",
                                                "cng_lpg_fitment",
                                                "varient",
                                                "rc_availibility",
                                                "chasis",
                                                "rc_image",
                                                "mismatched_in_rc",
                                                "insaurance_availibility",
                                                "insaurance_availibility_condition",
                                                "hyphothication",
                                                "loan_status",
                                                "chassis_number",
                                                "duplicate_key"
                                        ];

                                        $images = ['rc_image', 'front_main', 'rear_main', 'rear_right', 'front_left', 'chasis'];



                                        $error = false;
                                        $imagearray = [];
                                        foreach ($subfields as $field) {

                                                $fieldValue = $request->{$field}; // Access the field value from the request

                                                if ($fieldValue == '') {
                                                        return response()->json([
                                                                'code' => 401,
                                                                'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required!',
                                                        ]);

                                                        $error = true; // Set error flag if any field is empty
                                                } else {

                                                        if ($field != 'rc_image' && $field != 'chasis') {
                                                                $data[$field] =  $request->{$field};
                                                        } else {
                                                                if (!in_array($field, $images)) {
                                                                        $data[$field] =  $request->{$field};
                                                                } else {
                                                                        array_push($imagearray, [$field => $request->{$field} ? $request->{$field} : []]);
                                                                }
                                                        }
                                                }
                                        }


                                        $done = 0;

                                        // return $data;

                                        $data['updated_at'] = now();
                                        $data['lead_id'] = $request->lead_id;


                                        if ($error == false) {
                                                if (!empty($inspectioncheck)) {
                                                        $done = DB::table('inspect_details')->where('lead_id', $request->lead_id)->update($data);
                                                        $getdata = DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();
                                                } else {
                                                        $done = DB::table('inspect_details')->insert($data);
                                                        $getdata = DB::table('inspect_details')->orderby('id', 'desc')->first();
                                                }



                                                // save data 



                                                if (!empty($imagearray)) {

                                                        if (count($imagearray) > 0) {


                                                                foreach ($imagearray as $key => $value) {


                                                                        // iterate key
                                                                        foreach ($value as $firstiteratekey => $firstiteratevalue) {
                                                                                $firstiteratevalue = is_array($firstiteratevalue) ? $firstiteratevalue : [$firstiteratevalue];


                                                                                if (count($firstiteratevalue) > 0) {
                                                                                        $name = ucwords(str_replace('_', ' ', $firstiteratekey));

                                                                                        foreach ($firstiteratevalue as $internalkey => $internalvalue) {

                                                                                                if ($internalvalue != '') {

                                                                                                        self::base64_to_jpeg($internalvalue, time() . '.jpg', $getdata->id, $name);
                                                                                                }
                                                                                        }
                                                                                }
                                                                        }
                                                                }
                                                        }
                                                }
                                        }


                                        if ($done) {

                                                return response()->json([
                                                        'code' => 200,
                                                        'message' => "Registration and Fitness submitted succussfully!",
                                                        'name' => "Registration and Fitness",
                                                        'parent' => "documents",
                                                        'data' => $request->all(),
                                                ]);
                                        } else {
                                                return response()->json([
                                                        'code' => 401,
                                                        'message' => "Something Went Wrong!"
                                                ]);
                                        }
                                }


                                // bumper
                                if ($request->form_type == 'Main Photos') {
                                        // $this->insertIntemp($request ,$request->form_type,$request->user_id, $request->lead_id );
                                        $subfields = [
                                                'front_main',
                                                'front_left',
                                                'rear_main',
                                                'rear_right'
                                        ];
                                        $image = [
                                                'front_main',
                                                'front_left',
                                                'rear_main',
                                                'rear_right'

                                        ];

                                        return $this->inspectiondatadefinedfunction($subfields, $image, $request->form_type, $request, 'documents');
                                }
                                if ($request->form_type == 'Bumper') {
                                        $subfields = [
                                                "bumper_front_status",
                                                "bumper_front_condition",
                                                "front_bumper",
                                                "tyre_grill_condition",
                                                'tyre_grill_status',
                                                'grill'
                                        ];
                                        $image = ['front_bumper', 'grill'];

                                        return $this->inspectiondatadefinedfunction($subfields, $image, $request->form_type, $request, 'exterior');
                                }


                                // Windshield
                                if ($request->form_type == 'Windshield') {
                                        $formfeilds = [

                                                "windshield_front_status",
                                                "windshield_front_condition",
                                                "windshield_front"
                                        ];
                                        $image = ['windshield_front'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                // Bonnet
                                if ($request->form_type == 'Bonnet') {
                                        $formfeilds = [
                                                "boonet_subpart_status",
                                                "boonet_subpart_condition",
                                                "bonet_hood"
                                        ];
                                        $image = ['bonet_hood'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                // Bonnet
                                if ($request->form_type == 'Headlight') {
                                        $formfeilds = [
                                                "light_lhs_headlight_status",
                                                "light_lhs_headlight_condition",
                                                "light_rhs_headlight_status",
                                                "light_rhs_headlight_condition",
                                                "light_lhs_fog_light_status",
                                                "light_lhs_fog_light_condition",
                                                "light_rhs_fog_light_condition",
                                                "light_rhs_fog_light_status",
                                                "lhs_headlight",
                                                "rhs_headlight",
                                                "lhs_fog",
                                                "rhs_fog"
                                        ];
                                        $image = ['lhs_fog', 'rhs_fog', 'rhs_headlight', 'lhs_headlight'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                // Upper Cross Member(Bonnet Patti)
                                if ($request->form_type == 'Upper Cross Member(Bonnet Patti)') {
                                        $formfeilds = ['upper_cross_member_boonet_status', 'upper_cross_member_boonet_condition', 'upper_cross_member'];
                                        $image = ['upper_cross_member'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                // Lower Cross Member
                                if ($request->form_type == 'Lower Cross Member') {
                                        $formfeilds = ['lower_cross_member_status', 'lower_cross_member_condition', 'lower_cross_member'];
                                        $image = ['lower_cross_member'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }


                                // Radiator Support
                                if ($request->form_type == 'Radiator Support') {
                                        $formfeilds = ['radiator_support_status', 'radiator_support_condition', 'radiator_support'];
                                        $image = ['radiator_support'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                // Cowl Top
                                if ($request->form_type == 'Cowl Top') {
                                        $formfeilds = ['cowl_top_status', 'cowl_top_condition', 'cowl_top', 'front_show_condition', 'front_show_status', 'front_show'];
                                        $image = ['cowl_top', 'front_show'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                // Firewall
                                if ($request->form_type == 'Firewall') {
                                        $formfeilds = ['firewall_status', 'firewall_condition', 'firewall'];
                                        $image = ['firewall'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                // Roof
                                if ($request->form_type == 'Roof') {
                                        $formfeilds = ['roof_subpart_status', 'roof_subpart_condition', 'roof'];
                                        $image = ['roof'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                //  // Cowl Top
                                //  if($request->form_type =='Cowl Top'){
                                //         $formfeilds =['cowl_top_status','cowl_top_condition','cowl_top_image'];
                                //         $image = ['cowl_top_image'];
                                //         return $this->inspectiondatadefinedfunction($formfeilds,$image,$request->form_type,$request );

                                // }
                                if ($request->form_type == 'Appron') {
                                        $formfeilds = ['lhs_appron_status', 'lhs_appron_condition', 'rhs_appron_status', 'rhs_appron_condition', 'lhs_appron', 'rhs_appron'];
                                        $image = ['lhs_appron', 'rhs_appron'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Appron Legs') {
                                        $formfeilds = ['lhs_appron_leg_status', 'lhs_appron_leg_condition', 'rhs_appron_leg_status', 'rhs_appron_leg_condition', 'lhs_appron_leg', 'rhs_appron_leg'];
                                        $image = ['lhs_appron_leg', 'rhs_appron_leg'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Head Light Support') {
                                        $formfeilds = ['head_light_support_status', 'head_light_support_condition', 'headlight_support'];
                                        $image = ['headlight_support'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Wiper') {
                                        $formfeilds = ['wiper_front_status', 'wiper_front_condition'];
                                        $image = [];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                // fender
                                if ($request->form_type == 'LHS Fender') {
                                        $formfeilds = ['fender_lhs_status', 'fender_lhs_condition', 'lhs_fender'];
                                        $image = ['lhs_fender'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                // Door
                                if ($request->form_type == 'LHS Front Door') {
                                        $formfeilds = ['door_lhs_front_status', 'door_lhs_front_condition', 'lhs_front_door'];
                                        $image = ['lhs_front_door'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'LHS Rear Door') {
                                        $formfeilds = ['door_lhs_rear_status', 'door_lhs_rear_condition', 'lhs_rear_door'];
                                        $image = ['lhs_rear_door'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Quarter Panel') {
                                        $formfeilds = ['quarter_panel_lhs_status', 'quarter_panel_lhs_condition', 'lhs_quarter_panel'];
                                        $image = ['lhs_quarter_panel'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'LHS Pillars') {
                                        $formfeilds = ['pillar_lhs_a_status', 'pillar_lhs_a_condition', 'pillar_lhs_b_status', 'pillar_lhs_b_condition', 'pillar_lhs_c_status', 'pillar_lhs_c_condition', 'lhs_a_pillar', 'lhs_b_pillar', 'lhs_c_pillar'];
                                        $image = ['lhs_a_pillar', 'lhs_b_pillar', 'lhs_c_pillar'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                if ($request->form_type == 'LHS Running Board') {
                                        $formfeilds = ['running_border_lhs_status', 'running_border_lhs_condition', 'lhs_running_border'];
                                        $image = ['lhs_running_border'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'ORVM - Manual / Electrical') {
                                        $formfeilds = ['orvm_lhs_status', 'orvm_lhs_condition', 'lhs_orvm'];
                                        $image = ['lhs_orvm'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Tyres') {
                                        $formfeilds = ['tyre_lhs_front_status', 'tyre_lhs_front_condition', 'lhs_front_tyre', 'tyre_lhs_rear_status', 'tyre_lhs_rear_condition', 'lhs_rear_tyre'];
                                        $image = ['lhs_front_tyre', 'lhs_rear_tyre'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rear Windshield') {
                                        $formfeilds = ['windshield_rear_status', 'windshield_rear_condition', 'windshield_rear'];
                                        $image = ['windshield_rear'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                if ($request->form_type == 'Rear Bumper') {
                                        $formfeilds = ['bumper_rear_status', 'bumper_rear_condition', 'rear_bumper'];
                                        $image = ['rear_bumper'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Boot Floor') {
                                        $formfeilds = ['boot_floor_status', 'boot_floor_condition', 'boot_floor'];
                                        $image = ['boot_floor'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rear Tyres') {
                                        $formfeilds = ['tyre_spare_status', 'tyre_spare_condition', 'spare_tyre'];
                                        $image = ['spare_tyre'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Lights') {
                                        $formfeilds = ['light_lhs_taillight_stauts', 'light_lhs_taillight_condition', 'light_rhs_taillight_stauts', 'light_rhs_taillight_condition', 'lhs_tailight', 'rhs_tailight'];
                                        $image = ['lhs_tailight', 'rhs_tailight'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Dicky Door / Boot Door') {
                                        $formfeilds = ['dicky_boot_door_status', 'dicky_boot_door_condition', 'dicky_door'];
                                        $image = ['dicky_door'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rhs Fender') {
                                        $formfeilds = ['fender_rhs_status', 'fender_rhs_condition', 'rhs_fender'];
                                        $image = ['rhs_fender'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rhs Front Door') {
                                        $formfeilds = ['door_rhs_front_status', 'door_rhs_front_condition', 'rhs_front_door'];
                                        $image = ['rhs_front_door'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rhs Rear Door') {
                                        $formfeilds = ['door_rhs_rear_status', 'door_rhs_rear_condition', 'rhs_rear_door'];
                                        $image = ['rhs_rear_door'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rhs Quarter Panel') {
                                        $formfeilds = ['quarter_panel_rhs_status', 'quarter_panel_rhs_condition', 'rhs_quarter_panel'];
                                        $image = ['rhs_quarter_panel'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }

                                if ($request->form_type == 'Rhs Pillars') {
                                        $formfeilds = ['pillar_rhs_a_status', 'pillar_rhs_a_condition', 'pillar_rhs_b_status', 'pillar_rhs_b_condition', 'pillar_rhs_c_status', 'pillar_rhs_c_condition', 'rhs_a_pillar', 'rhs_b_pillar', 'rhs_c_pillar'];
                                        $image = ['rhs_a_pillar', 'rhs_b_pillar', 'rhs_c_pillar'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rhs Running Border') {
                                        $formfeilds = ['running_border_rhs_status', 'running_border_rhs_condition', 'rhs_running_border'];
                                        $image = ['rhs_running_border'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rhs ORVM - Manual / Electrical') {
                                        $formfeilds = ['orvm_rhs_status', 'orvm_rhs_condition', 'rhs_orvm'];
                                        $image = ['rhs_orvm'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Rhs Tyres') {
                                        $formfeilds = ['tyre_rhs_front_status', 'tyre_rhs_front_condition', 'tyre_rhs_rear_status', 'rhs_front_tyre',  'tyre_rhs_rear_condition', 'rhs_rear_tyre'];
                                        $image = ['rhs_rear_tyre', 'rhs_front_tyre'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'exterior');
                                }
                                if ($request->form_type == 'Interior  + Electrical') {
                                        $formfeilds = [
                                                'electrical_interior_no_power_window_status',
                                                'electrical_interior_no_power_window_front_right',
                                                'electrical_interior_no_power_window_front_left',
                                                'electrical_interior_no_power_window_rear_right',
                                                'electrical_interior_no_power_window_rear_left',
                                                'electrical_interior_airbags_status',
                                                'electrical_interior_interior_status',
                                                'electrical_interior_interior_condition',
                                                'electrical_interior_airbags_feature_condition',
                                                'electrical_interior_music_status',
                                                'electrical_interior_music_condition',
                                                'electrical_interior_leather_seat_status',
                                                'electrical_interior_leather_seat_condition',
                                                'electrical_interior_fabric_seat_status',
                                                'electrical_interior_fabric_seat_condition',
                                                'electrical_interior_sunroof_status',
                                                'electrical_interior_sunroof_condition',
                                                'electrical_interior_steering_mounted_audio_status',
                                                'electrical_interior_steering_mounted_audio_condition',
                                                'electrical_interior_abs_status',
                                                'electrical_interior_abs_condition',
                                                'electrical_interior_rear_deforgger_status',
                                                'electrical_interior_rear_deforgger_condition',
                                                'electrical_interior_reverse_camera_status',
                                                'electrical_interior_reverse_camera_condition',
                                                'electrical_interior_parking_sensor_status',
                                                'electrical_interior_parking_sensor_condition',
                                                'tpms_light',
                                                'odometer',
                                                'interior_back_seat',
                                                'interior_from_right',
                                                'interior_from_rear_right',
                                                'air_coditioning_ac_cooling_status',
                                                'air_coditioning_heater_status',
                                                'air_coditioning_heater_condition',
                                                'air_coditioning_ac_cooling_condition',
                                                'air_coditioning_climate_control_ac_status',
                                                'air_coditioning_climate_control_ac_condition'
                                        ];
                                        $image = ['odometer', 'interior_back_seat', 'interior_from_right', 'interior_from_rear_right'];
                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'interior');
                                }

                                if ($request->form_type == 'Steering/Suspension + Brakes') {
                                        $formfeilds = ['steering_suspension_brakes_steering_status', 'steering_suspension_brakes_steering_condition', 'steering_suspension_brakes_suspension_status', 'steering_suspension_brakes_suspension_condition', 'steering_suspension_brakes_braks_status', 'steering_suspension_brakes_braks_condition'];
                                        $image = [];

                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'interior');
                                }
                                if ($request->form_type == 'Engine + Transmission') {
                                        $formfeilds = [
                                                'electrical_transmission_engine_status',
                                                'electrical_transmission_engine_condition',
                                                'electrical_transmission_batter_status',
                                                'electrical_transmission_batter_condition',
                                                'electrical_transmission_engine_oil_level_dipstik_status',
                                                'electrical_transmission_engine_oil_level_dipstik_condition',
                                                'electrical_transmission_engine_oil_status',
                                                'electrical_transmission_engine_oil_condition',
                                                "structural_damage",
                                                "car_type",
                                                "engine_rating",
                                                'electrical_transmission_coolant_status',
                                                'electrical_transmission_coolant_condition',
                                                'raditor_status',
                                                'raditor_condition',
                                                'raditor_fan_status',
                                                'raditor_fan_condition',
                                                'electrical_transmission_engine_mounting_status',
                                                'electrical_transmission_engine_mounting_condition',
                                                'electrical_transmission_engine_sound_status',
                                                'electrical_transmission_engine_sound_condition',
                                                'electrical_transmission_exhaust_smoke_status',
                                                'electrical_transmission_exhaust_smoke_condition',
                                                'electrical_transmission_engine_permissible_status',
                                                'electrical_transmission_engine_permissible_condition',
                                                'electrical_transmission_clutch_status',
                                                'electrical_transmission_clutch_condition',
                                                'electrical_transmission_gear_shifting_status',
                                                'electrical_transmission_gear_shifting_condition',
                                                'catholic_converter_status',
                                                'catholic_converter_condition',
                                                'engine_silencer_condition',
                                                'engine_silencer_status',

                                                'engine_comments'
                                        ];
                                        $image = [];

                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'engine');
                                }
                                if ($request->form_type == 'Final Comment About if any ?') {
                                        $formfeilds = ['final_comment'];
                                        $image = [];

                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'final');
                                }
                                if ($request->form_type == 'Final Submission') {
                                        $formfeilds = ['final_submission'];
                                        $image = [];

                                        return $this->inspectiondatadefinedfunction($formfeilds, $image, $request->form_type, $request, 'final');
                                }
                                if ($request->form_type == 'Engine Video') {
                                        $formfields = ['engine_video'];
                                        $images = ['engine_video'];

                                        // Initialize variables
                                        $error = false;
                                        $imagearray = [];
                                        $earr = [];

                                        // Check inspection details
                                        $inspectioncheck = DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();

                                        // Iterate over form fields
                                        foreach ($formfields as $field) {
                                                if ($request->{$field} == '') {
                                                        $fieldValue = strtolower($request->{$field});
                                                        return response()->json([
                                                                'code' => 401,
                                                                'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required!',
                                                        ]);
                                                        $error = true; // This line will not be reached due to the return statement
                                                } else {
                                                        if (!in_array($field, $images)) {
                                                                $data[$field] =  $request->{$field};
                                                        } else {
                                                                array_push($imagearray, [$field => $request->{$field} ? $request->{$field} : []]);
                                                        }
                                                }
                                        }

                                        // Check if there were any errors
                                        if ($error) {
                                                return response()->json([
                                                        'code' => 401,
                                                        'message' => "Something Went Wrong!"
                                                ]);
                                        }

                                        $data['created_at'] = now();
                                        $done = 0;

                                        if (!$error) {
                                                if (!empty($inspectioncheck)) {
                                                        $getdata = DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();
                                                } else {
                                                        $getdata = DB::table('inspect_details')->orderBy('id', 'desc')->first();
                                                }

                                                // Save data
                                                $name = 'Engine Video';
                                                $done = 1;

                                                if (!empty($imagearray)) {
                                                        foreach ($imagearray as $key => $value) {
                                                                if (is_array($value) && count($value) > 0) {
                                                                        foreach ($value as $firstiteratekey => $firstiteratevalue) {
                                                                                if (is_array($firstiteratevalue) && count($firstiteratevalue) > 0) {
                                                                                        foreach ($firstiteratevalue as $internalkey => $internalvalue) {
                                                                                                foreach ($internalvalue as $internalkey1 => $internalvalue1) {
                                                                                                        // Call base64_to_video for each video in $internalvalue
                                                                                                        $response = self::base64_to_video($internalvalue1, time() . '.mp4', $getdata->id, 'Video');
                                                                                                        array_push($earr, $response);
                                                                                                }
                                                                                        }
                                                                                }
                                                                        }
                                                                } else {
                                                                        // Handle this case appropriately, returning may not be the best choice
                                                                        return response()->json([
                                                                                'code' => 401,
                                                                                'message' => "Something Went Wrong!"
                                                                        ]);
                                                                }
                                                        }
                                                }
                                        }

                                        return $done ? response()->json([
                                                'code' => 200,
                                                'message' => $name . " submitted successfully!",
                                                "link" => $earr,
                                                "parent" => 'engine',
                                                "name" => 'Engine Video',
                                        ]) : response()->json([
                                                'code' => 401,
                                                'message' => "Something Went Wrong!"
                                        ]);
                                }
                        }
                }
        }



        public function inspectiondatadefinedfunction($formfeildvalue, $images, $name, $request, $nameofparent)
        {

                // iterate the feilds
                $error = false;
                $inspectioncheck =  DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();
                $imagearray = [];
                $thirdname = $name;




                foreach ($formfeildvalue as $field) {


                        if ($request->{$field} == '') {

                                $fieldValue = strtolower($request->{$field}); // Access the field value from the request

                                return response()->json([
                                        'code' => 401,
                                        'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required!',
                                ]);
                                $error = true; // Set error flag if any field is empty
                        } else {
                                if (!in_array($field, $images)) {
                                        $data[$field] =  $request->{$field};
                                } else {
                                        array_push($imagearray, [$field => $request->{$field} ? $request->{$field} : []]);
                                }
                        }
                }
                $data['created_at'] = now();
                $data['updated_at'] = now();

                $done = 0;


                // return 
                if ($request->has('final_submission')) {
                        if ($request->post('final_submission') == 'Yes') {
                                $data['final_submission'] = 1;
                        } else {
                                $data['final_submission'] = 0;
                        }

                        // updated  the lead status
                        DB::table('leads')->where('id', $request->lead_id)->update(['status' => 'inspected']);
                }




                if ($error == false) {
                        if (!empty($inspectioncheck)) {
                                $done = DB::table('inspect_details')->where('lead_id', $request->lead_id)->update($data);
                                $getdata = DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();
                        } else {
                                $data['lead_id'] = $request->lead_id;

                                $done = DB::table('inspect_details')->insert($data);
                                $getdata = DB::table('inspect_details')->orderby('id', 'desc')->first();
                        }




                        // return $imagearray;



                        // save data 

                        if (!empty($imagearray)) {


                                if (count($imagearray) > 0) {


                                        foreach ($imagearray as $key => $value) {



                                                // iterate key
                                                foreach ($value as $firstiteratekey => $firstiteratevalue) {

                                                        if (count($firstiteratevalue) > 0) {
                                                                $name = ucwords(str_replace('_', ' ', $firstiteratekey));

                                                                foreach ($firstiteratevalue as $internalkey => $internalvalue) {

                                                                        self::base64_to_jpeg($internalvalue, time() . '.jpg', $getdata->id, $name);
                                                                }
                                                        }
                                                }
                                        }
                                }
                        }
                }


                return $done  ? response()->json([
                        'code' => 200,
                        'message' => $thirdname . " submitted succussfully!",
                        'name' => $thirdname,
                        'parent' => $nameofparent,
                        'data' => $request->all(),
                ]) :  response()->json([
                        'code' => 401,
                        'message' => "Something Went Wrong!"
                ]);
        }


        // public function base64_to_jpeg($base64_string, $filename, $inspectedid, $name)
        // {


        //         $rand = random_int(1000, 9999);
        //         $output_file1 = $rand . $filename;
        //         $output_file = "uploads/inpectedImages/" . $output_file1;

        //         $ifp = fopen($output_file, "wb");
        //         if ($ifp === false) {
        //                 // Handle file open error
        //                 return false;
        //         }

        //         $writeResult = fwrite($ifp, base64_decode($base64_string));
        //         fclose($ifp);
        //         if ($writeResult === false) {
        //                 // Handle write error
        //                 return false;
        //         }

        //         $image = @imagecreatefromjpeg($output_file);
        //         if ($image === false) {
        //                 // Handle image creation error
        //                 return false;
        //         }
        //         // $rand = random_int(1000, 9999);
        //         // $output_file1 = $rand . $filename;
        //         // $output_file = "uploads/inpectedImages/" . $output_file1;

        //         // $ifp = fopen($output_file, "wb");
        //         // fwrite($ifp, base64_decode($base64_string));
        //         // fclose($ifp);
        //         // $image = imagecreatefromjpeg($output_file);

        //         // Check EXIF data for orientation
        //         $exif = exif_read_data($output_file);
        //         if (!empty($exif['Orientation'])) {
        //                 switch ($exif['Orientation']) {
        //                         case 3:
        //                                 $image = imagerotate($image, 180, 0);
        //                                 break;
        //                         case 6:
        //                                 $image = imagerotate($image, -90, 0);
        //                                 break;
        //                         case 8:
        //                                 $image = imagerotate($image, 90, 0);
        //                                 break;
        //                         default:
        //                                 // No orientation adjustments needed
        //                                 break;
        //                 }
        //         }


        //         $new_width = imagesx($image);
        //         $new_height = imagesy($image);
        //         $compressed_image = imagecreatetruecolor($new_width, $new_height);
        //         imagecopyresampled($compressed_image, $image, 0, 0, 0, 0, $new_width, $new_height, imagesx($image), imagesy($image));
        //         imagejpeg($compressed_image, $output_file, 90); // Change 80 to desired JPEG quality

        //         imagedestroy($image);
        //         imagedestroy($compressed_image);


        //         // 		$location = "uploads/attachment/". $output_file1;

        //         // 		$config_manip = array(
        //         // 			'image_library' => 'gd2',
        //         // 			'source_image' => $output_file,
        //         // 			'new_image' => $location,
        //         // 			'maintain_ratio' => TRUE,
        //         // 			'quality' => '90%'
        //         // 		); 

        //         // 		$this->load->library('image_lib', $config_manip);
        //         // 		if (!$this->image_lib->resize()) {
        //         // 			echo $this->image_lib->display_errors();
        //         // 		}

        //         // 		$this->image_lib->clear();

        //         // return $output_file1;
        //         $string = $name;
        //         if (strpos($string, "Lhs") !== false) {
        //                 $modifiedString = str_replace("Lhs", "LHS", $string);
        //                 $new1 =  $modifiedString;
        //         } else {
        //                 if (strpos($string, "Rhs") !== false) {
        //                         $modifiedString = str_replace("Rhs", "RHS", $string);
        //                         $new1 =  $modifiedString;
        //                 } else {
        //                         $new1 = $string;
        //                 }
        //         }

        //         if ($new1 == 'LHS Orvm') {
        //                 $new1 = 'LHS ORVM';
        //         }
        //         if ($new1 == 'RHS Orvm') {
        //                 $new1 = 'RHS ORVM';
        //         }



        //         return    $success =  DB::table('inspected_images')->insert(['inspect_detail_id' => $inspectedid, 'title' => $new1, 'image' => $output_file1, 'created_at' => now()]);
        // }


        public function base64_to_jpeg($base64_string, $filename, $inspectedid, $name)
        {
                // Decode base64 string
                $image_data = base64_decode($base64_string);

                // Generate a unique filename
                $rand = random_int(1000, 9999);
                $output_filename = $rand . $filename;

                // Upload to S3 bucket
                $s3_filename = 'inspectionapp/' . $output_filename;
                Storage::disk('s3')->put($s3_filename, $image_data);

                // Insert into database
                $string = $name;
                if (strpos($string, "Lhs") !== false) {
                        $modifiedString = str_replace("Lhs", "LHS", $string);
                        $new1 =  $modifiedString;
                } elseif (strpos($string, "Rhs") !== false) {
                        $modifiedString = str_replace("Rhs", "RHS", $string);
                        $new1 =  $modifiedString;
                } else {
                        $new1 = $string;
                }

                if ($new1 == 'LHS Orvm') {
                        $new1 = 'LHS ORVM';
                }
                if ($new1 == 'RHS Orvm') {
                        $new1 = 'RHS ORVM';
                }
                $s3_url = 'https://customer-docs-unifi.s3.amazonaws.com/' . $s3_filename;

                // Insert data into database
                return $success =  DB::table('inspected_images')->insert([
                        'inspect_detail_id' => $inspectedid,
                        'title' => $new1,
                        'image' => $s3_url,
                        'created_at' => now()
                ]);
        }


        // public function base64_to_video($base64_string, $filename, $inspectedid, $name)
        // {




        //         // $rand = random_int(1000, 9999);
        //         $binary_data = base64_decode($base64_string);
        //         $mime_type = 'video/mp4';
        //         $path = 'uploads/inpectedImages/' . $filename; // Path to your directory

        //         file_put_contents($path, $binary_data);


        //         return    $success =  DB::table('inspected_images')->insert(['inspect_detail_id' => $inspectedid, 'title' => 'Engine Video', 'image' => $filename, 'created_at' => now()]);


        //         // $output_file1 = $filename;
        //         // $output_file = "uploads/inpectedImages/" . $output_file1;
        //         // $path = $file->storeAs('inpectedImages', $fileName, 'public');

        //         // $ifp = fopen($output_file, "wb");
        //         // fwrite($ifp, base64_decode($base64_string));
        //         // fclose($ifp);


        //         // // Compress the video using FFmpeg (ensure FFmpeg is installed on your server)
        //         // $compressed_output_file = "uploads/inpectedImages/" . $output_file1;

        //         // $ffmpeg_cmd = "ffmpeg -i " . $output_file . " -vf scale=640:480 -c:v libx264 -crf 23 -c:a aac -strict -2 " . $compressed_output_file;
        //         // shell_exec($ffmpeg_cmd);

        //         // Store the compressed video in the database (this assumes a 'videos' table with appropriate columns)

        //         // $compressed_video = file_get_contents($compressed_output_file);

        //         // // $success = DB::table('videos')->insert([
        //         // //         'inspect_detail_id' => $inspectedid,
        //         // //         'title' => $name,
        //         // //         'video' => base64_encode($compressed_video),
        //         // //         'created_at' => now()
        //         // // ]);

        //         // unlink($output_file);
        //         // unlink($compressed_output_file);
        //         return "Sas";

        //         // return $success;
        // }

        public function base64_to_video($base64_string, $filename, $inspectedid, $name)
        {
                // Decode base64 string
                $binary_data = base64_decode($base64_string);

                // Upload to S3 bucket
                $s3_filename = 'inspectionapp/' . $filename;
                Storage::disk('s3')->put($s3_filename, $binary_data);
                $s3_url = Storage::disk('s3')->url($s3_filename);



                // Insert into database
                $success = DB::table('inspected_images')->insert([
                        'inspect_detail_id' => $inspectedid,
                        'title' => 'Engine Video',
                        'image' => $s3_url,
                        'created_at' => now()
                ]);
                return  $s3_url;
        }


        // public function base64_to_video($base64_string, $filename, $inspectedid, $name)
        // {
        //         $rand = random_int(1000, 9999);
        //         $output_file1 = $rand . $filename;
        //         $output_file = "uploads/inpectedImages/" . $output_file1;

        //         $ifp = fopen($output_file, "wb");
        //         fwrite($ifp, base64_decode($base64_string));
        //         fclose($ifp);

        //         // Compress the video using FFmpeg (ensure FFmpeg is installed on your server)
        //         $compressed_output_file = "uploads/inpectedImages/" . $output_file1;

        //         $ffmpeg_cmd = "ffmpeg -i " . $output_file . " -vf scale=640:480 -c:v libx264 -crf 23 -c:a aac -strict -2 " . $compressed_output_file;
        //         shell_exec($ffmpeg_cmd);

        //         // Read the compressed video file
        //         return   $compressed_video = file_get_contents($compressed_output_file);

        //         // Store the compressed video in the database (this assumes a 'videos' table with appropriate columns)

        //         // return    $success =  DB::table('inspected_images')->insert(['inspect_detail_id' => $inspectedid, 'title' => $new1, 'image' => $output_file1, 'created_at' => now()]);
        //         // $success = DB::table('videos')->insert([
        //         //         'inspect_detail_id' => $inspectedid,
        //         //         'title' => $name,
        //         //         'video' => base64_encode($compressed_video),
        //         //         'created_at' => now()
        //         // ]);

        //         // Remove temporary files if needed
        //         unlink($output_file);
        //         unlink($compressed_output_file);

        //         // return $success;
        // }

        public function getimages($inspectionid, $name)
        {
                $imageaary   = [];


                $images =  DB::table('inspected_images')->where('inspect_detail_id', $inspectionid)->where('title', $name)->get();
                if (!empty($images)) {
                        foreach ($images as $image) {
                                if (strpos($image->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                                        array_push($imageaary, str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $image->image));
                                } else {
                                        array_push($imageaary, url('uploads/inpectedImages/' . $image->image));
                                }
                        }

                        return $imageaary;
                } else {
                        return $imageaary;
                }
        }

        public function testapi(Request $request)
        {
                return $request->all();
        }



        public function getdamagesection($leadid)
        {

                $exist = DB::table('inspect_details')->where('lead_id', $leadid)->first();
                $imageaary   = [];
                if (!empty($exist)) {

                        if ($this->checkstrcontaindamage($exist->bumper_front_condition) ||  $this->checkstrcontaindamage($exist->bumper_rear_condition)) {
                                $images1 =   $this->getInspectedImage('Bumper', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {


                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }










                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }

                        // boonet

                        if ($this->checkstrcontaindamage($exist->boonet_subpart_condition) ||  $this->checkstrcontaindamage($exist->roof_subpart_condition)) {
                                $images1 =   $this->getInspectedImage('Bonnet', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {


                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                        if (
                                $this->checkstrcontaindamage($exist->fender_lhs_condition) ||  $this->checkstrcontaindamage($exist->fender_rhs_condition)
                        ) {
                                $images1 =   $this->getInspectedImage('Fender', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                        if (

                                $this->checkstrcontaindamage($exist->door_lhs_front_condition)  ||
                                $this->checkstrcontaindamage($exist->door_rhs_rear_condition) ||
                                $this->checkstrcontaindamage($exist->door_rhs_front_condition)


                        ) {
                                $images1 =   $this->getInspectedImage('Door', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }



                        if (
                                $this->checkstrcontaindamage($exist->pillar_lhs_a_condition) ||  $this->checkstrcontaindamage($exist->pillar_lhs_b_condition) ||
                                $this->checkstrcontaindamage($exist->pillar_lhs_c_condition) ||
                                $this->checkstrcontaindamage($exist->pillar_rhs_a_condition) ||
                                $this->checkstrcontaindamage($exist->pillar_rhs_b_condition) ||
                                $this->checkstrcontaindamage($exist->pillar_rhs_c_condition)
                        ) {
                                $images1 =   $this->getInspectedImage('pillar', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                        if (
                                $this->checkstrcontaindamage($exist->running_border_rhs_condition) ||  $this->checkstrcontaindamage($exist->running_border_lhs_condition)



                        ) {
                                $images1 =   $this->getInspectedImage('Running Border', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                        if (
                                $this->checkstrcontaindamage($exist->quarter_panel_rhs_condition) ||  $this->checkstrcontaindamage($exist->quarter_panel_lhs_condition)
                        ) {
                                $images1 =   $this->getInspectedImage('Quarter', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                        if (
                                $this->checkstrcontaindamage($exist->dicky_boot_door_condition) ||  $this->checkstrcontaindamage($exist->boot_floor_condition)
                        ) {
                                $images1 =   $this->getInspectedImage('Boot Floor', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                        if (
                                $this->checkstrcontaindamage($exist->dicky_boot_door_condition) ||  $this->checkstrcontaindamage($exist->boot_floor_condition)
                        ) {
                                $images1 =   $this->getInspectedImage('Boot Floor', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                        if ($this->checkstrcontaindamage($exist->apron_condition)) {
                                $images1 =   $this->getInspectedImage('Appron', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }


                        if (
                                $this->checkstrcontaindamage($exist->light_lhs_headlight_condition) ||
                                $this->checkstrcontaindamage($exist->light_lhs_taillight_condition) ||
                                $this->checkstrcontaindamage($exist->light_rhs_headlight_condition) ||
                                $this->checkstrcontaindamage($exist->light_rhs_taillight_condition) ||
                                $this->checkstrcontaindamage($exist->light_lhs_fog_light_condition) ||
                                $this->checkstrcontaindamage($exist->light_rhs_fog_light_condition)
                        ) {
                                $images1 =   $this->getInspectedImage('light', $exist->id);
                                if (!empty($images1)) {
                                        foreach ($images1 as $images) {
                                                if (strpos($images->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $images->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $images->image;
                                                }









                                                array_push($imageaary, ['image' => $url, 'title' => $images->title]);
                                        }
                                }
                        }
                }
                return $imageaary;
        }


        public function checkstrcontaindamage($column)
        {

                return (strpos($column, 'Damaged') !== false)  ? true : false;
        }


        public function getInspectedImage($name, $inspectedId)
        {
                return  DB::table('inspected_images')->where('title', 'like', '%' . $name . '%')->where('inspect_detail_id', $inspectedId)->get();
        }



        public function cjinspection1(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'lead_id' => 'required',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {
                        $fendercondition = ['Dented', 'Faded', 'Ok', 'Repainted', 'Repaired', 'Replaced', 'Scratched', 'Rusted', 'Damage'];
                        $qpcondition = ['Dented', 'Faded', 'Ok', 'Repainted', 'Repaired', 'Replaced', 'Scratched', 'Rusted', 'Damage'];
                        $transmissionArray = ['Abnormal Noise', 'Tappet Noise', 'Timming Noise', 'repaired', 'ok', 'Over Heating'];
                        $batterySArray = ['Good', 'Dead', 'Weak'];
                        $dipstcikArray = ['Broken', 'ok', 'Good'];
                        $oilArray = ['Low', 'Dirty', 'Leakage', 'ok'];
                        $radiatorArray = ['Ok', 'Leakage', 'Over Heating'];
                        $radiatorFanArray = ['Ok', 'Noise', 'Not Working'];
                        $mountingArray = ['Good', 'Excess Vibration'];
                        $engineSoundArray = ['Abnormal Noise', 'No Engine Sound'];
                        $smokeArray = ['Blue Smoke', 'Black Smoke', 'White Smoke', 'No Smoke'];
                        $PermissibleArray = ['Yes', 'No', 'Permissible Blow'];
                        $clutchArray = ['Good', 'spongy', 'Hard', 'Weak'];
                        $GearShiftingArray = ['Hard', 'Normal', 'Gear Not Engaging', 'Jerking', 'Gear Delay'];
                        $common21 = ['Ok', 'Not Ok'];



                        // get the detail  of the inspection 
                        $exist =  DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();

                        $doc = [];
                        $exterior = [];
                        $exteriorfront = [];
                        $exteriorlhs = [];
                        $exteriorrear = [];
                        $exteriorrhs = [];
                        $interior = [];
                        $ovrncondition = ['Broken', 'Mirror Missing', 'Ok', 'Scratched'];
                        $tyrecondition = ['Average', 'Good ', 'Very Good ', 'Damage'];

                        // if exist then get the inspected detail id 
                        // make array docs
                        //        return !empty($exist) ?  self::getimages($exist->id, 'RC Image') : [];


                        $docuementarr = [];


                        $document['icon'] = 'file';
                        $document['title'] = 'Documents  and Main Photos';
                        $document['feilds'] =
                                [
                                        [
                                                "name" => 'Registration and Fitness',
                                                "subfeilds" =>
                                                [



                                                        [

                                                                'placeholder' => 'Manufacturing Date',
                                                                'name' => 'manufacturing_date',
                                                                'type' => 'date',
                                                                'elements' => [],
                                                                'value' => $exist->manufacturing_date ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Registration Date',
                                                                'name' => 'registration_date',
                                                                'type' => 'date',
                                                                'elements' => [],
                                                                'value' => $exist->registration_date ?? '',



                                                        ],
                                                        [
                                                                'placeholder' => 'Kilometer Driven',
                                                                'name' => 'km_driven',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->km_driven ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'RTO',
                                                                'name' => 'rto',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->rto ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Ownership',
                                                                'name' => 'ownership',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        '1st Owner',
                                                                        '2nd Owner',
                                                                        '3rd Owner',
                                                                        '4th Owner',
                                                                        '5th Owner',
                                                                        '6th Owner'

                                                                ],
                                                                'value' => $exist->ownership ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'Registration Number',
                                                                'name' => 'registration_number',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->registration_number ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'Fitness Upto',
                                                                'name' => 'fitness_upto',
                                                                'type' => 'date',
                                                                'elements' => [],
                                                                'value' => $exist->fitness_upto ?? '',
                                                        ],

                                                        [
                                                                'placeholder' => 'CNG/LPG fitment in RC',
                                                                'name' => 'cng_lpg_fitment',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Available',
                                                                        'Not Available'
                                                                ],
                                                                'value' => $exist->cng_lpg_fitment ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Varient',
                                                                'name' => 'varient',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->varient ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RC Availiblity',
                                                                'name' => 'rc_availibility',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Orignal Condition',
                                                                        'Not Ok',
                                                                        'Ok',
                                                                        'Rc Lost',
                                                                        'Duplicate',
                                                                ],
                                                                'value' => $exist->rc_availibility ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RC Image',
                                                                'name' => 'rc_image',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RC Image') : [],
                                                        ],
                                                        [
                                                                'placeholder' => 'Mismatch In RC',
                                                                'name' => 'mismatched_in_rc',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'No Mismatch',
                                                                        'Mismatch',

                                                                ],
                                                                'value' => $exist->mismatched_in_rc ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Insurance Availiblity',
                                                                'name' => 'insaurance_availibility',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Available',
                                                                        'Not Available',


                                                                ],
                                                                'value' => $exist->insaurance_availibility ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Insurance Availiblity Condition',
                                                                'name' => 'insaurance_availibility_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Comprehensive',
                                                                        'Third Party',
                                                                        'Zero Dept',
                                                                        'Expired',

                                                                ],
                                                                'value' => $exist->insaurance_availibility_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Under Hyphothication ',
                                                                'name' => 'hyphothication',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Yes',
                                                                        'No',


                                                                ],
                                                                'value' => $exist->hyphothication ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Loan Status  ',
                                                                'name' => 'loan_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Open',
                                                                        'Closed',


                                                                ],
                                                                'value' => $exist->loan_status ?? '',
                                                        ],

                                                        // [
                                                        //         'placeholder' => 'Road Tax Paid status',
                                                        //         'name' => 'road_tax_status',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'OTT/LTT',
                                                        //                 'Limited',


                                                        //         ],
                                                        //         'value' => $exist->road_tax_status ?? '',
                                                        // ],
                                                        // [
                                                        //         'placeholder' => 'Partipeshi Request',
                                                        //         'name' => 'partipeshi_request',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'Yes(For 100 Days)',
                                                        //                 'Not Required',


                                                        //         ],
                                                        //         'value' => $exist->partipeshi_request ?? '',
                                                        // ],

                                                        [
                                                                'placeholder' => 'Chasis Image',
                                                                'name' => 'chasis',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Chasis') : [],
                                                        ],

                                                        [
                                                                'placeholder' => 'Chasis Number',
                                                                'name' => 'chassis_number',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',
                                                                        'Rusted',
                                                                        'Not Tracesable',



                                                                ],
                                                                'value' => $exist->chassis_number ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Duplicate Key',
                                                                'name' => 'duplicate_key',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'No',
                                                                        'Yes',




                                                                ],
                                                                'value' => $exist->duplicate_key ?? '',
                                                        ],
                                                        // [
                                                        //         'placeholder' => 'Duplicate Key Image',
                                                        //         'name' => 'duplicate_key_image',
                                                        //         'type' => 'file',
                                                        //         'elements' => [],
                                                        //         'value' => !empty($exist) ? self::getimages($exist->id, 'Duplicate Key Image') : [],
                                                        // ],





                                                ]



                                        ],
                                        [
                                                "name" => 'Main Photos',
                                                "subfeilds" =>   [



                                                        [
                                                                'placeholder' => 'Front Main',
                                                                'name' => 'front_main',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Main')  : [],
                                                        ],
                                                        [
                                                                'placeholder' => 'Front  Left ',
                                                                'name' => 'front_left',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Left')  :  [],
                                                        ],

                                                        [
                                                                'placeholder' => 'Rear Main',
                                                                'name' => 'rear_main',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Rear Main')  :  [],
                                                        ],
                                                        [
                                                                'placeholder' => 'Rear Right',
                                                                'name' => 'rear_right',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Rear Right') : [],
                                                        ],









                                                ]
                                        ]

                                ];


                        array_push($docuementarr, $document);








                        // exterior

                        $bumperstatusarray = [
                                'Damaged',
                                'Dented',
                                'Faded',
                                'Ok',
                                'Repainted',
                                'Repaired',
                                'Replaced',
                                'Scratched'
                        ];

                        $bootfloorcondition = [
                                'Damaged',
                                'Dented',
                                'Faded',
                                'Ok',
                                'Repainted',
                                'Rusting',
                                'Repaired',
                                'Replaced',
                                'Scratched'
                        ];
                        $headlightcondition = [
                                'Scratched',
                                'Repainted',
                                'Rusting',
                                'Replaced',
                                'Repaired',
                                'Ok',
                                'NA',
                                'Dented',
                                'Damaged',
                                'Broken',
                        ];
                        $commoinstatus = ['Ok', 'Not Ok'];




                        $windsheildelement  = ['Broken', 'Ok', 'Replaced', 'Scratched', 'Spot'];

                        // $exteriorfront['icon'] = 'car-lifted-pickup';
                        // $exteriorfront['title'] = 'Front';
                        $exteriorfront =
                                [

                                        [
                                                "name" => 'Bumper',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Bumper ',
                                                                'name' => 'bumper_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->bumper_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Bumper Conditon',
                                                                'name' => 'bumper_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $bumperstatusarray,
                                                                'value' => $exist->bumper_front_condition ?? '',




                                                        ],

                                                        [
                                                                'placeholder' => 'Bumber Image',
                                                                'name' => 'front_bumper',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Bumper') :  [],

                                                        ],

                                                        [
                                                                'placeholder' => 'Grill Status ',
                                                                'name' => 'tyre_grill_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->tyre_grill_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Grill Conditon',
                                                                'name' => 'tyre_grill_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $bumperstatusarray,
                                                                'value' => $exist->tyre_grill_condition ?? '',




                                                        ],

                                                        [
                                                                'placeholder' => 'Grill Image',
                                                                'name' => 'grill',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Grill') :  [],

                                                        ],

                                                ],
                                        ],
                                        [

                                                "name" => 'Windshield',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status ',
                                                                'name' => 'windshield_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->windshield_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Windshield Conditon',
                                                                'name' => 'windshield_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $windsheildelement,
                                                                'value' => $exist->windshield_front_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Windshield Image',
                                                                'name' => 'windshield_front',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Windshield Front') :  [],

                                                        ],
                                                ]

                                        ],

                                        [
                                                "name" => 'Bonnet',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Bonnet Subpart ',
                                                                'name' => 'boonet_subpart_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->boonet_subpart_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Bonnet Conditon',
                                                                'name' => 'boonet_subpart_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damage', 'Dented', 'Faded', 'Ok', 'Repainted', 'Repaired', 'Replaced', 'Rusting', 'Scratched'],
                                                                'value' => $exist->boonet_subpart_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Bonnet Image',
                                                                'name' => 'bonet_hood',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Bonet Hood') :  [],

                                                        ]
                                                ]
                                        ],

                                        [
                                                "name" => 'Headlight',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS Headlight Status',
                                                                'name' => 'light_lhs_headlight_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_lhs_headlight_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Headlight Condition',
                                                                'name' => 'light_lhs_headlight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_lhs_headlight_condition ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Headlight Status',
                                                                'name' => 'light_rhs_headlight_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_rhs_headlight_status ?? '',




                                                        ],

                                                        [
                                                                'placeholder' => 'RHS Headlight Condtition',
                                                                'name' => 'light_rhs_headlight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_rhs_headlight_condition ?? '',

                                                        ],

                                                        [
                                                                'placeholder' => 'LHS Fog Light',
                                                                'name' => 'light_lhs_fog_light_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_lhs_fog_light_status ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Fog Light Condition',
                                                                'name' => 'light_lhs_fog_light_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_lhs_fog_light_condition ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Fog Light',
                                                                'name' => 'light_rhs_fog_light_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_rhs_fog_light_status ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Fog Light Condition',
                                                                'name' => 'light_rhs_fog_light_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_rhs_fog_light_condition ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'LHS Headlight Image',
                                                                'name' => 'lhs_headlight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Headlight') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Headlight Image',
                                                                'name' => 'rhs_headlight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Headlight') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Fog Light Image',
                                                                'name' => 'lhs_fog',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Fog') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Fog Light Image',
                                                                'name' => 'rhs_fog',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Fog') :  [],

                                                        ],




                                                ]
                                        ],


                                        // uppercross member

                                        [
                                                "name" => 'Upper Cross Member(Bonnet Patti)',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Upper Cross Member(Bonnet Patti) status',
                                                                'name' => 'upper_cross_member_boonet_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->upper_cross_member_boonet_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'upper_cross_member_boonet_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting', 'Dented'],
                                                                'value' => $exist->upper_cross_member_boonet_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'upper_cross_member',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Upper Cross Member') :  [],

                                                        ],





                                                ]
                                        ],



                                        // lower cross

                                        [
                                                "name" => 'Lower Cross Member',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'lower_cross_member_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->lower_cross_member_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'lower_cross_member_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->lower_cross_member_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'lower_cross_member',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Lower Cross Member') :  [],

                                                        ],





                                                ]
                                        ],
                                        // rADITOOR SUPPORT
                                        [
                                                "name" => 'Radiator Support',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'radiator_support_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->radiator_support_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'radiator_support_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->radiator_support_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'radiator_support',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?  self::getimages($exist->id, 'Radiator Support') :  [],

                                                        ],





                                                ]
                                        ],

                                        // cowl top
                                        [
                                                "name" => 'Cowl Top',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'cowl_top_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->cowl_top_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'cowl_top_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting', 'NA'],
                                                                'value' => $exist->cowl_top_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'cowl_top',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Cowl Top') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'Front show Status',
                                                                'name' => 'front_show_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->front_show_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Front show Condition',
                                                                'name' => 'front_show_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Ok', 'Not Ok', 'NA'],
                                                                'value' => $exist->front_show_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Front Show Image',
                                                                'name' => 'front_show',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Front Show') :  [],

                                                        ],





                                                ]
                                        ],


                                        // Firewall 
                                        [
                                                "name" => 'Firewall',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'firewall_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->firewall_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'firewall_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->cowl_top_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'firewall',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Firewall') :  [],

                                                        ],





                                                ]
                                        ],





                                        // Roof 
                                        [
                                                "name" => 'Roof',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Subpart',
                                                                'name' => 'roof_subpart_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->roof_subpart_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'roof_subpart_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting', 'Dented', 'Scratched', 'Tapeing', 'Wrapping'],
                                                                'value' => $exist->roof_subpart_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'roof',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Roof') :  [],

                                                        ],





                                                ]
                                        ],




                                        // appron

                                        [
                                                "name" => 'Appron',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS  Status',
                                                                'name' => 'lhs_appron_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->lhs_appron_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Condition',
                                                                'name' => 'lhs_appron_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->lhs_appron_condition ?? '',

                                                        ],

                                                        [
                                                                'placeholder' => 'RHS Status',
                                                                'name' => 'rhs_appron_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->rhs_appron_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Condition',
                                                                'name' => 'rhs_appron_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->rhs_appron_condition ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'LHS Image',
                                                                'name' => 'lhs_appron',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Appron') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Image',
                                                                'name' => 'rhs_appron',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Appron') :  [],

                                                        ]





                                                ]
                                        ],

                                        // appron

                                        [
                                                "name" => 'Appron Legs',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS Status',
                                                                'name' => 'lhs_appron_leg_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->lhs_appron_leg_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Condition',
                                                                'name' => 'lhs_appron_leg_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->lhs_appron_leg_condition ?? '',

                                                        ],

                                                        [
                                                                'placeholder' => 'RHS Status',
                                                                'name' => 'rhs_appron_leg_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->rhs_appron_leg_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Condition',
                                                                'name' => 'rhs_appron_leg_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->rhs_appron_leg_condition ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'LHS Image',
                                                                'name' => 'lhs_appron_leg',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Appron Leg') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Image',
                                                                'name' => 'rhs_appron_leg',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Appron Leg') :  [],

                                                        ]





                                                ]
                                        ],



                                        // headlight support 


                                        [
                                                "name" => 'Head Light Support',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'head_light_support_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->head_light_support_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Condition',
                                                                'name' => 'head_light_support_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Repainted', 'Replaced', 'Repaired', 'Rusting'],
                                                                'value' => $exist->head_light_support_condition ?? '',

                                                        ],




                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'headlight_support',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Headlight Support') :  [],

                                                        ],






                                                ]
                                        ],




                                        // wiper

                                        [
                                                "name" => 'Wiper',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Status',
                                                                'name' => 'wiper_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->wiper_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'wiper_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Damaged', 'Ok', 'Replaced', 'Not Working'],
                                                                'value' => $exist->wiper_front_condition ?? '',

                                                        ],







                                                ]
                                        ],


                                        [
                                                "name" => 'LHS Fender',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => ' Status ',
                                                                'name' => 'fender_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->fender_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Conditon',
                                                                'name' => 'fender_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->fender_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_fender',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Fender') :  [],

                                                        ],

                                                ],
                                        ],
                                        [

                                                "name" => 'LHS Front Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Front Status',
                                                                'name' => 'door_lhs_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_lhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Front  Conditon',
                                                                'name' => 'door_lhs_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_lhs_front_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Front Image',
                                                                'name' => 'lhs_front_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?  self::getimages($exist->id, 'LHS Front Door') :  [],


                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'LHS Rear Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Status',
                                                                'name' => 'door_lhs_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_lhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Conditon',
                                                                'name' => 'door_lhs_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_lhs_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_rear_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Rear Door') :  [],

                                                        ],
                                                ]

                                        ],
                                        [

                                                "name" => 'Quarter Panel',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Status',
                                                                'name' => 'quarter_panel_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->quarter_panel_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'quarter_panel_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->quarter_panel_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_quarter_panel',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Quarter Panel') :  [],

                                                        ],
                                                ]

                                        ],





                                        [

                                                "name" => 'LHS Pillars',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'A Status',
                                                                'name' => 'pillar_lhs_a_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_lhs_a_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'A Condition',
                                                                'name' => 'pillar_lhs_a_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_lhs_a_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'A Image',
                                                                'name' => 'lhs_a_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS A Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'B Status',
                                                                'name' => 'pillar_lhs_b_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_lhs_b_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'B Condition',
                                                                'name' => 'pillar_lhs_b_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_lhs_b_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'B Image',
                                                                'name' => 'lhs_b_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS B Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'C Status',
                                                                'name' => 'pillar_lhs_c_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_lhs_c_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'C Condition',
                                                                'name' => 'pillar_lhs_c_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_lhs_c_condition ?? '',




                                                        ],


                                                        [
                                                                'placeholder' => 'C Image',
                                                                'name' => 'lhs_c_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS C Pillar') :  [],

                                                        ]



                                                ]

                                        ],





                                        [

                                                "name" => 'LHS Running Board',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Subpart',
                                                                'name' => 'running_border_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->running_border_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'running_border_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->running_border_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_running_border',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Running Border') :  [],

                                                        ],
                                                ]

                                        ],

                                        [

                                                "name" => 'ORVM - Manual / Electrical',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Subpart',
                                                                'name' => 'orvm_lhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->orvm_lhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'orvm_lhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $ovrncondition,
                                                                'value' => $exist->orvm_lhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'lhs_orvm',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS ORVM') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Tyres',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Front Tyre ie 4 mm',
                                                                'name' => 'tyre_lhs_front_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_lhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Front Tyre Condition',
                                                                'name' => 'tyre_lhs_front_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_lhs_front_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'LHS Front Tyre Image',
                                                                'name' => 'lhs_front_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Front Tyre') :  [],

                                                        ],



                                                        [
                                                                'placeholder' => 'Rear Tyre ie 4 mm',
                                                                'name' => 'tyre_lhs_rear_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_lhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Rear Tyre Condition',
                                                                'name' => 'tyre_lhs_rear_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_lhs_rear_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'LHS Rear Tyre Image',
                                                                'name' => 'lhs_rear_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Rear Tyre') :  [],

                                                        ],
                                                ]

                                        ],





                                        [
                                                "name" => 'Rhs Fender',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Status ',
                                                                'name' => 'fender_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->fender_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'fender_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->fender_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'rhs_fender',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Fender') :  [],

                                                        ],

                                                ],
                                        ],
                                        [

                                                "name" => 'Rhs Front Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Front Subpart',
                                                                'name' => 'door_rhs_front_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_rhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Front Conditon',
                                                                'name' => 'door_rhs_front_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_rhs_front_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Front Image',
                                                                'name' => 'rhs_front_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?  self::getimages($exist->id, 'RHS Front Door') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Rhs Rear Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Subpart',
                                                                'name' => 'door_rhs_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->door_rhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Conditon',
                                                                'name' => 'door_rhs_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $fendercondition,
                                                                'value' => $exist->door_rhs_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Rhs Rear  Door Image',
                                                                'name' => 'rhs_rear_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Rear Door') :  [],

                                                        ],
                                                ]

                                        ],
                                        [

                                                "name" => 'Rhs Quarter Panel',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Status',
                                                                'name' => 'quarter_panel_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->quarter_panel_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Condition',
                                                                'name' => 'quarter_panel_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->quarter_panel_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Image',
                                                                'name' => 'rhs_quarter_panel',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Quarter Panel') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Rhs Pillars',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'A Status',
                                                                'name' => 'pillar_rhs_a_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_rhs_a_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'A Condition',
                                                                'name' => 'pillar_rhs_a_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_rhs_a_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'A Image',
                                                                'name' => 'rhs_a_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS A Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'B Status',
                                                                'name' => 'pillar_rhs_b_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_rhs_b_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'B Condition',
                                                                'name' => 'pillar_rhs_b_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_rhs_b_condition ?? '',




                                                        ],
                                                        [
                                                                'placeholder' => 'B Image',
                                                                'name' => 'rhs_b_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS B Pillar') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'C Status',
                                                                'name' => 'pillar_rhs_c_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->pillar_rhs_c_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'C Condition',
                                                                'name' => 'pillar_rhs_c_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->pillar_rhs_c_condition ?? '',




                                                        ],


                                                        [
                                                                'placeholder' => 'C Image',
                                                                'name' => 'rhs_c_pillar',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS C Pillar') :  [],

                                                        ]



                                                ]

                                        ],





                                        [

                                                "name" => 'Rhs Running Border',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Status',
                                                                'name' => 'running_border_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->running_border_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'running_border_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $qpcondition,
                                                                'value' => $exist->running_border_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'rhs_running_border',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Running Border') :  [],

                                                        ],
                                                ]

                                        ],

                                        [

                                                "name" => 'Rhs ORVM - Manual / Electrical',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => ' Status',
                                                                'name' => 'orvm_rhs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->orvm_rhs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Conditon',
                                                                'name' => 'orvm_rhs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $ovrncondition,
                                                                'value' => $exist->orvm_rhs_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'rhs_orvm',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS ORVM') :  [],

                                                        ],
                                                ]

                                        ],



                                        [

                                                "name" => 'Rhs Tyres',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Front Tyre',
                                                                'name' => 'tyre_rhs_front_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_rhs_front_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Front Tyre Condition',
                                                                'name' => 'tyre_rhs_front_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_rhs_front_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'RHS Front Tyre Image',
                                                                'name' => 'rhs_front_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Front Tyre') :  [],

                                                        ],



                                                        [
                                                                'placeholder' => 'Rear Tyre',
                                                                'name' => 'tyre_rhs_rear_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_rhs_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Rear Tyre Condition',
                                                                'name' => 'tyre_rhs_rear_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_rhs_rear_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'RHS Rear Tyre Image',
                                                                'name' => 'rhs_rear_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Rear Tyre') :  [],

                                                        ],
                                                ]

                                        ],



                                        [
                                                "name" => 'Rear Windshield',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => ' Status ',
                                                                'name' => 'windshield_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->windshield_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Windshield Conditon',
                                                                'name' => 'windshield_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $windsheildelement,
                                                                'value' => $exist->windshield_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Windshield Image',
                                                                'name' => 'windshield_rear',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?  self::getimages($exist->id, 'Windshield Rear') :  [],

                                                        ],

                                                ],
                                        ],

                                        [
                                                "name" => 'Rear Bumper',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Bumper  Status',
                                                                'name' => 'bumper_rear_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->bumper_rear_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Bumper Conditon',
                                                                'name' => 'bumper_rear_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $bumperstatusarray,
                                                                'value' => $exist->bumper_rear_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Bumber Image',
                                                                'name' => 'rear_bumper',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Rear Bumper') :  [],

                                                        ],

                                                ],
                                        ],



                                        [
                                                "name" => 'Boot Floor',
                                                "subfeilds" => [
                                                        // bumper
                                                        [
                                                                'placeholder' => 'Status ',
                                                                'name' => 'boot_floor_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->boot_floor_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Conditon',
                                                                'name' => 'boot_floor_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $bootfloorcondition,
                                                                'value' => $exist->boot_floor_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => ' Image',
                                                                'name' => 'boot_floor',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Boot Floor') :  [],

                                                        ],

                                                ],
                                        ],


                                        [
                                                "name" => 'Rear Tyres ',
                                                "subfeilds" => [
                                                        // bumper


                                                        [
                                                                'placeholder' => 'Spare Tyre  Status',
                                                                'name' => 'tyre_spare_status',
                                                                'type' => 'text',
                                                                'elements' => [],
                                                                'value' => $exist->tyre_spare_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => ' Spare Tyre Condition',
                                                                'name' => 'tyre_spare_condition',
                                                                'type' => 'dropdown',
                                                                'elements' => $tyrecondition,
                                                                'value' => $exist->tyre_spare_condition ?? '',
                                                        ],




                                                        [
                                                                'placeholder' => 'Spare Tyre Image',
                                                                'name' => 'spare_tyre',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Spare Tyre') :  [],

                                                        ],

                                                ],
                                        ],

                                        [
                                                "name" => 'Lights',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'LHS  Taillight  Status',
                                                                'name' => 'light_lhs_taillight_stauts',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_lhs_taillight_stauts ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'LHS Taillight Condition',
                                                                'name' => 'light_lhs_taillight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_lhs_taillight_condition ?? '',

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Taillight Status',
                                                                'name' => 'light_rhs_taillight_stauts',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->light_rhs_taillight_stauts ?? '',




                                                        ],

                                                        [
                                                                'placeholder' => 'RHS Taillight Condtition',
                                                                'name' => 'light_rhs_taillight_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->light_rhs_taillight_condition ?? '',

                                                        ],


                                                        [
                                                                'placeholder' => 'LHS  Taillight Light Image',
                                                                'name' => 'lhs_tailight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'LHS Tailight') :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'RHS Taillight Light Image',
                                                                'name' => 'rhs_tailight',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'RHS Tailight') :  [],

                                                        ],




                                                ]
                                        ],
                                        [
                                                "name" => 'Dicky Door / Boot Door',
                                                "subfeilds" => [
                                                        [
                                                                'placeholder' => 'Dicky Door / Boot Door',
                                                                'name' => 'dicky_boot_door_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $commoinstatus,
                                                                'value' => $exist->dicky_boot_door_status ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Dicky Door  Condtition',
                                                                'name' => 'dicky_boot_door_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $headlightcondition,
                                                                'value' => $exist->dicky_boot_door_condition ?? '',

                                                        ],



                                                        [
                                                                'placeholder' => 'Dicky Door Image',
                                                                'name' => 'dicky_door',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?  self::getimages($exist->id, 'Dicky Door') :  [],

                                                        ],




                                                ]
                                        ],




                                ];
                        array_push($exterior, $exteriorfront);

                        // interior

                        $interiroelectricals = [];

                        // $interiroelectricals['icon'] = 'car-child-seat';
                        // $interiroelectricals['title'] = 'Interior';
                        $interiroelectricals =
                                [
                                        [
                                                "name" => 'Interior  + Electrical',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'No. Of Power Windows',
                                                                'name' => 'electrical_interior_no_power_window_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['2', '4', 'N/A'],
                                                                'value' => $exist->electrical_interior_no_power_window_status ?? '',


                                                        ],

                                                        [

                                                                'placeholder' => 'Front Right Power Window ',
                                                                'name' => 'electrical_interior_no_power_window_front_right',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Not Available', 'Not Working', 'Switch Broken', 'Working'],
                                                                'value' => $exist->electrical_interior_no_power_window_status ?? '',


                                                        ],
                                                        [

                                                                'placeholder' => 'Front Left Power Window ',
                                                                'name' => 'electrical_interior_no_power_window_front_left',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Not Available', 'Not Working', 'Switch Broken', 'Working'],
                                                                'value' => $exist->electrical_interior_no_power_window_status ?? '',


                                                        ],
                                                        [

                                                                'placeholder' => 'Rear Right Power Window ',
                                                                'name' => 'electrical_interior_no_power_window_rear_right',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Not Available', 'Not Working', 'Switch Broken', 'Working'],
                                                                'value' => $exist->electrical_interior_no_power_window_status ?? '',


                                                        ],
                                                        [

                                                                'placeholder' => 'Rear Left Power Window ',
                                                                'name' => 'electrical_interior_no_power_window_rear_left',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Not Available', 'Not Working', 'Switch Broken', 'Working'],
                                                                'value' => $exist->electrical_interior_no_power_window_status ?? '',


                                                        ],









                                                        // [
                                                        //         'placeholder' => 'No. Of Power Windows Condition',
                                                        //         'name' => 'electrical_interior_no_power_window_condition',
                                                        //         'type' => 'multipleselect',
                                                        //         'elements' => ['Not Available', 'Not Working', 'Switch Broken', 'Working'],
                                                        //         'value' => $exist->electrical_interior_no_power_window_condition ?? '',



                                                        // ],


                                                        // [
                                                        //         'placeholder' => 'Electrical',
                                                        //         'name' => 'electrical_interior_electrical_status',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'Ok',
                                                        //                 'Not Ok',


                                                        //         ],
                                                        //         'value' => $exist->electrical_interior_electrical_status ?? '',

                                                        // ],

                                                        // [
                                                        //         'placeholder' => 'Electrical Condition',
                                                        //         'name' => 'electrical_interior_electrical_condition',
                                                        //         'type' => 'dropdown',
                                                        //         'elements' => [
                                                        //                 'Ok',
                                                        //                 'Damage',


                                                        //         ],
                                                        //         'value' => $exist->electrical_interior_electrical_condition ?? '',

                                                        // ],

                                                        [
                                                                'placeholder' => 'Interior Dashboard ',
                                                                'name' => 'electrical_interior_interior_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_interior_status ?? '',
                                                        ],

                                                        [
                                                                'placeholder' => 'Interior Dashboard  Conditon',
                                                                'name' => 'electrical_interior_interior_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Ok', 'Broken', 'Scratched', 'Faded'],
                                                                'value' => $exist->electrical_interior_interior_condition ?? '',




                                                        ],



                                                        [
                                                                'placeholder' => 'Airbag Feature  ',
                                                                'name' => 'electrical_interior_airbags_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_airbags_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Airbag Feature  Condition ',
                                                                'name' => 'electrical_interior_airbags_feature_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Availale', 'Not Availale', 'Working', 'Not Working'],
                                                                'value' => $exist->electrical_interior_airbags_feature_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Music System',
                                                                'name' => 'electrical_interior_music_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_music_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Music System Condition ',
                                                                'name' => 'electrical_interior_music_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Availale', 'Not Availale', 'Working', 'Not Working'],
                                                                'value' => $exist->electrical_interior_music_condition ?? '',
                                                        ],





                                                        [
                                                                'placeholder' => 'Leather Seat',
                                                                'name' => 'electrical_interior_leather_seat_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_leather_seat_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Leather Seat Condition ',
                                                                'name' => 'electrical_interior_leather_seat_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['NA', 'Torn', 'Ok'],
                                                                'value' => $exist->electrical_interior_leather_seat_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Fabric Seat',
                                                                'name' => 'electrical_interior_fabric_seat_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_fabric_seat_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Fabric Seat Condition ',
                                                                'name' => 'electrical_interior_fabric_seat_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['NA', 'Torn', 'Ok'],
                                                                'value' => $exist->electrical_interior_fabric_seat_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Sunroof',
                                                                'name' => 'electrical_interior_sunroof_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_sunroof_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Sunroof Condition ',
                                                                'name' => 'electrical_interior_sunroof_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Not Available', 'Available', 'Working', 'Not Working', 'Noise', 'Damage'],
                                                                'value' => $exist->electrical_interior_sunroof_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Steering Mounted Audio Control',
                                                                'name' => 'electrical_interior_steering_mounted_audio_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_steering_mounted_audio_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Steering Mounted Audio Control Condition ',
                                                                'name' => 'electrical_interior_steering_mounted_audio_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Broken', 'OK', 'Working', 'Not Working', 'NA'],
                                                                'value' => $exist->electrical_interior_steering_mounted_audio_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'ABS',
                                                                'name' => 'electrical_interior_abs_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_abs_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'ABS Condition ',
                                                                'name' => 'electrical_interior_abs_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['ABS Light On', 'ABS Light Off', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_abs_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Rear Defogger',
                                                                'name' => 'electrical_interior_rear_deforgger_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_rear_deforgger_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Rear Defogger Condition ',
                                                                'name' => 'electrical_interior_rear_deforgger_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Working', 'Not Working', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_rear_deforgger_condition ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Reverse Camera',
                                                                'name' => 'electrical_interior_reverse_camera_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_reverse_camera_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Reverse Camera Condition ',
                                                                'name' => 'electrical_interior_reverse_camera_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Working', 'Not Working', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_reverse_camera_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Parking Sensor ',
                                                                'name' => 'electrical_interior_parking_sensor_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->electrical_interior_parking_sensor_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Parking Sensor Condition ',
                                                                'name' => 'electrical_interior_parking_sensor_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Working', 'Not Working', 'Available', 'Not Available'],
                                                                'value' => $exist->electrical_interior_parking_sensor_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'TPMS ',
                                                                'name' => 'tpms_light',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'NA',
                                                                        'Light Glowing',


                                                                ],
                                                                'value' => $exist->tpms_light ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Odometer',
                                                                'name' => 'odometer',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Odometer')  :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'Interior From Back Seat ',
                                                                'name' => 'interior_back_seat',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Interior Back Seat')  :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'Interior From  Right ',
                                                                'name' => 'interior_from_right',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Interior From Right')  :  [],

                                                        ],
                                                        [
                                                                'placeholder' => 'Interior From Rear Right ',
                                                                'name' => 'interior_from_rear_right',
                                                                'type' => 'file',
                                                                'elements' => [],
                                                                'value' => !empty($exist) ?   self::getimages($exist->id, 'Interior From Rear Right')  :  [],

                                                        ],



                                                        [
                                                                'placeholder' => 'AC Cooling',
                                                                'name' => 'air_coditioning_ac_cooling_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->air_coditioning_ac_cooling_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'AC Cooling Condition ',
                                                                'name' => 'air_coditioning_ac_cooling_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Ac fan Noise', 'Blower noise', 'Compressor Noise', 'Effective', 'Not Effective'],
                                                                'value' => $exist->air_coditioning_ac_cooling_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Heater Status',
                                                                'name' => 'air_coditioning_heater_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->air_coditioning_heater_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'AC Heater Condition ',
                                                                'name' => 'air_coditioning_heater_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Effective', 'Not Effective'],
                                                                'value' => $exist->air_coditioning_heater_condition ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Climate Control AC  ',
                                                                'name' => 'air_coditioning_climate_control_ac_status',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Ok',
                                                                        'Not Ok',


                                                                ],
                                                                'value' => $exist->air_coditioning_climate_control_ac_status ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Climate Control AC  Condition ',
                                                                'name' => 'air_coditioning_climate_control_ac_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Available', 'Not Available'],
                                                                'value' => $exist->air_coditioning_climate_control_ac_condition ?? '',
                                                        ],


                                                ],





                                        ],
                                        [
                                                "name" => 'Steering/Suspension + Brakes',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'Steering',
                                                                'name' => 'steering_suspension_brakes_steering_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->steering_suspension_brakes_steering_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Steering Condition',
                                                                'name' => 'steering_suspension_brakes_steering_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Good', 'Hard', 'Noise'],
                                                                'value' => $exist->steering_suspension_brakes_steering_condition ?? '',



                                                        ],

                                                        [

                                                                'placeholder' => 'Suspension ',
                                                                'name' => 'steering_suspension_brakes_suspension_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->steering_suspension_brakes_suspension_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Suspension Condition',
                                                                'name' => 'steering_suspension_brakes_suspension_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Abnormal Noise', 'Good'],
                                                                'value' => $exist->steering_suspension_brakes_suspension_condition ?? '',



                                                        ],
                                                        [

                                                                'placeholder' => 'Brake ',
                                                                'name' => 'steering_suspension_brakes_braks_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->steering_suspension_brakes_braks_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Brake Condition',
                                                                'name' => 'steering_suspension_brakes_braks_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Effective', 'Not Effective', 'Noise'],
                                                                'value' => $exist->steering_suspension_brakes_braks_condition ?? '',



                                                        ],

                                                ]
                                        ]
                                ];




                        $enginwhole = [];


                        // $enginarr['icon'] = 'file';
                        // $enginarr['title'] = 'Engine';
                        $enginarr =
                                [
                                        [
                                                "name" => 'Engine + Transmission',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'Engine Status',
                                                                'name' => 'electrical_transmission_engine_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Condition',
                                                                'name' => 'electrical_transmission_engine_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $transmissionArray,
                                                                'value' => $exist->electrical_transmission_engine_condition ?? '',



                                                        ],
                                                        [

                                                                'placeholder' => 'Battery Status',
                                                                'name' => 'electrical_transmission_batter_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_batter_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Battery Condition',
                                                                'name' => 'electrical_transmission_batter_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $batterySArray,
                                                                'value' => $exist->electrical_transmission_batter_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Engine Oil Level Dipstik Status',
                                                                'name' => 'electrical_transmission_engine_oil_level_dipstik_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_oil_level_dipstik_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Oil Level Dipstik  Condition',
                                                                'name' => 'electrical_transmission_engine_oil_level_dipstik_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $dipstcikArray,
                                                                'value' => $exist->electrical_transmission_engine_oil_level_dipstik_condition ?? '',



                                                        ],



                                                        [

                                                                'placeholder' => 'Engine Oil Status',
                                                                'name' => 'electrical_transmission_engine_oil_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_oil_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Oil   Condition',
                                                                'name' => 'electrical_transmission_engine_oil_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $oilArray,
                                                                'value' => $exist->electrical_transmission_engine_oil_condition ?? '',



                                                        ],



                                                        [

                                                                'placeholder' => 'Coolant Status',
                                                                'name' => 'electrical_transmission_coolant_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_coolant_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Coolant Condition',
                                                                'name' => 'electrical_transmission_coolant_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $oilArray,
                                                                'value' => $exist->electrical_transmission_coolant_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Radiator Status',
                                                                'name' => 'raditor_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->raditor_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Radiator Condition',
                                                                'name' => 'raditor_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $radiatorArray,
                                                                'value' => $exist->raditor_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Radiator Fan',
                                                                'name' => 'raditor_fan_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->raditor_fan_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Radiator Fan Condition',
                                                                'name' => 'raditor_fan_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $radiatorFanArray,
                                                                'value' => $exist->raditor_fan_condition ?? '',



                                                        ],





                                                        [

                                                                'placeholder' => 'Engine Mounting Status',
                                                                'name' => 'electrical_transmission_engine_mounting_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_mounting_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Mounting Condition',
                                                                'name' => 'electrical_transmission_engine_mounting_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $mountingArray,
                                                                'value' => $exist->electrical_transmission_engine_mounting_condition ?? '',



                                                        ],



                                                        [

                                                                'placeholder' => 'Engine Sound Status',
                                                                'name' => 'electrical_transmission_engine_sound_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_sound_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Sound Condition',
                                                                'name' => 'electrical_transmission_engine_sound_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $engineSoundArray,
                                                                'value' => $exist->electrical_transmission_engine_sound_condition ?? '',



                                                        ],





                                                        [

                                                                'placeholder' => 'Exhaust Smoke Status',
                                                                'name' => 'electrical_transmission_exhaust_smoke_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_exhaust_smoke_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Exhaust Smoke Condition',
                                                                'name' => 'electrical_transmission_exhaust_smoke_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $smokeArray,
                                                                'value' => $exist->electrical_transmission_exhaust_smoke_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Engine Permissible Blow by (Back Compression) Status',
                                                                'name' => 'electrical_transmission_engine_permissible_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_engine_permissible_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Permissible Blow by (Back Compression) Condition',
                                                                'name' => 'electrical_transmission_engine_permissible_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $PermissibleArray,
                                                                'value' => $exist->electrical_transmission_engine_permissible_condition ?? '',



                                                        ],
                                                        [

                                                                'placeholder' => 'Clutch Status',
                                                                'name' => 'electrical_transmission_clutch_status',
                                                                'type' => 'dropdown',
                                                                'elements' => $common21,
                                                                'value' => $exist->electrical_transmission_clutch_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Clutch Condition',
                                                                'name' => 'electrical_transmission_clutch_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $clutchArray,
                                                                'value' => $exist->electrical_transmission_clutch_condition ?? '',



                                                        ],




                                                        [

                                                                'placeholder' => 'Gear Shifting  Status',
                                                                'name' => 'electrical_transmission_gear_shifting_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Manual', 'Automatic'],
                                                                'value' => $exist->electrical_transmission_gear_shifting_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Gear Shifting Condition',
                                                                'name' => 'electrical_transmission_gear_shifting_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => $GearShiftingArray,
                                                                'value' => $exist->electrical_transmission_gear_shifting_condition ?? '',



                                                        ],

                                                        [

                                                                'placeholder' => 'Catalytic Conveter  Status',
                                                                'name' => 'catholic_converter_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->catholic_converter_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Catalytic Conveter Condition',
                                                                'name' => 'catholic_converter_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Ok', 'Damage', 'noice'],
                                                                'value' => $exist->catholic_converter_condition ?? '',



                                                        ],
                                                        [

                                                                'placeholder' => 'Engine Silencer  Status',
                                                                'name' => 'engine_silencer_status',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Ok', 'Not Ok'],
                                                                'value' => $exist->engine_silencer_status ?? '',


                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Silencer Condition',
                                                                'name' => 'engine_silencer_condition',
                                                                'type' => 'multipleselect',
                                                                'elements' => ['Ok', 'Damage', 'noice', 'rusted'],
                                                                'value' => $exist->engine_silencer_condition ?? '',



                                                        ],
                                                        [
                                                                'placeholder' => 'Structural damage',
                                                                'name' => 'structural_damage',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Structural damage',
                                                                        'No Structural damage',


                                                                ],
                                                                'value' => $exist->structural_damage ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Car Type',
                                                                'name' => 'car_type',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        'Normal',
                                                                        'Scrap',


                                                                ],
                                                                'value' => $exist->car_type ?? '',
                                                        ],
                                                        [
                                                                'placeholder' => 'Engine Rating',
                                                                'name' => 'engine_rating',
                                                                'type' => 'dropdown',
                                                                'elements' => [
                                                                        '1',
                                                                        '1.5',
                                                                        '2',
                                                                        '2.5',
                                                                        '3',
                                                                        '3.5',
                                                                        '4',
                                                                        '4.5',
                                                                        '5',


                                                                ],
                                                                'value' => $exist->engine_rating ?? '',
                                                        ],


                                                        [
                                                                'placeholder' => 'Final Comment about engine section',
                                                                'name' => 'engine_comments',
                                                                'type' => 'textarea',
                                                                'elements' => [],
                                                                'value' => $exist->engine_comments ?? '',



                                                        ],


                                                ],





                                        ],

                                        [
                                                "name" => 'Engine Video',
                                                "subfeilds" =>
                                                [

                                                        [

                                                                'placeholder' => 'Engine Video',
                                                                'name' => 'engine_video',
                                                                'type' => 'video',
                                                                'elements' => [],
                                                                'value' =>  !empty($exist) ?   self::getimages($exist->id, 'Engine Video')  :  [],


                                                        ],
                                                ]
                                        ]
                                ];


                        array_push($interior, $interiroelectricals);
                        array_push($enginwhole, $enginarr);

                        $finalcommit = [];

                        $oneorzero = '';

                        if (!empty($exist)) {
                                if ($exist->final_submission == 1) {
                                        $oneorzero = 'Yes';
                                }
                                if ($exist->final_submission == 0) {
                                        $oneorzero = 'No';
                                }
                        }




                        // $finalarr['icon'] = 'file';
                        // $finalarr['title'] = 'Final Commitment';
                        $finalarr =


                                [
                                        [
                                                "name" => 'Final Comment About if any ?',
                                                "subfeilds" =>
                                                [
                                                        [

                                                                'placeholder' => 'Final Comment Abou this car  ',
                                                                'name' => 'final_comment',
                                                                'type' => 'textarea',
                                                                'elements' => [],
                                                                'value' => $exist->final_comment ?? '',
                                                        ],



                                                ]




                                        ],
                                        [
                                                "name" => 'Final Submission',
                                                "subfeilds" =>
                                                [

                                                        [

                                                                'placeholder' => 'Are you sure do you want to submit this report ',
                                                                'name' => 'final_submission',
                                                                'type' => 'dropdown',
                                                                'elements' => ['Yes', 'No'],

                                                                'value' => $oneorzero,



                                                        ]
                                                ]





                                        ]


                                ];


                        array_push($finalcommit, $finalarr);


                        array_push($doc, ['documents' => $docuementarr, 'exterior' => $exterior, 'interior' => $interior, 'engine' => $enginwhole, 'final' => $finalcommit]);


                        if ($request->type == 'document') {
                                return response(['code' => 200, 'data' => $document['feilds']]);
                        }

                        if ($request->type == 'exterior') {
                                return response(['code' => 200, 'data' => $exteriorfront]);
                        }
                        if ($request->type == 'interior') {
                                return response(['code' => 200, 'data' => $interiroelectricals]);
                        }
                        if ($request->type == 'engine') {
                                return response(['code' => 200, 'data' => $enginarr]);
                        }
                        if ($request->type == 'final') {
                                return response(['code' => 200, 'data' => $finalarr]);
                        }


                        return response(['code' => 200, 'data' => $doc]);
                }
        }

        public function customerdocumensts(Request $request)
        {
                // Validate the uploaded files
                $leads = DB::table('leads')->where('unique_id', 'UNC-' . $request->unc)->first();

                if ($request->has('unc') && $request->hasFile('adharcard') && $request->hasFile('pancard') && $request->hasFile('cancelCheque')) {
                        // Check if UNC exists
                        $check = DB::table('leads')->where('unique_id', 'UNC-' . $request->unc)->first();
                        if (!empty($check)) {

                                $exist = DB::table('vehiclechallan')->where('lead_id', $leads->id)->first();

                                if ($exist) {

                                        // check if the adharcard and pancard alread filled
                                        if ($exist->adharcard != null && $exist->pancard != null   &&  $exist->cancel_checque != null) {

                                                return response()->json(['code' => 400, 'message' => 'You have already submitted the details']);
                                        } else {
                                                $contentTypeforadhar = $request->adharcard->getMimeType();
                                                $contentTypeforpancard = $request->pancard->getMimeType();
                                                $contentTypeforcancelCheque = $request->cancelCheque->getMimeType();

                                                // Generate unique filenames
                                                $adharimageName = time() . '1.' . $request->adharcard->extension();
                                                $pancardimageName = time() . '2.' . $request->pancard->extension();
                                                $cancelChequeimageName = time() . '3.' . $request->cancelCheque->extension();

                                                // Store files in S3 bucket
                                                $adharpath = $request->adharcard->storeAs('docs', $adharimageName, 's3', ['ContentType' => $contentTypeforadhar]);
                                                $pancardpath = $request->pancard->storeAs('docs', $pancardimageName, 's3', ['ContentType' => $contentTypeforpancard]);
                                                $cancelChequepath = $request->cancelCheque->storeAs('docs', $cancelChequeimageName, 's3', ['ContentType' => $contentTypeforcancelCheque]);

                                                // Get URLs
                                                $data['adharcard'] = $ur1 = Storage::disk('s3')->url($adharpath);
                                                $data['pancard'] = $ur2 = Storage::disk('s3')->url($pancardpath);
                                                $data['cancel_checque'] = $ur3 = Storage::disk('s3')->url($cancelChequepath);

                                                if ($ur1 && $ur2 && $ur3) {
                                                        // Get the lead id
                                                        $leads = DB::table('leads')->where('unique_id', 'UNC-' . $request->unc)->first();
                                                        $data['lead_id'] = $leads->id;

                                                        // Check insert or update
                                                        $exist = DB::table('vehiclechallan')->where('lead_id', $leads->id)->first();
                                                        if ($exist) {

                                                                // check if the adharcard and pancard alread filled
                                                                if ($exist->adharcard != null && $exist->pancard != null   &&  $exist->cancel_checque != null) {

                                                                        return response()->json(['code' => 400, 'message' => 'You have already submitted the details']);
                                                                } else {
                                                                        $update = DB::table('vehiclechallan')->where('lead_id', $leads->id)->update($data);
                                                                }
                                                        } else {
                                                                $update = DB::table('vehiclechallan')->insert($data);
                                                        }

                                                        if ($update) {
                                                                return response()->json(['code' => 200, 'message' => "Successfully uploaded. Thank you."]);
                                                        } else {
                                                                return response()->json(['code' => 400, 'message' => 'Something went wrong!']);
                                                        }
                                                }
                                        }
                                } else {
                                        return response()->json(['code' => 400, 'message' => 'Something went wrong!']);
                                }
                        } else {
                                return response()->json(['code' => 400, 'message' => 'Something went wrong!']);
                        }
                } else {
                        return response()->json(['code' => 400, 'message' => 'Required files or parameters are missing.']);
                }
        }


        public function customerdocumensts2(Request $request)
        {
                if ($request->id == '') {
                        return response()->json(['code' => 400, 'message' => 'Please pass Lead id id']);
                } else {

                        // Validate the uploaded files
                        $leads = DB::table('leads')->where('id', $request->id)->first();

                        if ($request->has('unc') && $request->hasFile('adharcard') && $request->hasFile('pancard') && $request->hasFile('cancelCheque')) {
                                // Check if UNC exists
                                $check = DB::table('leads')->where('unique_id', 'UNC-' . $request->unc)->first();
                                if (!empty($check)) {

                                        $exist = DB::table('vehiclechallan')->where('lead_id', $leads->id)->first();

                                        if ($exist) {

                                                // check if the adharcard and pancard alread filled
                                                if ($exist->adharcard != null && $exist->pancard != null   &&  $exist->cancel_checque != null) {

                                                        return response()->json(['code' => 400, 'message' => 'You have already submitted the details']);
                                                } else {
                                                        $contentTypeforadhar = $request->adharcard->getMimeType();
                                                        $contentTypeforpancard = $request->pancard->getMimeType();
                                                        $contentTypeforcancelCheque = $request->cancelCheque->getMimeType();

                                                        // Generate unique filenames
                                                        $adharimageName = time() . '1.' . $request->adharcard->extension();
                                                        $pancardimageName = time() . '2.' . $request->pancard->extension();
                                                        $cancelChequeimageName = time() . '3.' . $request->cancelCheque->extension();

                                                        // Store files in S3 bucket
                                                        $adharpath = $request->adharcard->storeAs('docs', $adharimageName, 's3', ['ContentType' => $contentTypeforadhar]);
                                                        $pancardpath = $request->pancard->storeAs('docs', $pancardimageName, 's3', ['ContentType' => $contentTypeforpancard]);
                                                        $cancelChequepath = $request->cancelCheque->storeAs('docs', $cancelChequeimageName, 's3', ['ContentType' => $contentTypeforcancelCheque]);

                                                        // Get URLs
                                                        $data['adharcard'] = $ur1 = Storage::disk('s3')->url($adharpath);
                                                        $data['pancard'] = $ur2 = Storage::disk('s3')->url($pancardpath);
                                                        $data['cancel_checque'] = $ur3 = Storage::disk('s3')->url($cancelChequepath);

                                                        if ($ur1 && $ur2 && $ur3) {
                                                                // Get the lead id
                                                                $leads = DB::table('leads')->where('unique_id', 'UNC-' . $request->unc)->first();
                                                                $data['lead_id'] = $leads->id;

                                                                // Check insert or update
                                                                $exist = DB::table('vehiclechallan')->where('lead_id', $leads->id)->first();
                                                                if ($exist) {

                                                                        // check if the adharcard and pancard alread filled
                                                                        if ($exist->adharcard != null && $exist->pancard != null   &&  $exist->cancel_checque != null) {

                                                                                return response()->json(['code' => 400, 'message' => 'You have already submitted the details']);
                                                                        } else {
                                                                                $update = DB::table('vehiclechallan')->where('lead_id', $leads->id)->update($data);
                                                                        }
                                                                } else {
                                                                        $update = DB::table('vehiclechallan')->insert($data);
                                                                }

                                                                if ($update) {
                                                                        return response()->json(['code' => 200, 'message' => "Successfully uploaded. Thank you."]);
                                                                } else {
                                                                        return response()->json(['code' => 400, 'message' => 'Something went wrong!']);
                                                                }
                                                        }
                                                }
                                        } else {
                                                return response()->json(['code' => 400, 'message' => 'Something went wrong!']);
                                        }
                                } else {
                                        return response()->json(['code' => 400, 'message' => 'Something went wrong!']);
                                }
                        } else {
                                return response()->json(['code' => 400, 'message' => 'Required files or parameters are missing.']);
                        }
                }
        }


        public function  getnumberofdrm(Request $request)
        {
                if ($request->delear_id == '') {
                        return response()->json(['code' => 400, 'message' => 'Please pass dealer id']);
                }
                //get thge loggedIn User info 
                $getdeaelid =  DB::table('delears')->where('id', $request->delear_id)->first();

                // get the assigndeler name 
                $assigndealer = DB::table('assigndelear')->where('delear_id', $request->delear_id)->first();
                if (!empty($assigndealer)) {
                        $usernme  = DB::table('users')->where('id', $assigndealer->assigned_id)->first();
                        return response()->json(['code' => 200, 'phone' => $usernme->phone ?? '9911771977', 'loggednnumber' => $getdeaelid->contact ?? '']);
                } else {
                        return response()->json(['code' => 200, 'phone' => '9911771977', 'loggednnumber' => $getdeaelid->contact ?? '']);
                }
        }


        // public function   testnotifcation(){

        // }


        public function testfcm(Request $request)
        {

                $serviceAccount = json_decode(file_get_contents(public_path('sample/unificar.json')), true);

                $auction = DB::table('auctions')->orderby('id', 'desc')->first();
                $inspect = DB::table('inspect_details')->where('lead_id', $request->post('lead_id'))->first();
                $inspect_image = DB::table('inspected_images')->where('inspect_detail_id', $inspect->id)->where('title', 'Front Main')->first();

                // $setauction = Auction::where('lead_id', $request->post('lead_id'))->update(['start_date' => $request->post('start_date'), 'start_time' => $request->post('start_time'), 'end_time' => $request->post('end_time'), 'step_price' => $request->post('step_price'), 'updated_at' => now()]);
                if (!empty($inspect_image)) {
                        $image = 'https://crm.unificars.com/uploads/inpectedImages/' . $inspect_image->image;
                } else {
                        $image = "https://crm.unificars.com/admin/images/Taca-logo.png";
                }
                // $cars = DB::table('leads')->where('id', $request->lead_id)->get();


                // get the delear detal 
                $gettoken  =  DB::table('delears')->where('id', 566)->where('token', '!=', '')->select(['id', 'token', 'contact'])->get();
                $tokenarray = [];
                $accessToken = $this->getAccessToken($serviceAccount);
                if (!$accessToken) {
                        return response()->json(['error' => 'Unable to generate access token'], 500);
                }



                // Prepare the notification data
                $msg = [
                        'body' => 'New Auction Live-ID' . $auction->id,
                        'title' => 'Auction is now live!',
                        'style' => 'picture',
                        'image' => $image,
                        'auction_id' => $auction->id,
                        'sound' => "notificationsound.wav"
                ];

                foreach ($gettoken as $tokenlist) {
                        $notificationData = [
                                'message' => [
                                        // 'token' => $tokenlist->token,
                                        'token' => 'cKfyORpJl0vtkWfiVv3QH_:APA91bGvG39kWdsyv-ZINfHlHhi76B53pg1SAR5-UE_ylMi8M1n5ZnRpgc-oGXi9hKee0DIZxB4103XfwHMJ0youQSlvTPhVqjhsyMJD73nFhpFpQM1-OXc',
                                        'notification' => [
                                                'title' => $msg['title'],
                                                'body' => $msg['body'],
                                                'image' => $msg['image']
                                        ],
                                        'data' => [
                                                'auction_id' => $auction->id
                                        ]
                                ]
                        ];

                        return  $this->sendFCMNotification($accessToken, $notificationData);
                }

                return response()->json(['message' => 'Notification sent successfully!']);


                // $msg = array(
                //         'body' => 2010,
                //         'title' => "New Auction Live-ID" . $auction->id,
                //         'style' => 'picture',
                //         'image' => $image,
                //         'auction_id' => 2010,
                //         // 'click_action' => "auction_detail",
                //         // 'vibrate' => 1,
                //         'sound' => "notificationsound.wav"
                // );
                // foreach ($gettoken  as $tokenlist) {

                //         $tokenarray = array(
                //                 'to' => $tokenlist->token,
                //                 'notification' => $msg,
                //                 'data' => array(
                //                         'auction_id' => $auction->id // Include auction ID in data payload
                //                 )
                //         );


                //         $curl = curl_init();


                //         curl_setopt_array($curl, array(
                //                 CURLOPT_URL => 'https://fcm.googleapis.com/v1/projects/unificars-48c29/messages:send',
                //                 CURLOPT_RETURNTRANSFER => true,
                //                 CURLOPT_ENCODING => '',
                //                 CURLOPT_MAXREDIRS => 10,
                //                 CURLOPT_TIMEOUT => 0,
                //                 CURLOPT_FOLLOWLOCATION => true,
                //                 CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                //                 CURLOPT_CUSTOMREQUEST => 'POST',
                //                 CURLOPT_POSTFIELDS => json_encode($tokenarray),


                //                 CURLOPT_HTTPHEADER => array(
                //                         'Content-Type: application/json',
                //                         'Authorization: Bearer AIzaSyCC0l7P_TBqWao3DaP5IVW6DSwlCHDoTP8'
                //                 ),
                //         ));

                //         return   $response = curl_exec($curl);

                //         return curl_close($curl);







                // $data_string=  $this->thatcreateWati( $auction->id ,$cars , $inspect);



                // $savedata['title'] = "New Auction Added";
                // $savedata['description'] = "Auction ID - " . $auction->auction_id . " is going to be live now";
                // $savedata['dealer_id'] = "all";
                // $savedata['click_action'] = "auction_detail";
                // $savedata['extra_id'] = $auction->id;

                // DB::table('auction_notification')->insert($savedata);
                // if ($setauction) {
                //     return response()->json(['code' => '200', 'message' => 'Auction set successfully']);
                // } else {
                //     return response()->json(['code' => '400', 'message' => 'Something went wrong']);
                // }

        }

        private function sendFCMNotification($accessToken, $notificationData)
        {
                $fcmUrl = 'https://fcm.googleapis.com/v1/projects/unifi-26afb/messages:send'; // Replace with your project ID

                // Initialize cURL session
                $ch = curl_init();

                // Set cURL options
                curl_setopt($ch, CURLOPT_URL, $fcmUrl);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Authorization: Bearer ' . $accessToken,
                        'Content-Type: application/json', // Ensure JSON is the content type
                ]);

                // Ensure all values in the data array are strings
                if (isset($notificationData['message']['data'])) {
                        $notificationData['message']['data'] = array_map('strval', $notificationData['message']['data']); // Convert values to strings
                }

                // Use json_encode for the payload
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($notificationData)); // Correctly encode the notification data

                // Execute the request
                $response = curl_exec($ch);

                // Check for cURL errors
                if ($response === false) {
                        $errorMessage = curl_error($ch);
                        curl_close($ch);
                        throw new \Exception("cURL error: $errorMessage");
                }

                // Close cURL session
                curl_close($ch);

                // Decode the JSON response
                return   $responseData = json_decode($response, true);

                // Check for success
                if (isset($responseData['error'])) {
                        throw new \Exception("FCM Error: " . $responseData['error']['message']);
                }

                return $responseData; // Return the response data
        }



        private function getAccessToken($serviceAccount)
        {
                // Encode JWT header
                $jwtHeader = base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
                $now = time();

                // Prepare JWT payload
                $jwtPayload = base64_encode(json_encode([
                        'iss' => $serviceAccount['client_email'],  // Access client_email directly from the array
                        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
                        'aud' => 'https://oauth2.googleapis.com/token',
                        'iat' => $now,
                        'exp' => $now + 3600
                ]));

                // Get the private key
                $privateKey = $serviceAccount['private_key'];  // Access private_key directly from the array
                $signature = '';

                // Create the JWT signature
                openssl_sign("$jwtHeader.$jwtPayload", $signature, $privateKey, 'SHA256');
                $jwtSignature = base64_encode($signature);
                $jwt = "$jwtHeader.$jwtPayload.$jwtSignature";

                // Prepare POST data as an array
                $postData = [
                        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                        'assertion' => $jwt
                ];

                // Use cURL to request the access token
                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, 'https://oauth2.googleapis.com/token');
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Content-Type: application/x-www-form-urlencoded',
                ]);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));  // Correctly use the array for POSTFIELDS

                // Execute the request
                $response = curl_exec($ch);

                // Check for cURL errors
                if (curl_errno($ch)) {
                        // Handle error if needed
                        $errorMessage = curl_error($ch);
                        curl_close($ch);
                        throw new \Exception("cURL error: $errorMessage");
                }

                curl_close($ch);

                // Decode the JSON response
                $responseData = json_decode($response, true);  // Use true to get an associative array

                // Return the access token or null if not found
                return $responseData['access_token'] ?? null;
        }





        private function curlRequest($url, $postData)
        {
                $ch = curl_init();

                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Content-Type: application/x-www-form-urlencoded',
                ]);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));

                $response = curl_exec($ch);
                curl_close($ch);

                return json_decode($response);
        }




        // get dealers info by using id

        public  function getdealerinfousingmobile(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {


                        $dealerinfo = Delear::where('contact', $request->mobile)->first();

                        if (!empty($dealerinfo)) {
                                return response()->json(['code' => 200, 'status' => 'Found Successfully!', 'data' => $dealerinfo->id]);
                        } else {
                                return response()->json(['code' => 401, 'status' => 'No user found ']);
                        }
                }

                //  // hit the mobile api



        }

        public  function nulldeviceiD(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'mobile' => 'required|numeric|min:10',
                ]);
                if ($validator->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
                } else {


                        $dealerinfo = Delear::where('contact', $request->mobile)->first();

                        if (!empty($dealerinfo)) {


                                $check =   Delear::where('contact', $request->mobile)->update(
                                        [
                                                'device_id' => '',
                                                'location' => '',
                                                'model' => '',
                                                'brand' => '',
                                                'version' => '',
                                                'logged_time' => '',

                                        ]
                                );


                                if ($check) {
                                        return response()->json(['code' => 200, 'status' => 'Updated Sussfully!']);
                                } else {
                                        return response()->json(['code' => 401, 'status' => 'Something Went wrong ']);
                                }
                        } else {
                                return response()->json(['code' => 401, 'status' => 'No user found ']);
                        }
                }

                //  // hit the mobile api



        }


        public function insertIntemp($data,  $formtype, $cjid, $leadid)
        {
                return DB::table('tempinspections')->insert(['cj_id' => $cjid, 'section_name' => $formtype, 'request' => $data, 'lead_id' => $leadid, 'created_at' => now()]);
        }


        public function submitFitnessForm(Request $request)
        {
                if ($request->form_type == 'Registration and Fitness') {


                        $subfields = [
                                "manufacturing_date",
                                "registration_date",
                                "km_driven",
                                "rto",
                                "ownership",
                                "registration_number",
                                "fitness_upto",
                                "cng_lpg_fitment",
                                "varient",
                                "rc_availibility",
                                "chasis",
                                "rc_image",
                                "mismatched_in_rc",
                                "insaurance_availibility",
                                "insaurance_availibility_condition",
                                "hyphothication",
                                "loan_status",
                                "chassis_number",
                                "duplicate_key"
                        ];

                        $images = ['rc_image', 'front_main', 'rear_main', 'rear_right', 'front_left', 'chasis'];

                        $error = false;
                        $imagearray = [];

                        foreach ($subfields as $field) {
                                $fieldValue = $request->{$field}; // Access the field value from the request

                                if ($fieldValue == '') {
                                        return response()->json([
                                                'code' => 401,
                                                'message' => ucfirst(str_replace('_', ' ', $field)) . ' is required!',
                                        ]);
                                } else {
                                        if ($field != 'rc_image' && $field != 'chasis') {
                                                $data[$field] = $request->{$field};
                                        } else {
                                                if (!in_array($field, $images)) {
                                                        $data[$field] = $request->{$field};
                                                } else {
                                                        array_push($imagearray, [$field => $request->{$field} ? $request->{$field} : []]);
                                                }
                                        }
                                }
                        }

                        $data['updated_at'] = now();
                        $data['lead_id'] = $request->lead_id;

                        if ($error == false) {
                                $inspectioncheck = DB::table('inspect_details')->where('lead_id', $request->lead_id)->exists();

                                if ($inspectioncheck) {
                                        $done = DB::table('inspect_details')->where('lead_id', $request->lead_id)->update($data);
                                        $getdata = DB::table('inspect_details')->where('lead_id', $request->lead_id)->first();
                                } else {
                                        $done = DB::table('inspect_details')->insert($data);
                                        $getdata = DB::table('inspect_details')->orderby('id', 'desc')->first();
                                }

                                if (!empty($imagearray)) {
                                        if (count($imagearray) > 0) {
                                                foreach ($imagearray as $key => $value) {
                                                        foreach ($value as $firstiteratekey => $firstiteratevalue) {
                                                                if (count($firstiteratevalue) > 0) {
                                                                        $name = ucwords(str_replace('_', ' ', $firstiteratekey));
                                                                        foreach ($firstiteratevalue as $internalkey => $internalvalue) {
                                                                                if ($internalvalue != '') {
                                                                                        $this->base64_to_jpeg($internalvalue, time() . '.jpg', $getdata->id, $name);
                                                                                }
                                                                        }
                                                                }
                                                        }
                                                }
                                        }
                                }
                        }

                        if ($done) {
                                return response()->json([
                                        'code' => 200,
                                        'message' => "Registration and Fitness submitted successfully!",
                                        'name' => "Registration and Fitness",
                                        'parent' => "documents",
                                        'data' => $request->all(),

                                ]);
                        } else {
                                return response()->json([
                                        'code' => 401,
                                        'message' => "Something Went Wrong!"
                                ]);
                        }
                }
        }


        public function DelearWallet(Request $request)
        {
                $validate =  Validator::make($request->all(), [
                        'delear_id' => 'required',
                        'type' => 'required|in:1,0'
                ]);
                if ($validate->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validate->errors()], 401);
                }
                $sum =  $this->getWalletAmount($this->getpostParamsValuse($request->all(), 'delear_id'), $this->getpostParamsValuse($request->all(), 'type'));
                return response()->json(['code' => 200,  'latest_wallet_amount' => $sum], 200);
        }

        public function updateTransactions(Request $request)
        {
                $validate =  Validator::make($request->all(), [
                        'delear_id' => 'required',
                        'tansaction_id' => 'required',
                        'amount' => 'required',
                        'status' => 'required|in:success,pending,failed',
                        'deposit_or_withdrawel' => 'required|in:0,1',
                        'type' => 'required|in:1,0'
                ], [
                        'status.in' => 'Status can be success, pending  or failed'
                ]);


                if ($validate->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validate->errors()], 401);
                }
                // insert data in transaction table
                $data['delear_id'] = $this->getpostParamsValuse($request->all(), 'delear_id');
                $data['tansaction_id'] = $this->getpostParamsValuse($request->all(), 'tansaction_id');
                $data['amount'] = $this->getpostParamsValuse($request->all(), 'amount');
                $data['status'] = $this->getpostParamsValuse($request->all(), 'status');
                $data['created_at'] = now();
                $data['type'] = $this->getpostParamsValuse($request->all(), 'type');
                $data['deposit_or_withdrawel'] = $this->getpostParamsValuse($request->all(), 'deposit_or_withdrawel');




                $insertTransaction =   DB::table('transactions')->insert($data);
                $sum =  $this->getWalletAmount($this->getpostParamsValuse($request->all(), 'delear_id'), $this->getpostParamsValuse($request->all(), 'type'));
                if ($insertTransaction) {
                        return response()->json(['code' => 200, 'message' => 'Inserted Successfully', 'latest_wallet_amount' => $sum], 200);
                } else {
                        return response()->json(['code' => 500, 'message' => 'Something went wrong!'], 500);
                }
        }

        public function gettransactions(Request $request)
        {
                $validate =  Validator::make($request->all(), [
                        'delear_id' => 'required',
                        'type' => 'required|in:1,0',

                ]);
                if ($validate->fails()) {
                        return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validate->errors()], 401);
                }

                $transactions =  DB::table('transactions')->where('delear_id', $request->delear_id)->where('type', $request->type)->orderby('id', 'desc')->get();

                return response()->json(['code' => 200, 'message' => 'Transactions fetched successfully!', 'data' => $transactions]);
        }
        public function getpostParamsValuse($request, $value)
        {
                return $request[$value];
        }

        private function getWalletAmount($delear_id, $type)
        {
                return DB::table('transactions')->where([['status', '=', 'success'], ['delear_id', '=', $delear_id], ['type', '=', $type], ['deposit_or_withdrawel', '=', 0]])->sum('amount');
        }


        public function getwinnersauction()
        {
                $auction = Auction::with(['lead' => function ($q) {
                        return $q->where('status', 'Auction')->get();
                }])
                        ->where('status', 1)
                        ->where('ocb', '0')
                        ->where('readed', 1)
                        ->limit(100)
                        ->orderBy('auctions.updated_at', 'desc')
                        ->cursor();


                $new = [];

                if (!empty($auction)) {
                        foreach ($auction as $value) {
                                if (!empty($value->lead)) {

                                        $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id', 'engine_rating', 'car_type', 'structural_damage', 'registration_number', 'manufacturing_date', 'rc_availibility')->first();
                                        $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {

                                                $query->where('title', 'like', '%Front Main%')
                                                        ->orwhere('title', 'like', '%Front Left%')
                                                        ->orWhere('title', 'like', '%Rear Main%')
                                                        ->orWhere('title', 'like', '%Rear Right%');
                                        })->select('image', 'title')->limit('5')->cursor();
                                        $newimagearray = [];
                                        foreach ($images as $newimageslist) {

                                                if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {

                                                        $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                } else {
                                                        $url = 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                                                }

                                                array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title ?? '']);



                                                // array_push($newimagearray, ['image' => 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image, 'title' => $newimageslist->title]);
                                        }
                                        // return   $newimagearray;
                                        $lead['id']  = $value->lead->id ?? '';
                                        $lead['unc']  = $value->lead->unique_id ?? '';
                                        $lead['brand'] = $value->lead->brand ?? '';
                                        $lead['model'] = $value->lead->model ?? '';
                                        $lead['colour'] = $value->lead->colour ?? '';
                                        $lead['km_driven'] = $inspect->km_driven ?? '';
                                        $lead['city'] = $value->lead->city ?? '';
                                        $lead['ownership'] = $value->lead->ownership ?? '';
                                        $lead['engine_type'] = $value->lead->engine_type ?? '';
                                        $lead['registration_in'] = substr($inspect->registration_number, 0, 4) . 'XXX' ?? '';
                                        $lead['transmission'] = $value->lead->transmission ?? '';
                                        $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                        $lead['car_type'] = $inspect->car_type ?? '';
                                        $lead['rc_availibility'] = $inspect->rc_availibility ?? '';
                                        $lead['manufacturing_date'] = $inspect->manufacturing_date ?? '';

                                        if ($inspect->structural_damage != '') {
                                                if ($inspect->structural_damage == 'No Structural damage') {
                                                        $lead['structural_damage'] = 'Non Accidental';
                                                } else {
                                                        $lead['structural_damage'] = ' Accidental';
                                                }
                                        } else {
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                        }

                                        $lead['images'] = $newimagearray;

                                        $myhigh = 2;
                                        $mybid = '';
                                        $highestbid = '';
                                        if (!empty($mybid)) {

                                                $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                //  $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id= $value->id)");

                                                if (!empty($exist)) {
                                                        if ($exist->auction_amount != null) {
                                                                $highestbid = $exist->auction_amount;

                                                                if ($exist[0]->dealer_id == $request->user_id) {
                                                                        $myhigh = 1;
                                                                } else {
                                                                        $myhigh = 0;
                                                                }
                                                        }
                                                }
                                        } else {

                                                $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();
                                                // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                // $exist = DB::table('bid_amounts')->where('auction_id',$value->id)->orderby('id','desc')->limit(1)->get();

                                                if (!empty($exist)) {
                                                        if ($exist->auction_amount != null) {
                                                                $highestbid = $exist->auction_amount;
                                                        }
                                                }
                                        }


                                        array_push($new, array(
                                                "id" => $value->id,
                                                "fmv_amount" => $value->fmv_amount,
                                                "auction_id" => $value->auction_id,
                                                "highest_bid" => empty($highestbid) ?  $value->ancheramount : $highestbid,
                                                "lead_id" => $value->lead_id,
                                                'my_highest' => $myhigh,
                                                "ancherpercentage" => $value->ancherpercentage,
                                                "ancheramount" => $value->ancheramount,
                                                "start_date" => $value->start_date,
                                                "start_time" => date('H:i:s', strtotime($value->start_time)),
                                                "end_time" => date('H:i:s', strtotime($value->end_time)),
                                                "step_price" => $value->step_price,
                                                "created_at" => $value->created_at,
                                                "updated_at" => $value->updated_at,
                                                "lead" => $lead
                                        ));
                                }
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }

        public function usermybids(Request $request)
        {
                $auction = Auction::with(['lead' => function ($q) {
                        return $q->where('status', 'Auction')->get();
                }])->where('start_date', date('Y-m-d'))->where('ocb', '0')->where('readed', '0')->orderby('id', 'desc')->get();

                $new = [];

                if (!empty($auction)) {
                        foreach ($auction as $value) {
                                if (!empty($value->lead)) {

                                        $mybids = DB::table('bid_amounts')->where('auction_id', $value->id)->where('dealer_id', $request->user_id)->where('is_delear', 1)->first();

                                        if (!empty($mybids)) {

                                                $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id', 'engine_rating', 'car_type', 'structural_damage')->first();
                                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                                        $query->where('title', 'like', '%Front Main%')
                                                                ->orwhere('title', 'like', '%Front Left%')
                                                                ->orWhere('title', 'like', '%Rear Main%')
                                                                ->orWhere('title', 'like', '%Rear Right%');
                                                })->select('image', 'title')->limit('5')->cursor();
                                                $newimagearray = [];
                                                foreach ($images as $newimageslist) {

                                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                        } else {
                                                                $url = url('uploads/inpectedImages/' . $newimageslist->image);
                                                        }

                                                        array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title]);
                                                }
                                                // return   $newimagearray;
                                                $lead['id']  = $value->lead->id ?? '';
                                                $lead['unc']  = $value->lead->unique_id ?? '';
                                                $lead['brand'] = $value->lead->brand ?? '';
                                                $lead['model'] = $value->lead->model ?? '';
                                                $lead['colour'] = $value->lead->colour ?? '';
                                                $lead['km_driven'] = $value->lead->km_driven ?? '';
                                                $lead['city'] = $value->lead->city ?? '';
                                                $lead['ownership'] = $value->lead->ownership ?? '';
                                                $lead['engine_type'] = $value->lead->engine_type ?? '';
                                                $lead['registration_in'] = $value->lead->registration_in ?? '';
                                                $lead['transmission'] = $value->lead->transmission ?? '';
                                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                                $lead['car_type'] = $inspect->car_type ?? '';
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                                $lead['images'] = $newimagearray;

                                                $myhigh = 2;
                                                $mybid = DB::table('bid_amounts')->where('auction_id', $value->id)->where('dealer_id', $request->user_id)->first();
                                                $highestbid = '';

                                                if (!empty($mybid)) {


                                                        $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                                        if (!empty($exist)) {
                                                                if ($exist->auction_amount != null) {
                                                                        $highestbid = $exist->auction_amount;

                                                                        if ($exist->dealer_id == $request->user_id) {
                                                                                $myhigh = 1;
                                                                        } else {
                                                                                $myhigh = 0;
                                                                        }
                                                                }
                                                        }
                                                } else {
                                                        $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE  auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                                        if (!empty($exist)) {
                                                                if ($exist->auction_amount != null) {
                                                                        $highestbid = $exist->auction_amount;
                                                                }
                                                        }
                                                }


                                                // if (!empty($mybid)) {

                                                //         $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                //         if (!empty($exist)) {
                                                //                 if ($exist[0]->auction_amount != null) {
                                                //                         $highestbid = $exist[0]->auction_amount;

                                                //                         if ($exist[0]->dealer_id == $request->user_id) {
                                                //                                 $myhigh = 1;
                                                //                         } else {
                                                //                                 $myhigh = 0;
                                                //                         }
                                                //                 }
                                                //         }
                                                // } else {
                                                //         $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                //         if (!empty($exist)) {
                                                //                 if ($exist[0]->auction_amount != null) {
                                                //                         $highestbid = $exist[0]->auction_amount;
                                                //                 }
                                                //         }
                                                // }

                                                array_push($new, array(
                                                        "id" => $value->id,
                                                        "fmv_amount" => $value->fmv_amount,
                                                        "name" => 'All Bids',
                                                        "auction_id" => $value->auction_id,
                                                        "highest_bid" => empty($highestbid) ?  $value->ancheramount : $highestbid,
                                                        "lead_id" => $value->lead_id,
                                                        'my_highest' => $myhigh,
                                                        "ancherpercentage" => $value->ancherpercentage,
                                                        "ancheramount" => $value->ancheramount,
                                                        "start_date" => $value->start_date,
                                                        "start_time" => date('H:i:s', strtotime($value->start_time)),
                                                        "end_time" => date('H:i:s', strtotime($value->end_time)),
                                                        "step_price" => $value->step_price,
                                                        "created_at" => $value->created_at,
                                                        "updated_at" => $value->updated_at,
                                                        "lead" => $lead
                                                ));
                                        }
                                }
                        }
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";
                $data['myauctioncars'] = $this->myauctioncars($request->user_id);

                return response(['code' => 200, 'data' => $data]);
        }



        protected function myauctioncars($userid)
        {
                $getunifiyserinfo = DB::table('unifiusers')->where('id', $userid)->first();

                $auction = Auction::whereHas('lead', function ($q) use ($getunifiyserinfo) {
                        $q->where('status', 'Auction')
                                ->where('mobile', $getunifiyserinfo->phone);
                })
                        ->where('start_date', date('Y-m-d'))
                        ->where('ocb', '0')
                        ->where('readed', '0')
                        ->orderBy('id', 'desc')
                        ->get();
                $new = [];

                if (!empty($auction)) {
                        foreach ($auction as $value) {
                                if (!empty($value->lead)) {

                                        //  $mybids = DB::table('bid_amounts')->where('auction_id', $value->id)->where('dealer_id', $request->user_id)->where('is_delear', 1)->first();
                                        $mybids = DB::table('bid_amounts')->where('auction_id', $value->id)->where('is_delear', 1)->orderby('id', 'desc')->first();

                                        if (!empty($mybids)) {

                                                $inspect = InspectDetail::where('lead_id', $value->lead->id)->select('id', 'engine_rating', 'car_type', 'structural_damage')->first();
                                                $images = InspectedImage::where('inspect_detail_id', $inspect->id)->where(function ($query) {
                                                        $query->where('title', 'like', '%Front Main%')
                                                                ->orwhere('title', 'like', '%Front Left%')
                                                                ->orWhere('title', 'like', '%Rear Main%')
                                                                ->orWhere('title', 'like', '%Rear Right%');
                                                })->select('image', 'title')->limit('5')->cursor();
                                                $newimagearray = [];
                                                foreach ($images as $newimageslist) {

                                                        if (strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false) {
                                                                $url = str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image);
                                                        } else {
                                                                $url = url('uploads/inpectedImages/' . $newimageslist->image);
                                                        }

                                                        array_push($newimagearray, ['image' => $url, 'title' => $newimageslist->title]);
                                                }
                                                // return   $newimagearray;
                                                $lead['id']  = $value->lead->id ?? '';
                                                $lead['unc']  = $value->lead->unique_id ?? '';
                                                $lead['brand'] = $value->lead->brand ?? '';
                                                $lead['model'] = $value->lead->model ?? '';
                                                $lead['colour'] = $value->lead->colour ?? '';
                                                $lead['km_driven'] = $value->lead->km_driven ?? '';
                                                $lead['city'] = $value->lead->city ?? '';
                                                $lead['ownership'] = $value->lead->ownership ?? '';
                                                $lead['engine_type'] = $value->lead->engine_type ?? '';
                                                $lead['registration_in'] = $value->lead->registration_in ?? '';
                                                $lead['transmission'] = $value->lead->transmission ?? '';
                                                $lead['engine_rating'] = $inspect->engine_rating ?? '';
                                                $lead['car_type'] = $inspect->car_type ?? '';
                                                $lead['structural_damage'] = $inspect->structural_damage ?? '';
                                                $lead['images'] = $newimagearray;

                                                $myhigh = 2;
                                                $mybid = DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();
                                                $highestbid = '';

                                                if (!empty($mybid)) {


                                                        $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                                        if (!empty($exist)) {
                                                                if ($exist->auction_amount != null) {
                                                                        $highestbid = $exist->auction_amount;

                                                                        if ($exist->dealer_id == $userid) {
                                                                                $myhigh = 1;
                                                                        } else {
                                                                                $myhigh = 0;
                                                                        }
                                                                }
                                                        }
                                                } else {
                                                        $exist =   DB::table('bid_amounts')->where('auction_id', $value->id)->orderby('id', 'desc')->first();

                                                        // $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE  auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$auction->id)");

                                                        if (!empty($exist)) {
                                                                if ($exist->auction_amount != null) {
                                                                        $highestbid = $exist->auction_amount;
                                                                }
                                                        }
                                                }


                                                // if (!empty($mybid)) {

                                                //         $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                //         if (!empty($exist)) {
                                                //                 if ($exist[0]->auction_amount != null) {
                                                //                         $highestbid = $exist[0]->auction_amount;

                                                //                         if ($exist[0]->dealer_id == $request->user_id) {
                                                //                                 $myhigh = 1;
                                                //                         } else {
                                                //                                 $myhigh = 0;
                                                //                         }
                                                //                 }
                                                //         }
                                                // } else {
                                                //         $exist = DB::select("SELECT dealer_id,auction_amount, id,auction_amount FROM bid_amounts WHERE auction_amount = (SELECT max(auction_amount) FROM bid_amounts where auction_id=$value->id)");

                                                //         if (!empty($exist)) {
                                                //                 if ($exist[0]->auction_amount != null) {
                                                //                         $highestbid = $exist[0]->auction_amount;
                                                //                 }
                                                //         }
                                                // }

                                                array_push($new, array(
                                                        "id" => $value->id,
                                                        "name" => 'Bids On My Car',
                                                        "fmv_amount" => $value->fmv_amount,
                                                        "auction_id" => $value->auction_id,
                                                        "highest_bid" => empty($highestbid) ?  $value->ancheramount : $highestbid,
                                                        "lead_id" => $value->lead_id,
                                                        'my_highest' => $myhigh,
                                                        "ancherpercentage" => $value->ancherpercentage,
                                                        "ancheramount" => $value->ancheramount,
                                                        "start_date" => $value->start_date,
                                                        "start_time" => date('H:i:s', strtotime($value->start_time)),
                                                        "end_time" => date('H:i:s', strtotime($value->end_time)),
                                                        "step_price" => $value->step_price,
                                                        "created_at" => $value->created_at,
                                                        "updated_at" => $value->updated_at,
                                                        "lead" => $lead
                                                ));
                                        }
                                }
                        }
                }

                return $new;
                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
        }

        public function makeuserWinner(Request $request)
        {


                $validate = Validator::make($request->all(), [
                        'auction_id' => 'required',
                        'is_delear' => 'required',
                        'accept_by' => 'required'
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {
                        // $data['winner'] = $request->dealer_id;
                        $mybid = DB::table('bid_amounts')->where('auction_id',  $request->auction_id)->orderby('id', 'desc')->first();


                        // $data['is_delear'] = 1;

                        $details = DB::table('auctions')->where('id', $request->auction_id)->first();

                        $data['status'] = '1';
                        $data['accept_by'] = $request->accept_by;
                        $data['readed'] = '1';
                        $data['winner_amount'] = (int)$mybid->auction_amount;
                        $data['token_amount'] = (int)$mybid->auction_amount  / 10;
                        $data['is_ocb'] = 0;
                        $data['winner'] = $mybid->dealer_id;
                        $data['winner_type'] = $mybid->is_delear;
                        $data['winner_date'] = now();
                        // TOKEN AMOUNT

                        DB::table('auctions')->where('id', $request->auction_id)->update($data);

                        $dealer = DB::table('delears')->where('id', $details->winner)->first();

                        $msgx = "Congratulations!  your just accepted the  quick buy for the  $details->auction_id";

                        if (!empty($dealer->token)) {
                                $access_key = 'AAAAnJypePA:APA91bFlebv6Wg-M-RdR5F9EcLOQrvXqpwEtzA3VWSDMi9l0oMBNOkvmh4QWoylPHTOjHMKCAkL3SjZe5wVmAbSRe7cnWX6aLQVJnVOBjrooeUct5mPxRaeUMbhWyTK-86F8hVrf829I';

                                $msg = array(
                                        'body' => $msgx,
                                        'title' => "Congratulations",
                                );
                                $fields = array(
                                        'to' => $dealer->token,
                                        'notification' => $msg,
                                );
                                $headers = array(
                                        'Authorization: key=' . $access_key,
                                        'Content-Type: application/json',
                                );
                                #Send Reponse To FireBase Server
                                $ch = curl_init();
                                curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
                                curl_setopt($ch, CURLOPT_POST, true);
                                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
                                $result = curl_exec($ch);
                                curl_close($ch);
                        }






                        $fetchdata = DB::table('auctions')->join('leads', 'leads.id', 'auctions.lead_id')->select('winner', 'winner_amount', 'leads.*', 'auction_id')->where('auctions.id', $request->auction_id)->first();

                        // $fetchdata =  DB::table('bid_amounts')->join('auctions', 'auctions.id', 'bid_amounts.auction_id')->join('leads', 'leads.id', 'auctions.lead_id')->select('bid_amounts.*', 'auctions.auction_id', 'leads.unique_id', 'leads.brand', 'auctions.id as auid')->latest()->first();

                        //   get lead id 

                        // if ($fetchdata->auction_amount > 0 && $fetchdata->auction_amount <= 100000) {
                        //     $marginamount1 = 10000;
                        // }
                        // if ($fetchdata->auction_amount > 100000 && $fetchdata->auction_amount <= 300000) {
                        //     $marginamount1 = 25000;
                        // }
                        // if ($fetchdata->auction_amount > 300000 && $fetchdata->auction_amount <= 500000) {
                        //     $marginamount1 = 35000;
                        // }
                        // if ($fetchdata->auction_amount > 500000 && $fetchdata->auction_amount <= 1000000) {
                        //     $marginamount1 = 45000;
                        // }
                        // if ($fetchdata->auction_amount > 1000000) {
                        //     $marginamount1 = 1000000;
                        // }



                        $raamount = $fetchdata->winner_amount;

                        $bidData = [
                                'ocb' => true,
                                'auction_amount' => $raamount ?? '',
                                'unique_id' => $fetchdata->unique_id ?? '',
                                'brand' => $fetchdata->brand ?? '',
                                'auction_id' => strtolower($fetchdata->auction_id) ?? '',
                                'raamount' => $raamount ?? 0,
                                'lead_id' => $fetchdata->id ?? ''

                                // other bid data...
                        ];



                        event(new LatestAuctionBid($bidData));

                        return response()->json(['code' => 200, 'status' => ' Winner']);
                }
        }


        public function testWatiMessage()
        {
                $brandName = 'Fronz';
                $accessToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiJlNzIxMGNjNC0zYWUyLTQxMWUtYjY3NC1kODNmNmVhM2E2NTQiLCJ1bmlxdWVfbmFtZSI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsIm5hbWVpZCI6ImFtaXQuZ3VwdGFAdW5pZmljYXJzLmNvbSIsImVtYWlsIjoiYW1pdC5ndXB0YUB1bmlmaWNhcnMuY29tIiwiYXV0aF90aW1lIjoiMDMvMjYvMjAyNCAwNzowODozOSIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJ0ZW5hbnRfaWQiOiIzMDE0MjIiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.ZVFl1LvTc3uPMqwwXP6uADjZmeufBQpMdwAqQtyV5Uk';

                // $number = $mobile;
                // $number = $request->phone;
                $number = '8595529873';


                $data = [
                        "template_name" => "greeting_message",
                        "broadcast_name" => "greeting_message_280120251324",
                        "parameters" => [
                                [
                                        "name" => "name",
                                        "value" => $brandName,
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

                return  $result = curl_exec($ch);
                curl_close($ch);
        }

        public function customerrequestverify(Request $request)
        {



                $validate = Validator::make($request->all(), [
                        // 'doctor_name' => 'required',
                        'brand' => 'required',
                        'kmDriven' => 'required',
                        'location' => 'required',
                        'model' => 'required',
                        'ownerShip' => 'required',
                        'year' => 'required',
                        'fuelType' => 'required',
                        'mobile_number' => 'required',
                        'varient' => 'required',
                        'otp' => 'required'


                ]);


                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        // get the otp sent to the mobile
                        $count =  (DB::connection('mysql2')
                                ->table("user_webisterequestforsellcars")
                                ->where('mobile_number', $request->post('mobile_number'))
                                ->where('otp', $request->post('otp'))
                                ->where('km_driven', $request->post('kmDriven'))
                                ->where('fueltype', $request->post('fuelType'))
                                ->where('location', $request->post('location'))

                        )->count();
                        if ($count > 0) {
                                $QUERY =  (DB::connection('mysql2')
                                        ->table("user_webisterequestforsellcars")
                                        ->where('mobile_number', $request->post('mobile_number'))
                                        ->where('otp', $request->post('otp'))
                                        ->where('km_driven', $request->post('kmDriven'))
                                        ->where('fueltype', $request->post('fuelType'))
                                        ->where('location', $request->post('location'))
                                        ->first());

                                $id = $QUERY->id;


                                if ($QUERY) {
                                        $QUERY =  (DB::connection('mysql2')
                                                ->table("user_webisterequestforsellcars")
                                                ->where('mobile_number', $request->post('mobile_number'))
                                                ->where('otp', $request->post('otp'))
                                                ->where('km_driven', $request->post('kmDriven'))
                                                ->where('fueltype', $request->post('fuelType'))
                                                ->where('location', $request->post('location'))
                                                ->update(['is_verified' => 1]));

                                        return response()->json(['code' => 200, 'status' => 'OTP verified Successfully', 'last_id' => $id]);
                                } else {
                                        return response()->json(['code' => 400, 'status' => 'Something went wrong']);
                                }
                        } else {
                                return json_encode(['code' => 400, 'status' => 'Wrong OTP']);
                        }
                }
        }

        public function sendotp(Request $request)
        {


                $validate = Validator::make($request->all(), [
                        // 'doctor_name' => 'required',
                        'brand' => 'required',
                        'kmDriven' => 'required',
                        'location' => 'required',
                        'model' => 'required',
                        'ownerShip' => 'required',
                        'year' => 'required',
                        'fuelType' => 'required',
                        'mobile_number' => 'required',
                        'varient' => 'required',


                ]);


                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {
                        if (!empty($request->mobile_number)) {
                                $rand = rand(100000, 999999);
                                $msg = urlencode(
                                        $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
                                );

                                if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile_number . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {
                                        $data['km_driven'] = $request->post('kmDriven');
                                        $data['location'] = $request->post('location');
                                        $data['model'] = $request->post('model');
                                        $data['make'] = $request->post('brand');
                                        $data['ownership'] = $request->post('ownerShip');
                                        $data['year'] = $request->post('year');
                                        $data['fueltype'] = $request->post('fuelType');
                                        $data['mobile_number'] = $request->post('mobile_number');
                                        $data['variant'] = $request->post('varient');
                                        $data['otp'] = $rand;
                                        $data['created_at'] = now();

                                        if (DB::connection('mysql2')->table("user_webisterequestforsellcars")->insert($data)) {

                                                $getwebenquiries =  DB::connection('mysql2')->table('user_webisterequestforsellcars')->orderBy('id', 'desc')->first();

                                                if (!empty($getwebenquiries)) {
                                                        foreach ($getwebenquiries as $listing) {
                                                                // now get the last inserted 

                                                                $getlastid = DB::connection('mysql2')->table('leads')->where('pdi', 0)->orderBy('id', 'desc')->select('id', 'unique_id', 'mobile')->first();
                                                                if (!empty($getlastid->unique_id)) {
                                                                        $unique_id = str_replace("UNC-", "", $getlastid->unique_id);
                                                                        $code = "UNC-" . ((int)$unique_id + 1);
                                                                } else {
                                                                        $code = "UNC-100";
                                                                }

                                                                // now insert it into the lead
                                                                $leadid =   DB::connection('mysql2')->table('leads')->insert([
                                                                        'unique_id' => $code,
                                                                        'brand' => $listing->make . ' ' . $listing->model . ' ' . $listing->variant,
                                                                        'model' => $listing->year,
                                                                        'mobile' => $listing->mobile_number,
                                                                        'engine_type' => $listing->fueltype,
                                                                        'ownership' => $listing->ownership,
                                                                        'km_driven' => $listing->km_driven,
                                                                        'city' => $listing->location,
                                                                        'cli_name' => $listing->name,
                                                                        'address' => $listing->address,
                                                                        'detail_description' => $listing->date . ' ' . $listing->time . ' ' . $listing->inspection_type,
                                                                        'source' => 'Web Enquiry',
                                                                        'request_for' => 'Sell',
                                                                        'created_at' => $listing->created_at
                                                                ]);

                                                                $lastinSETED = DB::connection('mysql2')->table('leads')->orderby('id', 'desc')->first();


                                                                //   now update the lead id 

                                                                DB::connection('mysql2')->table('user_webisterequestforsellcars')->where('id', $listing->id)->update(['lead_id' => $lastinSETED->id]);


                                                                DB::connection('mysql2')->table('assign_leads')->insert(['lead_id' => $leadid, 'user_id' => 124, 'team_id' => 1, 'created_at' => now(), 'asigned_by' => getlogindetail('id')]);
                                                        }
                                                }

                                                return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile']);
                                        }


                                        // now create lead for sell to by createing unc 





                                        return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile']);
                                } else {
                                        return response()->json(['code' => 401, 'status' => 'something went wrong']);
                                }
                        } else {
                                return json_encode(['code' => 400, 'message' => 'Enter Mobile Number']);
                        }
                }
        }

        public function getvarientmodelamount(Request $request)
        {

                $validate = Validator::make($request->all(), [
                        // 'doctor_name' => 'required',
                        'model_name' => 'required',
                        'id' => 'required',
                        'year' => 'required',



                ]);


                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        $db1brand =  DB::connection('mysql2')->table("model_varients")->where('variant', $request->model_name)->where('model_id', $request->id)->get();
                        $year = $request->year;


                        $exprice =  0;


                        if (!empty($db1brand)) {
                                foreach ($db1brand as $value) {
                                        // return $value->year;
                                        $exp = explode("-", $value->year);
                                        if ($year >= $exp[0] && $year <= $exp[1]) {
                                                $exprice =  $value->exshowroomprice;
                                        }
                                }
                        } else {
                                $exprice =  0;
                        }

                        return json_encode(['code' => 200, 'data' => $exprice]);
                }
        }

        public function appointmentenquiry(Request $request)
        {
                $validator = Validator::make($request->all(), [
                        'name'       => 'required|string|max:255',
                        'days'       => 'required|date',
                        'timeslot'   => 'required|string',
                        'inspection' => 'required|string',
                        'address'    => 'required|string',
                        'id'         => 'required|integer',
                ]);

                if ($validator->fails()) {
                        return response()->json([
                                'code'    => 422,
                                'message' => 'Validation failed',
                                'errors'  => $validator->errors(),
                        ], 422);
                }

                try {
                        // 🔹 Check record exists first
                        $record = DB::connection('mysql2')
                                ->table('user_webisterequestforsellcars')
                                ->where('id', $request->id)
                                ->first();

                        if (!$record) {
                                return response()->json([
                                        'code'    => 404,
                                        'message' => 'Record not found with the given ID',
                                ], 404);
                        }

                        // 🔹 Data to update
                        $savedata = [
                                'name'            => $request->name,
                                'address'         => $request->address,
                                'date'            => $request->days,
                                'time'            => $request->timeslot,
                                'inspection_type' => $request->inspection,
                                'state'           => $request->state ?? '',
                                'updated_at'      => now(),
                        ];

                        // 🔹 Update
                        $updated = DB::connection('mysql2')
                                ->table('user_webisterequestforsellcars')
                                ->where('id', $request->id)
                                ->update($savedata);

                        if ($updated === 0) {
                                return response()->json([
                                        'code'    => 200,
                                        'message' => 'Appointment already up to date. No changes were required.',
                                ], 200);
                        }

                        return response()->json([
                                'code'    => 200,
                                'message' => 'Appointment booked successfully. We will contact you shortly!',
                        ], 200);
                } catch (\Exception $e) {
                        return response()->json([
                                'code'    => 500,
                                'message' => 'Something went wrong',
                                'error'   => config('app.debug') ? $e->getMessage() : 'Please try again later',
                        ], 500);
                }
        }


        public function enquiry(Request $request)
        {
                $validate = Validator::make($request->all(), [
                        // 'doctor_name' => 'required',
                        'name' => 'required|min:3',
                        'email' => 'required|email',
                        'mobile' => 'required',
                        'subject' => 'required',
                        'message' => 'required',
                        'check' => 'sometimes|required'
                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        $userQuery['name'] = $request->name ?? '';
                        $userQuery['mobile'] = $request->mobile ?? '';
                        $userQuery['email'] = $request->email ?? '';
                        $userQuery['subject'] = $request->subject ?? '';
                        $userQuery['message'] = $request->message ?? '';
                        $userQuery['created_at'] = now();

                        $query = DB::connection('mysql2')->table('contactus')->insertGetId($userQuery);
                        if ($query) {
                                return response()->json(['code' => 200, 'message' => 'Thankyou for submiting your query. Our Team will contact you shortly']);
                        } else {
                                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                        }
                }
        }

        public function brands(Request $request)
        {
                $brands = Brand::where('image', '<>', null)->where('homepage', '1')->orderBy('sequence', 'asc')->get();

                $new = [];
                if (!empty($brands)) {
                        foreach ($brands as $value) {


                                array_push(
                                        $new,
                                        array(

                                                "id" => $value->id,
                                                "brand_name" => $value->brand_name,
                                                "image" => 'https://api.unificars.com/front/img/carbrands/' . $value->image,

                                        )
                                );
                        }


                        return response(['code' => 200, 'message' => 'brands Found', 'data' => $new]);
                } else {
                        return response(['code' => 400, 'message' => 'No Data found in s']);
                }
        }

        public function getbrandsmodel(Request $request)
        {
                // get the brand  name

                $brand = Brand::where('id', $request->brand_id)->select('id', 'brand_name')->first();
                $brandsarray = [];

                if (!empty($brand)) {

                        // return  $brand->brand_name;
                        $db1brand =  DB::connection('mysql2')
                                ->table("makes")->where('make', $brand->brand_name)->first();

                        if (!empty($db1brand)) {

                                $db1model =  DB::connection('mysql2')
                                        ->table("makemodels")->where('make_id', $db1brand->id)->get();

                                // $model = Modal::where('brand_id', '=', "$request->brand_id")->get();

                                if (!empty($db1model)) {
                                        foreach ($db1model  as $list) {

                                                array_push($brandsarray, ['id' => $list->id, 'model' => strtoupper($list->model), 'make_id' => $list->make_id]);
                                        }
                                }
                        }
                }

                return response()->json(['code' => 200, 'data' => $brandsarray]);
        }

        public function states(Request $request)
        {
                // return  $brand->brand_name;
                $db1brand =  DB::table("states")->get();


                $brandsarray = [];


                if (!empty($db1brand)) {
                        foreach ($db1brand  as $list) {


                                array_push($brandsarray, ['id' => $list->id, 'statename' => $list->name]);
                        }
                }

                return response()->json(['code' => 200, 'data' => $brandsarray]);
        }

        public function getvarientofmodel(Request $request)
        {
                $db1brand = DB::connection('mysql2')
                        ->table("model_varients")
                        ->select('id', 'variant')
                        ->where('model_id', $request->modal_id)
                        ->groupBy('variant', 'id')
                        ->get();

                $brandsarray = [];

                foreach ($db1brand as $list) {
                        $brandsarray[] = [
                                'id' => $list->id,
                                'varient' => strtoupper(trim($list->variant))
                        ];
                }

                return response()->json(['code' => 200, 'data' => $brandsarray]);
        }


        public   function downloadenquiry(Request $request)
        {

                $validate = Validator::make($request->all(), [
                        // 'doctor_name' => 'required',
                        'name' => 'required',
                        'email' => 'required|email',
                        'phone' => 'required',
                        'lead_id' => 'required'


                ]);

                if ($validate->fails()) {
                        return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
                } else {

                        //  // hit the mobile api 
                        $rand = rand(111111, 999999);
                        $msg = urlencode(
                                $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
                        );
                        if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {
                                if (DB::connection('mysql2')->table('customerrequests')->where('phone', $request->mobile)->count() > 0) {
                                        DB::connection('mysql2')->table('customerrequests')->where('phone', $request->mobile)->update(['otp' => $rand, 'is_verified' => 0, 'updated_at' => now()]);
                                        // if user exist then update the current otp here and recode the data in  history

                                } else {
                                        DB::connection('mysql2')->table('customerrequests')->insert([
                                                'phone' => $request->mobile,
                                                'otp' => $rand,
                                                'name' => $request->name,
                                                'email' => $request->email,
                                                'created_at' => now(),
                                        ]);
                                }
                                DB::connection('mysql2')->table('customerrequestshistory')->insert(
                                        [
                                                'name' => $request->name,
                                                'email' => $request->email,
                                                'phone' => $request->mobile,
                                                'otp' => $rand,
                                                'created_at' => now(),
                                                'lead_id' => $request->post('lead_id'),

                                        ]
                                );

                                return response()->json(['code' => 200, 'status' => ['OTP sent to your mobile']]);
                        } else {
                                return response()->json(['code' => 401, 'status' => ['something went wrong']]);
                        }
                }
        }
}
