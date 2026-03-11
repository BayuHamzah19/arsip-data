<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-1">Daftar Peserta Seleksi</h1>
            <p class="opacity-75 mb-0">Kelola nilai CAT dan data otentikasi peserta.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-light rounded-pill px-4 shadow-sm"><i class="bi bi-grid me-2"></i>Dashboard</a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <div class="glass-card p-4 animate-fade-up">
        <div class="row mb-4 justify-content-between align-items-center">
            <div class="col-md-5">
                <form method="get" action="/admin/users">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="q" class="form-control border-start-0 rounded-end-pill" placeholder="Cari NIK atau Nama Peserta..." value="<?= esc($q ?? '') ?>">
                        <button class="btn btn-primary rounded-pill px-4 ms-2" type="submit">Cari</button>
                    </div>
                </form>
            </div>
            <div class="col-md-auto mt-3 mt-md-0">
                <span class="text-muted small">Menampilkan <b><?= count($users ?? []) ?></b> peserta terdaftar</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>NIK & Nama</th>
                        <th>Program Program</th>
                        <th class="text-center">Rincian CAT (C1-C4)</th>
                        <th class="text-center">Skor Total</th>
                        <th class="text-center">Kelola</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                        <?php $no = 1; foreach ($users as $u): ?>
                        <?php 
                            $totalCAT = ($u['c1'] ?? 0) + ($u['c2'] ?? 0) + ($u['c3'] ?? 0) + ($u['c4'] ?? 0);
                        ?>
                        <tr>
                            <td class="text-center text-muted"><?= $no++ ?></td>
                            <td>
                                <div class="fw-bold"><?= esc($u['nama_lengkap']) ?></div>
                                <small class="text-muted"><?= esc($u['nik']) ?></small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border rounded-pill py-1 px-3 small"><?= esc($u['jenis_pendaftaran']) ?></span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <div class="px-2 py-1 bg-light border rounded small" title="C1">C1: <b><?= $u['c1'] ?? 0 ?></b></div>
                                    <div class="px-2 py-1 bg-light border rounded small" title="C2">C2: <b><?= $u['c2'] ?? 0 ?></b></div>
                                    <div class="px-2 py-1 bg-light border rounded small" title="C3">C3: <b><?= $u['c3'] ?? 0 ?></b></div>
                                    <div class="px-2 py-1 bg-light border rounded small" title="C4">C4: <b><?= $u['c4'] ?? 0 ?></b></div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill fs-6 px-3">
                                    <?= $totalCAT ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm rounded-pill overflow-hidden">
                                    <a href="<?= site_url('admin/user/' . $u['id']) ?>" class="btn btn-sm btn-light border-end" title="Lihat Detail"><i class="bi bi-eye text-primary"></i></a>
                                    <button class="btn btn-sm btn-light border-end" data-bs-toggle="modal" data-bs-target="#nilaiModal<?= $u['id'] ?>" title="Input Nilai CAT"><i class="bi bi-pencil-square text-success"></i></button>
                                    <a href="<?= base_url('admin/reset/'.$u['id']) ?>" class="btn btn-sm btn-light" title="Reset Sandi" onclick="return confirm('Reset password peserta ini?')"><i class="bi bi-shield-lock text-danger"></i></a>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Input Nilai CAT -->
                        <div class="modal fade" id="nilaiModal<?= $u['id'] ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <div class="modal-content glass-card border-0">
                              <form action="<?= base_url('admin/nilaiCAT/'.$u['id']) ?>" method="post">
                                <div class="modal-header border-0 pb-0">
                                  <h5 class="fw-bold">Input Nilai CAT: <?= esc($u['nama_lengkap']) ?></h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body p-4">
                                  <div class="row g-3">
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Nilai C1 (Mengingat)</label>
                                        <input type="number" name="c1" class="form-control" placeholder="0" value="<?= esc($u['c1'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Nilai C2 (Memahami)</label>
                                        <input type="number" name="c2" class="form-control" placeholder="0" value="<?= esc($u['c2'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Nilai C3 (Menerapkan)</label>
                                        <input type="number" name="c3" class="form-control" placeholder="0" value="<?= esc($u['c3'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label small fw-bold">Nilai C4 (Menganalisis)</label>
                                        <input type="number" name="c4" class="form-control" placeholder="0" value="<?= esc($u['c4'] ?? '') ?>" required>
                                    </div>
                                  </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                  <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">Simpan Perubahan Skor</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>

                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-search display-4 text-muted opacity-25 d-block mb-3"></i>
                                <span class="text-muted">Data peserta tidak ditemukan atau belum ada pendaftar.</span>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
