-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 19 Bulan Mei 2026 pada 02.27
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `database`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `books`
--

INSERT INTO `books` (`book_id`, `title`, `author`, `description`, `cover_image`, `category`) VALUES
(1, 'A Brief History of Time', 'Stephen Hawking', 'Buku ini membahas konsep waktu, ruang, dan alam semesta dengan bahasa yang lebih sederhana sehingga dapat dipahami oleh pembaca umum, menjelaskan teori-teori fisika modern seperti lubang hitam dan asal mula alam semesta.', 'a brief history of time - stephen hawking.jpg', 'Nonfiksi'),
(2, 'Attack on Titan', 'Hajime Isayama', 'Manga ini menceritakan perjuangan umat manusia melawan raksasa pemakan manusia yang disebut Titan, dengan konflik penuh misteri, politik, dan pengkhianatan yang semakin kompleks seiring perkembangan cerita.', 'aot.jpg', 'Manga'),
(3, 'Atomic Habits', 'James Clear', 'Buku ini menjelaskan bagaimana perubahan kecil dalam kebiasaan sehari-hari dapat memberikan hasil besar dalam jangka panjang, dilengkapi dengan strategi praktis untuk membangun kebiasaan baik dan menghilangkan kebiasaan buruk.', 'atomic habits-james clear.jpg', 'Nonfiksi'),
(4, 'Black Butler', 'Yana Toboso', 'Manga ini mengikuti kisah seorang bangsawan muda dan pelayan iblisnya yang terlibat dalam berbagai kasus misteri di Inggris era Victoria, dengan perpaduan unsur gelap, aksi, dan intrik yang menarik.', 'black butler-yana toboso.jpg', 'Manga'),
(5, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Novel ini menggambarkan kehidupan di masa kolonial Hindia Belanda melalui sudut pandang seorang pribumi yang berjuang melawan ketidakadilan sosial, pendidikan, dan diskriminasi.', 'bumi manusia-pramoedya ananta toer.jpg', 'Fiksi'),
(6, 'Bumi', 'Tere Liye', 'Novel fantasi ini mengisahkan petualangan remaja yang menemukan dunia paralel dengan kekuatan unik, menghadirkan cerita penuh aksi, persahabatan, dan misteri yang terus berkembang.', 'bumi-tere liye.jpg', 'Fiksi'),
(7, 'Bungou Stray Dogs', 'Kafka Asagiri', 'Manga ini menggabungkan karakter yang terinspirasi dari penulis terkenal dengan kekuatan unik dalam organisasi detektif, menghadirkan cerita penuh aksi dan strategi.', 'bungou stray dogs-kafka asagiri.jpg', 'Manga'),
(8, 'Cantik Itu Luka', 'Eka Kurniawan', 'Novel ini menghadirkan kisah tragis dan magis tentang kehidupan seorang perempuan yang bangkit dari kematian, dengan latar sejarah Indonesia yang dipenuhi kritik sosial dan unsur surealisme.', 'cantik itu luka-eka kurniawan.jpg', 'Fiksi'),
(9, 'Chainsaw Man', 'Tatsuki Fujimoto', 'Manga ini menceritakan seorang pemuda miskin yang berubah menjadi pemburu iblis dengan kekuatan gergaji mesin, penuh aksi brutal dan cerita emosional yang unik.', 'chainsaw man-fujimoto.jpg', 'Manga'),
(10, 'Crime and Punishment', 'Fyodor Dostoevsky', 'Novel klasik ini mengeksplorasi psikologi seorang pemuda yang melakukan kejahatan dan bergulat dengan rasa bersalah, moralitas, serta konsekuensi dari tindakannya.', 'crime and punishment-fyodor.jpg', 'Fiksi'),
(11, 'Demon Slayer', 'Koyoharu Gotouge', 'Manga ini mengikuti perjalanan seorang pemuda yang menjadi pemburu iblis demi menyelamatkan adiknya, dengan cerita penuh aksi, emosi, dan visual yang memukau.', 'demon-slayer.jpg', 'Manga'),
(12, 'Dompet Ayah Sepatu Ibu', 'J.S. Khairen', 'Novel ini berisi cerita kehidupan yang dekat dengan realita masyarakat, membahas perjuangan keluarga, mimpi, dan nilai kehidupan dengan gaya yang ringan namun bermakna.', 'dompet ayah sepatu ibu-jskhairen.jpg', 'Fiksi'),
(13, 'Filosofi Teras', 'Henry Manampiring', 'Buku ini memperkenalkan filsafat Stoikisme dengan cara yang ringan dan relevan dengan kehidupan modern, membantu pembaca mengelola emosi dan menghadapi masalah dengan lebih tenang.', 'filosofi-teras.jpg', 'Nonfiksi'),
(14, 'Funiculi Funicula', 'Toshikazu Kawaguchi', 'Novel ini bercerita tentang sebuah kafe unik yang memungkinkan pengunjung melakukan perjalanan waktu dengan aturan tertentu, menghadirkan kisah emosional tentang penyesalan dan harapan.', 'funiculi-funicula.jpg', 'Fiksi'),
(15, 'Habibie & Ainun', 'B.J. Habibie', 'Buku ini merupakan kisah nyata cinta dan perjalanan hidup Habibie bersama istrinya Ainun, menggambarkan kesetiaan, perjuangan, dan nilai keluarga.', 'habibie ainun.jpg', 'Nonfiksi'),
(16, 'Harry Potter', 'J.K. Rowling', 'Novel fantasi ini mengisahkan perjalanan seorang anak penyihir di sekolah sihir, menghadapi berbagai tantangan, persahabatan, dan pertarungan melawan kejahatan.', 'harry-potter.jpg', 'Fiksi'),
(17, 'Hello', 'Tere Liye', 'Novel ini menghadirkan cerita ringan namun menyentuh tentang kehidupan, perasaan, dan hubungan antar manusia dengan gaya khas Tere Liye yang sederhana namun dalam.', 'hello-tere liye.jpg', 'Fiksi'),
(18, 'Home Sweet Loan', 'Almira Bastari', 'Novel ini mengangkat realita generasi muda dalam menghadapi tekanan finansial dan impian memiliki rumah, dengan cerita yang relatable dan penuh makna.', 'home sweet loan.jpg', 'Fiksi'),
(19, 'Hujan', 'Tere Liye', 'Novel ini mengisahkan tentang cinta, kehilangan, dan kenangan di tengah bencana besar, dengan cerita emosional yang menyentuh hati pembaca.', 'hujan-tere liye.jpg', 'Fiksi'),
(20, 'Ikigai', 'Héctor García', 'Buku ini membahas konsep hidup bahagia ala Jepang dengan menemukan tujuan hidup, menggabungkan filosofi, kesehatan, dan keseimbangan hidup.', 'ikigai-.jpg', 'Nonfiksi'),
(21, 'Jujutsu Kaisen', 'Gege Akutami', 'Manga ini mengikuti kisah seorang siswa yang terlibat dalam dunia kutukan dan penyihir, menghadirkan pertarungan seru dan karakter yang kuat.', 'jujutsu kaisen.jpg', 'Manga'),
(22, 'Laskar Pelangi', 'Andrea Hirata', 'Novel ini menceritakan perjuangan anak-anak di daerah terpencil dalam mendapatkan pendidikan, penuh inspirasi dan nilai kehidupan.', 'laskar pelangi.jpg', 'Fiksi'),
(23, 'Laut Bercerita', 'Leila S. Chudori', 'Novel ini mengangkat kisah aktivis yang hilang di masa kelam Indonesia, menyajikan cerita yang kuat tentang kehilangan, keluarga, dan keadilan.', 'laut bercerita.jpg', 'Fiksi'),
(24, 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Novel ini menyampaikan filosofi kehidupan melalui kisah sederhana seorang pangeran kecil yang melakukan perjalanan antar planet.', 'le petit prince.jpg', 'Fiksi'),
(25, 'Moriarty the Patriot', 'Ryosuke Takeuchi', 'Manga ini menghadirkan sudut pandang berbeda dari tokoh Moriarty sebagai anti-hero yang melawan ketidakadilan sosial dengan cara ekstrem.', 'moriarty the patriot-.jpg', 'Manga'),
(26, 'Naruto', 'Masashi Kishimoto', 'Manga ini menceritakan perjalanan seorang ninja muda yang bercita-cita menjadi pemimpin desa, penuh perjuangan, persahabatan, dan aksi.', 'naruto-masashi kishimoto.jpg', 'Manga'),
(27, 'No Longer Human', 'Osamu Dazai', 'Novel ini menggambarkan keterasingan dan krisis identitas seorang manusia dalam menghadapi kehidupan, dengan pendekatan yang sangat psikologis.', 'no longer human.jpg', 'Fiksi'),
(28, 'One Piece', 'Eiichiro Oda', 'Manga petualangan ini mengikuti perjalanan bajak laut dalam mencari harta legendaris, penuh aksi, humor, dan persahabatan yang kuat.', 'one piece.jpg', 'Manga'),
(29, 'Record of Ragnarok', 'Shinya Umemura', 'Manga ini menggambarkan pertarungan epik antara dewa dan manusia untuk menentukan nasib umat manusia, penuh aksi dan strategi.', 'record-of-ragnarok.jpg', 'Manga'),
(30, 'Seporsi Mie Ayam Sebelum Mati', 'Brian Khrisna', 'Novel ini menyajikan cerita kehidupan yang sederhana namun penuh makna tentang mimpi, kehilangan, dan pencarian arti hidup.', 'seporsi mie-ayam sebelum mati.jpg', 'Fiksi'),
(31, 'Sherlock Holmes', 'Arthur Conan Doyle', 'Kumpulan cerita detektif klasik yang mengikuti kecerdasan Sherlock Holmes dalam memecahkan berbagai kasus misterius.', 'sherlock holmes.jpg', 'Fiksi'),
(32, 'The Alchemist', 'Paulo Coelho', 'Novel ini menceritakan perjalanan seorang pemuda dalam mengejar impiannya, penuh pesan tentang takdir dan keberanian.', 'the alchemist.jpg', 'Fiksi'),
(33, 'The Psychology of Money', 'Morgan Housel', 'Buku ini membahas cara manusia berpikir tentang uang dan keputusan finansial, dengan pendekatan yang sederhana namun mendalam.', 'the psychology-of money.jpg', 'Nonfiksi'),
(34, 'Totto-chan', 'Tetsuko Kuroyanagi', 'Buku ini menceritakan pengalaman masa kecil di sekolah yang unik, penuh nilai pendidikan dan kebebasan belajar.', 'totto chan-gadis cilik di jendela.jpg', 'Nonfiksi'),
(35, 'White Nights', 'Fyodor Dostoevsky', 'Novel pendek ini menggambarkan kisah cinta yang singkat namun mendalam dengan nuansa melankolis.', 'white-nights.jpg', 'Fiksi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `created_at`) VALUES
(1, 'Nonfiksi', '2026-05-04 14:37:56'),
(2, 'Manga', '2026-05-04 14:37:56'),
(3, 'Fiksi', '2026-05-04 14:37:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reviews`
--

CREATE TABLE `reviews` (
  `review_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `book_id` int(11) DEFAULT NULL,
  `rating` int(11) DEFAULT NULL,
  `review_text` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reviews`
--

INSERT INTO `reviews` (`review_id`, `user_id`, `book_id`, `rating`, `review_text`, `created_at`) VALUES
(2, 3, 24, 4, 'seru! ceritanya menginspirasi! recommended pokoknya', '2026-05-04 12:21:06'),
(3, 3, 15, 5, 'pak habibie presiden hebat!', '2026-05-04 12:22:26'),
(5, 3, 12, 4, 'Terharuuuuuu~', '2026-05-04 12:23:38'),
(7, 3, 21, 5, 'keren', '2026-05-05 04:06:28'),
(9, 8, 7, 1, 'not bad but not good', '2026-05-11 02:16:29'),
(10, 8, 7, 5, 'bohong ding, bintang 5 buat bsd!! btw pindah studio kan? ya donggg', '2026-05-11 02:17:15'),
(11, 8, 7, 5, 'menambah inspirasi, apalagi dari dazai. good job dazai, hidup saya semakin berwarna :)', '2026-05-11 02:18:04'),
(12, 8, 7, 5, 'gimana hapus yang rating 1. developer tolongin hapusin ya. bohong doang itu, aslinya 5 bintang semua 🙏🏻🙏🏻', '2026-05-11 02:19:35'),
(13, 8, 25, 5, 'Fans gila. marah banget, canon apalah. william aku punya', '2026-05-11 02:21:00'),
(14, 8, 27, 5, 'developer gg, dazai bangga banget ini masuk bagian romance. rispek 💅🏻', '2026-05-11 02:22:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `avatar` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password`, `profile_photo`, `role`, `created_at`, `avatar`) VALUES
(1, 'admin_litterra', 'litterraweb@gmail.com', 'LitTerra_:0', NULL, 'admin', '2026-05-04 03:57:31', NULL),
(3, 'sokebahtera', 'sokebahtera@gmail.com', '$2y$10$Sy1KkLcpBSyF7K1ErwgB1esTrCEDB3HLvX34PHeEGe59kHIw4geHa', 'PROJECT_AKHIR/avataruser/3-modified.png', 'user', '2026-05-04 12:19:42', NULL),
(7, 'apaya', 'apacoba@gmail.com', '$2y$10$8895WKHhxhuvwezeXUE.VOkYc2MiaIh76TbYyCAaM5JH4mnZAuLIq', 'PROJECT_AKHIR/avataruser/3-modified.png', 'user', '2026-05-11 01:30:44', NULL),
(8, 'Yulia Moriarty', 'narevayulia91@gmail.com', '$2y$10$BsPfgjpbN8rMtVdN0mixaupodDniztweCGJxFql.AJTS5CwDVXmcK', 'PROJECT_AKHIR/avataruser/2-modified.png', 'user', '2026-05-11 02:12:58', NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indeks untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `fk_review_user` (`user_id`),
  ADD KEY `fk_review_book` (`book_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1541;

--
-- AUTO_INCREMENT untuk tabel `reviews`
--
ALTER TABLE `reviews`
  MODIFY `review_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_review_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
