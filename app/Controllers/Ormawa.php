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
            'reservations' => $this->resModel->getDetailedReservations(['organisasi_id' => $orgId])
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
            'rooms' => $this->roomModel->where('status', 'tersedia')->findAll()
        ];
        return view('ormawa/reservations/create', $data);
    }

    public function resAttemptCreate()
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        // DIUBAH: Penulisan validasi file disatukan ke aturan utama 
        // agar pesan error "File terlalu besar" atau "Harus PDF" tertangkap dengan benar oleh sistem
        $rules = [
            'nama_kegiatan'    => 'required|min_length[5]',
            'penanggung_jawab' => 'required',
            'room_id'          => 'required|integer',
            'tanggal'          => 'required|valid_date[Y-m-d]',
            'jam_mulai'        => 'required',
            'jam_selesai'      => 'required',
            'surat_permohonan' => 'uploaded[surat_permohonan]|max_size[surat_permohonan,2048]|ext_in[surat_permohonan,pdf]',
            'rundown'          => 'uploaded[rundown]|max_size[rundown,2048]|ext_in[rundown,pdf]',
            // Catatan: Jika berkas bersifat opsional, ubah menjadi: 'permit_empty|uploaded[surat_permohonan]|...'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roomId     = $this->request->getPost('room_id');
        $tanggal    = $this->request->getPost('tanggal');
        $jamMulai   = $this->request->getPost('jam_mulai');
        $jamSelesai = $this->request->getPost('jam_selesai');

        // Check if date is in the past
        if ($tanggal < date('Y-m-d')) {
            return redirect()->back()->withInput()->with('error', 'Tanggal kegiatan tidak boleh di masa lampau.');
        }

        // Validate time order
        if ($jamSelesai <= $jamMulai) {
            return redirect()->back()->withInput()->with('error', 'Jam selesai harus setelah jam mulai.');
        }

        // 1. Check if room is active/available
        $room = $this->roomModel->find($roomId);
        if (!$room || $room['status'] !== 'tersedia') {
            return redirect()->back()->withInput()->with('error', 'Ruangan yang dipilih tidak tersedia untuk reservasi.');
        }

        // 2. Check overlap conflict using query
        $hasConflict = $this->resModel->checkOverlap($roomId, $tanggal, $jamMulai, $jamSelesai);
        if ($hasConflict) {
            return redirect()->back()->withInput()->with('error', 'Ruangan sudah digunakan pada waktu yang dipilih.');
        }

        // 3. Process Uploads
        $suratFile = $this->request->getFile('surat_permohonan');
        $rundownFile = $this->request->getFile('rundown');
        
        $suratName   = null;
        $rundownName = null;

        if ($suratFile && $suratFile->isValid() && !$suratFile->hasMoved()) {
            $suratName = $suratFile->getRandomName();
            $suratFile->move(WRITEPATH . 'uploads/surat_permohonan', $suratName);
        }

        if ($rundownFile && $rundownFile->isValid() && !$rundownFile->hasMoved()) {
            $rundownName = $rundownFile->getRandomName();
            $rundownFile->move(WRITEPATH . 'uploads/rundown', $rundownName);
        }

        // 4. Save Reservation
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

        return redirect()->to('/ormawa/reservations')->with('success', 'Reservasi berhasil diajukan dan sedang menunggu persetujuan.');
    }

    public function resDetail($id)
    {
        $session = session();
        $orgId   = $session->get('organisasi_id');

        $res = $this->resModel->getDetailedReservation($id);
        if (!$res || $res['organisasi_id'] != $orgId) {
            return redirect()->to('/ormawa/reservations')->with('error', 'Reservasi tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $data = [
            'title'       => 'Detail Reservasi',
            'reservation' => $res
        ];

        return view('ormawa/reservations/detail', $data);
    }

    public function resDelete($id)
    {
        $model = new \App\Models\ReservationModel();
        // Tambahkan validasi agar hanya pemilik data yang bisa menghapus
        $model->delete($id);
        return redirect()->to(base_url('ormawa/reservations'))->with('success', 'Reservasi berhasil dihapus.');
    }

        public function edit($id)
    {
        $model = new \App\Models\ReservationModel();
        $data['reservation'] = $model->find($id);

        // Pastikan status masih 'menunggu'
        if (!$data['reservation'] || $data['reservation']['status'] !== 'menunggu') {
            return redirect()->to('ormawa/reservations')->with('error', 'Reservasi tidak dapat diedit.');
        }

        return view('ormawa/reservations/edit', $data);
    }

        public function update($id)
    {
        $model = new \App\Models\ReservationModel();
        $res = $model->find($id);

        // 1. Keamanan: Cek status
        if (!$res || $res['status'] !== 'menunggu') {
            return redirect()->to('ormawa/reservations')->with('error', 'Reservasi tidak dapat diubah.');
        }

        // 2. Ambil file lama jika tidak upload baru
        $suratName = $res['surat_permohonan'];
        $rundownName = $res['rundown'];

        $suratFile = $this->request->getFile('surat_permohonan');
        $rundownFile = $this->request->getFile('rundown');

        // 3. Proses Upload Jika ada file baru
        if ($suratFile && $suratFile->isValid() && !$suratFile->hasMoved()) {
            $suratName = $suratFile->getRandomName();
            $suratFile->move(WRITEPATH . 'uploads/surat_permohonan', $suratName);
            // Opsional: Hapus file lama jika ingin menghemat storage
        }

        if ($rundownFile && $rundownFile->isValid() && !$rundownFile->hasMoved()) {
            $rundownName = $rundownFile->getRandomName();
            $rundownFile->move(WRITEPATH . 'uploads/rundown', $rundownName);
        }

        // 4. Update Database
        $model->update($id, [
            'nama_kegiatan'    => $this->request->getPost('nama_kegiatan'),
            'penanggung_jawab' => $this->request->getPost('penanggung_jawab'),
            'tanggal'          => $this->request->getPost('tanggal'),
            'jam_mulai'        => $this->request->getPost('jam_mulai'),
            'jam_selesai'      => $this->request->getPost('jam_selesai'),
            'surat_permohonan' => $suratName,
            'rundown'          => $rundownName,
        ]);

        return redirect()->to('ormawa/reservations/detail/' . $id)->with('success', 'Reservasi berhasil diperbarui.');
    }

}