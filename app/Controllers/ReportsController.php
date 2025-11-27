<?php

namespace App\Controllers;

use App\Models\CaseModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;

class ReportsController extends BaseController
{
    protected $caseModel;
    protected $userModel;
    protected $activityLogService;

    public function __construct()
    {
        $this->caseModel = new CaseModel();
        $this->userModel = new UserModel();
        $this->activityLogService = new ActivityLogService();
    }

    public function index()
    {
        $session = session();
        $userId = $session->get('user_id');
        $userRole = $session->get('user_role');
        $userRegion = $session->get('region');

        if (!in_array($userRole, ['admin', 'regionadmin'])) {
            log_message('error', 'Unauthorized access to reports. Role: ' . ($userRole ?? 'none'));
            $session->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('/');
        }

        if ($userRole === 'admin') {
            $cases = $this->caseModel->select('cases.*, users.full_name as assigned_to_name')
                ->join('users', 'users.id = cases.assigned_to', 'left')
                ->findAll();
        } else {
            $cases = $this->caseModel->select('cases.*, users.full_name as assigned_to_name')
                ->join('users', 'users.id = cases.assigned_to', 'left')
                ->where('region', $userRegion)
                ->findAll();
        }

        foreach ($cases as &$case) {
            $findingsData = ['type' => 'none', 'message' => 'No findings submitted for this case.'];
            if (!empty($case['findings'])) {
                if (!is_array($case['findings']) && file_exists(FCPATH . $case['findings'])) {
                    $findingsData = [
                        'type' => 'file',
                        'path' => $case['findings']
                    ];
                } else {
                    $decoded = is_string($case['findings']) ? json_decode($case['findings'], true) : null;
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $findingsData = [
                            'type' => 'text',
                            'finding_title' => $decoded['finding_title'] ?? 'No title provided',
                            'incident_datetime' => $decoded['incident_datetime'] ?? 'Not provided',
                            'location' => $decoded['location'] ?? 'Not provided',
                            'detailed_description' => $decoded['detailed_description'] ?? 'Not provided',
                            'witness_info' => $decoded['witness_info'] ?? 'Not provided',
                            'evidence' => $decoded['evidence'] ?? 'Not provided',
                            'recommendations' => $decoded['recommendations'] ?? 'Not provided',
                            'conclusions' => $decoded['conclusions'] ?? 'Not provided',
                            'updated_at' => $decoded['updated_at'] ?? 'Not provided',
                            'description' => $decoded['description'] ?? 'Not provided'
                        ];
                    } else {
                        $findingsData = [
                            'type' => 'none',
                            'message' => 'Invalid or missing findings data.'
                        ];
                    }
                }
            }
            $case['findings_data'] = $findingsData;
        }

        $this->activityLogService->logActivity(
            $userId,
            $session->get('username'),
            $userRole,
            'View Reports',
            'Accessed case reports page'
        );

        $data = [
            'title' => 'Case Reports',
            'cases' => $cases,
            'userRole' => $userRole,
            'user_name' => $session->get('username'),
            'user_role' => $userRole,
            'profile_image' => $session->get('profile_image') ?? 'default_head.jpg',
            'region' => $userRegion
        ];

        return view('reports_view', $data);
    }

    public function download($caseId, $format = 'txt')
    {
        $session = session();
        $userId = $session->get('user_id');
        $userRole = $session->get('user_role');
        $userRegion = $session->get('region');

        if (!in_array($userRole, ['admin', 'regionadmin'])) {
            log_message('error', 'Unauthorized access to download case ID ' . $caseId . '. Role: ' . ($userRole ?? 'none'));
            $session->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('/');
        }

        $case = $this->caseModel->select('cases.*, users.full_name as assigned_to_name')
                                ->join('users', 'users.id = cases.assigned_to', 'left')
                                ->find($caseId);
        if (!$case) {
            log_message('error', 'Case not found: ' . $caseId);
            $session->setFlashdata('error', 'Case not found.');
            return redirect()->back();
        }

        if ($userRole === 'regionadmin' && $case['region'] !== $userRegion) {
            log_message('error', 'Regionadmin user ID ' . $userId . ' attempted to access case ID ' . $caseId . ' outside their region: ' . ($case['region'] ?? 'none'));
            $session->setFlashdata('error', 'Unauthorized: This case is not in your region.');
            return redirect()->to('regionadmin_dashboard');
        }

        $findingsData = $this->getFindingsData($case);

        $this->activityLogService->logActivity(
            $userId,
            $session->get('username'),
            $userRole,
            'Download Case Report',
            'Downloaded report for case ID: ' . $caseId . ', Title: ' . $case['title'] . ', Format: ' . $format
        );

        // Generate report content
        $reportContent = $this->generateReportContent($case, $findingsData);

        $filename = 'case_report_' . $caseId . '.txt';
        return $this->response->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                              ->setHeader('Content-Type', 'text/plain')
                              ->setBody($reportContent);
    }

    private function getFindingsData($case)
    {
        $findingsData = ['type' => 'none', 'message' => 'No findings submitted for this case.'];
        if (!empty($case['findings'])) {
            if (!is_array($case['findings']) && file_exists(FCPATH . $case['findings'])) {
                $findingsData = [
                    'type' => 'file',
                    'path' => $case['findings']
                ];
            } else {
                $decoded = is_string($case['findings']) ? json_decode($case['findings'], true) : null;
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $findingsData = [
                        'type' => 'text',
                        'finding_title' => $decoded['finding_title'] ?? 'N/A',
                        'incident_datetime' => $decoded['incident_datetime'] ?? 'N/A',
                        'location' => $decoded['location'] ?? 'N/A',
                        'detailed_description' => $decoded['detailed_description'] ?? 'N/A',
                        'witness_info' => $decoded['witness_info'] ?? 'N/A',
                        'evidence' => $decoded['evidence'] ?? 'N/A',
                        'recommendations' => $decoded['recommendations'] ?? 'N/A',
                        'conclusions' => $decoded['conclusions'] ?? 'N/A',
                        'updated_at' => $decoded['updated_at'] ?? 'N/A'
                    ];
                } else {
                    $findingsData = [
                        'type' => 'none',
                        'message' => 'Invalid or missing findings data.'
                    ];
                }
            }
        }
        return $findingsData;
    }

    private function generateReportContent($case, $findingsData)
    {
        $reportContent = str_repeat("=", 66) . "\n";
        $reportContent .= str_pad("CASE MANAGEMENT SYSTEM REPORT", 66, " ", STR_PAD_BOTH) . "\n";
        $reportContent .= str_repeat("=", 66) . "\n";
        $reportContent .= str_pad("🕓 Generated On: " . date('Y-m-d H:i:s'), 66) . "\n";
        $reportContent .= str_pad("📌 Case Summary: This is a pending case reported in " . esc($case['region'] ?? 'N/A') . ", currently assigned to: " . esc($case['assigned_to_name'] ?? 'Unassigned'), 66) . "\n";
        $reportContent .= str_repeat("=", 66) . "\n\n";

        $reportContent .= str_pad("CASE REPORT", 66, " ", STR_PAD_BOTH) . "\n";
        $reportContent .= str_repeat("=", 66) . "\n\n";

        $reportContent .= str_pad("🆔  Case ID           : " . ($case['id'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("📄  Title             : " . ($case['title'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("📝  Description       : " . ($case['description'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("📂  Category          : " . ($case['category'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("🚨  Priority          : " . ($case['priority'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("📍  Region            : " . ($case['region'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("📊  Status            : " . ($case['status'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("👤  Assigned To       : " . ($case['assigned_to_name'] ?? 'Unassigned'), 66) . "\n";
        $reportContent .= str_pad("🕓  Created At        : " . ($case['created_at'] ?? 'N/A'), 66) . "\n";
        $reportContent .= str_pad("🕓  Last Updated      : " . ($case['updated_at'] ?? 'N/A'), 66) . "\n";

        $reportContent .= "\n" . str_repeat("-", 66) . "\n";
        $reportContent .= str_pad("CASE FINDINGS", 66, " ", STR_PAD_BOTH) . "\n";
        $reportContent .= str_repeat("-", 66) . "\n\n";

        if ($findingsData['type'] === 'none') {
            $reportContent .= str_pad("🔖  Finding Title    : N/A", 66) . "\n";
            $reportContent .= str_pad("🧾  Description      : " . ($findingsData['message'] ?? 'No findings submitted.'), 66) . "\n";
        } elseif ($findingsData['type'] === 'file') {
            $reportContent .= str_pad("📎  Findings File    : " . ($findingsData['path'] ?? 'N/A'), 66) . "\n";
        } else {
            $reportContent .= str_pad("🔖  Finding Title    : " . ($findingsData['finding_title'] ?? 'N/A'), 66) . "\n";
            $reportContent .= str_pad("📖  Detailed Description:", 66) . "\n";
            $detailedDescriptionLines = explode("\n", trim($findingsData['detailed_description'] ?? 'N/A'));
            foreach ($detailedDescriptionLines as $line) {
                $reportContent .= "    " . str_pad($line, 62) . "\n";
            }
            $reportContent .= str_pad("📅  Incident Date    : " . ($findingsData['incident_datetime'] ?? 'N/A'), 66) . "\n";
            $reportContent .= str_pad("📍  Location         : " . ($findingsData['location'] ?? 'N/A'), 66) . "\n";
            $reportContent .= str_pad("👥  Witness Info     : " . ($findingsData['witness_info'] ?? 'N/A'), 66) . "\n";
            $reportContent .= str_pad("🔍  Evidence         : " . ($findingsData['evidence'] ?? 'N/A'), 66) . "\n";
            $reportContent .= str_pad("💡  Recommendations  : " . ($findingsData['recommendations'] ?? 'N/A'), 66) . "\n";
            $reportContent .= str_pad("✅  Conclusions      : " . ($findingsData['conclusions'] ?? 'N/A'), 66) . "\n";
            $reportContent .= str_pad("🕓  Last Updated     : " . ($findingsData['updated_at'] ?? 'N/A'), 66) . "\n";
        }

        $reportContent .= "\n" . str_repeat("=", 66) . "\n";
        $reportContent .= str_pad("END OF CASE REPORT", 66, " ", STR_PAD_BOTH) . "\n";
        $reportContent .= str_repeat("=", 66) . "\n";
        $reportContent .= str_pad("Generated by Case Management System, © 2025 | Confidential", 66, " ", STR_PAD_BOTH) . "\n";
        $reportContent .= str_repeat("=", 66) . "\n";

        return $reportContent;
    }
}