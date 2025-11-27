<?php

namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $allowedFields = [
        'full_name', 'username', 'email','profile_image', 'phone', 'role', 'password', 'status', 'region' // Added region here
    ];
}