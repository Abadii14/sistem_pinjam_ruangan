<?php

namespace App\Controllers;

use App\Models\RoomModel;
use App\Models\ReservationModel;
use App\Models\OrganizationModel;

class Ormawa extends BaseController
{
    protected $roomModel;
    protected $resModel;
    protected $orgModel;

    public function __construct()
    {
        $this->roomModel = new RoomModel();
        $this->resModel  = new ReservationModel();
        $this->orgModel  = new OrganizationModel();
    }

    /**
     * Helper untuk mengambil daftar ruangan agar tidak error undefined variable
     */
    private function getRooms()
    {
        return $this->roomModel->where('status', 'tersedia')->findAll();
    }

    // ==========================================
    // DASHBOARD
    // ==========================================
    public function index()
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        $data = [
            'title'          => 'Dashboard ORMAWA',
            'total_res'      => $this->resModel->where('organisasi_id', $orgId)->countAllResults(),
            'res_disetujui'  => $this->resModel->where('organisasi_id', $orgId)->where('status', 'disetujui')->countAllResults(),
            'res_ditolak'    => $this->resModel->where('organisasi_id', $orgId)->where('status', 'ditolak')->countAllResults(),
            'res_menunggu'   => $this->resModel->where('organisasi_id', $orgId)->where('status', 'menunggu')->countAllResults(),
        ];

        return view('ormawa/dashboard', $data);
    }

    // ==========================================
    // RESERVASI LIST
    // ==========================================
    public function resIndex()
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        $data = [
            'title'        => 'Riwayat Pengajuan',
            'reservations' => $this->resModel->getDetailedReservations(['organisasi_id' => $orgId]),
            'rooms'        => $this->getRooms() // Menggunakan helper agar aman
        ];

        return view('ormawa/reservations/index', $data);
    }

    // ==========================================
    // PENGAJUAN RESERVASI
    // ==========================================
    public function resCreate()
    {
        $data = [
            'title' => 'Ajukan Reservasi Ruangan',
            'rooms' => $this->getRooms()
        ];
        return view('ormawa/reservations/create', $data);
    }

    public function resAttemptCreate()
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        $rules = [
            'nama_kegiatan'    => 'required|min_length[5]',
            'penanggung_jawab' => 'required',
            'room_id'          => 'required|integer',
            'tanggal'          => 'required|valid_date[Y-m-d]',
            'jam_mulai'        => 'required',
            'jam_selesai'      => 'required',
            'surat_permohonan' => 'uploaded[surat_permohonan]|max_size[surat_permohonan,2048]|ext_in[surat_permohonan,pdf]',
            'rundown'          => 'uploaded[rundown]|max_size[rundown,2048]|ext_in[rundown,pdf]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roomId    = $this->request->getPost('room_id');
        $tanggal   = $this->request->getPost('tanggal');
        $jamMulai  = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        // Validasi Logika
        if ($tanggal < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal kegiatan tidak boleh di masa lampau.');
        }

        if ($jamSelesai <= $jamMulai) {
            return redirect()->back()->withInput()->with('error', 'Jam selesai harus setelah jam mulai.');
        }

        $room = $this->roomModel->find($roomId);
        if (!$room || $room['status'] !== 'tersedia') {
            return redirect()->back()->withInput()->with('error', 'Ruangan tidak tersedia.');
        }

        if ($this->resModel->checkOverlap($roomId, $tanggal, $jamMulai, $jamSelesai)) {
            return redirect()->back()->withInput()->with('error', 'Ruangan sudah digunakan pada waktu tersebut.');
        }

        // Upload File
        $suratName = $this->request->getFile('surat_permohonan')->getRandomName();
        $rundownName = $this->request->getFile('rundown')->getRandomName();
        
        $this->request->getFile('surat_permohonan')->move(WRITEPATH . 'uploads/surat_permohonan', $suratName);
        $this->request->getFile('rundown')->move(WRITEPATH . 'uploads/rundown', $rundownName);

        $this->resModel->insert([
            'organisasi_id'    => $orgId,
            'room_id'          => $roomId,
            'nama_kegiatan'    => $this->request->getPost('nama_kegiatan'),
            'penanggung_jawab' => $this->request->getPost('penanggung_jawab'),
            'tanggal'          => $tanggal,
            'jam_mulai'        => $jamMulai,
            'jam_selesai'      => $jamSelesai,
            'surat_permohonan' => $suratName,
            'rundown'          => $rundownName,
            'status'           => 'menunggu'
        ]);

        return redirect()->to('/ormawa/reservations')->with('success', 'Reservasi berhasil diajukan.');
    }

    public function resDetail($id)
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        $res = $this->resModel->getDetailedReservation($id);
        
        // Proteksi: Hanya pemilik data yang bisa melihat
        if (!$res || $res['organisasi_id'] != $orgId) {
            return redirect()->to('/ormawa/reservations')->with('error', 'Data tidak ditemukan atau Anda tidak memiliki akses.');
        }

        return view('ormawa/reservations/detail', ['title' => 'Detail Reservasi', 'reservation' => $res]);
    }

    public function resDelete($id)
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        // Proteksi: Hanya pemilik data yang bisa menghapus
        $res = $this->resModel->where('id', $id)->where('organisasi_id', $orgId)->first();
        if (!$res) {
            return redirect()->to('/ormawa/reservations')->with('error', 'Akses ditolak.');
        }

        $this->resModel->delete($id);
        return redirect()->to('/ormawa/reservations')->with('success', 'Reservasi berhasil dihapus.');
    }

    public function edit($id)
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        // Proteksi: Hanya pemilik data yang bisa edit dan hanya jika status 'menunggu'
        $res = $this->resModel->where('id', $id)->where('organisasi_id', $orgId)->first();
        if (!$res || $res['status'] !== 'menunggu') {
            return redirect()->to('/ormawa/reservations')->with('error', 'Reservasi tidak dapat diedit.');
        }

        return view('ormawa/reservations/edit', [
            'title'       => 'Edit Reservasi',
            'reservation' => $res,
            'rooms'       => $this->getRooms()
        ]);
    }

    public function update($id)
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        $res = $this->resModel->where('id', $id)->where('organisasi_id', $orgId)->first();
        if (!$res || $res['status'] !== 'menunggu') {
            return redirect()->to('/ormawa/reservations')->with('error', 'Data tidak dapat diubah.');
        }

        // 1. Tambahkan validasi input dasar
        $rules = [
            'nama_kegiatan' => 'required',
            'tanggal'       => 'required',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. CEK OVERLAP (Wajib ada di update!)
        $roomId = $res['room_id']; // Menggunakan room_id lama
        $tanggal = $this->request->getPost('tanggal');
        $jamMulai = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        // Cek overlap, tapi KECUALIKAN id reservasi saat ini sendiri agar tidak bentrok dengan datanya sendiri
        if ($this->resModel->checkOverlap($roomId, $tanggal, $jamMulai, $jamSelesai, $id)) {
            return redirect()->back()->withInput()->with('error', 'Waktu tersebut sudah terisi oleh reservasi lain.');
        }

        // 3. Handle File Update & Hapus File Lama (Clean up)
        $suratName = $res['surat_permohonan'];
        $suratFile = $this->request->getFile('surat_permohonan');
        if ($suratFile && $suratFile->isValid()) {
            if (file_exists(WRITEPATH . 'uploads/surat_permohonan/' . $suratName)) {
                unlink(WRITEPATH . 'uploads/surat_permohonan/' . $suratName); // Hapus file lama
            }
            $suratName = $suratFile->getRandomName();
            $suratFile->move(WRITEPATH . 'uploads/surat_permohonan', $suratName);
        }

        // ... (Lakukan hal yang sama untuk rundown) ...

        $this->resModel->update($id, [
            'nama_kegiatan'    => $this->request->getPost('nama_kegiatan'),
            'surat_permohonan' => $suratName,
            // ... field lainnya
        ]);

        return redirect()->to('/ormawa/reservations/detail/' . $id)->with('success', 'Berhasil diperbarui.');
    }
}