<?php

namespace App\Controllers;

use App\Models\CaseModel;
use App\Models\UserModel;
use App\Models\NotificationModel;
use App\Services\ActivityLogService;

class CasesController extends BaseController
{
    protected $caseModel;
    protected $userModel;
    protected $notificationModel;
    protected $activityLogService;

    public function __construct()
    {
        $this->caseModel = new CaseModel();
        $this->userModel = new UserModel();
        $this->notificationModel = new NotificationModel();
        $this->activityLogService = new ActivityLogService();
    }

    // Helper function to create notifications
    private function createNotification($userId, $title, $description, $link = null)
    {
        return $this->notificationModel->insert([
            'user_id' => $userId,
            'title' => $title,
            'description' => $description,
            'is_new' => true,
            'link' => $link
        ]);
    }

    public function assignStaff()
    {
        log_message('debug', 'assignStaff called with POST: ' . json_encode($this->request->getPost()));
        log_message('debug', 'Session: ' . json_encode(session()->get()));
        log_message('debug', 'Assigning staff to case ID: ' . json_encode($this->request->getPost('case_id')));

        $userRole = session()->get('user_role');
        $userId = session()->get('user_id');
        $userRegion = session()->get('region');

        if (!$userId || !in_array($userRole, ['admin', 'regionadmin'])) {
            log_message('error', 'Access denied: Invalid role or not logged in. Role: ' . ($userRole ?? 'none'));
            return redirect()->back()->with('error', 'Access Denied: You do not have permission to assign staff.');
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'case_id' => 'required|numeric',
            'staff_id' => 'required|numeric',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            log_message('error', 'Validation failed: ' . json_encode($validation->getErrors()));
            return redirect()->back()->with('error', 'Invalid input: ' . implode(', ', $validation->getErrors()));
        }

        $caseId = $this->request->getPost('case_id');
        $staffId = $this->request->getPost('staff_id');

        $case = $this->caseModel->find($caseId);
        $staff = $this->userModel->find($staffId);

        if (!$case) {
            log_message('error', 'Case not found: ' . $caseId);
            return redirect()->back()->with('error', 'Invalid case.');
        }

        if (!$staff || $staff['role'] !== 'staff') {
            log_message('error', 'Invalid staff member: ' . $staffId);
            return redirect()->back()->with('error', 'Invalid staff member.');
        }

        if ($userRole === 'admin') {
            log_message('debug', 'Admin assigning staff ID ' . $staffId . ' to case ID ' . $caseId);
        } elseif ($userRole === 'regionadmin') {
            if ($case['region'] !== $userRegion || $staff['region'] !== $userRegion) {
                log_message('error', 'Regionadmin access denied: Case/Staff region mismatch. Case region: ' . ($case['region'] ?? 'none') . ', Staff region: ' . ($staff['region'] ?? 'none') . ', User region: ' . ($userRegion ?? 'none'));
                return redirect()->back()->with('error', 'Access Denied: You can only assign staff in your region.');
            }
            log_message('debug', 'Regionadmin assigning staff ID ' . $staffId . ' to case ID ' . $caseId);
        }

        $updateData = [
            'assigned_to' => $staffId,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->caseModel->update($caseId, $updateData)) {
            $this->createNotification($staffId, 'New Case Assigned', 'You have been assigned to case ID ' . $caseId, '/cases/view/' . $caseId);

            // Log assign staff action
            $this->activityLogService->logActivity(
                $userId,
                session()->get('username'),
                $userRole,
                'Assign Staff',
                'Assigned staff ID ' . $staffId . ' to case ID ' . $caseId
            );

            log_message('debug', 'Staff assigned successfully to case ID ' . $caseId);
            return match ($userRole) {
                'admin' => redirect()->to('admin_dashboard')->with('success', 'Staff assigned successfully.'),
                'regionadmin' => redirect()->to('regionadmin_dashboard')->with('success', 'Staff assigned successfully.'),
                default => redirect()->to('dashboard')->with('error', 'Unauthorized access.'),
            };
        } else {
            log_message('error', 'Failed to update case ID ' . $caseId);
            return redirect()->back()->with('error', 'Failed to assign staff.');
        }
    }

    public function view($caseId)
    {
        $session = session();
        $userId = $session->get('user_id');
        $userRole = $session->get('user_role');

        // Check if user is logged in and has a valid role
        if (!$userId || !in_array($userRole, ['admin', 'staff', 'regionadmin', 'client'])) {
            log_message('error', 'Unauthorized access to view case ID ' . $caseId . '. Role: ' . ($userRole ?? 'none'));
            $session->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        // Fetch the case with assigned user's name
        $case = $this->caseModel->select('cases.*, users.full_name as assigned_to_name')
            ->join('users', 'users.id = cases.assigned_to', 'left')
            ->find($caseId);
        if (!$case) {
            log_message('error', 'Case not found: ' . $caseId);
            $session->setFlashdata('error', 'Case not found.');
            return redirect()->to('dashboard');
        }

        // Role-based access control
        if ($userRole === 'staff' && $case['assigned_to'] != $userId) {
            log_message('error', 'Staff user ID ' . $userId . ' not assigned to case ID ' . $caseId);
            $session->setFlashdata('error', 'Unauthorized: You are not assigned to this case.');
            return redirect()->to('staff_dashboard');
        } elseif ($userRole === 'regionadmin' && $case['region'] !== $session->get('region')) {
            log_message('error', 'Regionadmin user ID ' . $userId . ' attempted to access case ID ' . $caseId . ' outside their region: ' . ($case['region'] ?? 'none'));
            $session->setFlashdata('error', 'Unauthorized: This case is not in your region.');
            return redirect()->to('regionadmin_dashboard');
        } elseif ($userRole === 'client' && $case['client_id'] != $userId) {
            log_message('error', 'Client user ID ' . $userId . ' not associated with case ID ' . $caseId);
            $session->setFlashdata('error', 'Unauthorized: You are not associated with this case.');
            return redirect()->to('client_dashboard');
        }

        // Prepare findings data
        $findingsData = [];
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
                        'finding_title' => $decoded['finding_title'] ?? $decoded['title'] ?? 'No title provided',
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
        } else {
            $findingsData = [
                'type' => 'none',
                'message' => 'No findings submitted for this case.'
            ];
        }

        // Log view case action
        $this->activityLogService->logActivity(
            $userId,
            $session->get('username'),
            $userRole,
            'View Case',
            'Viewed case ID ' . $caseId
        );

        // Return case view with findings
        return view('case_view', [
            'case' => $case,
            'findingsData' => $findingsData,
            'user_name' => $session->get('username'),
            'user_role' => $session->get('user_role'),
            'profile_image' => $session->get('profile_image') ?? 'default_head.jpg'
        ]);
    }

    public function create()
    {
        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'priority' => $this->request->getPost('priority'),
            'region' => $this->request->getPost('region'),
            'client_id' => $this->request->getPost('client_id'),
            'created_at' => date('Y-m-d H:i:s'),
            'status' => 'pending',
        ];

        if ($files = $this->request->getFileMultiple('attachments')) {
            $attachments = [];
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $file->move(WRITEPATH . 'uploads', $file->getName());
                    $attachments[] = 'uploads/' . $file->getName();
                }
            }
            $data['attachments'] = json_encode($attachments);
        }

        $role = session()->get('user_role');

        if (!in_array($role, ['admin', 'regionadmin'])) {
            session()->setFlashdata('error', 'Unauthorized access.');
            return redirect()->to('login');
        }

        if ($this->caseModel->save($data)) {
            $caseId = $this->caseModel->getInsertID();

            // Log create case action
            $this->activityLogService->logActivity(
                session()->get('user_id'),
                session()->get('username'),
                $role,
                'Case Creation',
                'Created case ID ' . $caseId . ': ' . $data['title']
            );

            $regionAdmins = $this->userModel->where('role', 'regionadmin')
                                            ->where('region', $data['region'])
                                            ->findAll();
            foreach ($regionAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'New Case Created',
                    'Case ID ' . $caseId . ' created in your region: ' . $data['title'],
                    '/cases/view/' . $caseId
                );
            }

            $superAdmins = $this->userModel->where('role', 'admin')->findAll();
            foreach ($superAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'New Case Created',
                    'Case ID ' . $caseId . ' created: ' . $data['title'],
                    '/cases/view/' . $caseId
                );
            }

            if (!empty($data['client_id'])) {
                $this->createNotification(
                    $data['client_id'],
                    'New Case Created',
                    'Case ID ' . $caseId . ' created for you: ' . $data['title'],
                    '/cases/view/' . $caseId
                );
            }

            session()->setFlashdata('success', 'Case added successfully.');
        } else {
            session()->setFlashdata('error', 'Failed to add case.');
        }

        return match ($role) {
            'admin' => redirect()->to('admin_dashboard'),
            'regionadmin' => redirect()->to('regionadmin_dashboard'),
            default => redirect()->to('dashboard')->with('error', 'Unauthorized access.'),
        };
    }

    public function update_status()
    {
        if (!$this->request->is('post')) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid request method.'
            ]);
        }

        $case_id = $this->request->getPost('case_id');
        $status = $this->request->getPost('status');
        $remark = $this->request->getPost('remark');

        if (empty($case_id) || empty($status)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Case ID and status are required.'
            ]);
        }

        $data = [
            'status' => $status,
            'remark' => $remark,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->caseModel->update($case_id, $data)) {
            $updatedCase = $this->caseModel->find($case_id);
            $notificationMessage = 'Case ID ' . $case_id . ' status changed to ' . $status;

            // Log update status action
            $this->activityLogService->logActivity(
                session()->get('user_id'),
                session()->get('username'),
                session()->get('user_role'),
                'Case Status Update',
                'Updated status of case ID ' . $case_id . ' to ' . $status
            );

            if (!empty($updatedCase['assigned_to'])) {
                $this->createNotification(
                    $updatedCase['assigned_to'],
                    'Case Status Updated',
                    $notificationMessage,
                    '/cases/view/' . $case_id
                );
            }

            if (!empty($updatedCase['client_id'])) {
                $this->createNotification(
                    $updatedCase['client_id'],
                    'Case Status Updated',
                    $notificationMessage,
                    '/cases/view/' . $case_id
                );
            }

            $regionAdmins = $this->userModel->where('role', 'regionadmin')
                                            ->where('region', $updatedCase['region'])
                                            ->findAll();
            foreach ($regionAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'Case Status Updated',
                    $notificationMessage,
                    '/cases/view/' . $case_id
                );
            }

            $superAdmins = $this->userModel->where('role', 'admin')->findAll();
            foreach ($superAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'Case Status Updated',
                    $notificationMessage,
                    '/cases/view/' . $case_id
                );
            }

            session()->setFlashdata('success', 'Status updated to ' . esc($updatedCase['status']));
            return match (session()->get('user_role')) {
                'admin' => redirect()->to('admin_dashboard'),
                'regionadmin' => redirect()->to('regionadmin_dashboard'),
                'staff' => redirect()->to('dashboard'),
                'client' => redirect()->to('client_dashboard'),
                default => redirect()->to('dashboard'),
            };
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to update status.'
            ]);
        }
    }

    public function update_findings()
    {
        if (!$this->request->is('post')) {
            session()->setFlashdata('error', 'Invalid request method.');
            return redirect()->to('dashboard');
        }

        $case_id = $this->request->getPost('case_id');
        $finding_title = $this->request->getPost('finding_title');
        $incident_datetime = $this->request->getPost('incident_datetime');
        $location = $this->request->getPost('location');
        $detailed_description = $this->request->getPost('detailed_description');
        $witness_info = $this->request->getPost('witness_info');
        $evidence = $this->request->getPost('evidence');
        $recommendations = $this->request->getPost('recommendations');
        $conclusions = $this->request->getPost('conclusions');
        $file = $this->request->getFile('findings');

        if (empty($case_id)) {
            session()->setFlashdata('error', 'Case ID is required.');
            return redirect()->to('dashboard');
        }

        if (empty($finding_title)) {
            session()->setFlashdata('error', 'Findings title is required.');
            return redirect()->to('dashboard');
        }

        // Check if at least one field (besides title) or file is provided
        if (empty($incident_datetime) && empty($location) && empty($detailed_description) && 
            empty($witness_info) && empty($evidence) && empty($recommendations) && 
            empty($conclusions) && (!$file || !$file->isValid())) {
            session()->setFlashdata('error', 'At least one field (besides title) or a file must be provided.');
            return redirect()->to('dashboard');
        }

        $userId = session()->get('user_id');
        $userRole = session()->get('user_role');
        $case = $this->caseModel->find($case_id);

        if (!$case) {
            session()->setFlashdata('error', 'Case not found.');
            return redirect()->to('staff_dashboard');
        }

        if ($userRole !== 'staff' || $case['assigned_to'] != $userId) {
            session()->setFlashdata('error', 'Unauthorized: Only assigned staff can update findings.');
            return redirect()->to('staff_dashboard');
        }

        $findings = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);
            $findings = 'uploads/' . $newName;
        } else {
            $findings = json_encode([
                'finding_title' => $finding_title ?: '',
                'incident_datetime' => $incident_datetime ?: null,
                'location' => $location ?: null,
                'detailed_description' => $detailed_description ?: null,
                'witness_info' => $witness_info ?: null,
                'evidence' => $evidence ?: null,
                'recommendations' => $recommendations ?: null,
                'conclusions' => $conclusions ?: null,
                'updated_at' => date('Y-m-d H:i:s'),
                'description' => $case['findings'] ? (json_decode($case['findings'], true)['description'] ?? null) : null
            ]);
        }

        $data = [
            'findings' => $findings,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->caseModel->update($case_id, $data)) {
            // Log update findings action
            $this->activityLogService->logActivity(
                $userId,
                session()->get('username'),
                $userRole,
                'Case Findings Update',
                'Updated findings for case ID ' . $case_id
            );

            $regionAdmins = $this->userModel->where('role', 'regionadmin')
                                            ->where('region', $case['region'])
                                            ->findAll();
            foreach ($regionAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'Case Findings Updated',
                    'Findings updated for Case ID ' . $case_id . ': ' . $finding_title,
                    '/cases/view_findings/' . $case_id
                );
            }

            $superAdmins = $this->userModel->where('role', 'admin')->findAll();
            foreach ($superAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'Case Findings Updated',
                    'Findings updated for Case ID ' . $case_id . ': ' . $finding_title,
                    '/cases/view_findings/' . $case_id
                );
            }

            if (!empty($case['client_id'])) {
                $this->createNotification(
                    $case['client_id'],
                    'Case Findings Updated',
                    'Findings updated for Case ID ' . $case_id . ': ' . $finding_title,
                    '/cases/view_findings/' . $case_id
                );
            }

            session()->setFlashdata('success', 'Findings updated successfully.');
        } else {
            session()->setFlashdata('error', 'Failed to update findings.');
        }
        return redirect()->to('dashboard');
    }

    public function view_findings($caseId)
    {
        $session = session();
        $userId = $session->get('user_id');
        $userRole = $session->get('user_role');

        // Check if user is logged in and has a valid role
        if (!$userId || !in_array($userRole, ['admin', 'staff', 'regionadmin', 'client'])) {
            log_message('error', 'Unauthorized access to view findings for case ID ' . $caseId . '. Role: ' . ($userRole ?? 'none'));
            $session->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        // Fetch the case with assigned user's name
        $case = $this->caseModel->select('cases.*, users.full_name as assigned_to_name')
            ->join('users', 'users.id = cases.assigned_to', 'left')
            ->find($caseId);
        if (!$case) {
            log_message('error', 'Case not found: ' . $caseId);
            $session->setFlashdata('error', 'Case not found.');
            return match ($userRole) {
                'admin' => redirect()->to('admin_dashboard'),
                'regionadmin' => redirect()->to('regionadmin_dashboard'),
                'staff' => redirect()->to('dashboard'),
                'client' => redirect()->to('client_dashboard'),
                default => redirect()->to('dashboard'),
            };
        }

        // Role-based access control
        if ($userRole === 'staff' && $case['assigned_to'] != $userId) {
            log_message('error', 'Staff user ID ' . $userId . ' not assigned to case ID ' . $caseId);
            $session->setFlashdata('error', 'Unauthorized: You are not assigned to this case.');
            return redirect()->to('staff_dashboard');
        } elseif ($userRole === 'regionadmin' && $case['region'] !== $session->get('region')) {
            log_message('error', 'Regionadmin user ID ' . $userId . ' attempted to access case ID ' . $caseId . ' outside their region: ' . ($case['region'] ?? 'none'));
            $session->setFlashdata('error', 'Unauthorized: This case is not in your region.');
            return redirect()->to('regionadmin_dashboard');
        } elseif ($userRole === 'client' && $case['client_id'] != $userId) {
            log_message('error', 'Client user ID ' . $userId . ' not associated with case ID ' . $caseId);
            $session->setFlashdata('error', 'Unauthorized: You are not associated with this case.');
            return redirect()->to('client_dashboard');
        }

        // Prepare findings data
        $findingsData = [];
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
                        'finding_title' => $decoded['finding_title'] ?? $decoded['title'] ?? 'No title provided',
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
        } else {
            $findingsData = [
                'type' => 'none',
                'message' => 'No findings submitted for this case.'
            ];
        }

        // Log view findings action
        $this->activityLogService->logActivity(
            $userId,
            $session->get('username'),
            $userRole,
            'View Case Findings',
            'Viewed findings for case ID ' . $caseId
        );

        // Return findings view
        return view('findings_view', [
            'case' => $case,
            'findingsData' => $findingsData,
            'user_name' => $session->get('username'),
            'user_role' => $session->get('user_role'),
            'profile_image' => $session->get('profile_image') ?? 'default_head.jpg'
        ]);
    }

    public function delete($caseId)
    {
        $userRole = session()->get('user_role');
        if (!in_array($userRole, ['admin', 'regionadmin'])) {
            session()->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        $case = $this->caseModel->find($caseId);
        if (!$case) {
            session()->setFlashdata('error', 'Case not found.');
            return match ($userRole) {
                'admin' => redirect()->to('admin_dashboard'),
                'regionadmin' => redirect()->to('regionadmin_dashboard'),
                default => redirect()->to('dashboard'),
            };
        }
        if ($userRole === 'regionadmin' && $case['region'] !== session()->get('region')) {
            session()->setFlashdata('error', 'Unauthorized access to this case.');
            return redirect()->to('regionadmin_dashboard');
        }

        if ($this->caseModel->delete($caseId)) {
            // Log delete case action
            $this->activityLogService->logActivity(
                session()->get('user_id'),
                session()->get('username'),
                $userRole,
                'Case Deletion',
                'Deleted case ID ' . $caseId
            );

            $superAdmins = $this->userModel->where('role', 'admin')->findAll();
            foreach ($superAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'Case Deleted',
                    'Case ID ' . $caseId . ' has been deleted',
                    null
                );
            }

            if (!empty($case['client_id'])) {
                $this->createNotification(
                    $case['client_id'],
                    'Case Deleted',
                    'Case ID ' . $caseId . ' has been deleted',
                    null
                );
            }

            session()->setFlashdata('success', 'Case deleted successfully.');
        } else {
            session()->setFlashdata('error', 'Failed to delete case.');
        }

        return match ($userRole) {
            'admin' => redirect()->to('admin_dashboard'),
            'regionadmin' => redirect()->to('regionadmin_dashboard'),
            default => redirect()->to('dashboard')->with('error', 'Unauthorized access.'),
        };
    }

    public function edit()
    {
        if (!$this->request->is('post')) {
            session()->setFlashdata('error', 'Invalid request method.');
            return redirect()->to('dashboard');
        }

        $caseId = $this->request->getPost('case_id');
        if (empty($caseId)) {
            session()->setFlashdata('error', 'Case ID is required.');
            return redirect()->to('dashboard');
        }

        $userRole = session()->get('user_role');
        if (!in_array($userRole, ['admin', 'regionadmin'])) {
            session()->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        $case = $this->caseModel->find($caseId);
        if (!$case) {
            session()->setFlashdata('error', 'Case not found.');
            return match ($userRole) {
                'admin' => redirect()->to('admin_dashboard'),
                'regionadmin' => redirect()->to('regionadmin_dashboard'),
                default => redirect()->to('dashboard'),
            };
        }
        if ($userRole === 'regionadmin' && $case['region'] !== session()->get('region')) {
            session()->setFlashdata('error', 'Unauthorized access to this case.');
            return redirect()->to('regionadmin_dashboard');
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'category' => $this->request->getPost('category'),
            'priority' => $this->request->getPost('priority'),
            'region' => $this->request->getPost('region'),
            'client_id' => $this->request->getPost('client_id'),
            'status' => $this->request->getPost('status'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($files = $this->request->getFileMultiple('attachments')) {
            $attachments = [];
            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $file->move(WRITEPATH . 'uploads', $file->getName());
                    $attachments[] = 'uploads/' . $file->getName();
                }
            }
            $data['attachments'] = json_encode($attachments);
        }

        if ($this->caseModel->update($caseId, $data)) {
            // Log edit case action
            $this->activityLogService->logActivity(
                session()->get('user_id'),
                session()->get('username'),
                $userRole,
                'Case Edit',
                'Edited case ID ' . $caseId . ': ' . $data['title']
            );

            $regionAdmins = $this->userModel->where('role', 'regionadmin')
                                            ->where('region', $data['region'])
                                            ->findAll();
            foreach ($regionAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'Case Updated',
                    'Case ID ' . $caseId . ' updated: ' . $data['title'],
                    '/cases/view/' . $caseId
                );
            }

            $superAdmins = $this->userModel->where('role', 'admin')->findAll();
            foreach ($superAdmins as $admin) {
                $this->createNotification(
                    $admin['id'],
                    'Case Updated',
                    'Case ID ' . $caseId . ' updated: ' . $data['title'],
                    '/cases/view/' . $caseId
                );
            }

            if (!empty($data['client_id'])) {
                $this->createNotification(
                    $data['client_id'],
                    'Case Updated',
                    'Case ID ' . $caseId . ' updated: ' . $data['title'],
                    '/cases/view/' . $caseId
                );
            }

            session()->setFlashdata('success', 'Case updated successfully.');
        } else {
            session()->setFlashdata('error', 'Failed to update case.');
        }

        return match ($userRole) {
            'admin' => redirect()->to('admin_dashboard'),
            'regionadmin' => redirect()->to('regionadmin_dashboard'),
            default => redirect()->to('dashboard')->with('error', 'Unauthorized access.'),
        };
    }
}