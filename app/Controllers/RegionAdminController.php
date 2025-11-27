<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CaseModel;
use App\Services\ActivityLogService; // Add service

class RegionAdminController extends BaseController
{
    protected $userModel;
    protected $caseModel;
    protected $activityLogService; // Add property

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->caseModel = new CaseModel();
        $this->activityLogService = new ActivityLogService(); // Initialize service

        helper('auth'); // Optional: keep if used
    }

    public function dashboard()
    {
        $session = session();

        // Access control: Only regionadmin role allowed
        if ($session->get('user_role') !== 'regionadmin') {
            return redirect()->to('/login')->with('error', 'Access denied.');
        }

        // Get the logged-in regional admin's region from session
        $region = $session->get('region');

        if (!$region) {
            return redirect()->to('/login')->with('error', 'Region info missing. Please login again.');
        }

        // Fetch all cases belonging to this region
        $cases = $this->caseModel->where('region', $region)->findAll();

        // Calculate stats
        $open_cases = $this->caseModel->where('region', $region)->where('status', 'Open')->countAllResults();
        $closed_cases = $this->caseModel->where('region', $region)->where('status', 'Closed')->countAllResults();
        $total_cases = count($cases);

        // Fetch staff belonging to this region (to assign cases)
        $staff = $this->userModel->where('role', 'staff')->where('region', $region)->findAll();

        // Log dashboard view action
        $this->activityLogService->logActivity(
            $session->get('user_id'),
            null, // Pulls session()->get('user_name')
            $session->get('user_role'),
            'View Region Admin Dashboard',
            'Region Admin viewed dashboard for region: ' . $region
        );

        // Pass data to view
        $data = [
            'cases'       => $cases,
            'staff'       => $staff,
            'open_cases'  => $open_cases,
            'closed_cases'=> $closed_cases,
            'total_cases' => $total_cases,
            'region'      => $region,
        ];

        return view('regionadmin_dashboard', $data);
    }
}