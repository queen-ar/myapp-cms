<?php
namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table = 'notifications';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'title', 'description', 'is_new', 'link', 'created_at'];
    protected $useTimestamps = false;

    // Fetch notifications for a specific user
    public function getNotifications($userId)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll(50);
    }

    // Mark all notifications as read for a specific user
    public function markAllRead($userId)
    {
        return $this->where('user_id', $userId)
                    ->set(['is_new' => false])
                    ->update();
    }

    // Count notifications for a specific user
    public function countNotifications($userId): int
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    // Clear all notifications for a specific user
    public function clearNotifications($userId): bool
    {
        return $this->where('user_id', $userId)->delete();
    }
}