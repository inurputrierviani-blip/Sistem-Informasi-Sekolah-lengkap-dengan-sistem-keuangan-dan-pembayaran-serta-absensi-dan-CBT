<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pemasukan</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; }
        .summary { margin-top: 20px; padding: 10px; background-color: #f9f9f9; border: 1px solid #ddd; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Aqilla Academics</h1>
        <p>Laporan Pemasukan</p>
        <p>Cabang: <?php echo $nama_cabang; ?></p>
        <p>Periode: <?php 
            if(!empty($filter['tanggal_mulai']) && !empty($filter['tanggal_selesai'])):
                echo date('d/m/Y', strtotime($filter['tanggal_mulai'])) . ' s/d ' . date('d/m/Y', strtotime($filter['tanggal_selesai']));
            elseif(!empty($filter['periode'])):
                echo ucfirst($filter['periode']) . ' Ini';
            else:
                echo 'Semua Periode';
            endif;
        ?></p>
        <p>Tanggal Cetak: <?php echo date('d/m/Y H:i:s'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Anak</th>
                <th>Jumlah</th>
                <th>Metode Pembayaran</th>
                <th>Rincian</th>
                <th>Kategori</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($data)): ?>
                <?php $no = 1; $total = 0; ?>
                <?php foreach($data as $row): ?>
                <tr>
                    <td align="center"><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row->tanggal)); ?></td>
                    <td><?php echo $row->nama_anak; ?></td>
                    <td align="right"><?php echo 'Rp ' . number_format($row->jumlah, 0, ',', '.'); ?></td>
                    <td><?php echo ucfirst($row->metode_pembayaran); ?></td>
                    <td><?php echo $row->rincian; ?></td>
                    <td><?php echo $row->kategori; ?></td>
                    <td><?php echo ucfirst($row->status); ?></td>
                </tr>
                <?php $total += $row->jumlah; ?>
                <?php endforeach; ?>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="3" align="right"><strong>Total</strong></td>
                    <td align="right"><strong><?php echo 'Rp ' . number_format($total, 0, ',', '.'); ?></strong></td>
                    <td colspan="4"></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="8" align="center">Tidak ada data pemasukan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="summary">
        <strong>Ringkasan:</strong><br>
        Total Data: <?php echo count($data); ?> transaksi<br>
        Total Pemasukan: Rp <?php echo number_format($total ?? 0, 0, ',', '.'); ?>
    </div>

    <div class="footer">
        Dicetak oleh: <?php echo $this->session->userdata('nama_lengkap'); ?><br>
        <?php echo date('d/m/Y H:i:s'); ?>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px; padding: 10px; background: #f0f0f0;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer;">
            <i class="fas fa-print"></i> Cetak / Print
        </button>
    </div>
</body>
</html>