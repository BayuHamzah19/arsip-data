<?php
namespace App\Controllers;

use App\Models\PendaftaranModel;
use App\Models\UploadDocModel;

class Pendaftaran extends BaseController
{
    protected $pendaftaranModel;
    protected $uploadDocModel;


    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
        $this->uploadDocModel = new \App\Models\UploadDocModel();
        helper('form'); // jika mau pakai form helper
    }

    // Dashboard user: tampilkan data pendaftaran milik user yang login
    public function index()
    {
        // Cek session login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $username = session()->get('username');
        if (!$username) {
            die("Session username belum ada!");
        }

        // Ambil data pendaftar milik user yang login
        $data['pendaftaran'] = $this->pendaftaranModel
                                  ->where('username', $username)
                                  ->findAll();

        return view('user/dashboard', $data);
    }

    // Form tambah pendaftaran
    public function create()
    {
        // Pastikan user login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return view('pendaftaran/form');
    }

    // Simpan data pendaftaran
    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $username = session()->get('username');
        if (!$username) {
            die("Session username belum ada, tidak bisa menyimpan data.");
        }

        // Upload folder di public supaya bisa diakses browser
        $uploadPath = FCPATH . 'uploads/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
            }

        // Validasi Dasar
        $rules = [
            'nama_lengkap'      => 'required|min_length[3]',
            'nik'               => 'required|exact_length[16]',
            'email'             => 'required|valid_email',
            'nomor_hp'          => 'required',
            'jenis_kelamin'     => 'required',
            'agama'             => 'required',
            'kabupaten'         => 'required',
            'kecamatan'         => 'required',
            'desa_kelurahan'    => 'required',
            'alamat_lengkap'    => 'required',
            'jenis_pendaftaran' => 'required',
        ];

        // Validasi File
        $existing = $this->pendaftaranModel->where('username', $username)->first();
        
        if (!$existing) {
            // Wajib upload untuk pendaftaran baru
            $rules['ktp_file'] = 'uploaded[ktp_file]|max_size[ktp_file,2048]|ext_in[ktp_file,jpg,jpeg,png,pdf,PDF]|mime_in[ktp_file,image/jpg,image/jpeg,image/png,application/pdf]';
            $rules['ijazah_file'] = 'uploaded[ijazah_file]|max_size[ijazah_file,2048]|ext_in[ijazah_file,jpg,jpeg,png,pdf,PDF]|mime_in[ijazah_file,image/jpg,image/jpeg,image/png,application/pdf]';
            $rules['transkrip_file'] = 'uploaded[transkrip_file]|max_size[transkrip_file,2048]|ext_in[transkrip_file,jpg,jpeg,png,pdf,PDF]|mime_in[transkrip_file,image/jpg,image/jpeg,image/png,application/pdf]';
        } else {
            // Opsional untuk update - hanya validasi jika ada file yang dikirim
            if ($this->request->getFile('ktp_file')->getName() != '') {
                $rules['ktp_file'] = 'max_size[ktp_file,2048]|ext_in[ktp_file,jpg,jpeg,png,pdf,PDF]|mime_in[ktp_file,image/jpg,image/jpeg,image/png,application/pdf]';
            }
            if ($this->request->getFile('ijazah_file')->getName() != '') {
                $rules['ijazah_file'] = 'max_size[ijazah_file,2048]|ext_in[ijazah_file,jpg,jpeg,png,pdf,PDF]|mime_in[ijazah_file,image/jpg,image/jpeg,image/png,application/pdf]';
            }
            if ($this->request->getFile('transkrip_file')->getName() != '') {
                $rules['transkrip_file'] = 'max_size[transkrip_file,2048]|ext_in[transkrip_file,jpg,jpeg,png,pdf,PDF]|mime_in[transkrip_file,image/jpg,image/jpeg,image/png,application/pdf]';
            }
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        $dataEntry = [
            'username'          => $username,
            'nama_lengkap'      => $this->request->getPost('nama_lengkap'),
            'nik'               => $this->request->getPost('nik'),
            'nip'               => $this->request->getPost('nip'),
            'jenis_kelamin'     => $this->request->getPost('jenis_kelamin'),
            'agama'             => $this->request->getPost('agama'),
            'kabupaten'         => $this->request->getPost('kabupaten'),
            'kecamatan'         => $this->request->getPost('kecamatan'),
            'desa_kelurahan'    => $this->request->getPost('desa_kelurahan'),
            'alamat_lengkap'    => $this->request->getPost('alamat_lengkap'),
            'jenis_pendaftaran' => $this->request->getPost('jenis_pendaftaran'),
            'email'             => $this->request->getPost('email'),
            'nomor_hp'          => $this->request->getPost('nomor_hp'),
            'status'            => 'pending',
        ];

        // Handle File Uploads
        foreach (['ktp_file', 'ijazah_file', 'transkrip_file'] as $fieldName) {
            $file = $this->request->getFile($fieldName);
            if($file && $file->isValid() && !$file->hasMoved()){
                $newName = $file->getRandomName();
                $file->move($uploadPath, $newName);
                $dataEntry[$fieldName] = $newName;
            }
        }

        if ($existing) {
            $this->pendaftaranModel->update($existing['id'], $dataEntry);
        } else {
            $this->pendaftaranModel->insert($dataEntry);
        }

        return redirect()->to('/updoc/upload_doc')
                        ->with('success', 'Data pendaftaran berhasil disimpan. Lanjutkan dengan mengunggah berkas pendukung.');
    }


    public function hasilSeleksi()
    {
        // ✅ Cek session login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $username = session()->get('username');
        if (!$username) {
            die("Session username belum ada!");
        }

        // ✅ Ambil data pendaftaran berdasarkan username
        $pendaftaran = $this->pendaftaranModel
                            ->where('username', $username)
                            ->findAll();

        $data['pendaftaran'] = $pendaftaran;
        $data['user'] = $pendaftaran[0] ?? []; // kalau datanya ada, ambil baris pertama

        // ✅ Kalau ada data user, ambil dokumen berdasarkan user_id
        if (!empty($data['user']['id'])) {
           $data['upload_documents'] = $this->uploadDocModel
            ->where('username', $data['user']['username'])
            ->findAll();

        } else {
            $data['upload_documents'] = []; // tidak ada dokumen
        }

        return view('user/hasilseleksi', $data);
    }

    

    
}
