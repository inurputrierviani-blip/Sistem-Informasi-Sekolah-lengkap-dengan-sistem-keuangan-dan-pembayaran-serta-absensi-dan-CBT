<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan <?php echo ucfirst($tipe); ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica', Arial, sans-serif; font-size: 11px; line-height: 1.4; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1a56db; padding-bottom: 10px; }
        .header h1 { font-size: 18px; color: #1a56db; margin-bottom: 5px; }
        .header h2 { font-size: 14px; font-weight: normal; margin-bottom: 5px; }
        .header p { font-size: 10px; color: #666; }
        .title { text-align: center; margin: 15px 0; }
        .title h3 { font-size: 16px; font-weight: bold; text-decoration: underline; }
        .info-cabang { margin-bottom: 15px; padding: 8px; background: #f0f0f0; border-radius: 5px; }
        .info-cabang p { margin: 3px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: <?php echo $tipe == 'pemasukan' ? '#10b981' : '#ef4444'; ?>; color: white; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 20px; text-align: right; font-size: 9px; border-top: 1px solid #ccc; padding-top: 10px; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .status-lunas { color: #10b981; font-weight: bold; }
        .status-pending { color: #f59e0b; font-weight: bold; }
        .status-batal { color: #ef4444; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>AQILLA ACADEMICS</h1>
        <h2>Sistem Informasi Manajemen Pendidikan</h2>
      <p>Jl. Jupiter Selatan 13 Blok S2 No.77, Komp Margahayu Raya, Kota Bandung</p>
<p>Telp. (022) 1234567 | Email: info@aqilla.ac.id | www.aqilla.ac.id</p>
    </div>

    <div class="title">
        <h3>LAPORAN <?php echo strtoupper($tipe); ?></h3>
    </div>

    <div class="info-cabang">
        <p><strong>Cabang:</strong> <?php echo $nama_cabang; ?></p>
        <p><strong>Periode:</strong> 
            <?php 
            if(!empty($filter['tanggal_mulai']) && !empty($filter['tanggal_selesai'])):
                echo date('d/m/Y', strtotime($filter['tanggal_mulai'])) . ' s/d ' . date('d/m/Y', strtotime($filter['tanggal_selesai']));
            elseif(!empty($filter['periode'])):
                echo ucfirst($filter['periode']) . ' Ini';
            else:
                echo 'Semua Periode';
            endif;
            ?>
        </p>
        <p><strong>Tanggal Cetak:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
        <p><strong>Dicetak oleh:</strong> <?php echo $this->session->userdata('nama_lengkap'); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal</th>
                <?php if($tipe == 'pemasukan'): ?>
                <th>Nama Anak</th>
                <th class="text-right">Jumlah</th>
                <th>Metode</th>
                <th>Rincian</th>
                <th>Kategori</th>
                <th>Status</th>
                <?php else: ?>
                <th>Keterangan</th>
                <th class="text-right">Jumlah</th>
                <th>Metode</th>
                <th>Kategori</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($data)): ?>
                <?php $no = 1; $total = 0; ?>
                <?php foreach($data as $row): ?>
                <tr>
                    <td class="text-center"><?php echo $no++; ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row->tanggal)); ?></td>
                    <?php if($tipe == 'pemasukan'): ?>
                    <td><?php echo $row->nama_anak; ?></td>
                    <td class="text-right">Rp <?php echo number_format($row->jumlah, 0, ',', '.'); ?></td>
                    <td><?php echo ucfirst($row->metode_pembayaran); ?></td>
                    <td><?php echo $row->rincian; ?></td>
                    <td><?php echo $row->kategori; ?></td>
                    <td class="text-center">
                        <span class="status-<?php echo $row->status; ?>"><?php echo ucfirst($row->status); ?></span>
                    </td>
                    <?php else: ?>
                    <td><?php echo $row->keterangan; ?></td>
                    <td class="text-right">Rp <?php echo number_format($row->jumlah, 0, ',', '.'); ?></td>
                    <td><?php echo ucfirst($row->metode); ?></td>
                    <td><?php echo $row->kategori; ?></td>
                    <?php endif; ?>
                </tr>
                <?php $total += $row->jumlah; ?>
                <?php endforeach; ?>
                <tr class="total-row">
                    <td colspan="<?php echo $tipe == 'pemasukan' ? '3' : '2'; ?>" class="text-right"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong></td>
                    <td colspan="<?php echo $tipe == 'pemasukan' ? '4' : '3'; ?>"></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="<?php echo $tipe == 'pemasukan' ? '8' : '6'; ?>" class="text-center">Tidak ada data</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>Dokumen ini dicetak secara elektronik dan tidak memerlukan tanda tangan basah.</p>
        <p>© <?php echo date('Y'); ?> Aqilla Academics - All Rights Reserved</p>
    </div>
</body>
</html>