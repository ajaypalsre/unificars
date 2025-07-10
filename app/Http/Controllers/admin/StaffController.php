<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Common;
use App\Models\User;
use App\Models\AllotedChamber;

class StaffController extends Controller
{


    public static function index()
    {
        $team = getteamId(getlogindetail('id'));

        // $data['staff'] = User::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->orderBy('id', 'desc')->get();
        $data['staff'] = User::where(['branch_id'=>getlogindetail('branch_id')])->where('id', '!=', getlogindetail('id'))->where('role','!=','admin')->orderBy('id', 'desc')->get();

        return view('admin.staff.list', $data);
    }

    public static function addnew()
    {
        $data['chamber'] = Common::listnamewise('chamber', 'name');
        return view('admin.staff.add', $data);
    }

    public function getstaffside($id)
    {

        $det = Auth::listwhere($id);

        $data['id']             = $det->id ?? '';
        $data['email']   = $det->email ?? '';
        $data['name']    = $det->name ?? '';
        $data['phone']   = $det->phone ?? '';
        $data['role'] = $det->role ?? '';
        // $data['vendor_staff_image'] = $det->vendor_staff_image ?? '';


        $modules = array();


        $data['modules'] = $modules;
        return view('admin/staff/staffside', $data);
    }

    public static function edit($id)
    {
        $data['items'] = Common::getlistcommon('user_table', 'id', $id);
        $data['chamber'] = Common::listnamewise('chamber', 'name');
        $data['assignchamner'] = Common::getlistcommon('doctor_chamber', 'doctorid', $id);

        return view('admin.staff.edit', $data);
    }


    public static function addstaff(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'phone' => 'required|min:9|max:12',
            'password' => 'required|min:6',
            'role' => 'required',
            'email' => 'required|unique:users',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $userQuery['name'] = $request->name;
            $userQuery['phone'] = $request->phone;
            $userQuery['email'] = $request->email;
            $userQuery['password'] = Hash::make($request->password);

            if (!empty($request->file('image'))) {
                $file = $request->file('image');
                date_default_timezone_set('Asia/Kolkata');

                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/staff/image'), $filename);
                $userQuery['image'] = $filename;
            }

            $userQuery['role'] = $request->role;
            $team = getteamId(getlogindetail('id'));
            $userQuery['team_id'] = $team->team_id;
            $getlastid = User::orderBy('id', 'desc')->select('id', 'code')->first();

            if (!empty($getlastid->code)) {

                $unique_id = str_replace("CRM-", "", $getlastid->code);

                $userQuery['code'] = "CRM-" . ($unique_id + 1);
            } else {

                $userQuery['code'] = "CRM-100";
            }
            $query = User::insertGetId($userQuery);


            if ($query) {
                // TeamMember::insert(['user_id'=>$query,'manager_id'=>getlogindetail('id')]);
                return response()->json(['code' => 200, 'message' => $request->role . ' Added Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }




    public static function update(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'phone' => 'required|min:9|max:12',
            'email' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {
            $userQuery['name'] = $request->name;
            $userQuery['phone'] = $request->phone;
            $userQuery['email'] = $request->email;
            $userQuery['password'] = Hash::make($request->password);

            if (!empty($request->file('image'))) {
                $file = $request->file('image');
                date_default_timezone_set('Asia/Kolkata');

                $filename = date('YmdHi') . $file->getClientOriginalName();
                $file->move(public_path('uploads/staff/image'), $filename);
                $userQuery['image'] = $filename;
            }

            $userQuery['genre'] = 'staff';



            $allotedchamber = AllotedChamber::updateOrCreate(['doctorId' => $request->rowid], [
                'chamberId' => $request->chamber
            ]);




            $result = DB::table('user_table')->where('id', $request->rowid)->update($userQuery);



            if ($result) {
                return response()->json(['code' => 200, 'message' => 'Employee Updated Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }



    public static function changepassworddiv($id, $table)
    {
        $data['id'] = $id;
        $data['table'] = $table;
        return view('admin/staff/change_password', $data);
    }



    public static function updatepassword(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'rowid' => 'required',
            'table' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            if ($request->new_password == $request->confirm_password) {

                $savedata['password'] = Hash::make($request->new_password);
                $query = DB::table($request->table)->where('id', $request->rowid)->update($savedata);

                if ($query) {
                    return response()->json(['code' => 200, 'message' => 'Password Changed Successfully']);
                } else {
                    return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                }
            } else {
                return response()->json(['code' => 400, 'message' => 'Password & Confirm Password must be same']);
            }
        }
    }




    public static function delete(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'id' => 'required',
            'table' => 'required',
            'type' => 'required',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        } else {

            if ($request->type == 'activate') {
                $savedata['flag'] = 0;
                $key = 'Activated';
            } else if ($request->type == 'active') {
                $savedata['is_active'] = 1;
                $key = 'Activated';
            } else if ($request->type == 'blocked') {
                $savedata['is_active'] = 0;
                $key = 'Blocked';
            } else if ($request->type == 'deactivate') {
                $savedata['flag'] = 1;
                $key = 'Deactivated';
            } else {
                if ($request->type == 'dispatch') {
                    $savedata['status'] = 1;
                    $savedata['dispatched_date'] = now();
                    $key = 'Dispached';

                    
                } else {
                    if ($request->type == 'Check and Received') {
                        $savedata['status'] = 2;
                        $savedata['checked_and_received_date'] = now();
                        $key = 'Check and Received';
                    } else {
                        if ($request->type == 'remove it from website') {
                            $savedata['website_sent_status'] = 0;
                            $savedata['website_sent_date'] = '';
                            $savedata['website_price'] = '';
                            $key = 'Remove Successfully from website';
                        }
                        if ($request->type == 'remove it from website2') {
                            $savedata['cwebsite_sent_status'] = 0;
                            $savedata['cwebsite_sent_date'] = '';
                            $savedata['cwebsite_price'] = '';
                            $key = 'Remove Successfully from website';
                        }
                        if ($request->type == 'approve') {
                            $savedata['rejectornot'] = 1;
                            $savedata['approved_at'] = now();
                            $key = 'Approved ';
                        }
                        if ($request->type == 'reject') {
                            $savedata['rejectornot'] = 2;
                            $savedata['approved_at'] = now();
                            $key = 'Rejected ';
                        }
                    }
                }
            }
            if ($request->type == 'delete') {
                $query = DB::table($request->table)->where('id', $request->id)->delete();
                $key = 'Remove';

                return response()->json(['code' => 200, 'message' => 'Data ' . $key . ' Successfully']);
            }else if ($request->type == 'delete2') {
                $savedata1['flag'] = 2;
                $query = DB::table($request->table)->where('id', $request->id)->update($savedata1);
                $key = 'Remove';

                return response()->json(['code' => 200, 'message' => 'Data ' . $key . ' Successfully']);
            } else {
                if ($request->type == 'approve' && $request->table =='reframereason') {


                        // get the vahaanverifydid
                     $getVahaanverifyId=   DB::table('reframereason')->where('id',$request->id)->first();
                    
                     DB::table('vahaan_details')->where('id', $getVahaanverifyId->vahan_verify_id)->update(['pd_count'=>'0']);
                }
                if ($request->type == 'reject' && $request->table =='reframereason') {


                    // get the vahaanverifydid
                 $getVahaanverifyId=   DB::table('reframereason')->where('id',$request->id)->first();
                
                 DB::table('vahaan_details')->where('id', $getVahaanverifyId->vahan_verify_id)->update(['pd_count'=>1]);
            }




                $query = DB::table($request->table)->where('id', $request->id)->update($savedata);
            }

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Data ' . $key . ' Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }

    public static function deletes(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'id' => 'required',
            'table' => 'required',
            'type' => 'required',
        ]);



        if ($validate->fails()) {
            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
        } else {
            $loggedinid =  getlogindetail('id');
            $savedata['done_by'] = $loggedinid;
            $savedata['updated_at'] =  now();

            if ($request->type == 'active') {
                $savedata['is_active'] = 1;
                $savedata['deactivatereason'] =  '';

                $key = 'Activated';
            } else if ($request->type == 'blocked') {
                $savedata['is_active'] = 0;
                $key = 'Blocked';
                $savedata['deactivatereason'] =  $request->post('deactivatereason');
            }

            if ($request->type == 'delete') {
                $query = DB::table($request->table)->where('id', $request->id)->delete();
            } else {

                if ($request->table  == 'delears') {

                    if ($request->type == 'logout') {
                        $savedata['device_id'] = '';
                        $savedata['brand'] = '';
                        $savedata['location'] = '';
                        $savedata['model'] = '';
                        $savedata['version'] = '';
                        $savedata['updated_at'] = now();
                        $key = 'Logout';
                    }


                    if ($request->type == 'active') {
                        

                        // fetech delear detail
                        $dbinfo = DB::table('delears')->where('id', $request->id)->first();
                        if (!empty($dbinfo)) {
                            $msg = urlencode('Hello ' . $dbinfo->name . ' , Welcome to UNIFI Cars, we are delighted to have you onboard. Please click on the below link to download UNIFI App & Login with the mobile number ' . $dbinfo->contact . ' https://bit.ly/3wbULXi');
                        }
                        $mobile = '91' . $dbinfo->contact;



                        $data2 = [
                            "template_id" => "662b589fd6fc055ca738a323",
                            "short_url" => "1",
                            "recipients" => [
                                [
                                    "mobiles" => $mobile,
                                    "var1" => $dbinfo->name,
                                    "var2" => $dbinfo->contact,
                                    "var3" => 'https://bit.ly/3wbULXi'
                                ]
                            ]
                        ];
                        $curl = curl_init();


                        $payload = json_encode($data2);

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
                        //  return                $dbinfo = DB::table('delears')->where('id', $request->id)->first();


                    }
                }


                $savedata['updated_at'] = now();


                 $query = DB::table($request->table)->where('id', $request->post('id'))->update($savedata);
            }

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Data ' . $key . ' Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }
}
