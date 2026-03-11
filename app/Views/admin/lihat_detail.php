<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="content-wrapper">
    <div class="container">
        <div class="row mb-3">
            <div class="col-md-12">
                <h4 class="page-head-line">Detail User</h4>
            </div>
        </div>

        <!-- FOTO -->
        <!-- FOTO -->
        <div class="col-md-3 text-center mb-3">
            <div class="border p-3">
                <img src="<?= base_url('uploads/foto/' . (!empty($user['foto']) ? $user['foto'] : 'default.png')); ?>" 
                    alt="Foto Peserta" class="img-fluid mb-2" style="max-height:200px;">
                <p>FOTO PESERTA</p>
            </div>
        </div>

                
        <div class="card p-3">
            <p><strong>NIK :</strong> <?= esc($user['nik']) ?></p>
            <p><strong>NIP :</strong> <?= esc($user['nip']) ?></p>
            <p><strong>Username :</strong> <?= esc($user['username']) ?></p>
            <p><strong>Nama :</strong> <?= esc($user['nama_lengkap']) ?></p>
            <p><strong>Jenis Kelamin :</strong> <?= esc($user['jenis_kelamin']) ?></p>
            <p><strong>Kabupaten :</strong> <?= esc($user['kabupaten']) ?></p>
            <p><strong>Kecamatan :</strong> <?= esc($user['kecamatan']) ?></p>
            <p><strong>Desa Kelurahan :</strong> <?= esc($user['desa_kelurahan']) ?></p>
            <p><strong>Alamat Lengkap :</strong> <?= esc($user['alamat_lengkap']) ?></p>
            <p><strong>Jenis Pendaftaran :</strong> <?= esc($user['jenis_pendaftaran']) ?></p>
            <p><strong>Email :</strong> <?= esc($user['email']) ?></p>
            <p><strong>Nomor HP :</strong> <?= esc($user['nomor_hp']) ?></p>

            <p>
                <strong>KTP :</strong>
                <?php if (!empty($user['ktp_file'])): ?>
                    <a href="<?= base_url('uploads/' . $user['ktp_file']) ?>" target="_blank" class="btn btn-sm btn-secondary">Lihat</a>
                <?php else: ?> - <?php endif; ?>
            </p>

            <p>
                <strong>Ijazah :</strong>
                <?php if (!empty($user['ijazah_file'])): ?>
                    <a href="<?= base_url('uploads/' . $user['ijazah_file']) ?>" target="_blank" class="btn btn-sm btn-secondary">Lihat</a>
                <?php else: ?> - <?php endif; ?>
            </p>

            <p>
                <strong>Transkrip :</strong>
                <?php if (!empty($user['transkrip_file'])): ?>
                    <a href="<?= base_url('uploads/' . $user['transkrip_file']) ?>" target="_blank" class="btn btn-sm btn-secondary">Lihat</a>
                <?php else: ?> - <?php endif; ?>
            </p>
        </div>

        <!-- TABEL NILAI CAT -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Nilai CAT</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead class="table-secondary">
                        <tr>
                            <th>NO</th>
                            <th>Level Kognitif</th>
                            <th>NILAI MAX</th>
                            <th>Jumlah Soal</th>
                            <th>NILAI CAT</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>C1 – Mengingat</td>
                            <td>32</td>
                            <td>16</td>
                            <td><?= esc($nilai['c1'] ?? '-') ?></td>
                            <td><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#nilaiModalC1">Edit</button></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>C2 – Memahami</td>
                            <td>64</td>
                            <td>16</td>
                            <td><?= esc($nilai['c2'] ?? '-') ?></td>
                            <td><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#nilaiModalC2">Edit</button></td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>C3 – Menerapkan</td>
                            <td>162</td>
                            <td>27</td>
                            <td><?= esc($nilai['c3'] ?? '-') ?></td>
                            <td><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#nilaiModalC3">Edit</button></td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>C4 – Menganalisis</td>
                            <td>216</td>
                            <td>27</td>
                            <td><?= esc($nilai['c4'] ?? '-') ?></td>
                            <td><button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#nilaiModalC4">Edit</button></td>
                        </tr>
                        <tr class="table-secondary">
                            <th colspan="2">TOTAL</th>
                            <th>474</th>
                            <th>86</th>
                            <th><?= esc(($nilai['c1'] ?? 0) + ($nilai['c2'] ?? 0) + ($nilai['c3'] ?? 0) + ($nilai['c4'] ?? 0)) ?></th>
                            <th>-</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MODAL INPUT NILAI CAT PER C -->
        <?php foreach (['c1'=>'C1','c2'=>'C2','c3'=>'C3','c4'=>'C4'] as $key => $label): ?>
        <div class="modal fade" id="nilaiModal<?= $label ?>" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <form action="<?= site_url('admin/updateNilai/' . $user['id']) ?>" method="post">
                <div class="modal-header">
                  <h5 class="modal-title">Edit Nilai <?= $label ?></h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                  <div class="mb-3">
                    <label>Nilai CAT</label>
                    <input type="number" name="<?= $key ?>" class="form-control" value="<?= esc($nilai[$key] ?? '') ?>" required>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="submit" class="btn btn-success">Simpan</button>
                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>
              </form>
            </div>
          </div>
        </div>
        <?php endforeach; ?>

        <div class="mt-3">
            <a href="<?= site_url('admin/users') ?>" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
