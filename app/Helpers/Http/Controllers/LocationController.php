<?php

namespace App\Http\Controllers;

use App\Models\Common;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;


class LocationController extends Controller
{
    public static function index()
    {
        $data['locations'] = Common::list('locationsssssss');
        return view('admin.location.index', $data);
    }


    public static function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'location_name' => ['required', Rule::unique('locationsssssss')->where(function ($query) use ($request) {
                return $query->where('flag', '!=', '2');
            })],
        ], [
            'location_name.required' => 'Location  is required'
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        }

        $data['location_name'] = $request->post('location_name');

        $query = DB::table('locationsssssss')->insertGetId($data);
        if ($query) {
            return response()->json(['code' => '200', 'message' => 'Location Added Successfully']);
        }
    }


    public static function edit($location)
    {
        $data['item'] = Common::getlistcommon('locationsssssss', 'id', $location);
        return view('admin/location/edit', $data);
    }


    public static function update(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'location_name' => ['required', Rule::unique('locationsssssss')->where(function ($query) use ($request) {
                return $query->where('flag', '!=', '2');
            })],
        ], [
            'location_name.required' => 'Location  is required'
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        }

        $data['location_name'] = $request->post('location_name');
        $id   = $request->rowid;

        $query = DB::table('locationsssssss')->where('id', $id)->update($data);

        if ($query) {
            return response()->json(['code' => '200', 'message' => 'Location Added Successfully']);
        }
    }
}
