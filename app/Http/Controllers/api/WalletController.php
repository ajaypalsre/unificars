<?php
namespace App\Http\Controllers\api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\WalletService;
use App\Services\RazorpayService;
use App\Models\RazorpayOrder;
use Illuminate\Support\Facades\Validator;
class WalletController extends Controller
{
    protected $walletService;
    protected $razorpayService;
    public function __construct(WalletService $walletService, RazorpayService $razorpayService)
    {
        $this->walletService = $walletService;
        $this->razorpayService = $razorpayService;
    }
    /**
     * Get wallet balance
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getWalletBalance(Request $request)
    {
        try {
            $customer = $request->user();
            $wallet = $this->walletService->getOrCreateWallet($customer->id);

            return response()->json([
                'success' => true,
                'data' => [
                    'balance' => (float) $wallet->balance,
                    'total_recharged' => (float) $wallet->total_recharged,
                    'total_spent' => (float) $wallet->total_spent,
                    'status' => $wallet->status,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch wallet balance',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Create a Razorpay order for wallet recharge
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createRechargeOrder(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'amount' => 'required|numeric|min:1|max:100000',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $customer = $request->user();
            $amount = $request->input('amount'); // Base amount user wants to add to wallet

            // Calculate GST (18%)
            $gstPercentage = 18;
            $gstAmount = ($amount * $gstPercentage) / 100;
            $totalAmount = $amount + $gstAmount; // Total amount to charge

            // Create Razorpay order with total amount (including GST)
            $orderData = $this->razorpayService->createOrder($totalAmount, $customer->id, $amount, $gstAmount);

            return response()->json([
                'success' => true,
                'data' => [
                    'order_id' => $orderData['razorpay_order']->id,
                    'base_amount' => (float) $amount,
                    'gst_amount' => (float) $gstAmount,
                    'gst_percentage' => $gstPercentage,
                    'total_amount' => (float) $totalAmount,
                    'currency' => $orderData['razorpay_order']->currency,
                    'razorpay_key' => config('razorpay.key_id'),
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create recharge order',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Verify Razorpay payment and credit wallet
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyRechargePayment(Request $request)
    {
        try {
            // Validate request
            $validator = Validator::make($request->all(), [
                'razorpay_order_id' => 'required|string',
                'razorpay_payment_id' => 'required|string',
                'razorpay_signature' => 'required|string',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                ], 422);
            }
            $customer = $request->user();
            $orderId = $request->input('razorpay_order_id');
            $paymentId = $request->input('razorpay_payment_id');
            $signature = $request->input('razorpay_signature');
            // Find order in database
            $order = RazorpayOrder::where('razorpay_order_id', $orderId)
                ->where('customer_id', $customer->id)
                ->first();
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found',
                ], 404);
            }
            // Check if order is already paid
            if ($order->status === 'paid') {
                return response()->json([
                    'success' => false,
                    'message' => 'Order already processed',
                ], 400);
            }
            // Verify signature
            $isValid = $this->razorpayService->verifyPaymentSignature($orderId, $paymentId, $signature);
            if (!$isValid) {
                $order->markAsFailed();
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment signature',
                ], 400);
            }
            // Mark order as paid
            $order->markAsPaid($paymentId, $signature);

            // Extract base amount and GST from order metadata
            $orderMetadata = $order->response_data ?? [];
            $baseAmount = $orderMetadata['base_amount'] ?? $order->amount;
            $gstAmount = $orderMetadata['gst_amount'] ?? 0;

            // Add only base amount to wallet (GST is not added to balance)
            $result = $this->walletService->addCredits($customer->id, $baseAmount, [
                'description' => 'Wallet recharge via Razorpay',
                'payment_method' => 'razorpay',
                'payment_id' => $paymentId,
                'order_id' => $orderId,
                'metadata' => [
                    'razorpay_order_id' => $orderId,
                    'razorpay_payment_id' => $paymentId,
                    'base_amount' => $baseAmount,
                    'gst_amount' => $gstAmount,
                    'gst_percentage' => 18,
                    'total_paid' => $order->amount,
                ],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Wallet recharged successfully',
                'data' => [
                    'transaction_id' => $result['transaction']->id,
                    'base_amount' => (float) $baseAmount,
                    'gst_amount' => (float) $gstAmount,
                    'total_paid' => (float) $order->amount,
                    'amount_credited' => (float) $baseAmount,
                    'new_balance' => (float) $result['wallet']->balance,
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to verify payment',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Get wallet transaction history
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getTransactionHistory(Request $request)
    {
        try {
            $customer = $request->user();

            // Get query parameters
            $perPage = $request->input('per_page', 10);
            $perPage = min($perPage, 10); // Maximum 100 records per page

            $filters = [];
            if ($request->has('type')) {
                $filters['type'] = $request->input('type');
            }
            if ($request->has('status')) {
                $filters['status'] = $request->input('status');
            }
            // Get transactions
            $transactions = $this->walletService->getTransactionHistory($customer->id, $perPage, $filters);
            return response()->json([
                'success' => true,
                'data' => [
                    'transactions' => $transactions->items(),
                    'pagination' => [
                        'total' => $transactions->total(),
                        'per_page' => $transactions->perPage(),
                        'current_page' => $transactions->currentPage(),
                        'last_page' => $transactions->lastPage(),
                        'from' => $transactions->firstItem(),
                        'to' => $transactions->lastItem(),
                    ],
                ],
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch transaction history',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}