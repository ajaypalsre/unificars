<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

class CarControllerr extends Controller
{
    /**
     * Get all cars
     */
   public function index()
{
    $cars = Car::with('customer')
        ->orderBy('id', 'desc')
        ->get()
        ->map(function ($car) {

            $car->images = collect($car->images ?? [])->map(function ($img) {

                // normalize bad legacy data
                $img = urldecode($img);
                $img = trim($img);

                // force correct folder
                if (!str_starts_with($img, 'cars/')) {
                    $img = 'cars/' . basename($img);
                }

                return Storage::disk('s3')->url($img);
            });

            return $car;
        });

    return response()->json([
        'success' => true,
        'count'   => $cars->count(),
        'data'    => $cars,
    ], 200);
}

    /**
     * Get a particular car details
     */
    public function show($id)
{
    $car = Car::with('customer')->findOrFail($id);

    $car->images = collect($car->images ?? [])->map(function ($img) {

        $img = urldecode($img);
        $img = trim($img);

        if (!str_starts_with($img, 'cars/')) {
            $img = 'cars/' . basename($img);
        }

        return Storage::disk('s3')->url($img);
    });

    return response()->json([
        'success' => true,
        'data'    => $car,
    ], 200);
}
}
