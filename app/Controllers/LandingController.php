<?php

namespace App\Controllers;

class LandingController extends BaseController
{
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
        return view('landing/index');
    }
}
