<?php
session_start();
include 'config.php';

echo "<h2>Debug Login System</h2>";
echo "<hr>";

echo "<h3>1. Cek Koneksi Database</h3>";
if ($conn) {
    echo "✅ Koneksi berhasil!<br>";
} else {
    echo "❌ Koneksi gagal: " . mysqli_connect_error();
}
echo "<br><br>";

echo "<h3>2. Cek Tabel tb_users</h3>";
$table_check = mysqli_query($conn, "SHOW TABLES LIKE 'tb_users'");
if (mysqli_num_rows($table_check) > 0) {
    echo "✅ Tabel tb_users ada!<br>";
} else {
    echo "❌ Tabel tb_users tidak ada!";
}
echo "<br><br>";

echo "<h3>3. Cek Data User</h3>";
$query = "SELECT * FROM tb_users WHERE username = 'admin'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    echo "✅ User ditemukan!<br>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";
    echo "<tr><td>id_user</td><td>{$user['id_user']}</td></tr>";
    echo "<tr><td>username</td><td>{$user['username']}</td></tr>";
    echo "<tr><td>password</td><td>" . substr($user['password'], 0, 50) . "...</td></tr>";
    echo "<tr><td>nama_lengkap</td><td>{$user['nama_lengkap']}</td></tr>";
    echo "<tr><td>role</td><td>{$user['role']}</td></tr>";
    echo "<tr><td>status</td><td>{$user['status']}</td></tr>";
    echo "</table>";
} else {
    echo "❌ User 'admin' tidak ditemukan!";
}
echo "<br><br>";

echo "<h3>4. Test Password Verification</h3>";
$password_input = 'admin123';

if (isset($user)) {
    echo "Password di database: " . $user['password'] . "<br>";
    echo "Password yang diinput: $password_input<br>";
    
    $verify = password_verify($password_input, $user['password']);
    
    if ($verify) {
        echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3 style='color: #155724;'>✅ Password VERIFIED! Login akan berhasil.</h3>";
        echo "</div>";
    } else {
        echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
        echo "<h3 style='color: #721c24;'>❌ Password TIDAK VERIFIED! Hash tidak cocok.</h3>";
        echo "<p><strong>Solusi:</strong> Jalankan file reset_password.php</p>";
        echo "</div>";
    }
}
echo "<br><br>";

echo "<h3>5. Cek Session</h3>";
if (session_status() == PHP_SESSION_ACTIVE) {
    echo "✅ Session aktif!<br>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "❌ Session tidak aktif!";
}
echo "<br><br>";

echo "<h3>6. Test Login Langsung</h3>";
if (isset($user) && password_verify($password_input, $user['password'])) {
    $_SESSION['user_id'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
    $_SESSION['role'] = $user['role'];
    
    echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3 style='color: #155724;'>✅ Login berhasil! Redirect ke dashboard...</h3>";
    echo "</div>";
    echo "<script>setTimeout(function(){ window.location='index.php'; }, 2000);</script>";
} else {
    echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 10px 0;'>";
    echo "<h3 style='color: #721c24;'>❌ Login gagal! Cek password hash.</h3>";
    echo "</div>";
}
?>