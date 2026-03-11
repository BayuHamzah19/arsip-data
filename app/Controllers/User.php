<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\PendaftaranModel;

class User extends BaseController
{
   public function uploadFoto($id)
{
    $file = $this->request->getFile('foto');

    // Validasi file
    $rules = [
        'foto' => 'uploaded[foto]|max_size[foto,2048]|ext_in[foto,jpg,jpeg,png]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->with('error', $this->validator->listErrors());
    }

    if ($file && $file->isValid() && !$file->hasMoved()) {
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/foto/', $newName);

        $model = new \App\Models\PendaftaranModel();
        $model->update($id, ['foto' => $newName]);

        return redirect()->back()->with('success', 'Foto berhasil diupload');
    }

    return redirect()->back()->with('error', 'Gagal upload foto');
}

}
