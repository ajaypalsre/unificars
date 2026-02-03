<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InspectionRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class InspectionRequestController extends Controller
{
    /**
     * User API: Submit an inspection request
     */
    public function store(Request $request)
    {
        // Validate the input
        $validator = Validator::make($request->all(), [
            'regNo' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        try {
            // Create the request tagged to the logged-in user
            $inspectionRequest = InspectionRequest::create([
                'customer_id' => Auth::id(),
                'reg_no' => $request->regNo,
                'status' => 'pending'
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Inspection report request submitted successfully.',
                'data' => $inspectionRequest
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * User API: Get logged-in user's inspection requests
     */
    public function userIndex()
    {
        $requests = InspectionRequest::where('customer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $requests
        ], 200);
    }

    /**
     * User API: Get a specific inspection request by ID
     */
    public function show($id)
    {
        $inspectionRequest = InspectionRequest::where('id', $id)
            ->where('customer_id', Auth::id())
            ->first();

        if (!$inspectionRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'Request not found or unauthorized'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $inspectionRequest
        ], 200);
    }

    /**
     * Admin API: List all inspection requests
     */
    public function index()
    {
        // Fetch requests with customer details, newest first
        $requests = InspectionRequest::with('customer')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data' => $requests
        ], 200);
    }

    /**
     * Admin API: Upload the inspection report (PDF only)
     */
    public function uploadReport(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'report_file' => 'required|mimes:pdf|max:10240', // PDF only, Max 10MB
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()
            ], 422);
        }

        $inspectionRequest = InspectionRequest::find($id);

        if (!$inspectionRequest) {
            return response()->json([
                'status' => 'error',
                'message' => 'Request not found'
            ], 404);
        }

        try {
            if ($request->hasFile('report_file')) {
                // Store file in 'inspection-reports' directory on 's3' disk
                $path = $request->file('report_file')->store('inspection-reports', 's3');

                // Get the full URL (Ensure your S3 bucket is public or you have configured the domain)
                $url = Storage::disk('s3')->url($path);

                // Update record with the S3 URL
                $inspectionRequest->report_file = $url;
                $inspectionRequest->status = 'completed';
                $inspectionRequest->save();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Report uploaded successfully.',
                    'data' => $inspectionRequest
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }
}
