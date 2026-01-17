<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ListingReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListingReportController extends Controller
{
    public function store(Request $request, $listingId)
    {
        $validated = $request->validate([
            'listing_not_genuine'    => 'nullable|boolean',
            'seller_not_contactable' => 'nullable|boolean',
            'photos_not_visible'     => 'nullable|boolean',
            'car_details_mismatch'   => 'nullable|boolean',
            'car_sold'               => 'nullable|boolean',
            'other_issue'            => 'nullable|boolean',
            'message'                => 'nullable|string|max:100',
        ]);

        // At least one reason must be selected
        if (!collect($validated)->except('message')->contains(true)) {
            return response()->json([
                'success' => false,
                'message' => 'Please select at least one issue'
            ], 422);
        }

        $report = ListingReport::create([
            'listing_id' => $listingId,
            'user_id' => auth()->user()->id, 
            'listing_not_genuine'    => $validated['listing_not_genuine'] ?? 0,
            'seller_not_contactable' => $validated['seller_not_contactable'] ?? 0,
            'photos_not_visible'     => $validated['photos_not_visible'] ?? 0,
            'car_details_mismatch'   => $validated['car_details_mismatch'] ?? 0,
            'car_sold'               => $validated['car_sold'] ?? 0,
            'other_issue'            => $validated['other_issue'] ?? 0,
            'message'     => $validated['message'] ?? null,
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Report submitted successfully',
            'data'    => $report
        ], 201);
    }
}
