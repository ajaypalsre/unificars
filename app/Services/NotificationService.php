<?php
namespace App\Services;
use App\Models\Notification;
use App\Models\Customer;
class NotificationService
{
    /**
     * Create a notification for a customer
     */
    public function create(int $customerId, string $type, string $title, string $message, array $data = []): Notification
    {
        return Notification::create([
            'customer_id' => $customerId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);
    }
    /**
     * Notify: Car listed successfully
     */
    public function carListed(int $customerId, int $carId, string $carName): Notification
    {
        return $this->create(
            $customerId,
            Notification::TYPE_CAR_LISTED,
            'Car Listed Successfully!',
            "Your car '{$carName}' has been listed successfully and is pending approval.",
            ['car_id' => $carId, 'car_name' => $carName]
        );
    }
    /**
     * Notify: Listing approved
     */
    public function listingApproved(int $customerId, int $carId, string $carName): Notification
    {
        return $this->create(
            $customerId,
            Notification::TYPE_LISTING_APPROVED,
            'Listing Approved!',
            "Great news! Your car '{$carName}' has been approved and is now live on the platform.",
            ['car_id' => $carId, 'car_name' => $carName]
        );
    }
    /**
     * Notify: Listing rejected
     */
    public function listingRejected(int $customerId, int $carId, string $carName, ?string $reason = null): Notification
    {
        $message = "Your car listing '{$carName}' has been rejected.";
        if ($reason) {
            $message .= " Reason: {$reason}";
        }
        return $this->create(
            $customerId,
            Notification::TYPE_LISTING_REJECTED,
            'Listing Rejected',
            $message,
            ['car_id' => $carId, 'car_name' => $carName, 'reason' => $reason]
        );
    }
    /**
     * Notify: Inquiry received
     */
    public function inquiryReceived(int $customerId, int $carId, string $carName, int $inquiryId, string $inquirerName): Notification
    {
        return $this->create(
            $customerId,
            Notification::TYPE_INQUIRY_RECEIVED,
            'New Inquiry Received!',
            "You have received a new inquiry from {$inquirerName} for your car '{$carName}'.",
            [
                'car_id' => $carId,
                'car_name' => $carName,
                'inquiry_id' => $inquiryId,
                'inquirer_name' => $inquirerName
            ]
        );
    }
    /**
     * Mark notification as read
     */
    public function markAsRead(int $notificationId, int $customerId): bool
    {
        $notification = Notification::where('id', $notificationId)
            ->where('customer_id', $customerId)
            ->first();
        if (!$notification) {
            return false;
        }
        $notification->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
        return true;
    }
    /**
     * Mark all notifications as read for a customer
     */
    public function markAllAsRead(int $customerId): int
    {
        return Notification::where('customer_id', $customerId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }
    /**
     * Get notifications for a customer with pagination
     */
    public function getNotifications(int $customerId, int $perPage = 20, ?string $type = null)
    {
        $query = Notification::where('customer_id', $customerId)
            ->orderBy('created_at', 'desc');
        if ($type) {
            $query->where('type', $type);
        }
        return $query->paginate($perPage);
    }
    /**
     * Get unread notification count
     */
    public function getUnreadCount(int $customerId): int
    {
        return Notification::where('customer_id', $customerId)
            ->where('is_read', false)
            ->count();
    }
    /**
     * Delete notification
     */
    public function delete(int $notificationId, int $customerId): bool
    {
        return Notification::where('id', $notificationId)
            ->where('customer_id', $customerId)
            ->delete();
    }
}