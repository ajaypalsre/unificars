<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerOtp;
use App\Models\RcData;
use App\Services\RcDataService;
use Illuminate\Support\Facades\Auth;


class RcVerificationController extends Controller
{
    /**
     * Send OTP for RC verification
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
        ]);

        $phone = trim($request->phone);

        // Create customer if not exists
        $customer = Customer::firstOrCreate([
            'phone' => $phone
        ]);

        // Invalidate previous OTPs
        CustomerOtp::where('phone', $phone)
            ->where('is_used', false)
            ->update(['is_used' => true]);

        // Generate new OTP
        $otp = rand(100000, 999999);

        CustomerOtp::create([
            'phone' => $phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(5),
        ]);

        $url = config('services.msg91.api_url', 'https://api.msg91.com/api/v5/otp') . '?template_id='
            . config('services.msg91.template_id')
            . '&mobile=' . config('services.msg91.country_code', '91') . $phone
            . '&authkey=' . config('services.msg91.auth_key')
            . '&otp=' . $otp;

        $response = @file_get_contents($url);

        if ($response) {
            return response()->json([
                'status' => true,
                'otp' => $otp,
                'message' => 'OTP sent successfully',
                'is_new_customer' => $customer->wasRecentlyCreated
            ]);
        }

        return response()->json([
            'status' => false,
            'message' => 'Failed to send OTP'
        ], 401);
    }

    /**
     * Verify OTP and RC data
     */
    public function verifyOtp(Request $request, RcDataService $rcDataService)
    {
        $request->validate([
            'phone' => ['required', 'regex:/^[6-9]\d{9}$/'],
            'otp' => ['required', 'digits:6'],
            'regNo' => ['required', 'string'],
        ]);

        // Verify OTP only from customer_otps table
        $otp = CustomerOtp::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$otp) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired OTP'
            ], 401);
        }

        // Mark OTP as used
        $otp->update(['is_used' => true]);



        // Fetch customer
        $customer = Customer::where('phone', $request->phone)->first();

        //  Log in the customer
        Auth::login($customer);

        //  Generate a plain text token for API access
        $token = $customer->createToken('CustomerApp')->plainTextToken;

        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Customer not found'
            ], 404);
        }

        // Fetch RC data using service (DB first, API fallback)
        try {
            $rcData = $rcDataService->getByRegNo($request->regNo);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Unable to fetch RC data: ' . $e->getMessage()
            ], 404);
        }

        // Keep phone_verified_at logic
        $customer->update([
            'phone_verified_at' => now()
        ]);

        return response()->json([
            'status' => true,
            'token' => $token,
            'message' => 'Customer verified successfully',
            'data' => $rcData
        ]);
    }
}
