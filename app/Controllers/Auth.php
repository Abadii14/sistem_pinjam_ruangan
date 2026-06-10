<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\OrganizationModel;

class Auth extends BaseController
{
    protected $userModel;
    protected $orgModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->orgModel  = new OrganizationModel();
    }

    public function index()
    {
        $session = session();
        if ($session->get('logged_in')) {
            if ($session->get('role') === 'admin') {
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->to('/ormawa/dashboard');
            }
        }
        return redirect()->to('/login');
    }

    public function login()
    {
        $session = session();
        if ($session->get('logged_in')) {
            if ($session->get('role') === 'admin') {
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->to('/ormawa/dashboard');
            }
        }
        return view('auth/login');
    }

    public function attemptLogin()
    {
        $session = session();
        
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        // TAMBAHKAN INI UNTUK MENCEGAH SESSION FIXATION
        session()->regenerate();

        // Set session data awal
        $sessionData = [
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'logged_in' => true,
        ];

        // Jika ORMAWA, ambil data profil organisasi berdasarkan user_id
        if ($user['role'] === 'ormawa') {
            // DIUBAH: Menggunakan query bawaan CI4 agar lebih pasti & aman
            $org = $this->orgModel->where('user_id', $user['id'])->first();
            
            if ($org) {
                $sessionData['organisasi_id'] = $org['id'];
                $sessionData['nama_ormawa']   = $org['nama_ormawa'];
            } else {
                return redirect()->back()->withInput()->with('error', 'Akun ORMAWA belum terhubung dengan profil organisasi.');
            }
        }

        $session->set($sessionData);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, Admin!');
        } else {
            return redirect()->to('/ormawa/dashboard')->with('success', 'Selamat datang, ' . $sessionData['nama_ormawa'] . '!');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout.');
    }

    /**
     * Serves uploaded PDF files securely from writable/uploads folder.
     */
    public function viewUpload($folder, $filename)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Validasi nama folder untuk mencegah manipulasi
        if (!in_array($folder, ['surat_permohonan', 'rundown'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // DIUBAH (SECURITY FIX): Bersihkan nama file menggunakan basename() 
        // untuk mencegah celah keamanan Directory Traversal (../)
        $safeFilename = basename($filename);
        $filepath = WRITEPATH . 'uploads/' . $folder . '/' . $safeFilename;

        if (!file_exists($filepath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Mengembalikan file agar bisa dilihat langsung di browser (inline)
        return $this->response->download($filepath, null)->inline();
    }
}