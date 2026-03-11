<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="fw-bold mb-2">Portal Peserta</h1>
                <p class="opacity-75 mb-0">Selamat datang kembali, <b><?= session()->get('username'); ?></b>. Kelola pendaftaran Anda di sini.</p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <span class="badge bg-light text-dark py-2 px-3 rounded-pill shadow-sm">
                    <i class="bi bi-clock-history me-1"></i> Terakhir login: <?= date('d M Y, H:i') ?>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="container pb-5">
    <!-- Alert Messages -->
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger border-0 rounded-4 mb-4 shadow-sm animate-fade-up d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-3 fs-4"></i>
            <div><?= session()->getFlashdata('error') ?></div>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 rounded-4 mb-4 shadow-sm animate-fade-up d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-3 fs-4"></i>
            <div><?= session()->getFlashdata('success') ?></div>
        </div>
    <?php endif; ?>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="glass-card p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-primary text-white" style="background: linear-gradient(135deg, var(--primary), #818cf8) !important;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small uppercase fw-bold">Status Berkas</h6>
                        <h4 class="mb-0 fw-bold">
                            <?php 
                                $status = !empty($pendaftaran) ? ($pendaftaran[0]['status'] ?? 'Draft') : 'Belum Ada';
                                echo ucfirst($status);
                            ?>
                        </h4>
                    </div>
                </div>
                <div class="progress" style="height: 8px; border-radius: 4px;">
                    <div class="progress-bar bg-primary" style="width: <?= !empty($pendaftaran) ? '100%' : '20%' ?>"></div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="glass-card p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-success text-white" style="background: linear-gradient(135deg, var(--secondary), #34d399) !important;">
                        <i class="bi bi-check2-all"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small uppercase fw-bold">Verifikasi Dokumen</h6>
                        <h4 class="mb-0 fw-bold">Tersedia</h4>
                    </div>
                </div>
                <p class="mb-0 small text-muted">Akses detail dokumen yang telah diunggah.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glass-card p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-warning text-white" style="background: linear-gradient(135deg, var(--accent), #fbbf24) !important;">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small uppercase fw-bold">Jadwal Seleksi</h6>
                        <h4 class="mb-0 fw-bold">Januari 2026</h4>
                    </div>
                </div>
                <p class="mb-0 small text-muted">Pantau terus pengumuman terbaru di portal ini.</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-table me-2 text-primary"></i> Data Pendaftaran Anda</h5>
                    <?php if(empty($pendaftaran) || count($pendaftaran) == 0): ?>
                        <a href="<?= base_url('/pendaftaran/create') ?>" class="btn btn-primary btn-sm rounded-pill px-4">
                           <i class="bi bi-plus-circle me-1"></i> Mulai Pendaftaran
                        </a>
                    <?php endif; ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Nama Lengkap</th>
                                <th>NIK & NIP</th>
                                <th>Jenis Kelamin</th>
                                <th>Area Domisili</th>
                                <th>Kontak</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($pendaftaran)): ?>
                                <?php foreach($pendaftaran as $p): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= $p['nama_lengkap'] ?></div>
                                            <small class="text-muted">Username: <?= $p['username'] ?></small>
                                        </td>
                                        <td>
                                            <div>ID: <?= $p['nik'] ?></div>
                                            <small class="text-muted">IP: <?= $p['nip'] ?></small>
                                        </td>
                                        <td><?= $p['jenis_kelamin'] == 'L' ? '<i class="bi bi-gender-male text-primary me-1"></i> Laki-laki' : '<i class="bi bi-gender-female text-danger me-1"></i> Perempuan' ?></td>
                                        <td>
                                            <div><?= $p['kabupaten'] ?></div>
                                            <small class="text-muted"><?= $p['kecamatan'] ?></small>
                                        </td>
                                        <td>
                                            <div><?= $p['email'] ?></div>
                                            <small class="text-muted"><?= $p['nomor_hp'] ?></small>
                                        </td>
                                        <td>
                                            <?php 
                                            $statusClass = 'badge-pending';
                                            if($p['status'] == 'approved') $statusClass = 'badge-approved';
                                            if($p['status'] == 'rejected') $statusClass = 'badge-rejected';
                                            ?>
                                            <span class="badge <?= $statusClass ?>"><?= strtoupper($p['status'] ?? 'PENDING') ?></span>
                                        </td>
                                        <td>
                                            <a href="<?= base_url('user/hasilseleksi') ?>" class="btn btn-outline-primary btn-sm rounded-pill">Detail <i class="bi bi-chevron-right ms-1"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="mb-3"><i class="bi bi-folder-x display-4 text-muted"></i></div>
                                        <h5 class="text-muted">Belum ada data pendaftaran</h5>
                                        <p class="text-muted small">Klik tombol 'Mulai Pendaftaran' untuk mengisi data Anda.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
