<?php
// File: reset_admin_password.php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'aqilla_academics';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "<h1>Reset Password Admin Cabang</h1>";

$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Update password untuk admin cabang
$sql = "UPDATE users SET password = ? WHERE role = 'admin_cabang'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $hashed_password);

if ($stmt->execute()) {
    echo "<p style='color:green'>✓ Password untuk semua admin cabang berhasil direset ke: admin123</p>";
} else {
    echo "<p style='color:red'>Error: " . $conn->error . "</p>";
}

// Tampilkan data admin cabang
$result = $conn->query("SELECT id_user, username, nama_lengkap, email, role, id_cabang FROM users WHERE role = 'admin_cabang'");
echo "<h2>Daftar Admin Cabang:</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Username</th><th>Nama</th><th>Email</th><th>ID Cabang</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_user'] . "</td>";
    echo "<td>" . $row['username'] . "</td>";
    echo "<td>" . $row['nama_lengkap'] . "</td>";
    echo "<td>" . $row['email'] . "</td>";
    echo "<td>" . ($row['id_cabang'] ?? 'NULL') . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
echo "<hr>";
echo "<p><a href='http://localhost/aqilla_academics/auth'>Klik untuk login</a></p>";
?>