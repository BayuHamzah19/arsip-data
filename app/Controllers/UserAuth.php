<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserAuth extends BaseController
{
    public function login()
    {
        return view('auth/user_login');
    }

    public function prosesLogin()
    {
        $session = session();
        $model = new UserModel();

        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        $user = $model->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $session->set([
                    'user_id'   => $user['id'],
                    'username'  => $user['username'],
                    'role'      => 'user',
                    'logged_in' => true
                ]);
                return redirect()->to('/user/dashboard');
            } else {
                $session->setFlashdata('error', 'Password salah!');
                return redirect()->to('/user/login');
            }
        } else {
            $session->setFlashdata('error', 'Username tidak ditemukan!');
            return redirect()->to('/user/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/user/login');
    }
}
