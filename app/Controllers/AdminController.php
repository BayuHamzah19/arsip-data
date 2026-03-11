<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    protected $pendaftaranModel;

    public function __construct()
    {
        $this->pendaftaranModel = new PendaftaranModel();
    }

    public function index()
    {
        $data['pendaftaran'] = $this->pendaftaranModel->findAll();
        return view('admin/dashboard', $data);
    }

    public function approve($id)
    {
        $this->pendaftaranModel->update($id, ['status' => 'approved']);
        return redirect()->to('/admin/dashboard');
    }

    public function reject($id)
    {
        $this->pendaftaranModel->update($id, ['status' => 'rejected']);
        return redirect()->to('/admin/dashboard');
    }

    public function beriNilai($id)
    {
        
        $keterangan_ktp = $this->request->getPost('keterangan_ktp');
        $keterangan_ijazah = $this->request->getPost('keterangan_ijazah');
        $keterangan_transkrip = $this->request->getPost('keterangan_transkrip');
        $lokasi_tes = $this->request->getPost('lokasi_tes');
        $waktu_tes = $this->request->getPost('waktu_tes');
        $nilai_ktp = $this->request->getPost('nilai_ktp');
        $nilai_ijazah = $this->request->getPost('nilai_ijazah');
        $nilai_transkrip = $this->request->getPost('nilai_transkrip');

        

        $this->pendaftaranModel->update($id, [

            'keterangan_ktp' => $keterangan_ktp,
            'keterangan_ijazah' => $keterangan_ijazah,
            'keterangan_transkrip' => $keterangan_transkrip,
            'lokasi_tes' => $lokasi_tes,
            'waktu_tes' => $waktu_tes,
            'nilai_ktp' => $nilai_ktp,
            'nilai_ijazah' => $nilai_ijazah,
            'nilai_transkrip' => $nilai_transkrip,
            
        ]);

        return redirect()->to('/admin/dashboard')->with('success', 'Nilai dan keterangan berhasil disimpan.');
    }

    public function users()
    {
        $data['users'] = $this->pendaftaranModel->findAll();
        return view('admin/daftar', $data);
    }

    public function detail($id)
    {
        $user = $this->pendaftaranModel->find($id);

        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("User dengan ID $id tidak ditemukan.");
        }

        // Ambil nilai CAT
        $nilai = [
            'c1' => $user['c1'] ?? 0,
            'c2' => $user['c2'] ?? 0,
            'c3' => $user['c3'] ?? 0,
            'c4' => $user['c4'] ?? 0,
        ];

        return view('admin/lihat_detail', [
            'user'  => $user,
            'nilai' => $nilai
        ]);
    }
    public function simpanNilaiCAT($id)
    {
        $data = [
            'c1' => $this->request->getPost('c1'),
            'c2' => $this->request->getPost('c2'),
            'c3' => $this->request->getPost('c3'),
            'c4' => $this->request->getPost('c4'),
        ];

        $this->pendaftaranModel->update($id, $data);

        return redirect()->back()->with('success', 'Nilai CAT berhasil disimpan');
    }

    public function updateNilai($id)
    {
        $data = [];

        if ($this->request->getPost('c1') !== null) {
            $data['c1'] = $this->request->getPost('c1');
        }
        if ($this->request->getPost('c2') !== null) {
            $data['c2'] = $this->request->getPost('c2');
        }
        if ($this->request->getPost('c3') !== null) {
            $data['c3'] = $this->request->getPost('c3');
        }
        if ($this->request->getPost('c4') !== null) {
            $data['c4'] = $this->request->getPost('c4');
        }

        if (!empty($data)) {
            $this->pendaftaranModel->update($id, $data);
        }

        return redirect()->to('admin/users/' . $id)->with('success', 'Nilai CAT berhasil diperbarui');
    }

    public function daftarUsers()
    {
        $data['pendaftaran'] = $this->pendaftaranModel->findAll();
        return view('admin/daftar_users', $data);
    }





}
