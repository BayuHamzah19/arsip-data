<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <h1 class="fw-bold mb-1">Rekapitulasi Nilai & Seleksi</h1>
            <p class="opacity-75 mb-0">Laporan akumulasi nilai afirmasi dan hasil CAT seluruh peserta.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/rekap/export/pdf') ?>" class="btn btn-danger rounded-pill px-4 shadow-sm">
                <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
            </a>
            <a href="<?= base_url('admin/rekap/export/excel') ?>" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-file-earmark-excel me-2"></i>Export Excel
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">
    <!-- Filter Card -->
    <div class="glass-card p-4 mb-4 animate-fade-up">
        <form method="get" action="<?= base_url('admin/rekap') ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Jenis Tes</label>
                    <input type="text" name="jenis_tes" class="form-control" placeholder="Cari Jenis Tes..." value="<?= esc($jenisTes ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Kecamatan</label>
                    <input type="text" name="kecamatan" class="form-control" placeholder="Cari Kecamatan..." value="<?= esc($kecamatan ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Desa</label>
                    <input type="text" name="desa" class="form-control" placeholder="Cari Desa..." value="<?= esc($desa ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                        <i class="bi bi-funnel me-1"></i> Terpakan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="glass-card p-4 animate-fade-up">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center" style="min-width: 1200px;">
                <thead class="bg-dark text-white align-middle">
                    <tr>
                        <th rowspan="2" width="50">NO</th>
                        <th rowspan="2">IDENTITAS PESERTA</th>
                        <th rowspan="2">PROGRAM & LOKASI</th>
                        <th colspan="3" class="bg-primary text-white border-bottom-0">NILAI AFIRMASI (DOKUMEN)</th>
                        <th rowspan="2" class="bg-primary text-white">POIN</th>
                        <th colspan="4" class="bg-success text-white border-bottom-0">NILAI CAT</th>
                        <th rowspan="2" class="bg-success text-white">POIN</th>
                        <th rowspan="2" class="bg-indigo text-white fs-6">TOTAL SKOR</th>
                    </tr>
                    <tr>
                        <th class="bg-primary-subtle text-dark border-0">SETUJU</th>
                        <th class="bg-primary-subtle text-dark border-0">TOLAK</th>
                        <th class="bg-primary-subtle text-dark border-0">TOTAL</th>
                        <th class="bg-success-subtle text-dark border-0">C1</th>
                        <th class="bg-success-subtle text-dark border-0">C2</th>
                        <th class="bg-success-subtle text-dark border-0">C3</th>
                        <th class="bg-success-subtle text-dark border-0">C4</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($rekapData)) : ?>
                        <?php $no = 1; $totalNilaiSemua = 0; ?>
                        <?php foreach ($rekapData as $row) : ?>
                            <tr>
                                <td class="text-muted"><?= $no++ ?></td>
                                <td class="text-start">
                                    <div class="fw-bold"><?= esc($row['nama']) ?></div>
                                    <small class="text-muted"><?= esc($row['nik']) ?> | <?= esc($row['nip']) ?></small>
                                </td>
                                <td class="text-start">
                                    <span class="badge bg-light text-dark border rounded-pill mb-1"><?= esc($row['jenis_tes']) ?></span>
                                    <div class="small text-muted"><i class="bi bi-geo-alt me-1"></i><?= esc($row['lokasi_tes'] ?? '-') ?></div>
                                </td>
                                <td>
                                    <?php if (!empty($row['nik'])): ?>
                                        <a href="<?= base_url('admin/lihatdocuser/'.$row['username'] ?? '') ?>" class="text-success fw-bold text-decoration-none">
                                            <?= esc($row['diterima']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($row['nik'])): ?>
                                        <a href="<?= base_url('admin/lihatdocuser/'.$row['username'] ?? '') ?>" class="text-danger fw-bold text-decoration-none">
                                            <?= esc($row['ditolak']) ?>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= esc($row['jumlah_dokumen']) ?></td>
                                <td class="fw-bold text-primary"><?= esc($row['poin_afirmasi']) ?></td>
                                <td><?= esc($row['c1']) ?></td>
                                <td><?= esc($row['c2']) ?></td>
                                <td><?= esc($row['c3']) ?></td>
                                <td><?= esc($row['c4']) ?></td>
                                <td class="fw-bold text-success"><?= esc($row['poin_cat']) ?></td>
                                <td>
                                    <span class="badge bg-indigo rounded-pill fs-6 px-3">
                                        <?= esc($row['total_nilai']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php $totalNilaiSemua += $row['total_nilai']; ?>
                        <?php endforeach ?>
                        <tr class="table-info align-middle">
                            <td colspan="12" class="text-end fw-bold py-3">TOTAL KESELURUHAN NILAI SELURUH PESERTA</td>
                            <td class="text-center">
                                <span class="badge bg-dark rounded-pill fs-5 px-3"><?= $totalNilaiSemua ?></span>
                            </td>
                        </tr>
                    <?php else : ?>
                        <tr>
                            <td colspan="13" class="text-center py-5">
                                <i class="bi bi-file-earmark-x display-4 text-muted opacity-25"></i>
                                <p class="text-muted mt-3">Tidak ada data rekapitulasi saat ini.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
