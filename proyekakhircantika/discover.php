<?php
include 'koneksi.php';

$discoverTypes = [
  'happy' => [
    'title' => 'HAPPY VIBES',
    'subtitle' => 'BOOST YOUR MOOD!',
    'empty' => 'Belum ada buku happy di database.',
    'titles' => ['Hello', 'Home Sweet Loan', 'Laskar Pelangi', 'Le Petit Prince', 'The Alchemist', 'Totto-chan', 'Ikigai'],
  ],
  'detective' => [
    'title' => 'DARK & MISTERY',
    'subtitle' => 'UNLOCK THE SECRETS!',
    'empty' => 'Belum ada buku detective atau mystery di database.',
    'titles' => ['Sherlock Holmes', 'Moriarty the Patriot', 'Black Butler', 'Bungou Stray Dogs'],
  ],
  'heavy-feels' => [
    'title' => 'HEAVY FEELS',
    'subtitle' => 'IT IS NOT AN EASY READ.',
    'empty' => 'Belum ada buku yang agak berat di database.',
    'titles' => ['Laut Bercerita', 'No Longer Human', 'Crime and Punishment', 'White Nights', 'Cantik Itu Luka', 'Bumi Manusia', 'Hujan', 'Funiculi Funicula', 'Seporsi Mie Ayam Sebelum Mati'],
  ],
  'trending' => [
    'title' => 'TRENDING NOW',
    'subtitle' => 'WHAT IS HOT RIGHT NOW',
    'empty' => 'Belum ada buku trending di database.',
    'titles' => ['One Piece', 'Jujutsu Kaisen', 'Chainsaw Man', 'Demon Slayer', 'Attack on Titan', 'Naruto', 'Atomic Habits'],
  ],
];

$type = $_GET['type'] ?? 'happy';
if ($type !== 'top-rated' && !isset($discoverTypes[$type])) {
  $type = 'happy';
}

function e($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function discover_rating($row) {
  return number_format((float) ($row['average_rating'] ?? 0), 1, ',', '');
}

function fetch_books_by_titles($conn, $titles) {
  if (count($titles) === 0) {
    return false;
  }

  $placeholders = implode(',', array_fill(0, count($titles), '?'));
  $fieldPlaceholders = implode(',', array_fill(0, count($titles), '?'));
  $sql = "
    SELECT b.*, COALESCE(AVG(r.rating), 0) AS average_rating, COUNT(r.review_id) AS review_count
    FROM books b
    LEFT JOIN reviews r ON r.book_id = b.book_id
    WHERE b.title IN ($placeholders)
    GROUP BY b.book_id
    ORDER BY FIELD(b.title, $fieldPlaceholders)
  ";

  $stmt = mysqli_prepare($conn, $sql);
  $params = array_merge($titles, $titles);
  $types = str_repeat('s', count($params));
  mysqli_stmt_bind_param($stmt, $types, ...$params);
  mysqli_stmt_execute($stmt);

  return mysqli_stmt_get_result($stmt);
}

if ($type === 'top-rated') {
  $pageTitle = 'TOP RATED';
  $subtitle = 'LOVED BY READERS';
  $emptyText = 'Belum ada rating dan review dari user.';
  $books = mysqli_query($conn, "
    SELECT b.*, AVG(r.rating) AS average_rating, COUNT(r.review_id) AS review_count
    FROM books b
    INNER JOIN reviews r ON r.book_id = b.book_id
    GROUP BY b.book_id
    HAVING review_count > 0
    ORDER BY average_rating DESC, review_count DESC, b.title ASC
    LIMIT 3
  ");
} else {
  $config = $discoverTypes[$type];
  $pageTitle = $config['title'];
  $subtitle = $config['subtitle'];
  $emptyText = $config['empty'];
  $books = fetch_books_by_titles($conn, $config['titles']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($pageTitle); ?> - LitTerra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gravitas+One&family=Great+Vibes&family=Libre+Baskerville:wght@400;700&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main class="discover-books">
    <section class="book-grid">
      <?php if ($books && mysqli_num_rows($books) > 0) { ?>
        <?php while ($row = mysqli_fetch_assoc($books)) {
          $title = e($row['title'] ?? '');
          $author = e($row['author'] ?? '');
          $cover = e($row['cover_image'] ?? '');
          $reviewCount = (int) ($row['review_count'] ?? 0);
        ?>
          <article class="book-card">
            <a class="book-card-link" href="detail.php?id=<?php echo (int) $row['book_id']; ?>">
              <img src="BUKU/<?php echo $cover; ?>" alt="<?php echo $title; ?>">
              <h3><?php echo $title; ?></h3>
              <p class="book-author"><?php echo $author; ?></p>
            </a>
            <p class="book-rating"><span>&#9733;</span> <?php echo discover_rating($row); ?></p>
            <?php if ($type === 'top-rated') { ?>
              <p class="book-review-count"><?php echo $reviewCount; ?> review</p>
            <?php } ?>
          </article>
        <?php } ?>
      <?php } else { ?>
        <div class="empty-grid">
          <p><?php echo e($emptyText); ?></p>
        </div>
      <?php } ?>
    </section>
  </main>

  <footer>&copy;2026</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
