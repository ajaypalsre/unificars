<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerOtp;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;



class CustomerAuthController extends Controller
{
    public function sendOtp(Request $request)
{
    $request->validate([
        'phone' => 'required|string'
    ]);

    $phone = trim($request->phone);

    // Ensure customer exists
    $customer = Customer::firstOrCreate(
        ['phone' => $phone],
        ['name' => $request->name] 
    );

    // Generate OTP
    $otp = rand(100000, 999999);

    // Store OTP in DB
    CustomerOtp::create([
        'phone' => $phone,
        'otp' => $otp,
        'expires_at' => now()->addMinutes(5),
    ]);

    // MSG91 URL
    $url = 'https://api.msg91.com/api/v5/otp?template_id='
        . env('MSG91_TEMPLATE_ID')
        . '&mobile=91' . $phone
        . '&authkey=' . env('MSG91_AUTH_KEY')
        . '&otp=' . $otp
        . '&invisible=34';

    $response = file_get_contents($url);

    if ($response) {
        return response()->json([
            'code' => 200,
            'status' => 'OTP sent to your mobile',
            'customer' => $customer // optional, to see the customer
        ]);
    } else {
        return response()->json([
            'code' => 401,
            'status' => 'Failed to send OTP'
        ]);
    }
}



    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string'
        ]);

        $otp = CustomerOtp::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otp) {
            return response()->json([
                'message' => 'Invalid or expired OTP'
            ], 401);
        }

        $otp->update(['is_used' => true]);

        $customer = Customer::where('phone', $request->phone)->first();

        if (!$customer) {
            return response()->json([
                'message' => 'Customer not found'
            ], 404);
        }


        $customer->update([
            'phone_verified_at' => now()
        ]);

        //  Log in the customer
        Auth::login($customer);

        //  Generate a plain text token for API access
        $token = $customer->createToken('CustomerApp')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,   // <-- this is now a string
            'customer' => $customer
        ]);
    }
}
