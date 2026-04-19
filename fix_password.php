<?php
// File: fix_password.php
// Jalankan file ini untuk memperbaiki password

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Fix Password Aqilla Academics</h1>";

// Koneksi ke database
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'aqilla_academics';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("<p style='color:red'>Koneksi gagal: " . $conn->connect_error . "</p>");
}

echo "<p style='color:green'>✓ Koneksi database berhasil</p>";

// Password yang akan digunakan
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

echo "<p>Password baru: <strong>admin123</strong></p>";
echo "<p>Hash baru: <code>" . $hashed_password . "</code></p>";

// Update semua user
$users_to_update = ['superadmin', 'adminmajalengka', 'adminmajalaya', 'guru1', 'siswa1', 'testadmin'];

foreach ($users_to_update as $username) {
    $sql = "UPDATE users SET password = ? WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $hashed_password, $username);
    
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "<p style='color:green'>✓ Password untuk user <strong>$username</strong> berhasil direset!</p>";
    } else {
        // Coba insert jika belum ada
        if ($username == 'testadmin') {
            $insert_sql = "INSERT INTO users (username, email, password, nama_lengkap, role, status) 
                          VALUES (?, 'test@aqilla.com', ?, 'Test Admin', 'super_admin', 1)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("ss", $username, $hashed_password);
            if ($insert_stmt->execute()) {
                echo "<p style='color:green'>✓ User <strong>$username</strong> berhasil dibuat!</p>";
            }
        } else {
            echo "<p style='color:orange'>⚠ User <strong>$username</strong> tidak ditemukan</p>";
        }
    }
}

// Tampilkan semua user yang ada
echo "<h2>Daftar User Saat Ini:</h2>";
$result = $conn->query("SELECT id_user, username, nama_lengkap, role, 
                        LEFT(password, 30) as pass_hash FROM users");
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background: #333; color: white;'>
        <th>ID</th><th>Username</th><th>Nama</th><th>Role</th><th>Password Hash</th>
      </tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_user'] . "</td>";
    echo "<td>" . $row['username'] . "</td>";
    echo "<td>" . $row['nama_lengkap'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "<td><code>" . $row['pass_hash'] . "...</code></td>";
    echo "</tr>";
}
echo "</table>";

// Test verifikasi
echo "<h2>Test Verifikasi Password:</h2>";
$test_sql = "SELECT username, password FROM users WHERE username = 'superadmin'";
$test_result = $conn->query($test_sql);
$test_row = $test_result->fetch_assoc();

if ($test_row) {
    if (password_verify('admin123', $test_row['password'])) {
        echo "<p style='color:green; font-size:16px;'>✓ VERIFIKASI BERHASIL! Password 'admin123' cocok dengan hash di database.</p>";
    } else {
        echo "<p style='color:red; font-size:16px;'>✗ VERIFIKASI GAGAL! Password tidak cocok.</p>";
    }
}

$conn->close();

echo "<hr>";
echo "<p><a href='" . (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . "/aqilla_academics/auth'>Klik di sini untuk login</a></p>";
?>