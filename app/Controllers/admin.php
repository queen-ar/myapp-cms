<?php 

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CaseModel;

class AdminController extends BaseController
{
    public function dashboard()
    {
        // Check if the user is an admin
        if (!session()->get('is_logged_in') || session()->get('user_role') !== 'admin') {
            return redirect()->to('/login'); // Redirect to login if not admin
        }

        // Load models
        $caseModel = new CaseModel();
        $userModel = new UserModel();

        // Fetch data for the dashboard
        $data['total_cases'] = $caseModel->countAll();
        $data['open_cases'] = $caseModel->where('status', 'open')->countAllResults();
        $data['closed_cases'] = $caseModel->where('status', 'closed')->countAllResults();
        $data['pending_cases'] = $caseModel->where('status', 'pending')->countAllResults();
        $data['clients'] = $userModel->where('role', 'client')->findAll();
        $data['staff'] = $userModel->where('role', 'staff')->findAll();
        $data['cases'] = $caseModel->findAll();

        // Load the admin dashboard view
        return view('admin_dashboard', $data);
    }
}