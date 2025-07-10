<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AppUserController extends Controller
{
    public function index(){
    $data['users']=DB::table('unifiusers')->orderby('id','desc')->get();
    return view('admin.app.users',$data);
    }
}
