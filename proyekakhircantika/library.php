<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Library - LitTerra</title>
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
    <?php
      include 'koneksi.php';

      $showAll = isset($_GET['show']) && $_GET['show'] === 'all';
      $limit = $showAll ? '' : ' LIMIT 4';
      $query = mysqli_query($conn, "
        SELECT b.*, COALESCE(AVG(r.rating), 0) AS average_rating
        FROM books b
        LEFT JOIN reviews r ON r.book_id = b.book_id
        GROUP BY b.book_id
        ORDER BY b.title ASC
      " . $limit);
      $totalResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM books");
      $totalBooks = mysqli_fetch_assoc($totalResult)['total'] ?? 0;

      function book_rating($row) {
        foreach (['average_rating', 'rating', 'avg_rating', 'stars'] as $column) {
          if (isset($row[$column]) && $row[$column] !== '') {
            return number_format((float) $row[$column], 1, ',', '');
          }
        }

        return '';
      }
    ?>

    <section class="book-grid">
      <?php if ($query && mysqli_num_rows($query) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($query)) {
          $title = htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8');
          $author = htmlspecialchars($row['author'] ?? '', ENT_QUOTES, 'UTF-8');
          $cover = htmlspecialchars($row['cover_image'] ?? '', ENT_QUOTES, 'UTF-8');
          $rating = book_rating($row);
        ?>
          <article class="book-card">
            <a class="book-card-link" href="detail.php?id=<?php echo (int) $row['book_id']; ?>">
              <img src="BUKU/<?php echo $cover; ?>" alt="<?php echo $title; ?>">
              <h3><?php echo $title; ?></h3>
              <p class="book-author"><?php echo $author; ?></p>
            </a>
            <?php if ($rating !== '') { ?>
              <p class="book-rating"><span>&#9733;</span> <?php echo $rating; ?></p>
            <?php } ?>
          </article>
        <?php } ?>
      <?php } else { ?>
        <div class="empty-grid">
          <p>Belum ada buku di database.</p>
        </div>
      <?php } ?>
    </section>

    <?php if (!$showAll && $totalBooks > 4) { ?>
      <a class="more-button" href="library.php?show=all">More ⮟</a>
    <?php } ?>
  </main>

  <footer>&copy;2026</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
