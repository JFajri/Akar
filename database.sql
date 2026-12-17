-- AKAR — skema MariaDB + data awal
-- Impor:  mariadb -u root -p < database.sql
CREATE DATABASE IF NOT EXISTS akar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE akar;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(40) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  last_login DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS species (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(120) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  latin_name VARCHAR(160) NOT NULL DEFAULT '',
  kingdom ENUM('flora','fauna') NOT NULL,
  category VARCHAR(60) NOT NULL,
  habitat VARCHAR(120) NOT NULL DEFAULT '',
  summary VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  icon VARCHAR(30) NOT NULL DEFAULT 'leaves',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  views INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_list (status, kingdom, category),
  KEY idx_featured (status, featured)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS articles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(140) NOT NULL UNIQUE,
  title VARCHAR(160) NOT NULL,
  excerpt VARCHAR(300) NOT NULL,
  body MEDIUMTEXT NOT NULL,
  icon VARCHAR(30) NOT NULL DEFAULT 'leaves',
  author_id INT UNSIGNED NULL,
  status ENUM('draft','published') NOT NULL DEFAULT 'published',
  published_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_pub (status, published_at),
  CONSTRAINT fk_art_admin FOREIGN KEY (author_id) REFERENCES admins(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS comments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  target_type ENUM('species','article') NOT NULL,
  target_id INT UNSIGNED NOT NULL,
  name VARCHAR(60) NOT NULL,
  body VARCHAR(1000) NOT NULL,
  approved TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_target (target_type, target_id, approved)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kind ENUM('contact','newsletter') NOT NULL,
  name VARCHAR(80) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message VARCHAR(2000) NOT NULL DEFAULT '',
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_kind (kind, is_read)
) ENGINE=InnoDB;

-- pembatasan laju (login, komentar, pesan). key_hash = HMAC(IP/username), bukan IP asli.
CREATE TABLE IF NOT EXISTS throttle (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  action VARCHAR(30) NOT NULL,
  key_hash CHAR(64) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_throttle (action, key_hash, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS audit_log (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NULL,
  action VARCHAR(40) NOT NULL,
  detail VARCHAR(255) NOT NULL DEFAULT '',
  ip_hash CHAR(64) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_created (created_at)
) ENGINE=InnoDB;

-- ===================== DATA AWAL =====================
INSERT INTO species (slug,name,latin_name,kingdom,category,habitat,summary,body,icon,featured,views) VALUES
('pohon-ek','Pohon Ek','Quercus robur','flora','Pohon','Hutan gugur beriklim sedang','Pohon berumur panjang dengan akar dalam dan tajuk lebar yang menjadi rumah banyak satwa.','Salah satu pohon berumur paling panjang di hutan beriklim sedang. Akarnya yang dalam menahan tanah dari erosi, sementara tajuknya yang lebar menjadi rumah bagi burung, serangga, dan tupai.\n\nBuah ek atau acorn menjadi sumber pangan penting bagi banyak hewan saat musim dingin tiba. Satu pohon dewasa dapat menopang ratusan jenis serangga sekaligus.','oak',1,120),
('pakis','Pakis','Polypodiopsida','flora','Tumbuhan Paku','Lantai hutan yang teduh dan lembap','Tumbuhan tanpa bunga yang berkembang biak lewat spora dan menandakan tanah yang lembap.','Pakis tumbuh subur di lantai hutan yang teduh dan lembap. Tumbuhan ini tidak berbunga maupun berbiji, ia berkembang biak melalui spora yang tersebar dari balik daunnya.\n\nKehadirannya menandakan kelembapan tanah yang sehat, dan lekukan daunnya menjadi tempat berlindung serangga kecil.','fern',1,98),
('lumut','Lumut','Bryophyta','flora','Lumut','Batu dan batang pohon lembap','Karpet hijau lembut yang menyerap air langsung dari udara dan menjaga kelembapan hutan.','Lumut menyelimuti batu dan batang pohon seperti karpet hijau lembut. Tanpa akar sejati, ia menyerap air langsung dari udara.\n\nLumut menjadi salah satu tanda paling awal bahwa sebuah hutan sudah tumbuh lama tanpa banyak gangguan, sekaligus menyimpan air seperti spons kecil.','moss',0,64),
('bunga-lonceng-liar','Bunga Lonceng Liar','Hyacinthoides non-scripta','flora','Bunga Liar','Lantai hutan gugur pada musim semi','Bunga ungu-biru yang menutupi lantai hutan sebelum kanopi kembali lebat berdaun.','Setiap awal musim semi, bunga lonceng liar berwarna ungu-biru menutupi lantai hutan sebelum kanopi di atasnya kembali lebat berdaun.\n\nWarnanya yang cerah menarik lebah dan kupu-kupu pertama di tahun itu, sehingga ia menjadi penanda datangnya musim baru.','bluebell',0,71),
('jamur','Jamur','Fungi','flora','Jamur','Tanah kaya serasah dan kayu lapuk','Pengurai alami yang mengubah kayu dan daun mati menjadi nutrisi bagi tanah.','Jamur adalah pengurai alami, mereka memecah kayu dan daun mati menjadi nutrisi yang kembali menyuburkan tanah.\n\nJaringan benang halusnya di bawah tanah bahkan membantu pepohonan saling bertukar nutrisi, sehingga hutan bekerja seperti satu jaringan besar.','mushroom',1,143),
('pinus','Pinus','Pinus sylvestris','flora','Pohon','Hutan konifer dataran tinggi','Pohon berdaun jarum yang tetap hijau sepanjang tahun dan tahan udara dingin.','Pinus mempertahankan daun jarumnya sepanjang tahun sehingga hutan tetap hijau saat pohon lain menggugurkan daunnya.\n\nBijinya tersimpan dalam kerucut yang membuka saat cuaca hangat dan kering, lalu menjadi makanan burung dan tupai.','forest',0,52),
('rumput-padang','Rumput Padang','Poaceae','flora','Rumput','Padang rerumputan terbuka','Hamparan rumput yang menahan tanah dan menjadi rumah serangga serta hewan kecil.','Rumput tumbuh dari pangkal daunnya, bukan dari ujung, sehingga tetap pulih meski dimakan atau terinjak.\n\nAkarnya yang rapat menahan tanah dari erosi, sementara hamparannya menjadi tempat berlindung belalang, kumbang, dan tikus padang.','meadow',0,39),
('rubah-merah','Rubah Merah','Vulpes vulpes','fauna','Karnivora','Tepi hutan dan padang rumput','Pemburu cerdik dan penyendiri yang aktif saat senja dan malam.','Rubah merah adalah pemburu yang cerdik dan penyendiri, aktif terutama saat senja dan malam. Pendengarannya yang tajam membantunya mendeteksi gerakan kecil di bawah dedaunan kering.\n\nEkornya yang lebat menjaga tubuhnya tetap hangat di malam yang dingin dan membantunya menjaga keseimbangan saat berlari.','fox',1,210),
('rusa-kijang','Rusa Kijang','Capreolus capreolus','fauna','Herbivora','Semak belukar dan tepi hutan','Herbivora pemalu yang bergerak nyaris tanpa suara di antara semak.','Rusa kijang bergerak nyaris tanpa suara di antara semak belukar, mengandalkan penglihatan dan penciuman untuk menghindari bahaya.\n\nKebiasaannya merumput di tepi hutan membantu menjaga pertumbuhan tumbuhan bawah tetap seimbang.','deer',1,175),
('tupai-merah','Tupai Merah','Sciurus vulgaris','fauna','Omnivora','Hutan campuran dan konifer','Penanam pohon tak sengaja yang menguburkan biji di banyak titik hutan.','Tupai merah menghabiskan musim gugur mengumpulkan biji dan kacang, lalu menguburnya di berbagai titik hutan.\n\nBanyak dari simpanan itu terlupakan dan akhirnya tumbuh menjadi pohon baru, menjadikan tupai penanam pohon tak sengaja yang penting.','squirrel',0,132),
('burung-hantu-cokelat','Burung Hantu Cokelat','Strix aluco','fauna','Karnivora','Hutan tua dan taman berpohon besar','Pemburu malam bersayap senyap dengan penglihatan tajam dalam gelap.','Burung hantu cokelat berburu dalam kegelapan berkat penglihatan malam yang tajam dan sayap yang nyaris tak bersuara saat terbang.\n\nSuaranya yang khas sering menjadi penanda malam telah tiba di dalam hutan.','owl',1,188),
('landak-eropa','Landak Eropa','Erinaceus europaeus','fauna','Omnivora','Semak, pagar tanaman, tepi hutan','Penjelajah malam berduri yang menggulung diri menjadi bola saat terancam.','Landak berjalan pelan di lantai hutan pada malam hari, mencari serangga dan cacing sebagai makanannya.\n\nSaat merasa terancam, ia menggulung tubuhnya menjadi bola berduri, pertahanan sederhana namun sangat efektif.','hedgehog',0,101),
('kupu-kupu-peacock','Kupu-kupu Peacock','Aglais io','fauna','Serangga','Padang rumput dan tepi hutan','Kupu-kupu bermotif mata pada sayap yang membantu menakuti pemangsa.','Kupu-kupu peacock memiliki bercak menyerupai mata pada sayapnya yang dibuka mendadak untuk mengejutkan pemangsa.\n\nIa menjadi penyerbuk penting bagi bunga liar di tepi hutan dan padang rumput.','butterfly',0,87),
('kepik-tujuh-titik','Kepik Tujuh Titik','Coccinella septempunctata','fauna','Serangga','Semak dan padang rumput','Kumbang mungil pemakan kutu daun yang membantu menjaga tanaman tetap sehat.','Kepik tujuh titik memakan kutu daun dalam jumlah besar sehingga sering disebut sahabat para tumbuhan.\n\nWarna merah cerahnya adalah peringatan bagi pemangsa bahwa ia tidak enak dimakan.','ladybird',0,76),
('lebah-madu','Lebah Madu','Apis mellifera','fauna','Serangga','Padang bunga dan hutan terbuka','Penyerbuk sibuk yang bekerja dalam koloni besar dan menghasilkan madu.','Lebah madu terbang dari bunga ke bunga membawa serbuk sari yang membantu tumbuhan berbuah dan berbiji.\n\nSatu koloni dapat terdiri dari puluhan ribu lebah yang berbagi tugas dengan sangat teratur.','bee',1,157),
('capung','Capung','Odonata','fauna','Serangga','Tepi air dan padang rumput lembap','Pemburu udara yang lincah, tanda bahwa air di sekitarnya masih bersih.','Capung dapat terbang maju, mundur, dan melayang di tempat berkat dua pasang sayap yang bergerak bebas.\n\nKehadirannya sering menjadi tanda bahwa perairan di sekitarnya masih sehat, karena larvanya hidup di air bersih.','dragonfly',0,58);

INSERT INTO articles (slug,title,excerpt,body,icon,published_at,views) VALUES
('lantai-hutan-tidak-pernah-diam','Mengapa lantai hutan tidak pernah benar-benar diam','Di bawah dedaunan kering, jutaan makhluk kecil bekerja tanpa henti mengubah yang mati menjadi kehidupan baru.','Berjalanlah pelan di hutan dan perhatikan tanah di bawah kakimu. Lapisan daun, ranting, dan kayu lapuk itu bukan sisa yang terbuang, melainkan dapur terbesar di seluruh ekosistem.\n\nJamur, bakteri, cacing, dan kumbang kecil memecah bahan mati menjadi nutrisi. Tanpa mereka, hutan akan tertimbun sisa dedaunannya sendiri dan pohon-pohon kehabisan makanan.\n\nBerikutnya kali kamu melihat batang tumbang yang ditumbuhi lumut dan jamur, ingatlah bahwa di sanalah kehidupan berikutnya sedang dimulai.','floor','2026-09-02 08:00:00',214),
('serangga-penyerbuk-padang-rumput','Serangga penyerbuk: pekerja senyap di padang rumput','Lebah, kupu-kupu, dan lalat bunga membantu sebagian besar tumbuhan berbunga berkembang biak.','Sebagian besar tumbuhan berbunga bergantung pada hewan untuk memindahkan serbuk sari. Lebah adalah yang paling terkenal, tetapi kupu-kupu, ngengat, dan lalat bunga juga bekerja tanpa lelah.\n\nPadang rumput dengan beragam bunga liar dapat menopang lebih banyak jenis penyerbuk dibanding lahan yang hanya ditanami satu jenis tanaman.\n\nMenyisakan sedikit bagian halaman atau kebun untuk tumbuh liar adalah cara sederhana membantu mereka.','meadow','2026-09-10 09:30:00',167),
('mengamati-satwa-tanpa-mengganggu','Cara mengamati satwa liar tanpa mengganggunya','Kesabaran, jarak, dan ketenangan adalah tiga kunci untuk bertemu penghuni hutan.','Waktu terbaik mengamati satwa adalah saat fajar dan senja, ketika banyak hewan paling aktif. Pilih tempat duduk yang tenang, kenakan warna yang menyatu dengan alam, dan biarkan hutan menerimamu.\n\nJaga jarak dan jangan pernah mengejar atau memberi makan hewan liar. Kehadiran yang tenang membuat mereka tetap berperilaku alami.\n\nBawa pulang hanya foto dan kenangan, tinggalkan hutan seperti kamu menemukannya.','paw','2026-09-18 07:15:00',143);
