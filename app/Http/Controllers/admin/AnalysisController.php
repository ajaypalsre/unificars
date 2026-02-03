<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvincibleWallet;
use App\Models\InvincibleTransaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalysisController extends Controller
{
    public function index()
    {
        // 1. Admin Wallet Data
        $adminWallet = InvincibleWallet::first();

        // 2. Recent Admin Transactions (for the table)
        $adminTransactions = InvincibleTransaction::latest()
            ->take(50)
            ->get();

        // 3. User Wallets Summary
        // Adjust this query based on your performance needs. 
        // If you have thousands of users, avoid querying all wallets at once for a simple sum.
        $totalUserBalance = Wallet::sum('balance');
        $userWallets = Wallet::with('user')
            ->orderBy('balance', 'desc')
            ->take(10) // Top 10 users by balance for a leaderboard?
            ->get();

        // 4. Daily Usage Chart Data (Admin API Costs)
        // Group by Date and Sum the Amount
        $dailyUsage = InvincibleTransaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(amount) as cost')
        )
            ->where('transaction_type', 'api_cost')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->limit(30) // Last 30 days
            ->get();

        return view('admin.analysis.dashboard', compact(
            'adminWallet',
            'adminTransactions',
            'userWallets',
            'totalUserBalance',
            'dailyUsage'
        ));
    }
}
