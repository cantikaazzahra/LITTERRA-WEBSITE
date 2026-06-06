<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Browse - LitTerra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gravitas+One&family=Great+Vibes&family=Libre+Baskerville:wght@400;700&family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <main class="genre-page">
    <?php
      include 'koneksi.php';
      $categories = mysqli_query($conn, "SELECT name FROM categories ORDER BY name ASC");
      if ($categories && mysqli_num_rows($categories) > 0) {
        while ($category = mysqli_fetch_assoc($categories)) {
          $categoryName = $category['name'];
          $isUncategorized = strcasecmp($categoryName, 'Uncategorized') === 0;
          if ($categoryName === 'Nonfiksi') {
            $categoryLabel = 'NON-<br>FIKSI';
          } else {
            $categoryLabel = strtoupper(htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8'));
          }
    ?>
      <a class="genre-card<?php echo $isUncategorized ? ' is-long-label' : ''; ?>" href="category.php?category=<?php echo urlencode($categoryName); ?>"><?php echo $categoryLabel; ?></a>
    <?php
        }
      }
    ?>
  </main>

  <footer>&copy;2026</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
