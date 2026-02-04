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
    public function customers()
    {
        // Fetch all customers who have a wallet, ordered by balance
        $customers = \App\Models\Customer::with('wallet')
            ->whereHas('wallet')
            ->get()
            ->sortByDesc(function ($customer) {
                return $customer->wallet->balance ?? 0;
            });

        return view('admin.analysis.customers', compact('customers'));
    }

    public function customerDetail($id)
    {
        $customer = \App\Models\Customer::with('wallet')->findOrFail($id);

        // Fetch transaction history
        $transactions = $customer->wallet->transactions()
            ->orderBy('created_at', 'desc')
            ->get();

        // 1. Daily Spend Chart Data (Last 30 Days)
        $dailySpend = $customer->wallet->transactions()
            ->where('amount', '>', 0)
            ->whereIn('transaction_type', ['debit', 'api_cost']) // Adjust based on your types
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->limit(30)
            ->get();

        // 2. Credit vs Debit (Overall)
        // We can do this via aggregation on transactions
        $totalCredit = $customer->wallet->transactions()
            ->whereIn('transaction_type', ['recharge', 'credit', 'deposit'])
            ->sum('amount');

        $totalDebit = $customer->wallet->transactions()
            ->whereIn('transaction_type', ['api_cost', 'debit']) // Add other debit types if any
            ->sum('amount');

        return view('admin.analysis.customer_detail', compact('customer', 'transactions', 'dailySpend', 'totalCredit', 'totalDebit'));
    }
}
