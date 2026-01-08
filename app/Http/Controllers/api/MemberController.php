<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
    public function stats(Request $request)
    {
        $customerId = Auth::id(); // logged in customer

        $total = Car::where('customer_id', $customerId)->count();
        $approved = Car::where('customer_id', $customerId)
            ->where('status', 'approved')->count();
        $pending  = Car::where('customer_id', $customerId)
            ->where('status', 'pending')->count();
        $rejected = Car::where('customer_id', $customerId)
            ->where('status', 'rejected')->count();

        return response()->json([
            'total_listings' => $total,
            'approved'       => $approved,
            'pending'        => $pending,
            'rejected'       => $rejected,
        ]);
    }

    /**
     * Get all cars for logged-in customer
     */
    public function myCars(Request $request)
    {
        $customerId = Auth::id(); // logged-in customer

        $cars = Car::where('customer_id', $customerId)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'message' => 'Customer car listings retrieved successfully',
            'data' => $cars
        ]);
    }
}
