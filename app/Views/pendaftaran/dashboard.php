<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container">
    <h2>Dashboard Pengguna</h2>
    <p>Selamat datang, <?= session()->get('username'); ?>!</p>

    <a href="<?= base_url('/pendaftaran/tambah') ?>" class="btn btn-primary mb-3">
        + Tambah Data
    </a>

    <!-- TABEL DATA USER SENDIRI -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>Jenis Kelamin</th>
                <th>Agama</th>
                <th>Kabupaten</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($pendaftaran)): ?>
                <?php foreach ($pendaftaran as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= $p['nama_lengkap'] ?></td>
                        <td><?= $p['nik'] ?></td>
                        <td><?= $p['jenis_kelamin'] ?></td>
                        <td><?= $p['agama'] ?></td>
                        <td><?= $p['status'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Belum ada data</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a href="/logout" class="btn btn-danger">Logout</a>
</div>
<?= $this->endSection() ?>
