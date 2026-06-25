<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table            = 'reservations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // 1. Sesuaikan dengan kolom asli di phpMyAdmin tabel reservations
    protected $allowedFields    = [
        'organisasi_id', 
        'room_id', 
        'nama_kegiatan', 
        'penanggung_jawab', 
        'tanggal', 
        'jam_mulai', 
        'jam_selesai', 
        'surat_permohonan', 
        'rundown', 
        'status', 
        'catatan_admin'
    ];

    // Dates (Otomatis diisi CodeIgniter)
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // 2. Validasi Terpusat Khusus Pengajuan Reservasi
    protected $validationRules = [
        'organisasi_id'    => 'required|integer',
        'room_id'          => 'required|integer',
        'nama_kegiatan'    => 'required|min_length[5]|max_length[255]',
        'penanggung_jawab' => 'required|min_length[3]|max_length[100]',
        'tanggal'          => 'required|valid_date[Y-m-d]',
        'jam_mulai'        => 'required',
        'jam_selesai'      => 'required',
        'status'           => 'required|in_list[menunggu,disetujui,ditolak,selesai]',
    ];

    // Pesan error Bahasa Indonesia yang ramah untuk ORMAWA
    protected $validationMessages = [
        'nama_kegiatan' => [
            'required'   => 'Nama kegiatan wajib diisi.',
            'min_length' => 'Nama kegiatan minimal 5 karakter.'
        ],
        'penanggung_jawab' => [
            'required'   => 'Nama Penanggung Jawab (PJ) wajib diisi.',
            'min_length' => 'Nama PJ minimal 3 karakter.'
        ],
        'tanggal' => [
            'required'   => 'Tanggal kegiatan wajib ditentukan.',
            'valid_date' => 'Format tanggal tidak valid.'
        ],
        'jam_mulai' => [
            'required'   => 'Jam mulai kegiatan wajib diisi.'
        ],
        'jam_selesai' => [
            'required'   => 'Jam selesai kegiatan wajib diisi.'
        ],
    ];
    
    protected $skipValidation = false;

    // 3. FUNGSI KHUSUS YANG DIBUTUHKAN CONTROLLER ADMIN & USER
    
    /**
     * Mengambil data reservasi secara lengkap dengan JOIN nama ORMAWA dan nama RUANGAN
     */
    public function getDetailedReservations($filters = [])
    {
        $builder = $this->select('reservations.*, rooms.nama_ruangan, rooms.gedung, organizations.nama_ormawa')
                        ->join('rooms', 'rooms.id = reservations.room_id')
                        ->join('organizations', 'organizations.id = reservations.organisasi_id');

        if (!empty($filters)) {
            $builder->where($filters);
        }

        // Tampilkan dari yang paling baru diajukan
        return $builder->orderBy('reservations.created_at', 'DESC')->findAll();
    }

    /**
     * Mengambil detail satu data reservasi untuk ditinjau Admin / ORMAWA
     */
    public function getDetailedReservation($id)
    {
        return $this->select('reservations.*, rooms.nama_ruangan, rooms.gedung, rooms.tipe_ruangan, rooms.kapasitas, organizations.nama_ormawa, organizations.ketua, organizations.email')
                    ->join('rooms', 'rooms.id = reservations.room_id')
                    ->join('organizations', 'organizations.id = reservations.organisasi_id')
                    ->where('reservations.id', $id)
                    ->first();
    }

    /**
     * Validasi Keamanan Ganda: Memeriksa apakah ada jadwal yang bertabrakan (Overlapping)
     */
    public function checkOverlap($room_id, $tanggal, $jam_mulai, $jam_selesai, $exclude_id = null)
    {
        $builder = $this->where('room_id', $room_id)
                        ->where('tanggal', $tanggal)
                        ->whereIn('status', ['disetujui', 'selesai']); // Mengecek bentrok dengan yang disetujui atau selesai

        if ($exclude_id) {
            $builder->where('id !=', $exclude_id);
        }

        // Rumus Logika Bentrok Jadwal Jam: (Mulai_A < Selesai_B) DAN (Selesai_A > Mulai_B)
        $builder->groupStart()
                ->where('jam_mulai <', $jam_selesai)
                ->where('jam_selesai >', $jam_mulai)
                ->groupEnd();

        return $builder->countAllResults() > 0;
    }
}