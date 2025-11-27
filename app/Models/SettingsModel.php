<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model {
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['setting_key', 'setting_value'];

    // Get all settings
    public function getAllSettings() {
        return $this->findAll();
    }

    // Get a specific setting by key
    public function getSetting($key) {
        return $this->where('setting_key', $key)->first();
    }

    // Update a setting
    public function updateSetting($key, $value) {
        return $this->save(['setting_key' => $key, 'setting_value' => $value]);
    }
}