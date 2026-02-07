<?php
namespace App\Http\Controllers\api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use App\Models\CarLead;
use App\Services\NotificationService;

class CarLeadController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * API 1: Create a new car lead (Public API)
     * POST /api/car-leads/create
     */
    public function createCarLead(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'make_your_offer' => 'required|integer',
            'mobile' => 'required|digits:10',
            'state' => 'nullable|string|max:255',
            'car_id' => 'nullable|exists:cars,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'code' => 401,
                'message' => $validator->errors()->toArray()
            ]);
        }

        // Check if authenticated user is trying to inquire about their own car
        if ($request->car_id && auth()->check()) {
            $car = \App\Models\Car::find($request->car_id);

            if ($car && $car->customer_id == auth()->id()) {
                return response()->json([
                    'code' => 400,
                    'message' => 'You cannot make an inquiry on your own listed car.'
                ]);
            }
        }

        // Generate OTP
        $rand = rand(111111, 999999);
        // Prepare data
        $data = [
            'name' => $request->name,
            'make_your_offer' => $request->make_your_offer,
            'mobile' => $request->mobile,
            'state' => $request->state,
            'car_id' => $request->car_id,
            'otp' => $rand,
            'is_verify' => 0,
            'expires_at' => now()->addMinutes(5),
        ];
        // Send OTP via MSG91
        $msg = urlencode(
            $rand . ' is the OTP to verify your lead on Unificars. OTP valid for one transaction or 5 mins only. Do not share it with anyone.'
        );

        $url = config('services.msg91.api_url')
            . '?template_id=' . config('services.msg91.template_id')
            . '&mobile=' . config('services.msg91.country_code') . $request->mobile
            . '&authkey=' . config('services.msg91.auth_key')
            . '&otp=' . $rand
            . '&invisible=34';

        Http::get($url);
        // Insert car lead
        $inserted = CarLead::create($data);
        if ($inserted) {
            // Send notification to car owner
            if ($request->car_id) {
                $car = \App\Models\Car::find($request->car_id);
                if ($car && $car->customer_id) {
                    $carName = $car->name ?? 'a car';
                    $customerName = $request->name ?? 'Anonymous';
                    $this->notificationService->create(
                        $car->customer_id,
                        \App\Models\Notification::TYPE_CAR_LEAD_CREATED,
                        'New Car Lead Inquiry!',
                        "You have a new inquiry from {$customerName} ({$request->mobile}) for {$carName}.",
                        [
                            'car_id' => $request->car_id,
                            'car_name' => $carName,
                            'customer_name' => $customerName,
                            'mobile' => $request->mobile
                        ]
                    );
                }
            }

            return response()->json([
                'code' => 200,
                'message' => 'Car lead created successfully. OTP sent to your mobile.'
            ]);
        } else {
            return response()->json([
                'code' => 400,
                'message' => 'Something went wrong. Please try again.',
                'otp' => $rand,
            ]);
        }
    }
    /**
     * API 2: Verify OTP for the car lead
     * POST /api/car-leads/verify-otp
     */
    public function verifyCarLeadOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required',
            'mobile' => 'required|digits:10',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 401,
                'message' => $validator->errors()->toArray()
            ]);
        }
        // Get the latest car lead for this mobile number
        $carLead = CarLead::where('mobile', $request->mobile)
            ->orderBy('id', 'desc')
            ->first();
        if (!$carLead) {
            return response()->json([
                'code' => 404,
                'message' => 'Car lead not found.'
            ]);
        }
        // Check if OTP is already used
        if ($carLead->is_verify == 1) {
            return response()->json([
                'code' => 400,
                'message' => 'OTP already used and expired.'
            ]);
        }

        // Check if OTP is expired
        if ($carLead->expires_at && $carLead->expires_at < now()) {
            return response()->json([
                'code' => 400,
                'message' => 'OTP has expired. Please request a new one.'
            ]);
        }

        // Verify OTP
        if ($carLead->otp == $request->otp) {
            $carLead->is_verify = 1;
            $carLead->verify_otp = $request->otp;
            $carLead->save();
            return response()->json([
                'code' => 200,
                'message' => 'OTP verified successfully. Our team will contact you shortly!'
            ]);
        } else {
            return response()->json([
                'code' => 400,
                'message' => 'Incorrect OTP.'
            ]);
        }
    }
    /**
     * API 3: Get all car leads for admin (Admin API)
     * GET /api/admin/car-leads
     * Query Parameters:
     * - per_page: Number of records per page (default: 20, max: 100)
     * - page: Page number (default: 1)
     * - is_verify: Filter by verification status (0 or 1)
     * - mobile: Search by mobile number
     * - make_your_offer: Search by offer amount
     */
    public function adminGetCarLeads(Request $request)
    {
        // Get pagination parameters
        $perPage = $request->input('per_page', 20); // Default 20 records per page
        $perPage = min($perPage, 100); // Maximum 100 records per page
        $perPage = max($perPage, 1); // Minimum 1 record per page

        // Build query with eager loading
        $query = CarLead::with('car')->orderBy('id', 'desc');

        // Optional: Filter by verification status
        if ($request->has('is_verify')) {
            $query->where('is_verify', $request->is_verify);
        }

        // Optional: Search by mobile
        if ($request->has('mobile')) {
            $query->where('mobile', 'like', '%' . $request->mobile . '%');
        }

        // Optional: Search by make_your_offer
        if ($request->has('make_your_offer')) {
            $query->where('make_your_offer', $request->make_your_offer);
        }

        // Paginate results
        $leads = $query->paginate($perPage);

        return response()->json([
            'code' => 200,
            'message' => 'Car leads retrieved successfully',
            'data' => $leads->items(),
            'pagination' => [
                'total' => $leads->total(),
                'per_page' => $leads->perPage(),
                'current_page' => $leads->currentPage(),
                'last_page' => $leads->lastPage(),
                'from' => $leads->firstItem(),
                'to' => $leads->lastItem(),
                'next_page_url' => $leads->nextPageUrl(),
                'prev_page_url' => $leads->previousPageUrl(),
            ]
        ]);
    }
    /**
     * API 4: Get verified car leads for public (Public API)
     * GET /api/car-leads
     * Query Parameters:
     * - per_page: Number of records per page (default: 20, max: 100)
     * - page: Page number (default: 1)
     * - car_id: Filter by specific car ID
     */
    public function publicGetCarLeads(Request $request)
    {
        // Get pagination parameters
        $perPage = $request->input('per_page', 20); // Default 20 records per page
        $perPage = min($perPage, 100); // Maximum 100 records per page
        $perPage = max($perPage, 1); // Minimum 1 record per page

        // Only return verified car leads for cars listed by the authenticated user
        $query = CarLead::with('car')
            ->where('is_verify', 1)
            ->whereHas('car', function ($q) {
                $q->where('customer_id', auth()->id());
            })
            ->orderBy('id', 'desc');

        // Optional: Filter by car_id
        if ($request->has('car_id')) {
            $query->where('car_id', $request->car_id);
        }

        // Paginate results
        $carLeads = $query->paginate($perPage);

        return response()->json([
            'code' => 200,
            'message' => 'Verified car leads retrieved successfully',
            'data' => $carLeads->items(),
            'pagination' => [
                'total' => $carLeads->total(),
                'per_page' => $carLeads->perPage(),
                'current_page' => $carLeads->currentPage(),
                'last_page' => $carLeads->lastPage(),
                'from' => $carLeads->firstItem(),
                'to' => $carLeads->lastItem(),
                'next_page_url' => $carLeads->nextPageUrl(),
                'prev_page_url' => $carLeads->previousPageUrl(),
            ]
        ]);
    }
}