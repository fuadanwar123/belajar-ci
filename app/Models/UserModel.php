<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'user'; 
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // 1. Ubah menjadi false karena tabel user di DB Anda tidak memiliki kolom deleted_at
    protected $useSoftDeletes   = false; 
    
    protected $protectFields    = true;
    protected $allowedFields    = ['username', 'email', 'password', 'role']; 

    // Dates
    // 2. Aktifkan timestamps jika tabel user Anda memiliki kolom created_at dan updated_at
    protected $useTimestamps = true; 
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $skipValidation       = true; 
}