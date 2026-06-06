<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
include 'koneksi.php';

$profilePhoto = $_SESSION['profile_photo'] ?? '';
$isLoggedIn = isset($_SESSION['user_id']);
?>
<header class="site-header" id="top">
  <a class="brand" href="index.php">LitTerra</a>
  <nav class="nav-links">
    <a href="index.php#discover">Discover</a>
    <a href="library.php">Library</a>
    <a href="browse.php">Browse</a>
    <a href="index.php#about">About &amp; Connect</a>
  </nav>
  <form class="search-form" action="search.php" method="get" role="search">
    <input type="search" name="q" placeholder="Search book" aria-label="Search book" required>
  </form>
  <a class="profile-link" href="<?php echo $isLoggedIn ? 'logout.php' : 'login.php'; ?>" aria-label="Account" <?php echo $isLoggedIn ? 'data-logout-link' : ''; ?>>
    <span class="profile-icon <?php echo $isLoggedIn ? 'is-logged-in' : ''; ?>" data-profile-icon>
      <?php if ($isLoggedIn && $profilePhoto !== '') { ?>
        <img src="<?php echo htmlspecialchars($profilePhoto, ENT_QUOTES, 'UTF-8'); ?>" alt="">
      <?php } ?>
    </span>
  </a>
</header>
