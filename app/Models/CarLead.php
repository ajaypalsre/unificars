<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class CarLead extends Model
{
    use HasFactory;
    protected $table = 'car_leads';
    protected $fillable = [
        'name',
        'make_your_offer',
        'mobile',
        'state',
        'car_id',
        'otp',
        'verify_otp',
        'is_verify',
        'expires_at',
    ];
    /**
     * Relationship with Car model
     */
    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }
}