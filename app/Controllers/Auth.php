<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AccessLogModel;
use App\Services\EmailService;

class Auth extends BaseController
{
    protected $accessLogModel;
    protected $emailService;
    protected $userModel;

    public function __construct()
    {
        $this->accessLogModel = new AccessLogModel();
        $this->emailService = new EmailService();
        $this->userModel = new UserModel();
    }

    public function register()
    {
        // Check if the user is an admin
        if (session()->get('user_role') !== 'admin') {
            log_message('error', 'Unauthorized access to register page by user: ' . (session()->get('user_name') ?? 'unknown'));
            return redirect()->to('/login')->with('error', 'Access denied: You do not have permission to access this page.');
        }

        return view('register');
    }

    public function processRegister()
    {
        // Check if the user is an admin
        if (session()->get('user_role') !== 'admin') {
            log_message('error', 'Unauthorized attempt to process registration by user: ' . (session()->get('user_name') ?? 'unknown'));
            return redirect()->to('/login')->with('error', 'Access denied: You do not have permission to access this page.');
        }

        $validation = \Config\Services::validation();

        $rules = [
            'full_name' => 'required|min_length[2]|max_length[100]',
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'phone'     => 'required|min_length[10]|max_length[20]',
            'role'      => 'required|in_list[admin,staff,client,regionadmin]',
            'region'    => 'required|min_length[2]|max_length[100]',
            'password'  => 'required|min_length[8]'
        ];

        $messages = [
            'full_name' => [
                'required' => 'Full name is required',
                'min_length' => 'Full name must be at least 2 characters long',
                'max_length' => 'Full name cannot exceed 100 characters'
            ],
            'username' => [
                'required' => 'Username is required',
                'min_length' => 'Username must be at least 3 characters long',
                'max_length' => 'Username cannot exceed 50 characters',
                'is_unique' => 'This username is already taken'
            ],
            'email' => [
                'required' => 'Email address is required',
                'valid_email' => 'Please enter a valid email address',
                'is_unique' => 'This email address is already registered'
            ],
            'phone' => [
                'required' => 'Phone number is required',
                'min_length' => 'Phone number must be at least 10 digits',
                'max_length' => 'Phone number cannot exceed 20 characters'
            ],
            'role' => [
                'required' => 'User role is required',
                'in_list' => 'Please select a valid user role'
            ],
            'region' => [
                'required' => 'Region is required',
                'min_length' => 'Region must be at least 2 characters long',
                'max_length' => 'Region cannot exceed 100 characters'
            ],
            'password' => [
                'required' => 'Password is required',
                'min_length' => 'Password must be at least 8 characters long'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->to('/register')
                ->withInput()
                ->with('error', implode('<br>', $validation->getErrors()));
        }

        // Get user data
        $plainPassword = $this->request->getPost('password');
        $sendEmail = $this->request->getPost('send_email');

        $userData = [
            'full_name' => trim($this->request->getPost('full_name')),
            'username'  => trim($this->request->getPost('username')),
            'email'     => trim(strtolower($this->request->getPost('email'))),
            'phone'     => trim($this->request->getPost('phone')),
            'role'      => $this->request->getPost('role'),
            'region'    => trim($this->request->getPost('region')),
            'password'  => password_hash($plainPassword, PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Start transaction
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Save user to database
            if (!$this->userModel->save($userData)) {
                throw new \Exception('Failed to save user to database');
            }

            // Get the inserted user ID
            $userId = $this->userModel->getInsertID();

            // Send email if requested
            $emailResult = ['success' => true, 'message' => 'Email sending skipped'];

            if ($sendEmail == '1') {
                $emailResult = $this->emailService->sendWelcomeEmail($userData, $plainPassword);
            }

            // Complete transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed');
            }

            // Log the user creation activity
            $this->logUserCreation($userId, $userData);

            // Prepare success message
            $adminName = session()->get('user_name');
            $successMessage = "✅ <strong>User Registration Successful!</strong><br>";
            $successMessage .= "User: <strong>{$userData['full_name']}</strong> ({$userData['email']})<br>";
            $successMessage .= "Role: <strong>" . ucfirst($userData['role']) . "</strong><br>";
            $successMessage .= "Region: <strong>{$userData['region']}</strong><br>";

            if ($sendEmail == '1') {
                if ($emailResult['success']) {
                    $successMessage .= "📧 Login credentials have been sent to the user's email address.";
                } else {
                    $successMessage .= "⚠️ User was registered but email sending failed. Please manually share the credentials.";
                }
            } else {
                $successMessage .= "📝 Email sending was skipped. Please manually share the credentials with the user.";
            }

            // Redirect to admin dashboard after successful registration
            return redirect()->to('/admin_dashboard')->with('success', $successMessage);

        } catch (\Exception $e) {
            // Rollback transaction
            $db->transRollback();

            log_message('error', 'User registration failed: ' . $e->getMessage());

            return redirect()->to('/register')
                ->withInput()
                ->with('error', 'Registration failed: ' . $e->getMessage());
        }
    }

    private function logUserCreation($userId, $userData)
    {
        try {
            $this->accessLogModel->insert([
                'user_id' => session()->get('user_id'),
                'username' => session()->get('user_name'),
                'role' => session()->get('user_role'),
                'ip_address' => $this->request->getIPAddress(),
                'device_info' => $this->request->getUserAgent()->getAgentString(),
                'activity_time' => date('Y-m-d H:i:s'),
                'activity_type' => 'User Creation',
                'activity_desc' => "Created new user: {$userData['full_name']} ({$userData['email']}) with role: {$userData['role']}",
                'session_id' => session()->get('session_id')
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Failed to log user creation activity: ' . $e->getMessage());
        }
    }

    public function login()
    {
        return view('login');
    }

    public function processLogin()
    {
        // Get email and password from POST request
        $email = trim(strtolower($this->request->getPost('email')));
        $password = $this->request->getPost('password');

        // Log attempt for debugging
        log_message('debug', 'Login attempt for email: ' . $email);

        // Validate input
        if (empty($email) || empty($password)) {
            log_message('debug', 'Login attempt failed: Empty email or password');
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Email and password are required.');
        }

        // Fetch user by email
        $user = $this->userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Generate a unique session ID
            $session_id = bin2hex(random_bytes(16));

            // Set session data
            session()->set([
                'user_id' => $user['id'],
                'user_role' => $user['role'],
                'user_name' => $user['full_name'],
                'region' => $user['region'],
                'email' => $user['email'],
                'session_id' => $session_id
            ]);

            // Log successful login activity
            try {
                $this->accessLogModel->insert([
                    'user_id' => $user['id'],
                    'username' => $user['full_name'],
                    'role' => $user['role'],
                    'ip_address' => $this->request->getIPAddress(),
                    'device_info' => $this->request->getUserAgent()->getAgentString(),
                    'login_time' => date('Y-m-d H:i:s'),
                    'activity_time' => date('Y-m-d H:i:s'),
                    'activity_type' => 'Login',
                    'activity_desc' => 'User logged in',
                    'session_id' => $session_id
                ]);
                log_message('debug', 'Successful login for user: ' . $user['email']);
            } catch (\Exception $e) {
                log_message('error', 'Failed to log login activity: ' . $e->getMessage());
            }

            // Redirect based on role
            switch ($user['role']) {
                case 'admin':
                    return redirect()->to('/admin_dashboard');
                case 'staff':
                    return redirect()->to('/dashboard');
                case 'client':
                    return redirect()->to('/client_dashboard');
                case 'regionadmin':
                    return redirect()->to('/regionadmin_dashboard');
                default:
                    log_message('error', 'Unknown user role for email: ' . $user['email']);
                    session()->destroy();
                    return redirect()->to('/login')->with('error', 'Unknown user role.');
            }
        } else {
            // Log failed login attempt
            log_message('debug', 'Failed login attempt for email: ' . $email . ' - Invalid email or password');
            return redirect()->to('/login')
                ->withInput()
                ->with('error', 'Invalid email or password.');
        }
    }

    public function logout()
    {
        $user_id = session()->get('user_id');
        $session_id = session()->get('session_id');

        if ($user_id && $session_id) {
            // Log logout activity
            try {
                $this->accessLogModel->insert([
                    'user_id' => $user_id,
                    'username' => session()->get('user_name'),
                    'role' => session()->get('user_role'),
                    'ip_address' => $this->request->getIPAddress(),
                    'device_info' => $this->request->getUserAgent()->getAgentString(),
                    'logout_time' => date('Y-m-d H:i:s'),
                    'activity_time' => date('Y-m-d H:i:s'),
                    'activity_type' => 'Logout',
                    'activity_desc' => 'User logged out',
                    'session_id' => $session_id
                ]);
                log_message('debug', 'Successful logout for user ID: ' . $user_id);
            } catch (\Exception $e) {
                log_message('error', 'Failed to log logout activity: ' . $e->getMessage());
            }
        }

        session()->destroy();
        return redirect()->to('/login')->with('success', 'You have successfully logged out.');
    }

    public function updatePassword()
    {
        log_message('debug', 'updatePassword method called for user ID: ' . (session()->get('user_id') ?? 'unknown'));

        // Ensure user is logged in
        if (!session()->has('user_id')) {
            log_message('error', 'Unauthorized access to updatePassword');
            return $this->response->setJSON(['success' => false, 'message' => 'Unauthorized access.'])->setStatusCode(401);
        }

        $userId = session()->get('user_id');

        // Validation rules
        $rules = [
            'current_password' => 'required',
            'new_password' => 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[A-Z]/]|regex_match[/\d/]|regex_match[/[^a-zA-Z\d]/]',
            'confirm_password' => 'required|matches[new_password]'
        ];

        $messages = [
            'current_password' => [
                'required' => 'Current password is required.'
            ],
            'new_password' => [
                'required' => 'New password is required.',
                'min_length' => 'New password must be at least 8 characters long.',
                'regex_match' => 'New password must contain at least one lowercase letter, one uppercase letter, one digit, and one special character.'
            ],
            'confirm_password' => [
                'required' => 'Password confirmation is required.',
                'matches' => 'Password confirmation does not match the new password.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => implode(', ', $this->validator->getErrors())
            ])->setStatusCode(400);
        }

        // Fetch user
        $user = $this->userModel->find($userId);
        if (!$user) {
            log_message('error', 'User not found for ID: ' . $userId);
            return $this->response->setJSON(['success' => false, 'message' => 'User not found.'])->setStatusCode(404);
        }

        // Verify current password
        $currentPassword = $this->request->getPost('current_password');
        if (!password_verify($currentPassword, $user['password'])) {
            log_message('debug', 'Incorrect current password for user ID: ' . $userId);
            return $this->response->setJSON(['success' => false, 'message' => 'Current password is incorrect.'])->setStatusCode(401);
        }

        // Prepare new password
        $newPassword = $this->request->getPost('new_password');
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Start transaction
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Update password
            if (!$this->userModel->update($userId, [
                'password' => $hashedPassword,
                'updated_at' => date('Y-m-d H:i:s')
            ])) {
                throw new \Exception('Failed to update password.');
            }

            // Log password update activity
            $this->accessLogModel->insert([
                'user_id' => $userId,
                'username' => session()->get('user_name'),
                'role' => session()->get('user_role'),
                'ip_address' => $this->request->getIPAddress(),
                'device_info' => $this->request->getUserAgent()->getAgentString(),
                'activity_time' => date('Y-m-d H:i:s'),
                'activity_type' => 'Password Update',
                'activity_desc' => 'User updated their password.',
                'session_id' => session()->get('session_id')
            ]);

            // Send confirmation email
            $emailResult = $this->emailService->sendPasswordUpdateEmail($user);
            if (!$emailResult['success']) {
                log_message('info', 'Password updated but email sending failed: ' . $emailResult['message']);
            }

            // Complete transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Database transaction failed.');
            }

            log_message('debug', 'Password updated successfully for user ID: ' . $userId);
            return $this->response->setJSON(['success' => true, 'message' => 'Password updated successfully.'])->setStatusCode(200);

        } catch (\Exception $e) {
            // Rollback transaction
            $db->transRollback();
            log_message('error', 'Password update failed for user ID: ' . $userId . ': ' . $e->getMessage());
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to update password: ' . $e->getMessage()])->setStatusCode(500);
        }
    }
}