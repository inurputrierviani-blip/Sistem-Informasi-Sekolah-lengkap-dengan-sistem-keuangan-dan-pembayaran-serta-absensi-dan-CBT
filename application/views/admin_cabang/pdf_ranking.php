<!DOCTYPE html>
<html>
<head>
    <title>Ranking Ujian - <?php echo $ujian->nama_ujian; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Aqilla Academics</h1>
        <p>Ranking Hasil Ujian</p>
        <p><?php echo $ujian->nama_ujian; ?> (<?php echo $ujian->mata_pelajaran; ?> - <?php echo $ujian->kelas; ?>)</p>
        <p>Tanggal Cetak: <?php echo date('d/m/Y H:i:s'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Ranking</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Nilai</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($ranking)): ?>
                <?php foreach($ranking as $index => $r): ?>
                <tr>
                    <td align="center"><?php echo $index + 1; ?></td>
                    <td><?php echo $r->nis; ?></td>
                    <td><?php echo $r->nama_siswa; ?></td>
                    <td><?php echo $r->kelas; ?></td>
                    <td align="center"><?php echo number_format($r->nilai, 2); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" align="center">Belum ada data ranking</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh: Admin Cabang<br>
        <?php echo date('d/m/Y H:i:s'); ?>
    </div>
</body>
</html>