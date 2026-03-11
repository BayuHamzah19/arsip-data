<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Auth extends Controller
{
    public function login()
    {
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'admin') {
                return redirect()->to('/admin/dashboard');
            }
            return redirect()->to('/user/dashboard');
        }
        return view('auth/login'); // Pastikan view-nya ada
    }

    public function doLogin()
    {
        $session = session();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $session->set([
                    'id'        => $user['id'],
                    'logged_in' => true,
                    'username'  => $user['username'],
                    'role'      => $user['role']
                ]);

                if ($user['role'] === 'admin') {
                    return redirect()->to('/admin/dashboard');
                } else {
                    return redirect()->to('/user/dashboard');
                }
            }
        }

        $session->setFlashdata('error', 'Username atau password salah');
        return redirect()->back();
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function doRegister()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Contoh sederhana: simpan ke database (silakan sesuaikan tabelnya)
        $db = \Config\Database::connect();
        $builder = $db->table('users');

        $builder->insert([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        session()->setFlashdata('success', 'Registrasi berhasil, silakan login');
        return redirect()->to('/login');
    }

}
