<?php

namespace App\Controllers;

class UserDashboard extends BaseController
{
    public function index()
    {
        // Cek apakah user sudah login dan rolenya benar
        if (!session()->get('logged_in') || session()->get('role') !== 'user') {
            return redirect()->to('/user/login');
        }

        return view('user/dashboard');
    }
}
