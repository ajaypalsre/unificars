<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvincibleTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'invincible_wallet_id',
        'transaction_type',
        'amount',
        'balance_before',
        'balance_after',
        'api_endpoint',
        'method',
        'ip_address',
        'user_agent',
        'server_info',
        'browser_info',
        'status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after' => 'decimal:2',
        'server_info' => 'array',
        'browser_info' => 'array',
    ];

    public function wallet()
    {
        return $this->belongsTo(InvincibleWallet::class);
    }
}
