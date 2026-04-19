<?php
// File: reset_password.php
// Jalankan file ini sekali untuk mereset password

// Koneksi ke database
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'aqilla_academics';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "<h1>Reset Password Aqilla Academics</h1>";

// Password baru: admin123
$new_password = 'admin123';
$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

echo "<p>Password: admin123</p>";
echo "<p>Hash: " . $hashed_password . "</p>";

// Update password untuk super admin
$sql = "UPDATE users SET password = ? WHERE username = 'superadmin'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "<p style='color: green'>✓ Password super admin berhasil direset!</p>";
} else {
    echo "<p style='color: red'>✗ Error: " . $conn->error . "</p>";
}

// Update untuk admin cabang
$sql2 = "UPDATE users SET password = ? WHERE username IN ('adminmajalengka', 'adminmajalaya')";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $hashed_password);
$stmt2->execute();

// Update untuk guru
$sql3 = "UPDATE users SET password = ? WHERE role = 'guru'";
$stmt3 = $conn->prepare($sql3);
$stmt3->bind_param("s", $hashed_password);
$stmt3->execute();

// Update untuk siswa
$sql4 = "UPDATE users SET password = ? WHERE role = 'siswa'";
$stmt4 = $conn->prepare($sql4);
$stmt4->bind_param("s", $hashed_password);
$stmt4->execute();

echo "<p style='color: green'>✓ Semua password telah direset ke: admin123</p>";

// Tampilkan semua user
echo "<h2>Daftar User:</h2>";
$result = $conn->query("SELECT id_user, username, nama_lengkap, role, email FROM users");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Username</th><th>Nama</th><th>Role</th><th>Email</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_user'] . "</td>";
    echo "<td>" . $row['username'] . "</td>";
    echo "<td>" . $row['nama_lengkap'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>