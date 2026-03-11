<!DOCTYPE html>
<html>
<head>
    <title>Rekap Hasil Seleksi</title>
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { text-align: right; margin-top: 30px; font-style: italic; }
        .total-row { background-color: #eee; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h2>REKAPITULASI HASIL SELEKSI</h2>
        <p>Dicetak pada: <?= date('d/m/Y H:i:s') ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>NO</th>
                <th>NIK</th>
                <th>NAMA PESERTA</th>
                <th>JENIS TES</th>
                <th>AFIRMASI</th>
                <th>CAT (C1-C4)</th>
                <th>POIN CAT</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1; 
            $grandTotal = 0;
            if(!empty($rekapData)): 
                foreach($rekapData as $row): 
                    $grandTotal += $row['total_nilai'];
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($row['nik']) ?></td>
                    <td style="text-align: left;"><?= esc($row['nama']) ?></td>
                    <td><?= esc($row['jenis_tes']) ?></td>
                    <td><?= esc($row['poin_afirmasi']) ?></td>
                    <td><?= $row['c1'] ?>+<?= $row['c2'] ?>+<?= $row['c3'] ?>+<?= $row['c4'] ?></td>
                    <td><?= esc($row['poin_cat']) ?></td>
                    <td><strong><?= esc($row['total_nilai']) ?></strong></td>
                </tr>
            <?php 
                endforeach; 
            ?>
                <tr class="total-row">
                    <td colspan="7" style="text-align: right;">TOTAL KESELURUHAN</td>
                    <td><?= $grandTotal ?></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="8">Tidak ada data peserta.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak secara otomatis oleh Sistem Arsip Data</p>
    </div>
</body>
</html>
