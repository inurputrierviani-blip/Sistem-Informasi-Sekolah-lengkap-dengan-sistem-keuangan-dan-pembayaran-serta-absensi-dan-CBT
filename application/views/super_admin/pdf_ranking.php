<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ranking Hasil Ujian - <?php echo $ujian->nama_ujian; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #1a56db;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            color: #1a56db;
            margin-bottom: 5px;
        }
        .header h2 {
            font-size: 14px;
            font-weight: normal;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10px;
            color: #666;
        }
        .title {
            text-align: center;
            margin: 15px 0;
        }
        .title h3 {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
        }
        .info-ujian {
            margin-bottom: 15px;
            padding: 10px;
            background: #f0f0f0;
            border-radius: 5px;
        }
        .info-ujian table {
            width: 100%;
        }
        .info-ujian td {
            padding: 3px;
        }
        .info-ujian td:first-child {
            width: 120px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f59e0b;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .rank-1 {
            background-color: #fef3c7;
        }
        .rank-2 {
            background-color: #f3f4f6;
        }
        .rank-3 {
            background-color: #fef9c3;
        }
        .nilai-bagus {
            background-color: #10b981;
            color: white;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 20px;
            display: inline-block;
        }
        .nilai-cukup {
            background-color: #f59e0b;
            color: white;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 20px;
            display: inline-block;
        }
        .nilai-kurang {
            background-color: #ef4444;
            color: white;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="header">
        <h1>AQILLA ACADEMICS</h1>
        <h2>Sistem Informasi Manajemen Pendidikan</h2>
     <p>Jl. Jupiter Selatan 13 Blok S2 No.77, Komp Margahayu Raya, Kota Bandung</p>
<p>Telp. 0852-9574-1873 | Email: aqillaacademics@gmail.com | www.aqillaacademics.com</p>
    </div>

    <!-- Judul -->
    <div class="title">
        <h3>LAPORAN RANKING HASIL UJIAN</h3>
    </div>

    <!-- Informasi Ujian -->
    <div class="info-ujian">
        <table>
            <tr>
                <td>Nama Ujian</td>
                <td>: <?php echo $ujian->nama_ujian; ?></td>
                <td>Tanggal Pelaksanaan</td>
                <td>: <?php echo date('d F Y', strtotime($ujian->tanggal_mulai)); ?></td>
            </tr>
            <tr>
                <td>Mata Pelajaran</td>
                <td>: <?php echo $ujian->mata_pelajaran; ?></td>
                <td>Waktu</td>
                <td>: <?php echo date('H:i', strtotime($ujian->tanggal_mulai)) . ' - ' . date('H:i', strtotime($ujian->tanggal_selesai)); ?></td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>: <?php echo $ujian->kelas; ?></td>
                <td>Durasi</td>
                <td>: <?php echo $ujian->durasi; ?> Menit</td>
            </tr>
            <tr>
                <td>Jumlah Soal</td>
                <td>: <?php echo $ujian->jumlah_soal ?? 0; ?> Soal</td>
                <td>Total Peserta</td>
                <td>: <?php echo count($ranking); ?> Siswa</td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: <?php echo date('d F Y H:i:s'); ?></td>
                <td>Dicetak oleh</td>
                <td>: <?php echo $this->session->userdata('nama_lengkap'); ?></td>
            </tr>
        </table>
    </div>

    <!-- Tabel Ranking -->
    <table>
        <thead>
            <tr>
                <th class="text-center" width="8%">Ranking</th>
                <th width="15%">NIS</th>
                <th width="30%">Nama Siswa</th>
                <th width="15%">Kelas</th>
                <th class="text-center" width="15%">Nilai</th>
                <th class="text-center" width="17%">Grade</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($ranking)): ?>
                <?php 
                $no = 1;
                $total_nilai = 0;
                $max_nilai = 0;
                $min_nilai = 100;
                foreach($ranking as $r):
                    // Tentukan grade berdasarkan nilai
                    if($r->nilai >= 90) {
                        $grade = 'A+';
                        $grade_class = 'nilai-bagus';
                    } elseif($r->nilai >= 85) {
                        $grade = 'A';
                        $grade_class = 'nilai-bagus';
                    } elseif($r->nilai >= 80) {
                        $grade = 'A-';
                        $grade_class = 'nilai-bagus';
                    } elseif($r->nilai >= 75) {
                        $grade = 'B+';
                        $grade_class = 'nilai-cukup';
                    } elseif($r->nilai >= 70) {
                        $grade = 'B';
                        $grade_class = 'nilai-cukup';
                    } elseif($r->nilai >= 60) {
                        $grade = 'C';
                        $grade_class = 'nilai-cukup';
                    } else {
                        $grade = 'D';
                        $grade_class = 'nilai-kurang';
                    }
                    
                    $total_nilai += $r->nilai;
                    if($r->nilai > $max_nilai) $max_nilai = $r->nilai;
                    if($r->nilai < $min_nilai) $min_nilai = $r->nilai;
                    
                    $row_class = '';
                    if($no == 1) $row_class = 'rank-1';
                    elseif($no == 2) $row_class = 'rank-2';
                    elseif($no == 3) $row_class = 'rank-3';
                ?>
                <tr class="<?php echo $row_class; ?>">
                    <td class="text-center">
                        <?php if($no == 1): ?>
                            🥇 <?php echo $no; ?>
                        <?php elseif($no == 2): ?>
                            🥈 <?php echo $no; ?>
                        <?php elseif($no == 3): ?>
                            🥉 <?php echo $no; ?>
                        <?php else: ?>
                            <?php echo $no; ?>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $r->nis; ?></td>
                    <td><?php echo $r->nama_siswa; ?></td>
                    <td><?php echo $r->kelas; ?></td>
                    <td class="text-center">
                        <span class="<?php echo $grade_class; ?>">
                            <?php echo number_format($r->nilai, 2); ?>
                        </span>
                    </td>
                    <td class="text-center"><?php echo $grade; ?></td>
                </tr>
                <?php 
                $no++;
                endforeach;
                
                $rata_rata = count($ranking) > 0 ? $total_nilai / count($ranking) : 0;
                ?>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="4" class="text-right"><strong>Rata-rata Nilai</strong></td>
                    <td class="text-center"><strong><?php echo number_format($rata_rata, 2); ?></strong></td>
                    <td class="text-center"><strong>-</strong></td>
                </tr>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="4" class="text-right"><strong>Nilai Tertinggi</strong></td>
                    <td class="text-center"><strong><?php echo number_format($max_nilai, 2); ?></strong></td>
                    <td class="text-center"><strong>-</strong></td>
                </tr>
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="4" class="text-right"><strong>Nilai Terendah</strong></td>
                    <td class="text-center"><strong><?php echo number_format($min_nilai, 2); ?></strong></td>
                    <td class="text-center"><strong>-</strong></td>
                </tr>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Belum ada data ranking</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Statistik Kelulusan -->
    <?php if(!empty($ranking)): 
        $lulus = count(array_filter($ranking, function($r) { return $r->nilai >= 70; }));
        $persen_lulus = ($lulus / count($ranking)) * 100;
    ?>
    <div style="margin-top: 20px; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
        <h4 style="margin-bottom: 10px;">Statistik Kelulusan</h4>
        <table style="width: auto; border: none;">
            <tr>
                <td style="border: none;">Jumlah Peserta</td>
                <td style="border: none;">: <?php echo count($ranking); ?> siswa</td>
            </tr>
            <tr>
                <td style="border: none;">Jumlah Lulus (Nilai ≥ 70)</td>
                <td style="border: none;">: <?php echo $lulus; ?> siswa</td>
            </tr>
            <tr>
                <td style="border: none;">Persentase Kelulusan</td>
                <td style="border: none;">: <?php echo number_format($persen_lulus, 1); ?>%</td>
            </tr>
            <tr>
                <td style="border: none;">Jumlah Tidak Lulus</td>
                <td style="border: none;">: <?php echo count($ranking) - $lulus; ?> siswa</td>
            </tr>
        </table>
    </div>
    <?php endif; ?>

    <!-- Tanda Tangan -->
    <div style="margin-top: 40px;">
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 50%; text-align: center; border: none;">
                    <p>Mengetahui,</p>
                    <p>Kepala Sekolah</p>
                    <br><br><br>
                    <p>(_________________________)</p>
                    <p>NIP. ________________</p>
                </td>
                <td style="width: 50%; text-align: center; border: none;">
                    <p>Bandung, <?php echo date('d F Y'); ?></p>
                    <p>Guru Mata Pelajaran</p>
                    <br><br><br>
                    <p>(_________________________)</p>
                    <p>NIP. ________________</p>
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara elektronik dan tidak memerlukan tanda tangan basah.</p>
        <p>© <?php echo date('Y'); ?> Aqilla Academics - All Rights Reserved</p>
    </div>

</body>
</html>