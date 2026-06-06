<?php
include 'koneksi.php';

$keyword = trim($_GET['q'] ?? '');
$books = false;

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function search_rating($row) {
  return number_format((float) ($row['average_rating'] ?? 0), 1, ',', '');
}

if ($keyword !== '') {
  $likeKeyword = '%' . $keyword . '%';
  $stmt = mysqli_prepare($conn, "
    SELECT b.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.review_id) AS review_count
    FROM books b
    LEFT JOIN reviews r ON r.book_id = b.book_id
    WHERE b.title LIKE ? OR b.author LIKE ? OR b.category LIKE ?
    GROUP BY b.book_id
    ORDER BY
      CASE
        WHEN b.title LIKE ? THEN 1
        WHEN b.author LIKE ? THEN 2
        ELSE 3
      END,
      b.title ASC
  ");
  mysqli_stmt_bind_param($stmt, 'sssss', $likeKeyword, $likeKeyword, $likeKeyword, $likeKeyword, $likeKeyword);
  mysqli_stmt_execute($stmt);
  $books = mysqli_stmt_get_result($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Search - LitTerra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gravitas+One&family=Great+Vibes&family=Libre+Baskerville:wght@400;700&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main class="book-page">
    <?php if ($keyword !== '') { ?>
      <p class="search-result-text">Result for "<?php echo e($keyword); ?>"</p>
    <?php } ?>

    <section class="book-grid">
      <?php if ($books && mysqli_num_rows($books) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($books)) {
          $title = e($row['title'] ?? '');
          $author = e($row['author'] ?? '');
          $cover = e($row['cover_image'] ?? '');
        ?>
          <article class="book-card">
            <a class="book-card-link" href="detail.php?id=<?php echo (int) $row['book_id']; ?>">
              <img src="BUKU/<?php echo $cover; ?>" alt="<?php echo $title; ?>">
              <h3><?php echo $title; ?></h3>
              <p class="book-author"><?php echo $author; ?></p>
            </a>
            <p class="book-rating"><span>&#9733;</span> <?php echo search_rating($row); ?></p>
          </article>
        <?php } ?>
      <?php } else { ?>
        <div class="empty-grid">
          <p><?php echo $keyword === '' ? 'Ketik judul, author, atau kategori buku.' : 'Buku yang kamu cari belum ditemukan.'; ?></p>
        </div>
      <?php } ?>
    </section>
  </main>

  <footer>&copy;2026</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
