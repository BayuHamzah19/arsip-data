<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<h2>Daftar Pendaftar</h2>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>NAMA LENGKAP</th>
            <th>NIK</th>
            <th>NIP</th>
            <th>KTP</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pendaftaran as $p): ?>
        <tr>
            <td>
                <a href="<?= base_url('admin/lihatdocuser' . $p['username']) ?>">
                    <?= esc($p['nama_lengkap']) ?>
                </a>
            </td>
            <td><?= esc($p['nik']) ?></td>
            <td><?= esc($p['nip']) ?></td>
            <td>
                <?php if(!empty($p['ktp_file'])): ?>
                    <a href="<?= base_url('uploads/' . $p['ktp_file']) ?>" target="_blank">Lihat KTP</a>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?= $this->endSection() ?>
