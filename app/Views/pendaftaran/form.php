<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div class="container text-center">
        <h1 class="fw-bold mb-2">Formulir Pendaftaran Peserta</h1>
        <p class="opacity-75 mb-0">Lengkapi data diri Anda sesuai dengan dokumen identitas resmi (KTP/NIP).</p>
    </div>
</div>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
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

            <div class="glass-card p-5 animate-fade-up">
                <form action="<?= base_url('/pendaftaran/simpan') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <div class="row g-4 mb-5">
                        <div class="col-12 border-bottom pb-2">
                            <h5 class="fw-bold text-primary mb-0"><i class="bi bi-person-lines-fill me-2"></i> Informasi Identitas</h5>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" placeholder="Sesuai KTP" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Email Aktif</label>
                            <input type="email" name="email" class="form-control" placeholder="contoh@email.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIK (16 Digit)</label>
                            <input type="text" name="nik" class="form-control" maxlength="16" placeholder="Masukkan 16 digit NIK" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">NIP</label>
                            <input type="text" name="nip" class="form-control" maxlength="20" placeholder="Masukkan NIP" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select rounded-3" required>
                                <option value="">-- Pilih --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Agama</label>
                            <select name="agama" class="form-select rounded-3" required>
                                <option value="">-- Pilih --</option>
                                <option value="Islam">Islam</option>
                                <option value="Kristen">Kristen</option>
                                <option value="Katolik">Katolik</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Nomor HP / WhatsApp</label>
                            <input type="text" name="nomor_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Pendaftaran</label>
                            <select name="jenis_pendaftaran" class="form-select rounded-3" required>
                                <option value="">-- Pilih Program --</option>
                                <option value="CALON KEPSEK SD & SMP">SELEKSI CALON KEPALA SEKOLAH SD & SMP</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-12 border-bottom pb-2">
                            <h5 class="fw-bold text-primary mb-0"><i class="bi bi-geo-alt-fill me-2"></i> Informasi Alamat</h5>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kabupaten</label>
                            <input type="text" name="kabupaten" class="form-control" value="Gresik" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Kecamatan</label>
                            <select name="kecamatan" class="form-select rounded-3" required>
                                <option value="">-- Pilih Kecamatan --</option>
                                <?php 
                                    $kecamatans = ["BALONGPANGGANG", "BENJENG", "CERME", "MENGANTI", "KEDAMEAN", "DRIYOREJO", "WRINGINANOM", "DUDUKSAMPEYAN", "KEBOMAS", "GRESIK", "MANYAR", "BUNGAH", "SIDAYU", "UJUNGPANGKAH", "PANCENG", "DUKUN", "SANGKAPURA", "TAMBAK"];
                                    foreach($kecamatans as $kec) echo "<option value='$kec'>$kec</option>";
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Desa/Kelurahan</label>
                            <input type="text" name="desa_kelurahan" class="form-control" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat_lengkap" class="form-control" rows="3" placeholder="Nama Jalan, No. Rumah, RT/RW" required></textarea>
                        </div>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-12 border-bottom pb-2">
                            <h5 class="fw-bold text-primary mb-0"><i class="bi bi-cloud-arrow-up-fill me-2"></i> Dokumen Wajib</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-4 bg-light h-100">
                                <label class="form-label fw-bold small"><i class="bi bi-card-image me-1"></i> Scan KTP</label>
                                <input type="file" name="ktp_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                <small class="text-muted mt-2 d-block">Maksimal 1MB (PDF/JPG)</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-4 bg-light h-100">
                                <label class="form-label fw-bold small"><i class="bi bi-mortarboard-fill me-1"></i> Ijazah Terakhir</label>
                                <input type="file" name="ijazah_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                <small class="text-muted mt-2 d-block">Maksimal 1MB (PDF/JPG)</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-4 bg-light h-100">
                                <label class="form-label fw-bold small"><i class="bi bi-file-earmark-medical me-1"></i> Transkrip Nilai</label>
                                <input type="file" name="transkrip_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
                                <small class="text-muted mt-2 d-block">Maksimal 1MB (PDF/JPG)</small>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-3 justify-content-end">
                        <a href="<?= base_url('user/dashboard') ?>" class="btn btn-light rounded-pill px-5">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-3 shadow">
                            Simpan & Selesaikan Pendaftaran <i class="bi bi-send-check ms-2"></i>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
