-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 01, 2025 at 10:55 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dentalog`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id_akun` int NOT NULL,
  `nama_pengguna` varchar(128) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(128) COLLATE utf8mb4_general_ci NOT NULL,
  `kata_sandi` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `foto_profil` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `telepon` varchar(16) COLLATE utf8mb4_general_ci NOT NULL,
  `level` varchar(32) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`id_akun`, `nama_pengguna`, `email`, `kata_sandi`, `foto_profil`, `telepon`, `level`) VALUES
(1, 'Administrator', 'admin@gmail.com', '$2y$10$HBC8/BpDZQxhEbjxjp9kd.6ux65TD4KwW2KLl/.zopJoaK3IjR1dC', 'default-foto.png', '082353142941', 'Administrator'),
(5, 'Ainun 1', 'ainun17@gmail.com', '$2y$10$vBoHN0.B.kdssodHLKThkOkb13m9WaYrtvSyMA4XSbV4qGQ3iINQ6', 'Cici_Whimsical_Carnival_Skin.jpg', '085349309042', 'Karyawan'),
(7, 'Dokter', 'dokter@gmail.com', '$2y$10$q0Eak0Lo9SRW66Ffn/4p0.30fAfuQljsAND3G1v1O2oILAD9HiQXy', 'default-foto.png', '085214557788', 'Dokter');

-- --------------------------------------------------------

--
-- Table structure for table `kas_keluar`
--

CREATE TABLE `kas_keluar` (
  `id_kk` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `keluar_untuk` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_keluar` date NOT NULL,
  `jam_keluar` time NOT NULL,
  `nominal_keluar` int NOT NULL,
  `catatan_keluar` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kas_keluar`
--

INSERT INTO `kas_keluar` (`id_kk`, `keluar_untuk`, `tgl_keluar`, `jam_keluar`, `nominal_keluar`, `catatan_keluar`) VALUES
('KM250719101034', 'Gaji Karyawan', '2025-07-19', '10:10:12', 3400000, 'Gaji karyawan\r\n'),
('KM250720123448', 'Kertas F4', '2025-07-20', '12:34:26', 200000, '');

-- --------------------------------------------------------

--
-- Table structure for table `kas_masuk`
--

CREATE TABLE `kas_masuk` (
  `id_km` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `masuk_dari` varchar(256) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_masuk` date NOT NULL,
  `jam_masuk` time NOT NULL,
  `nominal_masuk` int NOT NULL,
  `catatan_masuk` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kas_masuk`
--

INSERT INTO `kas_masuk` (`id_km`, `masuk_dari`, `tgl_masuk`, `jam_masuk`, `nominal_masuk`, `catatan_masuk`) VALUES
('KM250719095518', 'Kas awal', '2025-07-19', '09:54:57', 100000000, 'Kas awal per tanggal terinput'),
('KM250720123601', 'Kapitasi BPJS', '2025-07-20', '12:35:24', 18000000, 'Kapitasi BPJS Setiap Bulannya');

-- --------------------------------------------------------

--
-- Table structure for table `obat`
--

CREATE TABLE `obat` (
  `id_obat` int NOT NULL,
  `nama_obat` varchar(128) NOT NULL,
  `jenis` varchar(32) NOT NULL,
  `dosis` int NOT NULL,
  `satuan` varchar(4) NOT NULL,
  `penyedia` varchar(128) NOT NULL,
  `efek_samping` text NOT NULL,
  `harga` int NOT NULL,
  `stok` int NOT NULL,
  `aturan_pakai` text NOT NULL,
  `foto_obat` varchar(128) NOT NULL,
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `obat`
--

INSERT INTO `obat` (`id_obat`, `nama_obat`, `jenis`, `dosis`, `satuan`, `penyedia`, `efek_samping`, `harga`, `stok`, `aturan_pakai`, `foto_obat`, `keterangan`) VALUES
(1, 'Fenaren', 'Tablet', 500, 'mg', 'Zenith Pharma', '<p><span class=\"BxUVEf ILfuVd\" lang=\"id\"><span class=\"hgKElc\">sakit perut, sensasi panas di dada (heartburn), mual, kembung, diare atau malah sembelit, pusing, kantuk, atau sakit kepala.</span></span></p>', 14000, 79, '<p><span style=\"color: rgb(51, 51, 51); font-family: Inter;\">orang dewasa dan anak berusia lebih dari 14 tahun dengan dosis 25-50 mg 2-3 kali sehari</span></p>', 'fenaren-0-alodokter.jpg', '<p><br></p>'),
(2, 'Opistan', 'Kapsul', 500, 'mg', 'Opistan', '<p>Tidak ada</p>', 10000, 46, '<p><span style=\"color: rgb(51, 51, 51); font-family: Inter;\">Dosis untuk orang dewasa dan anak-anak di atas 14 tahun, sebanyak tiga kali sehari 500 mg. Sementara itu, untuk lansia dimulai dengan dosis yang lebih rendah dan durasi sesingkat mungkin</span></p>', 'opistan.jpg', '<p style=\"--tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-pan-x: ; --tw-pan-y: ; --tw-pinch-zoom: ; --tw-scroll-snap-strictness: proximity; --tw-gradient-from-position: ; --tw-gradient-via-position: ; --tw-gradient-to-position: ; --tw-ordinal: ; --tw-slashed-zero: ; --tw-numeric-figure: ; --tw-numeric-spacing: ; --tw-numeric-fraction: ; --tw-ring-inset: ; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgb(59 130 246 / .5); --tw-ring-offset-shadow: 0 0 #0000; --tw-ring-shadow: 0 0 #0000; --tw-shadow: 0 0 #0000; --tw-shadow-colored: 0 0 #0000; --tw-blur: ; --tw-brightness: ; --tw-contrast: ; --tw-grayscale: ; --tw-hue-rotate: ; --tw-invert: ; --tw-saturate: ; --tw-sepia: ; --tw-drop-shadow: ; --tw-backdrop-blur: ; --tw-backdrop-brightness: ; --tw-backdrop-contrast: ; --tw-backdrop-grayscale: ; --tw-backdrop-hue-rotate: ; --tw-backdrop-invert: ; --tw-backdrop-opacity: ; --tw-backdrop-saturate: ; --tw-backdrop-sepia: ; --tw-contain-size: ; --tw-contain-layout: ; --tw-contain-paint: ; --tw-contain-style: ; border: 0px; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; outline: 0px; font-family: Inter; vertical-align: baseline; color: rgb(51, 51, 51);\">Obat gusi bengkak adalah Opistan 500 mg 10 Kaplet yang mengandung <a href=\"https://www.halodoc.com/kesehatan/asam-mefenamat\" style=\"--tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-pan-x: ; --tw-pan-y: ; --tw-pinch-zoom: ; --tw-scroll-snap-strictness: proximity; --tw-gradient-from-position: ; --tw-gradient-via-position: ; --tw-gradient-to-position: ; --tw-ordinal: ; --tw-slashed-zero: ; --tw-numeric-figure: ; --tw-numeric-spacing: ; --tw-numeric-fraction: ; --tw-ring-inset: ; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgb(59 130 246 / .5); --tw-ring-offset-shadow: 0 0 #0000; --tw-ring-shadow: 0 0 #0000; --tw-shadow: 0 0 #0000; --tw-shadow-colored: 0 0 #0000; --tw-blur: ; --tw-brightness: ; --tw-contrast: ; --tw-grayscale: ; --tw-hue-rotate: ; --tw-invert: ; --tw-saturate: ; --tw-sepia: ; --tw-drop-shadow: ; --tw-backdrop-blur: ; --tw-backdrop-brightness: ; --tw-backdrop-contrast: ; --tw-backdrop-grayscale: ; --tw-backdrop-hue-rotate: ; --tw-backdrop-invert: ; --tw-backdrop-opacity: ; --tw-backdrop-saturate: ; --tw-backdrop-sepia: ; --tw-contain-size: ; --tw-contain-layout: ; --tw-contain-paint: ; --tw-contain-style: ; border-width: 0px; border-style: solid; border-color: currentcolor; color: rgb(47, 125, 225); text-decoration-line: underline; pointer-events: auto;\">asam mefenamat </a>yang merupakan golongan <em style=\"--tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-pan-x: ; --tw-pan-y: ; --tw-pinch-zoom: ; --tw-scroll-snap-strictness: proximity; --tw-gradient-from-position: ; --tw-gradient-via-position: ; --tw-gradient-to-position: ; --tw-ordinal: ; --tw-slashed-zero: ; --tw-numeric-figure: ; --tw-numeric-spacing: ; --tw-numeric-fraction: ; --tw-ring-inset: ; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgb(59 130 246 / .5); --tw-ring-offset-shadow: 0 0 #0000; --tw-ring-shadow: 0 0 #0000; --tw-shadow: 0 0 #0000; --tw-shadow-colored: 0 0 #0000; --tw-blur: ; --tw-brightness: ; --tw-contrast: ; --tw-grayscale: ; --tw-hue-rotate: ; --tw-invert: ; --tw-saturate: ; --tw-sepia: ; --tw-drop-shadow: ; --tw-backdrop-blur: ; --tw-backdrop-brightness: ; --tw-backdrop-contrast: ; --tw-backdrop-grayscale: ; --tw-backdrop-hue-rotate: ; --tw-backdrop-invert: ; --tw-backdrop-opacity: ; --tw-backdrop-saturate: ; --tw-backdrop-sepia: ; --tw-contain-size: ; --tw-contain-layout: ; --tw-contain-paint: ; --tw-contain-style: ; border-width: 0px; border-style: solid; border-color: currentcolor;\">nonsteroidal anti-inflammatory drugs</em> (NSAID). </p><p style=\"--tw-border-spacing-x: 0; --tw-border-spacing-y: 0; --tw-translate-x: 0; --tw-translate-y: 0; --tw-rotate: 0; --tw-skew-x: 0; --tw-skew-y: 0; --tw-scale-x: 1; --tw-scale-y: 1; --tw-pan-x: ; --tw-pan-y: ; --tw-pinch-zoom: ; --tw-scroll-snap-strictness: proximity; --tw-gradient-from-position: ; --tw-gradient-via-position: ; --tw-gradient-to-position: ; --tw-ordinal: ; --tw-slashed-zero: ; --tw-numeric-figure: ; --tw-numeric-spacing: ; --tw-numeric-fraction: ; --tw-ring-inset: ; --tw-ring-offset-width: 0px; --tw-ring-offset-color: #fff; --tw-ring-color: rgb(59 130 246 / .5); --tw-ring-offset-shadow: 0 0 #0000; --tw-ring-shadow: 0 0 #0000; --tw-shadow: 0 0 #0000; --tw-shadow-colored: 0 0 #0000; --tw-blur: ; --tw-brightness: ; --tw-contrast: ; --tw-grayscale: ; --tw-hue-rotate: ; --tw-invert: ; --tw-saturate: ; --tw-sepia: ; --tw-drop-shadow: ; --tw-backdrop-blur: ; --tw-backdrop-brightness: ; --tw-backdrop-contrast: ; --tw-backdrop-grayscale: ; --tw-backdrop-hue-rotate: ; --tw-backdrop-invert: ; --tw-backdrop-opacity: ; --tw-backdrop-saturate: ; --tw-backdrop-sepia: ; --tw-contain-size: ; --tw-contain-layout: ; --tw-contain-paint: ; --tw-contain-style: ; border: 0px; margin-right: 0px; margin-bottom: 15px; margin-left: 0px; padding: 0px; outline: 0px; font-family: Inter; vertical-align: baseline; color: rgb(51, 51, 51);\">Asam mefenamat bekerja dengan cara menghambat siklooksigenase-1 dan -2 (COX-1 dan -2), sehingga mengakibatkan penurunan laju sintesis prostaglandin dan menunjukkan sifat analgesik, anti-inflamasi serta antipiretik. </p>'),
(3, 'Metrox', 'Tablet', 500, 'mg', 'PT. Benofarm', '<p>Nyeri punggung, kebutaan, pandangan kabur, perubahan pola bicara, \r\nkebingungan, penglihatan berkurang, pusing, depresi, mengantuk, sakit \r\nmata, demam, sakit kepala, mudah marah, kekurangan koordinasi, mual, \r\nkejang, jalan tidak seimbang, cadel, punggung atau leher kaku, kesulitan\r\n berbicara, otot bergetar, lelah dan lemah, muntah, lemah pada tangan \r\natau kaki.</p>', 16000, 34, '<p>Diberikan sesudah makan</p>', 'metrox_500_mg_tablet_1.jpg', ''),
(4, 'Dextaf', 'Tablet', 5, 'mg', 'Balatif', '<p><span class=\"BxUVEf ILfuVd\" lang=\"id\"><span class=\"hgKElc\"><b>Kantuk, pusing, sakit maag, mulut kering, penglihatan kabur, sembelit, sakit kepala, sulit tidur, nafsu makan meningkat</b>.</span></span></p>', 3500, 57, '', '9320185208017.jpeg', ''),
(5, 'Zelona', 'Tablet', 50, 'mg', 'Pabrik Pharmasi Zenith', '<p>Sakit perut atau sakit maag, Mual atau muntah, Diare atau konstipasi, Sakit kepala, Pusing hingga penglihatan kabur<br><br></p>', 6500, 46, '<p>Dikonsumsi sesudah makan</p>', 'zelona-0-alodokter.jpg', ''),
(6, 'Yatrizol', 'Tablet', 500, 'mg', 'Yekatria Farma', '<p>gangguan pengecapan, lidah kasar, gangguan saluran cerna (mual, sakit perut, dan diare), kehilangan nafsu makan, penurunan berat badan, muntah, sakit kepala, pusing.</p>', 29000, 47, '', '25742779674315062.jpeg', ''),
(7, 'Fasidol', 'Tablet', 500, 'mg', 'Ifars', '<p>Sakit kepala, mual, muntah.</p>', 5500, 48, '<p>Sesudah makan</p>', 'fasidol-paracetamol-500-mg-10-kaplet.jpg', ''),
(8, 'Lotharson', 'Tablet', 5, 'mg', 'Nufarindo', '<p><span class=\"BxUVEf ILfuVd\" lang=\"id\"><span class=\"hgKElc\">Gangguan keseimbangan elektrolit, mengantuk, mulut kering, vertigo.</span></span></p>', 2500, 50, '<p>Diminum Setelah makan dan sebelum tidur</p>', 'Screenshot (144).png', '<p><span class=\"BxUVEf ILfuVd\" lang=\"id\"><span class=\"hgKElc\">Gangguan keseimbangan elektrolit, mengantuk, mulut kering, vertigo.</span></span></p>'),
(9, 'Hufanoxil', 'Tablet', 500, 'mg', 'Nufarindo', '<p><span>iritasi lambung, diare</span></p>', 15000, 49, '<p><span>Diminum bersama dengan makanan atau setelah makan</span></p>', '82490e6c-d7fd-43fc-a081-889bdbac15e1.jpg', ''),
(10, 'Flacoid', 'Tablet', 75, 'mg', 'Yekatria Farma', '<p><span class=\"BxUVEf ILfuVd\" lang=\"id\"><span class=\"hgKElc\">Gangguan tidur, pusing, sakit kepala, sakit perut, berat badan bertambah, nafsu makan meningkat.</span></span></p>', 5000, 48, '<p>Dapat diminum sesudah makan</p>', '232461.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id_pasien` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `no_register` varchar(11) COLLATE utf8mb4_general_ci NOT NULL,
  `nik` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `nama` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `tempat_lahir` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_lahir` date NOT NULL,
  `alamat` text COLLATE utf8mb4_general_ci NOT NULL,
  `kontak` varchar(16) COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(128) COLLATE utf8mb4_general_ci NOT NULL,
  `catatan` text COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id_pasien`, `no_register`, `nik`, `nama`, `tempat_lahir`, `tgl_lahir`, `alamat`, `kontak`, `foto`, `catatan`) VALUES
('630320250104213833', '000001', '6303165404100002', 'Zahroh', 'Tapin', '2010-04-14', 'Batang Banyu', '082251846507', 'natsu-dragneel-z3-1366x768.jpg', ''),
('630320250104220001', '000002', '6305015501980001', 'Syarifah Badariah', 'Tapin', '1998-01-15', 'Tungkap', '083151892128', '20150707051907.png', ''),
('630320250105065300', '000003', '6304172607990001', 'Muhammad Arif Rahman', 'Tapin', '1998-08-09', 'Jl. Pantai Atas ', '085349309042', 'BG-MERAH.png', ''),
('630320250110111808', '000004', '6305116503910001', 'Siti Khadijah', 'Tapin', '1991-03-25', 'Batang Banyu', '081534556780', 'BACKGROUND LAPTOP 5.jpg', ''),
('630320250215144132', '000005', '6303165803170001', 'Dhiva Armila', 'Martapura', '2017-03-18', 'Batang Banyu ', '085248266305', 'BACKGROUND LAPTOP 1.jpg', ''),
('630320250215144338', '000006', '6305014710070002', 'Aisyah Humairha', 'Hulu Sungai Tengah', '2007-10-07', 'Jl. A. Yani KM. 92', '085849650137', 'BACKGROUND LAPTOP 1.jpg', ''),
('630320250215144549', '000007', '6305016905940002', 'Widia Astuti', 'Binuang', '1994-05-29', 'Sei Pantung Komp. CBI Blok J No. 5 Kel. Karangan Putih', '085652325367', 'BACKGROUND LAPTOP 1.jpg', ''),
('630320250215144800', '000008', '6305016909640001', 'Zuriani', 'Banda Aceh', '1964-09-29', 'Sei Pantung Komp. Perum Asri Kel. Karangan Putih', '0882019272765', 'BACKGROUND LAPTOP 1.jpg', ''),
('630320250215144915', '000009', '6305011101140002', 'Ahmad Saha', 'Sungkai', '2014-01-11', 'Karangan Putih', '085348612690', 'BACKGROUND LAPTOP 1.jpg', ''),
('630320250215145035', '000010', '6305125803830001', 'Siti Aisyah', 'Tapin', '1983-03-18', 'Desa Kambang Habang Baru', '083853673212', 'BACKGROUND LAPTOP 1.jpg', ''),
('630320250215153003', '000011', '6305016006170001', 'Anisa Fitria Ramadhani', 'Tapin', '2017-06-20', 'Jl. Sarang Burung Kel. Tungkap', '081545078131', 'BACKGROUND LAPTOP 1.jpg', ''),
('630320250720122233', '000012', '6305014808980003', 'Ainun', 'Binuang', '1998-08-08', 'Binuang', '085849650137', 'BACKGROUND LAPTOP 1.jpg', '');

-- --------------------------------------------------------

--
-- Table structure for table `pemeriksaan`
--

CREATE TABLE `pemeriksaan` (
  `id_pemeriksaan` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `id_pasien` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_periksa` date NOT NULL,
  `keluhan` text COLLATE utf8mb4_general_ci NOT NULL,
  `diagnosa` text COLLATE utf8mb4_general_ci NOT NULL,
  `terapi` text COLLATE utf8mb4_general_ci NOT NULL,
  `lainnya` text COLLATE utf8mb4_general_ci NOT NULL,
  `biaya_periksa` int NOT NULL,
  `ditambahkan_oleh` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `ditambahkan_pada` date NOT NULL,
  `diperbarui_oleh` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `diperbarui_pada` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pemeriksaan`
--

INSERT INTO `pemeriksaan` (`id_pemeriksaan`, `id_pasien`, `tgl_periksa`, `keluhan`, `diagnosa`, `terapi`, `lainnya`, `biaya_periksa`, `ditambahkan_oleh`, `ditambahkan_pada`, `diperbarui_oleh`, `diperbarui_pada`) VALUES
('20250215145249', '630320250104220001', '2025-07-12', '<p>Gigi Berlubang</p>', '<p>Karies Dentin 11</p>', 'Tambalan Komposit 11', '', 70000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-12'),
('20250215145523', '630320250105065300', '2025-07-02', '<p>Gigi Berlubang, tidak ada keluhan sakit.</p>', 'Pulpitis 16, Degenerasi Pulpa 36', '<p>Eugenol + Tambalan Sementara 16 | 36</p>', '', 150000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-05'),
('20250215145726', '630320250110111808', '2025-06-02', '<p>Sakit gigi, tambalan lama lepas.</p>', '<p>Periodontitis Kronis 22, Karies Dentin 11</p>', 'Tambalan Komposit 22, 11', '<br>', 45000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-30'),
('20250215152050', '630320250215144132', '2025-02-15', '<p>Gigi Berlubang, sakit gigi saat makan.</p>', '<p>Pulpitis</p>', 'Eugenol + Tambalan Sementara', '<br>', 300000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-30'),
('20250215152240', '630320250215144338', '2025-02-15', '<p>Sakit gigi, hari ini masih sakit, belum pernah dirawat.</p>', '<p>Degenerasi Pulpa 46</p>', '<p>Exodontia 46</p>', '<br>', 0, 'Administrator', '2025-02-15', 'Administrator', '2025-02-15'),
('20250215152347', '630320250215144549', '2025-02-15', '<p>Gigi berlubang didepan, belum pernah dirawat.</p>', '<p>Karies Dentin&nbsp;</p>', '<p>Tambalan Komposit</p>', '<br>', 500000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-30'),
('20250215152547', '630320250215144800', '2025-02-15', '<p>Gigi Berlubang, nyeri / ngilu.</p>', '<p>Karies Sementum</p>', '<p>Tambalan Komposit</p>', '', 300000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-30'),
('20250215152649', '630320250215144915', '2024-04-05', '<p>Sakit gigi kurang lebih 1 minggu, gigi berlubang, belum pernah dirawat.</p>', '<p>Pulpitis 36</p>', '<p>Eugenol + Tambalan Sementara 36</p>', '<p>R/- Fasidol 3 x 1</p>', 0, 'Administrator', '2025-02-15', 'Administrator', '2025-02-15'),
('20250215152806', '630320250215145035', '0005-02-15', '<p>Sakit gigi kurang lebih 2 minggu, sudah diberi obat, belum pernah dirawat.</p>', '<p>Pulpitis</p>', '<p>Eugenol + Tambalan Sementara</p>', '', 100000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-30'),
('20250215153101', '630320250215153003', '2025-02-15', '<p>Gigi tumbuh berlapis, pasien sudah pernah cabut gigi.</p>', '<p>Persistensi</p>', '<p>Exodontia</p>', '', 100000, 'Administrator', '2025-02-15', 'Administrator', '2025-07-30'),
('20250720122333', '630320250720122233', '2025-07-20', '<p>Sakit gigi, gigi ngilu saat kena makanan atau minuman dingin.</p>', '<p>Periodontitis Kronis</p>', '<p>Pemeriksaan gigi pasien</p>', '', 250000, 'Administrator', '2025-07-20', 'Administrator', '2025-07-20'),
('20250720124746', '630320250215144915', '2025-07-20', '<p>Sakit gigi, gigi berlubang</p>', 'Degenerasi Pulpa', '<p>Eugenol + Tambalan Sementara</p>', '', 250000, 'Dokter', '2025-07-20', 'Dokter', '2025-07-20'),
('20250721024331', '630320250215144800', '2025-07-21', '<p>Gusi bengkak sudah seminggu</p>', '<p>Abses periapikal with sinus</p>', '<p>Pemeriksaan gigi pasien</p>', '', 100000, 'Administrator', '2025-07-21', 'Administrator', '2025-07-21'),
('20250721063140', '630320250720122233', '2025-07-21', 'Ingin membersihkan karang gigi', '<p>Gingivitis Kronis</p>', '<p>Scalling Rahang Atas | Rahang Bawah</p>', '', 300000, 'Administrator', '2025-07-21', 'Administrator', '2025-07-21'),
('20250730113914', '630320250720122233', '2025-07-30', 'Gusi bengkak, sakit sudah 1 minggu', '<p>Abses Periapikal Dengan Sinus</p>', '<p>Pemeriksaan gigi pasien</p>', '', 200000, 'Administrator', '2025-07-30', 'Administrator', '2025-07-30');

-- --------------------------------------------------------

--
-- Table structure for table `penebusan_obat`
--

CREATE TABLE `penebusan_obat` (
  `id_po` int NOT NULL,
  `id_obat` int NOT NULL,
  `id_pemeriksaan` varchar(32) NOT NULL,
  `status_po` varchar(8) NOT NULL,
  `jumlah_keluar` int NOT NULL,
  `tgl_keluar` date NOT NULL,
  `catatan_po` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `penebusan_obat`
--

INSERT INTO `penebusan_obat` (`id_po`, `id_obat`, `id_pemeriksaan`, `status_po`, `jumlah_keluar`, `tgl_keluar`, `catatan_po`) VALUES
(17, 3, '20250215152240', '', 1, '2025-02-15', ''),
(18, 10, '20250215152240', '', 1, '2025-02-15', ''),
(19, 4, '20250215152240', '', 1, '2025-02-15', ''),
(20, 7, '20250215152649', '', 1, '2025-02-15', ''),
(21, 1, '20250215152547', '', 1, '2025-02-15', ''),
(22, 2, '20250215152547', '', 1, '2025-02-15', ''),
(23, 6, '20250215152547', '', 1, '2025-02-15', ''),
(24, 5, '20250215153101', '', 1, '2025-02-15', ''),
(25, 1, '20250215145249', '', 2, '2025-07-05', ''),
(26, 2, '20250215145523', '', 1, '2025-07-02', ''),
(27, 3, '20250720122333', '', 1, '2025-07-20', ''),
(28, 4, '20250720122333', '', 1, '2025-07-20', ''),
(29, 9, '20250720122333', '', 1, '2025-07-20', ''),
(30, 1, '20250720122333', '', 0, '2025-07-20', ''),
(31, 1, '20250720124746', '', 1, '2025-07-20', ''),
(32, 3, '20250721024331', '', 1, '2025-07-21', ''),
(33, 6, '20250721024331', '', 1, '2025-07-21', ''),
(34, 1, '20250721024331', '', 1, '2025-07-21', ''),
(35, 5, '20250721063140', '', 1, '2025-07-21', ''),
(36, 3, '20250730113914', '', 1, '2025-07-30', ''),
(37, 2, '20250730113914', '', 1, '2025-07-30', ''),
(38, 5, '20250730113914', '', 1, '2025-07-30', '');

--
-- Triggers `penebusan_obat`
--
DELIMITER $$
CREATE TRIGGER `obat_ditebus` AFTER INSERT ON `penebusan_obat` FOR EACH ROW BEGIN
UPDATE obat SET stok = stok-NEW.jumlah_keluar
WHERE id_obat = NEW.id_obat;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `restock_obat`
--

CREATE TABLE `restock_obat` (
  `id_ro` int NOT NULL,
  `id_obat` int NOT NULL,
  `status_ro` varchar(16) NOT NULL,
  `jumlah` int NOT NULL,
  `tgl_masuk` date NOT NULL,
  `catatan_ro` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `restock_obat`
--

INSERT INTO `restock_obat` (`id_ro`, `id_obat`, `status_ro`, `jumlah`, `tgl_masuk`, `catatan_ro`) VALUES
(1, 1, 'Batal', 4, '2025-07-20', 'Oke'),
(2, 4, 'Konfirmasi', 10, '2025-07-20', 'Oke'),
(3, 1, 'Konfirmasi', 50, '2025-07-20', ''),
(4, 1, 'Konfirmasi', 50, '0000-00-00', ''),
(5, 1, 'Konfirmasi', 70, '0000-00-00', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id_akun`),
  ADD KEY `id_level` (`level`);

--
-- Indexes for table `kas_keluar`
--
ALTER TABLE `kas_keluar`
  ADD PRIMARY KEY (`id_kk`);

--
-- Indexes for table `kas_masuk`
--
ALTER TABLE `kas_masuk`
  ADD PRIMARY KEY (`id_km`);

--
-- Indexes for table `obat`
--
ALTER TABLE `obat`
  ADD PRIMARY KEY (`id_obat`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id_pasien`);

--
-- Indexes for table `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD PRIMARY KEY (`id_pemeriksaan`),
  ADD KEY `id_pasien` (`id_pasien`);

--
-- Indexes for table `penebusan_obat`
--
ALTER TABLE `penebusan_obat`
  ADD PRIMARY KEY (`id_po`),
  ADD KEY `id_obat` (`id_obat`);

--
-- Indexes for table `restock_obat`
--
ALTER TABLE `restock_obat`
  ADD PRIMARY KEY (`id_ro`),
  ADD KEY `id_obat` (`id_obat`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `id_akun` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `obat`
--
ALTER TABLE `obat`
  MODIFY `id_obat` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `penebusan_obat`
--
ALTER TABLE `penebusan_obat`
  MODIFY `id_po` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `restock_obat`
--
ALTER TABLE `restock_obat`
  MODIFY `id_ro` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pemeriksaan`
--
ALTER TABLE `pemeriksaan`
  ADD CONSTRAINT `pemeriksaan_ibfk_1` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON UPDATE CASCADE;

--
-- Constraints for table `penebusan_obat`
--
ALTER TABLE `penebusan_obat`
  ADD CONSTRAINT `penebusan_obat_ibfk_1` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id_obat`) ON UPDATE CASCADE;

--
-- Constraints for table `restock_obat`
--
ALTER TABLE `restock_obat`
  ADD CONSTRAINT `restock_obat_ibfk_1` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id_obat`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
