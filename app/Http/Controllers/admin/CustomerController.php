<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Common;
use App\Models\Customer;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    //

    public function allUsers()
    {
        $customers = Customer::orderBy('id', 'desc')->get();
        return view('admin.web_users.all', compact('customers'));
    }

    public function carListingUsers()
    {
        $customers = Customer::has('cars')->with('cars')->orderBy('id', 'desc')->get();
        return view('admin.web_users.listing', compact('customers'));
    }

    public function inquiryUsers()
    {
        $leads = \App\Models\CarLead::with('car')->orderBy('id', 'desc')->get();
        return view('admin.web_users.inquiry', compact('leads'));
    }

    public function apiIndex(Request $request)
    {
        $customers = Customer::orderBy('id', 'desc')->get();
        return response()->json([
            'success' => true,
            'count' => $customers->count(),
            'data' => $customers
        ], 200);
    }

    public static function updatepassword(Request $request)
    {
        $validate = Validator::make($request->all(), [
            'rowid' => 'required',
            'table' => 'required',
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|min:6',
        ]);

        if ($validate->fails()) {
            return response()->json(['code' => 401, 'message' => $validate->errors()->toArray()]);
        } else {

            if ($request->new_password == $request->confirm_password) {

                $savedata['password'] = Hash::make($request->staff_name);
                $query = DB::table($request->table)->where('id', $request->rowid)->update($savedata);

                if ($query) {
                    return response()->json(['code' => 200, 'message' => 'Password Changed Successfully']);
                } else {
                    return response()->json(['code' => 400, 'message' => 'Something went wrong']);
                }
            } else {
                return response()->json(['code' => 400, 'message' => 'Password & Confirm Password must be same']);
            }
        }
    }

}
