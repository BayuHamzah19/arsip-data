<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container overflow-hidden">
    <div class="row min-vh-100 align-items-center justify-content-center py-5">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="glass-card p-5 animate-fade-up">
                <div class="text-center mb-5">
                    <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-4" style="width: 80px; height: 80px; font-size: 2.5rem; background: linear-gradient(135deg, var(--primary), var(--secondary)) !important;">
                        <i class="bi bi-person-lock"></i>
                    </div>
                    <h2 class="fw-bold text-dark">Selamat Datang</h2>
                    <p class="text-muted">Silakan masuk ke akun Anda untuk melanjutkan seleksi</p>
                </div>

                <?php if(session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger border-0 rounded-4 mb-4 shadow-sm animate-fade-up d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <div><?= session()->getFlashdata('error'); ?></div>
                    </div>
                <?php endif; ?>

                <?php if(session()->getFlashdata('success')): ?>
                    <div class="alert alert-success border-0 rounded-4 mb-4 shadow-sm animate-fade-up d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                        <div><?= session()->getFlashdata('success'); ?></div>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('login') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-4">
                        <label class="form-label fw-semibold mb-2">Username</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="bi bi-person text-primary"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 rounded-end-4" placeholder="Masukkan username Anda" required>
                        </div>
                    </div>

                    <div class="mb-5">
                        <div class="d-flex justify-content-between">
                            <label class="form-label fw-semibold mb-2">Password</label>
                            <a href="#" class="text-primary text-decoration-none small">Lupa password?</a>
                        </div>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 rounded-start-4"><i class="bi bi-key text-primary"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 rounded-end-4" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 mb-4 fs-5">
                        Masuk Sekarang <i class="bi bi-arrow-right-short ms-1 text-white"></i>
                    </button>

                    <div class="text-center">
                        <p class="text-muted small">Belum punya akun? <a href="<?= base_url('register') ?>" class="text-primary fw-bold text-decoration-none">Daftar di sini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
