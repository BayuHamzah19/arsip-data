<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Arsip Data - Portal Seleksi' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Custom Modern CSS -->
    <link rel="stylesheet" href="<?= base_url('css/modern-style.css') ?>">
    
    <style>
        .page-header {
            padding: 2rem 0;
            margin-bottom: 2rem;
            background: linear-gradient(135deg, var(--dark) 0%, #1e293b 100%);
            color: white;
            border-radius: 0 0 40px 40px;
            box-shadow: var(--shadow);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">
            <i class="bi bi-shield-check me-2"></i>Arsip Data
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="bi bi-list"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if(session()->get('logged_in')): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('user/hasilseleksi') ?>">
                            <i class="bi bi-person-badge me-1"></i> Hasil Seleksi
                        </a>
                    </li>
                    <?php if (session()->get('role') === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/dashboard') ?>">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('admin/rekap') ?>">
                                <i class="bi bi-file-earmark-spreadsheet me-1"></i> Rekap
                            </a>
                        </li>
                    <?php elseif (session()->get('role') === 'user'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('user/dashboard') ?>">
                                <i class="bi bi-grid-1x2 me-1"></i> Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= base_url('updoc/lihatdocsaya') ?>">
                                <i class="bi bi-files me-1"></i> Dokumentasi
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item ms-lg-3">
                        <a href="<?= base_url('logout') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-4">
                            Keluar <i class="bi bi-box-arrow-right ms-1"></i>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('login') ?>">Masuk</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a href="<?= base_url('register') ?>" class="btn btn-primary rounded-pill px-4">Daftar Sekarang</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main>
    <?= $this->renderSection('content') ?>
</main>

<footer class="mt-5 py-5 border-top bg-white">
    <div class="container text-center">
        <p class="text-muted mb-0 small">© <?= date('Y') ?> <b>Arsip Data Portal</b>. Sistem Informasi Seleksi Berkas Terintegrasi.</p>
        <div class="mt-2">
            <a href="#" class="text-muted mx-2"><i class="bi bi-facebook"></i></a>
            <a href="#" class="text-muted mx-2"><i class="bi bi-twitter-x"></i></a>
            <a href="#" class="text-muted mx-2"><i class="bi bi-instagram"></i></a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
