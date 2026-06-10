<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table            = 'rooms';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama_ruangan', 'gedung', 'tipe_ruangan', 'kapasitas', 'status', 'created_at', 'updated_at'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // 1. Konstanta untuk menghindari typo (Magic Strings)
    const STATUS_AVAILABLE = 'tersedia';
    const STATUS_UNAVAILABLE = 'tidak tersedia';

    // 2. Validasi untuk menjaga data tetap bersih
    protected $validationRules = [
        'nama_ruangan' => 'required|min_length[3]',
        'kapasitas'    => 'required|integer|greater_than[0]',
        'status'       => 'required|in_list[tersedia,tidak tersedia]',
    ];

    /**
     * Helper untuk mengambil ruangan yang hanya tersedia
     */
    public function getAvailableRooms()
    {
        return $this->where('status', self::STATUS_AVAILABLE)->findAll();
    }
}