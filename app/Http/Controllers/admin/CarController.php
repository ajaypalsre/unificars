<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Jobs\CarListing;
use App\Models\car;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class CarController extends Controller
{
    /**
     * Display listing page
     */
    public function index()
    {
        return view('admin.listings.list');
    }

    /**
     * Show create form
     */
    public function create()
    {
        $data['brands'] = Brand::all();
        return view('admin.listings.add', $data);
    }

    /**
     * Store new car listing
     */
    public function store(Request $request)
    {
        $request->validate([
            'images'   => 'required|array|min:10',
            'images.*' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
            // details is intentionally flexible
            'details'  => 'nullable|array',
        ]);

        $imageData = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/cars'), $name);
                $imageData[] = $name;
            }
        }

        $customer = auth()->user();

        Car::create([
           'customer_id' => $customer->id,
            'details' => $request->details ?? [], // blank/flexible body
            'images'  => $imageData,
            'status'  => 'pending',
        ]);

         return response()->json([
        'message' => 'Car listing submitted successfully and is pending approval.',
    ], 201);

        // return redirect()
        //     ->back()
        //     ->with('success', 'Car listing submitted successfully and is pending approval.');
    }

    /**
     * Edit listing (only if not approved)
     */
    public function edit(Car $car)
    {
        if ($car->status === 'approved') {
            abort(403, 'Approved listings cannot be edited');
        }

        $data['car']    = $car;
        $data['brands'] = Brand::all();

        return view('admin.listings.edit', $data);
    }

    /**
     * Update listing (only if not approved)
     */

public function update(Request $request, $id)
{
    $car = Car::findOrFail($id);

    if ($car->status === 'approved') {
        abort(403, 'Approved listings cannot be edited');
    }

    // Validation
    $validator = Validator::make($request->all(), [
        'images'      => 'nullable|array',
        'images.*'    => 'image|mimes:jpeg,jpg,png,gif|max:2048',
        'keep_images' => 'nullable|array',
        'keep_images.*' => 'string',
        'details'     => 'nullable|array',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    // Existing images the user wants to keep
    $keepImages = $request->input('keep_images', []);
    // New images uploaded by user
    $newImages = $request->file('images', []);

    // If user is updating images, total must be at least 10
    if ($request->hasFile('images') || $request->filled('keep_images')) {
        if (count($keepImages) + count($newImages) < 10) {
            return response()->json([
                'message' => 'You must have at least 10 images for a car listing.'
            ], 422);
        }
    }

    // Start with kept images
    $imageData = $keepImages;

    // Process new images
    if ($request->hasFile('images')) {
        foreach ($newImages as $file) {
            $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/cars'), $name);
            $imageData[] = $name;
        }
    }

    // Only update images if user sent new ones or keep_images
    $car->update([
        'details' => $request->details ?? $car->details,
        'images'  => $imageData ?: $car->images,
    ]);

    return response()->json([
        'message' => 'Car listing updated successfully',
        'data'    => $car
    ]);
}


    /**
     * Delete listing
     */
    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()
            ->back()
            ->with('success', 'Car listing deleted.');
    }
}
