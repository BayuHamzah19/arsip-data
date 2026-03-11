<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>Upload Ulang Dokumen <?= ucfirst($jenis) ?></h3>
    <p class="text-muted">Silakan upload ulang dokumen karena sebelumnya tidak valid.</p>

    <?= form_open_multipart(base_url("user/uploadulang/".$id."/".$jenis)) ?>
        <div class="mb-3">
            <label for="file" class="form-label">Pilih File <?= ucfirst($jenis) ?> Baru</label>
            <input type="file" name="file" id="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload Ulang</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
