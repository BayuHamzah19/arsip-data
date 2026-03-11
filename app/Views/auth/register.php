<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container overflow-hidden">
    <div class="row min-vh-100 align-items-center justify-content-center py-5">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="glass-card p-5 animate-fade-up">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-success text-white rounded-circle mb-4" style="width: 80px; height: 80px; font-size: 2.5rem; background: linear-gradient(135deg, var(--secondary), #34d399) !important;">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <h2 class="fw-bold text-dark">Buat Akun Baru</h2>
                    <p class="text-muted">Langkah pertama untuk memulai perjalanan karier Anda</p>
                </div>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 rounded-4 mb-4 shadow-sm animate-fade-up d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div><?= session()->getFlashdata('error'); ?></div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('register') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label class="form-label fw-semibold mb-2">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="bi bi-person text-success"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 rounded-end-4" placeholder="Pilih username unik" required>
                        </div>
                        <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle me-1"></i> Gunakan huruf dan angka saja.</small>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-semibold mb-2">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="bi bi-shield-lock text-success"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 rounded-end-4" placeholder="Minimal 8 karakter" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-3 rounded-4 mb-4 fs-5 text-white">
                        Daftar Akun <i class="bi bi-check2-circle ms-1"></i>
                    </button>

                    <div class="text-center">
                        <p class="text-muted small">Sudah memiliki akun? <a href="<?= base_url('login') ?>" class="text-success fw-bold text-decoration-none">Masuk di sini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
