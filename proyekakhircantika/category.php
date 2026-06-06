<?php
include 'koneksi.php';

$allowedCategories = [];
$categoryResult = mysqli_query($conn, "SELECT name FROM categories ORDER BY name ASC");
if ($categoryResult) {
  while ($categoryRow = mysqli_fetch_assoc($categoryResult)) {
    $allowedCategories[] = $categoryRow['name'];
  }
}

if (count($allowedCategories) === 0) {
  $allowedCategories = ['Fiksi', 'Nonfiksi', 'Manga'];
}
$category = $_GET['category'] ?? 'Fiksi';

if (!in_array($category, $allowedCategories, true)) {
  $category = 'Fiksi';
}

$showAll = isset($_GET['show']) && $_GET['show'] === 'all';
$limit = $showAll ? '' : ' LIMIT 4';

$stmt = mysqli_prepare($conn, "
  SELECT b.*, COALESCE(AVG(r.rating), 0) AS average_rating
  FROM books b
  LEFT JOIN reviews r ON r.book_id = b.book_id
  WHERE b.category = ?
  GROUP BY b.book_id
  ORDER BY b.title ASC
" . $limit);
mysqli_stmt_bind_param($stmt, 's', $category);
mysqli_stmt_execute($stmt);
$books = mysqli_stmt_get_result($stmt);

$countStmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM books WHERE category = ?");
mysqli_stmt_bind_param($countStmt, 's', $category);
mysqli_stmt_execute($countStmt);
$totalBooks = mysqli_fetch_assoc(mysqli_stmt_get_result($countStmt))['total'] ?? 0;

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function category_rating($row) {
  return number_format((float) ($row['average_rating'] ?? 0), 1, ',', '');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($category); ?> - LitTerra</title>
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
            <p class="book-rating"><span>&#9733;</span> <?php echo category_rating($row); ?></p>
          </article>
        <?php } ?>
      <?php } else { ?>
        <div class="empty-grid">
          <p>Belum ada buku untuk kategori ini.</p>
        </div>
      <?php } ?>
    </section>

    <?php if (!$showAll && $totalBooks > 4) { ?>
      <a class="more-button" href="category.php?category=<?php echo urlencode($category); ?>&show=all">More ⮟</a>
    <?php } ?>
  </main>

  <footer>&copy;2026</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
