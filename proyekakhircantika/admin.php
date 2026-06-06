<?php
session_start();
include 'koneksi.php';

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function admin_rate($value) {
  return number_format((float) $value, 1, '.', '');
}

function active_admin_nav($current, $target) {
  return $current === $target ? ' is-active' : '';
}

function admin_redirect($url) {
  header('Location: ' . $url);
  exit;
}

function upload_book_cover($file, $currentCover = '') {
  if (!isset($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    return $currentCover;
  }
  if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
    return $currentCover;
  }
  $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if (!in_array($extension, $allowedExtensions, true)) {
    return $currentCover;
  }
  $baseName = strtolower(pathinfo($file['name'], PATHINFO_FILENAME));
  $baseName = preg_replace('/[^a-z0-9]+/', '-', $baseName);
  $baseName = trim($baseName, '-');
  if ($baseName === '') {
    $baseName = 'book-cover';
  }
  $fileName = $baseName . '-' . time() . '.' . $extension;
  $targetPath = __DIR__ . DIRECTORY_SEPARATOR . 'BUKU' . DIRECTORY_SEPARATOR . $fileName;
  if (move_uploaded_file($file['tmp_name'], $targetPath)) {
    return $fileName;
  }
  return $currentCover;
}

function include_admin_reviews($reviews, $compact) {
  if (!$reviews || mysqli_num_rows($reviews) === 0) {
    echo '<p class="admin-empty">Review tidak ditemukan.</p>';
    return;
  }
?>
  <div class="admin-review-table<?php echo $compact ? ' is-compact' : ''; ?>">
    <?php if (!$compact) { ?>
      <div class="admin-review-head">
        <span>review</span>
        <span>book / user</span>
        <span>rating</span>
        <span>date</span>
        <span>action</span>
      </div>
    <?php } ?>
    <?php while ($review = mysqli_fetch_assoc($reviews)) { 
      $preview = strlen($review['review_text']) > 80 ? substr($review['review_text'], 0, 80) . '...' : $review['review_text'];
      $date = date('M j', strtotime($review['created_at']));
    ?>
      <article class="admin-review-row">
        <div class="admin-review-preview">
          <span><?php echo e($preview); ?></span>
        </div>
        <div class="admin-review-info">
          <strong><?php echo e($review['title']); ?></strong>
          <small>by <?php echo e($review['username']); ?></small>
        </div>
        <div class="admin-review-stars">
          <?php echo str_repeat('★', (int) $review['rating']); ?>
        </div>
        <small><?php echo $date; ?></small>
        <div class="admin-actions">
          <a class="admin-edit" href="admin.php?page=reviews&action=edit_review&id=<?php echo (int) $review['review_id']; ?>">Edit</a>
          <a class="admin-delete" href="admin.php?page=reviews&action=delete_review&id=<?php echo (int) $review['review_id']; ?>">Delete</a>
        </div>
      </article>
    <?php } ?>
  </div>
<?php
}

function include_admin_users($users, $compact) {
  if (!$users || mysqli_num_rows($users) === 0) {
    echo '<p class="admin-empty">User tidak ditemukan.</p>';
    return;
  }
?>
  <div class="admin-user-table<?php echo $compact ? ' is-compact' : ''; ?>">
    <?php if (!$compact) { ?>
      <div class="admin-user-head"><span>user</span><span>action</span></div>
    <?php } ?>
    <?php while ($user = mysqli_fetch_assoc($users)) { 
      $avatar = $user['profile_photo'] ?: 'PROJECT_AKHIR/avataruser/1-modified.png';
    ?>
      <article class="admin-user-row">
        <div class="admin-user-info">
          <img src="<?php echo e($avatar); ?>" alt="">
          <span>
            <strong><?php echo e(strtoupper($user['username'])); ?></strong>
            <small><?php echo e($user['email']); ?></small>
          </span>
        </div>
        <?php if ($compact) { ?>
          <a class="admin-small-link" href="#">view</a>
        <?php } else { ?>
          <div class="admin-actions">
            <a class="admin-edit" href="admin.php?page=users&action=edit_user&id=<?php echo (int) $user['user_id']; ?>">Edit</a>
            <a class="admin-delete" href="admin.php?page=users&action=delete_user&id=<?php echo (int) $user['user_id']; ?>">Delete</a>
          </div>
        <?php } ?>
      </article>
    <?php } ?>
  </div>
<?php
}

function include_admin_books($books, $compact) {
  if (!$books || mysqli_num_rows($books) === 0) {
    echo '<p class="admin-empty">Buku tidak ditemukan.</p>';
    return;
  }
?>
  <div class="admin-book-table<?php echo $compact ? ' is-compact' : ''; ?>">
    <?php if (!$compact) { ?>
      <div class="admin-book-head"><span>book</span><span>action</span></div>
    <?php } ?>
    <?php while ($book = mysqli_fetch_assoc($books)) { ?>
      <article class="admin-book-row">
        <div class="admin-book-info">
          <img src="BUKU/<?php echo e($book['cover_image']); ?>" alt="">
          <span>
            <strong><?php echo e(strtoupper($book['title'])); ?></strong>
            <small><?php echo e($book['author']); ?></small>
          </span>
        </div>
        <?php if ($compact) { ?>
          <a class="admin-small-link" href="detail.php?id=<?php echo (int) $book['book_id']; ?>">view</a>
        <?php } else { ?>
          <div class="admin-actions">
            <a class="admin-edit" href="admin.php?page=books&action=edit&id=<?php echo (int) $book['book_id']; ?>">Edit</a>
            <a class="admin-delete" href="admin.php?page=books&action=delete&id=<?php echo (int) $book['book_id']; ?>">Delete</a>
          </div>
        <?php } ?>
      </article>
    <?php } ?>
  </div>
<?php
}

$allowedPages = ['dashboard', 'users', 'books', 'categories', 'reviews']; 
$page = $_GET['page'] ?? 'dashboard';
if (!in_array($page, $allowedPages, true)) {
  $page = 'dashboard';
}

$search = trim($_GET['q'] ?? '');
$likeSearch = '%' . $search . '%';

$adminName = $_SESSION['username'] ?? 'Cantika';
$adminPhoto = $_SESSION['profile_photo'] ?? 'PROJECT_AKHIR/admpfp.jpg';
$action = $_GET['action'] ?? '';
$message = '';

mysqli_query($conn, "
  CREATE TABLE IF NOT EXISTS categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  )
");
mysqli_query($conn, "INSERT IGNORE INTO categories (name) SELECT DISTINCT category FROM books WHERE category IS NOT NULL AND category <> ''");

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
  $formAction = $_POST['form_action'] ?? '';

  if ($formAction === 'save_book') {
    $bookId = (int) ($_POST['book_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $currentCover = trim($_POST['current_cover'] ?? '');
    $coverImage = upload_book_cover($_FILES['cover_image'] ?? null, $currentCover);

    if ($title !== '' && $author !== '' && $category !== '' && $coverImage !== '') {
      $stmt_cat = mysqli_prepare($conn, "INSERT IGNORE INTO categories (name) VALUES (?)");
      mysqli_stmt_bind_param($stmt_cat, 's', $category);
      mysqli_stmt_execute($stmt_cat);

      if ($bookId > 0) {
        $stmt = mysqli_prepare($conn, "
          UPDATE books
          SET title = ?, author = ?, description = ?, cover_image = ?, category = ?
          WHERE book_id = ?
        ");
        mysqli_stmt_bind_param($stmt, 'sssssi', $title, $author, $description, $coverImage, $category, $bookId);
        mysqli_stmt_execute($stmt);
      } else {
        $stmt = mysqli_prepare($conn, "
          INSERT INTO books (title, author, description, cover_image, category)
          VALUES (?, ?, ?, ?, ?)
        ");
        mysqli_stmt_bind_param($stmt, 'sssss', $title, $author, $description, $coverImage, $category);
        mysqli_stmt_execute($stmt);
      }

      admin_redirect('admin.php?page=books');
    }

    $message = 'Judul, author, kategori, dan sampul wajib diisi.';
    $page = 'books';
    $action = $bookId > 0 ? 'edit' : 'add';
  }

  if ($formAction === 'delete_book') {
    $bookId = (int) ($_POST['book_id'] ?? 0);
    if ($bookId > 0) {
      $stmt = mysqli_prepare($conn, "DELETE FROM reviews WHERE book_id = ?");
      mysqli_stmt_bind_param($stmt, 'i', $bookId);
      mysqli_stmt_execute($stmt);

      $stmt = mysqli_prepare($conn, "DELETE FROM books WHERE book_id = ?");
      mysqli_stmt_bind_param($stmt, 'i', $bookId);
      mysqli_stmt_execute($stmt);
    }

    admin_redirect('admin.php?page=books');
  }

  if ($formAction === 'add_category') {
    $categoryName = trim($_POST['category_name'] ?? '');
    if ($categoryName !== '') {
      $stmt = mysqli_prepare($conn, "INSERT IGNORE INTO categories (name) VALUES (?)");
      mysqli_stmt_bind_param($stmt, 's', $categoryName);
      mysqli_stmt_execute($stmt);
      admin_redirect('admin.php?page=categories');
    }

    $message = 'Nama kategori wajib diisi.';
    $page = 'categories';
    $action = 'add';
  }

  if ($formAction === 'delete_category') {
    $categoryName = trim($_POST['category_name'] ?? '');
    if ($categoryName !== '') {
      $stmt = mysqli_prepare($conn, "UPDATE books SET category = 'Uncategorized' WHERE category = ?");
      mysqli_stmt_bind_param($stmt, 's', $categoryName);
      mysqli_stmt_execute($stmt);
      
      $stmt = mysqli_prepare($conn, "DELETE FROM categories WHERE name = ?");
      mysqli_stmt_bind_param($stmt, 's', $categoryName);
      mysqli_stmt_execute($stmt);
    }
    admin_redirect('admin.php?page=categories');
  }
}

$avgRateResult = mysqli_query($conn, "SELECT COALESCE(AVG(rating), 0) AS average_rate FROM reviews");
$averageRate = mysqli_fetch_assoc($avgRateResult)['average_rate'] ?? 0;

$usersResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role = 'user'");
$totalUsers = mysqli_fetch_assoc($usersResult)['total'] ?? 0;

$reviewsResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM reviews");
$totalReviews = mysqli_fetch_assoc($reviewsResult)['total'] ?? 0;

$pageTitles = [
  'dashboard' => 'DASHBOARD',
  'users' => 'USERS',
  'books' => 'BOOKS',
  'categories' => 'CATEGORIES',
  'reviews' => 'REVIEWS',
];

$editingBook = null;
if ($page === 'books' && $action === 'edit') {
  $bookId = (int) ($_GET['id'] ?? $_POST['book_id'] ?? 0);
  if ($bookId > 0) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM books WHERE book_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $bookId);
    mysqli_stmt_execute($stmt);
    $editingBook = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  }
}

$deletingBook = null;
if ($page === 'books' && $action === 'delete') {
  $bookId = (int) ($_GET['id'] ?? 0);
  if ($bookId > 0) {
    $stmt = mysqli_prepare($conn, "SELECT book_id, title, author, cover_image FROM books WHERE book_id = ? LIMIT 1");
    mysqli_stmt_bind_param($stmt, 'i', $bookId);
    mysqli_stmt_execute($stmt);
    $deletingBook = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  }
}

$categoryOptions = mysqli_query($conn, "SELECT name FROM categories ORDER BY name ASC");

// Removed user reviews panel - not needed
// $selectedReviewUser = null;
// $selectedUserReviews = false;
// if ($page === 'users' && isset($_GET['review_user'])) {
//   $selectedReviewUser = (int) $_GET['review_user'];
//   $stmt = mysqli_prepare($conn, "
//     SELECT r.rating, r.review_text, r.created_at, b.title
//     FROM reviews r
//     LEFT JOIN books b ON b.book_id = r.book_id
//     WHERE r.user_id = ?
//     ORDER BY r.created_at DESC
//   ");
//   mysqli_stmt_bind_param($stmt, 'i', $selectedReviewUser);
//   mysqli_stmt_execute($stmt);
//   $selectedUserReviews = mysqli_stmt_get_result($stmt);
// }


if ($page === 'users') {
  if ($search !== '') {
    $stmt = mysqli_prepare($conn, "
      SELECT user_id, username, email, profile_photo
      FROM users
      WHERE role = 'user' AND (username LIKE ? OR email LIKE ?)
      ORDER BY username ASC
    ");
    mysqli_stmt_bind_param($stmt, 'ss', $likeSearch, $likeSearch);
    mysqli_stmt_execute($stmt);
    $adminUsers = mysqli_stmt_get_result($stmt);
  } else {
    $adminUsers = mysqli_query($conn, "
      SELECT user_id, username, email, profile_photo
      FROM users
      WHERE role = 'user'
      ORDER BY username ASC
    ");
  }
  
  // User edit form
  if ($action === 'edit_user' && isset($_GET['id'])) {
    $userId = (int) $_GET['id'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action']) && $_POST['form_action'] === 'save_user') {
      $newUsername = trim($_POST['username'] ?? '');
      $newProfile = trim($_POST['profile_photo'] ?? '');
      if ($newUsername !== '') {
        $stmt = mysqli_prepare($conn, "UPDATE users SET username = ?, profile_photo = ? WHERE user_id = ? AND role = 'user'");
        mysqli_stmt_bind_param($stmt, 'ssi', $newUsername, $newProfile, $userId);
        mysqli_stmt_execute($stmt);
        $message = 'User berhasil diupdate.';
        admin_redirect('admin.php?page=users');
      }
      $message = 'Username wajib diisi.';
    }
    
    $stmt = mysqli_prepare($conn, "SELECT username, profile_photo, email FROM users WHERE user_id = ? AND role = 'user'");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $editingUser = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
  }
  
  // User delete confirm
  if ($action === 'delete_user' && isset($_GET['id'])) {
    $userId = (int) $_GET['id'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action']) && $_POST['form_action'] === 'delete_user_confirm') {
      $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE user_id = ? AND role = 'user'");
      mysqli_stmt_bind_param($stmt, 'i', $userId);
      mysqli_stmt_execute($stmt);
      $message = 'User berhasil dihapus.';
      admin_redirect('admin.php?page=users');
    }
    
    $stmt = mysqli_prepare($conn, "SELECT username FROM users WHERE user_id = ? AND role = 'user'");
    mysqli_stmt_bind_param($stmt, 'i', $userId);
    mysqli_stmt_execute($stmt);
    $deletingUser = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?: null;
  }
}

if ($page === 'books' || $page === 'dashboard') {
  if ($search !== '') {
    $stmt = mysqli_prepare($conn, "
      SELECT b.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.review_id) AS review_count
      FROM books b
      LEFT JOIN reviews r ON r.book_id = b.book_id
      WHERE b.title LIKE ? OR b.author LIKE ? OR b.category LIKE ?
      GROUP BY b.book_id
      ORDER BY b.title ASC
    ");
    mysqli_stmt_bind_param($stmt, 'sss', $likeSearch, $likeSearch, $likeSearch);
    mysqli_stmt_execute($stmt);
    $adminBooks = mysqli_stmt_get_result($stmt);
  } else {
    $adminBooks = mysqli_query($conn, "
      SELECT b.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.review_id) AS review_count
      FROM books b
      LEFT JOIN reviews r ON r.book_id = b.book_id
      GROUP BY b.book_id
      ORDER BY b.title ASC
    ");
  }
}

if ($page === 'categories') {
  if ($search !== '') {
    $stmt = mysqli_prepare($conn, "
      SELECT c.name AS category, COUNT(b.book_id) AS total
      FROM categories c
      LEFT JOIN books b ON b.category = c.name
      WHERE c.name LIKE ?
      GROUP BY c.category_id, c.name
      ORDER BY c.name ASC
    ");
    mysqli_stmt_bind_param($stmt, 's', $likeSearch);
    mysqli_stmt_execute($stmt);
    $adminCategories = mysqli_stmt_get_result($stmt);
  } else {
    $adminCategories = mysqli_query($conn, "
      SELECT c.name AS category, COUNT(b.book_id) AS total
      FROM categories c
      LEFT JOIN books b ON b.category = c.name
      GROUP BY c.category_id, c.name
      ORDER BY c.name ASC
    ");
  }
}

// Manage Reviews page
if ($page === 'reviews') {
  $adminReviews = false;
  if ($search !== '') {
    $stmt = mysqli_prepare($conn, "
      SELECT r.review_id, r.user_id, r.book_id, r.rating, r.review_text, r.created_at, u.username, b.title
      FROM reviews r
      LEFT JOIN users u ON u.user_id = r.user_id
      LEFT JOIN books b ON b.book_id = r.book_id
      WHERE r.review_text LIKE ? OR u.username LIKE ? OR b.title LIKE ?
      ORDER BY r.created_at DESC
    ");
    mysqli_stmt_bind_param($stmt, 'sss', $likeSearch, $likeSearch, $likeSearch);
    mysqli_stmt_execute($stmt);
    $adminReviews = mysqli_stmt_get_result($stmt);
  } else {
    $adminReviews = mysqli_query($conn, "
      SELECT r.review_id, r.user_id, r.book_id, r.rating, r.review_text, r.created_at, u.username, b.title
      FROM reviews r
      LEFT JOIN users u ON u.user_id = r.user_id
      LEFT JOIN books b ON b.book_id = r.book_id
      ORDER BY r.created_at DESC
    ");
  }
  
  // Edit review
  $editingReview = null;
  if ($action === 'edit_review' && isset($_GET['id'])) {
    $reviewId = (int) $_GET['id'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action']) && $_POST['form_action'] === 'save_review') {
      $newRating = (int) ($_POST['rating'] ?? 0);
      $newText = trim($_POST['review_text'] ?? '');
      if ($newRating >= 1 && $newRating <= 5 && $newText !== '') {
        $stmt = mysqli_prepare($conn, "UPDATE reviews SET rating = ?, review_text = ? WHERE review_id = ?");
        mysqli_stmt_bind_param($stmt, 'isi', $newRating, $newText, $reviewId);
        mysqli_stmt_execute($stmt);
        $message = 'Review berhasil diupdate.';
        admin_redirect('admin.php?page=reviews');
      }
      $message = 'Rating (1-5) dan text wajib.';
    }
    
    $stmt = mysqli_prepare($conn, "SELECT * FROM reviews WHERE review_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $reviewId);
    mysqli_stmt_execute($stmt);
    $editingReview = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  }
  
  // Delete review
  if ($action === 'delete_review' && isset($_GET['id'])) {
    $reviewId = (int) $_GET['id'];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_action']) && $_POST['form_action'] === 'delete_review_confirm') {
      $stmt = mysqli_prepare($conn, "DELETE FROM reviews WHERE review_id = ?");
      mysqli_stmt_bind_param($stmt, 'i', $reviewId);
      mysqli_stmt_execute($stmt);
      $message = 'Review berhasil dihapus.';
      admin_redirect('admin.php?page=reviews');
    }
    
    $stmt = mysqli_prepare($conn, "SELECT r.review_text, u.username, b.title FROM reviews r LEFT JOIN users u ON u.user_id = r.user_id LEFT JOIN books b ON b.book_id = r.book_id WHERE r.review_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $reviewId);
    mysqli_stmt_execute($stmt);
    $deletingReview = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - LitTerra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Gravitas+One&family=Libre+Baskerville:wght@400;700&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="admin.css">
 </head>
<body class="admin-body" data-admin-page>
  <aside class="admin-sidebar">
    <div class="admin-side-title">
      <?php if ($page === 'dashboard') { ?>
        DASHBOARD
      <?php } else { ?>
        <?php echo e($pageTitles[$page]); ?>
      <?php } ?>
    </div>
    <nav class="admin-nav">
      <a class="<?php echo active_admin_nav($page, 'dashboard'); ?>" href="admin.php?page=dashboard">DASHBOARD</a>
      <a class="<?php echo active_admin_nav($page, 'users'); ?>" href="admin.php?page=users">MANAGE USER</a>
      <a class="<?php echo active_admin_nav($page, 'books'); ?>" href="admin.php?page=books">MANAGE BOOK</a>
      <a class="<?php echo active_admin_nav($page, 'categories'); ?>" href="admin.php?page=categories">CATEGORIES</a>
      <a class="<?php echo active_admin_nav($page, 'reviews'); ?>" href="admin.php?page=reviews">MANAGE REVIEWS</a>
    </nav>
  </aside>

  <main class="admin-shell">
    <header class="admin-topbar">
      <form class="admin-search" action="admin.php" method="get" role="search">
        <input type="hidden" name="page" value="<?php echo e($page); ?>">
        <input type="search" name="q" value="<?php echo e($search); ?>" placeholder="Search book" aria-label="Search admin data">
      </form>
      <a class="admin-profile" href="index.php">
        <img src="<?php echo e($adminPhoto); ?>" alt="">
        <span><?php echo e($adminName); ?><small>Admin</small></span>
      </a>
    </header>

    <section class="admin-content">
      <?php if ($message !== '') { ?>
        <p class="admin-message"><?php echo e($message); ?></p>
      <?php } ?>

      <?php if ($page === 'dashboard') { ?>
        <div class="admin-stats">
          <article><strong><?php echo e(admin_rate($averageRate)); ?></strong><span>average rate</span></article>
          <article><strong><?php echo (int) $totalUsers; ?></strong><span>users</span></article>
          <article><strong><?php echo (int) $totalReviews; ?></strong><span>book review</span></article>
        </div>

        <?php if ($search !== '') { ?>
          <h1 class="admin-heading">SEARCH RESULT</h1>
          <?php include_admin_books($adminBooks ?? false, true); ?>
        <?php } ?>
      <?php } ?>

      <?php if ($page === 'users') { ?>
        <h1 class="admin-heading">MANAGE USERS</h1>
        <?php if ($action === 'edit_user' && $editingUser) { ?>
          <form class="admin-form" method="post">
            <input type="hidden" name="form_action" value="save_user">
            <label>Username
              <input type="text" name="username" value="<?php echo e($editingUser['username']); ?>" required>
            </label>
            <label>Email (read-only)
              <input type="email" value="<?php echo e($editingUser['email']); ?>" readonly>
            </label>
            <label>Profile Photo
              <select name="profile_photo">
                <option value="">Default</option>
                <option value="PROJECT_AKHIR/avataruser/1-modified.png" <?php echo ($editingUser['profile_photo'] === 'PROJECT_AKHIR/avataruser/1-modified.png') ? 'selected' : ''; ?>>Avatar 1</option>
                <option value="PROJECT_AKHIR/avataruser/2-modified.png" <?php echo ($editingUser['profile_photo'] === 'PROJECT_AKHIR/avataruser/2-modified.png') ? 'selected' : ''; ?>>Avatar 2</option>
                <option value="PROJECT_AKHIR/avataruser/3-modified.png" <?php echo ($editingUser['profile_photo'] === 'PROJECT_AKHIR/avataruser/3-modified.png') ? 'selected' : ''; ?>>Avatar 3</option>
                <option value="PROJECT_AKHIR/avataruser/4-modified.png" <?php echo ($editingUser['profile_photo'] === 'PROJECT_AKHIR/avataruser/4-modified.png') ? 'selected' : ''; ?>>Avatar 4</option>
                <option value="PROJECT_AKHIR/avataruser/5-modified.png" <?php echo ($editingUser['profile_photo'] === 'PROJECT_AKHIR/avataruser/5-modified.png') ? 'selected' : ''; ?>>Avatar 5</option>
                <option value="PROJECT_AKHIR/avataruser/6-modified.png" <?php echo ($editingUser['profile_photo'] === 'PROJECT_AKHIR/avataruser/6-modified.png') ? 'selected' : ''; ?>>Avatar 6</option>
              </select>
            </label>
            <div class="admin-form-actions">
              <button type="submit">SAVE USER</button>
              <a href="admin.php?page=users">Cancel</a>
            </div>
          </form>
        <?php } elseif ($action === 'delete_user' && $deletingUser) { ?>
          <form class="admin-confirm" method="post">
            <input type="hidden" name="form_action" value="delete_user_confirm">
            <h2>Delete user "<?php echo e($deletingUser['username']); ?>"?</h2>
            <p>Semua review user akan terhapus juga.</p>
            <div class="admin-form-actions">
              <button type="submit" class="admin-delete">DELETE USER</button>
              <a href="admin.php?page=users">Cancel</a>
            </div>
          </form>
        <?php } else { ?>
          <?php include_admin_users($adminUsers, false); ?>
        <?php } ?>
      <?php } ?>


      <?php if ($page === 'books') { ?>
        <div class="admin-title-row">
          <h1 class="admin-heading">MANAGE BOOK</h1>
          <a class="admin-add-link" href="admin.php?page=books&action=add"><span>+</span> add new books</a>
        </div>

        <?php if ($action === 'add' || ($action === 'edit' && $editingBook)) { ?>
          <?php
            $bookForm = $editingBook ?: [
              'book_id' => 0,
              'title' => '',
              'author' => '',
              'description' => '',
              'cover_image' => '',
              'category' => '',
            ];
          ?>
          <form class="admin-form" method="post" enctype="multipart/form-data">
            <input type="hidden" name="form_action" value="save_book">
            <input type="hidden" name="book_id" value="<?php echo (int) $bookForm['book_id']; ?>">
            <input type="hidden" name="current_cover" value="<?php echo e($bookForm['cover_image']); ?>">

            <label>Book Cover
              <input type="file" name="cover_image" accept="image/*" <?php echo (int) $bookForm['book_id'] === 0 ? 'required' : ''; ?>>
            </label>

            <?php if (!empty($bookForm['cover_image'])) { ?>
              <img class="admin-cover-preview" src="BUKU/<?php echo e($bookForm['cover_image']); ?>" alt="">
            <?php } ?>

            <label>Title
              <input type="text" name="title" value="<?php echo e($bookForm['title']); ?>" required>
            </label>
            <label>Author
              <input type="text" name="author" value="<?php echo e($bookForm['author']); ?>" required>
            </label>
            <label>Category
              <select name="category" required>
                <option value="">Choose category</option>
                <?php if ($categoryOptions) { ?>
                  <?php while ($category = mysqli_fetch_assoc($categoryOptions)) { ?>
                    <option value="<?php echo e($category['name']); ?>" <?php echo $bookForm['category'] === $category['name'] ? 'selected' : ''; ?>>
                      <?php echo e($category['name']); ?>
                    </option>
                  <?php } ?>
                <?php } ?>
              </select>
            </label>
            <label>Description
              <textarea name="description" rows="6" required><?php echo e($bookForm['description']); ?></textarea>
            </label>

            <div class="admin-form-actions">
              <button type="submit"><?php echo (int) $bookForm['book_id'] > 0 ? 'SAVE' : 'ADD BOOK'; ?></button>
              <a href="admin.php?page=books">Cancel</a>
            </div>
          </form>
        <?php } elseif ($action === 'delete' && $deletingBook) { ?>
          <form class="admin-confirm" method="post">
            <input type="hidden" name="form_action" value="delete_book">
            <input type="hidden" name="book_id" value="<?php echo (int) $deletingBook['book_id']; ?>">
            <img src="BUKU/<?php echo e($deletingBook['cover_image']); ?>" alt="">
            <h2>Delete "<?php echo e($deletingBook['title']); ?>"?</h2>
            <p>Review untuk buku ini juga akan terhapus.</p>
            <div class="admin-form-actions">
              <button type="submit">DELETE</button>
              <a href="admin.php?page=books">Cancel</a>
            </div>
          </form>
        <?php } else { ?>
          <?php include_admin_books($adminBooks ?? false, false); ?>
        <?php } ?>
      <?php } ?>

      <?php if ($page === 'reviews') { ?>
        <h1 class="admin-heading">MANAGE REVIEWS</h1>
        
        <?php if ($action === 'edit_review' && $editingReview) { ?>
          <form class="admin-form" method="post">
            <input type="hidden" name="form_action" value="save_review">
            <label>Rating (1-5)
              <select name="rating" required>
                <?php for ($i=1; $i<=5; $i++) { ?>
                  <option value="<?php echo $i; ?>" <?php echo $editingReview['rating'] == $i ? 'selected' : ''; ?>><?php echo $i; ?> ★</option>
                <?php } ?>
              </select>
            </label>
            <label>Review Text
              <textarea name="review_text" required><?php echo e($editingReview['review_text']); ?></textarea>
            </label>
            <div class="admin-form-actions">
              <button type="submit">SAVE REVIEW</button>
              <a href="admin.php?page=reviews">Cancel</a>
            </div>
          </form>
        <?php } elseif ($action === 'delete_review' && $deletingReview) { ?>
          <form class="admin-confirm" method="post">
            <input type="hidden" name="form_action" value="delete_review_confirm">
            <h2>Delete Review</h2>
            <p><strong>Book:</strong> <?php echo e($deletingReview['title']); ?><br>
               <strong>By:</strong> <?php echo e($deletingReview['username']); ?></p>
            <div class="admin-form-actions">
              <button type="submit" class="admin-delete">DELETE REVIEW</button>
              <a href="admin.php?page=reviews">Cancel</a>
            </div>
          </form>
        <?php } else { ?>
          <?php include_admin_reviews($adminReviews, false); ?>
        <?php } ?>
      <?php } ?>

      <?php if ($page === 'categories') { ?>
        <div class="admin-title-row">
          <h1 class="admin-heading">MANAGE CATEGORIES</h1>
          <a class="admin-add-link" href="admin.php?page=categories&action=add"><span>+</span> add new category</a>
        </div>

        <?php if ($action === 'add') { ?>
          <form class="admin-form is-small" method="post">
            <input type="hidden" name="form_action" value="add_category">
            <label>Category Name
              <input type="text" name="category_name" placeholder="Example: Romance" required>
            </label>
            <div class="admin-form-actions">
              <button type="submit">ADD CATEGORY</button>
              <a href="admin.php?page=categories">Cancel</a>
            </div>
          </form>
        <?php } elseif ($action === 'delete') { 
          $deleteCategoryName = $_GET['name'] ?? '';
          if ($deleteCategoryName) {
        ?>
          <form class="admin-confirm" method="post">
            <input type="hidden" name="form_action" value="delete_category">
            <input type="hidden" name="category_name" value="<?php echo e($deleteCategoryName); ?>">
            <h2>Delete Category "<?php echo e($deleteCategoryName); ?>"?</h2>
            <p>Buku dengan kategori ini akan diubah menjadi "Uncategorized".</p>
            <div class="admin-form-actions">
              <button type="submit">DELETE</button>
              <a href="admin.php?page=categories">Cancel</a>
            </div>
          </form>
        <?php 
          }  
        } else { 
?><div class="admin-category-grid">
  <?php if ($adminCategories && mysqli_num_rows($adminCategories) > 0) { ?>
    <?php while ($category = mysqli_fetch_assoc($adminCategories)) { ?>
      <div class="admin-category-card-wrapper">
        
        <a class="admin-category-card" href="category.php?category=<?php echo urlencode($category['category']); ?>">
          <?php echo e(strtoupper($category['category'] === 'Nonfiksi' ? "NON-\nFIKSI" : $category['category'])); ?>
        </a>

        <div class="admin-category-actions" style="position: absolute; top: 8px; right: 8px; display: flex; gap: 6px;">
          <a href="admin.php?page=categories&action=delete&name=<?php echo urlencode($category['category']); ?>" 
             style="background: rgba(220,53,69,0.9); color: white; width: 28px; height: 28px; display: flex; align-items: center; justify-content: center; border-radius: 6px; text-decoration: none; font-size: 14px; font-weight: bold; backdrop-filter: blur(2px);"
             onmouseover="this.style.background='#dc3545'" 
             onmouseout="this.style.background='rgba(220,53,69,0.9)'">
             ✕
          </a>
        </div>

      </div>
    <?php } ?>
  <?php } else { ?>
    <p class="admin-empty">Kategori tidak ditemukan.</p>
  <?php } ?>
</div>
          <p class="admin-empty" style="margin-top: 2rem; font-size: 0.85rem; text-align: center;">
            ⚠️WARNING! Deleting a category will change all books in that category to "Uncategorized". Proceed with caution.
          </p>
        <?php } ?>
      <?php } ?>
    </section>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
