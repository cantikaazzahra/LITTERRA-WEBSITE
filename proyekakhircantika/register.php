<?php
session_start();
include 'koneksi.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $profile_photo = $_POST['profile_photo'] ?? '';

  if (empty($email) || empty($username) || empty($password)) {
    $error = 'Semua field wajib diisi.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Email tidak valid.';
  } elseif (strlen($password) < 6) {
    $error = 'Password minimal 6 karakter.';
  } else {

  $stmt = mysqli_prepare($conn, "SELECT user_id FROM users WHERE email = ? OR username = ?");
    mysqli_stmt_bind_param($stmt, 'ss', $email, $username);
    mysqli_stmt_execute($stmt);
    
    if (mysqli_stmt_get_result($stmt)->num_rows > 0) {
      $error = 'Email atau username sudah terdaftar.';
    } else {
      // Insert new user
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
      $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, profile_photo, role) VALUES (?, ?, ?, ?, 'user')");
      mysqli_stmt_bind_param($stmt, 'ssss', $username, $email, $hashedPassword, $profile_photo);
      
      if (mysqli_stmt_execute($stmt)) {
        $success = 'Registrasi berhasil! Silakan login.';
        // Clear form
        $_POST = [];
      } else {
        $error = 'Terjadi kesalahan. Coba lagi.';
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - LitTerra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gravitas+One&family=Great+Vibes&family=Libre+Baskerville:wght@400;700&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'header.php'; ?>
  <a class="auth-back" href="index.php">&larr; Back</a>
  <main class="profile-setup">
    <?php if ($error !== '') { ?>
      <p class="form-error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>
    <?php if ($success !== '') { ?>
      <p class="form-success"><?php echo htmlspecialchars($success); ?></p>
    <?php } ?>
    <form method="post" action="register.php" enctype="multipart/form-data">
      <h1>WELCOME!</h1>
      <h2>Make your account now!</h2>
      <label>Email:
        <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" placeholder="email@gmail.com" required>
      </label>
      <label>Username:
        <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" placeholder="@ username" required>
      </label>
      <label>Password:
        <input type="password" name="password" placeholder="make password" required>
      </label>
      <fieldset>
        <legend>Choose your avatar:</legend>
        <div class="avatar-grid">
          <label>
            <input type="radio" name="profile_photo" value="PROJECT_AKHIR/avataruser/1-modified.png" <?php echo (($_POST['profile_photo'] ?? '') === 'PROJECT_AKHIR/avataruser/1-modified.png') ? 'checked' : 'checked'; ?>>
            <span><img src="PROJECT_AKHIR/avataruser/1-modified.png" alt="Avatar 1"></span>
          </label>
          <label>
            <input type="radio" name="profile_photo" value="PROJECT_AKHIR/avataruser/2-modified.png" <?php echo (($_POST['profile_photo'] ?? '') === 'PROJECT_AKHIR/avataruser/2-modified.png') ? 'checked' : ''; ?>>
            <span><img src="PROJECT_AKHIR/avataruser/2-modified.png" alt="Avatar 2"></span>
          </label>
          <label>
            <input type="radio" name="profile_photo" value="PROJECT_AKHIR/avataruser/3-modified.png" <?php echo (($_POST['profile_photo'] ?? '') === 'PROJECT_AKHIR/avataruser/3-modified.png') ? 'checked' : ''; ?>>
            <span><img src="PROJECT_AKHIR/avataruser/3-modified.png" alt="Avatar 3"></span>
          </label>
          <label>
            <input type="radio" name="profile_photo" value="PROJECT_AKHIR/avataruser/4-modified.png" <?php echo (($_POST['profile_photo'] ?? '') === 'PROJECT_AKHIR/avataruser/4-modified.png') ? 'checked' : ''; ?>>
            <span><img src="PROJECT_AKHIR/avataruser/4-modified.png" alt="Avatar 4"></span>
          </label>
          <label>
            <input type="radio" name="profile_photo" value="PROJECT_AKHIR/avataruser/5-modified.png" <?php echo (($_POST['profile_photo'] ?? '') === 'PROJECT_AKHIR/avataruser/5-modified.png') ? 'checked' : ''; ?>>
            <span><img src="PROJECT_AKHIR/avataruser/5-modified.png" alt="Avatar 5"></span>
          </label>
          <label>
            <input type="radio" name="profile_photo" value="PROJECT_AKHIR/avataruser/6-modified.png" <?php echo (($_POST['profile_photo'] ?? '') === 'PROJECT_AKHIR/avataruser/6-modified.png') ? 'checked' : ''; ?>>
            <span><img src="PROJECT_AKHIR/avataruser/6-modified.png" alt="Avatar 6"></span>
          </label>
        </div>
      </fieldset>
      <button type="submit">DONE</button>
      <p>Sudah punya akun? <a href="login.php">LOGIN</a></p>
    </form>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
