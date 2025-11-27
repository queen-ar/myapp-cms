<?php

namespace App\Controllers;

use App\Models\SettingsModel;

class SettingsController extends BaseController
{
    public function index()
    {
        // ✅ Only Super Admin (role: admin) can access
        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Access denied.');
        }

        $model = new SettingsModel();
        $data['settings'] = $model->getAllSettings();

        return view('system_settings', $data);
    }

    public function update()
    {
        // ✅ Only Super Admin (role: admin) can update
        if (session()->get('user_role') !== 'admin') {
            return redirect()->to('/')->with('error', 'Unauthorized action.');
        }

        $model = new SettingsModel();
        $postData = $this->request->getPost();

        foreach ($postData as $key => $value) {
            if ($key !== 'submit') {
                $model->updateSetting($key, $value);
            }
        }

        return redirect()->to('/myapp/system-settings')->with('success', 'Settings updated successfully.');
    }
}
