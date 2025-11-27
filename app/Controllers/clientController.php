<?php

namespace App\Controllers;

use App\Models\CaseModel;
use App\Models\UserModel;
use App\Services\ActivityLogService;
use CodeIgniter\Controller;

class ClientController extends Controller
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

    public function dashboard()
    {
        $session = session();
        $userId = $session->get('user_id');

        // Redirect if not logged in or not a client
        if (!$userId || $session->get('user_role') !== 'client') {
            return redirect()->to('/login')->with('error', 'Please login as a client to access this page.');
        }

        // Log the dashboard access
        $this->activityLogService->logActivity(
            $userId,
            $session->get('username'),
            $session->get('user_role'),
            'View Client Dashboard',
            'Accessed client dashboard for user ID: ' . $userId
        );

        // Get all cases for this client
        $cases = $this->caseModel->where('client_id', $userId)->orderBy('updated_at', 'DESC')->findAll();

        // Pass the cases and username to the view
        return view('client_dashboard', [
            'cases' => $cases,
            'user_name' => $session->get('username')
        ]);
    }

    public function submit_case()
    {
        $session = session();
        $userId = $session->get('user_id');

        // Redirect if not logged in or not a client
        if (!$userId || $session->get('user_role') !== 'client') {
            return redirect()->to('/login')->with('error', 'Please login as a client to access this page.');
        }

        // Validate form input
        if (!$this->validate([
            'caseTitle' => 'required',
            'description' => 'required',
            'category' => 'permit_empty',
            'priority' => 'required',
            'fileUpload' => 'permit_empty|uploaded[fileUpload]|max_size[fileUpload,1024]|ext_in[fileUpload,png,jpg,jpeg,pdf]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Prepare data
        $data = [
            'client_id'   => $userId,
            'title'       => $this->request->getPost('caseTitle'),
            'description' => $this->request->getPost('description'),
            'category'    => $this->request->getPost('category'),
            'priority'    => $this->request->getPost('priority'),
            'status'      => 'Pending',
            'attachment'  => null,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        // File upload
        $file = $this->request->getFile('fileUpload');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads', $newName);
            $data['attachment'] = $newName;
        }

        // Insert case and log the action
        $caseId = $this->caseModel->insert($data, true); // Return inserted ID
        if ($caseId) {
            $this->activityLogService->logActivity(
                $userId,
                $session->get('username'),
                $session->get('user_role'),
                'Submit Case',
                'Submitted new case ID: ' . $caseId . ', Title: ' . $data['title']
            );
            return redirect()->to('/client_dashboard')->with('success', 'Case submitted successfully.');
        } else {
            return redirect()->to('/client_dashboard')->with('error', 'Failed to submit case.');
        }
    }

    public function update_profile()
    {
        $session = session();
        $userId = $session->get('user_id');

        // Redirect if not logged in or not a client
        if (!$userId || $session->get('user_role') !== 'client') {
            return redirect()->to('/myapp/login')->with('error', 'Please login as a client to access this page.');
        }

        // Validate form input
        if (!$this->validate([
            'name'     => 'required',
            'email'    => 'required|valid_email',
            'phone'    => 'required',
            'password' => 'permit_empty|min_length[6]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Prepare data
        $data = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        // Fetch current user data for comparison
        $currentUser = $this->userModel->find($userId);
        if (!$currentUser) {
            return redirect()->to('client_dashboard')->with('error', 'User not found.');
        }

        // Update profile and log the action
        $updated = $this->userModel->update($userId, $data);
        if ($updated) {
            $activityDesc = 'Updated profile: ';
            $changes = [];
            if ($data['name'] !== $currentUser['name']) {
                $changes[] = 'name to ' . $data['name'];
            }
            if ($data['email'] !== $currentUser['email']) {
                $changes[] = 'email to ' . $data['email'];
            }
            if ($data['phone'] !== $currentUser['phone']) {
                $changes[] = 'phone to ' . $data['phone'];
            }
            if (isset($data['password'])) {
                $changes[] = 'password';
            }
            $activityDesc .= empty($changes) ? 'no changes made' : implode(', ', $changes);

            $this->activityLogService->logActivity(
                $userId,
                $session->get('username'),
                $session->get('user_role'),
                'Update Client Profile',
                $activityDesc
            );

            // Update session data
            $session->set([
                'username' => $data['name'], // Align with dashboard's user_name
                'email' => $data['email'],
                'phone' => $data['phone'],
            ]);

            return redirect()->to('client_dashboard')->with('success', 'Profile updated successfully.');
        } else {
            return redirect()->to('client_dashboard')->with('error', 'Failed to update profile.');
        }
    }
}