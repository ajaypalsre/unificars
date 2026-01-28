<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class RazorpayOrder extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'amount',
        'currency',
        'status',
        'receipt',
        'response_data',
    ];
    protected $casts = [
        'amount' => 'decimal:2',
        'response_data' => 'array',
    ];
    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Helper Methods
    public function markAsPaid($paymentId, $signature)
    {
        $this->razorpay_payment_id = $paymentId;
        $this->razorpay_signature = $signature;
        $this->status = 'paid';
        $this->save();
    }
    public function markAsFailed()
    {
        $this->status = 'failed';
        $this->save();
    }
}