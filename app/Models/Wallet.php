<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Wallet extends Model
{
    use HasFactory;
    protected $fillable = [
        'customer_id',
        'balance',
        'total_recharged',
        'total_spent',
        'status',
    ];
    protected $casts = [
        'balance' => 'decimal:2',
        'total_recharged' => 'decimal:2',
        'total_spent' => 'decimal:2',
    ];
    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }
    // Helper Methods
    public function addBalance($amount, $description = null, $metadata = null)
    {
        $balanceBefore = $this->balance;
        $this->balance += $amount;
        $this->total_recharged += $amount;
        $this->save();
        return $this->transactions()->create([
            'customer_id' => $this->customer_id,
            'transaction_type' => 'recharge',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'status' => 'completed',
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
    public function deductBalance($amount, $description = null, $metadata = null)
    {
        if ($this->balance < $amount) {
            throw new \Exception('Insufficient wallet balance');
        }
        $balanceBefore = $this->balance;
        $this->balance -= $amount;
        $this->total_spent += $amount;
        $this->save();
        return $this->transactions()->create([
            'customer_id' => $this->customer_id,
            'transaction_type' => 'debit',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'status' => 'completed',
            'description' => $description,
            'metadata' => $metadata,
        ]);
    }
    public function getBalance()
    {
        return $this->balance;
    }
    public function canDeduct($amount)
    {
        return $this->balance >= $amount;
    }
}