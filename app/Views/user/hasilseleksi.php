<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Laporan Hasil Seleksi</h1>
        <p class="opacity-75 mb-0">Rangkuman penilaian kualifikasi dan verifikasi dokumen Anda.</p>
    </div>
</div>

<div class="container pb-5">
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 rounded-4 shadow-sm animate-fade-up"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 rounded-4 shadow-sm animate-fade-up"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if(!empty($pendaftaran)): ?>
        <?php foreach($pendaftaran as $p): ?>
            <div class="row g-4">
                <!-- Profil Card -->
                <div class="col-lg-4">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="position-relative d-inline-block mb-4">
                            <?php 
                                $foto = !empty($p['foto']) ? base_url('uploads/foto/' . $p['foto']) : base_url('uploads/foto/default.png');
                            ?>
                            <img src="<?= $foto ?>" alt="Foto Peserta" class="rounded-circle shadow" style="width: 180px; height: 180px; object-fit: cover; border: 5px solid white;">
                            <button class="btn btn-primary btn-sm rounded-circle position-absolute bottom-0 end-0 p-2" data-bs-toggle="modal" data-bs-target="#modalFoto">
                                <i class="bi bi-camera-fill"></i>
                            </button>
                        </div>
                        <h4 class="fw-bold mb-1"><?= esc($p['nama_lengkap']) ?></h4>
                        <p class="text-muted small mb-4">NIK: <?= esc($p['nik']) ?></p>
                        
                        <div class="text-start border-top pt-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Status Akun:</span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted small">Jenis Kelamin:</span>
                                <span class="fw-semibold small"><?= $p['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Lokasi Seleksi:</span>
                                <span class="fw-semibold small"><?= esc($p['lokasi_tes'] ?? 'Belum Ditentukan') ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Pendaftaran -->
                <div class="col-lg-8">
                    <div class="glass-card p-4 mb-4">
                        <h5 class="fw-bold mb-4 d-flex align-items-center">
                            <i class="bi bi-clipboard2-check text-primary me-2"></i> Kualifikasi & Penilaian CAT
                        </h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle border">
                                <thead class="table-light">
                                    <tr>
                                        <th>Level Kognitif</th>
                                        <th class="text-center">Skor Maks</th>
                                        <th class="text-center">Jumlah Soal</th>
                                        <th class="text-center">Skor Diperoleh</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                        $cats = [
                                            ['label' => 'C1 - Mengingat', 'max' => 32, 'soal' => 16, 'val' => $p['c1'] ?? 0],
                                            ['label' => 'C2 - Memahami', 'max' => 64, 'soal' => 16, 'val' => $p['c2'] ?? 0],
                                            ['label' => 'C3 - Menerapkan', 'max' => 162, 'soal' => 27, 'val' => $p['c3'] ?? 0],
                                            ['label' => 'C4 - Menganalisis', 'max' => 216, 'soal' => 27, 'val' => $p['c4'] ?? 0],
                                        ];
                                        $totalSkor = 0;
                                        foreach($cats as $cat): 
                                            $totalSkor += $cat['val'];
                                    ?>
                                    <tr>
                                        <td><?= $cat['label'] ?></td>
                                        <td class="text-center"><?= $cat['max'] ?></td>
                                        <td class="text-center"><?= $cat['soal'] ?></td>
                                        <td class="text-center fw-bold text-primary"><?= $cat['val'] ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <tr class="table-primary fw-bold">
                                        <td>TOTAL AKUMULASI</td>
                                        <td class="text-center">474</td>
                                        <td class="text-center">86</td>
                                        <td class="text-center fs-5 text-primary"><?= $totalSkor ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Dokumen Card -->
                    <div class="glass-card p-4">
                        <h5 class="fw-bold mb-4 d-flex align-items-center justify-content-between">
                            <span><i class="bi bi-files text-primary me-2"></i> Verifikasi Dokumen Pendukung</span>
                            <a href="<?= base_url('updoc/lihatdocsaya') ?>" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
                        </h5>
                        
                        <div class="row g-3">
                            <?php 
                            if (!empty($upload_documents)): 
                                $doc = $upload_documents[0];
                                $count = 0;
                                for ($i = 1; $i <= 14; $i++): 
                                    $status = $doc["dokumen{$i}_status"] ?? 'menunggu';
                                    if ($status == '-') continue;
                                    $count++;
                                    if ($count > 3) break; // Limit 3 in summary
                            ?>
                            <div class="col-md-4">
                                <div class="p-3 border rounded-4 bg-light text-center h-100">
                                    <h6 class="small fw-bold text-uppercase text-muted">Dokumen <?= $i ?></h6>
                                    <?php 
                                        $sClass = 'bg-warning text-dark';
                                        if($status == 'setuju') $sClass = 'bg-success text-white';
                                        if($status == 'tidak_setuju') $sClass = 'bg-danger text-white';
                                    ?>
                                    <span class="badge <?= $sClass ?> py-1 px-3 mb-2 rounded-pill shadow-sm" style="font-size: 0.7rem;"><?= strtoupper($status) ?></span>
                                    <p class="small mb-0 text-truncate px-2"><?= esc($doc["dokumen{$i}_keterangan"] ?? '-') ?></p>
                                </div>
                            </div>
                            <?php endfor; ?>
                            <?php else: ?>
                                <div class="col-12 text-center text-muted py-3 small italic">Belum ada dokumen yang diunggah.</div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Upload Foto -->
            <div class="modal fade" id="modalFoto" tabindex="-1">
                <div class="modal-dialog modal-sm">
                    <div class="modal-content glass-card border-0">
                        <div class="modal-header border-0 pb-0">
                            <h6 class="fw-bold m-0">Ganti Foto Profil</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body p-4 text-center">
                            <form action="<?= base_url('user/upload_foto/'.$p['id']); ?>" method="post" enctype="multipart/form-data">
                                <?= csrf_field() ?>
                                <div class="mb-3">
                                    <input type="file" name="foto" class="form-control rounded-4 shadow-sm" accept="image/*" required>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill">Upload <i class="bi bi-upload ms-1"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="glass-card p-5 text-center animate-fade-up">
            <div class="mb-4"><i class="bi bi-card-checklist display-1 text-muted opacity-25"></i></div>
            <h3 class="fw-bold">Data Tidak Ditemukan</h3>
            <p class="text-muted">Sepertinya Anda belum mengisi formulir pendaftaran secara lengkap.</p>
            <a href="<?= base_url('pendaftaran/create') ?>" class="btn btn-primary px-5 py-3 rounded-pill mt-3 shadow">Isi Formulir Sekarang</a>
        </div>
    <?php endif; ?>

    <div class="mt-5 text-center no-print">
        <button onclick="window.print()" class="btn btn-dark rounded-pill px-5 py-3 shadow">
            <i class="bi bi-printer-fill me-2"></i> Cetak Laporan Hasil Seleksi
        </button>
        <p class="mt-3 small text-muted">Gunakan tombol di atas untuk mencetak form ini sebagai bukti fisik.</p>
    </div>
</div>

<style>
@media print {
    .navbar, .footer, .no-print, .btn-primary, .btn-sm { display: none !important; }
    .glass-card { border: 1px solid #ddd !important; box-shadow: none !important; backdrop-filter: none !important; }
    body::before { display: none; }
    .container { width: 100% !important; max-width: 100% !important; padding: 0 !important; }
}
</style>

<?= $this->endSection() ?>
