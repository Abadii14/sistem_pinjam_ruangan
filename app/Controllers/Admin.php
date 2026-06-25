<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\OrganizationModel;
use App\Models\RoomModel;
use App\Models\ReservationModel;

class Admin extends BaseController
{
    protected $userModel;
    protected $orgModel;
    protected $roomModel;
    protected $resModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->orgModel  = new OrganizationModel();
        $this->roomModel = new RoomModel();
        $this->resModel  = new ReservationModel();
    }

    // ==========================================
    // DASHBOARD
    // ==========================================
    public function index()
    {
        $data = [
            'title'          => 'Dashboard Admin',
            'total_ormawa'   => $this->orgModel->countAllResults(),
            'total_ruangan'  => $this->roomModel->countAllResults(),
            'total_reservasi'=> $this->resModel->countAllResults(),
            'res_menunggu'   => $this->resModel->where('status', 'menunggu')->countAllResults(),
            'res_disetujui'  => $this->resModel->where('status', 'disetujui')->countAllResults(),
            'res_ditolak'    => $this->resModel->where('status', 'ditolak')->countAllResults(),
            'res_selesai'    => $this->resModel->where('status', 'selesai')->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }

    // ==========================================
    // CRUD ORMAWA
    // ==========================================
    public function orgIndex()
    {
        $data = [
            'title'         => 'Data ORMAWA',
            'organizations' => $this->orgModel->select('organizations.*, users.username')
                                             ->join('users', 'users.id = organizations.user_id')
                                             ->findAll()
        ];
        return view('admin/organizations/index', $data);
    }

    public function orgCreate()
    {
        $data = [
            'title' => 'Tambah ORMAWA'
        ];
        return view('admin/organizations/create', $data);
    }

    public function orgAttemptCreate()
    {
        $rules = [
            'username'     => 'required|is_unique[users.username]|alpha_dash|min_length[3]',
            'password'     => 'required|min_length[6]',
            'nama_ormawa'  => 'required',
            'ketua'        => 'required',
            'email' => 'required|valid_email|is_unique[organizations.email]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Create User
        $userId = $this->userModel->insert([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'ormawa'
        ]);

        // Create Organization Profile
        $this->orgModel->insert([
            'user_id'     => $userId,
            'nama_ormawa' => $this->request->getPost('nama_ormawa'),
            'ketua'       => $this->request->getPost('ketua'),
            'email'       => $this->request->getPost('email'),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan ORMAWA.');
        }

        return redirect()->to('/admin/organizations')->with('success', 'ORMAWA berhasil ditambahkan.');
    }

    public function orgEdit($id)
    {
        $org = $this->orgModel->find($id);
        if (!$org) {
            return redirect()->to('/admin/organizations')->with('error', 'Data ORMAWA tidak ditemukan.');
        }

        $user = $this->userModel->find($org['user_id']);

        $data = [
            'title'        => 'Edit ORMAWA',
            'organization' => $org,
            'user'         => $user
        ];
        return view('admin/organizations/edit', $data);
    }

    public function orgAttemptEdit($id)
    {
        $org = $this->orgModel->find($id);
        if (!$org) {
            return redirect()->to('/admin/organizations')->with('error', 'Data ORMAWA tidak ditemukan.');
        }

        $rules = [
            'username'     => "required|alpha_dash|min_length[3]|is_unique[users.username,id,{$org['user_id']}]",
            'nama_ormawa'  => 'required',
            'ketua'        => 'required',
            'email' => "required|valid_email|is_unique[organizations.email,id,{$id}]",
        ];

        // Check if password is being changed
        if ($this->request->getPost('password')) {
            $rules['password'] = 'min_length[6]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Update User
        $userUpdate = [
            'username' => $this->request->getPost('username')
        ];
        if ($this->request->getPost('password')) {
            $userUpdate['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        $this->userModel->update($org['user_id'], $userUpdate);

        // Update Org
        $this->orgModel->update($id, [
            'nama_ormawa' => $this->request->getPost('nama_ormawa'),
            'ketua'       => $this->request->getPost('ketua'),
            'email'       => $this->request->getPost('email'),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui ORMAWA.');
        }

        return redirect()->to('/admin/organizations')->with('success', 'ORMAWA berhasil diperbarui.');
    }

    public function orgDelete($id)
{
    $org = $this->orgModel->find($id);
    if (!$org) {
        return redirect()->to('/admin/organizations')->with('error', 'Data ORMAWA tidak ditemukan.');
    }

    // --- REKOMENDASI UNTUK KEBAIKAN WEBSITE: Hapus Berkas Fisik PDF ---
    // Ambil semua reservasi milik organisasi ini untuk dihapus file surat & rundownnya
    $reservations = $this->resModel->where('organisasi_id', $id)->findAll();
    foreach ($reservations as $res) {
        if (!empty($res['surat_permohonan'])) {
            $pathSurat = WRITEPATH . 'uploads/surat_permohonan/' . basename($res['surat_permohonan']);
            if (file_exists($pathSurat)) {
                @unlink($pathSurat); // Hapus file surat permohonan dari server
            }
        }
        if (!empty($res['rundown'])) {
            $pathRundown = WRITEPATH . 'uploads/rundown/' . basename($res['rundown']);
            if (file_exists($pathRundown)) {
                @unlink($pathRundown); // Hapus file rundown dari server
            }
        }
    }
    // -----------------------------------------------------------------

    // Menghapus user akan otomatis menghapus organisasi & reservasi di DB via Cascade
    if ($this->userModel->delete($org['user_id'])) {
        return redirect()->to('/admin/organizations')->with('success', 'ORMAWA beserta seluruh berkasnya berhasil dihapus.');
    }

    return redirect()->to('/admin/organizations')->with('error', 'Gagal menghapus ORMAWA.');
}

    public function orgDetail($id)
    {
        $org = $this->orgModel->select('organizations.*, users.username')
                             ->join('users', 'users.id = organizations.user_id')
                             ->where('organizations.id', $id)
                             ->first();
        if (!$org) {
            return redirect()->to('/admin/organizations')->with('error', 'Data ORMAWA tidak ditemukan.');
        }

        $data = [
            'title'        => 'Detail ORMAWA',
            'organization' => $org,
            'reservations' => $this->resModel->getDetailedReservations(['organisasi_id' => $id])
        ];
        return view('admin/organizations/detail', $data);
    }

    // ==========================================
    // CRUD RUANGAN
    // ==========================================
    public function roomIndex()
    {
        $data = [
            'title' => 'Data Ruangan',
            'rooms' => $this->roomModel->findAll()
        ];
        return view('admin/rooms/index', $data);
    }

    public function roomCreate()
    {
        $data = [
            'title' => 'Tambah Ruangan'
        ];
        return view('admin/rooms/create', $data);
    }

    public function roomAttemptCreate()
    {
        $rules = [
            'nama_ruangan' => 'required',
            'gedung'       => 'required',
            'tipe_ruangan' => 'required',
            'kapasitas'    => 'required|integer|greater_than[0]',
            'status'       => 'required|in_list[tersedia,tidak tersedia]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->roomModel->insert([
            'nama_ruangan' => $this->request->getPost('nama_ruangan'),
            'gedung'       => $this->request->getPost('gedung'),
            'tipe_ruangan' => $this->request->getPost('tipe_ruangan'),
            'kapasitas'    => $this->request->getPost('kapasitas'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/rooms')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function roomEdit($id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to('/admin/rooms')->with('error', 'Data ruangan tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Ruangan',
            'room'  => $room
        ];
        return view('admin/rooms/edit', $data);
    }

    public function roomAttemptEdit($id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to('/admin/rooms')->with('error', 'Data ruangan tidak ditemukan.');
        }

        $rules = [
            'nama_ruangan' => 'required',
            'gedung'       => 'required',
            'tipe_ruangan' => 'required',
            'kapasitas'    => 'required|integer|greater_than[0]',
            'status'       => 'required|in_list[tersedia,tidak tersedia]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->roomModel->update($id, [
            'nama_ruangan' => $this->request->getPost('nama_ruangan'),
            'gedung'       => $this->request->getPost('gedung'),
            'tipe_ruangan' => $this->request->getPost('tipe_ruangan'),
            'kapasitas'    => $this->request->getPost('kapasitas'),
            'status'       => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/rooms')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function roomDelete($id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to('/admin/rooms')->with('error', 'Data ruangan tidak ditemukan.');
        }

        // Hapus berkas fisik pdf dari reservasi yang terkait ruangan ini sebelum dihapus
        $reservations = $this->resModel->where('room_id', $id)->findAll();
        foreach ($reservations as $res) {
            if (!empty($res['surat_permohonan'])) {
                $pathSurat = WRITEPATH . 'uploads/surat_permohonan/' . basename($res['surat_permohonan']);
                if (file_exists($pathSurat)) {
                    @unlink($pathSurat);
                }
            }
            if (!empty($res['rundown'])) {
                $pathRundown = WRITEPATH . 'uploads/rundown/' . basename($res['rundown']);
                if (file_exists($pathRundown)) {
                    @unlink($pathRundown);
                }
            }
        }

        if ($this->roomModel->delete($id)) {
            return redirect()->to('/admin/rooms')->with('success', 'Ruangan berhasil dihapus.');
        }

        return redirect()->to('/admin/rooms')->with('error', 'Gagal menghapus ruangan.');
    }

    public function roomDetail($id)
    {
        $room = $this->roomModel->find($id);
        if (!$room) {
            return redirect()->to('/admin/rooms')->with('error', 'Data ruangan tidak ditemukan.');
        }

        $data = [
            'title'        => 'Detail Ruangan',
            'room'         => $room,
            'reservations' => $this->resModel->getDetailedReservations(['room_id' => $id])
        ];
        return view('admin/rooms/detail', $data);
    }

    // ==========================================
    // KELOLA RESERVASI
    // ==========================================
    public function resIndex()
    {
        $filters = [
            'tanggal' => $this->request->getGet('tanggal'),
            'room_id' => $this->request->getGet('room_id'),
            'status'  => $this->request->getGet('status'),
        ];

        $data = [
            'title'        => 'Kelola Reservasi',
            'reservations' => $this->resModel->getDetailedReservations(array_filter($filters)),
            'rooms'        => $this->roomModel->findAll(),
            'filter_vals'  => $filters
        ];

        return view('admin/reservations/index', $data);
    }

    public function resDetail($id)
    {
        $res = $this->resModel->getDetailedReservation($id);
        if (!$res) {
            return redirect()->to('/admin/reservations')->with('error', 'Reservasi tidak ditemukan.');
        }

        $data = [
            'title'       => 'Detail Reservasi',
            'reservation' => $res
        ];

        return view('admin/reservations/detail', $data);
    }

    /**
     * Menyetujui pengajuan reservasi dan otomatis menolak pengajuan lain yang bentrok
     */
        public function resApprove($id)
        {
            // 1. Cari data reservasi yang ingin disetujui
            $res = $this->resModel->find($id);
            if (!$res) {
                return redirect()->to('/admin/reservations')->with('error', 'Reservasi tidak ditemukan.');
            }

            // 2. Validasi Keamanan Ganda (Double-Check Overlap)
            // Mencegah jika ada 2 admin membuka tab berbeda dan tidak sengaja menyetujui 2 jadwal bentrok bersamaan
            $hasConflict = $this->resModel->checkOverlap($res['room_id'], $res['tanggal'], $res['jam_mulai'], $res['jam_selesai'], $id);
            if ($hasConflict) {
                return redirect()->back()->with('error', 'Gagal menyetujui. Ruangan sudah resmi digunakan oleh kegiatan lain pada waktu tersebut.');
            }

            // Ambil catatan admin dari form input (jika ada)
            $catatan = $this->request->getPost('catatan_admin');

            // 3. Proses Setujui pengajuan utama ini
            $this->resModel->update($id, [
                'status'        => 'disetujui',
                'catatan_admin' => $catatan ? $catatan : 'Pengajuan Anda telah ditinjau dan disetujui oleh Admin.'
            ]);

            // ======================================================================
            // LOGIKA AUTO-REJECT (Hanya Menyaring Jam yang Benar-benar Bentrok)
            // ======================================================================
            
            // Cari semua data reservasi lain yang posisinya "mengantre" (menunggu) 
            // di ruangan yang sama, tanggal yang sama, DAN jamnya bertabrakan.
            $overlappingReservations = $this->resModel
                ->where('room_id', $res['room_id'])
                ->where('tanggal', $res['tanggal'])
                ->where('status', 'menunggu')
                ->where('id !=', $id) // Kecualikan data utama yang baru saja disetujui di atas
                ->where('jam_mulai <', $res['jam_selesai']) // Syarat bentrok: Jam mulai lama sebelum jam selesai baru
                ->where('jam_selesai >', $res['jam_mulai']) // Syarat bentrok: Jam selesai lama setelah jam mulai baru
                ->findAll();

            // Lakukan perulangan untuk menolak semua pengajuan yang terdeteksi bentrok
            foreach ($overlappingReservations as $bentrok) {
                $this->resModel->update($bentrok['id'], [
                    'status'        => 'ditolak',
                    // Memberikan alasan penolakan sistem yang sangat informatif dan transparan bagi ORMAWA lain
                    'catatan_admin' => 'SISTEM OTOMATIS: Mohon maaf, pengajuan Anda ditolak secara otomatis oleh sistem karena ruangan pada waktu tersebut telah disetujui untuk kegiatan lain ("' . $res['nama_kegiatan'] . '").'
                ]);
            }
            // ======================================================================

            // Redirect kembali ke halaman detail dengan pesan sukses
            return redirect()->to("/admin/reservations")
                            ->with('success', 'Reservasi berhasil disetujui. Pengajuan lain yang bentrok pada jadwal tersebut telah otomatis ditolak oleh sistem.');
        }

    // Pastikan fungsi Tolak di app/Controllers/Admin.php Anda seperti ini:
    public function resReject($id)
    {
        $res = $this->resModel->find($id);
        if (!$res) {
            return redirect()->to('/admin/reservations')->with('error', 'Reservasi tidak ditemukan.');
        }

        $catatan = trim($this->request->getPost('catatan_admin') ?? '');

        // Validasi: Jika status sebelumnya disetujui, alasan pembatalan wajib diisi
        if ($res['status'] === 'disetujui' && empty($catatan)) {
            return redirect()->back()->withInput()->with('error', 'Alasan pembatalan/penolakan wajib diisi untuk permohonan yang sudah disetujui.');
        }

        $this->resModel->update($id, [
            'status'        => 'ditolak',
            'catatan_admin' => $catatan ? $catatan : 'Mohon maaf, pengajuan Anda belum dapat disetujui setelah ditinjau oleh Admin.'
        ]);

        return redirect()->to("/admin/reservations/detail/{$id}")->with('success', 'Reservasi berhasil dibatalkan dan ditolak.');
    }

    public function deleteReservation($id)
    {
        $res = $this->resModel->find($id);

        if (!$res) {
            return redirect()->to('/admin/reservations')->with('error', 'Data reservasi tidak ditemukan.');
        }

        // Cek apakah reservasi sudah selesai (baik lewat status database selesai maupun lewat batas waktu)
        $isFinished = ($res['status'] === 'selesai') || ($res['status'] === 'disetujui' && (new \DateTime('now', new \DateTimeZone('Asia/Makassar')) > new \DateTime($res['tanggal'] . ' ' . $res['jam_selesai'], new \DateTimeZone('Asia/Makassar'))));

        if ($res['status'] === 'disetujui' && !$isFinished) {
            return redirect()->back()->with('error', 'Reservasi yang sedang berlangsung atau akan datang tidak dapat dihapus.');
        }

        // Hapus berkas fisik dari server sebelum menghapus record database
        if (!empty($res['surat_permohonan'])) {
            $pathSurat = WRITEPATH . 'uploads/surat_permohonan/' . basename($res['surat_permohonan']);
            if (file_exists($pathSurat)) {
                @unlink($pathSurat);
            }
        }
        if (!empty($res['rundown'])) {
            $pathRundown = WRITEPATH . 'uploads/rundown/' . basename($res['rundown']);
            if (file_exists($pathRundown)) {
                @unlink($pathRundown);
            }
        }

        $this->resModel->delete($id);
        return redirect()->to('/admin/reservations')->with('success', 'Reservasi berhasil dihapus.');
    }

}
