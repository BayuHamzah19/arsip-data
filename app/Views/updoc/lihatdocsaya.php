<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Manajemen Dokumen</h1>
        <p class="opacity-75 mb-0">Pantau status verifikasi dan bobot penilaian setiap berkas Anda.</p>
    </div>
</div>

<div class="container mt-4 pb-5">
    <?php if (empty($user)): ?>
        <div class="alert alert-warning border-0 rounded-4 shadow-sm mb-4 animate-fade-up">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Anda belum mengisi <b>Form Pendaftaran</b>. Silakan <a href="<?= base_url('pendaftaran/create') ?>" class="alert-link text-decoration-none border-bottom">Lengkapi Data Diri</a> agar proses sinkronisasi nama lengkap berjalan otomatis.
        </div>
    <?php endif; ?>

    <div class="glass-card p-4 animate-fade-up shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0"><i class="bi bi-folder-check text-primary me-2"></i> Arsip Berkas Digital</h5>
            <a href="<?= base_url('updoc/upload_doc') ?>" class="btn btn-primary btn-sm rounded-pill px-4">
                <i class="bi bi-cloud-upload me-1"></i> Update Berkas
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="bg-dark text-white">
                    <tr>
                        <th width="200">Nama Lengkap</th>
                        <th>Kategori Dokumen</th>
                        <th width="300">Deskripsi / Keterangan</th>
                        <th class="text-center">Bobot</th>
                        <th class="text-center">Lampiran</th>
                        <th class="text-center">Status Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($upload_documents)): ?>
                        <?php 
                            $doc = $upload_documents[0]; 
                            $totalBobot = 0;
                            $displayName = !empty($user['nama_lengkap']) ? $user['nama_lengkap'] : (session()->get('username') ?? 'Pengguna');
                        ?>
                        <?php for ($i = 1; $i <= 14; $i++): ?>
                            <?php
                                $keterangan = $doc["dokumen{$i}_keterangan"] ?? '-';
                                $bobot      = (int)($doc["dokumen{$i}_bobot"] ?? 0);
                                $file       = $doc["dokumen{$i}_file"] ?? '';
                                $status     = $doc["dokumen{$i}_status"] ?? 'menunggu';

                                $rowClass = '';
                                if ($status === 'setuju') {
                                    $rowClass = 'table-success-subtle';
                                    $totalBobot += $bobot;
                                } elseif ($status === 'tidak_setuju') {
                                    $rowClass = 'table-danger-subtle';
                                }
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <?php if ($i == 1): ?>
                                    <td rowspan="14" class="fw-bold border-end"><?= esc($displayName) ?></td>
                                <?php endif; ?>
                                <td class="small fw-semibold">Jenis Dokumen #<?= $i ?></td>
                                <td class="small text-muted"><?= esc($keterangan) ?></td>
                                <td class="text-center fw-bold"><?= esc($bobot) ?></td>
                                <td class="text-center">
                                    <?php if (!empty($file)): ?>
                                        <a href="<?= base_url('uploads/'.$file) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-circle" title="Lihat Berkas">
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted small italic">Kosong</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($status === 'setuju'): ?>
                                        <span class="badge bg-success shadow-sm rounded-pill"><i class="bi bi-check-circle me-1"></i> DISETUJUI</span>
                                    <?php elseif ($status === 'tidak_setuju'): ?>
                                        <span class="badge bg-danger shadow-sm rounded-pill"><i class="bi bi-x-circle me-1"></i> DITOLAK</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark shadow-sm rounded-pill"><i class="bi bi-clock-history me-1"></i> MENUNGGU</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endfor; ?>

                        <tr class="table-info fw-bold">
                            <td colspan="3" class="text-end">TOTAL BOBOT TERVERIFIKASI</td>
                            <td class="text-center fs-5"><?= $totalBobot ?></td>
                            <td colspan="2"></td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="mb-3"><i class="bi bi-cloud-slash display-4 text-muted"></i></div>
                                <h5 class="text-muted">Arsip berkas belum tersedia</h5>
                                <p class="small text-muted mb-0">Silakan lakukan pengunggahan berkas digital melalui menu yang tersedia.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
