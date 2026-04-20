<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password'];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    public function getAdminByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    public function verifyAdmin($username, $password)
    {
        $admin = $this->getAdminByUsername($username);
        
        if ($admin && $password === $admin['password']) {
            return $admin;
        }
        
        return false;
    }
}
