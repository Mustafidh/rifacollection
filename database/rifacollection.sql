-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 04 Jun 2026 pada 15.23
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
-- Database: `rifacollection`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_transaksi`
--

CREATE TABLE `detail_transaksi` (
  `id_detail` int(11) NOT NULL,
  `id_transaksi` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_transaksi`
--

INSERT INTO `detail_transaksi` (`id_detail`, `id_transaksi`, `id_produk`) VALUES
(1, 1, 1),
(2, 1, 2),
(3, 1, 7),
(4, 1, 15),
(5, 1, 27),
(6, 1, 35),
(7, 2, 2),
(8, 2, 16),
(9, 2, 25),
(10, 3, 1),
(11, 3, 3),
(12, 3, 4),
(13, 3, 13),
(14, 3, 17),
(15, 3, 18),
(16, 4, 2),
(17, 4, 6),
(18, 5, 2),
(19, 5, 3),
(20, 5, 8),
(21, 5, 38),
(22, 6, 2),
(23, 6, 3),
(24, 6, 8),
(25, 6, 17),
(26, 7, 8),
(27, 7, 26),
(28, 8, 6),
(29, 9, 26),
(30, 10, 3),
(31, 11, 2),
(32, 11, 6),
(33, 11, 8),
(34, 11, 22),
(35, 11, 26),
(36, 12, 2),
(37, 12, 17),
(38, 12, 40),
(39, 13, 33),
(40, 14, 6),
(41, 15, 17),
(42, 15, 31),
(43, 15, 36),
(44, 15, 39),
(45, 16, 17),
(46, 16, 31),
(47, 16, 36),
(48, 16, 39),
(49, 17, 17),
(50, 17, 31),
(51, 17, 36),
(52, 17, 39),
(53, 18, 1),
(54, 19, 13),
(55, 20, 2),
(56, 21, 26),
(57, 22, 7),
(58, 22, 8),
(59, 22, 17),
(60, 22, 30),
(61, 23, 2),
(62, 23, 6),
(63, 24, 29),
(64, 25, 29),
(65, 26, 29),
(66, 27, 3),
(67, 27, 6),
(68, 28, 40),
(69, 29, 6),
(70, 29, 7),
(71, 29, 11),
(72, 29, 13),
(73, 29, 16),
(74, 29, 39),
(75, 30, 26),
(76, 31, 13),
(77, 31, 17),
(78, 31, 40),
(79, 32, 20),
(80, 32, 26),
(81, 33, 20),
(82, 33, 26),
(83, 34, 20),
(84, 34, 26),
(85, 35, 20),
(86, 35, 26),
(87, 36, 20),
(88, 36, 26),
(89, 37, 23),
(90, 38, 23),
(91, 39, 22),
(92, 40, 15),
(93, 40, 40),
(94, 41, 2),
(95, 42, 3),
(96, 42, 5),
(97, 42, 13),
(98, 43, 7),
(99, 44, 16),
(100, 45, 26),
(101, 45, 39),
(102, 46, 2),
(103, 46, 25),
(104, 46, 38),
(105, 47, 38),
(106, 48, 1),
(107, 48, 18),
(108, 49, 7),
(109, 49, 25),
(110, 50, 8),
(111, 50, 14),
(112, 51, 6),
(113, 51, 26),
(114, 52, 16),
(115, 52, 32),
(116, 53, 2),
(117, 53, 6),
(118, 54, 2),
(119, 54, 6),
(120, 55, 32),
(121, 56, 41),
(122, 57, 38),
(123, 58, 1),
(124, 58, 2),
(125, 58, 6),
(126, 58, 8),
(127, 58, 32),
(128, 59, 1),
(129, 59, 2),
(130, 59, 6),
(131, 60, 8),
(132, 61, 1),
(133, 61, 2),
(134, 61, 6),
(135, 62, 2),
(136, 62, 7),
(137, 62, 10),
(138, 63, 6),
(139, 63, 25),
(140, 63, 26),
(141, 63, 34),
(146, 67, 6),
(235, 104, 4),
(236, 104, 6),
(240, 64, 2),
(241, 64, 8),
(242, 64, 34),
(243, 65, 7),
(244, 65, 25),
(245, 65, 26),
(246, 66, 39),
(247, 68, 4),
(248, 68, 19),
(250, 70, 16),
(251, 69, 6),
(252, 71, 32),
(253, 71, 37),
(256, 72, 32),
(257, 72, 37),
(258, 73, 1),
(259, 73, 2),
(260, 73, 6),
(261, 74, 6),
(262, 75, 2),
(263, 75, 6),
(264, 76, 2),
(265, 76, 6),
(266, 77, 17),
(267, 77, 24),
(271, 78, 2),
(272, 78, 3),
(273, 78, 15),
(274, 79, 24),
(275, 80, 4),
(276, 80, 8),
(277, 81, 34),
(278, 82, 7),
(279, 82, 26),
(280, 82, 32),
(281, 83, 2),
(282, 83, 8),
(283, 83, 16),
(284, 83, 32),
(285, 84, 7),
(286, 84, 26),
(287, 84, 37),
(288, 85, 7),
(289, 85, 26),
(290, 86, 4),
(291, 86, 34),
(292, 87, 1),
(293, 87, 3),
(294, 87, 4),
(295, 87, 7),
(296, 87, 17),
(297, 87, 34),
(298, 88, 1),
(299, 88, 7),
(300, 88, 34),
(301, 89, 2),
(302, 89, 12),
(303, 90, 1),
(304, 90, 3),
(305, 90, 7),
(306, 90, 34),
(307, 91, 2),
(308, 91, 6),
(309, 92, 24),
(310, 93, 3),
(311, 93, 4),
(312, 93, 6),
(313, 93, 34),
(314, 94, 2),
(315, 94, 4),
(316, 94, 22),
(317, 95, 17),
(318, 95, 21),
(319, 96, 8),
(320, 96, 17),
(321, 97, 4),
(322, 97, 6),
(323, 98, 6),
(324, 99, 2),
(325, 99, 4),
(326, 99, 6),
(327, 100, 4),
(328, 100, 9),
(329, 100, 34),
(330, 101, 2),
(331, 101, 13),
(332, 101, 17),
(333, 101, 24),
(334, 102, 7),
(335, 102, 22),
(336, 102, 26),
(341, 103, 2),
(342, 103, 7),
(343, 103, 39),
(344, 105, 15),
(345, 106, 2),
(346, 106, 6),
(347, 107, 4),
(348, 107, 6),
(349, 108, 2),
(350, 108, 7),
(351, 108, 24);

-- --------------------------------------------------------

--
-- Struktur dari tabel `gambar_produk`
--

CREATE TABLE `gambar_produk` (
  `id_gambar` int(11) NOT NULL,
  `nama_gambar` varchar(255) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `gambar_produk`
--

INSERT INTO `gambar_produk` (`id_gambar`, `nama_gambar`, `id_produk`) VALUES
(1, '69eec20aaf9ff2.jpg', 3),
(2, '69ef4bfabd95e2.jpg', 32);

-- --------------------------------------------------------

--
-- Struktur dari tabel `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_pengguna` int(11) DEFAULT NULL,
  `id_produk` int(11) DEFAULT NULL,
  `ukuran` varchar(10) DEFAULT NULL,
  `qty` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `keranjang`
--

INSERT INTO `keranjang` (`id_keranjang`, `id_pengguna`, `id_produk`, `ukuran`, `qty`) VALUES
(33, 2, 1, 'L', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_apriori`
--

CREATE TABLE `pengaturan_apriori` (
  `id` int(11) NOT NULL,
  `min_support` int(11) DEFAULT NULL,
  `limit_tampil` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan_apriori`
--

INSERT INTO `pengaturan_apriori` (`id`, `min_support`, `limit_tampil`) VALUES
(1, 2, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','pengguna') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'user', 'user@gmail.com', '$2a$12$u47yL4GKEqqHeiInqLnJSuZ1AyR5p6C9VidQ4RqV2nAXo9aDTm7PO', 'pengguna', '2026-04-23 13:26:40'),
(2, 'admin', 'admin@gmail.com', '$2a$12$u47yL4GKEqqHeiInqLnJSuZ1AyR5p6C9VidQ4RqV2nAXo9aDTm7PO', 'admin', '2026-04-23 13:26:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int(11) NOT NULL,
  `nama_produk` varchar(100) DEFAULT NULL,
  `deskripsi_produk` varchar(255) DEFAULT NULL,
  `harga_sewa` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `foto_produk` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama_produk`, `deskripsi_produk`, `harga_sewa`, `stok`, `foto_produk`) VALUES
(1, 'Blangkon', 'Blangkon adalah penutup kepala tradisional Jawa berbahan kain batik yang dibentuk secara presisi dengan tonjolan (mondolan) di bagian belakang.', 10000, 10, '69eec1722e5251.jpg'),
(2, 'Jarik', 'Kain batik panjang tradisional bermotif khas Jawa yang digunakan dengan cara dililitkan pada pinggang.', 15000, 10, '69eec1aef02ea1.jpg'),
(3, 'Keris', 'Keris adalah senjata tradisional Jawa yang berfungsi sebagai pelengkap busana adat sekaligus simbol kehormatan.', 20000, 10, '69eec20aaf9ff1.jpg'),
(4, 'Selop', 'Selop adalah alas kaki tradisional khas Jawa dengan desain ujung tertutup yang terbuat dari bahan beludru atau kulit.', 20000, 10, '69eec26461f071.jpg'),
(5, 'Kebaya Bludru Tunik', 'Kebaya berbahan bludru stretch dengan potongan tunik yang memberikan kesan elegan, mewah, namun tetap nyaman untuk acara formal maupun wisuda.', 50000, 10, '69eec3066d2f31.jpg'),
(6, 'Lurik', 'Lurik adalah kain tenun tradisional Jawa bermotif garis-garis searah yang melambangkan kesederhanaan.', 25000, 10, '69eec36c2e7981.jpg'),
(7, 'Sabuk', 'Sabuk (epek timang) adalah ikat pinggang kain beludru berhias bordir emas yang berfungsi mengencangkan kain jarik.', 10000, 10, '69eec49bce1081.jpg'),
(8, 'Kebaya', 'Kebaya Kartini adalah busana tradisional Jawa dengan ciri khas kerah lipat memanjang hingga ke bawah tanpa kutubaru.', 40000, 10, '69eec52520de51.jpg'),
(9, 'Sampur Merah', 'Sampur merah adalah selendang kain panjang berbahan sifon atau sutra halus yang berfungsi sebagai atribut utama untuk mempertegas gerak tangan penari dalam tarian tradisional.', 10000, 10, '69eec5afd8a581.jpg'),
(10, 'Hiasan Jamang', 'Jamang bulu kasuari adalah aksesori kepala tradisional bermakna kehormatan yang terbuat dari susunan serat bulu burung kasuari.', 20000, 10, '69eec85888c391.jpg'),
(11, 'Rompi Hitam', 'Rompi tari berwarna hitam elegan berbahan beludru atau satin yang dihiasi aksen bordir keemasan.', 40000, 10, '69eec8cacd1061.jpg'),
(12, 'Gelung', 'Gelung Ukel Tekuk adalah busana tradisional khas Jawa bagi perempuan yang melambangkan keanggunan.', 30000, 10, '69eec94805cfe1.jpg'),
(13, 'Slendang', 'Selendang atau sampur kuning merupakan aksesori kain panjang berbahan sifon atau kain licin.', 10000, 10, '69eec9a43f0d41.jpg'),
(14, 'Kamisol', 'Kamisol adalah atasan tanpa lengan yang memiliki tulang penyangga untuk membentuk lekuk tubuh agar tampak tegak dan rapi saat mengenakan kebaya.', 20000, 10, '69eeca3470dd11.jpg'),
(15, 'Surjan', 'Surjan kembang adalah busana tradisional pria khas Jawa dengan motif bunga (floral) yang dulunya khusus digunakan oleh kaum bangsawan atau keluarga keraton di lingkungan keraton Yogyakarta.', 30000, 10, '69eecf9b7ac871.jpg'),
(16, 'Sampur', 'Sampur cindhe hitam adalah selendang tari berbahan kain mori atau sifon dengan motif batik khas cindhe berwarna dasar hitam yang digunakan sebagai pemanis atau pelengkap gerak dalam busana adat Jawa.', 10000, 10, '69eed291a66e21.jpg'),
(17, 'Bros', 'Aksesoris bros etnik khas Yogyakarta dengan desain ukiran tatah atau susun', 5000, 10, '69eed320e67961.jpg'),
(18, 'Beskap Hitam', 'Beskap hitam adalah atasan baju adat Jawa bergaya formal dengan potongan kerah tinggi dan kancing menyamping.', 50000, 10, '69eed3b217cb21.jpg'),
(19, 'Lurik Merah', 'Lurik merah ini merupakan busana adat Jawa berbahan tenun katun dengan motif garis-garis vertikal yang khas.', 30000, 10, '69eed430a8f161.png'),
(20, 'Kalung', 'Aksesori tradisional berupa kalung susun (biasanya 3 tingkat) berwarna emas atau perak dengan ukiran khas Jawa.', 10000, 10, '69eed4d7d9b0a1.jpg'),
(21, 'Kebaya Bludru Biru', 'Kebaya berbahan kain bludru yang halus dan mengilap dengan aksen khas Jawa yang memberikan kesan elegan, anggun, sekaligus mewah bagi pemakainya.', 55000, 10, '69eed61e643381.jpg'),
(22, 'Kebaya Bludru Merah', 'Kebaya berbahan kain bludru yang halus dan mengilap dengan aksen khas Jawa yang memberikan kesan elegan, anggun, sekaligus mewah bagi pemakainya.', 55000, 10, '69eed69d15f251.jpg'),
(23, 'Kebaya Bludru Hijau', 'Kebaya berbahan kain bludru yang halus dan mengilap dengan aksen khas Jawa yang memberikan kesan elegan, anggun, sekaligus mewah bagi pemakainya.', 55000, 10, '69eed6bbc34fe1.jpg'),
(24, 'Kebaya Bludru', 'Kebaya berbahan kain bludru yang halus dan mengilap dengan aksen khas Jawa yang memberikan kesan elegan, anggun, sekaligus mewah bagi pemakainya.', 55000, 10, '69eed7c93ad7e1.jpg'),
(25, 'Udeng', 'Udeng adalah ikat kepala tradisional berbahan kain batik dengan simpul khas yang melambangkan pemusatan pikiran dan pengendalian diri bagi pria.', 10000, 10, '69eeda273d5a51.jpg'),
(26, 'Rampek', 'Rampek adalah kain penutup pinggang hingga paha.', 15000, 10, '69eeda73b3f6f1.jpg'),
(27, 'Lurik Kuning Hitam', 'Baju lurik kuning hitam adalah busana tradisional Jawa bermotif garis vertikal yang melambangkan kesederhanaan.', 30000, 10, '69eedad6676831.jpg'),
(28, 'Kebaya Bros', 'Kebaya tradisional Jawa dengan sentuhan aksen bros elegan yang memberikan kesan anggun, klasik, dan autentik bagi pemakainya.', 60000, 10, '69ef4804bfff31.jpg'),
(29, 'Kebaya Encim', 'Kebaya encim adalah busana atasan wanita hasil akulturasi budaya Tionghoa dan Betawi dengan ciri khas potongan meruncing di bagian depan.', 50000, 10, '69ef4a6e3d2cb1.jpg'),
(30, 'Kebaya Pendek', 'Kebaya pendek adalah busana atasan tradisional dengan potongan pendek.', 40000, 10, '69ef4b382e1231.jpg'),
(31, 'Jarik Parang', 'Kain panjang tradisional bermotif Parang dengan filosofi kesinambungan, dirancang khusus untuk memberikan kesan elegan dan berwibawa.', 15000, 10, '69ef4b88c65fc1.jpg'),
(32, 'Hiasan Kepala', 'Aksesori kepala ini dirancang dengan detail autentik untuk memberikan kesan anggun.', 20000, 10, '69ef4bfabd95e1.jpg'),
(33, 'Hiasan Tangan', 'Aksesoris lengan tradisional yang memberikan kesan mewah dan autentik pada tampilan busana adat.', 15000, 10, '69ef4c5c17e231.jpg'),
(34, 'Beskap', 'Beskap adalah jas pria tradisional Jawa dengan potongan kancing lurus di bagian depan serta desain bagian belakang yang melengkung atau berongga untuk memudahkan penyematan keris.', 50000, 10, '69ef4ce649a601.jpg'),
(35, 'Lurik Kuning Merah', 'Baju lurik kuning-merah adalah busana tradisional Jawa berbahan tenun dengan motif garis vertikal yang melambangkan kematangan serta keagungan bagi pemakainya.', 30000, 10, '69ef4d40e067e1.jpg'),
(36, 'Slendang Merah', 'Selendang tari (sampur) berwarna merah cerah berbahan sifon atau satin yang ringan dan menjuntai indah, berfungsi untuk mempertegas gerakan tangan dalam tarian tradisional Jawa.', 10000, 10, '69ef4dc5b920d1.jpg'),
(37, 'Kace', 'Kace adalah aksesori hiasan dada berbentuk melingkar atau melebar yang terbuat dari bahan kain (biasanya beludru) dengan hiasan payet, manik-manik, atau bordiran emas untuk memberikan kesan megah dan elegan pada pemakainya.', 15000, 10, '69ef4e04286051.jpg'),
(38, 'Jas', 'Jas adalah atasan pria bergaya maskulin dengan potongan kerah tegak dan kancing depan', 40000, 10, '69ef4e5172c521.jpg'),
(39, 'Kebaya Kembang', 'Kebaya kutubaru bermotif bunga klasik yang terbuat dari bahan katun atau kain tisu tipis yang sejuk, memberikan kesan feminin dan tradisional yang kental khas perempuan Jawa.', 40000, 10, '69ef4f76095961.jpg'),
(40, 'Kebaya Bludru Hitam', 'Kebaya klasik berbahan bludru hitam yang memberikan kesan elegan dan mewah dengan sentuhan tradisional yang anggun bagi pemakainya.', 50000, 10, '69ef4ff2f0eec1.jpg'),
(41, 'Kebaya Merah', 'Kebaya Kartini Merah merupakan busana tradisional Jawa berpotongan klasik dengan kerah setali yang simetris hingga dada, melambangkan keanggunan yang bersahaja serta keberanian lewat warna merahnya yang ikonik.', 40000, 10, '69ef50560069b1.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id_transaksi` int(11) NOT NULL,
  `kode_penyewaan` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id_transaksi`, `kode_penyewaan`) VALUES
(1, 'PRC-01'),
(2, 'PRC-02'),
(3, 'PRC-03'),
(4, 'PRC-04'),
(5, 'PRC-05'),
(6, 'PRC-06'),
(7, 'PRC-07'),
(8, 'PRC-08'),
(9, 'PRC-09'),
(10, 'PRC-10'),
(11, 'PRC-11'),
(12, 'PRC-12'),
(13, 'PRC-13'),
(14, 'PRC-14'),
(15, 'PRC-15'),
(16, 'PRC-16'),
(17, 'PRC-17'),
(18, 'PRC-18'),
(19, 'PRC-19'),
(20, 'PRC-20'),
(21, 'PRC-21'),
(22, 'PRC-22'),
(23, 'PRC-23'),
(24, 'PRC-24'),
(25, 'PRC-25'),
(26, 'PRC-26'),
(27, 'PRC-27'),
(28, 'PRC-28'),
(29, 'PRC-29'),
(30, 'PRC-30'),
(31, 'PRC-31'),
(32, 'PRC-32'),
(33, 'PRC-33'),
(34, 'PRC-34'),
(35, 'PRC-35'),
(36, 'PRC-36'),
(37, 'PRC-37'),
(38, 'PRC-38'),
(39, 'PRC-39'),
(40, 'PRC-40'),
(41, 'PRC-41'),
(42, 'PRC-42'),
(43, 'PRC-43'),
(44, 'PRC-44'),
(45, 'PRC-45'),
(46, 'PRC-46'),
(47, 'PRC-47'),
(48, 'PRC-48'),
(49, 'PRC-49'),
(50, 'PRC-50'),
(51, 'PRC-51'),
(52, 'PRC-52'),
(53, 'PRC-53'),
(54, 'PRC-54'),
(55, 'PRC-55'),
(56, 'PRC-56'),
(57, 'PRC-57'),
(58, 'PRC-58'),
(59, 'PRC-59'),
(60, 'PRC-60'),
(61, 'PRC-61'),
(62, 'PRC-62'),
(63, 'PRC-63'),
(64, 'PRC-64'),
(65, 'PRC-65'),
(66, 'PRC-66'),
(67, 'PRC-67'),
(68, 'PRC-68'),
(69, 'PRC-69'),
(70, 'PRC-70'),
(71, 'PRC-71'),
(72, 'PRC-72'),
(73, 'PRC-73'),
(74, 'PRC-74'),
(75, 'PRC-75'),
(76, 'PRC-76'),
(77, 'PRC-77'),
(78, 'PRC-78'),
(79, 'PRC-79'),
(80, 'PRC-80'),
(81, 'PRC-81'),
(82, 'PRC-82'),
(83, 'PRC-83'),
(84, 'PRC-84'),
(85, 'PRC-85'),
(86, 'PRC-86'),
(87, 'PRC-87'),
(88, 'PRC-88'),
(89, 'PRC-89'),
(90, 'PRC-90'),
(91, 'PRC-91'),
(92, 'PRC-92'),
(93, 'PRC-93'),
(94, 'PRC-94'),
(95, 'PRC-95'),
(96, 'PRC-96'),
(97, 'PRC-97'),
(98, 'PRC-98'),
(99, 'PRC-99'),
(100, 'PRC-100'),
(101, 'PRC-101'),
(102, 'PRC-102'),
(103, 'PRC-103'),
(104, 'PRC-104'),
(105, 'PRC-105'),
(106, 'PRC-106'),
(107, 'PRC-107'),
(108, 'PRC-108');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_transaksi` (`id_transaksi`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  ADD PRIMARY KEY (`id_gambar`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_pengguna` (`id_pengguna`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `pengaturan_apriori`
--
ALTER TABLE `pengaturan_apriori`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id_transaksi`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  MODIFY `id_detail` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=356;

--
-- AUTO_INCREMENT untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  MODIFY `id_gambar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_apriori`
--
ALTER TABLE `pengaturan_apriori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id_transaksi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_transaksi`
--
ALTER TABLE `detail_transaksi`
  ADD CONSTRAINT `detail_transaksi_ibfk_1` FOREIGN KEY (`id_transaksi`) REFERENCES `transaksi` (`id_transaksi`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_transaksi_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `gambar_produk`
--
ALTER TABLE `gambar_produk`
  ADD CONSTRAINT `gambar_produk_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`) ON DELETE CASCADE,
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
