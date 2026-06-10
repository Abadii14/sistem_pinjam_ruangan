<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika user BELUM login
        if (!session()->get('logged_in')) {
            // Lempar ke halaman login
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // TAMBAHAN KEAMANAN (Optional tapi disarankan):
        // Memastikan admin tidak masuk ke area ormawa dan sebaliknya
        $uri = service('uri')->getSegment(1); // Mengambil segmen pertama (admin/ormawa)
        $role = session()->get('role');

        if ($uri === 'admin' && $role !== 'admin') {
            return redirect()->to('/ormawa/dashboard')->with('error', 'Anda tidak memiliki akses ke area Admin.');
        }

        if ($uri === 'ormawa' && $role !== 'ormawa') {
            return redirect()->to('/admin/dashboard')->with('error', 'Anda tidak memiliki akses ke area ORMAWA.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu aksi apa-apa setelah request
    }
}