<?php

namespace App\Http\Controllers\admin;

use App\Events\AssignedLead;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Session;
use Illuminate\Support\Facades\Validator;

use App\Models\Auth;
use App\Models\Common;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

    public static function index()
    {
        if (session()->has('session_admin')) {
            return redirect('/admin/dashboard');
        } else {
            return view('admin/index');
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public static function check(Request $request)
    {

        $validated = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

       
            $check = Auth::where('email', $request->email)->where('role', '!=', 'admin')->first();
            if ($check) {
                $checkpassword = Hash::check($request->password, $check->password);
                if ($checkpassword) {

                    $userAgent = $request->header('User-Agent'); // User's User-Agent string
                    $ipAddress = $request->ip(); // User's IP address
                    DB::table('trace_users')->insert(['user_id' => $check->id, 'ip' => $ipAddress, 'headers' => $userAgent, 'created_at' => now()]);






                    $arr = array('id' => $check->id, 'role' => $check->role, 'name' => $check->name, 'email' => $check->email, 'branch_id' => $check->branch_id);
                    session()->put('session_admin', $arr);
                    if (FacadesAuth::attempt(['email' => $check->email, 'password' => $request->password])) {
                        return redirect('/admin/dashboard');
                    }
                } else {
                    return back()->with('message', 'Wrong Password');
                }
            } else {
                return back()->with('message', 'Email Address not Registerd');
            }
        
    }
    public static function internelauth(Request $request)
    {
        $validate = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);


        // return $request->email;

         $check =  DB::table('users')->where('email', $request->email)->first();

        if ($check) {
            if($check->is_active ==1){
                if ($check->role == 'admin' || $check->role == 'subadmin') {

                    return response()->json(['code' => 403, 'message' => "Sorry you can't login here"]);
                } else {
                    $checkpassword = Hash::check($request->password, $check->password);
                    if ($checkpassword) {
    
                        $userAgent = $request->header('User-Agent'); // User's User-Agent string
                        $ipAddress = $request->ip(); // User's IP address
                        DB::table('trace_users')->insert(['user_id' => $check->id, 'ip' => $ipAddress, 'headers' => $userAgent, 'created_at' => now()]);
    
    
    
    
                    
                      
                        // send otp 
                        $rand = rand( 111111, 999999);
                        // $rand =123456;
                        if($check->role  =='Car Jockey'){
                            $rand=222222;
                        }
                        // $rand = 222222;
                        $msg = urlencode(
                            $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
                        );
    
                        // return $check->phone ;
                        if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $check->phone . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {
    
                            // update the otp 
                            DB::table('users')->where('email', $request->email)->update(['otp' => $rand]);
                            return response()->json(['code' => 200, 'message' => 'Otp has been sent to your mobile']);
                        }
                    } else {
                        return response()->json(['code' => 402, 'message' => 'Wrong Password']);
                    }
                }
            }else{
                return response()->json(['code' => 403, 'message' => 'Your are blocked by unificars']);

            }
          
        } else {
            return response()->json(['code' => 403, 'message' => 'Email Address not Registerd']);
        }
    }
    public static function personalauth(Request $request)
    {

        if ($request->slug == 'aGFhYmhhaWtlc2lyaGk=') {
            if (session()->has('session_admin')) {
                return redirect('/admin/dashboard');
            } else {
                return view('admin/adminview');
            }
        } else {
            return abort('404');
        }
    }


    public static function personalauthcheck(Request $request)
    {
        $validate = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);


        // return $request->email;

        $check =  DB::table('users')->where('is_active',1)->where('email', $request->email)->first();

        if ($check) {
            if($check->role =='admin' || $check->role =='subadmin')

                $checkpassword = Hash::check($request->password, $check->password);
                if ($checkpassword) {

                    // $userAgent = $request->header('User-Agent'); // User's User-Agent string
                    // $ipAddress = $request->ip(); // User's IP address
                    // DB::table('trace_users')->insert(['user_id' => $check->id, 'ip' => $ipAddress, 'headers' => $userAgent, 'created_at' => now()]);




                    // send otp 
                    $rand = rand(111111, 999999);
                    // $rand =123456;

                    // $rand = 222222;
                    $msg = urlencode(
                        $rand . ' is the OTP to login to Unificars. OTP valid for one Trxn. or 5 mins only. Do not share it with anyone.'
                    );

                    // return $check->name;


                    if($check->role =='admin' ){
                        if($check->email == 'unifiwheelsltd@gmail.com'){
                            if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=918595529873&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34') && file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=919953400404&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34') && file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=919889988909&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')&& file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=918587040911&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')  && file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=919650898909&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {

                                // update the otp 
                                DB::table('users')->where('email', $request->email)->update(['otp' => $rand]);
                                return response()->json(['code' => 200, 'message' => 'Otp has been sent to your mobile']);
                            } 
                        }else{
                            if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $check->phone . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {

                                // update the otp 
                                DB::table('users')->where('email', $request->email)->update(['otp' => $rand]);
                                return response()->json(['code' => 200, 'message' => 'Otp has been sent to your mobile']);
                            } 
                        }
                        

                    }else{


                        // return $check->phone ;
                        if($check->role =='subadmin' ){
                            if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=91' . $check->phone . '&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {

                                // update the otp 
                                DB::table('users')->where('email', $request->email)->update(['otp' => $rand]);
                                return response()->json(['code' => 200, 'message' => 'Otp has been sent to your mobile']);
                            } 

                        }
                        // if($check->role =='subadmin' && $check->name =='Satyajit Gupta'  ){
                        //     if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=919871020964&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {

                        //         // update the otp 
                        //         DB::table('users')->where('email', $request->email)->update(['otp' => $rand]);
                        //         return response()->json(['code' => 200, 'message' => 'Otp has been sent to your mobile']);
                        //     } 

                        // }

                    }


                    // if (file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=918595529873&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34') && file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=919953400404&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34') && file_get_contents('https://api.msg91.com/api/v5/otp?template_id=63bd1551d6fc05688d0cd0e3&mobile=919889988909&authkey=386982AXMqYu972F63a0091fP1&otp=' . $rand . '&invisible=34')) {

                    //     // update the otp 
                    //     DB::table('users')->where('email', $request->email)->update(['otp' => $rand]);
                    //     return response()->json(['code' => 200, 'message' => 'Otp has been sent to your mobile']);
                    // } else {
                    //     return response()->json(['code' => 402, 'message' => 'Something went wrong']);
                    // }







                    // $arr = array('id' => $check->id, 'role' => $check->role, 'name' => $check->name, 'email' => $check->email,'branch_id'=>$check->branch_id);
                    // session()->put('session_admin', $arr);
                    // if (FacadesAuth::attempt(['email' => $check->email, 'password' =>$request->password])) {
                    //     return redirect('/admin/dashboard');
                    // }


                } else {
                    return response()->json(['code' => 402, 'message' => 'Wrong Password']);
                }
            
        } else {
            return response()->json(['code' => 403, 'message' => 'Email Address not Registerd']);
        }
    }

    public function adminveriifyotp(Request $request)
    {

        $validate = $request->validate([
            'email' => 'required',
            'otp' => 'required'
        ]);

        $check =  Auth::where('email', $request->email)->first();
        if ($check) {

            if ($request->otp == $check->otp) {

                $arr = array('id' => $check->id, 'role' => $check->role, 'name' => $check->name, 'email' => $check->email, 'branch_id' => $check->branch_id);
                session()->put('session_admin', $arr);


                // $userAgent = $request->header('User-Agent'); // User's User-Agent string
                // $ipAddress = $request->ip(); // User's IP address
                // DB::table('trace_users')->insert(['user_id' => $check->id, 'ip' => $ipAddress, 'headers' => $userAgent, 'created_at' => now()]);




                // send otp 
            


                    // update the otp 
                    DB::table('users')->where('email', $request->email)->update(['is_verified' => $request->otp]);
                    return response()->json(['code' => 200, 'message' => 'Otp  verified succussfully!']);
                







                // $arr = array('id' => $check->id, 'role' => $check->role, 'name' => $check->name, 'email' => $check->email,'branch_id'=>$check->branch_id);
                // session()->put('session_admin', $arr);
                // if (FacadesAuth::attempt(['email' => $check->email, 'password' =>$request->password])) {
                //     return redirect('/admin/dashboard');
                // }


            } else {
                return response()->json(['code' => 405, 'message' => 'Wrong OTP']);
            }
        } else {
            return response()->json(['code' => 403, 'message' => 'Email Address not Registerd']);
        }
    }

    public function directLogin(Request $request)
    {
        $check = Auth::listwhere($request->id);
        $arr = array('id' => $check->id, 'role' => $check->role, 'name' => $check->name, 'email' => $check->email, 'branch_id' => $check->branch_id);
        session()->put('session_admin', $arr);

        if (FacadesAuth::attempt(['email' => $check->email, 'password' => $request->password])) {
            return redirect('/admin/dashboard');
        }

        // $url = "https://unificars.com";

        return redirect('/admin/dashboard');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public static function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public static function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public static function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public static function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public static function destroy($id)
    {
        //
    }
}
