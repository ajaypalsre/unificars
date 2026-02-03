<?php

namespace App\Services;

use App\Models\InvincibleWallet;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletTrackingService
{
    /**
     * Charge the admin wallet for API usage and log the transaction.
     *
     * @param float $amount
     * @param \Illuminate\Http\Request $request
     * @param string $endpoint
     * @return \App\Models\InvincibleTransaction
     */
    public function chargeAdmin($amount, Request $request, $endpoint)
    {
        // 1. Charge the User (Double the amount)
        $user = Auth::user();
        if ($user) {
            $userCost = $amount * 2;
            $userWallet = Wallet::where('customer_id', $user->id)->first();

            if ($userWallet) {
                // Determine details for logging
                $trackingDetails = [
                    'api_endpoint' => $endpoint,
                    'method' => $request->method(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'server_info' => [
                        'host' => $request->getHost(),
                    ],
                    'browser_info' => $this->parseUserAgent($request->userAgent()),
                ];

                // Deduct from User Wallet
                // Note: deductBalance creates a transaction but we need to update it with tracking info
                $userTx = $userWallet->deductBalance(
                    $userCost,
                    "Invincible Service Charge for $endpoint",
                    $trackingDetails // passing as metadata initially
                );

                // Update the user transaction with granular columns
                $userTx->update($trackingDetails);
            }
        }

        // 2. Charge the Admin (Actual cost)
        // Singleton wallet for admin - usually there is only one invincible wallet
        $wallet = InvincibleWallet::firstOrCreate([], [
            'balance' => 0,
            'total_deposited' => 0,
            'total_spent' => 0
        ]);

        $balanceBefore = $wallet->balance;

        // Update wallet balance
        $wallet->balance -= $amount;
        $wallet->total_spent += $amount;
        $wallet->save();

        // Create detailed transaction log for Admin
        return $wallet->transactions()->create([
            'transaction_type' => 'api_cost',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $wallet->balance,
            'api_endpoint' => $endpoint,
            'method' => $request->method(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            // Be selective about server info to avoid logging sensitive secrets
            'server_info' => [
                'host' => $request->getHost(),
                'scheme' => $request->getScheme(),
            ],
            'browser_info' => $this->parseUserAgent($request->userAgent()),
            'status' => 'success',
        ]);
    }

    /**
     * Parse User Agent to get browser and platform details.
     *
     * @param string|null $userAgent
     * @return array
     */
    private function parseUserAgent($userAgent)
    {
        if (!$userAgent) {
            return [];
        }

        $browser = 'Unknown';
        $platform = 'Unknown';

        // Simple detection logic (can be replaced with a library like jenssegers/agent)
        if (preg_match('/MSIE/i', $userAgent) && !preg_match('/Opera/i', $userAgent)) {
            $browser = 'Internet Explorer';
        } elseif (preg_match('/Firefox/i', $userAgent)) {
            $browser = 'Mozilla Firefox';
        } elseif (preg_match('/Chrome/i', $userAgent)) {
            $browser = 'Google Chrome';
        } elseif (preg_match('/Safari/i', $userAgent)) {
            $browser = 'Apple Safari';
        } elseif (preg_match('/Opera/i', $userAgent)) {
            $browser = 'Opera';
        } elseif (preg_match('/Netscape/i', $userAgent)) {
            $browser = 'Netscape';
        }

        if (preg_match('/linux/i', $userAgent)) {
            $platform = 'Linux';
        } elseif (preg_match('/macintosh|mac os x/i', $userAgent)) {
            $platform = 'Mac';
        } elseif (preg_match('/windows|win32/i', $userAgent)) {
            $platform = 'Windows';
        }

        return [
            'browser' => $browser,
            'platform' => $platform,
            'raw' => $userAgent
        ];
    }
}
