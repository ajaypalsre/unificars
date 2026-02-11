<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\Services\NotificationService;
use App\Models\WishList;



class CarController extends Controller
{
    // public function index()
    // {
    //     return view('admin.listings.list');
    // }

    public function index(Request $request)
    {
        $query = Car::with('customer');
        // Search functionality
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('details->regNo', 'LIKE', "%{$search}%")
                ->orWhere('details->model', 'LIKE', "%{$search}%")
                ->orWhereHas('customer', function ($q) use ($search) {
                    $q->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('phone', 'LIKE', "%{$search}%");
                });
        }
        $cars = $query->latest()->paginate(10);

        // Convert S3 image paths to objects with Path and URL
        $cars->getCollection()->transform(function ($car) {
            if ($car->images && is_array($car->images)) {
                $car->images = collect($car->images)->map(function ($img) {
                    return [
                        'path' => $img,
                        'url' => Storage::disk('s3')->temporaryUrl($img, now()->addMinutes(60))
                    ];
                })->toArray();
            }
            return $car;
        });

        return view('admin.listings.index', compact('cars'));
    }
    /**
     * Update car listing status.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $car = Car::findOrFail($id);
        $car->status = $request->status;
        $car->save();

        return redirect()->back()->with('success', 'Car listing status updated successfully.');
    }

    /**
     * Update car listing details.
     */
    public function updateDetails(Request $request, $id)
    {
        $request->validate([
            'details' => 'nullable|array',
            'cover_image' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,jpg,png,gif|max:5120',
            'keep_images' => 'nullable|array',
        ]);
        $car = Car::findOrFail($id);

        // Merge existing details with new details
        if ($request->has('details')) {
            $inputDetails = $request->details;
            $currentDetails = $car->details ?? [];

            // Using array_replace_recursive to preserve nested structure (rc_data, user_data)
            // and merge new values from request
            $mergedDetails = array_replace_recursive($currentDetails, $inputDetails);

            // Clean up duplicates and track edited fields
            $editedFields = $currentDetails['edited_fields'] ?? [];

            // Helper function to check and track changes
            $trackChanges = function ($inputData, $currentData, $prefix = '') use (&$editedFields) {
                if (!is_array($inputData))
                    return;

                foreach ($inputData as $key => $newValue) {
                    $currentValue = $currentData[$key] ?? null;
                    // Strict comparison might be too strict for form inputs, loose comparison preferred
                    // Normalize to strings for comparison to avoid type mismatches (e.g. integer vs string)
                    $strNew = is_null($newValue) ? '' : (string) $newValue;
                    $strCurrent = is_null($currentValue) ? '' : (string) $currentValue;

                    if ($strNew !== $strCurrent) {
                        // We track the leaf key name. 
                        // If multiple sections use the same key (unlikely in this schema but possible), 
                        // capturing the key name is enough for the frontend `setValueSmart` which keys off the property name.
                        // If we needed section specificity, we'd store "rc_data.regNo". 
                        // But setValueSmart currently checks `if (details.edited_fields.includes(key))` where key is "regNo".
                        if (!in_array($key, $editedFields)) {
                            $editedFields[] = $key;
                        }
                    }
                }
            };

            if (isset($inputDetails['rc_data'])) {
                $trackChanges($inputDetails['rc_data'], $currentDetails['rc_data'] ?? [], 'rc_data');
                // Remove duplicate root keys
                foreach (array_keys($inputDetails['rc_data']) as $key) {
                    if (array_key_exists($key, $mergedDetails)) {
                        unset($mergedDetails[$key]);
                    }
                }
            }
            if (isset($inputDetails['user_data'])) {
                $trackChanges($inputDetails['user_data'], $currentDetails['user_data'] ?? [], 'user_data');
                // Remove duplicate root keys
                foreach (array_keys($inputDetails['user_data']) as $key) {
                    if (array_key_exists($key, $mergedDetails)) {
                        unset($mergedDetails[$key]);
                    }
                }
            }

            // Handle root level simple fields if any involved in future
            $rootKeys = array_diff_key($inputDetails, ['rc_data' => 1, 'user_data' => 1]);
            $trackChanges($rootKeys, $currentDetails, 'root');

            $mergedDetails['edited_fields'] = $editedFields;
            $car->details = $mergedDetails;
        }

        // Handle Images
        $existingImages = $car->images ?? [];
        if (is_string($existingImages))
            $existingImages = json_decode($existingImages, true) ?? [];

        // Items to keep (paths)
        $keepImages = $request->keep_images ?? [];

        // 1. Delete images that are NOT in keepImages
        // existingImages is simple array of paths ["cars/1.jpg", "cars/2.jpg"]
        // keepImages is array of paths ["cars/1.jpg"]
        $imagesToDelete = array_diff($existingImages, $keepImages);
        foreach ($imagesToDelete as $imgToDelete) {
            Storage::disk('s3')->delete($imgToDelete);
        }

        // 2. Upload new images
        $finalImages = $keepImages;
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $path = Storage::disk('s3')->putFileAs('cars', $file, $filename);
                $finalImages[] = $path;
            }
        }

        $car->images = array_values($finalImages);
        // Update cover image if provided
        if ($request->has('cover_image')) {
            $details = $car->details ?? [];
            $details['cover_image'] = $request->cover_image;
            $car->details = $details;
        }

        $car->save();

        return redirect()->back()->with('success', 'Car details updated successfully.');
    }
    /**
     * Update car listing status with reason.
     */
    public function updateStatusWithReason(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'reason' => 'nullable|string|max:500',
        ]);
        $car = Car::findOrFail($id);
        $car->status = $request->status;

        // Store reason in details column
        $details = $car->details ?? [];
        $details['status_reason'] = $request->reason;
        $details['status_updated_at'] = now()->toDateTimeString();
        $details['status_updated_by'] = auth()->user()->name ?? 'Admin';

        $car->details = $details;
        $car->save();

        // TRIGGER NOTIFICATIONS
        $notificationService = app(NotificationService::class);
        $carName = $car->details['brand'] ?? 'Your car';
        if (isset($car->details['model'])) {
            $carName .= ' ' . $car->details['model'];
        }

        // Send appropriate notification based on status
        if ($request->status === 'approved') {
            $notificationService->listingApproved(
                $car->customer_id,
                $car->id,
                $carName
            );
        } elseif ($request->status === 'rejected') {
            $notificationService->listingRejected(
                $car->customer_id,
                $car->id,
                $carName,
                $request->reason
            );
        }
        // END NOTIFICATION TRIGGERS
        return redirect()->back()->with('success', 'Car status updated successfully.');
    }

    public function create()
    {
        return view('admin.listings.add', [
            'brands' => Brand::all()
        ]);
    }

    public function store(Request $request)
    {
        // Increase execution time limit for handling multiple large image uploads
        set_time_limit(300);

        $request->validate([
            'images' => 'required|array|min:1|max:15',
            'images.*' => 'required|image|mimes:jpeg,jpg,png,gif,webp,jfif|max:5120',
            'details' => 'nullable|array',
        ]);

        // ---------------------------------------------------------
        // CUSTOM VALIDATION: Check for duplicate Registration Number
        // ---------------------------------------------------------
        $inputDetails = $request->input('details', []);

        // Extract regNo from the input details (nested under rc_data)
        $regNo = $inputDetails['rc_data']['regNo'] ?? null;

        if ($regNo) {
            // Check if any existing car has the same regNo
            // user_data provided: {"rc_data":{"regNo":"UP12AB9999"...}...}
            // We use JSON path querying: details->rc_data->regNo
            $exists = Car::where('details->rc_data->regNo', $regNo)->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'Car with this Registration Number already exists.',
                    'error' => 'Duplicate regNo: ' . $regNo
                ], 422); // 422 Unprocessable Entity
            }
        }
        // ---------------------------------------------------------


        $imageData = [];

        // Upload images to S3
        foreach ($request->file('images') as $file) {
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // PRIVATE UPLOAD
            $path = Storage::disk('s3')->putFileAs(
                'cars',
                $file,
                $name
            );

            $imageData[] = $path;
        }

        // Create car and get the instance directly (no need for additional query)
        $car = Car::create([
            'customer_id' => auth()->id(),
            'details' => $request->details ?? [],
            'images' => $imageData,
            'status' => 'pending',
        ]);

        // Trigger notification using the created car instance
        try {
            $notificationService = app(NotificationService::class);
            $carName = $car->details['brand'] ?? 'Your car';
            if (isset($car->details['model'])) {
                $carName .= ' ' . $car->details['model'];
            }

            $notificationService->carListed(
                auth()->id(),
                $car->id,
                $carName
            );
        } catch (\Exception $e) {
            // Log notification errors but don't fail the request
            Log::warning('Failed to send car listing notification', [
                'car_id' => $car->id,
                'error' => $e->getMessage()
            ]);
        }

        return response()->json([
            'message' => 'Car listing submitted successfully',
            'car_id' => $car->id
        ], 201);
    }

    public function edit(Car $car)
    {
        if ($car->status === 'approved') {
            abort(403);
        }

        return view('admin.listings.edit', [
            'car' => $car,
            'brands' => Brand::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $car = Car::findOrFail($id);

        if ($car->status === 'approved') {
            abort(403);
        }

        $request->validate([
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,jpg,png,gif,webp,jfif|max:5120',
            'keep_images' => 'nullable|array',
            'keep_images.*' => 'string',
            'details' => 'nullable|array',
        ]);

        if ($request->has('details')) {
            $car->details = array_merge($car->details ?? [], $request->details);
        }

        $keepImages = $request->keep_images ?? [];
        $newImages = $request->file('images', []);
        $existing = $car->images ?? [];

        if (count($keepImages) + count($newImages) < 1 || count($keepImages) + count($newImages) > 15) {
            return response()->json(['message' => 'Images count invalid'], 422);
        }

        foreach (array_diff($existing, $keepImages) as $img) {
            Storage::disk('s3')->delete($img);
        }

        $imageData = $keepImages;

        foreach ($newImages as $file) {
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $imageData[] = Storage::disk('s3')->putFileAs(
                'cars',
                $file,
                $name
            );
        }

        $car->images = $imageData;
        $car->save();

        return response()->json([
            'message' => 'Car listing updated successfully'
        ]);
    }

    public function destroy(Car $car)
    {
        try {
            $car->delete();

            return response()->json([
                'message' => 'Car deleted successfully'
            ]);
        } catch (QueryException $e) {
            Log::error($e->getMessage());
            return response()->json(['message' => 'Delete failed'], 500);
        }
    }

    public function forceDestroy($id)
    {
        $car = Car::withTrashed()->findOrFail($id);

        foreach ($car->images ?? [] as $img) {
            Storage::disk('s3')->delete($img);
        }

        $car->forceDelete();

        return response()->json([
            'message' => 'Car listing permanently deleted'
        ]);
    }

    public function restore($id)
    {
        Car::withTrashed()->findOrFail($id)->restore();

        return response()->json([
            'message' => 'Car listing restored'
        ]);
    }

    /**
     * Mark a car as sold.
     * Only the car owner can mark their car as sold.
     */
    public function markAsSold($id)
    {
        $car = Car::findOrFail($id);

        // Authorization: Ensure the car belongs to the authenticated user
        if ($car->customer_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized. You can only mark your own cars as sold.'
            ], 403);
        }

        // Check if already sold
        if ($car->isSold()) {
            return response()->json([
                'message' => 'Car is already marked as sold.'
            ], 400);
        }

        // Mark as sold
        $car->sold_at = now();
        $car->is_sold = 1;
        $car->save();

        return response()->json([
            'message' => 'Car marked as sold successfully.',
            'sold_at' => $car->sold_at->toDateTimeString(),
            'is_sold' => $car->is_sold
        ], 200);
    }

    /**
     * Get users interested in a specific car (Wishlist + Leads).
     */
    public function getInterestedUsers($id)
    {
        // 1. Fetch Wishlists (Users who favorited the car)
        $wishlists = Wishlist::with('customer')
            ->where('car_id', $id)
            ->get()
            ->map(function ($wishlist) {
                return [
                    'type' => 'Wishlist',
                    'name' => $wishlist->customer->name ?? 'N/A', // Using customer relationship
                    'contact' => $wishlist->customer->phone ?? 'N/A',
                    'date' => $wishlist->created_at->format('d M Y, h:i A'),
                    'offer' => '-',
                ];
            });

        // 2. Fetch Car Leads (Users who inquired about the car)
        $leads = \App\Models\CarLead::where('car_id', $id)
            ->get()
            ->map(function ($lead) {
                return [
                    'type' => 'Inquiry Lead',
                    'name' => $lead->name ?? 'N/A',
                    'contact' => $lead->mobile ?? 'N/A',
                    'date' => $lead->created_at->format('d M Y, h:i A'),
                    'offer' => '₹' . number_format($lead->make_your_offer ?? 0),
                ];
            });

        // 3. Merge and Sort (Newest first)
        $data = $wishlists->merge($leads)->sortByDesc('date')->values();

        return response()->json([
            'code' => 200,
            'message' => 'Interested users retrieved successfully',
            'data' => $data
        ]);
    }


}
