<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CaseModel;
use App\Services\ActivityLogService;

class UsersController extends BaseController
{
    protected $userModel;
    protected $caseModel;
    protected $activityLogService;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->caseModel = new CaseModel();
        $this->activityLogService = new ActivityLogService();
    }

    public function view(int $userId)
    {
        // Check user role
        $userRole = session()->get('user_role');
        if (!in_array($userRole, ['admin', 'Super Admin'])) {
            session()->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        // Find the user
        $user = $this->userModel->find($userId);
        if (!$user) {
            session()->setFlashdata('error', 'User not found.');
            return redirect()->to('admin_dashboard');
        }

        // Log activity
        $this->activityLogService->logActivity(
            $userId,
            session()->get('username'),
            session()->get('user_role'),
            'View User',
            'Viewed details for user ID: ' . $userId
        );

        // Load view with user data
        $data = [
            'user' => $user,
            'title' => 'User Details'
        ];

        return view('user_details', $data);
    }

    public function edit_role()
    {
        if (!$this->request->is('post')) {
            session()->setFlashdata('error', 'Invalid request method.');
            return redirect()->to('admin_dashboard');
        }

        // Check user role
        $userRole = session()->get('user_role');
        if (!in_array($userRole, ['admin', 'Super Admin'])) {
            session()->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        // Get POST data
        $userId = $this->request->getPost('user_id');
        $newRole = $this->request->getPost('role');

        // Validate input
        if (empty($userId) || empty($newRole)) {
            session()->setFlashdata('error', 'Invalid user ID or role.');
            return redirect()->to('admin_dashboard');
        }

        // Prevent editing self
        if ($userId == session()->get('user_id')) {
            session()->setFlashdata('error', 'You cannot edit your own role.');
            return redirect()->to('admin_dashboard');
        }

        // Validate role
        $validRoles = ['admin', 'staff', 'client', 'regionadmin', 'Super Admin'];
        if (!in_array($newRole, $validRoles)) {
            session()->setFlashdata('error', 'Invalid role selected.');
            return redirect()->to('admin_dashboard');
        }

        // Find the user
        $user = $this->userModel->find($userId);
        if (!$user) {
            session()->setFlashdata('error', 'User not found.');
            return redirect()->to('admin_dashboard');
        }

        // Prevent changing the last Super Admin's role
        if ($user['role'] === 'Super Admin') {
            $superAdminCount = $this->userModel->where('role', 'Super Admin')->countAllResults();
            if ($superAdminCount <= 1) {
                session()->setFlashdata('error', 'Cannot change the role of the last Super Admin.');
                return redirect()->to('admin_dashboard');
            }
        }

        // Update role
        if ($this->userModel->update($userId, ['role' => $newRole])) {
            session()->setFlashdata('success', 'User role updated successfully.');
            $this->activityLogService->logActivity(
                $userId,
                session()->get('username'),
                session()->get('user_role'),
                'Edit Role',
                'Changed role for user ID: ' . $userId . ' to ' . $newRole
            );
        } else {
            session()->setFlashdata('error', 'Failed to update user role.');
        }

        return redirect()->to('admin_dashboard');
    }

    public function toggle_status(int $userId)
    {
        if (!$this->request->is('post')) {
            session()->setFlashdata('error', 'Invalid request method.');
            return redirect()->to('admin_dashboard');
        }

        // Check user role
        $userRole = session()->get('user_role');
        if (!in_array($userRole, ['admin', 'Super Admin'])) {
            session()->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        // Prevent toggling self
        if ($userId == session()->get('user_id')) {
            session()->setFlashdata('error', 'You cannot toggle your own status.');
            return redirect()->to('admin_dashboard');
        }

        // Find the user
        $user = $this->userModel->find($userId);
        if (!$user) {
            session()->setFlashdata('error', 'User not found.');
            return redirect()->to('admin_dashboard');
        }

        // Prevent toggling the last Super Admin
        if ($user['role'] === 'Super Admin' && $user['status'] === 'Active') {
            $superAdminCount = $this->userModel->where('role', 'Super Admin')->where('status', 'Active')->countAllResults();
            if ($superAdminCount <= 1) {
                session()->setFlashdata('error', 'Cannot disable the last active Super Admin.');
                return redirect()->to('admin_dashboard');
            }
        }

        // Toggle status
        $newStatus = $user['status'] === 'Active' ? 'Inactive' : 'Active';
        if ($this->userModel->update($userId, ['status' => $newStatus])) {
            session()->setFlashdata('success', 'User status updated successfully.');
            $this->activityLogService->logActivity(
                $userId,
                session()->get('username'),
                session()->get('user_role'),
                'Toggle Status',
                'Toggled status for user ID: ' . $userId . ' to ' . $newStatus
            );
        } else {
            session()->setFlashdata('error', 'Failed to update user status.');
        }

        return redirect()->to('admin_dashboard');
    }

    public function delete(int $userId)
    {
        if (!$this->request->is('post')) {
            session()->setFlashdata('error', 'Invalid request method.');
            return redirect()->to('admin_dashboard');
        }

        // Check user role
        $userRole = session()->get('user_role');
        if ($userRole !== 'admin') {
            session()->setFlashdata('error', 'Access denied. Insufficient permissions.');
            return redirect()->to('login');
        }

        // Prevent deleting self
        if ($userId == session()->get('user_id')) {
            session()->setFlashdata('error', 'You cannot delete your own account.');
            return redirect()->to('admin_dashboard');
        }

        // Check for related cases
        $relatedCases = $this->caseModel->where('client_id', $userId)->countAllResults();
        if ($relatedCases > 0) {
            session()->setFlashdata('error', 'Cannot delete user because they are linked to ' . $relatedCases . ' case(s).');
            return redirect()->to('admin_dashboard');
        }

        // Delete user
        if ($this->userModel->delete($userId)) {
            session()->setFlashdata('success', 'User deleted successfully.');
            $this->activityLogService->logActivity(
                $userId,
                session()->get('username'),
                session()->get('user_role'),
                'Delete User',
                'Deleted user ID: ' . $userId
            );
        } else {
            session()->setFlashdata('error', 'Failed to delete user.');
        }

        return redirect()->to('admin_dashboard');
    }
}