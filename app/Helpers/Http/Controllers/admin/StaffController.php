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

        $data['staff'] = User::where('team_id', $team->team_id)->where('id', '!=', getlogindetail('id'))->orderBy('id', 'desc')->get();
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
            } else if ($request->type == 'deactivate') {
                $savedata['flag'] = 1;
                $key = 'Deactivated';
            } else if ($request->type == 'delete') {
                $savedata['flag'] = 2;
                $key = 'Deleted';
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
                        } else {

                            return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                        }
                    }
                }
            }
            if ($request->type == 'delete') {
                $query = DB::table($request->table)->where('id', $request->id)->delete();
            } else {




                $query = DB::table($request->table)->where('id', $request->id)->update($savedata);
            }

            if ($query) {
                return response()->json(['code' => 200, 'message' => 'Data ' . $key . ' Successfully']);
            } else {
                return response()->json(['code' => 400, 'message' => 'Something went wrong']);
            }
        }
    }
}
