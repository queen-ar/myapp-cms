<?php

namespace App\Controllers;

use App\Models\NotificationModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class NotificationController extends BaseController
{
    use ResponseTrait; // For standardized API responses

    protected $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
    }

    /**
     * Fetch notifications for the logged-in user
     *
     * @return ResponseInterface
     */
    public function fetchNotifications(): ResponseInterface
    {
        $userId = session()->get('user_id');

        // Validate user ID
        if (!$userId) {
            return $this->failUnauthorized('User not logged in.');
        }

        try {
            $notifications = $this->notificationModel->getNotifications($userId);
            
            // Calculate unread count
            $unreadCount = count(array_filter($notifications, fn($n) => isset($n['is_new']) && $n['is_new']));
            
            return $this->respond([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ], 200);
        } catch (\Exception $e) {
            log_message('error', 'Failed to fetch notifications: ' . $e->getMessage());
            return $this->failServerError('Failed to fetch notifications. Please try again.');
        }
    }

    /**
     * Mark all notifications as read for the logged-in user
     *
     * @return ResponseInterface
     */
    public function markRead(): ResponseInterface
    {
        $userId = session()->get('user_id');

        // Validate user ID
        if (!$userId) {
            return $this->failUnauthorized('User not logged in.');
        }

        try {
            $success = $this->notificationModel->markAllRead($userId);
            
            if ($success) {
                return $this->respond(['success' => true], 200);
            }
            
            return $this->fail('Failed to mark notifications as read.', 500);
        } catch (\Exception $e) {
            log_message('error', 'Failed to mark notifications as read: ' . $e->getMessage());
            return $this->failServerError('Error marking notifications as read. Please try again.');
        }
    }

    /**
     * Clear all notifications for the logged-in user
     *
     * @return ResponseInterface
     */
    public function clearNotifications(): ResponseInterface
    {
        $userId = session()->get('user_id');

        // Validate user ID
        if (!$userId) {
            log_message('error', 'No user ID found in session for clearNotifications');
            return $this->failUnauthorized('User not logged in.');
        }

        try {
            // Check if notifications exist
            $notificationCount = $this->notificationModel->countNotifications($userId);
            if ($notificationCount === 0) {
                log_message('debug', 'No notifications to clear for user ' . $userId);
                return $this->respond([
                    'success' => true,
                    'message' => 'No notifications to clear.'
                ], 200);
            }

            $success = $this->notificationModel->clearNotifications($userId);
            
            log_message('debug', 'Clear notifications for user ' . $userId . ': ' . ($success ? 'Success' : 'Failed'));

            return $this->respond([
                'success' => true,
                'message' => 'Notifications cleared successfully.'
            ], 200);
        } catch (\Exception $e) {
            log_message('error', 'Failed to clear notifications for user ' . $userId . ': ' . $e->getMessage());
            return $this->failServerError('Error clearing notifications. Please try again.');
        }
    }
}