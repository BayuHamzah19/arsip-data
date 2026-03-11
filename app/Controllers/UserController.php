<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    // Halaman hasil seleksi
    public function hasilSeleksi()
    {
        // contoh dummy data biodata peserta
        $peserta = [
            'nik'        => '3512xxxxxxxxxxxx',
            'nip'        => '1987456789',
            'nama'       => 'Budi Santoso',
            'jk'         => 'Laki-laki',
            'alamat'     => 'Jl. Mawar No. 12, Gresik',
            'jenis_tes'  => 'Tes Kompetensi'
        ];

        // contoh dummy data dokumen
        $dokumen = [
            [
                'id'        => 1,
                'jenis'     => 'KTP',
                'uraian'    => 'Scan KTP',
                'file'      => 'ktp.pdf',
                'status'    => 'DITERIMA',
                'keterangan'=> '-'
            ],
            [
                'id'        => 2,
                'jenis'     => 'Ijazah',
                'uraian'    => 'Scan Ijazah',
                'file'      => 'ijazah.pdf',
                'status'    => 'DITOLAK',
                'keterangan'=> 'Salah input ijazah'
            ],
            [
                'id'        => 3,
                'jenis'     => 'Transkrip',
                'uraian'    => 'Scan Transkrip',
                'file'      => 'transkrip.pdf',
                'status'    => 'PROSES VERIFIKASI',
                'keterangan'=> '-'
            ]
        ];

        return view('user/hasilseleksi', [
            'peserta' => $peserta,
            'dokumen' => $dokumen
        ]);
    }

    // Halaman form data peserta
    public function formData()
    {
        return view('user/formdata');
    }

    // Simpan data peserta dari form
    public function simpanData()
    {
        $data = $this->request->getPost();

        // proses simpan ke database
        // contoh: $this->pesertaModel->save($data);

        dd("Data berhasil disimpan", $data);

        return redirect()->to(base_url('user/hasilseleksi'));
    }

    // Upload dokumen
    public function upload($id)
    {
        return view('user/uploaddokumen', ['id' => $id]);
    }

    public function doUpload($id)
    {
        $file = $this->request->getFile('dokumen');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $file->move(WRITEPATH . 'uploads');
            // simpan info file ke database
        }

        return redirect()->to(base_url('user/hasilseleksi'));
    }

    // Upload ulang dokumen
    public function uploadUlang($id)
    {
        return view('user/upload_ulang', [
        'id'    => $id,
    ]);
    }

    public function doUploadUlang($id)
    {
        $file = $this->request->getFile('dokumen');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $file->move(WRITEPATH . 'uploads');
            // update info file di database
        }

        return redirect()->to(base_url('user/hasilseleksi'));
    }


}
