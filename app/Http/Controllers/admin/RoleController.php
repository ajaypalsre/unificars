<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\DataTrait;
use App\Models\Roles as roles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class RoleController extends Controller
{
    use DataTrait;


    public function index()
    {
        return view('admin.roles.list', ['roles'=>  roles::orderby('id','desc')->get()]);
    }



    public function create()
    {
        return view('admin.roles.add');
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:roles',

        ]);
        if ($this->dataInsert(new roles, ['name' => Str::title($request->name), 'created_at' => now()])) {
            $message = ['message' => 'Role Added Succesfully'];
            return back()->with('message', $message);
        } else {
            return back()->with('error', 'Something Wnet Wrong');
        }
    }
}
