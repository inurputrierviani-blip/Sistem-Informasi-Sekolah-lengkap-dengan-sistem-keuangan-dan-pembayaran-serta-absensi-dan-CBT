<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hasil Ujian - <?php echo $hasil->nama_ujian; ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: #fff;
            padding: 20px;
        }
        /* Kop Surat */
        .kop-surat {
            text-align: center;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .kop-surat h1 {
            font-size: 22px;
            font-weight: bold;
            margin: 0;
            letter-spacing: 2px;
        }
        .kop-surat h2 {
            font-size: 14px;
            font-weight: normal;
            margin: 5px 0;
        }
        .kop-surat p {
            font-size: 11px;
            margin: 2px 0;
        }
        /* Judul */
        .judul {
            text-align: center;
            margin: 20px 0;
        }
        .judul h3 {
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        .judul p {
            font-size: 12px;
        }
        /* Informasi Siswa */
        .info-siswa {
            width: 100%;
            margin: 15px 0;
            border-collapse: collapse;
        }
        .info-siswa td {
            padding: 5px;
            vertical-align: top;
        }
        .info-siswa td:first-child {
            width: 150px;
            font-weight: bold;
        }
        /* Tabel Nilai */
        .tabel-nilai {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        .tabel-nilai th, .tabel-nilai td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        .tabel-nilai th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        /* Tabel Detail Jawaban */
        .tabel-detail {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
            font-size: 11px;
        }
        .tabel-detail th, .tabel-detail td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }
        .tabel-detail th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .tabel-detail td.benar {
            background-color: #d4edda;
            color: #155724;
        }
        .tabel-detail td.salah {
            background-color: #f8d7da;
            color: #721c24;
        }
        /* Tanda Tangan */
        .ttd {
            margin-top: 30px;
            width: 100%;
        }
        .ttd .kiri {
            float: left;
            width: 45%;
            text-align: center;
        }
        .ttd .kanan {
            float: right;
            width: 45%;
            text-align: center;
        }
        .ttd .clear {
            clear: both;
        }
        .ttd .tempat-tanggal {
            margin-bottom: 60px;
        }
        /* Footer */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        /* Rangkuman Nilai */
        .rangkuman {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #000;
            background-color: #f9f9f9;
        }
        .rangkuman h4 {
            text-align: center;
            margin-bottom: 10px;
        }
        .rangkuman table {
            width: 100%;
            margin: 0 auto;
        }
        .rangkuman td {
            padding: 5px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .font-bold {
            font-weight: bold;
        }
        .grade-box {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            padding: 10px;
            border: 2px solid #000;
            border-radius: 10px;
            display: inline-block;
            width: 80px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <!-- Kop Surat -->
    <div class="kop-surat">
        <h1>AQILLA ACADEMICS</h1>
        <h2>Sistem Informasi Manajemen Pendidikan</h2>
        <p>Jl. Jupiter Selatan 13 Blok S2 No.77, Komp Margahayu Raya, Kota Bandung</p>
<p>Telp. 0852-9574-1873 | Email: aqillaacademics@gmail.com | www.aqillaacademics.com</p>
    </div>

    <!-- Judul -->
    <div class="judul">
        <h3>SURAT KETERANGAN HASIL UJIAN</h3>
        <p>Computer Assisted Test (CAT)</p>
    </div>

    <!-- Informasi Siswa -->
    <table class="info-siswa">
        <tr>
            <td>Nama Siswa</td>
            <td>: <?php echo $siswa->nama_lengkap; ?></td>
        </tr>
        <tr>
            <td>NIS / NISN</td>
            <td>: <?php echo $siswa->nis; ?></td>
        </tr>
        <tr>
            <td>Kelas</td>
            <td>: <?php echo $siswa->kelas; ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td>: <?php echo $siswa->email; ?></td>
        </tr>
    </table>

    <!-- Informasi Ujian -->
    <table class="info-siswa">
        <tr>
            <td>Nama Ujian</td>
            <td>: <?php echo $hasil->nama_ujian; ?></td>
        </tr>
        <tr>
            <td>Mata Pelajaran</td>
            <td>: <?php echo $hasil->mata_pelajaran; ?></td>
        </tr>
        <tr>
            <td>Tanggal Pelaksanaan</td>
            <td>: <?php echo date('d F Y', strtotime($hasil->tanggal_mulai)); ?></td>
        </tr>
        <tr>
            <td>Waktu Pelaksanaan</td>
            <td>: <?php echo date('H:i', strtotime($hasil->tanggal_mulai)) . ' WIB s/d ' . date('H:i', strtotime($hasil->tanggal_selesai)) . ' WIB'; ?></td>
        </tr>
        <tr>
            <td>Durasi</td>
            <td>: <?php echo $hasil->durasi; ?> Menit</td>
        </tr>
        <tr>
            <td>Jumlah Soal</td>
            <td>: <?php echo $total_soal; ?> Soal</td>
        </tr>
    </table>

    <!-- Rangkuman Nilai -->
    <div class="rangkuman">
        <h4>RANGKUMAN NILAI</h4>
        <table>
            <tr>
                <td width="50%">Jumlah Soal Dijawab Benar</td>
                <td width="20%" class="text-center">:</td>
                <td width="30%"><strong><?php echo $benar; ?></strong> dari <strong><?php echo $max_nilai; ?></strong> poin</td>
            </tr>
            <tr>
                <td>Presentase Nilai</td>
                <td class="text-center">:</td>
                <td><strong><?php echo number_format($nilai_persen, 2); ?>%</strong></td>
            </tr>
            <tr>
                <td>Grade / Predikat</td>
                <td class="text-center">:</td>
                <td><strong><?php echo $grade; ?> (<?php echo $predikat; ?>)</strong></td>
            </tr>
            <tr>
                <td>Nilai Akhir</td>
                <td class="text-center">:</td>
                <td><strong><?php echo number_format($hasil->nilai, 2); ?></strong></td>
            </tr>
            <tr>
                <td>Status Kelulusan</td>
                <td class="text-center">:</td>
                <td>
                    <?php if($nilai_persen >= 70): ?>
                        <strong style="color: green;">LULUS</strong>
                    <?php else: ?>
                        <strong style="color: red;">TIDAK LULUS</strong>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        <div class="text-center">
            <div class="grade-box"><?php echo $grade; ?></div>
        </div>
    </div>

    <!-- Detail Jawaban -->
    <table class="tabel-detail">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="50%">Pertanyaan</th>
                <th width="15%">Jawaban Siswa</th>
                <th width="15%">Kunci Jawaban</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($detail_jawaban as $detail): ?>
            <tr>
                <td class="text-center"><?php echo $detail['nomor']; ?></td>
                <td><?php echo $detail['pertanyaan']; ?></td>
                <td class="text-center">
                    <?php 
                    $jawaban_text = '';
                    if ($detail['jawaban_siswa'] == 'A') $jawaban_text = $detail['pilihan_a'];
                    elseif ($detail['jawaban_siswa'] == 'B') $jawaban_text = $detail['pilihan_b'];
                    elseif ($detail['jawaban_siswa'] == 'C') $jawaban_text = $detail['pilihan_c'];
                    elseif ($detail['jawaban_siswa'] == 'D') $jawaban_text = $detail['pilihan_d'];
                    elseif ($detail['jawaban_siswa'] == 'E') $jawaban_text = $detail['pilihan_e'];
                    echo $detail['jawaban_siswa'] ? $detail['jawaban_siswa'] . '. ' . substr($jawaban_text, 0, 50) : '-';
                    ?>
                </td>
                <td class="text-center">
                    <?php 
                    $kunci_text = '';
                    if ($detail['jawaban_benar'] == 'A') $kunci_text = $detail['pilihan_a'];
                    elseif ($detail['jawaban_benar'] == 'B') $kunci_text = $detail['pilihan_b'];
                    elseif ($detail['jawaban_benar'] == 'C') $kunci_text = $detail['pilihan_c'];
                    elseif ($detail['jawaban_benar'] == 'D') $kunci_text = $detail['pilihan_d'];
                    elseif ($detail['jawaban_benar'] == 'E') $kunci_text = $detail['pilihan_e'];
                    echo $detail['jawaban_benar'] . '. ' . substr($kunci_text, 0, 50);
                    ?>
                </td>
                <td class="text-center <?php echo $detail['status'] == 'Benar' ? 'benar' : 'salah'; ?>">
                    <?php echo $detail['status']; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <div class="ttd">
        <div class="kiri">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <br><br><br>
            <p>(_________________________)</p>
            <p>NIP. ________________</p>
        </div>
        <div class="kanan">
            <p>Bandung, <?php echo date('d F Y'); ?></p>
            <p>Guru Mata Pelajaran</p>
            <br><br><br>
            <p>(_________________________)</p>
            <p>NIP. ________________</p>
        </div>
        <div class="clear"></div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara elektronik dan tidak memerlukan tanda tangan basah.</p>
        <p>Dicetak pada: <?php echo date('d/m/Y H:i:s'); ?></p>
    </div>

</body>
</html>