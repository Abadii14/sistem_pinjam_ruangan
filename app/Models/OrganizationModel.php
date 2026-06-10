<?php

namespace App\Models;

use CodeIgniter\Model;

class OrganizationModel extends Model
{
    protected $table            = 'organizations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'nama_ormawa', 'ketua', 'email', 'created_at', 'updated_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // TAMBAHKAN VALIDASI DI SINI
    protected $validationRules = [
        'nama_ormawa' => 'required|min_length[3]|is_unique[organizations.nama_ormawa,id,{id}]',
        'email'       => 'required|valid_email|is_unique[organizations.email,id,{id}]',
        'ketua'       => 'required|min_length[3]',
    ];

    protected $validationMessages = [
        'nama_ormawa' => [
            'required'  => 'Nama organisasi wajib diisi.',
            'is_unique' => 'Nama organisasi sudah terdaftar.',
        ],
        'email' => [
            'valid_email' => 'Format email tidak valid.',
            'is_unique'   => 'Email sudah digunakan oleh organisasi lain.',
        ],
    ];

    public function getByUserId($userId)
    {
        return $this->where('user_id', $userId)->first();
    }
}