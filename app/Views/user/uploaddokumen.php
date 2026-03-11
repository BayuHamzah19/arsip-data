<?php $this->extend('layout/main'); ?>

<?php $this->section('content'); ?>

<div class="container mt-4">
    <h2 class="mb-3">Upload Dokumen</h2>

    <form action="<?= base_url('user/upload/'.$id); ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field(); ?>

        <div class="mb-3">
            <label for="dokumen" class="form-label">Pilih File</label>
            <input type="file" class="form-control" name="dokumen" id="dokumen" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload</button>
        <a href="<?= base_url('user/hasilseleksi'); ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?php $this->endSection(); ?>
