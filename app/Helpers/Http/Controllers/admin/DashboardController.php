<?php

namespace App\Http\Controllers\admin;
// use Notification;
use App\Notifications\AssignedLead;
use Illuminate\Support\Facades\Notification;

use App\Http\Controllers\Controller;
use App\Http\Traits\DataTrait;
use App\Models\Common;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    use DataTrait;
    // index function
    public  function index()
    {
         $data['teamsroles'] = $this->getRolesCount();
        $data['retail'] = Common::getCountCondition('users', 'role', 'Retail Associate');
        $data['cj'] = Common::getCountCondition('users', 'role', 'Car Jockey');
        $data['users'] = Common::getCount('users');
        $data['manager'] = Common::getCountCondition('users', 'role', 'Manager');
        $data['DE'] = Common::getCountCondition('users', 'role', 'DE');
        $data['todayleads'] =DB::table('leads')->select('id')->whereDate('created_at',now())->count();
        $data['todayinspection'] =DB::table('leads')->select('id')->whereDate('created_at',now())->where('status','inspection')->count();
        $data['compltedinspection'] =DB::table('leads')->select('id')->whereDate('created_at',now())->where('status','inspected')->count();
        $data['pdrealseddate']= DB::table('vahaan_details')->select('id')->whereDate('pdrealseddate',now())->count();
            $data['leads'] = $this->getCount(new Lead);
        $data['declinedLeads'] = $this->getCount(new Lead, 'status', 'declined');
        $data['inspectionleads'] = $this->getCount(new Lead, 'status', 'inspection');
         $data['inspectedleads'] = $this->getCount(new Lead, 'status', 'inspected');
        $data['notAction'] = $this->getCount(new Lead, 'status', '');


        
        return view('admin/dashboard', $data);
    }


    public static function change_password()
    {
        return view('admin/change_password');
    }


    public static function update_password(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'current_password' => 'required|min:6',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6'
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            $exist = Common::getlistcommon('users', 'id', getlogindetail('id'));

            if (Hash::check($request->current_password, $exist->password)) {

                if ($request->new_password == $request->confirm_password) {

                    $savedata['password'] = Hash::make($request->new_password);
                    $id = getlogindetail('id');

                    $query = DB::table('users')->where('id', $id)->update($savedata);

                    if ($query) {
                        return response()->json(['code' => 200, 'message' => 'Password Updated Successfully']);
                    } else {
                        return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                    }
                } else {
                    return response()->json(['code' => 400, 'message' => 'Password & Confirm Password must be same']);
                }
            } else {
                return response()->json(['code' => 400, 'message' => 'Current Password not matched']);
            }
        }
    }
}
