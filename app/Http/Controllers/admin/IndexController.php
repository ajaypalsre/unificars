<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Session;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use App\Models\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;



class IndexController extends Controller
{
    const ALLOWED_ADMIN_PHONES = [
        '9650898909',
        '9889988909',
        '8587040911',
        '9953400404',
        
    ];

    public static function index()
    {
        if (session()->has('session_admin')) {
            return redirect('/admin/dashboard');
        } else {
            return view('admin/index');
        }
    }

    private static function sendMobileOtp($user)
    {
        // 1. Generate OTP
        $otp = rand(100000, 999999);

        // 2. Update User with OTP and Expiry
        DB::table('users')->where('id', $user->id)->update([
            'otp' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(5)
        ]);

        // 3. Send OTP via MSG91
        $url = config('services.msg91.api_url', 'https://api.msg91.com/api/v5/otp')
            . '?template_id=' . config('services.msg91.template_id')
            . '&mobile=' . config('services.msg91.country_code', '91') . $user->phone
            . '&authkey=' . config('services.msg91.auth_key')
            . '&otp=' . $otp;

        $response = @file_get_contents($url);

        if ($response) {
            return response()->json([
                'code' => 200,
                'message' => 'OTP sent successfully to ' . $user->phone
            ]);
        } else {
            return response()->json(['code' => 401, 'message' => 'Failed to send OTP']);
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
        // Validate Phone instead of Email/Password
        $request->validate([
            'phone' => 'required|numeric|digits:10'
        ]);

        // Check if user exists with this phone number
        $check = DB::table('users')
            ->where('phone', $request->phone)
            ->where('active_status', 0) // Ensure active
            ->first();

        if ($check) {

            // Check if phone number is allowed for admin login
            // if (!in_array($request->phone, self::ALLOWED_ADMIN_PHONES)) {
            //     return response()->json(['code' => 403, 'message' => 'This number is not authorized for Admin login']);
            // }

            // Allow if phone is in allowed list OR if user has admin/subadmin role
            if (!in_array($request->phone, self::ALLOWED_ADMIN_PHONES) && !in_array($check->role, ['admin', 'subadmin'])) {
                return response()->json(['code' => 403, 'message' => 'This number is not authorized for Admin/Subadmin login']);
            }


            // Send OTP
            return self::sendMobileOtp($check);

        } else {
            return response()->json(['code' => 403, 'message' => 'Mobile Number not Registered']);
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
            'phone' => 'required|numeric'
        ]);

        $check = DB::table('users')
            ->where('active_status', 0)
            ->where('phone', $request->phone)
            ->first();

        if ($check) {

            // Check if phone number is allowed for admin login
            if (!in_array($request->phone, self::ALLOWED_ADMIN_PHONES)) {
                return response()->json(['code' => 403, 'message' => 'This number is not authorized for Admin login']);
            }

            if ($check->role == 'admin' || $check->role == 'subadmin') {
                return self::sendMobileOtp($check);
            } else {
                return response()->json(['code' => 403, 'message' => 'Unauthorized role']);
            }
        } else {
            return response()->json(['code' => 403, 'message' => 'Mobile Number not Registered']);
        }
    }

    public function adminveriifyotp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric|digits:10',
            'otp' => 'required|numeric'
        ]);

        $check = Auth::where('phone', $request->phone)->first();

        if ($check) {
            // Verify OTP and Expiry
            if ($check->otp == $request->otp) {

                if (Carbon::now()->greaterThan($check->otp_expires_at)) {
                    return response()->json(['code' => 405, 'message' => 'OTP Expired']);
                }

                // Mark as verified (optional, based on your schema)
                // DB::table('users')->where('id', $check->id)->update(['is_verified' => 1]);

                // Create Session Data
                $arr = [
                    'id' => $check->id,
                    'role' => $check->role,
                    'name' => $check->name,
                    'email' => $check->email,
                    'branch_id' => $check->branch_id,
                    'phone' => $check->phone // Add phone to session
                ];

                session()->put('session_admin', $arr);

                // Log the user in
                FacadesAuth::loginUsingId($check->id);

                return response()->json(['code' => 200, 'message' => 'OTP verified successfully!']);
            } else {
                return response()->json(['code' => 405, 'message' => 'Wrong OTP']);
            }
        } else {
            return response()->json(['code' => 403, 'message' => 'Mobile Number not Registered']);
        }
    }

}
