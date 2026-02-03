<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\InspectionRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class InspectionRequestController extends Controller
{
    /**
     * Display a listing of inspection requests.
     */
    public function index()
    {
        $requests = InspectionRequest::with('customer')->orderBy('created_at', 'desc')->get();
        return view('admin.inspection_requests.index', compact('requests'));
    }

    /**
     * Upload the inspection report (PDF).
     */
    public function uploadReport(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'report_file' => 'required|mimes:pdf|max:10240', // PDF only, Max 10MB
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $inspectionRequest = InspectionRequest::find($id);

        if (!$inspectionRequest) {
            return redirect()->back()->with('error', 'Request not found.');
        }

        try {
            if ($request->hasFile('report_file')) {
                // Store file in 'inspection-reports' directory on 's3' disk
                $path = $request->file('report_file')->store('inspection-reports', 's3');

                // Get the full URL
                $url = Storage::disk('s3')->url($path);

                // Update record with the S3 URL
                $inspectionRequest->report_file = $url;
                $inspectionRequest->status = 'completed';
                $inspectionRequest->save();

                return redirect()->back()->with('success', 'Report uploaded successfully.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
        }

        return redirect()->back()->with('error', 'No file uploaded.');
    }
}
