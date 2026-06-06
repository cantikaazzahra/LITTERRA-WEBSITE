<?php
session_start();
include 'koneksi.php';

$bookId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isLoggedIn = isset($_SESSION['user_id']);
$error = '';

if ($bookId <= 0) {
  die('Book not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!$isLoggedIn) {
    $error = 'Kamu harus login dulu untuk memberikan review dan rating.';
  } else {
    $rating = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;
    $reviewText = trim($_POST['review_text'] ?? '');

    if ($rating < 1 || $rating > 5 || $reviewText === '') {
      $error = 'Rating dan review wajib diisi.';
    } else {
      $stmt = mysqli_prepare($conn, "INSERT INTO reviews (user_id, book_id, rating, review_text) VALUES (?, ?, ?, ?)");
      mysqli_stmt_bind_param($stmt, 'iiis', $_SESSION['user_id'], $bookId, $rating, $reviewText);
      mysqli_stmt_execute($stmt);
      header('Location: detail.php?id=' . $bookId);
      exit;
    }
  }
}

$stmt = mysqli_prepare($conn, "
  SELECT b.*,
    COALESCE(AVG(r.rating), 0) AS average_rating,
    COUNT(r.review_id) AS review_count
  FROM books b
  LEFT JOIN reviews r ON r.book_id = b.book_id
  WHERE b.book_id = ?
  GROUP BY b.book_id
");
mysqli_stmt_bind_param($stmt, 'i', $bookId);
mysqli_stmt_execute($stmt);
$book = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$book) {
  die('Book not found.');
}

$reviewStmt = mysqli_prepare($conn, "
  SELECT r.rating, r.review_text, r.created_at, u.username, u.profile_photo
  FROM reviews r
  LEFT JOIN users u ON u.user_id = r.user_id
  WHERE r.book_id = ?
  ORDER BY r.created_at DESC
");
mysqli_stmt_bind_param($reviewStmt, 'i', $bookId);
mysqli_stmt_execute($reviewStmt);
$reviews = mysqli_stmt_get_result($reviewStmt);

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function rating_text($value) {
  return number_format((float) $value, 1, ',', '');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($book['title']); ?> - LitTerra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gravitas+One&family=Great+Vibes&family=Libre+Baskerville:wght@400;700&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css?v=2">
</head>
<body>
  <?php include 'header.php'; ?>

  <main class="detail-page">
    <?php if ($error !== '') { ?>
      <script>alert('<?php echo e($error); ?>');</script>
    <?php } ?>

    <section class="book-detail">
      <img class="detail-cover" src="BUKU/<?php echo e($book['cover_image']); ?>" alt="<?php echo e($book['title']); ?>">
      <div class="detail-info">
        <h1><?php echo e($book['title']); ?> <span class="bookmark-icon"></span></h1>
        <p class="detail-author">by <?php echo e($book['author']); ?></p>
        <div class="detail-rating">
          <span class="stars" style="--rating: <?php echo (float) $book['average_rating']; ?>;"></span>
          <strong><?php echo rating_text($book['average_rating']); ?></strong>
          <small><?php echo (int) $book['review_count']; ?> review</small>
        </div>
        <p class="detail-description"><?php echo nl2br(e($book['description'] ?? '')); ?></p>
        <?php if (!empty($book['category'])) { ?>
          <p class="detail-tags"><span>#<?php echo e($book['category']); ?></span></p>
        <?php } ?>
      </div>
    </section>

    <button class="add-review-button" type="button" data-open-review data-login="<?php echo $isLoggedIn ? '1' : '0'; ?>">
      <span>+</span> Add yours
    </button>

    <section class="review-compose" id="reviewCompose" hidden>
      <div class="compose-book">
        <img src="BUKU/<?php echo e($book['cover_image']); ?>" alt="">
        <div>
          <h2><?php echo e($book['title']); ?></h2>
          <p>by <?php echo e($book['author']); ?></p>
        </div>
      </div>

      <form method="post" class="review-compose-form">
        <fieldset class="rating-input">
          <legend>Your rating:</legend>
          <label><input type="radio" name="rating" value="1" required><span>&#9734;</span></label>
          <label><input type="radio" name="rating" value="2"><span>&#9734;</span></label>
          <label><input type="radio" name="rating" value="3"><span>&#9734;</span></label>
          <label><input type="radio" name="rating" value="4"><span>&#9734;</span></label>
          <label><input type="radio" name="rating" value="5"><span>&#9734;</span></label>
        </fieldset>
        <label class="review-textarea-label">What do you think?
          <textarea name="review_text" placeholder="Enter your review" required></textarea>
        </label>
        <button type="submit">SEND</button>
      </form>
    </section>

    <section class="review-list">
      <?php if ($reviews && mysqli_num_rows($reviews) > 0) { ?>
        <?php while ($review = mysqli_fetch_assoc($reviews)) { ?>
          <article class="review-card">
            <?php if (!empty($review['profile_photo'])) { ?>
              <img class="review-avatar" src="<?php echo e($review['profile_photo']); ?>" alt="<?php echo e($review['username'] ?? 'Reader'); ?>">
            <?php } else { ?>
              <span class="review-avatar" aria-hidden="true"></span>
            <?php } ?>
            <div>
              <h3><?php echo e($review['username'] ?? 'Reader'); ?></h3>
              <p class="review-stars"><?php echo str_repeat('★', (int) $review['rating']); ?><span><?php echo str_repeat('★', 5 - (int) $review['rating']); ?></span></p>
              <p><?php echo e($review['review_text']); ?></p>
            </div>
          </article>
        <?php } ?>
      <?php } else { ?>
        <p class="no-reviews">Belum ada rating dan review. Jadilah yang pertama.</p>
      <?php } ?>
    </section>
  </main>

  <footer>&copy;2026</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
