<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Notification extends Model
{
    use HasFactory;
    protected $table = 'customer_notifications';
    protected $fillable = [
        'customer_id',
        'type',
        'title',
        'message',
        'data',
        'is_read',
        'read_at',
    ];
    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    // Notification types constants
    const TYPE_CAR_LISTED = 'car_listed';
    const TYPE_LISTING_APPROVED = 'listing_approved';
    const TYPE_LISTING_REJECTED = 'listing_rejected';
    const TYPE_INQUIRY_RECEIVED = 'inquiry_received';
    const TYPE_CAR_LEAD_CREATED = 'car_lead_created';

    /**
     * Get the customer that owns the notification
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
    /**
     * Scope to get only unread notifications
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
    /**
     * Scope to get notifications by type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type);
    }
}