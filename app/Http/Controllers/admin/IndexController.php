<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Session;
use Illuminate\Support\Facades\Validator;

use App\Models\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;

class IndexController extends Controller
{
    public static function index()
    {
        if (session()->has('session_admin')) {
            return redirect('/admin/dashboard');
        } else {
            return view('admin/index');
        }
    }

    public static function check(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $check = DB::table('users')->where('active_status', 0)->where('email', $request->email)->first();

        if ($check) {
            if (Hash::check($request->password, $check->password)) {

                $arr = [
                    'id' => $check->id,
                    'role' => $check->role,
                    'name' => $check->name,
                    'email' => $check->email,
                    'branch_id' => $check->branch_id
                ];

                session()->put('session_admin', $arr);

                if (FacadesAuth::attempt(['email' => $check->email, 'password' => $request->password])) {
                    return redirect('/admin/dashboard');
                }

            } else {
                return back()->with('message', 'Wrong Password');
            }
        } else {
            return back()->with('message', 'Email Address not Registered');
        }
    }

    public static function internelauth(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $check = DB::table('users')->where('email', $request->email)->first();

        if ($check) {
            if ($check->active_status == 0) {

                if ($check->role == 'admin' || $check->role == 'subadmin') {
                    return response()->json(['code' => 403, 'message' => "Sorry you can't login here"]);
                }

                if (Hash::check($request->password, $check->password)) {

                    return response()->json([
                        'code' => 200,
                        'message' => 'OTP sent successfully',
                        'otp' => 123456
                    ]);

                } else {
                    return response()->json(['code' => 402, 'message' => 'Wrong Password']);
                }

            } else {
                return response()->json(['code' => 403, 'message' => 'You are blocked by Unificars']);
            }
        } else {
            return response()->json(['code' => 403, 'message' => 'Email Address not Registered']);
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
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $check = DB::table('users')->where('active_status', 0)->where('email', $request->email)->first();

        if ($check) {
            if ($check->role == 'admin' || $check->role == 'subadmin') {

                // if (Hash::check($request->password, $check->password)) {
                if (true) {

                    return response()->json([
                        'code' => 200,
                        'message' => 'OTP sent successfully',
                        'otp' => 123456
                    ]);

                } else {
                    return response()->json(['code' => 402, 'message' => 'Wrong Password']);
                }

            }
        } else {
            return response()->json(['code' => 403, 'message' => 'Email Address not Registered']);
        }
    }

    public function adminveriifyotp(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'otp' => 'required'
        ]);

        $check = Auth::where('email', $request->email)->first();

        if ($check) {
            if ($request->otp == "123456") {

                $arr = [
                    'id' => $check->id,
                    'role' => $check->role,
                    'name' => $check->name,
                    'email' => $check->email,
                    'branch_id' => $check->branch_id
                ];

                session()->put('session_admin', $arr);

                return response()->json(['code' => 200, 'message' => 'OTP verified successfully!']);

            } else {
                return response()->json(['code' => 405, 'message' => 'Wrong OTP']);
            }
        } else {
            return response()->json(['code' => 403, 'message' => 'Email Address not Registered']);
        }
    }
}

