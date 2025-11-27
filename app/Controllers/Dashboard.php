<?php

namespace App\Controllers;

use App\Models\CaseModel;
use App\Services\ActivityLogService;

class Dashboard extends BaseController
{
    protected $caseModel;
    protected $activityLogService;

    public function __construct()
    {
        $this->caseModel = new CaseModel();
        $this->activityLogService = new ActivityLogService();
    }

    public function index()
    {
        $session = session();

        // Access control: Check if the user is a staff member
        if ($session->get('user_role') !== 'staff') {
            return redirect()->to('/login')->with('error', 'Access denied.');
        }

        // Get logged-in staff ID
        $staff_id = $session->get('user_id');

        // Log the dashboard access
        $this->activityLogService->logActivity(
            $staff_id,
            $session->get('username'),
            $session->get('user_role'),
            'View Dashboard',
            'Accessed staff dashboard for user ID: ' . $staff_id
        );

        // Fetch cases assigned to this staff
        $assigned_cases = $this->caseModel->where('assigned_to', $staff_id)->findAll();

        // Calculate stats
        $total_cases   = count($assigned_cases);
        $open_cases    = count(array_filter($assigned_cases, fn($case) => $case['status'] === 'Open'));
        $pending_cases = count(array_filter($assigned_cases, fn($case) => $case['status'] === 'Pending'));
        $closed_cases  = count(array_filter($assigned_cases, fn($case) => $case['status'] === 'Closed'));

        // Get the staff's region
        $region = $session->get('region'); // Retrieve the region

        // Pass data to the view
        return view('staff_dashboard', [
            'total_cases'   => $total_cases,
            'open_cases'    => $open_cases,
            'pending_cases' => $pending_cases,
            'closed_cases'  => $closed_cases,
            'assigned_cases' => $assigned_cases,
            'region' => $region, // Pass the region to the view
        ]);
    }
}