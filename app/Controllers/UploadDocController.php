<?php

namespace App\Controllers;

use App\Models\UploadDocModel;
use CodeIgniter\Controller;
use App\Models\PendaftaranModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


class UploadDocController extends Controller
{
    protected $uploadDocModel;
    protected $pendaftaranModel;


    public function __construct()
    {
        $this->uploadDocModel = new UploadDocModel();
        $this->pendaftaranModel = new PendaftaranModel();

    }

    public function index()
    {
        return view('updoc/upload_doc'); // arahkan ke view yang sudah kamu buat
    }

    public function store()
    {
        // Pastikan user login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login dulu.');
        }

        // Ambil username dari session
        $username = session()->get('username');
        if (!$username) {
            return redirect()->back()->with('error', 'Session username tidak ditemukan.');
        }

        $dataInsert = [
            'user_id'  => session()->get('id'),   // simpan id user
            'username' => $username
        ];

        // Loop dokumen 1–14
        for ($i = 1; $i <= 14; $i++) {
            $keterangan = $this->request->getPost("dokumen{$i}_keterangan");
            $bobot      = $this->request->getPost("dokumen{$i}_bobot");
            $file       = $this->request->getFile("dokumen{$i}_file");

            $fileName = null;
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $fileName = $file->getRandomName();
                $file->move(FCPATH . 'uploads', $fileName);
            }

            $dataInsert["dokumen{$i}_keterangan"] = $keterangan;
            $dataInsert["dokumen{$i}_bobot"]      = $bobot;
            $dataInsert["dokumen{$i}_file"]       = $fileName;
        }

        // Cek apakah user sudah punya data dokumen sebelumnya
        $existing = $this->uploadDocModel->where('username', $username)->first();

        if ($existing) {
            // Update data yang ada
            $this->uploadDocModel->update($existing['id'], $dataInsert);
        } else {
            // Insert baru
            $this->uploadDocModel->insert($dataInsert);
        }

        return redirect()->to('/user/dashboard')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function lihatDocUser($username)
    {
        // cari user berdasarkan username
        $user = $this->pendaftaranModel->where('username', $username)->first();

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("User dengan username $username tidak ditemukan.");
        }

        // cari dokumen berdasarkan username user tsb
        $docs = $this->uploadDocModel->where('username', $username)->findAll();

        return view('admin/lihatdocuser', [
            'user' => $user,
            'upload_documents' => $docs
        ]);
    }


    public function setujui()
    {
        $request = service('request');
        $id = $request->getPost('id');
        $dokumen = $request->getPost('dokumen'); // contoh: dokumen1
        $status = $request->getPost('status');   // setuju / tidak_setuju

        // Mapping status ke keterangan
        $keterangan = ($status === 'setuju') ? 'Disetujui' : 'Tidak Disetujui';

        // Tentukan kolom status berdasarkan dokumen
        $kolomStatus = $dokumen . '_status';

        // Update kolom di tabel upload_documents
        $this->uploadDocModel->update($id, [
            $kolomStatus => $status
        ]);

        return redirect()->back()->with('message', "Dokumen berhasil diperbarui!");
    }

    public function lihatDocSaya()
    {
        // Pastikan user login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $username = session()->get('username');

        // Ambil data pendaftaran (boleh kosong jika belum isi form)
        $user = $this->pendaftaranModel->where('username', $username)->first();

        // Ambil dokumen berdasarkan username
        $upload_documents = $this->uploadDocModel->where('username', $username)->findAll();

        return view('updoc/lihatdocsaya', [
            'title' => 'Lihat Dokumen Saya',
            'user' => $user, // bisa null
            'username' => $username,
            'upload_documents' => $upload_documents
        ]);
    }

    public function lihatDoc($nik)
    {
        $user = $this->pendaftaranModel->where('nik', $nik)->first();
        $docs = $this->uploadDocModel->where('nik', $nik)->findAll();

        if (!$user) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("User $nik tidak ditemukan.");
        }

        return view('admin/lihatdocuser', [
            'user' => $user,
            'upload_documents' => $docs
        ]);
    }



    public function rekap()
    {
        $jenisTes = $this->request->getGet('jenis_tes');
        $kecamatan = $this->request->getGet('kecamatan');
        $desa = $this->request->getGet('desa');

        $rekapData = $this->_prepareRekapData($jenisTes, $kecamatan, $desa);

        return view('admin/rekap_admin', [
            'rekapData' => $rekapData,
            'jenisTes'  => $jenisTes,
            'kecamatan' => $kecamatan,
            'desa'      => $desa
        ]);
    }

    private function _prepareRekapData($jenisTes = null, $kecamatan = null, $desa = null)
    {
        $pendaftaranModel = new \App\Models\PendaftaranModel();
        $uploadModel = new \App\Models\UploadDocModel();

        $query = $pendaftaranModel;

        if ($jenisTes) {
            $query = $query->like('jenis_pendaftaran', $jenisTes);
        }
        if ($kecamatan) {
            $query = $query->like('kecamatan', $kecamatan);
        }
        if ($desa) {
            $query = $query->like('desa_kelurahan', $desa);
        }

        $pendaftarList = $query->findAll();
        $rekapData = [];

        foreach ($pendaftarList as $p) {
            $c1 = (int)($p['c1'] ?? 0);
            $c2 = (int)($p['c2'] ?? 0);
            $c3 = (int)($p['c3'] ?? 0);
            $c4 = (int)($p['c4'] ?? 0);

            $docs = $uploadModel->where('username', $p['username'])->findAll();

            $diterima = 0;
            $ditolak = 0;
            $totalBobot = 0;

            foreach ($docs as $d) {
                for ($i = 1; $i <= 14; $i++) {
                    $status = $d["dokumen{$i}_status"] ?? null; 
                    $bobot  = (int)($d["dokumen{$i}_bobot"] ?? 0);

                    if ($status === 'setuju') {
                        $diterima++;
                        $totalBobot += $bobot;
                    } elseif ($status === 'tidak_setuju') {
                        $ditolak++;
                    }
                }
            }

            $poinAfirmasi = $totalBobot;
            $poinCAT = $c1 + $c2 + $c3 + $c4;
            $totalNilai = $poinAfirmasi + $poinCAT;

            $rekapData[] = [
                'nik'            => $p['nik'],
                'nip'            => $p['nip'],
                'nama'           => $p['nama_lengkap'],
                'username'       => $p['username'],
                'jenis_kelamin'  => $p['jenis_kelamin'],
                'jenis_tes'      => $p['jenis_pendaftaran'],
                'lokasi_tes'     => $p['lokasi_tes'],
                'diterima'       => $diterima,
                'ditolak'        => $ditolak,
                'jumlah_dokumen' => $diterima + $ditolak,
                'poin_afirmasi'  => $poinAfirmasi,
                'c1'             => $c1,
                'c2'             => $c2,
                'c3'             => $c3,
                'c4'             => $c4,
                'poin_cat'       => $poinCAT,
                'total_nilai'    => $totalNilai,
            ];
        }

        return $rekapData;
    }

    public function exportExcel()
    {
        $jenisTes = $this->request->getGet('jenis_tes');
        $kecamatan = $this->request->getGet('kecamatan');
        $desa = $this->request->getGet('desa');

        $rekapData = $this->_prepareRekapData($jenisTes, $kecamatan, $desa);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $headers = [
            'NO', 'NIK', 'NIP', 'NAMA', 'JENIS KELAMIN', 'JENIS TES', 'LOKASI TES', 
            'AFIRMASI DITERIMA', 'AFIRMASI DITOLAK', 'JUMLAH DOKUMEN', 'POIN AFIRMASI',
            'C1', 'C2', 'C3', 'C4', 'POIN CAT', 'TOTAL NILAI'
        ];

        $column = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($column . '1', $header);
            $sheet->getStyle($column . '1')->getFont()->setBold(true);
            $column++;
        }

        // Data
        $rowNum = 2;
        foreach ($rekapData as $index => $row) {
            $sheet->setCellValue('A' . $rowNum, $index + 1);
            $sheet->setCellValue('B' . $rowNum, "'" . $row['nik']); // Force string
            $sheet->setCellValue('C' . $rowNum, "'" . $row['nip']); // Force string
            $sheet->setCellValue('D' . $rowNum, $row['nama']);
            $sheet->setCellValue('E' . $rowNum, $row['jenis_kelamin']);
            $sheet->setCellValue('F' . $rowNum, $row['jenis_tes']);
            $sheet->setCellValue('G' . $rowNum, $row['lokasi_tes']);
            $sheet->setCellValue('H' . $rowNum, $row['diterima']);
            $sheet->setCellValue('I' . $rowNum, $row['ditolak']);
            $sheet->setCellValue('J' . $rowNum, $row['jumlah_dokumen']);
            $sheet->setCellValue('K' . $rowNum, $row['poin_afirmasi']);
            $sheet->setCellValue('L' . $rowNum, $row['c1']);
            $sheet->setCellValue('M' . $rowNum, $row['c2']);
            $sheet->setCellValue('N' . $rowNum, $row['c3']);
            $sheet->setCellValue('O' . $rowNum, $row['c4']);
            $sheet->setCellValue('P' . $rowNum, $row['poin_cat']);
            $sheet->setCellValue('Q' . $rowNum, $row['total_nilai']);
            $rowNum++;
        }

        // Auto size columns
        foreach (range('A', 'Q') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Rekap_Hasil_Seleksi_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    public function exportPdf()
    {
        // For PDF, we'll use a simple HTML view if dompdf is ready
        // If not, we can fall back to a simple message or different method
        $jenisTes = $this->request->getGet('jenis_tes');
        $kecamatan = $this->request->getGet('kecamatan');
        $desa = $this->request->getGet('desa');

        $rekapData = $this->_prepareRekapData($jenisTes, $kecamatan, $desa);

        // Check if Dompdf exists
        if (class_exists('Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $html = view('admin/rekap_pdf', ['rekapData' => $rekapData]);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            $dompdf->stream("Rekap_Hasil_Seleksi_" . date('Ymd_His') . ".pdf", ["Attachment" => true]);
            exit;
        } else {
            return "Dompdf library is not installed yet. Please wait a moment or try again later.";
        }
    }






}
