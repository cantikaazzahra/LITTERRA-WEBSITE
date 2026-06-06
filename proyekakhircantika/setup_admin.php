<?php
include 'koneksi.php';

$admin_email = 'admin@litterra.com';
$admin_username = 'admin';
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$admin_photo = 'PROJECT_AKHIR/admpfp.jpg';

$stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ?");
mysqli_stmt_bind_param($stmt, 's', $admin_email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
  $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, profile_photo, role) VALUES (?, ?, ?, ?, 'admin')");
  mysqli_stmt_bind_param($stmt, 'ssss', $admin_username, $admin_email, $admin_password, $admin_photo);
  mysqli_stmt_execute($stmt);
  echo "Admin user created: email=admin@litterra.com, password=admin123<br>";
} else {
  echo "Admin user already exists.<br>";
}

$_SESSION['user_id'] = 1;
$_SESSION['username'] = $admin_username;
$_SESSION['email'] = $admin_email;
$_SESSION['profile_photo'] = $admin_photo;
$_SESSION['role'] = 'admin';

echo "Admin logged in. Go to <a href='admin.php'>admin.php</a>";
?>

