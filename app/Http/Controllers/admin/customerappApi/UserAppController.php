<?php


namespace App\Http\Controllers\admin\customerappApi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\UnifiUserModel;
use Illuminate\Support\Facades\DB;
use App\Models\Lead;
use App\Models\InspectDetail;

use App\Models\InspectedImage;
use App\Models\Delear;

use Illuminate\Support\Facades\Http;
use PDO;
use Illuminate\Support\Facades\Storage;


class UserAppController extends Controller
{


    public function applecallback(Request $request)
    {
        return $this->updateOrCreateUser($request, 'apple_id');
    }

    public function googlecallback(Request $request)
    {
        return $this->updateOrCreateUser($request, 'google_id');
    }

    private function updateOrCreateUser(Request $request, $identifier)
    {
        $validator = Validator::make($request->all(), [
            $identifier => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $userData = [
            'created_at' => now(),
        ];

        if ($request->filled('name')) {
            $userData['name'] = $request->input('name');
        }

        if ($request->filled('email')) {
            $userData['email'] = $request->input('email');
        }

        if ($request->filled('phone')) {
            $userData['phone'] = $request->input('phone');
        }

        $identifierValue = $request->input($identifier);
        $user = UnifiUserModel::updateOrCreate([$identifier => $identifierValue], $userData);

        $status = $user->wasRecentlyCreated ? 'User created successfully!' : 'User updated successfully!';

        return response()->json(['code' => 200, 'status' => $status, 'data' => $user]);
    }


    public function checkdeleraExist(Request $request){
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

       $exist =  DB::table('delears')->where('contact',$request->mobile)->first();
       if(!empty($exist)){
        //  now check  the if the delear is active or not
         $check =    DB::table('delears')->where('contact',$request->mobile)->where('status',1)->first();
            if(!empty($check)){
                return  response()->json(['code'=>200,'message'=>'Delear exist!' , 'data'=>$check]);

            }else{
                return  response()->json(['code'=>401,'message'=>'Delear Not Activated Yet!','data'=>$check]);
            }
        
       }else{
        return response()->json([
            'code' => 400,
            'message' => 'Dealer Not Exist!',
            'data' => ['id' => null]
        ]);

       }

        
    }


    public function updateDeviceInfo(Request $request){
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
            'device_id' => 'required',
            'location' => 'required',
            'model' => 'required',
            'brand' => 'required',
            'version' => 'required',
            'token' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

         $check =     DB::table('delears')->where('contact',$request->mobile)->where('status',1)->first();
            if(!empty($check)){
                        $token = $request->token ?? '';
                        $deviceid =  $request->device_id ?? '';
                        $location =  $request->location ?? '';
                        $model =  $request->model ?? '';
                        $brand =  $request->brand ?? '';
                        $version =  $request->version ?? '';
                        DB::table('delears')->where('contact', $request->mobile)->update(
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

                        $check =DB::table('delears')->where('contact',$request->mobile)->where('status',1)->first();
                return  response()->json(['code'=>200,'message'=>'Delear exist!' , 'data'=>$check]);

            }else{
                return  response()->json(['code'=>401,'message'=>'Delear Not Activated Yet!']);
            }

        
    }



    ###################################################USER LOGIN / REGITER WITH PHONE ###############################

    public function sendOtp($mobile)
    {
        $rand = rand(111111, 999999);
        // Consider using Laravel HTTP Client for asynchronous calls.
        $response = Http::get('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $mobile . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34');

        if ($response) {
            return $rand;
        }
    }

    public function userlogin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|numeric|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        $mobile  = $request->mobile;

        $otpsend =  $this->sendOtp($mobile);




        $savedata = ['phone' => $mobile, 'otp' => $otpsend];

        $existUser = UnifiUserModel::updateOrCreate(['phone' => $mobile], $savedata);


        if ($existUser) {
            return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile']);
        } else {
            return response()->json(['code' => 401, 'status' => 'something went wrong please try again later']);
        }
    }
    public  function userotpverify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|numeric|min:10',
            'otp' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        } else {


            $userinfo = UnifiUserModel::where('phone', $request->mobile)->first();

            if (!empty($userinfo)) {
                $mobile  =  $request->mobile;

                if ($userinfo->otp == $request->otp) {

                    // return $request->all();

                    $token = $request->token ??  '';
                    

                    
                    $deviceid =  $request->device_id ?? '';
                    $location =  $request->location ?? '';
                    $model =  $request->model ?? '';
                    $brand =  $request->brand ?? '';
                    $version =  $request->version ?? '';
                    $update = UnifiUserModel::where('phone', $mobile)->update(
                        [
                        'otp_verify' => 1, 
                        'token' => $token,'device_id' => $deviceid, 'location' => $location, 'brand' => $brand, 'model' => $model, 'version' => $version, 'logged_time' => date('Y-m-d h:i:s')]);
                    if ($update) {
                        $check = UnifiUserModel::where('phone', $mobile)->first();



                        return response()->json(['code' => 200, 'status' => 'OTP verified', 'data' => $check]);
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



    // update profile 
    public function updateprofile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|numeric|min:10',
            'email' => 'required|email',
            'name' => 'required',
            'gender' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        $mobile  = $request->mobile;
        $data['name'] =  $request->name ?? '';
        $data['email'] =  $request->email ?? '';
        $data['gender'] =  $request->gender ?? '';
        $data['updated_at'] = now();


        $existUser = UnifiUserModel::where('phone', $mobile)->first();

        if (!empty($existUser)) {
            $query = UnifiUserModel::where('phone', $mobile)->update($data);
            if ($query) {
                return response()->json(['code' => 200, 'status' => 'Profile Updated']);
            } else {
                return response()->json(['code' => 401, 'status' => 'something went wrong please try again later']);
            }
        } else {
            return response()->json(['code' => 401, 'status' => 'No user found!']);
        }
    }


    public function getcustomercar(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'mobile' => 'required|numeric|min:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        // now get the enquiries list
        $array = [];
        $leads  = DB::table('leads')->where('mobile', $request->mobile)->where('request_for', 'Sell')->orderby('id', 'desc')->get();
        if (!empty($leads)) {
            foreach ($leads as $leadlist) {
                $newimagearray = [];

                $data['id'] =  $leadlist->id ?? '';
                $data['unique_id'] =  $leadlist->unique_id ?? '';
                $data['cli_name'] =  $leadlist->cli_name ?? '';
                $data['transmission'] =  $leadlist->transmission ?? '';
                $data['mobile'] =  $leadlist->mobile ?? '';
                $data['city'] =  $leadlist->city ?? '';
                $data['brand'] =  $leadlist->brand ?? '';
                $data['model'] =  $leadlist->model ?? '';
                $data['km_driven'] =  $leadlist->km_driven ?? '';
                $data['ownership'] =  $leadlist->ownership ?? '';
                $data['engine_type'] =  $leadlist->engine_type ?? '';
                $data['enquiry_at'] =  $leadlist->created_at ?? '';
                $data['address'] =  $leadlist->address ?? '';
                $data['unificarprice'] =  $leadlist->finalpriceoffer ?? '';
                $data['customer_offer_date'] =  $leadlist->customer_offer_date ?? '';
                $data['customer_acceptence'] =  $leadlist->customer_acceptence ?? ''; // 0 is pending 1 is accepted and 2 is rejected
                $data['customer_acceptence_date'] =  $leadlist->customer_acceptence_date ?? '';
                $arr =  explode('-', $leadlist->unique_id);
                $number = $arr[1];
                $var2 = "https://www.unificars.com/docsform?unc=$number"; // Replace this with your second dynamic variable
                $data['documented_url'] =  $var2;
                $fetchdocument =   DB::table('pr_docs')->where('lead_id', $leadlist->id)->first();
                $docsarr = [];
                $adharCard = '';
                $cancelCheque = '';
                $pan = '';
                $passportphoto = '';
                if (!empty($fetchdocument)) {

                    if ($fetchdocument->adharCard != '') {
                        $adharCard = url('uploads/prdocx/' . $fetchdocument->adharCard);
                    }
                    if ($fetchdocument->cancelCheque != '') {
                        $cancelCheque = url('uploads/prdocx/' . $fetchdocument->cancelCheque);
                    }
                    if ($fetchdocument->pan != '') {
                        $pan = url('uploads/prdocx/' . $fetchdocument->pan);
                    }
                    if ($fetchdocument->passportphoto != '') {
                        $passportphoto = url('uploads/prdocx/' . $fetchdocument->passportphoto);
                    }

                    array_push($docsarr, ['adharCard' => $adharCard, 'cancelCheque' => $cancelCheque, 'pan' => $pan, 'passportphoto' => $passportphoto]);
                }

                $data['documents'] = $docsarr;
                // know inspection
                $checkExisted = DB::table('inspect_details')->where('lead_id', $leadlist->id)->first();


                if (!empty($checkExisted)) {
                    $data['inspectionstatus'] = 1;
                    $data['inspectioncompleteddate'] = $checkExisted->created_at ?? '';


                    $inspect = InspectDetail::where('lead_id', $leadlist->id)->first();
                    $images = InspectedImage::where('inspect_detail_id', $inspect->id)
                        ->where('title', 'Front Main')
                        ->select('image')
                        ->limit(1)
                        ->get();

                    $newimagearray = [];
                    foreach ($images as $newimageslist) {
                        $url = strpos($newimageslist->image, 'https://customer-docs-unifi.s3.amazonaws.com/') !== false
                            ? str_replace('https://customer-docs-unifi.s3.amazonaws.com/', 'https://d3b8ag7jj1mzle.cloudfront.net/', $newimageslist->image)
                            : 'https://crm.unificars.com/uploads/inpectedImages/' . $newimageslist->image;
                        array_push($newimagearray, ['image' => $url]);
                    }
                } else {
                    $data['inspectionstatus'] = 0;
                    $data['inspectioncompleteddate'] = '';
                }


                $data['images'] = $newimagearray;

                $negotitaion =
                    DB::table('customer_negotitions')
                    ->join('users', 'users.id', '=', 'customer_negotitions.add_by')
                    ->select('users.id', 'users.email', 'users.name', 'customer_negotitions.*')

                    ->where('customer_negotitions.lead_id', $leadlist->id)
                    ->orderby('customer_negotitions.id', 'desc')
                    ->limit(1)->get();

                $vehicallist = DB::table('vehiclechallan')->where('lead_id', $leadlist->id)->first();
                $data['hypothecation'] = '';
                $data['hypothecation_amount'] = '';
                $data['hypothecation_bank_name'] = '';
                $data['top_up_load'] = '';
                $data['top_up_load_amount'] = '';
                $data['top_up_load_bank_name'] = '';
                $data['service_charge'] = '';
                $data['noc_availiblity'] = '';
                $data['noc_availiblity_amount'] = '';

                $data['party_pheshi'] = '';
                $data['party_pheshi_amount'] = '';
                $data['noc_availiblity_image'] = '';
                $data['challan'] = 0;
                if (!empty($vehicallist)) {
                    $data['hypothecation'] = $vehicallist->hypothecation;
                    $data['hypothecation_amount'] = $vehicallist->hypothecation_amount;
                    $data['hypothecation_bank_name'] = $vehicallist->hypothecation_bank_name;
                    $data['top_up_load'] = $vehicallist->top_up_load;
                    $data['top_up_load_amount'] = $vehicallist->top_up_load_amount;
                    $data['top_up_load_bank_name'] = $vehicallist->top_up_load_bank_name;
                    $data['service_charge'] = $vehicallist->service_charge;
                    $data['noc_availiblity'] = $vehicallist->noc_availiblity;
                    $data['noc_availiblity_amount'] = $vehicallist->noc_availiblity_amount;
                    $data['party_pheshi'] = $vehicallist->party_pheshi;
                    $data['party_pheshi_amount'] = $vehicallist->party_pheshi_amount;
                    $data['noc_availiblity_image'] = asset('uploads/noc_image/' . $vehicallist->noc_availiblity_image);

                    $vehicleinfo = !empty($vehicallist->challan_details) ? json_decode($vehicallist->challan_details) : [];
                    $vahanapitotalchallan = 0;


                    if (!empty($vehicleinfo)) {
                        foreach ($vehicleinfo as $key => $challan) {

                            $vahanapitotalchallan += $challan->amount;
                        }
                    }
                    $data['challan'] = $vehicallist->challan_amount + $vehicallist->other_challan + $vahanapitotalchallan ?? '0';


                    $data['customer_price'] = 0;
                    $checkIFThisCarIsInAuction = DB::table('auctions')->where('lead_id', $leadlist->id)->exists();
                    if ($checkIFThisCarIsInAuction) {
                        // step 2 if the  This is lead is in auction so then auction has been  stoped or not
                        $checkstartorendtime =  DB::table('auctions')->where('lead_id', $leadlist->id)->select(['id', 'start_date', 'start_time', 'end_time', 'magin'])->first();
                        $currentDate =  date('Y-m-d H:i');

                        // checking  if auction is stoped or not 
                        $convertedTime = date('Y-m-d H:i', strtotime(date('h:i a')));

                        if ($currentDate >=  $convertedTime) {
                            // that means auction has been over and now calculate the unificars price
                            $highestbid = DB::select("SELECT MAX(auction_amount) as auction_amount,dealer_id,id FROM `bid_amounts` WHERE auction_id=$checkstartorendtime->id ");
                            $marginamount = 0;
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
                                    $marginamount = 65000;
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
                        } else {
                            // auction is still proceessing
                            $data['customer_price'] = 0;
                        }
                    }
                }


                array_push($array, $data);
            }
        }

        return response()->json(['code' => 200, 'data' => $array]);
    }




    public function acceptorrejectedPrice(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'lead_id' => 'required',
            'customer_acceptence' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        // now get the enquiries list
        $array = [];
        $data['customer_acceptence'] =  $request->customer_acceptence ?? ''; // 0 is pending 1 is accepted and 2 is rejected
        $data['customer_acceptence_date'] = now();

        if ($request->customer_acceptence  == 1) {
            $message = 'Accepted';
        } else {
            $message = 'Rejected';
        }
        $leads  = DB::table('leads')->where('id', $request->lead_id)->update($data);


        return response()->json(['code' => 200, 'message' => $message]);
    }

    public   function enquiryforparticularcar(Request $request)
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

            DB::table('customerrequestshistory')->insert(
                [
                    'phone' => $request->phone,
                    'otp' => 12322,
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
            // DB::table('assign_leads')->insert(['lead_id' => $latestid, 'user_id' => 124, 'team_id' => 1, 'created_at' => now(), 'asigned_by' =>'1']);

            // now assigned to sonia 
            $getuserid =  DB::table('users')->where('role', 'Customer Associate')->orderby('id', 'desc')->first();


            DB::table('assign_lead_to_fbca')->insert(['lead_id' => $latestid, 'ca_id' => $getuserid->id, 'assigned_by' => 1, 'status' => 'pending', 'created_at' => now()]);



            return response()->json(['code' => 200, 'status' => "Thank you for contacting us "]);
        }
    }


    public   function getcustomerbuyenquirylist(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'phone' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        } else {
            $getdata =  DB::table('customerrequestshistory')->where('phone', $request->phone)->orderby('id', 'desc')->pluck('lead_id')->toArray();
            if (!empty($getdata)) {
                $leadsQuery = Lead::whereIn('id', $getdata);


                $leads = $leadsQuery->paginate(500);

                $new = [];

                if ($leads->isNotEmpty()) {
                    foreach ($leads as $value) {
                        $inspect = InspectDetail::where('lead_id', $value->id)->first();
                        $images = InspectedImage::where('inspect_detail_id', $inspect->id)
                            ->where('title', 'Front Main')
                            ->select('image')
                            ->limit(1)
                            ->get();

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
                }

                $data['auction'] = $new;
                $data['base_url'] = "https://crm.unificars.com/uploads/inpectedImages/";

                return response(['code' => 200, 'data' => $data]);
            } else {
                return response()->json(['code' => 401, 'status' => "You have not made any enquiry yet!"]);
            }
        }
    }


    public function savevahandata(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vehicle_number' => 'required',
            'object' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        $data['vehiclenumber'] = $vnumber  = strtoupper($request->vehicle_number);
        $data['json_data'] = json_encode($request->object);
        $data['created_at'] = now();
        $existence =  DB::table('vehiclenumber')->where('vehiclenumber', $vnumber)->first();

        if (empty($existence)) {
            $existence =  DB::table('vehiclenumber')->insert($data);
        }
        return response(['code' => 200, 'message' => 'Saved Successfully!']);
    }
    public function checkvehiclnumber(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vehicle_number' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        $existence =  DB::table('vehiclenumber')->where('vehiclenumber', strtoupper($request->vehicle_number))->first();

        if (!empty($existence)) {
            $object = json_decode($existence->json_data);
        } else {
            $object =  json_decode('');
        }

        return response(['code' => 200, 'data' => $object]);
    }
    // public function getBrandVariantresponse(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'dl_number' => 'required',
    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
    //     }
    //     $fethcdata  =  DB::table('vehiclenumber')->where('vehiclenumber', $request->dl_number)->first();
    //     if (!empty($fethcdata)) {
    //         $vehiclData =  json_decode($fethcdata->json_data);


    //         // now search that vehicle inside the makes table 
    //         $model = explode(' ', $vehiclData->result->vehicleManufacturerName)[0];
    //         $varient =  $vehiclData->result->model;
    //         $brands = DB::table('makes')->where('make', 'like', '%' . $model . '%')->get();

    //         // Function to find the brand in the model name

    //         // Function to find the best match for the brand in the model name
    //         // Extract the type from the JSON data
    //         $type = $vehiclData->result->type ?? 'Petrol';
    //         $location = $vehiclData->result->splitPresentAddress->state[0][0] ?? 'DELHI';
    //         $registrationDate =  explode('/', $vehiclData->result->regDate)[2];

    //         // Check if the type contains a slash and handle accordingly
    //         if (strpos($type, '/') !== false) {
    //             $type = explode('/', $type)[0];
    //         }
    //         $brandArrr = [];
    //         $modelArr = [];
    //         $foundBrand = '';
    //         $maxLength = 0;
    //         $brandid = '';
    //         $brandname = 0;
    //         foreach ($brands as $brand) {
    //             similar_text($model, $brand->make, $percent);
    //             if ($percent > $maxLength) {
    //                 $maxLength = $percent;
    //                 $foundBrand = $brand->make;
    //                 $brandid = $brand->id;
    //             }
    //         }
    //         array_push($brandArrr, ['id' => $brandid, 'brand_name' => $foundBrand]);
    //         $getvarianets =  DB::table('makemodels')->where('make_id', $brandid)->get();
    //         $modelWords = explode(' ', $varient);
    //         $modelName = null;
    //         $variantId = '';
    //         foreach ($modelWords as $word) {
    //             foreach ($getvarianets as $brand) {
    //                 if (stripos($brand->model, $word) !== false || stripos($word, $brand->model) !== false) {
    //                     $foundBrand = $brand->model;
    //                     $variantId = $brand->id;
    //                     break 2; // Break both loops if a match is found
    //                 }
    //             }
    //         }
    //         array_push($modelArr, ['id' => $variantId, 'model' => $foundBrand]);
    //         $returnAr = [];


    //         // now get the variant
    //         $getvariants =  DB::table('model_varients')->where('model_id', $variantId)->get();
    //         $foundBrand = '';
    //         $variantId = '';
    //         if (!empty($getvariants)) {

    //             foreach ($modelWords as $word) {
    //                 foreach ($getvariants as $brand) {
    //                     if (stripos($brand->variant, $word) !== false || stripos($word, $brand->variant) !== false) {
    //                         $foundBrand = $brand->variant;
    //                         $variantId = $brand->id;
    //                         break 2; // Break both loops if a match is found
    //                     }
    //                 }
    //             }
    //         }


    //         $arr = ['brand' => $brandArrr, 'model' => $modelArr, 'variant' => [['id' => $variantId, 'variant' => $foundBrand]], 'type' => $type, 'location' => $location, 'registrationDate' => $registrationDate];



    //         return response()->json(['code' => 200, 'message' => $arr]);
    //     } else {
    //         return response()->json(['code' => 400, 'message' => 'Not Found!']);
    //     }
    // }

    public function getBrandVariantresponse(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'dl_number' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        $fethcdata  =  DB::table('vehiclenumber')->where('vehiclenumber', $request->dl_number)->first();
        if (!empty($fethcdata)) {
            $vehiclData =  json_decode($fethcdata->json_data);

            // now search that vehicle inside the makes table 
            $model = explode(' ', $vehiclData->result->vehicleManufacturerName)[0];
            $varient =  $vehiclData->result->model;
            $owner =  $vehiclData->result->ownerCount;
            $brands = DB::table('makes')->where('make', 'like', '%' . $model . '%')->get();

            // Extract the type from the JSON data
            $type = ucfirst($vehiclData->result->type) ?? 'Petrol';
            $location = $vehiclData->result->splitPresentAddress->state[0][0] ?? 'DELHI';
            $registrationDate =  explode('/', $vehiclData->result->regDate)[2];

            // Check if the type contains a slash and handle accordingly
            if (strpos($type, '/') !== false) {
                $type = explode('/', $type)[0];
            }

            $foundBrand = '';
            $maxLength = 0;
            $brandid = '';
            foreach ($brands as $brand) {
                similar_text($model, $brand->make, $percent);
                if ($percent > $maxLength) {
                    $maxLength = $percent;
                    $foundBrand = $brand->make;
                    $brandid = $brand->id;
                }
            }
            $brandObj = ['id' => $brandid, 'brand_name' => $foundBrand];

            $getvarianets =  DB::table('makemodels')->where('make_id', $brandid)->get();
            $modelWords = explode(' ', $varient);
            $modelName = null;
            $variantId = '';
            foreach ($modelWords as $word) {
                foreach ($getvarianets as $brand) {
                    if (stripos($brand->model, $word) !== false || stripos($word, $brand->model) !== false) {
                        $foundBrand = $brand->model;
                        $variantId = $brand->id;
                        break 2; // Break both loops if a match is found
                    }
                }
            }
            $modelObj = ['id' => $variantId, 'model' => $foundBrand];

            // now get the variant
            $getvariants =  DB::table('model_varients')->where('model_id', $variantId)->get();
            $foundBrand = '';
            $variantId = '';
            if (!empty($getvariants)) {
                foreach ($modelWords as $word) {
                    foreach ($getvariants as $brand) {
                        if (stripos($brand->variant, $word) !== false || stripos($word, $brand->variant) !== false) {
                            $foundBrand = $brand->variant;
                            $variantId = $brand->id;
                            break 2; // Break both loops if a match is found
                        }
                    }
                }
            }

            // Convert variant array to an object
            $variantObj = ['id' => $variantId, 'variant' => $foundBrand];

            $arr = [
                'brand' => $brandObj, // Use object instead of array
                'model' => $modelObj, // Use object instead of array
                'variant' => $variantObj, // Use object instead of array
                'type' => $type,
                'location' => $location,
                'registrationDate' => $registrationDate,
                'owner' => $owner,
            ];

            return response()->json(['code' => 200, 'message' => $arr]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Not Found!']);
        }
    }


    // pdi  part here
    public function carhealthenquiry(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'phone' => 'required|numeric|digits:10',
            'email' => 'required',
            'address' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }



        //  // hit the mobile api 
        $rand = rand(111111, 999999);
        // $rand = 222222;

        $msg = urlencode(
            $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
        );
        if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $request->phone . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {
            if (DB::table('customerrequests')->where('phone', $request->phone)->count() > 0) {
                DB::table('customerrequests')->where('phone', $request->phone)->update(['otp' => $rand, 'is_verified' => 0, 'updated_at' => now(), 'address' => $request->address]);

                $getinfo =  DB::table('customerrequests')->where('phone', $request->phone)->first();

                $getthebasicinfo = $getinfo->id;

                // if user exist then update the current otp here and recode the data in  history

            } else {
                $getthebasicinfo =    DB::table('customerrequests')->insertGetId([
                    'phone' => $request->phone,
                    'otp' => $rand,
                    'name' => $request->name,
                    'email' => $request->email,
                    'created_at' => now(),
                    'address' => $request->address
                ]);
            }


            // now look on the enquiry part
            $getlastid = DB::table('leads')->where('pdi', 1)->orderBy('id', 'desc')->select('id', 'unique_id', 'mobile')->first();
            if (!empty($getlastid->unique_id)) {
                $unique_id = str_replace("CHR-", "", $getlastid->unique_id);
                $code = "CHR-" . ($unique_id + 1);
            } else {
                $code = "CHR-100";
            }

            // NOW GET THE LEAD DETAIL FIRST
            $latestid =  DB::table('leads')->insert(
                [
                    'mobile' => $request->phone,
                    'user_id' => 2,
                    'email' => $request->email,
                    'address' => $request->address,
                    'cli_name' => $request->name,
                    'unique_id' => $code,
                    'request_for' => 'Car Health Report',
                    'source' => 'Web Enquiry',
                    'pdi' => 1,
                    'created_at' => now(),

                ]
            );
            $leaddetail =  DB::table('leads')->orderby('id', 'desc')->first();
            return response()->json(['code' => 200, 'status' => 'OTP sent to your mobile', 'last_id' =>   $leaddetail->id]);
        } else {
            return response()->json(['code' => 401, 'status' => 'something went wrong']);
        }
    }


    public function storedBrandData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'brand' => 'required',
            'model' => 'required',
            'variant' => 'required',
            'transmission' => 'required',
            'engine_type' => 'required',
            'last_id' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $latestid =  DB::table('leads')->where('id', $request->last_id)->update(
            [
                'brand' => $request->brand . ' ' . $request->variant,
                'model' => $request->model,
                'transmission' => $request->transmission,
                'engine_type' => $request->engine_type,
                'status' => 'pending',
                'updated_at' => now(),
            ]
        );

        // insert the order status in carhealthtable
        DB::table('carhealthorders')->insert(['pdi_id' => $request->last_id, 'status' => 'Pending', 'created_at' => now()]);
        if ($latestid) {
            return response()->json(['code' => 200, 'status' => 'Data Saved Successfully!', 'last_id' => $request->last_id]);
        } else {
            return response()->json(['code' => 401, 'status' => 'something went wrong']);
        }
    }

    public function updatecarhealthkorder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required',
            'status' => 'required',
            'orderid' => 'required',
            'paymentid' => 'required',
            'paymenttime' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        $query = DB::table('carhealthorders')->where('pdi_id', $request->id)->update(['orderid' => $request->orderid, 'status' => $request->status, 'paymentid' => $request->paymentid, 'paymenttime' => $request->paymenttime, 'updated_at' => now()]);
        if ($query) {
            return response()->json(['code' => 200, 'status' => 'Data Saved Successfully!']);
        } else {
            return response()->json(['code' => 401, 'status' => 'something went wrong']);
        }
    }



    public function getallblogs(Request $request)
    {
        $blogs = DB::table('blogs')->orderby('id', 'desc')->get();
        $blogsarray = [];
        if (!empty($blogs)) {
            foreach ($blogs as $listings) {
                $blankarray['heading'] =  $listings->heading ?? "";
                $blankarray['description'] =  $listings->description ?? "";
                $blankarray['Key_words'] =  $listings->Key_words ?? "";
                $blankarray['date'] =  $listings->date ?? "";
                $blankarray['meta_desc'] =  $listings->meta_desc ?? "";
                $blankarray['meta_key'] =  $listings->meta_key ?? "";
                $blankarray['meta_tags'] =  $listings->meta_tags ?? "";
                $blankarray['slug'] =  $listings->slug ?? "";
                $blankarray['image'] = url('uploads/blog/' . $listings->image) ?? "";
                array_push($blogsarray, $blankarray);
            }
        }
        return response()->json(["code" => 200, 'data' => $blogsarray]);
    }
    public function detailblogs(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'slug' => 'required'

        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        $blogs = DB::table('blogs')->where('slug', $request->slug)->first();
        $blogsarray = [];
        if (!empty($blogs)) {
            $blankarray['heading'] =  $blogs->heading ?? "";
            $blankarray['description'] =  $blogs->description ?? "";
            $blankarray['Key_words'] =  $blogs->Key_words ?? "";
            $blankarray['date'] =  $blogs->date ?? "";
            $blankarray['meta_desc'] =  $blogs->meta_desc ?? "";
            $blankarray['meta_key'] =  $blogs->meta_key ?? "";
            $blankarray['meta_tags'] =  $blogs->meta_tags ?? "";
            $blankarray['slug'] =  $blogs->slug ?? "";
            $blankarray['image'] = url('uploads/blog/' . $blogs->image) ?? "";
            array_push($blogsarray, $blankarray);
        }

        return response()->json(["code" => 200, 'data' => $blogsarray]);
    }

    public function getchallanlist(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $mobile = $request->mobile;

        $arr = [];

        $existingChallan = DB::table('web_challans')
            ->where('mobile', $mobile)
            ->get();

        if (!empty($existingChallan)) {
            foreach ($existingChallan as $listing) {
                $data = [];

                $data['id'] = $listing->id;
                $data['vehilce_number'] = $listing->vehilce_number;
                $data['challan_info'] = json_decode($listing->challan_info);

                array_push($arr, $data);
            }
        }

        return response()->json(["code" => 200, 'data' => $arr]);
    }


    // public function challaninfo(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'vehiclenumber' => 'required|min:3',
    //         'mobile' => 'required',

    //     ]);
    //     if ($validator->fails()) {
    //         return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
    //     }
    //     $vehiclenumber  = strtoupper($request->vehiclenumber);
    //     $mobile  = $request->mobile;

    //     $response = Http::withHeaders([
    //         'clientId' => '932bee8472f77a75f9a328430973d1ab:87937c1398e424117fe02fcf3f070290',
    //         'secretKey' => 'rt50rd1OViWQyA6pv40WbWJJmHCwIvGUBEAM6OLmaqTyhE61RiJ8whOOQDHdslXVT',
    //         'Content-Type' => 'application/json',
    //     ])->post('https://api.invincibleocean.com/invincible/vehicleChallanData', [
    //         "vehicleNumber" => (string)$vehiclenumber,
    //         "chassisNumber" => (string)12345,
    //         "advanceSearch" => true
    //     ]);

    //     // $response['code']




    //     // Check if the response was successful

    //     if ($response['code'] != 404) {
    //         if ($response['code'] == 400) {
    //             return response()->json(['code' => 400, 'message' => $response['message']]);
    //         }
    //         $arrayToBeSaved = [];

    //           $result = $response->json();


    //         if ($result['code'] ==  200) {





    //              $decodedJson  = $response['result'];
    //             if (empty($decodedJson)) {
    //                 return response()->json(['code' => 400, 'message' => 'Challan Not Found']);
    //             }
    //             // NOW CHECK IF THE CHALLAN DETAIL ALREADY EXIST OR NOT 
    //             $check = DB::table('web_challans')->where('mobile', $mobile)->where('vehilce_number', $vehiclenumber)->first();
    //             if (!empty($check)) {
    //                 $dbDecodedArray =  json_decode($check->challan_info);
    //                     $LATESTChallanArray =  $this->findUpdatesInChallan($decodedJson ,$dbDecodedArray);
    //                     // update the response 
    //                     DB::table('web_challans')->where('vehilce_number', $vehiclenumber)->update(['challan_info'=>$LATESTChallanArray]);

    //                 // $jsonDecodeDbData  =  ;
    //                 return response()->json(['code' => 200, 'message' => 'Data fetched successfully!', 'data' => json_decode($LATESTChallanArray) ,'id'=>$check->id]);
    //             } else {

    //                 // check if the vehilechallan already exist 
    //                 $checkVehcileChallanAlreadyExist = DB::table('web_challans')->where('vehilce_number', $vehiclenumber)->first();
    //                 if(!empty($checkVehcileChallanAlreadyExist)){
    //                     $dbDecodedArray =  json_decode($checkVehcileChallanAlreadyExist->challan_info);
    //                     $LATESTChallanArray =  $this->findUpdatesInChallan($decodedJson ,$dbDecodedArray);
    //                     DB::table('web_challans')->where('vehilce_number', $vehiclenumber)->update(['challan_info'=>$LATESTChallanArray]);

    //                 }else{
    //                     $LATESTChallanArray = [];
    //                     $LATESTChallanArray2 = [];
    //                     foreach ($decodedJson as $key => $listings) {
    //                         $decodedJson[$key]['unifi_paid']  = 0;
    //                         $decodedJson[$key]['unifi_paid_date']  = '';
    //                         $decodedJson[$key]['payment_status'] ='';
    //                         $decodedJson[$key]['transaction_id'] = '';
    //                         $decodedJson[$key]['paidbymobilenumber'] = '';
    //                         $decodedJson[$key]['paymentdate'] ='';

    //                         array_push($LATESTChallanArray2 , $decodedJson);
    //                     }
    //                     $LATESTChallanArray = json_encode($LATESTChallanArray2);


    //                 }
    //                 $insert =  DB::table('web_challans')->insertGetId(['mobile' => $mobile, 'challan_info' => $LATESTChallanArray, 'created_at' => now(), 'vehilce_number' => $vehiclenumber]);
    //                 if ($insert) {
    //                     return response()->json(['code' => 200, 'message' => 'Data Saved Successfully!', 'data' => json_decode($LATESTChallanArray) , 'id'=>$insert]);
    //                 } else {
    //                     return response()->json(['code' => 400, 'message' => 'Something Went Wrong!']);
    //                 }


    //             }
    //         }
    //     } elseif ($response['code'] == 403) {

    //         return response()->json(['code' => 403, 'message' => 'The problem lies with the end of your vehicle challan service.']);
    //     } elseif ($response['code'] == 404) {

    //         return response()->json(['code' => 400, 'message' => 'Challan Not Found']);
    //     } else {


    //         return response()->json(['code' => 400, 'message' => $response['message']]);
    //     }
    // }

    public function challaninfo(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'vehiclenumber' => 'required|min:3',
            'mobile' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $vehiclenumber = strtoupper($request->vehiclenumber);
        $mobile = $request->mobile;

        $response = Http::withHeaders([
            'clientId' => '932bee8472f77a75f9a328430973d1ab:87937c1398e424117fe02fcf3f070290',
            'secretKey' => 'rt50rd1OViWQyA6pv40WbWJJmHCwIvGUBEAM6OLmaqTyhE61RiJ8whOOQDHdslXVT',
            'Content-Type' => 'application/json',
        ])->post('https://api.invincibleocean.com/invincible/vehicleChallanData', [
            "vehicleNumber" => (string)$vehiclenumber,
            "chassisNumber" => (string)12345,
            "advanceSearch" => true
        ]);

        if ($response->failed()) {
            return response()->json(['code' => $response->status(), 'message' => 'API request failed']);
        }

        $result = $response->json();

        if ($result['code'] == 200) {
            $decodedJson = $result['result'];

            if (empty($decodedJson)) {
                return response()->json(['code' => 400, 'message' => 'Challan Not Found']);
            }

            $existingChallan = DB::table('web_challans')
                ->where('mobile', $mobile)
                ->where('vehilce_number', $vehiclenumber)
                ->first();

            if ($existingChallan) {
                $dbDecodedArray = json_decode($existingChallan->challan_info, true);
                $LATESTChallanArray = $this->findUpdatesInChallan($decodedJson, $dbDecodedArray);
                DB::table('web_challans')
                    ->where('vehilce_number', $vehiclenumber)
                    ->update(['challan_info' => json_encode($LATESTChallanArray)]);

                return response()->json([
                    'code' => 200,
                    'message' => 'Data fetched successfully!',
                    'data' => $LATESTChallanArray,
                    'id' => $existingChallan->id
                ]);
            } else {
                $LATESTChallanArray = $this->initializeChallanArray($decodedJson);
                $insertId = DB::table('web_challans')->insertGetId([
                    'mobile' => $mobile,
                    'challan_info' => json_encode($LATESTChallanArray),
                    'created_at' => now(),
                    'vehilce_number' => $vehiclenumber
                ]);

                if ($insertId) {
                    return response()->json([
                        'code' => 200,
                        'message' => 'Data Saved Successfully!',
                        'data' => $LATESTChallanArray,
                        'id' => $insertId
                    ]);
                } else {
                    return response()->json(['code' => 400, 'message' => 'Something Went Wrong!']);
                }
            }
        } elseif ($result['code'] == 403) {
            return response()->json(['code' => 403, 'message' => 'The problem lies with the end of your vehicle challan service.']);
        } elseif ($result['code'] == 404) {
            return response()->json(['code' => 400, 'message' => 'Challan Not Found']);
        } else {
            return response()->json(['code' => 400, 'message' => $result['message']]);
        }
    }
    public function getuserscrapcar(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }


        $leads  = DB::table('leads')->where('mobile', $request->mobile)->where('request_for', 'Scrap')->orderby('id', 'desc')->get();
        $array = [];
        if (!empty($leads)) {
            foreach ($leads as $leadlist) {

                $data['id'] =  $leadlist->id ?? '';
                $data['unique_id'] =  $leadlist->unique_id ?? '';
                $data['cli_name'] =  $leadlist->cli_name ?? '';
                $data['mobile'] =  $leadlist->mobile ?? '';
                $data['payment_done'] = 0;
                $data['payment_amount'] = '';

                $data['disposed_certificate'] = "";
                $data['pickup'] = 0;
                $data['city'] =  $leadlist->city ?? '';
                $data['brand'] =  $leadlist->brand ?? '';
                $data['model'] =  $leadlist->model ?? '';
                $data['km_driven'] =  $leadlist->km_driven ?? '';
                $data['ownership'] =  $leadlist->ownership ?? '';
                $data['engine_type'] =  $leadlist->engine_type ?? '';
                $data['enquiry_at'] =  $leadlist->created_at ?? '';
                $data['address'] =  $leadlist->address ?? '';
                $data['unificarprice'] =  $leadlist->finalpriceoffer ?? '';
                $data['customer_offer_date'] =  $leadlist->customer_offer_date ?? '';
                $data['customer_acceptence'] =  $leadlist->customer_acceptence ?? ''; // 0 is pending 1 is accepted and 2 is rejected
                $data['customer_acceptence_date'] =  $leadlist->customer_acceptence_date ?? '';
                $arr =  explode('-', $leadlist->unique_id);
                $number = $arr[1];
                $var2 = "https://www.unificars.com/docsform?unc=$number"; // Replace this with your second dynamic variable
                $data['documented_url'] =  $var2;
                $fetchdocument =   DB::table('pr_docs')->where('lead_id', $leadlist->id)->first();
                $docsarr = [];
                $adharCard = '';
                $cancelCheque = '';
                $pan = '';
                $passportphoto = '';
                if (!empty($fetchdocument)) {

                    if ($fetchdocument->adharCard != '') {
                        $adharCard = url('uploads/prdocx/' . $fetchdocument->adharCard);
                    }
                    if ($fetchdocument->cancelCheque != '') {
                        $cancelCheque = url('uploads/prdocx/' . $fetchdocument->cancelCheque);
                    }
                    if ($fetchdocument->pan != '') {
                        $pan = url('uploads/prdocx/' . $fetchdocument->pan);
                    }
                    if ($fetchdocument->passportphoto != '') {
                        $passportphoto = url('uploads/prdocx/' . $fetchdocument->passportphoto);
                    }

                    array_push($docsarr, ['adharCard' => $adharCard, 'cancelCheque' => $cancelCheque, 'pan' => $pan, 'passportphoto' => $passportphoto]);
                }

                $scrapstatus = DB::table('scrap_updates')->where('lead_id', $leadlist->id)->first();
                if (!empty($scrapstatus)) {
                    $data['payment_done'] = $scrapstatus->payment_done;
                    $data['payment_amount'] = $scrapstatus->payment_amount;

                    if ($scrapstatus->disposed_ceritficate != '') {
                        $data['disposed_certificate'] = url('uploads/prdocx/' . $scrapstatus->disposed_ceritficate);
                    }
                    $data['pickup'] = $scrapstatus->is_pickup;
                }


                $data['documents'] = $docsarr;
                // know inspection
                $checkExisted = DB::table('inspect_details')->where('lead_id', $leadlist->id)->first();
                if (!empty($checkExisted)) {
                    $data['inspectionstatus'] = 1;
                    $data['inspectioncompleteddate'] = $checkExisted->created_at ?? '';
                } else {
                    $data['inspectionstatus'] = 0;
                    $data['inspectioncompleteddate'] = '';
                }

                array_push($array, $data);
            }
        }

        return response()->json(['code' => 200, 'data' => $array]);
    }

    public function findUpdatesInChallan($decodedJson, $dbDecodedArray = null)
    {
        $LATESTChallanArray = [];
        foreach ($decodedJson as $key => $apiArr) {
            if (isset($dbDecodedArray[$key]) && $apiArr['challanNumber'] == $dbDecodedArray[$key]['challanNumber']) {
                $dbDecodedArray[$key] = array_merge($dbDecodedArray[$key], $apiArr);
                $LATESTChallanArray[] = $dbDecodedArray[$key];
            } else {
                $apiArr['unifi_paid'] = 0;
                $apiArr['unifi_paid_date'] = '';
                $apiArr['customer_paid'] = 0;
                $apiArr['customer_paid_date'] = '';
                $apiArr['payment_status'] = '';
                $apiArr['transaction_id'] = '';
                $apiArr['paidbymobilenumber'] = '';
                $apiArr['paymentdate'] = '';
                $LATESTChallanArray[] = $apiArr;
            }
        }
        return $LATESTChallanArray;
    }

    public function initializeChallanArray($decodedJson)
    {
        foreach ($decodedJson as &$listing) {
            $listing['unifi_paid'] = 0;
            $listing['customer_paid'] = 0;
            $listing['customer_paid_date'] = '';
            $listing['unifi_paid_date'] = '';
            $listing['payment_status'] = '';
            $listing['transaction_id'] = '';
            $listing['paidbymobilenumber'] = '';
            $listing['paymentdate'] = '';
        }
        return $decodedJson;
    }


    public function paychallan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'challannumber' => 'required|array',
            'challannumber.*' => 'required|string',
            'payment_status' => 'required|string',
            'transaction_id' => 'required|string',
            'mobile' => 'required|string',
            'vehilce_number' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $getdetail = DB::table('web_challans')->where('vehilce_number', $request->vehilce_number)->first();
        if (!empty($getdetail)) {
            $decoded = json_decode($getdetail->challan_info, true);
            $updated = false;
            if (!empty($decoded)) {
                foreach ($decoded as $key => $listing) {
                    if (in_array($listing['challanNumber'], $request->challannumber)) {
                        $decoded[$key]['payment_status'] = $request->payment_status;
                        $decoded[$key]['transaction_id'] = $request->transaction_id;
                        $decoded[$key]['paidbymobilenumber'] = $request->mobile;
                        $decoded[$key]['paymentdate'] = now();
                        $decoded[$key]['customer_paid_date'] = now();
                        $decoded[$key]['customer_paid'] = 1;
                        $updated = true;
                    }
                }

                if ($updated) {
                    DB::table('web_challans')
                        ->where('vehilce_number', $request->vehilce_number)
                        ->update(['challan_info' => json_encode($decoded)]);

                    return response()->json(['code' => 200, 'message' => 'Status Updated Successfully!']);
                } else {
                    return response()->json(['code' => 404, 'message' => 'No matching challan numbers found!']);
                }
            }
        } else {
            return response()->json(['code' => 400, 'message' => 'Not Found!']);
        }
    }

    public function webhookforlivecall(Request $request)
    {

        return $request->all();
    }
    public function missedAgentsCalls(Request $request)
    {
        $savedata =   DB::table('messed_calls')->insert(['created_at' => now(), "json_data" => json_encode($request->all()), 'api_from' => 2]);
        if ($savedata) {
            return response()->json(['code' => 200, 'message' => 'Saved Successfully!']);
        } else {
            return response()->json(['code' => 400, 'message' => 'Not Found!']);
        }
    }


    public function mycars(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $newimagearray = [];
        // get my cars
        $leads = DB::table('sold_car_customer_infos')->join('leads', 'leads.id', 'sold_car_customer_infos.lead_id')->where('sold_car_customer_infos.phone', $request->mobile)->select('sold_car_customer_infos.*', 'leads.*', 'sold_car_customer_infos.address as soldcustomeraddress', 'sold_car_customer_infos.phone as phonenumber')->orderby('sold_car_customer_infos.id', 'desc')->get();
        $array = [];

        if (!empty($leads)) {
            foreach ($leads as $leadlist) {

                $inspect = InspectDetail::where('lead_id', $leadlist->lead_id)->first();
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

                $inspect = InspectDetail::where('lead_id', $leadlist->lead_id)->first();
                $mandate = !empty($inspect->manufacturing_date)
                    ? (strpos($inspect->manufacturing_date, '/') !== false ? $inspect->manufacturing_date : date('m/Y', strtotime($inspect->manufacturing_date)))
                    : '';

                $data['structural_damage'] = $inspect->structural_damage ?? '';
                $data['id'] =  $leadlist->id ?? '';
                $data['manufacturing_date'] = $mandate ?? '';
                $data['car_type'] = $inspect->car_type ?? '';

                $data['unique_id'] =  $leadlist->unique_id ?? '';
                $data['brand'] =  $leadlist->brand ?? '';
                $data['model'] =  $leadlist->model ?? '';
                $data['km_driven'] =  $leadlist->km_driven ?? '';
                $data['ownership'] =  $leadlist->ownership ?? '';
                $data['engine_type'] =  $leadlist->engine_type ?? '';


                // customer sold date
                $data['sold_customer_name'] = $leadlist->customer_name ?? '';
                $data['sold_customer_phone'] = $leadlist->phonenumber ?? '';
                $data['sold_customer_address'] = $leadlist->soldcustomeraddress ?? '';
                $data['payement_description'] = $leadlist->payement_description ?? '';
                $data['sell_date'] = $leadlist->selldate ?? '';
                $data['sellamount'] = $leadlist->sellamount ?? '';
                $data['rc_tranfer_date'] = $leadlist->transferdate ?? '';
                $data['rc_transfer_status'] = $leadlist->rc_transfer_status ?? '';

                if ($leadlist->adharcard != '') {
                    $data['sold_customer_adharcard'] = url('uploads/customerdocs/' . $leadlist->adharcard);
                } else {
                    $data['sold_customer_adharcard'] = '';
                }


                if ($leadlist->invoice != '') {
                    $data['sold_customer_invoice'] = url('uploads/customerdocs/' . $leadlist->invoice);
                } else {
                    $data['sold_customer_invoice'] = '';
                }
                if ($leadlist->pancard != '') {
                    $data['sold_customer_pancard'] = url('uploads/customerdocs/' . $leadlist->pancard);
                } else {
                    $data['sold_customer_pancard'] = '';
                }

                if ($leadlist->rc != '') {
                    $data['sold_customer_rc'] = url('uploads/customerdocs/' . $leadlist->rc);
                } else {
                    $data['sold_customer_rc'] = '';
                }
                $data['front_images'] = $newimagearray;

                array_push($array, $data);
            }
        }
        return response()->json(['code' => 200, 'data' => $array]);
    }




    public function  chr(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $getLeads =  DB::table('leads')->where('mobile', $request->mobile)->where('request_for', 'Car Health Report')->orderby('id', 'desc')->get();
        $arr = [];
        if (!empty($getLeads)) {
            foreach ($getLeads  as $key => $leaddata) {
                $data['id'] = $leaddata->id;
                $data['unique_id'] = $leaddata->unique_id;
                $data['cli_name'] = $leaddata->cli_name;
                $data['email'] = $leaddata->email;
                $data['address'] = $leaddata->address;
                $data['brand'] = $leaddata->brand;
                $data['model'] = $leaddata->model;
                $data['engine_type'] = $leaddata->engine_type;
                $data['transmission'] = $leaddata->transmission;
                $data['inspection_status'] =  'Pending';
                $data['inspection_time'] =  '';
                $data['payment_status'] =  'Pending';
                $data['km_driven'] =  '';
                $data['orderid'] =  '';
                $data['ownership'] =  '';
                $data['registration_number'] =  '';
                $data['paymentid'] =  '';
                $data['paymenttime'] =  '';
                $data['qc_approve'] = 0;
                $exist =   InspectDetail::where('lead_id', $leaddata->id)->first();
                if (!empty($exist)) {
                    $data['inspection_status'] =  'Inspection Completed';
                    $data['inspection_time'] =  $exist->created_at;
                    $data['registration_number'] =  $exist->registration_number;
                    $data['km_driven'] =  $exist->km_driven;
                    $data['ownership'] =  $exist->ownership;
                    $data['qc_approve'] = $exist->accept_or_reject;
                }
                $chrdata =  DB::table('carhealthorders')->where('pdi_id', $leaddata->id)->first();
                if (!empty($chrdata)) {
                    $data['payment_status'] = $chrdata->status;
                    $data['paymentid'] = $chrdata->paymentid;
                    $data['paymenttime'] = $chrdata->paymenttime;
                }
                $data['created_at'] = $leaddata->created_at;


                array_push($arr, $data);
            }
        }
        return response()->json(['code' => 200, 'data' => $arr]);
    }



    public function mychallan(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        $mobile = $request->mobile;

        $existingChallan = DB::table('web_challans')
            ->where('mobile', $mobile)
            ->first();




        if (!empty($existingChallan)) {
            $dbDecodedArray = json_decode($existingChallan->challan_info, true);


            return response()->json([
                'code' => 200,
                'message' => 'Data fetched successfully!',
                'data' => $dbDecodedArray,
            ]);
        } else {
            return response()->json(['code' => 400, 'message' => 'Challan Not Found']);
        }
    }


    // public function findUpdatesInChallan($decodedJson , $dbDecodedArray = null){

    //     $LATESTChallanArray =[];
    //     foreach($decodedJson as $key=> $apiArr){

    //         if( isset($dbDecodedArray[$key])  && $apiArr['challanNumber'] ==  $dbDecodedArray[$key]->challanNumber){
    //             $dbDecodedArray[$key]->challanNumber =  $apiArr['challanNumber'];
    //             $dbDecodedArray[$key]->number =  $apiArr['number'];
    //             $dbDecodedArray[$key]->offenseDetails =  $apiArr['offenseDetails'];
    //             $dbDecodedArray[$key]->challanPlace =  $apiArr['challanPlace'];
    //             $dbDecodedArray[$key]->image_url =  $apiArr['image_url'];
    //             $dbDecodedArray[$key]->challanDate =  $apiArr['challanDate'];
    //             $dbDecodedArray[$key]->state =  $apiArr['state'];
    //             $dbDecodedArray[$key]->rto =  $apiArr['rto'];
    //             $dbDecodedArray[$key]->accusedName =  $apiArr['accusedName'];
    //             $dbDecodedArray[$key]->accused_father_name =  $apiArr['accused_father_name'];
    //             $dbDecodedArray[$key]->amount =  $apiArr['amount'];
    //             $dbDecodedArray[$key]->challanStatus =  $apiArr['challanStatus'];
    //             $dbDecodedArray[$key]->court_status =  $apiArr['court_status'];
    //             $dbDecodedArray[$key]->payment_status =$apiArr['payment_status'] ;
    //             $dbDecodedArray[$key]->transaction_id =$apiArr['transaction_id'];
    //             $dbDecodedArray[$key]->paidbymobilenumber = $apiArr['paidbymobilenumber'];
    //             $dbDecodedArray[$key]->paymentdate =$apiArr['paymentdate'];
    //             array_push($LATESTChallanArray , $dbDecodedArray[$key]);

    //         }else{
    //             $decodedJson[$key]['unifi_paid']  = 0;
    //             $decodedJson[$key]['unifi_paid_date']  = '';
    //             $decodedJson[$key]['payment_status'] ='';
    //             $decodedJson[$key]['transaction_id'] = '';
    //             $decodedJson[$key]['paidbymobilenumber'] = '';
    //             $decodedJson[$key]['paymentdate'] ='';





    //             array_push($LATESTChallanArray , $decodedJson[$key]);
    //         }


    //     }
    //     return json_encode($LATESTChallanArray);

    // }


    public function profilepic(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'mobile' => 'required|string',
            'profile_pic' => 'required', // Validate the profile picture
        ]);

        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }

        // Find the user by mobile number using raw query
        $user = DB::select('SELECT * FROM unifiusers WHERE phone = ?', [$request->mobile]);

        if (!$user) {
            return response()->json(['code' => 404, 'message' => 'User not found'], 404);
        }

        // Handle the profile picture upload
        $base64_string = $request->profile_pic;
        $image_data = base64_decode($base64_string);

        // Generate a unique filename
        $rand = random_int(1000, 9999);
        $filename =  time() . '.jpg';
        $output_filename = $rand . $filename;

        // Upload to S3 bucket
        $s3_filename = 'inspectionapp/' . $output_filename;
        Storage::disk('s3')->put($s3_filename, $image_data);

        $path = 'https://customer-docs-unifi.s3.amazonaws.com/' . $s3_filename;

        // Update the user's profile picture in the database using raw query
        DB::update('UPDATE unifiusers SET profilepic = ? WHERE phone = ?', [$path, $request->mobile]);

        return response()->json(['code' => 200, 'message' => 'Profile picture updated successfully', 'url' => $path], 200);


        return response()->json(['code' => 400, 'message' => 'Profile picture upload failed'], 400);
    }





    ####################################################### USER LOGIN/ REGISTER TEST ######################

    public function registerDelear(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'contact' => 'required|string|max:255',
            'name_of_dealership' => 'required|string|max:255',
            'dealership_address' => 'required|string|max:255',
            'dealership_pincode' => 'required',
        ]);
        if ($validator->fails()) {
            return response()->json(['code' => 403, 'message' => 'validation error', 'errors' => $validator->errors()], 401);
        }
        // adharcardphoto ,paymentproof,pancardphoto

        // chek if the number exist or not 
        $exists =   Delear::where('contact', $request->contact)->first();
        if (!empty($exists)) {
            return response()->json(['code' => 400, 'message' => 'Delear Already Exist!']);
        } else {
            $data['name']  =  $request->name;
            $data['contact']  =  $request->contact;
            $data['name_of_dealership']  =  $request->name_of_dealership;
            $data['dealership_address']  =  $request->dealership_address;
            $data['dealership_pincode']  =  $request->dealership_pincode;

            $getlastid = Delear::orderBy('id', 'desc')->select('id', 'dealer_code')->first();

            if (!empty($getlastid->dealer_code)) {

                $unique_id = str_replace("UCD-", "", $getlastid->dealer_code);

                $code = "UCD-" . ($unique_id + 1);
            } else {

                $code = "UCD-100";
            }

            $data['dealer_code'] =  $code;


            $adharcardphoto = $pancardphoto = $checque = $photo = '';
            if ($request->has("adharcardphoto")) {
                $file = $request->file('adharcardphoto');

                $adharcardphoto = $data['adharcardphoto'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/dealerdocs'), $adharcardphoto);
            }
            if ($request->has("paymentproof")) {
                $file = $request->file('paymentproof');

                $paymentproof = $data['paymentproof'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/paymentproof'), $paymentproof);
            }
            if ($request->has("pancardphoto")) {
                $file = $request->file('pancardphoto');

                $pancardphoto = $data['pancardphoto'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/dealerdocs'), $pancardphoto);
            }
            // Check if the status is 0 and set the expiry date
            $expiry_date = null;
            if ($request->status == 0) {
                $expiry_date = now()->addHours(72);
            }

            if ($request->has("checque")) {
                $file = $request->file('checque');

                $checque = $data['checque'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/dealerdocs'), $checque);
            }

            if ($request->has("photo")) {
                $file = $request->file('photo');

                $photo = $data['photo'] = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/dealerdocs'), $photo);
            }



            if (Delear::insert($data)) {
                return response()->json(['code' => 200, 'message' => 'Dealer added successfully']);
            }else{
                return response()->json(['code' => 400, 'message' => 'Something went wrong!']);

            }
        }
    }
}
