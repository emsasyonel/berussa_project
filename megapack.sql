-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 15, 2025 at 06:28 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `megapack`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `kullanici_adi` varchar(255) NOT NULL,
  `sifre` varchar(255) NOT NULL,
  `isim` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `kullanici_adi`, `sifre`, `isim`) VALUES
(1, 'admin', '$2y$10$dyHWD2fMtFeyCHc2B0RmAO2fZzqmH96fXRQTk28oQfghlvVCZf1Xe', 'Yönetici'),
(2, 'editor', '$2y$10$FlUZii6731dCJjDMgTL0kObth/KKXQIskv5PkoDpVYsEygCAeOsTC', 'Editör');

-- --------------------------------------------------------

--
-- Table structure for table `aksesuarlar`
--

CREATE TABLE `aksesuarlar` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL,
  `kod` varchar(255) NOT NULL,
  `resim` varchar(500) NOT NULL,
  `malzeme` varchar(255) NOT NULL,
  `dis_boyutlar` varchar(255) NOT NULL,
  `ic_boyutlar` varchar(255) NOT NULL,
  `renk` varchar(255) NOT NULL,
  `kullanim_alani` varchar(255) NOT NULL,
  `brosur` varchar(255) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `resim3` varchar(500) NOT NULL,
  `resim4` varchar(500) NOT NULL,
  `genel_bilgi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `isim`) VALUES
(1, 'kasalar'),
(2, 'kapaklar'),
(3, 'konteyner'),
(4, 'palet'),
(5, 'mobil_rack'),
(6, 'aksesuarlar');

-- --------------------------------------------------------

--
-- Table structure for table `haberler`
--

CREATE TABLE `haberler` (
  `id` int(11) NOT NULL,
  `haber_basligi` varchar(255) NOT NULL,
  `summary` text NOT NULL,
  `content` longtext NOT NULL,
  `resim` varchar(100) NOT NULL,
  `created_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `haberler`
--

INSERT INTO `haberler` (`id`, `haber_basligi`, `summary`, `content`, `resim`, `created_time`) VALUES
(5, 'Yeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri Tanıtıldı', 'vmoaenvoearnvoeavo', 'vmoaenvoearnvoeavo vmoaenv oearnvoeavovm oaenvoearnvoeavovmoa envoearnvoeavovmoaen voearnvoea vovmoaenvo earnvoeavovmoaenvoearnvoeav ovmoaenvoearnvoeavovmoae nvoearnvo eavovmoae nvoear nvoeavov moaenvoearnv oeavovmoaenvoearnv oeavovmoaenvoe arnvoeavov moaenvoe arnvoeavov moaen voea rnvoe avovmoaenvoearnvoeavo', 'uploads_image/1.png', '2025-05-08 07:43:50'),
(8, 'Yeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri Tanıtıldı', 'Yeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri Tanıtıldı', 'Yeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri TanıtıldıYeni Nesil Geri Dönüştürülebilir Plastik Kasa Sistemleri Tanıtıldı', 'uploads_image/Ekran görüntüsü 2025-05-07 133844.png', '2025-05-09 05:57:27');

-- --------------------------------------------------------

--
-- Table structure for table `kapaklar`
--

CREATE TABLE `kapaklar` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL,
  `kod` varchar(255) NOT NULL,
  `resim` varchar(255) NOT NULL,
  `malzeme` varchar(255) NOT NULL,
  `dis_boyutlar` varchar(255) NOT NULL,
  `ic_boyutlar` varchar(255) NOT NULL,
  `renk` varchar(255) NOT NULL,
  `kullanim_alani` varchar(255) NOT NULL,
  `brosur` varchar(255) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `resim3` varchar(500) NOT NULL,
  `resim4` varchar(500) NOT NULL,
  `genel_bilgi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kapaklar`
--

INSERT INTO `kapaklar` (`id`, `isim`, `kod`, `resim`, `malzeme`, `dis_boyutlar`, `ic_boyutlar`, `renk`, `kullanim_alani`, `brosur`, `resim2`, `resim3`, `resim4`, `genel_bilgi`) VALUES
(1, 'Plastik Kapak FLC Dust Cover ', '(KPK - 121050)', 'uploads_image/plastik_kapak_1.jpg', 'Yüksek kaliteli plastik', '', '1200 x 1000 x 50 mm', 'Beyaz', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/plastik_kapak_1.jpg', 'uploads_image/plastik_kapak_1.jpg', 'uploads_image/plastik_kasa_1.png', 'Dayanıklı plastikten üretilen kapaklarımız, taşıma ve depolama süreçlerinde maksimum koruma sağlamak amacıyla tasarlanmıştır. Farklı sektörlerde kullanılmak üzere geliştirilen bu kapaklar, ürünlerin dış etkenlerden korunmasına yardımcı olurken, taşıma sırasında oluşabilecek kirlenme ve zarar riskini minimuma indirir.\r\n\r\nYüksek kaliteli hammadde kullanımı sayesinde, zorlu çevresel koşullarda bile formunu koruyarak uzun ömürlü kullanım imkânı sunar. Darbelere, neme ve kimyasallara karşı dirençli yapısı sayesinde endüstriyel alanlardan gıda ve tarım sektörüne kadar geniş bir kullanım alanı sağlar.\r\n\r\nErgonomik yapısı, kolay yerleştirilebilir ve güvenli kapanabilir tasarımı ile operasyonel süreçlerde iş verimliliğini artırır. Hafifliği sayesinde taşıma kolaylığı sunarken, sağlam yapısıyla ürünlerin üzerine gelen yükleri eşit şekilde dağıtarak içeriği korur.\r\n\r\nHijyenik kullanım imkânı sunan kapaklarımız, özellikle hassas ürünlerin korunması gereken sektörlerde tercih edilmektedir. Temizlenmesi kolay yapısı ve yüzey özellikleri, hijyen standartlarına uygunluğu destekler.\r\n\r\nİhtiyaca göre farklı renk, form ve özelliklerde üretilebilen kapaklarımız, modüler yapısıyla firmalara esneklik sağlar. Bu sayede üretimden sevkiyata kadar her aşamada maksimum uyum ve koruma elde edilir.\r\n\r\nÜrünlerinizin değerini artıran, lojistik süreçlerinizi güvence altına alan plastik kapak çözümlerimizle, iş süreçlerinize katkı sunmaya devam ediyoruz.'),
(2, 'KLT Plastik Kapak 1210 ', '(KPK - 121067)', 'uploads_image/plastik_kapak_2.jpg', 'Yüksek kaliteli plastik', '1204 x 1006 x 67 mm', '', 'Mavi', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/plastik_kapak_2.jpg', 'uploads_image/plastik_kapak_2.jpg', 'uploads_image/plastik_kasa_1.png', 'Dayanıklı plastikten üretilen kapaklarımız, taşıma ve depolama süreçlerinde maksimum koruma sağlamak amacıyla tasarlanmıştır. Farklı sektörlerde kullanılmak üzere geliştirilen bu kapaklar, ürünlerin dış etkenlerden korunmasına yardımcı olurken, taşıma sırasında oluşabilecek kirlenme ve zarar riskini minimuma indirir.\r\n\r\nYüksek kaliteli hammadde kullanımı sayesinde, zorlu çevresel koşullarda bile formunu koruyarak uzun ömürlü kullanım imkânı sunar. Darbelere, neme ve kimyasallara karşı dirençli yapısı sayesinde endüstriyel alanlardan gıda ve tarım sektörüne kadar geniş bir kullanım alanı sağlar.\r\n\r\nErgonomik yapısı, kolay yerleştirilebilir ve güvenli kapanabilir tasarımı ile operasyonel süreçlerde iş verimliliğini artırır. Hafifliği sayesinde taşıma kolaylığı sunarken, sağlam yapısıyla ürünlerin üzerine gelen yükleri eşit şekilde dağıtarak içeriği korur.\r\n\r\nHijyenik kullanım imkânı sunan kapaklarımız, özellikle hassas ürünlerin korunması gereken sektörlerde tercih edilmektedir. Temizlenmesi kolay yapısı ve yüzey özellikleri, hijyen standartlarına uygunluğu destekler.\r\n\r\nİhtiyaca göre farklı renk, form ve özelliklerde üretilebilen kapaklarımız, modüler yapısıyla firmalara esneklik sağlar. Bu sayede üretimden sevkiyata kadar her aşamada maksimum uyum ve koruma elde edilir.\r\n\r\nÜrünlerinizin değerini artıran, lojistik süreçlerinizi güvence altına alan plastik kapak çözümlerimizle, iş süreçlerinize katkı sunmaya devam ediyoruz.');

-- --------------------------------------------------------

--
-- Table structure for table `kasalar`
--

CREATE TABLE `kasalar` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL,
  `kod` varchar(255) NOT NULL,
  `resim` varchar(500) NOT NULL,
  `malzeme` varchar(255) NOT NULL,
  `dis_boyutlar` varchar(255) NOT NULL,
  `ic_boyutlar` varchar(255) NOT NULL,
  `renk` varchar(255) NOT NULL,
  `kullanim_alani` varchar(255) NOT NULL,
  `brosur` varchar(255) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `resim3` varchar(500) NOT NULL,
  `resim4` varchar(500) NOT NULL,
  `genel_bilgi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasalar`
--

INSERT INTO `kasalar` (`id`, `isim`, `kod`, `resim`, `malzeme`, `dis_boyutlar`, `ic_boyutlar`, `renk`, `kullanim_alani`, `brosur`, `resim2`, `resim3`, `resim4`, `genel_bilgi`) VALUES
(1, 'Plastik Kasa ', '(KLT - 6429)', 'uploads_image/plastik_kasa_1.png', 'Yüksek kaliteli plastik', '594 x 396 x 280 mm', '541,5 x 358 x 262 mm', 'Mavi', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/plastik_kasa_1.png', 'uploads_image/plastik_kasa_1.png', 'uploads_image/plastik_kasa_1.png', 'Yüksek kaliteli plastikten üretilen taşıma kasalarımız, zorlu çalışma koşullarına karşı maksimum dayanıklılık ve uzun ömürlü kullanım sağlamak amacıyla tasarlanmıştır. Endüstriyel üretimden tarım ve gıda sektörüne kadar geniş bir kullanım alanına hitap eden bu ürünler, hem lojistik hem de depolama süreçlerinde verimliliği artırır.\r\n\r\nÜretiminde kullanılan sağlam ve esnek plastik malzeme, darbelere karşı direnç göstererek ürünlerin güvenli bir şekilde taşınmasını mümkün kılar. Bu yapı sayesinde taşıma sırasında deformasyon riski minimize edilir, ürünlerinizin bütünlüğü korunur.\r\n\r\nKullanım kolaylığı sunan ergonomik tasarımlar, operasyonel süreçlerde hız ve düzen kazandırır. Hafif yapısına rağmen taşıma kapasitesi yüksek olan plastik kasalarımız, istiflenebilir özellikleri sayesinde alandan tasarruf etmenizi sağlar.\r\n\r\nGıda ile temasa uygun hammaddelerle üretilen seçeneklerimiz, hijyen standartlarına uygunluk açısından da tercih edilmektedir. Ayrıca, ürünlerimiz renk çeşitliliği ile depo ve üretim alanlarında kodlama yaparak kategori ayrımı kolaylığı sunar.\r\n\r\nFirmamız, standart modellerin yanı sıra müşteriye özel tasarım ve üretim hizmetleri de sunmaktadır. İhtiyacınıza uygun ölçü, özellik ve renklerde ürün geliştirerek iş süreçlerinize en uygun çözümleri sağlamayı hedefliyoruz.\r\n\r\nKalite, dayanıklılık ve müşteri memnuniyetini ön planda tutarak ürettiğimiz plastik kasalarımızla, taşıma ve depolama ihtiyaçlarınıza değer katıyoruz.'),
(2, 'Plastik Kasa', '(KLT - 4315)', 'uploads_image/plastik_kasa_2.jpg', 'Yüksek kaliteli plastik', '396 x 297 x 147,5 mm', '344 x 260 x 129,5 mm', 'Mavi', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/plastik_kasa_2.jpg', 'uploads_image/plastik_kasa_2.jpg', 'uploads_image/plastik_kasa_1.png', 'Yüksek kaliteli plastikten üretilen taşıma kasalarımız, zorlu çalışma koşullarına karşı maksimum dayanıklılık ve uzun ömürlü kullanım sağlamak amacıyla tasarlanmıştır. Endüstriyel üretimden tarım ve gıda sektörüne kadar geniş bir kullanım alanına hitap eden bu ürünler, hem lojistik hem de depolama süreçlerinde verimliliği artırır.\r\n\r\nÜretiminde kullanılan sağlam ve esnek plastik malzeme, darbelere karşı direnç göstererek ürünlerin güvenli bir şekilde taşınmasını mümkün kılar. Bu yapı sayesinde taşıma sırasında deformasyon riski minimize edilir, ürünlerinizin bütünlüğü korunur.\r\n\r\nKullanım kolaylığı sunan ergonomik tasarımlar, operasyonel süreçlerde hız ve düzen kazandırır. Hafif yapısına rağmen taşıma kapasitesi yüksek olan plastik kasalarımız, istiflenebilir özellikleri sayesinde alandan tasarruf etmenizi sağlar.\r\n\r\nGıda ile temasa uygun hammaddelerle üretilen seçeneklerimiz, hijyen standartlarına uygunluk açısından da tercih edilmektedir. Ayrıca, ürünlerimiz renk çeşitliliği ile depo ve üretim alanlarında kodlama yaparak kategori ayrımı kolaylığı sunar.\r\n\r\nFirmamız, standart modellerin yanı sıra müşteriye özel tasarım ve üretim hizmetleri de sunmaktadır. İhtiyacınıza uygun ölçü, özellik ve renklerde ürün geliştirerek iş süreçlerinize en uygun çözümleri sağlamayı hedefliyoruz.\r\n\r\nKalite, dayanıklılık ve müşteri memnuniyetini ön planda tutarak ürettiğimiz plastik kasalarımızla, taşıma ve depolama ihtiyaçlarınıza değer katıyoruz.'),
(3, 'Plastik Kasa', '(KLT - 4280)', 'uploads_image/plastik_kasa_3.jpg', 'Yüksek kaliteli plastik', '396 x 297 x 280 mm', '346 x 261 x 262 mm', 'Mavi', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/plastik_kasa_3.jpg', 'uploads_image/plastik_kasa_3.jpg', 'uploads_image/plastik_kasa_1.png', 'Yüksek kaliteli plastikten üretilen taşıma kasalarımız, zorlu çalışma koşullarına karşı maksimum dayanıklılık ve uzun ömürlü kullanım sağlamak amacıyla tasarlanmıştır. Endüstriyel üretimden tarım ve gıda sektörüne kadar geniş bir kullanım alanına hitap eden bu ürünler, hem lojistik hem de depolama süreçlerinde verimliliği artırır.\r\n\r\nÜretiminde kullanılan sağlam ve esnek plastik malzeme, darbelere karşı direnç göstererek ürünlerin güvenli bir şekilde taşınmasını mümkün kılar. Bu yapı sayesinde taşıma sırasında deformasyon riski minimize edilir, ürünlerinizin bütünlüğü korunur.\r\n\r\nKullanım kolaylığı sunan ergonomik tasarımlar, operasyonel süreçlerde hız ve düzen kazandırır. Hafif yapısına rağmen taşıma kapasitesi yüksek olan plastik kasalarımız, istiflenebilir özellikleri sayesinde alandan tasarruf etmenizi sağlar.\r\n\r\nGıda ile temasa uygun hammaddelerle üretilen seçeneklerimiz, hijyen standartlarına uygunluk açısından da tercih edilmektedir. Ayrıca, ürünlerimiz renk çeşitliliği ile depo ve üretim alanlarında kodlama yaparak kategori ayrımı kolaylığı sunar.\r\n\r\nFirmamız, standart modellerin yanı sıra müşteriye özel tasarım ve üretim hizmetleri de sunmaktadır. İhtiyacınıza uygun ölçü, özellik ve renklerde ürün geliştirerek iş süreçlerinize en uygun çözümleri sağlamayı hedefliyoruz.\r\n\r\nKalite, dayanıklılık ve müşteri memnuniyetini ön planda tutarak ürettiğimiz plastik kasalarımızla, taşıma ve depolama ihtiyaçlarınıza değer katıyoruz.'),
(4, 'Katlanabilir Plastik Kasa', '(KLT - 803580)', 'uploads_image/katlanabilir_plastik_kasa_1.jpg', 'Yüksek kaliteli plastik', '800 x 350 x 813 mm', '1230 x 830 x 975 mm', 'Siyah & Gri', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/katlanabilir_plastik_kasa_1.jpg', 'uploads_image/katlanabilir_plastik_kasa_1.jpg', 'uploads_image/katlanabilir_plastik_kasa_1.jpg', 'Yüksek kaliteli plastikten üretilen taşıma kasalarımız, zorlu çalışma koşullarına karşı maksimum dayanıklılık ve uzun ömürlü kullanım sağlamak amacıyla tasarlanmıştır. Endüstriyel üretimden tarım ve gıda sektörüne kadar geniş bir kullanım alanına hitap eden bu ürünler, hem lojistik hem de depolama süreçlerinde verimliliği artırır.\r\n\r\nÜretiminde kullanılan sağlam ve esnek plastik malzeme, darbelere karşı direnç göstererek ürünlerin güvenli bir şekilde taşınmasını mümkün kılar. Bu yapı sayesinde taşıma sırasında deformasyon riski minimize edilir, ürünlerinizin bütünlüğü korunur.\r\n\r\nKullanım kolaylığı sunan ergonomik tasarımlar, operasyonel süreçlerde hız ve düzen kazandırır. Hafif yapısına rağmen taşıma kapasitesi yüksek olan plastik kasalarımız, istiflenebilir özellikleri sayesinde alandan tasarruf etmenizi sağlar.\r\n\r\nGıda ile temasa uygun hammaddelerle üretilen seçeneklerimiz, hijyen standartlarına uygunluk açısından da tercih edilmektedir. Ayrıca, ürünlerimiz renk çeşitliliği ile depo ve üretim alanlarında kodlama yaparak kategori ayrımı kolaylığı sunar.\r\n\r\nFirmamız, standart modellerin yanı sıra müşteriye özel tasarım ve üretim hizmetleri de sunmaktadır. İhtiyacınıza uygun ölçü, özellik ve renklerde ürün geliştirerek iş süreçlerinize en uygun çözümleri sağlamayı hedefliyoruz.\r\n\r\nKalite, dayanıklılık ve müşteri memnuniyetini ön planda tutarak ürettiğimiz plastik kasalarımızla, taşıma ve depolama ihtiyaçlarınıza değer katıyoruz.');

-- --------------------------------------------------------

--
-- Table structure for table `konteyner`
--

CREATE TABLE `konteyner` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL,
  `kod` varchar(255) NOT NULL,
  `resim` varchar(500) NOT NULL,
  `malzeme` varchar(255) NOT NULL,
  `dis_boyutlar` varchar(255) NOT NULL,
  `ic_boyutlar` varchar(255) NOT NULL,
  `renk` varchar(255) NOT NULL,
  `kullanim_alani` varchar(255) NOT NULL,
  `brosur` varchar(255) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `resim3` varchar(500) NOT NULL,
  `resim4` varchar(500) NOT NULL,
  `genel_bilgi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `konteyner`
--

INSERT INTO `konteyner` (`id`, `isim`, `kod`, `resim`, `malzeme`, `dis_boyutlar`, `ic_boyutlar`, `renk`, `kullanim_alani`, `brosur`, `resim2`, `resim3`, `resim4`, `genel_bilgi`) VALUES
(1, 'FLC Katlanabilir Konteyner ', '(FLC - 121097)', 'uploads_image/katlanabilir_konteyner_1.jpg', 'Yüksek kaliteli plastik', '1200 x 1000 x 975 mm', '', 'Beyaz & Siyah', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/katlanabilir_konteyner_1.jpg', 'uploads_image/katlanabilir_konteyner_1.jpg', 'uploads_image/plastik_kasa_1.png', 'Katlanabilir plastik konteynerler, modern lojistik süreçlerinin vazgeçilmez çözüm ortakları arasında yer almaktadır. Yüksek kaliteli plastikten üretilmiş bu ürünler, hem taşıma hem de depolama süreçlerinde maksimum verimlilik sağlamayı hedefler. Sağlam yapıları sayesinde uzun süreli kullanım sunarken, katlanabilir özellikleri sayesinde boşta olduklarında minimum alan kaplar ve nakliye maliyetlerini ciddi oranda azaltır.\r\n\r\nModüler tasarımları, ürünlerin istiflenmesini kolaylaştırır ve depolama alanlarını daha verimli kullanmaya olanak tanır. Bu özellik, özellikle lojistik, otomotiv, gıda, tarım ve endüstriyel sektörlerde faaliyet gösteren firmalar için büyük bir avantaj sağlar. Konteynerler, darbelere, nem ve sıcaklık değişimlerine karşı yüksek direnç göstererek içindeki ürünlerin güvenli bir şekilde taşınmasını sağlar.\r\n\r\nKullanıcı dostu menteşe ve kilit sistemleri sayesinde kolayca açılıp kapanabilen bu konteynerler, operasyonel süreçlerde zaman ve iş gücünden tasarruf sağlar. Hafif ancak son derece dayanıklı yapısıyla elle veya forklift ile taşımaya uygundur. Ergonomik tasarımları sayesinde operatörlerin işini kolaylaştırır ve iş kazalarının önüne geçmeye yardımcı olur.\r\n\r\nHijyenik yüzeyleri, kolay temizlenebilir yapısıyla birleşerek özellikle gıda ve medikal sektörlerinde güvenle kullanılmalarını sağlar. Aynı zamanda geri dönüştürülebilir malzeme yapısı sayesinde çevre dostu bir alternatif sunar; sürdürülebilir lojistik çözümler arayan firmalar için ideal tercihtir.\r\n\r\nKatlanabilir konteynerler, farklı sektörlerin ihtiyaçlarına göre renk, yapı ve donanım seçenekleriyle özelleştirilebilir. Bu sayede işletmelere maksimum esneklik ve entegrasyon imkânı sağlar. Depolama, taşıma ve lojistik süreçlerinde maliyetleri azaltmak ve operasyonel verimliliği artırmak isteyen tüm işletmeler için ideal bir çözümdür.'),
(2, 'ETA FLC Konteyner ', '(FLC - 101253)', 'uploads_image/konteyner_2.jpg', 'Yüksek kaliteli plastik', '1000 x 1200 x 53 mm', '', 'Gri & Mavi & Beyaz', 'Endüstriyel, tarım ve gıda sektörü', 'pdf/heapsort.pdf\"', 'uploads_image/konteyner_2.jpg', 'uploads_image/konteyner_2.jpg', 'uploads_image/plastik_kasa_1.png', 'Katlanabilir plastik konteynerler, modern lojistik süreçlerinin vazgeçilmez çözüm ortakları arasında yer almaktadır. Yüksek kaliteli plastikten üretilmiş bu ürünler, hem taşıma hem de depolama süreçlerinde maksimum verimlilik sağlamayı hedefler. Sağlam yapıları sayesinde uzun süreli kullanım sunarken, katlanabilir özellikleri sayesinde boşta olduklarında minimum alan kaplar ve nakliye maliyetlerini ciddi oranda azaltır.\r\n\r\nModüler tasarımları, ürünlerin istiflenmesini kolaylaştırır ve depolama alanlarını daha verimli kullanmaya olanak tanır. Bu özellik, özellikle lojistik, otomotiv, gıda, tarım ve endüstriyel sektörlerde faaliyet gösteren firmalar için büyük bir avantaj sağlar. Konteynerler, darbelere, nem ve sıcaklık değişimlerine karşı yüksek direnç göstererek içindeki ürünlerin güvenli bir şekilde taşınmasını sağlar.\r\n\r\nKullanıcı dostu menteşe ve kilit sistemleri sayesinde kolayca açılıp kapanabilen bu konteynerler, operasyonel süreçlerde zaman ve iş gücünden tasarruf sağlar. Hafif ancak son derece dayanıklı yapısıyla elle veya forklift ile taşımaya uygundur. Ergonomik tasarımları sayesinde operatörlerin işini kolaylaştırır ve iş kazalarının önüne geçmeye yardımcı olur.\r\n\r\nHijyenik yüzeyleri, kolay temizlenebilir yapısıyla birleşerek özellikle gıda ve medikal sektörlerinde güvenle kullanılmalarını sağlar. Aynı zamanda geri dönüştürülebilir malzeme yapısı sayesinde çevre dostu bir alternatif sunar; sürdürülebilir lojistik çözümler arayan firmalar için ideal tercihtir.\r\n\r\nKatlanabilir konteynerler, farklı sektörlerin ihtiyaçlarına göre renk, yapı ve donanım seçenekleriyle özelleştirilebilir. Bu sayede işletmelere maksimum esneklik ve entegrasyon imkânı sağlar. Depolama, taşıma ve lojistik süreçlerinde maliyetleri azaltmak ve operasyonel verimliliği artırmak isteyen tüm işletmeler için ideal bir çözümdür.');

-- --------------------------------------------------------

--
-- Table structure for table `mobil_rack`
--

CREATE TABLE `mobil_rack` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL,
  `kod` varchar(255) NOT NULL,
  `resim` varchar(500) NOT NULL,
  `malzeme` varchar(255) NOT NULL,
  `dis_boyutlar` varchar(255) NOT NULL,
  `ic_boyutlar` varchar(255) NOT NULL,
  `renk` varchar(255) NOT NULL,
  `kullanim_alani` varchar(255) NOT NULL,
  `brosur` varchar(255) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `resim3` varchar(500) NOT NULL,
  `resim4` varchar(500) NOT NULL,
  `genel_bilgi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `palet`
--

CREATE TABLE `palet` (
  `id` int(11) NOT NULL,
  `isim` varchar(255) NOT NULL,
  `kod` varchar(255) NOT NULL,
  `resim` varchar(500) NOT NULL,
  `malzeme` varchar(255) NOT NULL,
  `dis_boyutlar` varchar(255) NOT NULL,
  `ic_boyutlar` varchar(255) NOT NULL,
  `renk` varchar(255) NOT NULL,
  `kullanim_alani` varchar(255) NOT NULL,
  `brosur` varchar(255) NOT NULL,
  `resim2` varchar(500) NOT NULL,
  `resim3` varchar(500) NOT NULL,
  `resim4` varchar(500) NOT NULL,
  `genel_bilgi` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sirket_kurulus_yili`
--

CREATE TABLE `sirket_kurulus_yili` (
  `id` int(11) NOT NULL,
  `kurulus_yili` year(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sirket_kurulus_yili`
--

INSERT INTO `sirket_kurulus_yili` (`id`, `kurulus_yili`) VALUES
(1, '2017');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kullanici_adi` (`kullanici_adi`);

--
-- Indexes for table `aksesuarlar`
--
ALTER TABLE `aksesuarlar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `haberler`
--
ALTER TABLE `haberler`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kapaklar`
--
ALTER TABLE `kapaklar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kasalar`
--
ALTER TABLE `kasalar`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `konteyner`
--
ALTER TABLE `konteyner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mobil_rack`
--
ALTER TABLE `mobil_rack`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `palet`
--
ALTER TABLE `palet`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sirket_kurulus_yili`
--
ALTER TABLE `sirket_kurulus_yili`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `aksesuarlar`
--
ALTER TABLE `aksesuarlar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `haberler`
--
ALTER TABLE `haberler`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `kapaklar`
--
ALTER TABLE `kapaklar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `kasalar`
--
ALTER TABLE `kasalar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `konteyner`
--
ALTER TABLE `konteyner`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `mobil_rack`
--
ALTER TABLE `mobil_rack`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `palet`
--
ALTER TABLE `palet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sirket_kurulus_yili`
--
ALTER TABLE `sirket_kurulus_yili`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
