<?php
// File: cek_password.php
// Untuk mengecek apakah password sudah benar

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'aqilla_academics';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

echo "<h1>Cek Password User</h1>";

$username = 'superadmin';
$input_password = 'admin123';

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo "<p>Username: " . $user['username'] . "</p>";
    echo "<p>Password Hash dari DB: " . $user['password'] . "</p>";
    echo "<p>Password yang dimasukkan: " . $input_password . "</p>";
    
    if (password_verify($input_password, $user['password'])) {
        echo "<p style='color: green'>✓ PASSWORD COCOK! Login seharusnya berhasil.</p>";
    } else {
        echo "<p style='color: red'>✗ PASSWORD TIDAK COCOK!</p>";
        
        // Buat hash baru untuk dicoba
        $new_hash = password_hash($input_password, PASSWORD_DEFAULT);
        echo "<p>Hash baru untuk '" . $input_password . "': " . $new_hash . "</p>";
        
        // Update password dengan hash baru
        $update_sql = "UPDATE users SET password = ? WHERE username = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ss", $new_hash, $username);
        
        if ($update_stmt->execute()) {
            echo "<p style='color: green'>✓ Password telah diupdate dengan hash baru!</p>";
            echo "<p>Silakan coba login lagi.</p>";
        }
    }
} else {
    echo "<p style='color: red'>Username tidak ditemukan!</p>";
}

// Tampilkan semua user
echo "<h2>Daftar User:</h2>";
$result = $conn->query("SELECT id_user, username, role, LEFT(password, 30) as password_hash FROM users");
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Username</th><th>Role</th><th>Password Hash (awal)</th></tr>";
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row['id_user'] . "</td>";
    echo "<td>" . $row['username'] . "</td>";
    echo "<td>" . $row['role'] . "</td>";
    echo "<td>" . $row['password_hash'] . "...</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
?>