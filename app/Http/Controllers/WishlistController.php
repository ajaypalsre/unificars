<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Storage;


class WishlistController extends Controller
{
    public function toggle(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
        ]);

        $wishlist = Wishlist::where('customer_id', auth()->id())
            ->where('car_id', $request->car_id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json([
                'status' => 'removed'
            ]);
        } else {
            Wishlist::create([
                'customer_id' => auth()->id(),
                'car_id' => $request->car_id,
            ]);

            return response()->json([
                'status' => 'added'
            ]);
        }
    }

    // public function index()
    // {
    //     $wishlists = Wishlist::with('car')
    //         ->where('user_id', auth()->id())
    //         ->latest()
    //         ->get();

    //     return view('public.wishlists.index', compact('wishlists'));
    // }

    public function index()
    {
        $perPage = request()->get('per_page', 10);


        $wishlists = Wishlist::with(['car.customer'])
            ->where('customer_id', auth()->id())
            ->orderByDesc('id')
            ->paginate($perPage);


        // Transform paginated items
        $wishlists->getCollection()->transform(function ($wishlist) {


            // Skip broken wishlist rows
            if (!$wishlist->car) {
                return null;
            }


            $car = $wishlist->car;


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


            return [
                'wishlist_id' => $wishlist->id,
                'added_at' => $wishlist->created_at,
                'car' => $car,
            ];
        });


        // Remove null values (broken rows)
        $wishlists->setCollection(
            $wishlists->getCollection()->filter()->values()
        );


        return response()->json([
            'success' => true,
            'count' => $wishlists->total(),
            'pagination' => [
                'current_page' => $wishlists->currentPage(),
                'last_page' => $wishlists->lastPage(),
                'per_page' => $wishlists->perPage(),
                'total' => $wishlists->total(),
            ],
            'data' => $wishlists->items(),
        ]);
    }


    // admin view wishlist

    public function adminIndex(Request $request)
    {
        $perPage = $request->get('per_page', 15);

        $wishlists = Wishlist::with(['car.customer', 'customer'])
            ->orderByDesc('id')
            ->paginate($perPage);

        // Transform paginated items
        $wishlists->getCollection()->transform(function ($wishlist) {

            // Skip broken rows
            if (!$wishlist->car || !$wishlist->customer) {
                return null;
            }

            $car = $wishlist->car;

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

            return [
                'wishlist_id' => $wishlist->id,
                'added_at' => $wishlist->created_at,
                'customer' => $wishlist->customer,
                'car' => $car,
            ];
        });

        // Remove null values safely
        $wishlists->setCollection(
            $wishlists->getCollection()->filter()->values()
        );

        return response()->json([
            'success' => true,
            'count' => $wishlists->total(),
            'pagination' => [
                'current_page' => $wishlists->currentPage(),
                'last_page' => $wishlists->lastPage(),
                'per_page' => $wishlists->perPage(),
                'total' => $wishlists->total(),
            ],
            'data' => $wishlists->items(),
        ]);
    }

}


