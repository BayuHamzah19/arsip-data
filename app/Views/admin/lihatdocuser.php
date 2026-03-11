<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container mt-4">
    <h2 class="mb-3">📂 Data Dokumen User</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th style="width: 15%">Nama Lengkap</th>
                    <th style="width: 10%">Dokumen</th>
                    <th style="width: 25%">Keterangan</th>
                    <th style="width: 10%">Bobot</th>
                    <th style="width: 20%">File</th>
                    <th style="width: 20%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($upload_documents as $doc): ?>
                    <?php 
                        $totalBobot = 0; // reset per user
                    ?>
                    <?php for ($i = 1; $i <= 14; $i++): ?>
                        <?php 
                            $status = $doc["dokumen{$i}_status"] ?? null;
                            $bobot  = (int)($doc["dokumen{$i}_bobot"] ?? 0);

                            $rowClass = '';
                            if ($status === 'setuju') {
                                $rowClass = 'table-success'; // hijau
                                $totalBobot += $bobot; // akumulasi total bobot
                            } elseif ($status === 'tidak_setuju') {
                                $rowClass = 'table-danger'; // merah
                            }
                        ?>

                        <tr class="<?= $rowClass ?>">
                            <?php if ($i == 1): ?>
                                <!-- tampilkan nama hanya sekali -->
                                <td rowspan="15" class="fw-bold"><?= esc($user['username']) ?></td>
                            <?php endif; ?>

                            <td>Dokumen <?= $i ?></td>
                            <td><?= esc($doc["dokumen{$i}_keterangan"]) ?></td>
                            <td><?= esc($bobot) ?></td>
                            <td>
                                <?php if (!empty($doc["dokumen{$i}_file"])): ?>
                                    <a href="<?= base_url('uploads/'.$doc["dokumen{$i}_file"]) ?>" 
                                       class="btn btn-sm btn-primary" target="_blank">
                                        📎 Lihat
                                    </a>
                                <?php else: ?>
                                    <span class="text-danger">Belum ada</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($status === 'setuju'): ?>
                                    <span class="badge bg-success">✅ Disetujui</span>
                                <?php elseif ($status === 'tidak_setuju'): ?>
                                    <span class="badge bg-danger">❌ Tidak Disetujui</span>
                                <?php else: ?>
                                    <form action="<?= base_url('dokumen/approve') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $doc['id'] ?>">
                                        <input type="hidden" name="dokumen" value="dokumen<?= $i ?>">
                                        <button type="submit" name="status" value="setuju" class="btn btn-success btn-sm">
                                            ✅ Setuju
                                        </button>
                                    </form>
                                    <form action="<?= base_url('dokumen/approve') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $doc['id'] ?>">
                                        <input type="hidden" name="dokumen" value="dokumen<?= $i ?>">
                                        <button type="submit" name="status" value="tidak_setuju" class="btn btn-danger btn-sm">
                                            ❌ Tidak Setuju
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endfor; ?>

                    <!-- Tambahkan baris total bobot -->
                    <tr class="table-info fw-bold">
                        <td colspan="2" class="text-end">TOTAL BOBOT</td>
                        <td><?= $totalBobot ?></td>
                        <td colspan="2"></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
