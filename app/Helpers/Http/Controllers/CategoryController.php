<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Common;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;


class CategoryController extends Controller
{
    public static function index()
    { {
            $data['locations'] = Common::listnamewise('locationsssssss', 'location_name');
            $data['categories'] = Common::getcategory();
            return view('admin.category.index', $data);
        }
    }


    public static function store(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'name' => 'required',
            'location' => 'required',
            'icon' => 'required|mimes:jpg,jpeg,png,bmp,tiff |max:4096',

        ], [
            'name.required' => 'Category  is  required'
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        }

        if (!empty($request->file('icon'))) {
            $file = $request->file('icon');
            date_default_timezone_set('Asia/Kolkata');

            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/category/'), $filename);
            $data['icon'] = $filename;
        }

        $data['category_name'] = $request->post('name');
        $data['locationId'] = $request->post('location');

        $query = DB::table('category')->insertGetId($data);

        if ($query) {
            return response()->json(['code' => '200', 'message' => 'Category Added Succusfully']);
        }else{
            return response()->json(['code' => '401', 'message' => 'Something went wrong']);
        }
    }


    public static function edit($id)
    {
        $data['locations'] = Common::listnamewise('locationsssssss', 'location_name');
        $data['item'] = Common::getlistcommon('category', 'id', $id);
        return view('admin/category/edit', $data);
    }


    public static function update(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'category_name' => 'required',
            'location' => 'required',
            'icon' => 'mimes:jpg,jpeg,png,bmp,tiff |max:4096',
        ], [
            'name.required' => 'Category is required'
        ]);
        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        }

        if (!empty($request->file('icon'))) {
            $file = $request->file('icon');
            date_default_timezone_set('Asia/Kolkata');

            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/category/'), $filename);
            $data['icon'] = $filename;
        }


        $data['category_name'] = $request->post('category_name');
        $data['locationId'] = $request->post('location');

        $id = $request->post('rowid');

        $query = DB::table('category')->where('id', $id)->update($data);
        if ($query) {
            return response()->json(['code' => '200', 'message' => 'Category Updated Succusfully']);
        }
    }


}
