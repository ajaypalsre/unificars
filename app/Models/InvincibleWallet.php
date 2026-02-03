<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvincibleWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'balance',
        'total_deposited',
        'total_spent',
    ];

    /**
     * Get the transactions for the wallet.
     */
    public function transactions()
    {
        return $this->hasMany(InvincibleTransaction::class);
    }
}
