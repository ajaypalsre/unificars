<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class WalletTransaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'wallet_id',
        'customer_id',
        'transaction_type',
        'amount',
        'balance_before',
        'balance_after',
        'payment_method',
        'payment_id',
        'order_id',
        'status',
        'metadata',
        'description',
        'api_endpoint',
        'method',
        'ip_address',
        'user_agent',
        'server_info',
        'browser_info',
    ];
    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'metadata' => 'array',
        'server_info' => 'array',
        'browser_info' => 'array',
    ];
    // Relationships
    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // Scopes
    public function scopeRecharge($query)
    {
        return $query->where('transaction_type', 'recharge');
    }
    public function scopeDebit($query)
    {
        return $query->where('transaction_type', 'debit');
    }
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
    // Accessors
    public function getFormattedAmountAttribute()
    {
        return '₹' . number_format($this->amount, 2);
    }
}