<?php

namespace App\Models;

use CodeIgniter\Model;

class AccessLogModel extends Model
{
    protected $table = 'access_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'username', 'role', 'ip_address', 'device_info',
        'login_time', 'logout_time', 'activity_time', 'activity_type',
        'activity_desc', 'session_id'
    ];

    public function getAllLogs($limit = 10, $offset = 0)
    {
        return $this->orderBy('activity_time', 'DESC')
                    ->findAll($limit, $offset);
    }

    public function getTotalLogs()
    {
        return $this->countAll();
    }

    public function searchLogs($searchTerm, $limit = 10, $offset = 0)
    {
        return $this->groupStart()
                    ->like('username', $searchTerm)
                    ->orLike('ip_address', $searchTerm)
                    ->groupEnd()
                    ->orderBy('activity_time', 'DESC')
                    ->findAll($limit, $offset);
    }

    public function getTotalLogsBySearch($searchTerm = null)
    {
        if ($searchTerm) {
            return $this->groupStart()
                        ->like('username', $searchTerm)
                        ->orLike('ip_address', $searchTerm)
                        ->groupEnd()
                        ->countAllResults();
        }
        return $this->countAll();
    }
}