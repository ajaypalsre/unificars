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

        // Only create customer with phone
        $customer = Customer::firstOrCreate(
            ['phone' => $phone]
        );

        // Generate OTP
        $otp = rand(100000, 999999);

        CustomerOtp::create([
            'phone' => $phone,
            'otp' => $otp,
            'expires_at' => now()->addMinutes(5),
        ]);

        // Send OTP via MSG91
        $url = config('services.msg91.api_url')
            . '?template_id=' . config('services.msg91.template_id')
            . '&mobile=' . config('services.msg91.country_code') . $phone
            . '&authkey=' . config('services.msg91.auth_key')
            . '&otp=' . $otp
            . '&invisible=34';

        $response = \Illuminate\Support\Facades\Http::get($url);

        if ($response->successful()) {
            return response()->json([
                'code' => 200,
                'otp' => $otp,
                'message' => 'OTP sent successfully',
                'is_new_customer' => $customer->wasRecentlyCreated
            ]);
        }

        return response()->json([
            'code' => 401,
            'message' => 'Failed to send OTP'
        ]);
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
            'token' => $token,
            'customer' => $customer
        ]);
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\Customer $customer */
        $customer = auth()->user();

        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'city' => 'nullable|string|max:100',
            'note' => 'nullable|string|max:500',
        ]);

        $customer->update([
            'name' => $request->name,
            'email' => $request->email,
            'city' => $request->city,
            'note' => $request->note,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'customer' => $customer
        ]);
    }

    public function logout(Request $request)
    {
        $customer = $request->user('customer');

        $customer->currentAccessToken()->delete();
        // $customer->tokens()->delete();   if you want logout from all devices

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ]);
    }



}
