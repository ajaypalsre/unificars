<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AppUserController extends Controller
{
    public function index()
{
    $branchId = getlogindetail('branch_id');

    // Get all users
    $users = DB::table('unifiusers')
        ->orderBy('id', 'desc')
        ->get();

    // Collect all phone numbers
    $phones = $users->pluck('phone')->filter()->toArray();

    // Buy Leads Count
    $buyCounts = DB::table('leads')
        ->where('branch_id', $branchId)
        ->where('request_for', 'buy')
        ->whereIn('mobile', $phones)
        ->select('mobile', DB::raw('COUNT(*) as total'))
        ->groupBy('mobile')
        ->pluck('total', 'mobile');

    // Sell Leads Count
    $sellCounts = DB::table('leads')
        ->where('branch_id', $branchId)
        ->where('request_for', 'sell')
        ->whereIn('mobile', $phones)
        ->select('mobile', DB::raw('COUNT(*) as total'))
        ->groupBy('mobile')
        ->pluck('total', 'mobile');

    // CHR Leads Count
    $chrCounts = DB::table('leads')
        ->where('branch_id', $branchId)
        ->where('request_for', 'Car Health Report')
        ->whereIn('mobile', $phones)
        ->select('mobile', DB::raw('COUNT(*) as total'))
        ->groupBy('mobile')
        ->pluck('total', 'mobile');

    // Challan Count
    $challanCounts = DB::table('web_challans')
        ->whereIn('mobile', $phones)
        ->select('mobile', DB::raw('COUNT(*) as total'))
        ->groupBy('mobile')
        ->pluck('total', 'mobile');

    return view('admin.app.users', compact(
        'users',
        'buyCounts',
        'sellCounts',
        'chrCounts',
        'challanCounts'
    ));
}

}
