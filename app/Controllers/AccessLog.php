<?php

namespace App\Controllers;

use App\Models\AccessLogModel;
use App\Services\ActivityLogService;

class AccessLog extends BaseController
{
    protected $accessLogModel;
    protected $activityLogService;

    public function __construct()
    {
        $this->accessLogModel = new AccessLogModel();
        $this->activityLogService = new ActivityLogService();
    }

    public function index($page = 1)
    {
        // Restrict access to Admin
        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/auth/login')->with('error', 'Access denied.');
        }

        // Get user ID and username
        $userId = session()->get('user_id') ?: null; // Default to null
        $username = session()->get('user_name') ?: null; // Ensure this matches the login

        // Check if session variables are set
        if (is_null($userId) || is_null($username)) {
            return redirect()->to('/auth/login')->with('error', 'Please log in to continue.');
        }

        // Log viewing access logs
        $this->activityLogService->logActivity(
            $userId,
            $username,
            session()->get('user_role'),
            'View Access Logs',
            'Admin viewed access logs'
        );

        $perPage = 10;
        $offset = ($page - 1) * $perPage;
        $searchTerm = $this->request->getGet('search');

        if ($searchTerm) {
            // Fetch logs based on search term
            $data = [
                'title' => 'Access Logs',
                'logs' => $this->accessLogModel->searchLogs($searchTerm, $perPage, $offset),
                'total_logs' => $this->accessLogModel->getTotalLogsBySearch($searchTerm),
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => ceil($this->accessLogModel->getTotalLogsBySearch($searchTerm) / $perPage),
                'search_term' => $searchTerm // Keep the search term
            ];
        } else {
            // Fetch all logs
            $data = [
                'title' => 'Access Logs',
                'logs' => $this->accessLogModel->getAllLogs($perPage, $offset),
                'total_logs' => $this->accessLogModel->getTotalLogs(),
                'per_page' => $perPage,
                'current_page' => $page,
                'total_pages' => ceil($this->accessLogModel->getTotalLogs() / $perPage),
                'search_term' => '' // No search term
            ];
        }

        return view('access_logs', $data);
    }

    public function cleanOldLogs()
    {
        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/auth/login')->with('error', 'Access denied.');
        }

        // Get user ID and username
        $userId = session()->get('user_id') ?: null; // Default to null
        $username = session()->get('user_name') ?: null; // Ensure this matches the login

        // Check if session variables are set
        if (is_null($userId) || is_null($username)) {
            return redirect()->to('/auth/login')->with('error', 'Please log in to continue.');
        }

        // Log cleaning old logs
        $this->activityLogService->logActivity(
            $userId,
            $username,
            session()->get('user_role'),
            'Clean Old Logs',
            'Admin cleaned old logs'
        );

        $deletedCount = $this->accessLogModel->where('activity_time <', date('Y-m-d H:i:s', strtotime('-60 days')))->delete();

        if ($deletedCount) {
            return redirect()->to('/access_log')->with('success', 'Old logs cleaned successfully.');
        } else {
            return redirect()->to('/access_log')->with('error', 'Failed to clean old logs.');
        }
    }
}