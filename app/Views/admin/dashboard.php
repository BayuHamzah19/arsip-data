<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-bold mb-1">Pusat Kendali Admin</h1>
                <p class="opacity-75 mb-0">Manajemen pendaftaran dan verifikasi berkas peserta.</p>
            </div>
            <button class="btn btn-light rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-person-plus-fill me-2"></i>Tambah User
            </button>
        </div>
    </div>
</div>

<div class="container pb-5">
    <!-- Stats Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="glass-card p-4">
                <div class="stat-icon bg-primary text-white mb-3"><i class="bi bi-people"></i></div>
                <h6 class="text-muted small fw-bold">TOTAL PENDAFTAR</h6>
                <h3 class="fw-bold mb-0"><?= count($pendaftaran) ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4">
                <?php 
                    $pending = count(array_filter($pendaftaran, fn($p) => ($p['status'] ?? 'pending') == 'pending'));
                ?>
                <div class="stat-icon bg-warning text-white mb-3"><i class="bi bi-hourglass-split"></i></div>
                <h6 class="text-muted small fw-bold">MENUNGGU VERIFIKASI</h6>
                <h3 class="fw-bold mb-0"><?= $pending ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4">
                <?php 
                    $approved = count(array_filter($pendaftaran, fn($p) => ($p['status'] ?? '') == 'approved'));
                ?>
                <div class="stat-icon bg-success text-white mb-3"><i class="bi bi-check-circle"></i></div>
                <h6 class="text-muted small fw-bold">BERKAS DISETUJUI</h6>
                <h3 class="fw-bold mb-0"><?= $approved ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="glass-card p-4">
                <?php 
                    $rejected = count(array_filter($pendaftaran, fn($p) => ($p['status'] ?? '') == 'rejected'));
                ?>
                <div class="stat-icon bg-danger text-white mb-3"><i class="bi bi-x-circle"></i></div>
                <h6 class="text-muted small fw-bold">BERKAS DITOLAK</h6>
                <h3 class="fw-bold mb-0"><?= $rejected ?></h3>
            </div>
        </div>
    </div>

    <!-- Table Section -->
    <div class="glass-card p-4 animate-fade-up">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-stars me-2 text-primary"></i> Daftar Pendaftaran Terbaru</h5>
            <div class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm rounded-pill px-3" placeholder="Cari NIK atau Nama...">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIK & Nama</th>
                        <th>Berkas Utama</th>
                        <th>Nilai & Status</th>
                        <th>Waktu Seleksi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pendaftaran as $p): ?>
                    <tr>
                        <td><span class="text-muted">#<?= $p['id'] ?></span></td>
                        <td>
                            <div class="fw-bold"><?= $p['nama_lengkap'] ?></div>
                            <small class="text-muted">NIK: <?= $p['nik'] ?></small>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <?php if(!empty($p['ktp_file'])): ?>
                                    <a href="<?= base_url('uploads/' . $p['ktp_file']) ?>" target="_blank" class="badge bg-light text-primary border" title="Lihat KTP"><i class="bi bi-card-heading"></i> KTP</a>
                                <?php endif; ?>
                                <?php if(!empty($p['ijazah_file'])): ?>
                                    <a href="<?= base_url('uploads/' . $p['ijazah_file']) ?>" target="_blank" class="badge bg-light text-primary border" title="Lihat Ijazah"><i class="bi bi-mortarboard"></i> Ijazah</a>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php 
                                $statusClass = 'badge-pending';
                                if($p['status'] == 'approved') $statusClass = 'badge-approved';
                                if($p['status'] == 'rejected') $statusClass = 'badge-rejected';
                            ?>
                            <div class="mb-1"><span class="badge <?= $statusClass ?>"><?= strtoupper($p['status'] ?? 'PENDING') ?></span></div>
                            <small class="text-muted">Avg: <?= number_format((($p['nilai_ktp']??0)+($p['nilai_ijazah']??0)+($p['nilai_transkrip']??0))/3, 1) ?></small>
                        </td>
                        <td>
                            <?php if (!empty($p['waktu_tes'])): ?>
                                <div class="small"><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($p['waktu_tes'])) ?></div>
                                <div class="small active"><i class="bi bi-clock me-1"></i> <?= date('H:i', strtotime($p['waktu_tes'])) ?></div>
                            <?php else: ?>
                                <span class="text-muted small italic">N/A</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $p['id'] ?>" title="Detail & Penilaian">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <?php if (($p['status'] ?? 'pending') == 'pending'): ?>
                                    <a href="<?= base_url('admin/approve/'.$p['id']) ?>" class="btn btn-sm btn-success" onclick="return confirm('Setujui berkas ini?')"><i class="bi bi-check-lg"></i></a>
                                    <a href="<?= base_url('admin/reject/'.$p['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Tolak berkas ini?')"><i class="bi bi-x-lg"></i></a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail & Penilaian -->
<?php foreach ($pendaftaran as $p): ?>
<div class="modal fade" id="modalDetail<?= $p['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content glass-modal border-0">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="fw-bold mb-1">Manajemen Penilaian</h5>
                    <p class="small text-muted mb-0"><?= esc($p['nama_lengkap']) ?> (NIK: <?= esc($p['nik']) ?>)</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="<?= base_url('admin/nilai/'.$p['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nilai KTP (0-100)</label>
                            <input type="number" name="nilai_ktp" class="form-control" value="<?= $p['nilai_ktp'] ?>" min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nilai Ijazah (0-100)</label>
                            <input type="number" name="nilai_ijazah" class="form-control" value="<?= $p['nilai_ijazah'] ?>" min="0" max="100">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Nilai Transkrip (0-100)</label>
                            <input type="number" name="nilai_transkrip" class="form-control" value="<?= $p['nilai_transkrip'] ?>" min="0" max="100">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold font-heading">Keterangan Verifikator Berkas</label>
                            <textarea name="keterangan_ktp" class="form-control" rows="3" placeholder="Berikan catatan terkait validitas dokumen peserta..."><?= esc($p['keterangan_ktp']) ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Lokasi Seleksi / Tes</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="lokasi_tes" class="form-control border-start-0" value="<?= esc($p['lokasi_tes']) ?>" placeholder="Gedung A, Lantai 2">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Waktu Seleksi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-calendar-event"></i></span>
                                <input type="datetime-local" name="waktu_tes" class="form-control border-start-0" value="<?= !empty($p['waktu_tes']) ? date('Y-m-d\TH:i', strtotime($p['waktu_tes'])) : '' ?>">
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-top d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 shadow">
                            Simpan Perubahan <i class="bi bi-check2-circle ms-1"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-modal border-0">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <h5 class="fw-bold">Tambah Akun Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="<?= base_url('admin/tambahUser') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                            <input type="text" name="username" class="form-control border-start-0" required placeholder="Contoh: budi123">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-shield-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0" required placeholder="Minimal 8 karakter">
                        </div>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-bold small">Hak Akses (Role)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-person-gear"></i></span>
                            <select name="role" class="form-select border-start-0" required>
                                <option value="user">Peserta (User)</option>
                                <option value="admin">Administrator (Admin)</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 shadow">
                        Buat Akun Sekarang <i class="bi bi-plus-circle ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
