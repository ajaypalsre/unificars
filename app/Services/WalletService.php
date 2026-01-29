<?php
namespace App\Services;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
class WalletService
{
    /**
     * Create a new wallet for a customer
     */
    public function createWallet($customerId)
    {
        return Wallet::create([
            'customer_id' => $customerId,
            'balance' => 0.00,
            'total_recharged' => 0.00,
            'total_spent' => 0.00,
            'status' => 'active',
        ]);
    }
    /**
     * Get existing wallet or create new one
     */
    public function getOrCreateWallet($customerId)
    {
        $wallet = Wallet::where('customer_id', $customerId)->first();

        if (!$wallet) {
            $wallet = $this->createWallet($customerId);
        }

        return $wallet;
    }
    /**
     * Add credits to wallet
     */
    public function addCredits($customerId, $amount, $transactionData = [])
    {
        return DB::transaction(function () use ($customerId, $amount, $transactionData) {
            $wallet = $this->getOrCreateWallet($customerId);

            $description = $transactionData['description'] ?? 'Wallet recharge';
            $metadata = $transactionData['metadata'] ?? null;
            $paymentMethod = $transactionData['payment_method'] ?? 'razorpay';
            $paymentId = $transactionData['payment_id'] ?? null;
            $orderId = $transactionData['order_id'] ?? null;

            $balanceBefore = $wallet->balance;
            $wallet->balance += $amount;
            $wallet->total_recharged += $amount;
            $wallet->save();

            $transaction = WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'customer_id' => $customerId,
                'transaction_type' => 'recharge',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $wallet->balance,
                'payment_method' => $paymentMethod,
                'payment_id' => $paymentId,
                'order_id' => $orderId,
                'status' => 'completed',
                'description' => $description,
                'metadata' => $metadata,
            ]);

            return [
                'wallet' => $wallet->fresh(),
                'transaction' => $transaction,
            ];
        });
    }
    /**
     * Deduct credits from wallet
     */
    public function deductCredits($customerId, $amount, $description = 'Wallet deduction')
    {
        return DB::transaction(function () use ($customerId, $amount, $description) {
            $wallet = $this->getOrCreateWallet($customerId);

            if ($wallet->balance < $amount) {
                throw new \Exception('Insufficient wallet balance');
            }

            $balanceBefore = $wallet->balance;
            $wallet->balance -= $amount;
            $wallet->total_spent += $amount;
            $wallet->save();

            $transaction = WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'customer_id' => $customerId,
                'transaction_type' => 'debit',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $wallet->balance,
                'status' => 'completed',
                'description' => $description,
            ]);

            return [
                'wallet' => $wallet->fresh(),
                'transaction' => $transaction,
            ];
        });
    }
    /**
     * Get current wallet balance
     */
    public function getBalance($customerId)
    {
        $wallet = $this->getOrCreateWallet($customerId);
        return $wallet->balance;
    }
    /**
     * Get transaction history with pagination
     */
    public function getTransactionHistory($customerId, $perPage = 20, $filters = [])
    {
        $query = WalletTransaction::where('customer_id', $customerId)
            ->orderBy('created_at', 'desc');

        // Apply filters
        if (isset($filters['type'])) {
            $query->where('transaction_type', $filters['type']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        $transactions = $query->paginate($perPage);

        // Transform transactions to include GST information
        $transactions->getCollection()->transform(function ($transaction) {
            $metadata = $transaction->metadata ?? [];

            // Add GST breakdown to transaction object
            $transaction->gst_amount = $metadata['gst_amount'] ?? 0;
            $transaction->gst_percentage = $metadata['gst_percentage'] ?? 0;
            $transaction->total_paid = $metadata['total_paid'] ?? $transaction->amount;
            $transaction->base_amount = $metadata['base_amount'] ?? $transaction->amount;

            return $transaction;
        });

        return $transactions;
    }
}