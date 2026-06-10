<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Langsung arahkan ke controller Auth/login
        return redirect()->to('/login');
    }
}