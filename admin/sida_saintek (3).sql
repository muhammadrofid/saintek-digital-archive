-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Jan 2026 pada 15.10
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
-- Database: `sida_saintek`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `post_id`, `comment`, `created_at`) VALUES
(8, 8, 18, 'keren bangett', '2025-12-17 15:30:38'),
(9, 7, 19, 'gokillll', '2025-12-17 15:53:37'),
(10, 7, 19, 'bagus', '2025-12-17 16:37:46'),
(11, 7, 18, 'bagus bgt', '2025-12-17 18:22:55'),
(12, 7, 24, 'bagus', '2025-12-18 03:54:01'),
(13, 8, 19, 'Keren', '2025-12-18 05:19:02'),
(14, 8, 26, 'KERENNNN BGTTTT!!!', '2025-12-19 13:22:34');

-- --------------------------------------------------------

--
-- Struktur dari tabel `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `post_id`, `created_at`) VALUES
(22, 7, 18, '2025-12-17 18:22:24'),
(24, 8, 19, '2025-12-18 05:18:49'),
(25, 7, 24, '2025-12-18 05:23:48'),
(26, 7, 26, '2025-12-18 05:23:51'),
(27, 8, 26, '2025-12-18 05:25:42'),
(30, 8, 24, '2025-12-19 13:21:55'),
(31, 7, 19, '2026-01-06 06:12:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(15, 8, 'Konten berhasil diupload dan sedang menunggu persetujuan admin.', 1, '2025-12-17 18:11:19'),
(16, 7, 'Konten berhasil diupload dan sedang menunggu persetujuan admin.', 1, '2025-12-17 18:29:41'),
(17, 8, 'Konten berhasil diupload dan sedang menunggu persetujuan admin.', 1, '2025-12-18 03:53:01'),
(18, 8, 'Konten berhasil diupload dan sedang menunggu persetujuan admin.', 1, '2025-12-18 04:05:56'),
(19, 8, 'Konten berhasil diupload dan sedang menunggu persetujuan admin.', 1, '2025-12-18 05:20:50'),
(20, 8, 'Konten berhasil diupload dan sedang menunggu persetujuan admin.', 1, '2025-12-18 09:42:47');

-- --------------------------------------------------------

--
-- Struktur dari tabel `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `views` int(11) DEFAULT 0,
  `status` enum('pending','approved','rejected') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `title`, `description`, `image_path`, `category`, `tags`, `created_at`, `views`, `status`) VALUES
(18, 8, 'Setup Meja Kerja & Gaming Bertema Superhero', 'Sebuah meja kerja sederhana namun penuh karakter, menampilkan dua laptop yang menyala berdampingan. Di atas meja terdapat keyboard eksternal, stik game, serta berbagai figur dan mainan seperti Spider-Man, Patrick Star, dan mobil-mobil mini yang menambah kesan playful. Perpaduan perangkat kerja dan elemen hobi ini menciptakan suasana kreatif yang cocok untuk bekerja sekaligus hiburan.', '1765985298_WhatsApp Image 2025-12-14 at 18.14.44.jpeg', 'technology', 'informatika', '2025-12-17 15:28:18', 0, 'approved'),
(19, 8, 'Maketan Rumah Adat Panggung dengan Atap Lengkung', 'Sebuah maket rumah adat berbentuk rumah panggung yang dibuat dari kayu dan material sederhana. Struktur rumah ditopang tiang-tiang tinggi dengan tangga di bagian depan, mencerminkan arsitektur tradisional Nusantara. Atapnya yang melengkung berwarna merah menjadi fokus utama, memberikan kesan khas dan estetis. Maket ini tampak seperti hasil karya tugas atau pameran, menonjolkan detail konstruksi dan nilai budaya.', '1765986470_WhatsApp Image 2025-12-12 at 14.12.01.jpeg', 'engineering', 'Arsitek', '2025-12-17 15:47:50', 0, 'approved'),
(24, 8, 'Inovasi Literasi Ibadah untuk Anak', 'Menyajikan panduan kurasi informasi bertajuk &quot;Ayo Shalat: Membiasakan Shalat pada Anak&quot;. Proyek ini merupakan implementasi Manajemen Layanan Referensi dalam mengorganisir sumber informasi Islam—mulai dari Hadits, E-book, hingga artikel website—secara sistematis untuk memudahkan orang tua dan pendidik.', '1766029981_WhatsApp Image 2025-12-18 at 10.50.32.jpeg', 'biology', 'ibadah', '2025-12-18 03:53:01', 0, 'approved'),
(26, 8, 'BlingGo: Transformasi Digital Transportasi Publik Purbalingga', 'Menjawab tantangan mobilitas perkotaan, BlingGo hadir sebagai platform sistem informasi geografis yang memetakan jalur dan trayek angkot secara akurat. Proyek UAS ini bertujuan untuk merapikan ekosistem transportasi lokal, memudahkan masyarakat menemukan rute tercepat, dan memastikan pergerakan kota Purbalingga menjadi lebih masuk akal serta teratur.', '1766035250_WhatsApp Image 2025-12-18 at 10.52.43.jpeg', 'technology', '#uas#sistem informasi', '2025-12-18 05:20:50', 0, 'approved');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saved_posts`
--

CREATE TABLE `saved_posts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saved_posts`
--

INSERT INTO `saved_posts` (`id`, `user_id`, `post_id`, `created_at`) VALUES
(5, 8, 19, '2025-12-17 18:01:53'),
(6, 8, 24, '2025-12-19 13:23:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `profile_pic` varchar(255) NOT NULL,
  `bio` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `profile_pic`, `bio`, `created_at`, `role`) VALUES
(7, 'admin123', 'admin123@gmail.com', '$2y$10$BUZTSDyXpOGudISINN5nJuV4fED9NDoLFN7ukW5FMzb2uO0n06MF6', 'admin123', '', '', '2025-12-17 11:48:28', 'admin'),
(8, 'mahasiswa', 'mahasiswa@com', '$2y$10$2lCEohXvn/M.bE6ofj8LI.R9QqsfDIY1zAe91cnyollW0s5qn33F6', 'Muhammad Rofid', '', '', '2025-12-17 15:23:54', 'user');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indeks untuk tabel `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_like` (`user_id`,`post_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indeks untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `saved_posts`
--
ALTER TABLE `saved_posts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_save` (`user_id`,`post_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT untuk tabel `saved_posts`
--
ALTER TABLE `saved_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `likes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `likes_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `saved_posts`
--
ALTER TABLE `saved_posts`
  ADD CONSTRAINT `saved_posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `saved_posts_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
