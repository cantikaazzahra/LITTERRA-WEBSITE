<?php
$conn = mysqli_connect("localhost", "root", "", "database");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

$profileColumn = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'profile_photo'");
if ($profileColumn && mysqli_num_rows($profileColumn) === 0) {
    mysqli_query($conn, "ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) NULL AFTER password");
}

mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS categories (
        category_id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )
");
mysqli_query($conn, "INSERT IGNORE INTO categories (name) SELECT DISTINCT category FROM books WHERE category IS NOT NULL AND category <> ''");
?>
