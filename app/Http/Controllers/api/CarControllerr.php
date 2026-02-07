<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;


class CarControllerr extends Controller
{

    public function index()
    {
        $cars = Car::with('customer')
            ->orderByDesc('id')
            ->get()
            ->map(function ($car) {

                $car->images = collect($car->images ?? [])->map(function ($img) {

                    $img = trim(urldecode($img));

                    if (!str_starts_with($img, 'cars/')) {
                        $img = 'cars/' . basename($img);
                    }

                    // TEMP SIGNED URL
                    return Storage::disk('s3')->temporaryUrl(
                        $img,
                        now()->addMinutes(2),
                        [
                            'ResponseContentDisposition' => 'inline',
                            'Cache-Control' => 'no-store'
                        ]
                    );
                });

                // Fetch Cover Image
                $coverImage = isset($car->details['cover_image']) ? $car->details['cover_image'] : null;
                $coverImageUrl = null;

                if ($coverImage) {
                    $coverImage = trim(urldecode($coverImage));
                    if (!str_starts_with($coverImage, 'cars/')) {
                        $coverImage = 'cars/' . basename($coverImage);
                    }
                    $coverImageUrl = Storage::disk('s3')->temporaryUrl(
                        $coverImage,
                        now()->addMinutes(2),
                        [
                            'ResponseContentDisposition' => 'inline',
                            'Cache-Control' => 'no-store'
                        ]
                    );
                }
                $car->cover_image = $coverImageUrl;

                return $car;
            });

        return response()->json([
            'success' => true,
            'count' => $cars->count(),
            'data' => $cars,
        ]);
    }


    public function show($id)
    {
        $car = Car::with('customer')->findOrFail($id);

        $car->images = collect($car->images ?? [])->map(function ($img) {

            $img = trim(urldecode($img));

            if (!str_starts_with($img, 'cars/')) {
                $img = 'cars/' . basename($img);
            }

            return Storage::disk('s3')->temporaryUrl(
                $img,
                now()->addMinutes(2),
                [
                    'ResponseContentDisposition' => 'inline',
                    'Cache-Control' => 'no-store'
                ]
            );
        });

        // Fetch Cover Image
        $coverImage = isset($car->details['cover_image']) ? $car->details['cover_image'] : null;
        $coverImageUrl = null;

        if ($coverImage) {
            $coverImage = trim(urldecode($coverImage));
            if (!str_starts_with($coverImage, 'cars/')) {
                $coverImage = 'cars/' . basename($coverImage);
            }
            $coverImageUrl = Storage::disk('s3')->temporaryUrl(
                $coverImage,
                now()->addMinutes(2),
                [
                    'ResponseContentDisposition' => 'inline',
                    'Cache-Control' => 'no-store'
                ]
            );
        }
        $car->cover_image = $coverImageUrl;

        return response()->json([
            'success' => true,
            'data' => $car,
        ]);
    }
}
