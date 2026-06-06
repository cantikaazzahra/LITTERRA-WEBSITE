<?php
include 'koneksi.php';
$recommendedBooks = mysqli_query($conn, "
  SELECT book_id, title, cover_image
  FROM books
  WHERE title IN ('Ikigai', 'Jujutsu Kaisen', 'Atomic Habits')
  ORDER BY FIELD(title, 'Ikigai', 'Jujutsu Kaisen', 'Atomic Habits')
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LitTerra</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Gravitas+One&family=Great+Vibes&family=Libre+Baskerville:wght@400;700&family=Montserrat:wght@400;600;700;800&family=Parisienne&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body id="top">
  <?php include 'header.php'; ?>

  <main>
    <section class="hero">
      <div class="hero-copy">
        <h1>Find.<br>Read.<br>Review.</h1>
        <p>
          A home for readers to discover<br>
          books, share reviews, and connect<br>
          through stories.
        </p>
      </div>

      <aside class="recommended" aria-label="Recommended books">
        <h2>Recommended for you:</h2>

        <div class="recommended-strip">
          <?php if ($recommendedBooks && mysqli_num_rows($recommendedBooks) > 0) { ?>
            <?php while ($book = mysqli_fetch_assoc($recommendedBooks)) { ?>
              <a
                class="recommended-book"
                href="detail.php?id=<?php echo (int) $book['book_id']; ?>"
                aria-label="<?php echo htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8'); ?>"
              >
                <img
                  src="BUKU/<?php echo htmlspecialchars($book['cover_image'], ENT_QUOTES, 'UTF-8'); ?>"
                  alt="<?php echo htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8'); ?>"
                >
              </a>
            <?php } ?>
          <?php } else { ?>
            <p>Book recommendations will appear here.</p>
          <?php } ?>
        </div>

        <a
          class="round-next"
          href="library.php"
          aria-label="Open library"
        >
          &raquo;
        </a>
      </aside>
    </section>

    <section class="discover-panel" id="discover">
      <div class="floating-title">
        DISCOVER SOMETHING NEW TODAY.
      </div>

      <div class="icon-field" aria-label="Discover categories">
        <a class="bubble flower" href="discover.php?type=happy">&#10047;</a>
        <a class="bubble search" href="discover.php?type=detective">&#9906;</a>
        <a class="bubble crown" href="discover.php?type=top-rated">&#9812;</a>
        <a class="bubble heart" href="discover.php?type=heavy-feels">&#9829;</a>
        <a class="bubble chart" href="discover.php?type=trending">&#8599;</a>
      </div>
    </section>

    <section class="about-section" id="about">
      <div>
        <h2>ABOUT THIS WEBSITE</h2>

        <p>
          A simple platform for book lovers to discover,
          read, and review books.
        </p>

        <p>
          Explore a wide collection of books across various genres,
          connect with fellow readers, and express your opinions.
        </p>

        <p>
          Whether you're searching for inspiration,
          entertainment, or knowledge.
        </p>
      </div>

      <div>
        <h2>CONTACT US</h2>

        <div class="socials" aria-label="Contact links">
          <a
            href="https://wa.me/6285712295276"
            class="social-icon wa"
            target="_blank"
            rel="noopener"
          >
            <img
              src="https://cdn.simpleicons.org/whatsapp/00A884"
              alt=""
            >
          </a>

          <a
            href="https://www.instagram.com/canzahu"
            class="social-icon ig"
            target="_blank"
            rel="noopener"
          >
            <img
              src="https://cdn.simpleicons.org/instagram/000000"
              alt=""
            >
          </a>

          <a
            href="https://mail.google.com/mail/?view=cm&fs=1&to=cantikaauliaazzahra7@gmail.com"
            class="social-icon mail"
            target="_blank"
            rel="noopener"
          >
            <i class="bi bi-envelope-fill"></i>
          </a>

          <a
            href="https://github.com/cantikaazzahra"
            class="social-icon gh"
            target="_blank"
            rel="noopener"
          >
            <img
              src="https://cdn.simpleicons.org/github/A142F4"
              alt=""
            >
          </a>

          <a
            href="https://www.goodreads.com/strawhatbook"
            class="social-icon gr"
            target="_blank"
            rel="noopener"
          >
            <img
              src="https://cdn.simpleicons.org/goodreads/5A3A22"
              alt=""
            >
          </a>
        </div>
      </div>
    </section>
  </main>

  <!-- BACK TO TOP -->
  <a
    class="floating-top-button"
    href="#top"
    data-floating-top
  >
    Back to the top <span>&#8963;</span>
  </a>

  <footer>&copy;2026</footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>