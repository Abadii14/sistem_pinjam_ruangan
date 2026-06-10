<?php

namespace App\Models; // Ini wajib ada!

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users'; // Sesuaikan dengan nama tabel di database Anda
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'role']; // Sesuaikan dengan kolom Anda
}