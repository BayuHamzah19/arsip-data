<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Pemberkasan Digital</h1>
        <p class="opacity-75 mb-0">Lengkapi dokumen pendukung untuk meningkatkan skor seleksi Anda.</p>
    </div>
</div>

<div class="container pb-5">
    <div class="glass-card p-4 animate-fade-up">
        <div class="alert alert-primary border-0 rounded-4 d-flex align-items-center mb-4">
            <i class="bi bi-info-circle-fill me-3 fs-4"></i>
            <div>
                <h6 class="fw-bold mb-1">Panduan Pengunggahan:</h6>
                <small>Gunakan format <b>PDF</b> dengan ukuran maksimal <b>1MB</b> per file, kecuali untuk sertifikat diklat/penghargaan yang digabung (Max 10MB).</small>
            </div>
        </div>

        <form action="<?= base_url('updoc/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th width="50" class="text-center">#</th>
                            <th>Persyaratan Dokumen</th>
                            <th width="250">Keterangan / Kriteria</th>
                            <th width="100" class="text-center">Bobot</th>
                            <th width="300">Unggah Berkas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $types = [
                            1  => "Masa Kerja Sebagai Guru (Tahun)",
                            2  => "Pengalaman Jabatan (Wakasep/Koordinator/Kaprog)",
                            3  => "Jenjang Pendidikan Terakhir",
                            4  => "Sertifikasi Profesi (Serdik/KS/Pengawas)",
                            5  => "Sertifikat Pelatihan & Diklat (Gabungan)",
                            6  => "Sertifikat Penghargaan (Gabungan)",
                            7  => "Keaktifan Organisasi Profesi (MGMP/PGRI)",
                            8  => "Masa Kerja di Sekolah Saat Ini",
                            9  => "Sertifikat Diklat Calon Kepala Sekolah",
                            10 => "Sertifikat Guru Penggerak",
                            11 => "Prestasi Lomba / Kompetisi",
                            12 => "Publikasi Karya Ilmiah / Buku",
                            13 => "Penghargaan Profesi (Guru Teladan)",
                            14 => "Kualifikasi Akademik Tambahan"
                        ];

                        foreach ($types as $i => $label): ?>
                        <tr>
                            <td class="text-center fw-bold text-muted"><?= $i ?></td>
                            <td>
                                <div class="fw-semibold text-dark"><?= $label ?></div>
                                <small class="text-muted">Pastikan dokumen asli dan masih berlaku.</small>
                            </td>
                            <td>
                                <select class="form-select rounded-3 keterangan-dropdown" name="dokumen<?= $i ?>_keterangan" data-target="#dokumen<?= $i ?>_bobot">
                                    <?php if ($i == 1 || $i == 8): // Years Loop ?>
                                        <?php for($y=1;$y<=30;$y++): 
                                            $b = ($i == 1) ? (int)(min($y, 30)/3) : ($y>=5?2:0); // Custom logic for demo
                                        ?>
                                            <option value="<?= $y ?> Tahun" data-bobot="<?= $b ?>"><?= $y ?> Tahun Pengabdian</option>
                                        <?php endfor; ?>
                                    <?php elseif ($i == 2 || $i == 7 || $i == 9 || $i == 10): // Binary options ?>
                                        <option value="Tidak" data-bobot="0">Tidak Ada / Tidak Pernah</option>
                                        <option value="Ya" data-bobot="<?= ($i==9||$i==10)?4:($i==2?2:1) ?>">Ya / Pernah / Aktif</option>
                                    <?php elseif ($i == 3 || $i == 14): // Education ?>
                                        <option value="S1" data-bobot="0">S1 / Diploma</option>
                                        <option value="S2" data-bobot="5">S2 Pascasarjana</option>
                                        <option value="S3" data-bobot="10">S3 Doktoral</option>
                                    <?php elseif ($i == 11 || $i == 13): // Levels ?>
                                        <option value="Kabupaten" data-bobot="2">Tingkat Kabupaten/Kota</option>
                                        <option value="Provinsi" data-bobot="3">Tingkat Provinsi</option>
                                        <option value="Nasional" data-bobot="4">Tingkat Nasional</option>
                                        <option value="Internasional" data-bobot="5">Tingkat Internasional</option>
                                    <?php else: ?>
                                        <option value="Default" data-bobot="1">Kriteria Standar</option>
                                        <option value="High" data-bobot="3">Kriteria Unggulan</option>
                                    <?php endif; ?>
                                </select>
                            </td>
                            <td class="text-center">
                                <input type="text" id="dokumen<?= $i ?>_bobot" name="dokumen<?= $i ?>_bobot" class="form-control text-center bg-light fw-bold" value="0" readonly>
                            </td>
                            <td>
                                <div class="input-group">
                                    <input type="file" name="dokumen<?= $i ?>_file" class="form-control rounded-start-3" id="file<?= $i ?>">
                                    <label class="input-group-text bg-white" for="file<?= $i ?>"><i class="bi bi-upload text-primary"></i></label>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 pt-4 border-top d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    <i class="bi bi-shield-lock me-1"></i> Data Anda tersinkronisasi dengan aman.
                </div>
                <button type="submit" class="btn btn-primary px-5 py-3 rounded-pill shadow">
                    Simpan & Kirim Semua Dokumen <i class="bi bi-send-fill ms-2"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Initial call to set default bobot values
    document.querySelectorAll(".keterangan-dropdown").forEach(function(select) {
        updateBobot(select);
        select.addEventListener("change", function() {
            updateBobot(this);
        });
    });

    function updateBobot(select) {
        let target = document.querySelector(select.dataset.target);
        if (select.selectedIndex !== -1) {
            let bobot = select.options[select.selectedIndex].dataset.bobot;
            if (target) {
                target.value = bobot;
                // Add tiny animation to bobot change
                target.style.transform = 'scale(1.2)';
                setTimeout(() => target.style.transform = 'scale(1)', 200);
            }
        }
    }
});
</script>
<?= $this->endSection() ?>
