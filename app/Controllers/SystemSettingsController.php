<?php

namespace App\Controllers;

use App\Models\SettingsModel;

class SystemSettingsController extends BaseController
{
    protected $settingsModel;

    public function __construct()
    {
        // Load the Settings model
        $this->settingsModel = new SettingsModel();
    }

    public function index()
    {
        $data['settings'] = $this->settingsModel->findAll();
        return view('system_settings', $data);
    }

    public function update()
    {
        // Check if the request method is POST
        if ($this->request->getMethod() === 'post') {
            // Validate input data
            if ($this->validate([
                'site_name' => 'required|min_length[3]',
                'contact_email' => 'required|valid_email',
                'session_timeout' => 'required|is_natural_no_zero',
                'password_policy' => 'required|is_natural_no_zero',
            ])) {
                // Prepare data for updating settings
                $settingsData = [
                    'site_name' => $this->request->getPost('site_name'),
                    'contact_email' => $this->request->getPost('contact_email'),
                    'session_timeout' => $this->request->getPost('session_timeout'),
                    'password_policy' => $this->request->getPost('password_policy'),
                ];

                // Update settings in the database
                foreach ($settingsData as $key => $value) {
                    $this->settingsModel->updateSetting($key, $value);
                }

                // Set success message
                session()->setFlashdata('success', 'Settings updated successfully.');
            } else {
                // Capture validation errors
                $errors = $this->validator->getErrors();
                log_message('error', 'Validation errors: ' . print_r($errors, true));
                session()->setFlashdata('errors', $errors); // Store errors for display
                session()->setFlashdata('error', 'Please check your input.');
            }
        }

        return redirect()->to('/settings');
    }
}