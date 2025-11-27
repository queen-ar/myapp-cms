<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Services\ActivityLogService;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Controller;

class Profile extends Controller
{
    use ResponseTrait;

    protected $userModel;
    protected $session;
    protected $activityLogService;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->session = session();
        $this->activityLogService = new ActivityLogService();
    }

    public function update()
    {
        // Log request for debugging
        log_message('debug', 'Profile update request received: ' . json_encode($this->request->getPost()));

        // Check if user is logged in
        if (!$this->session->get('user_id')) {
            log_message('error', 'Unauthorized access: No user_id in session');
            return $this->respond(['success' => false, 'message' => 'Unauthorized access. Please log in.'], 401);
        }

        // Define validation rules
        $validationRules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[255]',
            'profile_image' => 'permit_empty|uploaded[profile_image]|max_size[profile_image,1024]|is_image[profile_image]',
        ];

        // Validate input
        if (!$this->validate($validationRules)) {
            log_message('error', 'Validation failed: ' . json_encode($this->validator->getErrors()));
            return $this->respond([
                'success' => false,
                'message' => implode(', ', $this->validator->getErrors()),
            ], 400);
        }

        // Get form data
        $userId = $this->session->get('user_id');
        $fullName = $this->request->getPost('full_name');
        $email = $this->request->getPost('email');
        $profileImage = $this->request->getFile('profile_image');

        // Prepare data for update
        $data = [
            'user_name' => $fullName,
            'email' => $email,
        ];

        // Handle profile image upload
        $newImageName = $this->session->get('profile_image') ?? 'default_head.jpg';
        if ($profileImage && $profileImage->isValid() && !$profileImage->hasMoved()) {
            $newImageName = $profileImage->getRandomName();
            $uploadPath = FCPATH . 'Uploads/';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            if (!$profileImage->move($uploadPath, $newImageName)) {
                log_message('error', 'Failed to move profile image to ' . $uploadPath . $newImageName);
                return $this->respond(['success' => false, 'message' => 'Failed to upload profile image'], 500);
            }
            $data['profile_image'] = $newImageName;
        }

        // Update user in database
        try {
            $updated = $this->userModel->update($userId, $data);
            if (!$updated) {
                log_message('error', 'Database update failed for user ID: ' . $userId);
                return $this->respond(['success' => false, 'message' => 'Failed to update profile'], 500);
            }

            // Log the profile update action
            $activityDesc = 'Updated profile: ';
            $changes = [];
            if ($fullName !== $this->session->get('user_name')) {
                $changes[] = 'full name to ' . $fullName;
            }
            if ($email !== $this->session->get('email')) {
                $changes[] = 'email to ' . $email;
            }
            if (isset($data['profile_image']) && $data['profile_image'] !== $this->session->get('profile_image')) {
                $changes[] = 'profile image';
            }
            $activityDesc .= empty($changes) ? 'no changes made' : implode(', ', $changes);

            $this->activityLogService->logActivity(
                $userId,
                $this->session->get('username'),
                $this->session->get('user_role'),
                'Update Profile',
                $activityDesc
            );

            // Update session data
            $this->session->set([
                'user_name' => $fullName,
                'email' => $email,
                'profile_image' => $data['profile_image'] ?? $newImageName,
            ]);

            // Set flash message for fallback
            $this->session->setFlashdata('success', 'Profile updated successfully!');

            // Return JSON response for AJAX
            return $this->respond([
                'success' => true,
                'message' => 'Profile updated successfully',
                'data' => [
                    'user_name' => $fullName,
                    'email' => $email,
                    'profile_image' => $data['profile_image'] ?? null,
                ],
            ], 200);
        } catch (\Exception $e) {
            log_message('error', 'Profile update failed for user ID ' . $userId . ': ' . $e->getMessage());
            return $this->respond(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
}