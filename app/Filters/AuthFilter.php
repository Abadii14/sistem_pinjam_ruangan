<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Periksa izin peran jika parameter diteruskan ke filter (misal: auth:admin)
        if (!empty($arguments)) {
            $userRole = $session->get('role');
            if (!in_array($userRole, $arguments)) {
                if ($userRole === 'admin') {
                    return redirect()->to('/admin/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
                } elseif ($userRole === 'ormawa') {
                    return redirect()->to('/ormawa/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
                } else {
                    // JIKA ROLE TIDAK DIKENALI: Paksa logout demi keamanan
                    $session->destroy();
                    return redirect()->to('/login')->with('error', 'Sesi Anda tidak valid, silakan login kembali.');
                }
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed
    }
}
