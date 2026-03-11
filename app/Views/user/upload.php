<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container mt-4">
    <h3>Upload Dokumen <?= ucfirst($jenis) ?></h3>

    <?= form_open_multipart(base_url("user/upload/".$id."/".$jenis)) ?>
        <div class="mb-3">
            <label for="file" class="form-label">Pilih File <?= ucfirst($jenis) ?></label>
            <input type="file" name="file" id="file" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Upload</button>
    <?= form_close() ?>
</div>

<?= $this->endSection() ?>
