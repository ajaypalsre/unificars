<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.listings.list');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['brands'] = Brand::all();
        return view('admin.listings.add', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'images'   => 'required|array',
            'images.*' => 'mimes:jpeg,jpg,png,gif|max:2048',
        ]);

        $imgData = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $name = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/cars'), $name);
                $imgData[] = $name;
            }
        }

        $car = Car::create([
            'images' => $imgData,
            'status' => 1,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Car listing created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Car $car)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Car $car)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $customer = auth()->user(); 

        $car = Car::where('id', $id)
            ->where('customer_id', $customer->id)
            ->first();

        if (!$car) {
            return response()->json([
                'status' => false,
                'message' => 'Car not found or not authorized',
            ], 404);
        }

        $car->delete(); 

        return response()->json([
            'status' => true,
            'message' => 'Car moved to trash successfully',
        ]);
    }



    public function restore($id)
    {
        $car = Car::onlyTrashed()->findOrFail($id);
        $car->restore();

        return response()->json([
            'status'  => true,
            'message' => 'Car restored successfully',
        ]);
    }
}
