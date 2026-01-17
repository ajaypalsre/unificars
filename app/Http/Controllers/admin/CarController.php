<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Jobs\CarListing;
use App\Models\Car;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use Illuminate\Database\Eloquent\SoftDeletes;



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
            'images'   => 'required|array|min:1|max:15',
            'images.*' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
            'details'  => 'nullable|array',
        ]);

        $imageData = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {

                // Unique file name
                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Upload to S3 (MinIO)
                $path = Storage::disk('s3')->putFileAs(
                    'cars',      // folder inside bucket
                    $file,
                    $name,
                    'public'     // public visibility
                );

                // Store path (recommended)
                $imageData[] = $path;
            }
        }

        $customer = auth()->user();

        Car::create([
            'customer_id' => $customer->id,
            'details'     => $request->details ?? [],
            'images'      => $imageData,
            'status'      => 'pending',
        ]);

        return response()->json([
            'message' => 'Car listing submitted successfully and is pending approval.',
        ], 201);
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

        $validator = Validator::make($request->all(), [
            'images'         => 'nullable|array',
            'images.*'       => 'image|mimes:jpeg,jpg,png,gif|max:2048',
            'keep_images'    => 'nullable|array',
            'keep_images.*'  => 'string',
            'details'        => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $updatedFields = [];

        /* ---------- DETAILS ---------- */
        if ($request->has('details')) {
            $existingDetails = $car->details ?? [];
            $newDetails = $request->details;

            $mergedDetails = array_merge($existingDetails, $newDetails);
            $car->details = $mergedDetails;

            $updatedFields['details'] = $newDetails;
        }

        /* ---------- IMAGES ---------- */
        $keepImages = $request->input('keep_images', []);
        $newImages  = $request->file('images', []);
        $existingImages = $car->images ?? [];

        if ($request->hasFile('images') || $request->filled('keep_images')) {

            // Minimum 1 image
            if (count($keepImages) + count($newImages) < 1) {
                return response()->json([
                    'message' => 'You must have at least one image for a car listing.'
                ], 422);
            }

            // Maximum 15 images
            if (count($keepImages) + count($newImages) > 15) {
                return response()->json([
                    'message' => 'Maximum 15 images allowed.'
                ], 422);
            }

            /* ---- DELETE REMOVED IMAGES FROM S3 ---- */
            $imagesToDelete = array_diff($existingImages, $keepImages);

            foreach ($imagesToDelete as $img) {
                Storage::disk('s3')->delete($img);
            }

            /* ---- ADD NEW IMAGES TO S3 ---- */
            $imageData = $keepImages;

            foreach ($newImages as $file) {
                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                $path = Storage::disk('s3')->putFileAs(
                    'cars',
                    $file,
                    $name,
                    'public'
                );

                $imageData[] = $path;
            }

            $car->images = $imageData;
            $updatedFields['images'] = $imageData;
        }

        $car->save();

        return response()->json([
            'message' => 'Car listing updated successfully',
            'updated' => $updatedFields
        ], 200);
    }



    /**
     * Delete listing
     */

   public function destroy(Car $car)
{
    try {

        // SOFT DELETE ONLY
        $car->delete();

        return response()->json([
            'message' => 'Car listing deleted successfully (soft deleted).'
        ], 200);

    } catch (QueryException $e) {

        Log::error('Car soft delete DB error', [
            'car_id' => $car->id,
            'error'  => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Database error while deleting car listing.'
        ], 500);

    } catch (\Exception $e) {

        Log::error('Car soft delete error', [
            'car_id' => $car->id,
            'error'  => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Something went wrong while deleting the listing.'
        ], 500);
    }
}

public function forceDestroy($id)
{
    try {

        $car = Car::withTrashed()->findOrFail($id);

        // Delete images permanently
        foreach ($car->images ?? [] as $image) {

            if (!str_starts_with($image, 'cars/')) {
                $image = 'cars/' . basename($image);
            }

            if (Storage::disk('s3')->exists($image)) {
                Storage::disk('s3')->delete($image);
            }
        }

        // Permanent DB delete
        $car->forceDelete();

        return response()->json([
            'message' => 'Car listing permanently deleted.'
        ], 200);

    } catch (\Exception $e) {

        Log::error('Car force delete error', [
            'car_id' => $id,
            'error'  => $e->getMessage()
        ]);

        return response()->json([
            'message' => 'Failed to permanently delete car.'
        ], 500);
    }
}

public function restore($id)
{
    $car = Car::withTrashed()->findOrFail($id);
    $car->restore();

    return response()->json([
        'message' => 'Car listing restored successfully.'
    ], 200);
}



}
