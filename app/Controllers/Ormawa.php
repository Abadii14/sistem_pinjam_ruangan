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
            'res_selesai'    => $this->resModel->where('organisasi_id', $orgId)->where('status', 'selesai')->countAllResults(),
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

        // Proteksi: Hanya pemilik data yang bisa menghapus dan hanya jika status 'menunggu'
        $res = $this->resModel->where('id', $id)->where('organisasi_id', $orgId)->first();
        if (!$res) {
            return redirect()->to('/ormawa/reservations')->with('error', 'Akses ditolak.');
        }

        if ($res['status'] !== 'menunggu') {
            return redirect()->to('/ormawa/reservations')->with('error', 'Hanya pengajuan dengan status "Menunggu" yang dapat dibatalkan/dihapus.');
        }

        // Hapus file fisik dari server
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
        return redirect()->to('/ormawa/reservations')->with('success', 'Reservasi berhasil dibatalkan dan dihapus.');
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

        // 1. Validasi input dasar dan berkas
        $rules = [
            'nama_kegiatan' => 'required|min_length[5]',
            'tanggal'       => 'required|valid_date[Y-m-d]',
            'jam_mulai'     => 'required',
            'jam_selesai'   => 'required',
        ];

        // Validasi berkas jika diunggah baru
        $suratFile = $this->request->getFile('surat_permohonan');
        if ($suratFile && $suratFile->isValid()) {
            $rules['surat_permohonan'] = 'max_size[surat_permohonan,2048]|ext_in[surat_permohonan,pdf]';
        }
        $rundownFile = $this->request->getFile('rundown');
        if ($rundownFile && $rundownFile->isValid()) {
            $rules['rundown'] = 'max_size[rundown,2048]|ext_in[rundown,pdf]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $tanggal = $this->request->getPost('tanggal');
        $jamMulai = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        // Validasi logika tanggal lampau & jam selesai
        if ($tanggal < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal kegiatan tidak boleh di masa lampau.');
        }

        if ($jamSelesai <= $jamMulai) {
            return redirect()->back()->withInput()->with('error', 'Jam selesai harus setelah jam mulai.');
        }

        // 2. CEK OVERLAP
        $roomId = $res['room_id']; // Menggunakan room_id lama

        // Cek overlap, tapi KECUALIKAN id reservasi saat ini sendiri
        if ($this->resModel->checkOverlap($roomId, $tanggal, $jamMulai, $jamSelesai, $id)) {
            return redirect()->back()->withInput()->with('error', 'Waktu tersebut sudah terisi oleh reservasi lain.');
        }

        // 3. Handle File Update & Hapus File Lama
        $suratName = $res['surat_permohonan'];
        if ($suratFile && $suratFile->isValid()) {
            if (!empty($res['surat_permohonan']) && file_exists(WRITEPATH . 'uploads/surat_permohonan/' . basename($res['surat_permohonan']))) {
                @unlink(WRITEPATH . 'uploads/surat_permohonan/' . basename($res['surat_permohonan'])); // Hapus file lama
            }
            $suratName = $suratFile->getRandomName();
            $suratFile->move(WRITEPATH . 'uploads/surat_permohonan', $suratName);
        }

        $rundownName = $res['rundown'];
        if ($rundownFile && $rundownFile->isValid()) {
            if (!empty($res['rundown']) && file_exists(WRITEPATH . 'uploads/rundown/' . basename($res['rundown']))) {
                @unlink(WRITEPATH . 'uploads/rundown/' . basename($res['rundown'])); // Hapus file lama
            }
            $rundownName = $rundownFile->getRandomName();
            $rundownFile->move(WRITEPATH . 'uploads/rundown', $rundownName);
        }

        $this->resModel->update($id, [
            'nama_kegiatan'    => $this->request->getPost('nama_kegiatan'),
            'tanggal'          => $tanggal,
            'jam_mulai'        => $jamMulai,
            'jam_selesai'      => $jamSelesai,
            'surat_permohonan' => $suratName,
            'rundown'          => $rundownName,
        ]);

        return redirect()->to('/ormawa/reservations/detail/' . $id)->with('success', 'Berhasil diperbarui.');
    }

    public function resFinish($id)
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        // Proteksi: Hanya pemilik data yang bisa menyelesaikan dan hanya jika status 'disetujui'
        $res = $this->resModel->where('id', $id)->where('organisasi_id', $orgId)->first();
        if (!$res) {
            return redirect()->to('/ormawa/reservations')->with('error', 'Akses ditolak.');
        }

        // Cek jika statusnya bukan 'disetujui' atau sudah lewat waktunya
        $isFinished = ($res['status'] === 'selesai') || ($res['status'] === 'disetujui' && (new \DateTime('now', new \DateTimeZone('Asia/Makassar')) > new \DateTime($res['tanggal'] . ' ' . $res['jam_selesai'], new \DateTimeZone('Asia/Makassar'))));

        if ($res['status'] !== 'disetujui' || $isFinished) {
            return redirect()->to('/ormawa/reservations/detail/' . $id)->with('error', 'Permohonan tidak dalam masa peminjaman aktif.');
        }

        // Update status ke 'selesai' di database
        $this->resModel->update($id, [
            'status' => 'selesai',
            'catatan_admin' => 'Peminjaman diselesaikan lebih awal oleh ORMAWA.'
        ]);

        return redirect()->to('/ormawa/reservations/detail/' . $id)->with('success', 'Peminjaman ruangan berhasil diselesaikan.');
    }
}