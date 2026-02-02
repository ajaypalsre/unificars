<?php
namespace App\Services;
use Razorpay\Api\Api;
use App\Models\RazorpayOrder;
class RazorpayService
{
    protected $api;
    public function __construct()
    {
        $keyId = config('razorpay.key_id');
        $keySecret = config('razorpay.key_secret');

        $this->api = new Api($keyId, $keySecret);
    }
    /**
     * Create a Razorpay order
     */
    public function createOrder($amount, $customerId, $baseAmount = null, $gstAmount = null)
    {
        // Generate unique receipt number
        $receipt = 'rcpt_' . time() . '_' . $customerId;

        // Create order via Razorpay API
        $orderData = [
            'amount' => (int) round($amount * 100), // Amount in paise (1 rupee = 100 paise), rounded to integer
            'currency' => config('razorpay.currency', 'INR'),
            'receipt' => $receipt,
        ];

        $razorpayOrder = $this->api->order->create($orderData);

        // Prepare response data with GST breakdown
        $responseData = (array) $razorpayOrder;
        if ($baseAmount !== null && $gstAmount !== null) {
            $responseData['base_amount'] = $baseAmount;
            $responseData['gst_amount'] = $gstAmount;
            $responseData['gst_percentage'] = 18;
        }

        // Store order in database
        $order = RazorpayOrder::create([
            'customer_id' => $customerId,
            'razorpay_order_id' => $razorpayOrder->id,
            'amount' => $amount,
            'currency' => $razorpayOrder->currency,
            'status' => 'created',
            'receipt' => $receipt,
            'response_data' => $responseData,
        ]);

        return [
            'order' => $order,
            'razorpay_order' => $razorpayOrder,
        ];
    }
    /**
     * Verify payment signature
     */
    public function verifyPaymentSignature($orderId, $paymentId, $signature)
    {
        $attributes = [
            'razorpay_order_id' => $orderId,
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ];

        try {
            $this->api->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
    /**
     * Get payment details
     */
    public function getPaymentDetails($paymentId)
    {
        try {
            $payment = $this->api->payment->fetch($paymentId);
            return (array) $payment;
        } catch (\Exception $e) {
            return null;
        }
    }
    /**
     * Refund payment
     */
    public function refundPayment($paymentId, $amount = null)
    {
        try {
            $payment = $this->api->payment->fetch($paymentId);

            $refundData = [];
            if ($amount) {
                $refundData['amount'] = (int) round($amount * 100); // Amount in paise, rounded to integer
            }

            $refund = $payment->refund($refundData);
            return (array) $refund;
        } catch (\Exception $e) {
            throw new \Exception('Refund failed: ' . $e->getMessage());
        }
    }
}

