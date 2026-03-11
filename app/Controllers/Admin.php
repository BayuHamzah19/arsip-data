<?php

namespace App\Controllers;
use App\Models\PendaftaranModel;

class Admin extends BaseController
{
    public function index()
    {
        $model = new PendaftaranModel();
        $data['pendaftaran'] = $model->findAll();

        return view('admin/dashboard', $data);
    }

    public function tambahUser()
    {
        $username = $this->request->getPost('username');
        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        $role = $this->request->getPost('role');

        $userModel = new \App\Models\UserModel();

        $userModel->insert([
            'username' => $username,
            'password' => $password,
            'role' => $role
        ]);

        return redirect()->to('/admin')->with('success', 'User berhasil ditambahkan');
    }
}
