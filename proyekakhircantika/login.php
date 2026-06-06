<?php
session_start();
include 'koneksi.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = mysqli_prepare($conn, "SELECT user_id, username, email, password, profile_photo, role FROM users WHERE email = ? LIMIT 1");
  mysqli_stmt_bind_param($stmt, 's', $email);
  mysqli_stmt_execute($stmt);
  $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

  $passwordMatches = false;
  if ($user) {
    $passwordMatches = password_verify($password, $user['password']) || $password === $user['password'];
  }

  if ($user && $passwordMatches) {
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['profile_photo'] = $user['profile_photo'];
    $_SESSION['role'] = $user['role'] ?? 'user';
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin.php' : 'index.php'));
    exit;
  }

  $error = 'Email atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Log In - LitTerra</title>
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
  <main class="auth-wrap">
    <form class="auth-card" method="post">
      <h1>Log in to LitTerra</h1>
      <?php if ($error !== '') { ?>
        <p class="form-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
      <?php } ?>
      <label>Email
        <input
        type="email" 
        name="email" 
        placeholder="email@gmail.com"
        list="emailList"
        autocomplete="email"
        required>
      </label>
      <datalist id="emailList">
  <?php
  $queryEmail = mysqli_query($conn, "SELECT email FROM users");

  while($dataEmail = mysqli_fetch_assoc($queryEmail)){
      echo "<option value='".$dataEmail['email']."'>";
  }
  ?>
</datalist>
      <label>Password
        <input 
  type="password" 
  name="password" 
  placeholder="Enter password"
  autocomplete="current-password"
  required
>
      </label>
      <button type="submit">LOG IN</button>
      <p>Don't have account? <a href="register.php">REGISTER</a></p>
    </form>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
