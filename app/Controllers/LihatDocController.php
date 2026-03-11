<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;
use App\Models\UploadDocModel;
use CodeIgniter\Controller;

class LihatDocController extends Controller
{
    protected $pendaftaranModel;
    protected $uploadDocModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->uploadDocModel   = new UploadDocModel();
    }

    public function byNik($nik)
    {
        // cari user berdasarkan NIK
        $user = $this->pendaftaranModel->where('nik', $nik)->first();

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("User dengan NIK $nik tidak ditemukan.");
        }

        // cari dokumen berdasarkan username user tsb
        $docs = $this->uploadDocModel->where('username', $user['username'])->findAll();

        return view('admin/lihatdocuser', [
            'user' => $user,
            'upload_documents' => $docs
        ]);
    }



}
