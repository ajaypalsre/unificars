<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\UserTable;
use App\Models\Appointment;
use App\Models\Common;
use App\Models\AllotedChamber;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    //
    public static function index(Request $request)
    {
        switch ($request->slug) {
            case ('pending'):
                $flag = 0;
                break;
            case ('all'):
                $flag = '';
                break;
            case ('completed'):
                $flag = '3';
                break;
        }

        //  $data['appointment'] = Appointment::with('user')->get();
        if ($flag != '') {
            $data['appointment'] = DB::table('appointment')
                ->join('user_table', 'user_table.id', '=', 'appointment.doctor_id')
                ->join('chamber', 'chamber.id', '=', 'appointment.clinic_id')
                ->join('users', 'users.id', '=', 'appointment.user_id')
                ->where('appointment.flag', '=', $flag)
                ->select('appointment.*', 'user_table.name as doctor', 'user_table.phone', 'chamber.name as clinicname', 'users.first_name')
                ->get();
        } else {
            $data['appointment'] = DB::table('appointment')
                ->join('user_table', 'user_table.id', '=', 'appointment.doctor_id')
                ->join('chamber', 'chamber.id', '=', 'appointment.clinic_id')
                ->join('users', 'users.id', '=', 'appointment.user_id')



                ->select('appointment.*', 'user_table.name as doctor', 'user_table.phone', 'chamber.name as clinicname', 'users.first_name')
                ->get();
        }
        return view('admin.appointment.list', $data);
    }


    public static function add()
    {
        $data['users'] = User::all();
        $data['chamber'] = Common::listnamewise('chamber', 'name');
        $data['doctors'] = UserTable::where('genre', 'doctor')->select('name', 'id')->orderBy('id', 'desc')->get();

        return view('admin/appointment/add', $data);
    }

    public static function userinfo(Request $request)
    {
        $info = User::where('first_name', $request->username)->get();

        if (!empty($info[0]->dob)) {
            $new_birth_date = explode('-',$info[0]->dob);
            $year = $new_birth_date[0];
            $month = $new_birth_date[1];
            $day  = $new_birth_date[2];

            date_default_timezone_set('Asia/Kolkata');

            if ($month <= 3) {
                $new_year = date('Y') - $year;
                $new_day = 31 - $day;
                $new_month = 3 - $month;
            } else {
                $new_month = 15 - $month;
                $new_year = date('Y') - $year;
                $new_day = 31 - $day;
            }


            // $age = $new_year . " Years " . $new_month . " Months " . $new_day . " Days";
            $age = $new_year . " Years ";


            return   response()->json(['gender' => $info[0]->gender,'id'=>$info[0]->id, 'dob' => $info[0]->dob, 'mobile' => $info[0]->mobile, 'age' => $age]);
        }
    }

    public function chamberinfo(Request $request){
        $info = Common::getlistcommon('chamber', 'name',$request->chambername);
       return response()->json(['chamberid'=>$info->id]);

    }



    public static function doctorinfo(Request $request)
    {
        $info = Common::getlistcommon('doctor_chamber', 'doctorId', $request->userid);

        return response()->json(['fee' => $info->fee]);
    }



    public static function store(Request $request)
    {
        $savedata = $request->except('_token');
        $getlastid = Common::getlastid('appointment', 'appointment_id');

        if (!empty($getlastid->appointment_id)) {
            $unique_id = str_replace("APT-", "", $getlastid->appointment_id);
            $savedata['appointment_id'] = "APT-" . ($unique_id + 1);
        } else {
            $savedata['appointment_id'] = "APT-100";
        }

        $query = Appointment::insert($savedata);

        if ($query) {
            return response()->json(['code' => '200', 'message' => 'Appointment Created Successfully']);
        } else {
            return response()->json(['code' => '400', 'message' => 'Something went wrong']);
        }
    }
    function alloteddoctor(Request $request)
    {
        $chamberDoctors =  AllotedChamber::with('Doctors')->where('chamberId', $request->chamberid)->get();
        $output = '';
        if (count($chamberDoctors) > 0) {
            $output .= '<option value ="">Select Doctor</option>';
            foreach ($chamberDoctors as $list) {
                $output .= '
                <option value="' . $list->doctors[0]->id . '">' . $list->doctors[0]->name . '</option>';
            }
        } else {
            $output .=  '<option value ="">No Doctor alloted to this clinic</option>';
        }
        return response()->json(['code' => '200', 'data' => $output]);
    }
}
