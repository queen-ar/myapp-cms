<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CaseModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        $session = session();

        // Access control: Only admin role allowed
        if ($session->get('user_role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied.');
        }

        // Load models
        $userModel = new UserModel();
        $caseModel = new CaseModel();

        // Fetch users
        $clients = $userModel->where('role', 'client')->findAll();
        $staff   = $userModel->where('role', 'staff')->findAll();
        $regionAdmins = $userModel->where('role', 'regionadmin')->findAll();
        $admins  = $userModel->where('role', 'admin')->findAll();
        $users   = $userModel->findAll(); // Fetch all users

        // Fetch cases and compute stats
        $cases         = $caseModel->findAll();
        $total_cases   = count($cases);
        $open_cases    = $caseModel->where('status', 'Open')->countAllResults();
        $closed_cases  = $caseModel->where('status', 'Closed')->countAllResults();
        $pending_cases = $caseModel->where('status', 'Pending')->countAllResults();

        // Get total user counts
$totalUsers = count($clients) + count($staff) + count($admins) + count($regionAdmins);
        $regionAdminsCount = count($regionAdmins);

        
    // ✅ Define regionAdminsCount
    $regionAdminsCount = count($regionAdmins);

        // Pass data to the view
        return view('admin_dashboard', [
            'clients'       => $clients,
            'staff'         => $staff,
            'admins'        => $admins,
            'users'         => $users, // Pass users to the view
            'cases'         => $cases,
            'total_cases'   => $total_cases,
            'open_cases'    => $open_cases,
            'closed_cases'  => $closed_cases,
            'pending_cases' => $pending_cases,
            'totalUsers'    => $totalUsers,
            'adminsCount'   => count($admins),
            'staffsCount'   => count($staff),
            'clientsCount'  => count($clients),
            'regionadminsCount'=>count($regionAdmins),
        ]);
    }

    public function add()
    {
        // Check if the user is an admin
        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/login')->with('error', 'Access denied: You do not have permission to add users.');
        }

        // Load the UserModel
        $userModel = new UserModel();

        // Validate input
        $validation =  \Config\Services::validation();
        $validation->setRules([
            'full_name'        => 'required|min_length[3]',
            'username'         => 'required|min_length[3]|is_unique[users.username]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'phone'            => 'required',
            'region'           => 'required',
            'role'             => 'required',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ]);

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Create new user data
        $userData = [
            'full_name' => $this->request->getPost('full_name'),
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'phone'     => $this->request->getPost('phone'),
            'region'    => $this->request->getPost('region'),
            'role'      => $this->request->getPost('role'),
            'password'  => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT), // Hash the password
        ];

        // Save the user
        $userModel->save($userData);

        // Set success message
        return redirect()->to('admin_dashboard')->with('success', 'User added successfully!');
    }
}