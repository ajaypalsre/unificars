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

class CarController extends Controller
{
    public function index()
    {
        return view('admin.listings.list');
    }

    public function create()
    {
        return view('admin.listings.add', [
            'brands' => Brand::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'images'   => 'required|array|min:1|max:15',
            'images.*' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
            'details'  => 'nullable|array',
        ]);

        $imageData = [];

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

        Car::create([
            'customer_id' => auth()->id(),
            'details'     => $request->details ?? [],
            'images'      => $imageData,
            'status'      => 'pending',
        ]);

        return response()->json([
            'message' => 'Car listing submitted successfully'
        ], 201);
    }

    public function edit(Car $car)
    {
        if ($car->status === 'approved') {
            abort(403);
        }

        return view('admin.listings.edit', [
            'car'    => $car,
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
            'images'        => 'nullable|array',
            'images.*'      => 'image|mimes:jpeg,jpg,png,gif|max:2048',
            'keep_images'   => 'nullable|array',
            'keep_images.*' => 'string',
            'details'       => 'nullable|array',
        ]);

        if ($request->has('details')) {
            $car->details = array_merge($car->details ?? [], $request->details);
        }

        $keepImages = $request->keep_images ?? [];
        $newImages  = $request->file('images', []);
        $existing   = $car->images ?? [];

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
                'message' => 'Car listing soft deleted'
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
}
