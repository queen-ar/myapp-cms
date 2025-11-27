<?php

namespace App\Services;

use App\Models\AccessLogModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;

class ActivityLogService
{
    protected $accessLogModel;
    protected $request;
    protected $userModel;

    public function __construct()
    {
        $this->accessLogModel = new AccessLogModel();
        $this->userModel = new UserModel();
        $this->request = service('request'); // CodeIgniter request service
    }

    public function logActivity($userId = null, $userName = null, $role = null, $activityType = '', $activityDesc = '')
    {
        // Validate userId if provided
        if (!empty($userId)) {
            $user = $this->userModel->find($userId);
            if (!$user) {
                log_message('warning', "ActivityLogService: user_id {$userId} not found. Logging as guest.");
                $userId = null; // prevent foreign key error
            }
        }

        // Determine user name and role
        $userName = $userName ?? session()->get('user_name') ?? 'unknown';
        $role = !empty($role) ? $role : session()->get('user_role') ?? 'guest';

        $data = [
            'user_id'        => $userId,
            'username'       => $userName,
            'role'           => $role,
            'ip_address'     => $this->request->getIPAddress(),
            'device_info'    => $this->request->getUserAgent()->getAgentString(),
            'activity_time'  => date('Y-m-d H:i:s'),
            'activity_type'  => $activityType,
            'activity_desc'  => $activityDesc,
            'session_id'     => session_id(),
        ];

        // Required field validation
        if (empty($activityType) || empty($activityDesc)) {
            log_message('error', 'ActivityLogService: Missing activity type or description.');
            return false;
        }

        // Save to DB
        if (!$this->accessLogModel->save($data)) {
            log_message('error', 'ActivityLogService: Failed to save access log.', $data);
            return false;
        }

        return true;
    }
}
