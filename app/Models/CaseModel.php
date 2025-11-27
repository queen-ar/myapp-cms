<?php

namespace App\Models;

use CodeIgniter\Model;

class CaseModel extends Model
{
    protected $table = 'cases';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'client_id', 
        'title', 
        'description', 
        'category', 
        'priority', 
        'status',
        'region', 
        'assigned_to', 
        'attachment', 
        'feedback', 
        'created_at', 
        'findings', // ✅ Add this line
        'updated_at', 
        'resolved_at'
    ];

    public function get_statuses()
    {
        return $this->db->table('case_statuses')->get()->getResultArray();
    }
}