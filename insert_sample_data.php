<?php
// File: insert_sample_data.php
// Jalankan file ini untuk menambahkan data sample

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'aqilla_academics';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "<h1>Insert Sample Data</h1>";

// Sample Guru
$guru_data = [
    ['guru1', 'guru1@aqilla.com', 'Ahmad Wijaya', 'guru', 2, '198001011', 'Matematika', 'S1 Matematika'],
    ['guru2', 'guru2@aqilla.com', 'Siti Nurhaliza', 'guru', 2, '198002022', 'Bahasa Indonesia', 'S1 Sastra Indonesia'],
    ['guru3', 'guru3@aqilla.com', 'Budi Santoso', 'guru', 3, '198003033', 'IPA', 'S1 Biologi'],
];

foreach ($guru_data as $g) {
    // Insert user
    $hashed = password_hash('guru123', PASSWORD_DEFAULT);
    $user_sql = "INSERT INTO users (username, email, password, nama_lengkap, role, id_cabang, status) 
                 VALUES (?, ?, ?, ?, 'guru', ?, 1)";
    $stmt = $conn->prepare($user_sql);
    $stmt->bind_param("ssssi", $g[0], $g[1], $hashed, $g[3], $g[4]);
    
    if ($stmt->execute()) {
        $user_id = $conn->insert_id;
        
        // Insert guru
        $guru_sql = "INSERT INTO guru (id_user, id_cabang, nip, mata_pelajaran, pendidikan_terakhir) 
                     VALUES (?, ?, ?, ?, ?)";
        $guru_stmt = $conn->prepare($guru_sql);
        $guru_stmt->bind_param("iisss", $user_id, $g[4], $g[5], $g[6], $g[7]);
        $guru_stmt->execute();
        
        echo "<p style='color:green'>✓ Guru " . $g[3] . " berhasil ditambahkan</p>";
    }
}

// Sample Siswa
$siswa_data = [
    ['siswa1', 'siswa1@aqilla.com', 'Budi Siswa', 'siswa', 2, 'S001', '10A', 'Bandung', '2008-05-15'],
    ['siswa2', 'siswa2@aqilla.com', 'Ani Siswi', 'siswa', 2, 'S002', '10A', 'Bandung', '2008-07-20'],
    ['siswa3', 'siswa3@aqilla.com', 'Caca Maharani', 'siswa', 2, 'S003', '10B', 'Majalengka', '2008-03-10'],
    ['siswa4', 'siswa4@aqilla.com', 'Dedi Kurniawan', 'siswa', 3, 'S004', '10A', 'Majalaya', '2008-09-25'],
];

foreach ($siswa_data as $s) {
    $hashed = password_hash('siswa123', PASSWORD_DEFAULT);
    $user_sql = "INSERT INTO users (username, email, password, nama_lengkap, role, id_cabang, status) 
                 VALUES (?, ?, ?, ?, 'siswa', ?, 1)";
    $stmt = $conn->prepare($user_sql);
    $stmt->bind_param("ssssi", $s[0], $s[1], $hashed, $s[3], $s[4]);
    
    if ($stmt->execute()) {
        $user_id = $conn->insert_id;
        
        $siswa_sql = "INSERT INTO siswa (id_user, id_cabang, nis, kelas, alamat, tanggal_lahir) 
                      VALUES (?, ?, ?, ?, ?, ?)";
        $siswa_stmt = $conn->prepare($siswa_sql);
        $siswa_stmt->bind_param("iissss", $user_id, $s[4], $s[5], $s[6], $s[7], $s[8]);
        $siswa_stmt->execute();
        
        echo "<p style='color:green'>✓ Siswa " . $s[3] . " berhasil ditambahkan</p>";
    }
}

echo "<hr>";
echo "<p><a href='http://localhost/aqilla_academics/auth'>Klik untuk login</a></p>";

$conn->close();
?>