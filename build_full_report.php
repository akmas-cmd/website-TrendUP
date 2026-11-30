<?php

require_once __DIR__ . '/DocxReportGenerator.php';

$gen = new DocxReportGenerator();

// ==========================================
// 1. COVER / HALAMAN JUDUL
// ==========================================
$gen->addParagraph("LAPORAN PROJECT BASED LEARNING", [
    'align' => 'center',
    'bold' => true,
    'size' => 30, // 15pt
    'before' => 120,
    'after' => 60
]);
$gen->addParagraph("WEBSITE TOKO ONLINE TrendUP", [
    'align' => 'center',
    'bold' => true,
    'size' => 34, // 17pt
    'before' => 60,
    'after' => 60
]);
$gen->addParagraph("KONSENTRASI KEAHLIAN REKAYASA PERANGKAT LUNAK\nSEMESTER GANJIL 2026/2027", [
    'align' => 'center',
    'bold' => true,
    'size' => 26, // 13pt
    'before' => 60,
    'after' => 240
]);

$gen->addFigureBox("LOGO SMKN 4 MALANG (GRAFIKA)", "Sekolah Menengah Kejuruan Negeri 4 Malang");

$gen->addParagraph("PENYUSUN :", ['align' => 'center', 'bold' => true, 'size' => 24, 'before' => 240, 'after' => 40]);
$gen->addParagraph("M. FACHRUDDIN A’MASY", ['align' => 'center', 'bold' => true, 'size' => 26, 'before' => 40, 'after' => 20]);
$gen->addParagraph("NIS : 25599 / 02108.0411", ['align' => 'center', 'bold' => false, 'size' => 24, 'before' => 20, 'after' => 200]);

$gen->addParagraph("PEMBIMBING :", ['align' => 'center', 'bold' => true, 'size' => 24, 'before' => 100, 'after' => 40]);
$gen->addParagraph("Septi Retno M.Pd.", ['align' => 'center', 'bold' => true, 'size' => 26, 'before' => 40, 'after' => 240]);

$gen->addParagraph("PEMERINTAH PROVINSI JAWA TIMUR\nDINAS PENDIDIKAN\nSEKOLAH MENENGAH KEJURUAN NEGERI 4 MALANG", [
    'align' => 'center',
    'bold' => true,
    'size' => 24,
    'before' => 120,
    'after' => 60
]);
$gen->addParagraph("Jl. Tanimbar No. 22 Malang Telp. (0341) 353798, Fax (0341) 363099\nWeb : https://smkn4malang.sch.id / Email : mail@smkn4malang.sch.id", [
    'align' => 'center',
    'bold' => false,
    'size' => 20,
    'before' => 40,
    'after' => 120
]);

// ==========================================
// 2. KATA PENGANTAR
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("KATA PENGANTAR", ['align' => 'center', 'bold' => true, 'size' => 28, 'before' => 160, 'after' => 240]);

$gen->addBodyParagraph("Puji syukur kami panjatkan ke hadirat Tuhan Yang Maha Esa atas limpahan rahmat, taufik, serta hidayah-Nya sehingga laporan proyek Project Based Learning (PJBL) yang berjudul \"Pengembangan Website Toko Online TrendUP Berbasis Framework Laravel\" ini dapat terselesaikan dengan baik dan tepat pada waktunya. Laporan ini disusun sebagai bentuk pertanggungjawaban serta pelaporan hasil pengerjaan proyek kejuruan dalam rangkaian Penilaian Tengah Semester (PTS) Gasal kelas XI pada Konsentrasi Keahlian Rekayasa Perangkat Lunak (RPL) SMK Negeri 4 Malang.");

$gen->addBodyParagraph("Isi laporan ini memaparkan secara menyeluruh tahapan perancangan hingga pengembangan sistem informasi toko online modern, mulai dari identifikasi masalah, perancangan antarmuka (wireframe, use case diagram, activity diagram, entity relationship diagram), implementasi basis data relasional, pembangunan front-end responsif berbasis Blade dan Bootstrap 5.3.3, hingga integrasi logika back-end memanfaatkan framework Laravel 11. Website TrendUP ini dihadirkan guna mempermudah manajemen transaksi belanja produk busana (fashion) dan aneka koleksi jam, pembaruan stok otomatis, efisiensi pemesanan, serta pelaporan keuangan yang akurat.");

$gen->addBodyParagraph("Penulis menyadari bahwa dalam penyusunan proyek dan penulisan laporan ini masih terdapat kekurangan karena keterbatasan pengalaman dan wawasan. Oleh karena itu, kritik, saran, serta masukan yang membangun sangat diharapkan demi perbaikan di masa yang akan datang.");

$gen->addBodyParagraph("Ucapan terima kasih yang tulus dan penghargaan setinggi-tingginya penulis sampaikan kepada:", false);
$gen->addBullet("Ibu Septi Retno, M.Pd.", "selaku guru pembimbing yang telah memberikan bimbingan teknis, arahan logika, motivasi, serta kesabaran selama proses pengerjaan proyek ini hingga tuntas.");
$gen->addBullet("Bapak/Ibu Kepala Sekolah beserta jajaran staf dan guru", "SMK Negeri 4 Malang yang telah menyediakan fasilitas sarana laboratorium komputer dan ekosistem belajar yang sangat kondusif.");
$gen->addBullet("Orang tua dan keluarga tercinta", "yang senantiasa memanjatkan doa, memberikan dukungan moril, dan memfasilitasi kebutuhan belajar penulis.");
$gen->addBullet("Teman-teman sekelas XI RPL", "yang telah berdiskusi, bertukar wawasan, dan saling menyemangati dalam menyelesaikan penugasan PJBL ini.");

$gen->addBodyParagraph("Penulis berharap proyek website TrendUP ini dapat memberikan manfaat nyata, khususnya dalam mendukung digitalisasi sistem transaksi niaga bagi pelaku usaha mikro, kecil, dan menengah (UMKM) agar lebih transparan, rapi, dan terintegrasi secara profesional. Akhir kata, semoga laporan ini dapat bermanfaat bagi pembaca serta menjadi referensi inspiratif dalam pengembangan proyek perangkat lunak berikutnya.");

$gen->addParagraph("Malang, 20 November 2026", ['align' => 'right', 'bold' => false, 'size' => 24, 'before' => 240, 'after' => 80]);
$gen->addParagraph("M. Fachruddin A’masy", ['align' => 'right', 'bold' => true, 'size' => 24, 'before' => 0, 'after' => 120]);

// ==========================================
// 3. DAFTAR ISI
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("DAFTAR ISI", ['align' => 'center', 'bold' => true, 'size' => 28, 'before' => 160, 'after' => 240]);

$toc = [
    ["KATA PENGANTAR", "ii"],
    ["DAFTAR ISI", "iii"],
    ["DAFTAR TABEL", "iv"],
    ["DAFTAR GAMBAR", "v"],
    ["BAB I PENDAHULUAN", "1"],
    ["    1.1 Latar Belakang", "1"],
    ["    1.2 Tujuan", "2"],
    ["    1.3 Manfaat", "3"],
    ["BAB II KAJIAN PUSTAKA", "4"],
    ["    2.1 Konsep Toko Online (E-Commerce) dan Peran Digitalisasi UMKM", "4"],
    ["    2.2 Framework Laravel dan Arsitektur Model-View-Controller (MVC)", "4"],
    ["    2.3 Basis Data Relasional dan Eloquent Object Relational Mapping (ORM)", "5"],
    ["    2.4 Antarmuka Pengguna Responsif dan Bootstrap", "6"],
    ["BAB III PROSES KERJA", "7"],
    ["    3.1 Desain Produk (Business Model Canvas, Kebutuhan Sistem, Diagram, Basis Data)", "7"],
    ["    3.2 Alur Perencanaan dan Pelaksanaan", "15"],
    ["    3.3 Alat dan Bahan", "16"],
    ["    3.4 Jadwal Proyek", "16"],
    ["BAB IV HASIL PROYEK", "18"],
    ["    4.1 Hasil Produk (Implementasi Halaman Pengguna & Admin)", "18"],
    ["    4.2 Penjelasan Produk", "22"],
    ["    4.3 Keunggulan Produk", "22"],
    ["    4.4 Kelemahan Produk", "23"],
    ["    4.5 Tindak Lanjut", "24"],
    ["BAB V PENUTUP", "25"],
    ["    5.1 Kesimpulan", "25"],
    ["    5.2 Saran", "26"],
    ["DAFTAR PUSTAKA", "27"],
    ["LAMPIRAN", "28"],
    ["    Link Repository GitHub", "28"],
    ["    Dokumentasi Pengerjaan & Pengujian", "28"],
    ["    Struktur Tabel Basis Data Lengkap", "29"],
    ["    Lembar Progress Project", "36"],
];

foreach ($toc as $item) {
    $isBab = strpos($item[0], 'BAB ') === 0 || in_array($item[0], ['KATA PENGANTAR', 'DAFTAR ISI', 'DAFTAR TABEL', 'DAFTAR GAMBAR', 'DAFTAR PUSTAKA', 'LAMPIRAN']);
    $gen->addParagraph($item[0] . str_repeat('.', max(3, 75 - strlen($item[0]))) . " " . $item[1], [
        'align' => 'left',
        'bold' => $isBab,
        'size' => 22,
        'before' => $isBab ? 80 : 30,
        'after' => $isBab ? 40 : 30,
        'line' => 280
    ]);
}

// ==========================================
// 4. DAFTAR TABEL & DAFTAR GAMBAR
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("DAFTAR TABEL", ['align' => 'center', 'bold' => true, 'size' => 28, 'before' => 160, 'after' => 240]);

$tabList = [
    ["Tabel 1 Business Model Canvas (BMC) TrendUP", "7"],
    ["Tabel 2 Functional Requirements (Kebutuhan Fungsional Sistem)", "9"],
    ["Tabel 3 Deskripsi Use Case Admin", "12"],
    ["Tabel 4 Deskripsi Use Case User", "13"],
    ["Tabel 5 Jadwal Pelaksanaan Proyek TrendUP", "17"],
    ["Tabel 6 Struktur Tabel users", "29"],
    ["Tabel 7 Struktur Tabel categories", "29"],
    ["Tabel 8 Struktur Tabel products", "30"],
    ["Tabel 9 Struktur Tabel orders", "31"],
    ["Tabel 10 Struktur Tabel order_items", "31"],
    ["Tabel 11 Struktur Tabel wishlists", "32"],
    ["Tabel 12 Struktur Tabel reviews", "32"],
    ["Tabel 13 Struktur Tabel sales_reports", "33"],
    ["Tabel 14 Struktur Tabel settings", "34"],
    ["Tabel 15 Struktur Tabel bank_accounts", "34"],
    ["Tabel 16 Struktur Tabel contact_messages", "35"],
    ["Tabel 17 Struktur Tabel newsletter_subscribers", "35"],
];

foreach ($tabList as $item) {
    $gen->addParagraph($item[0] . str_repeat('.', max(3, 75 - strlen($item[0]))) . " " . $item[1], [
        'align' => 'left',
        'bold' => false,
        'size' => 22,
        'before' => 40,
        'after' => 40,
        'line' => 280
    ]);
}

$gen->addParagraph("DAFTAR GAMBAR", ['align' => 'center', 'bold' => true, 'size' => 28, 'before' => 280, 'after' => 240]);

$figList = [
    ["Gambar 1 Use Case Diagram Sistem TrendUP", "12"],
    ["Gambar 2 Entity Relationship Diagram (ERD) Toko Online TrendUP", "14"],
    ["Gambar 3 Wireframe Halaman Login & Register", "15"],
    ["Gambar 4 Wireframe Halaman Beranda & Shop Katalog", "15"],
    ["Gambar 5 Wireframe Halaman Detail Produk & Keranjang Belanja", "15"],
    ["Gambar 6 Wireframe Halaman Dashboard Admin & Pengelolaan Data", "15"],
    ["Gambar 7 Implementasi Halaman Beranda (Landing Page)", "18"],
    ["Gambar 8 Implementasi Halaman Katalog Produk (Shop) & Filter", "18"],
    ["Gambar 9 Implementasi Halaman Detail Produk & Ulasan", "19"],
    ["Gambar 10 Implementasi Halaman Keranjang Belanja (Cart)", "19"],
    ["Gambar 11 Implementasi Halaman Checkout & Konfirmasi Pesanan", "20"],
    ["Gambar 12 Implementasi Halaman Pelacakan Pesanan (Tracking)", "20"],
    ["Gambar 13 Implementasi Halaman Dashboard Utama Admin", "21"],
    ["Gambar 14 Implementasi Halaman Manajemen Produk & Kategori Admin", "21"],
    ["Gambar 15 Implementasi Halaman Manajemen Pesanan & Laporan Penjualan", "21"],
    ["Gambar 16 Dokumentasi Pengerjaan & Pengujian Sistem", "28"],
];

foreach ($figList as $item) {
    $gen->addParagraph($item[0] . str_repeat('.', max(3, 75 - strlen($item[0]))) . " " . $item[1], [
        'align' => 'left',
        'bold' => false,
        'size' => 22,
        'before' => 40,
        'after' => 40,
        'line' => 280
    ]);
}

// ==========================================
// 5. BAB I PENDAHULUAN
// ==========================================
$gen->addChapterHeading("BAB I", "PENDAHULUAN");

$gen->addSectionHeading("1.1 Latar Belakang");
$gen->addBodyParagraph("Di era globalisasi dan perkembangan teknologi informasi yang melaju pesat saat ini, efisiensi operasional dan digitalisasi layanan telah menjadi kebutuhan pokok di berbagai sektor kehidupan, termasuk pada sektor perdagangan retail dan niaga elektronik (e-commerce). Pola transaksi jual beli konvensional yang mengharuskan pembeli untuk hadir secara langsung di lokasi fisik toko secara bertahap mulai dilengkapi atau bahkan digantikan oleh transaksi berbasis daring. Kehadiran jaringan internet berkecepatan tinggi serta meluasnya pemanfaatan telepon pintar (smartphone) telah membentuk kebiasaan baru di tengah masyarakat yang menginginkan kemudahan, kecepatan, dan kepraktisan dalam berbelanja kebutuhan sehari-hari tanpa terikat oleh batasan jarak dan waktu.");

$gen->addBodyParagraph("Salah satu komoditas yang mengalami peningkatan permintaan belanja daring yang sangat signifikan adalah produk busana (fashion), seperti pakaian kasual, kemeja, celana, sepatu, serta aksesoris penunjang gaya hidup berupa aneka jenis jam (jam tangan pria dan wanita, jam dinding untuk dekorasi ruangan, serta jam beker meja). Bagi konsumen, mencari toko yang menyediakan kurasi produk fashion modern sekaligus beragam jenis penunjuk waktu berkualitas dalam satu tempat sering kali memerlukan waktu dan tenaga ekstra bila dilakukan secara manual dari satu toko ke toko lainnya. Selain itu, pembeli juga kerap menghadapi keterbatasan informasi mengenai variasi ukuran, deskripsi spesifikasi bahan, dan kepastian ketersediaan stok fisik barang saat berkunjung langsung ke toko.");

$gen->addBodyParagraph("Dari sudut pandang pelaku usaha mikro, kecil, dan menengah (UMKM) pengelola toko konvensional, model penjualan tatap muka secara manual juga menghadirkan serangkaian tantangan manajemen inventaris dan administrasi keuangan yang cukup rumit. Pencatatan transaksi harian, pemrosesan antrean pesanan, dan perhitungan rekapitulasi laba rugi yang dilakukan menggunakan buku catatan fisik sangat rentan terhadap kesalahan manusia (human error). Risiko kekeliruan perhitungan kembalian uang, kesalahan pencatatan item pesanan pembeli, hingga ketidakakuratan data stok barang yang tersedia dapat menimbulkan kerugian finansial yang nyata bagi pengelola usaha.");

$gen->addBodyParagraph("Menanggapi tantangan dan peluang tersebut, dirancanglah sebuah aplikasi toko online modern bernama TrendUP. Proyek ini dikembangkan dengan memanfaatkan framework PHP modern Laravel 11, yang terkenal dengan keandalan performa, arsitektur Model-View-Controller (MVC) yang rapi, serta ekosistem keamanan yang kuat. TrendUP didesain untuk menjembatani interaksi transaksi antara konsumen dan pemilik toko secara efisien. Pelanggan dapat menjelajahi katalog produk busana dan jam, melakukan pencarian dengan kata kunci, memfilter dan mengurutkan barang, menyimpan produk incaran ke daftar wishlist, mengelola keranjang belanja, hingga melakukan proses pemesanan (checkout) dan pelacakan resi pesanan secara mandiri (order tracking).");

$gen->addBodyParagraph("Tidak hanya menguntungkan konsumen, sistem TrendUP juga dilengkapi dengan modul Dashboard Admin yang terintegrasi. Modul ini memberikan kemudahan bagi administrator dan pengelola toko untuk memantau performa penjualan secara real-time, mengelola katalog produk dan kategori, memproses perubahan status pesanan konsumen, mengaktifkan/menonaktifkan akun pelanggan, mengelola ulasan pelanggan, mencetak riwayat laporan penjualan ke format CSV, hingga mengonfigurasi rekening bank dan pengaturan toko.");

$gen->addBodyParagraph("Pengembangan proyek berbasis Project Based Learning (PJBL) ini tidak sekadar memenuhi tuntutan akademik pada Penilaian Tengah Semester (PTS) Gasal Konsentrasi Keahlian Rekayasa Perangkat Lunak (RPL) SMK Negeri 4 Malang, melainkan juga dihadirkan sebagai wujud kontribusi nyata dalam melatih kemampuan rekayasa perangkat lunak berskala industri. Melalui implementasi website TrendUP, diharapkan efisiensi transaksi jual beli busana dan jam dapat terwujud secara optimal, tata kelola data transaksi penjual tersimpan rapi, serta menjadi rujukan dalam pengembangan platform e-commerce berbasis web di masa yang akan datang.");

$gen->addSectionHeading("1.2 Tujuan");
$gen->addBodyParagraph("Adapun tujuan dari pelaksanaan proyek pembuatan website toko online TrendUP ini adalah sebagai berikut:", false);
$gen->addNumbered("1", "Implementasi Basis Data Relasional Terstruktur", "Merancang dan membangun skema basis data relasional menggunakan SQLite/MySQL yang dinormalisasi secara optimal serta terhubung secara terpusat melalui fitur Database Migrations dan Eloquent Object Relational Mapping (ORM) pada Laravel.");
$gen->addNumbered("2", "Penerapan Autentikasi dan Otorisasi Berbasis Peran", "Menerapkan sistem keamanan akun terenkripsi (Bcrypt) untuk alur registrasi, login, dan logout, serta memproteksi rute administratif dengan middleware ganda guna membedakan hak akses pelanggan biasa dan administrator toko.");
$gen->addNumbered("3", "Penyediaan Fitur E-Commerce Komprehensif bagi Konsumen", "Membangun antarmuka toko publik yang menyediakan kemudahan pencarian produk, filter kategori, pengurutan harga, penambahan ke keranjang belanja, daftar keinginan (wishlist), ulasan kepuasan barang, alur checkout, hingga fitur pelacakan pesanan independen (order tracking).");
$gen->addNumbered("4", "Pembangunan Modul Panel Dashboard Administrator", "Menyediakan dashboard interaktif bagi admin yang memuat fitur CRUD (Create, Read, Update, Delete) untuk pengelolaan produk, kategori, data pesanan, pengelolaan akun pelanggan, moderasi ulasan, rekapitulasi laporan penjualan yang dapat diekspor ke CSV, serta pengaturan informasi rekening toko.");
$gen->addNumbered("5", "Integrasi Front-End Responsif dan Back-End Handal", "Menghubungkan antarmuka Blade Views yang dipercantik dengan Bootstrap 5.3.3 bersama logika server Controller pada Laravel 11 sehingga menghasilkan sistem informasi niaga daring yang utuh, dinamis, dan responsif di berbagai perangkat.");

$gen->addSectionHeading("1.3 Manfaat");
$gen->addBodyParagraph("Pengembangan proyek website TrendUP memberikan manfaat nyata bagi berbagai pihak:", false);
$gen->addBullet("Bagi Siswa (Pengembang):", "Mengasah penguasaan teknologi full-stack web development modern, memperdalam pemahaman logika pemrograman berorientasi objek dalam framework Laravel, tata kelola basis data relasional, serta memperkuat kesiapan kerja sesuai standar industri perangkat lunak.");
$gen->addBullet("Bagi Pelaku Usaha / Pengelola Toko:", "Memperoleh sistem digitalisasi operasional yang mempermudah pemantauan stok barang, mencegah kekeliruan pencatatan transaksi manual, memperluas jangkauan promosi produk, serta memberikan kemudahan rekapitulasi omzet berkala.");
$gen->addBullet("Bagi Konsumen / Masyarakat:", "Memperoleh sarana berbelanja aneka produk fashion dan koleksi jam yang mudah, cepat, dan transparan, lengkap dengan kepastian spesifikasi barang serta kemudahan melacak status pemrosesan pesanan secara mandiri.");
$gen->addBullet("Bagi Sekolah (SMK Negeri 4 Malang):", "Mewujudkan portofolio karya unggulan siswa RPL yang aplikatif, berdaya guna, serta dapat dijadikan bahan studi dan tolok ukur implementasi Project Based Learning di lingkungan sekolah vokasi.");

// ==========================================
// 6. BAB II KAJIAN PUSTAKA
// ==========================================
$gen->addChapterHeading("BAB II", "KAJIAN PUSTAKA");

$gen->addSectionHeading("2.1 Konsep Toko Online (E-Commerce) dan Peran Digitalisasi UMKM");
$gen->addBodyParagraph("Electronic Commerce (E-Commerce) didefinisikan oleh Laudon dan Traver (2020) sebagai transaksi komersial digital antara organisasi dan individu yang dimediasi oleh teknologi internet dan web. Dalam perkembangannya, e-commerce retail model Business-to-Consumer (B2C) telah menjadi pendorong utama transformasi ekonomi global, memungkinkan pelaku bisnis menawarkan katalog produk secara visual kepada jutaan calon konsumen potensial tanpa batasan sekat geografis maupun jam buka toko fisik.");

$gen->addBodyParagraph("Bagi sektor Usaha Mikro, Kecil, dan Menengah (UMKM), adopsi sistem toko online memberikan lompatan efisiensi operasional. Digitalisasi memungkinkan otomasi pencatatan pesanan, pengelolaan data stok secara langsung (real-time), serta penyediaan transparansi harga dan ulasan publik yang meningkatkan kepercayaan konsumen. Keberadaan platform toko online yang mandiri juga memberikan kedaulatan data bagi penjual dibandingkan hanya mengandalkan platform pihak ketiga, sehingga strategi pemasaran dan retensi pelanggan dapat dirancang lebih fleksibel.");

$gen->addSectionHeading("2.2 Framework Laravel dan Arsitektur Model-View-Controller (MVC)");
$gen->addBodyParagraph("Laravel merupakan salah satu framework berbasis bahasa pemrograman PHP yang paling populer dan banyak digunakan di dunia industri perangkat lunak saat ini. Diciptakan oleh Taylor Otwell pada tahun 2011, Laravel dirancang dengan filosofi mengutamakan pengalaman pengembang (developer experience) yang menyenangkan tanpa mengorbankan fungsionalitas dan performa aplikasi (Stauffer, 2019).");

$gen->addBodyParagraph("Laravel secara konsisten mengadopsi pola perancangan arsitektur Model-View-Controller (MVC). Arsitektur ini memisahkan logika aplikasi ke dalam tiga lapisan terpisah:", false);
$gen->addNumbered("1", "Model", "Komponen yang memetakan struktur tabel basis data dan mengenkapsulasi logika manipulasi data serta aturan bisnis aplikasi.");
$gen->addNumbered("2", "View", "Komponen yang mengatur tata letak antarmuka pengguna grafis. Laravel menggunakan mesin templating bawaan bernama Blade yang memungkinkan penulisan kode PHP ringkas, modular melalui pewarisan layout (@extends, @section), serta dilengkapi proteksi otomatis dari serangan injeksi XSS.");
$gen->addNumbered("3", "Controller", "Komponen yang bertugas menerima permintaan HTTP yang masuk melalui rute (routing), mengeksekusi logika pemrosesan data melalui Model, dan mengarahkan luaran data kembali ke View yang bersesuaian.");

$gen->addBodyParagraph("Pada Laravel versi 11, struktur aplikasi dirampingkan menjadi lebih elegan dan modular, disertai fitur keamanan bawaan seperti hashing kata sandi berbasis Bcrypt, proteksi Cross-Site Request Forgery (CSRF token), serta pengelolaan rute yang sangat fleksibel.");

$gen->addSectionHeading("2.3 Basis Data Relasional dan Eloquent Object Relational Mapping (ORM)");
$gen->addBodyParagraph("Basis data relasional (RDBMS) mengorganisasikan data dalam bentuk baris dan kolom di dalam tabel-tabel terpisah yang saling terhubung menggunakan kunci penunjuk (Primary Key dan Foreign Key). Keterhubungan ini menjamin integritas referensial dan mencegah redundansi data yang tidak perlu (Pressman & Maxim, 2020).");

$gen->addBodyParagraph("Laravel menyederhanakan interaksi dengan basis data melalui Eloquent ORM. Eloquent memungkinkan pengembang berinteraksi dengan tabel database menggunakan paradigma berorientasi objek (OOP). Setiap tabel diwakili oleh sebuah class Model PHP. Hubungan antartabel seperti One-to-Many (kategori ke produk, atau pesanan ke rincian item) dan Many-to-Many (wishlist antara pengguna dan produk) dapat didefinisikan dengan metode relasi yang elegan seperti hasMany(), belongsTo(), dan belongsToMany(). Selain itu, fitur Database Migrations bertindak sebagai version control skema database yang memudahkan pemeliharaan struktur tabel secara konsisten.");

$gen->addSectionHeading("2.4 Antarmuka Pengguna Responsif Menggunakan Blade dan Bootstrap");
$gen->addBodyParagraph("Tingginya variasi dimensi layar gawai yang digunakan masyarakat saat ini—mulai dari monitor komputer, laptop, tablet, hingga smartphone—menuntut setiap aplikasi web untuk menerapkan prinsip Responsive Web Design (Marcotte, 2011). Antarmuka yang responsif menjamin bahwa tata letak elemen visual dapat menyesuaikan diri secara mulus tanpa merusak komposisi estetika.");

$gen->addBodyParagraph("Pada proyek TrendUP, responsivitas antarmuka dibangun dengan memanfaatkan framework CSS Bootstrap versi 5.3.3. Bootstrap menyediakan sistem kisi berbasis flexbox 12 kolom yang adaptif, kelas utilitas modern, serta komponen UI siap pakai seperti kartu produk (cards), tombol interaktif, modal pop-up, dan bilah navigasi (navbar) yang dapat menciut (collapse) saat diakses dari layar ponsel. Pemaduan Bootstrap bersama pustaka ikon Font Awesome memberikan pengalaman berbelanja yang nyaman, modern, dan profesional.");

// ==========================================
// 7. BAB III PROSES KERJA
// ==========================================
$gen->addChapterHeading("BAB III", "PROSES KERJA");

$gen->addSectionHeading("3.1 Desain Produk (barang/jasa)");
$gen->addBodyParagraph("Produk yang dikembangkan dalam proyek ini berupa sistem informasi berbasis web (web application) toko online bernama TrendUP. Platform ini memadukan antarmuka belanja interaktif bagi konsumen dengan panel kontrol administratif bagi pengelola toko. Seluruh komponen sistem dirancang melalui tahapan analisis kebutuhan sistem yang terperinci sebagai berikut:");

$gen->addSubSectionHeading("3.1.1 Gambaran Umum Produk TrendUP");
$gen->addBodyParagraph("TrendUP adalah sebuah platform e-commerce yang dirancang untuk mempertemukan konsumen dengan produk-produk fashion pria dan wanita (seperti t-shirt, kemeja, celana kasual, jaket, dan sepatu) serta aneka koleksi jam (jam tangan elegan, jam dinding modern, dan jam beker). Sistem dirancang agar dapat dioperasikan secara mandiri oleh pembeli mulai dari pemilihan barang, penyaringan kategori, pengelolaan keranjang, checkout, hingga pelacakan status pesanan. Di sisi lain, pemilik toko memiliki kontrol penuh dalam pemantauan stok menipis, konfirmasi pesanan, dan pencatatan laporan penjualan.");

$gen->addSubSectionHeading("3.1.2 Business Model Canvas (BMC) TrendUP");
$gen->addBodyParagraph("Rancangan model bisnis operasional dari website TrendUP disusun ke dalam 9 elemen Business Model Canvas pada tabel berikut:");

$gen->addTableCaption("Tabel 1 Business Model Canvas (BMC) TrendUP");
$gen->addTable(
    ["Elemen Canvas", "Rincian Deskripsi Implementasi pada TrendUP"],
    [
        ["Customer Segments", "Masyarakat umum, remaja, serta pria dan wanita dewasa penggemar produk fashion kasual/formal dan koleksi aksesoris jam tangan/dinding yang menginginkan kemudahan belanja online."],
        ["Customer Relationship", "1. Self-Service: Fitur profil akun, wishlist, dan pelacakan status pesanan independen via kode unik transaksi.\n2. Komunikasi Langsung: Langganan newsletter promo dan formulir kontak pesan langsung admin."],
        ["Channel", "1. Website Utama: Platform web responsif (desktop & mobile) mencakup katalog, keranjang, dan checkout.\n2. Pemasaran Digital: Form pendaftaran newsletter di website dan promosi media sosial."],
        ["Value Propositions", "1. Pelanggan: Akses katalog lengkap, transparansi harga/ukuran, estimasi biaya kirim, serta pelacakan resi pesanan secara mandiri.\n2. Admin: Dashboard analitik penjualan, rekap laporan (Sales Report), dan peringatan stok menipis otomatis."],
        ["Key Activities", "1. Pemeliharaan & pengembangan sistem website berbasis Laravel 11.\n2. Manajemen katalog produk, variasi ukuran, dan pembaruan stok fisik.\n3. Pemrosesan pesanan masuk, verifikasi pembayaran, dan koordinasi ekspedisi pengiriman."],
        ["Key Resources", "1. Sumber Daya Manusia: Web Developer dan Admin Toko.\n2. Teknologi & Aset: Framework Laravel, basis data SQLite/MySQL, kode sumber web, dan web server lokal."],
        ["Key Partners", "1. Penyedia layanan hosting & nama domain web.\n2. Jasa ekspedisi dan kurir logistik pengiriman barang.\n3. Bank penyedia layanan rekening pembayaran transfer."],
        ["Revenue Stream", "1. Pendapatan penjualan langsung produk fashion dan jam.\n2. Jasa layanan pengiriman barang (ongkos kirim non-promo)."],
        ["Cost Structure", "1. Biaya tetap: Sewa hosting/domain dan pemeliharaan server.\n2. Biaya operasional pengemasan barang dan operasional tim."]
    ],
    [3200, 6800]
);

$gen->addSubSectionHeading("3.1.3 Peran Pengguna (User Roles) dan Hak Akses");
$gen->addBodyParagraph("Sistem TrendUP membedakan hak akses pengguna menjadi dua kelompok peran utama:", false);
$gen->addNumbered("1", "Admin", "Pengguna tingkat pengelola yang memiliki kewenangan penuh mengakses rute /admin/*. Admin berhak masuk ke dashboard analitik, menambah/mengedit/menghapus produk, mengelola kategori barang, memantau dan mengubah status pesanan pelanggan, menonaktifkan akun pelanggan bermasalah, memoderasi ulasan barang, mengunduh rekapitulasi laporan penjualan ke format CSV, serta mengubah pengaturan identitas toko dan rekening bank penerima.");
$gen->addNumbered("2", "Pelanggan / Pengguna (User)", "Pengguna umum yang mengakses halaman toko publik. Pengguna berhak melakukan registrasi akun, login/logout, menelusuri katalog belanja, melakukan pencarian nama produk, memfilter kategori, mengurutkan harga barang, melihat detail spesifikasi produk, menambahkan barang ke keranjang belanja, menandai barang ke daftar wishlist, melakukan checkout pesanan, melacak status pengiriman paket menggunakan kode unik, serta memberikan penilaian rating dan komentar ulasan.");

$gen->addSubSectionHeading("3.1.4 Kebutuhan Fungsional Sistem (Functional Requirements)");
$gen->addBodyParagraph("Seluruh kapabilitas fungsional yang dibangun pada sistem informasi TrendUP dirangkum pada tabel berikut:");

$gen->addTableCaption("Tabel 2 Functional Requirements (Kebutuhan Fungsional Sistem)");
$gen->addTable(
    ["No", "Daftar Fitur Utama", "Deskripsi Fungsionalitas Fitur", "Prioritas"],
    [
        ["1", "Registrasi Akun", "Pengunjung dapat membuka halaman register untuk membuat akun baru dengan mengisikan nama, email, nomor HP, dan password.", "Tinggi"],
        ["2", "Login dan Logout", "Pengguna dan admin dapat masuk menggunakan akun yang terdaftar dan mengakhiri sesi kapan saja dengan aman.", "Tinggi"],
        ["3", "Beranda Toko (Home)", "Menampilkan komponen hero banner promosi, sorotan kategori, produk terbaru, dan produk terlaris.", "Tinggi"],
        ["4", "Katalog Belanja (Shop)", "Menampilkan daftar seluruh produk toko yang dapat dijelajahi pengguna dalam format kartu produk responsif.", "Tinggi"],
        ["5", "Pencarian Produk", "Pengguna dapat mencari produk menggunakan kata kunci nama produk secara cepat dan akurat.", "Sedang"],
        ["6", "Filter & Pengurutan", "Pengguna dapat memfilter barang berdasarkan kategori serta mengurutkannya berdasarkan harga, tanggal rilis, atau nama A-Z.", "Sedang"],
        ["7", "Detail Produk", "Menampilkan visual produk, nama, harga satuan, sisa stok, variasi ukuran, deskripsi spesifikasi, dan daftar ulasan pembeli.", "Tinggi"],
        ["8", "Keranjang Belanja", "Pengguna dapat menambahkan produk, mengubah jumlah kuantitas beli, dan melihat kalkulasi subtotal belanja secara langsung.", "Tinggi"],
        ["9", "Pemesanan (Checkout)", "Pengguna dapat mengonfirmasi alamat pengiriman, memilih metode pembayaran, dan menerbitkan pesanan resmi.", "Tinggi"],
        ["10", "Daftar Keinginan (Wishlist)", "Pengguna terdaftar dapat menyimpan produk yang disukai ke daftar keinginan dan menghapusnya sewaktu-waktu.", "Sedang"],
        ["11", "Pelacakan Pesanan (Tracking)", "Pengguna dapat memeriksa posisi pemrosesan pesanan secara mandiri cukup dengan menginput nomor resi pesanan.", "Sedang"],
        ["12", "Riwayat Pesanan Akun", "Pengguna dapat melihat rekaman seluruh pesanan yang pernah ia buat beserta rincian status terkininya.", "Sedang"],
        ["13", "Pengolahan Produk Admin", "Admin dapat menambah, mengedit, menghapus, dan mengunggah gambar produk, lengkap dengan harga, stok, ukuran, dan badge promosi.", "Tinggi"],
        ["14", "Pengolahan Kategori Admin", "Admin memiliki halaman khusus untuk mengelola data kategori barang, menentukan ikon visual, dan urutan tampilan.", "Tinggi"],
        ["15", "Pengolahan Pesanan Admin", "Admin dapat melihat daftar pesanan pelanggan, memfilter status (Pending/Processing/Shipped/Completed), dan memperbarui statusnya.", "Tinggi"],
        ["16", "Pengelolaan Pelanggan Admin", "Admin dapat melihat data pelanggan terdaftar beserta volume pesanannya, serta mengaktifkan/menonaktifkan akun.", "Sedang"],
        ["17", "Dashboard Analitik Admin", "Menampilkan ringkasan statistik total omzet toko, jumlah pesanan, produk stok menipis, dan barang terlaris.", "Tinggi"],
        ["18", "Laporan Penjualan (CSV)", "Admin dapat merekapitulasi penjualan berdasarkan rentang tanggal dan kategori, serta mengekspornya ke format berkas CSV.", "Sedang"],
        ["19", "Pengaturan Toko & Bank", "Admin dapat mengonfigurasi profil toko, biaya ongkir default, batas gratis ongkir, serta daftar rekening bank pembayaran.", "Sedang"],
        ["20", "Pergantian Bahasa (ID/EN)", "Pengguna dapat beralih tampilan bahasa antara Bahasa Indonesia dan Bahasa Inggris yang tersimpan pada sesi peramban.", "Sedang"],
        ["21", "Ulasan & Rating Produk", "Pelanggan terdaftar dapat memberikan penilaian bintang (1-5) dan komentar ulasan yang dapat dimoderasi oleh admin.", "Sedang"],
        ["22", "Kontak & Newsletter", "Pengunjung dapat mengirim pesan aduan via formulir kontak serta mendaftarkan email untuk berlangganan newsletter promo.", "Rendah"]
    ],
    [800, 2600, 5200, 1400]
);

$gen->addSubSectionHeading("3.1.5 Kebutuhan Non-Fungsional Sistem (Non-Functional Requirements)");
$gen->addBodyParagraph("Kebutuhan non-fungsional memastikan sistem beroperasi dengan performa, reliabilitas, dan keamanan yang terjamin:", false);
$gen->addBullet("Performance (Kinerja):", "Website dirancang memiliki waktu respons rendering yang cepat. Aset gambar dioptimalkan dan kueri basis data memanfaatkan eager loading pada Eloquent ORM guna meminimalkan latensi pemuatan halaman.");
$gen->addBullet("Security (Keamanan Data):", "Kredensial kata sandi seluruh pengguna diamankan menggunakan algoritma hashing Bcrypt bawaan Laravel. Setiap formulir masukan dilindungi oleh token CSRF untuk menangkal serangan pemalsuan permintaan antar situs. Rute administratif (/admin/*) diproteksi secara ketat menggunakan middleware otentikasi ganda.");
$gen->addBullet("Usability (Kemudahan Penggunaan):", "Tata letak tombol dan tata navigasi dirancang bersih dan mudah dipahami, sehingga mempermudah pembeli awam dalam menemukan produk hingga menyelesaikan proses transaksi belanja.");
$gen->addBullet("Compatibility (Kompatibilitas Lintas Perangkat):", "Website dapat dioperasikan secara prima melalui berbagai peramban modern populer seperti Google Chrome, Mozilla Firefox, Microsoft Edge, dan Safari pada perangkat komputer maupun smartphone.");
$gen->addBullet("Reliability (Keandalan):", "Data pesanan dan transaksi belanja tersimpan secara konsisten dan terisolasi. Jika terjadi kegagalan pengisian form, sistem secara otomatis memberikan umpan balik kesalahan yang spesifik.");

$gen->addSubSectionHeading("3.1.6 Aturan Bisnis dan Validasi Data");
$gen->addBodyParagraph("Sistem TrendUP memberlakukan aturan bisnis dan validasi data yang tegas:", false);
$gen->addNumbered("1", "Autentikasi Mandiri", "Pendaftaran akun oleh publik melalui form registrasi selalu menghasilkan akun dengan hak akses user (pelanggan).");
$gen->addNumbered("2", "Validasi Email dan Kata Sandi", "Format alamat email wajib valid dan tidak boleh terdaftar ganda. Kata sandi minimal terdiri atas 6 karakter dan wajib dikonfirmasi ulang pada saat mendaftar.");
$gen->addNumbered("3", "Validasi Nilai Finansial dan Kuantitas", "Harga satuan barang dan kuantitas stok wajib berupa angka non-negatif yang divalidasi ketat oleh logika backend Laravel.");
$gen->addNumbered("4", "Snapshot Data Pesanan", "Rincian produk pada tabel order_items disimpan secara terpisah sebagai salinan mandiri (snapshot nama, harga, dan gambar) agar nilai riwayat transaksi masa lalu tidak berubah meskipun produk master diedit atau dihapus oleh admin di masa depan.");
$gen->addNumbered("5", "Perhitungan Laporan Omzet", "Akumulasi laporan pendapatan penjualan hanya memperhitungkan transaksi pesanan yang memiliki status resmi selesai (completed).");

$gen->addSubSectionHeading("3.1.7 Use Case Diagram dan Deskripsi Use Case");
$gen->addBodyParagraph("Interaksi aktor manusia terhadap sistem dimodelkan melalui diagram Use Case berikut:");

$gen->addFigureBox("GAMBAR USE CASE DIAGRAM SISTEM TrendUP", "Gambar 1 Use Case Diagram Sistem TrendUP");

$gen->addTableCaption("Tabel 3 Deskripsi Use Case Admin");
$gen->addTable(
    ["Use Case", "Aktor", "Deskripsi Fungsionalitas"],
    [
        ["Login Admin", "Admin", "Admin masuk ke sistem menggunakan akun berwenang. Sistem memeriksa kredensial dan hak akses sebelum membuka akses ke dashboard."],
        ["Logout Admin", "Admin", "Admin keluar dari akun dan mengakhiri sesi kerja administratif dengan aman."],
        ["Kelola Produk", "Admin", "Admin mengelola katalog produk, mencakup melihat daftar, menambah barang baru (harga, stok, ukuran, gambar), mengedit data, dan menghapus barang."],
        ["Kelola Kategori", "Admin", "Admin mengelola pengelompokan jenis barang, mengatur ikon visual, dan urutan tampilannya pada etalase toko."],
        ["Kelola Pesanan", "Admin", "Admin memantau daftar order pesanan pelanggan, memeriksa rincian alamat pengiriman, dan memperbarui status pemrosesan pesanan."],
        ["Kelola Pelanggan", "Admin", "Admin melihat profil pelanggan terdaftar dan dapat menonaktifkan akun yang melanggar ketentuan toko."],
        ["Kelola Laporan", "Admin", "Admin memfilter rekapitulasi transaksi pesanan berstatus selesai berdasarkan rentang tanggal dan mengekspor hasilnya ke format berkas CSV."],
        ["Pengaturan Toko", "Admin", "Admin mengonfigurasi informasi kontak toko, batas gratis ongkir, tarif ongkir standar, dan daftar rekening bank penerima."]
    ],
    [2400, 1600, 6000]
);

$gen->addTableCaption("Tabel 4 Deskripsi Use Case User");
$gen->addTable(
    ["Use Case", "Aktor", "Deskripsi Fungsionalitas"],
    [
        ["Registrasi Akun", "User", "Pengunjung mendaftarkan akun baru dengan mengisikan nama, email, nomor HP, dan password."],
        ["Login & Logout", "User", "Pelanggan masuk ke akun pribadinya untuk memulai sesi belanja dan keluar dari akun saat selesai."],
        ["Melihat & Mencari Produk", "User", "Pelanggan menjelajahi etalase belanja, mencari barang dengan kata kunci, dan memfilter berdasarkan kategori busana/jam."],
        ["Melihat Detail Produk", "User", "Pelanggan membuka halaman rincian barang untuk memeriksa gambar, harga, deskripsi bahan, variasi ukuran, dan ulasan pembeli."],
        ["Kelola Keranjang Belanja", "User", "Pelanggan memasukkan barang yang dipilih ke keranjang belanja, menentukan kuantitas, dan menghitung subtotal biaya."],
        ["Proses Pemesanan (Checkout)", "User", "Pelanggan mengisi rincian alamat pengiriman, memilih metode pembayaran, dan mengonfirmasi pesanan hingga terbit nomor transaksi unik."],
        ["Pelacakan Pesanan (Tracking)", "User", "Pelanggan memantau status pemrosesan paket barang secara mandiri menggunakan kode unik transaksi."],
        ["Kelola Wishlist & Profil", "User", "Pelanggan menyimpan barang favorit ke daftar keinginan serta memperbarui informasi profil dan kata sandi akunnya."],
        ["Memberikan Ulasan Produk", "User", "Pelanggan yang telah login dapat memberikan rating bintang (1-5) dan testimoni tertulis pada produk yang tersedia."]
    ],
    [2600, 1400, 6000]
);

$gen->addSubSectionHeading("3.1.8 Activity Diagram dan Alur Aktivitas Sistem");
$gen->addBodyParagraph("Alur kerja sistem TrendUP dimodelkan ke dalam 12 alur aktivitas utama:", false);
$gen->addNumbered("1", "Aktivitas Registrasi Akun", "Pengguna membuka form register -> Mengisi data nama, email, telepon, dan password -> Sistem memvalidasi input -> Jika data valid, password dienkripsi dengan Bcrypt dan data disimpan ke tabel users -> Sistem menampilkan notifikasi berhasil dan mengarahkan ke halaman login.");
$gen->addNumbered("2", "Aktivitas Login dan Logout", "Pengguna memasukkan email dan password -> Sistem memeriksa kecocokan data -> Jika benar, sesi login aktif dibuat dan halaman diarahkan sesuai peran (admin ke dashboard, user ke toko) -> Pada saat logout dipilih, sistem menghancurkan sesi dan kembali ke halaman login.");
$gen->addNumbered("3", "Aktivitas Penelusuran Katalog Produk", "Pengguna membuka menu Shop -> Sistem menjalankan kueri ke basis data untuk mengambil daftar produk aktif -> Sistem menampilkan katalog barang dalam bentuk kartu produk responsif.");
$gen->addNumbered("4", "Aktivitas Pemilihan Kategori Produk", "Pengguna mengklik ikon salah satu kategori (Jam Tangan, Jam Dinding, Baju, Sepatu, dll) -> Sistem memfilter basis data berdasarkan category_id -> Sistem menyajikan daftar produk yang relevan.");
$gen->addNumbered("5", "Aktivitas Pencarian Produk", "Pengguna mengetikkan nama barang pada kolom pencarian -> Sistem mencari kecocokan nama produk -> Jika ditemukan, sistem menampilkan barang yang sesuai; jika tidak, muncul pesan informasi barang tidak ditemukan.");
$gen->addNumbered("6", "Aktivitas Melihat Detail Produk", "Pengguna mengklik salah satu kartu produk -> Sistem mengambil data produk lengkap berserta relasi ulasannya -> Halaman detail menampilkan foto produk, harga, variasi ukuran, deskripsi, dan ulasan konsumen.");
$gen->addNumbered("7", "Aktivitas Tambah ke Keranjang", "Pengguna memilih ukuran dan jumlah barang lalu menekan tombol beli -> Sistem memeriksa ketersediaan stok fisik -> Jika stok mencukupi, item ditambahkan ke keranjang belanja dan kuantitas keranjang diperbarui.");
$gen->addNumbered("8", "Aktivitas Pemesanan (Checkout)", "Pengguna membuka keranjang belanja dan menekan tombol checkout -> Sistem memeriksa status login -> Pengguna mengisi formulir alamat pengiriman dan memilih metode pembayaran -> Sistem membuat record pesanan baru pada tabel orders dan menduplikasi data rincian item ke tabel order_items -> Kode pesanan unik diterbitkan.");
$gen->addNumbered("9", "Aktivitas Pelacakan Pesanan", "Pengguna membuka menu tracking -> Memasukkan nomor pesanan unik -> Sistem mencari data pesanan pada database -> Sistem menampilkan status pemrosesan paket (Pending, Processing, Shipped, atau Completed).");
$gen->addNumbered("10", "Aktivitas Kelola Produk Admin", "Admin login ke dashboard -> Membuka menu Produk -> Memilih aksi Tambah/Edit/Hapus -> Sistem memvalidasi input -> Data produk dan file gambar disimpan ke server -> Tampilan katalog diperbarui secara seketika.");
$gen->addNumbered("11", "Aktivitas Kelola Pesanan Admin", "Admin membuka menu Pesanan -> Sistem menampilkan daftar seluruh pesanan masuk -> Admin memilih satu pesanan dan mengubah status pengiriman -> Perubahan status tersimpan di database dan dapat dipantau pembeli.");
$gen->addNumbered("12", "Aktivitas Pembuatan Laporan Penjualan", "Admin membuka menu Laporan Penjualan -> Memilih rentang tanggal dan kategori -> Sistem mengakumulasikan transaksi berstatus completed -> Hasil laporan omzet ditampilkan dan dapat diekspor ke file CSV.");

$gen->addSubSectionHeading("3.1.9 Perancangan Antarmuka (Wireframe)");
$gen->addBodyParagraph("Perancangan sketsa tata letak antarmuka pengguna (wireframe) disusun sebelum tahap pengkodean guna memastikan hierarki visual yang ergonomis dan konsisten.");

$gen->addFigureBox("WIREFRAME HALAMAN LOGIN & REGISTER", "Gambar 3 Wireframe Halaman Login & Register");
$gen->addFigureBox("WIREFRAME HALAMAN BERANDA & SHOP KATALOG", "Gambar 4 Wireframe Halaman Beranda & Shop Katalog");
$gen->addFigureBox("WIREFRAME HALAMAN DETAIL PRODUK & KERANJANG", "Gambar 5 Wireframe Halaman Detail Produk & Keranjang Belanja");
$gen->addFigureBox("WIREFRAME HALAMAN DASHBOARD & PENGELOLAAN DATA ADMIN", "Gambar 6 Wireframe Halaman Dashboard Admin & Pengelolaan Data");

$gen->addSubSectionHeading("3.1.10 Entity Relationship Diagram (ERD) dan Relasi Tabel");
$gen->addBodyParagraph("Struktur penyimpanan data relasional pada toko online TrendUP dimodelkan secara komprehensif melalui Entity Relationship Diagram (ERD) berikut:");

$gen->addFigureBox("DIAGRAM RELASI ENTITAS (ERD) SISTEM TrendUP", "Gambar 2 Entity Relationship Diagram (ERD) Toko Online TrendUP");

$gen->addBodyParagraph("Penjelasan Relasi Antarentitas Basis Data TrendUP:", false);
$gen->addBullet("Kategori dan Produk (categories -> products):", "Relasi One-to-Many. Satu kategori dapat menaungi banyak produk pakaian maupun jam, sedangkan setiap produk terikat secara eksklusif pada satu kategori melalui foreign key category_id.");
$gen->addBullet("Pengguna dan Pesanan (users -> orders):", "Relasi One-to-Many. Satu pengguna pelanggan dapat melakukan transaksi pemesanan berkali-kali sepanjang riwayat akunnya.");
$gen->addBullet("Pesanan dan Rincian Item (orders -> order_items):", "Relasi One-to-Many. Satu pesanan dapat memuat banyak item barang belanjaan. Data nama dan harga pada order_items disimpan sebagai snapshot mandiri agar riwayat pesanan tidak terpengaruh perubahan harga master.");
$gen->addBullet("Pengguna dan Wishlist (users -> wishlists <- products):", "Relasi Many-to-Many melalui tabel perantara wishlists yang diberi batasan indeks unik pada kombinasi user_id dan product_id guna mencegah duplikasi barang favorit.");
$gen->addBullet("Pengguna dan Ulasan (users -> reviews <- products):", "Relasi One-to-Many yang menghubungkan penilaian rating dan komentar ulasan pelanggan pada produk yang dibeli, dilengkapi dengan dukungan lampiran media foto/video berformat JSON.");

$gen->addSectionHeading("3.2 Alur Perencanaan dan Pelaksanaan");
$gen->addBodyParagraph("Pengembangan proyek website TrendUP dilaksanakan melalui 8 tahapan metodis:", false);
$gen->addNumbered("1", "Analisis Kebutuhan & Perumusan Masalah", "Mengidentifikasi kendala toko offline, menyusun batasan sistem, menyusun Business Model Canvas, dan merumuskan spesifikasi kebutuhan perangkat lunak.");
$gen->addNumbered("2", "Perancangan UI/UX & Wireframe", "Merancang konsep visual, tata letak antarmuka, dan komponen interaktif halaman web toko serta panel admin.");
$gen->addNumbered("3", "Persiapan Lingkungan Pengembangan", "Menyiapkan software Visual Studio Code, runtime PHP 8.2+, modul Apache & MySQL pada XAMPP, Composer, framework Laravel 11, serta inisialisasi Git/GitHub.");
$gen->addNumbered("4", "Pemodelan Basis Data & Migrasi Skema", "Menyusun skrip migrasi tabel pada Laravel untuk tabel users, categories, products, orders, order_items, wishlists, reviews, sales_reports, settings, bank_accounts, contact_messages, dan newsletter_subscribers.");
$gen->addNumbered("5", "Implementasi Front-End & Blade Templating", "Membangun antarmuka halaman web responsif berbasis Blade Views yang diintegrasikan dengan Bootstrap 5.3.3 dan pustaka ikon Font Awesome.");
$gen->addNumbered("6", "Implementasi Logika Back-End & Eloquent ORM", "Menulis kode controller, logika autentikasi, enkripsi password Bcrypt, middleware proteksi admin, alur kalkulasi keranjang, dan pemrosesan pesanan.");
$gen->addNumbered("7", "Pengujian Sistem (Testing & Debugging)", "Melakukan pengujian fungsionalitas metode black-box untuk memastikan seluruh tombol, tautan rute, validasi form, dan transaksi checkout bebas dari bug.");
$gen->addNumbered("8", "Evaluasi, Konsultasi, dan Dokumentasi", "Melakukan asistensi hasil pengujian bersama guru pembimbing Ibu Septi Retno, M.Pd., melakukan perbaikan masukan, dan menyusun laporan akhir.");

$gen->addSectionHeading("3.3 Alat dan Bahan");
$gen->addBodyParagraph("Perangkat keras dan perangkat lunak yang digunakan dalam pengerjaan proyek ini meliputi:", false);
$gen->addBullet("Perangkat Keras (Hardware):", "Laptop Lenovo ThinkPad / Komputer Laboratorium RPL SMKN 4 Malang dengan spesifikasi prosesor Intel Core i5, memori RAM 8GB / 16GB, dan penyimpanan media SSD 512GB.");
$gen->addBullet("Sistem Operasi:", "Microsoft Windows 10 / Windows 11 (64-bit).");
$gen->addBullet("Web Server & RDBMS:", "Paket perangkat lunak XAMPP (Apache Web Server & MySQL / SQLite driver).");
$gen->addBullet("Bahasa Pemrograman & Framework:", "Bahasa pemrograman PHP versi 8.2+, JavaScript (ES6), dan Framework Laravel versi 11.56.1.");
$gen->addBullet("Framework CSS & Ikon:", "Bootstrap versi 5.3.3 dan Font Awesome Icon Library.");
$gen->addBullet("Teks Editor:", "Visual Studio Code (VS Code) dengan ekstensi PHP Intelephense dan Laravel Blade Snippets.");
$gen->addBullet("Peramban Web:", "Google Chrome dan Microsoft Edge untuk inspeksi elemen dan simulasi responsivitas tampilan.");
$gen->addBullet("Version Control:", "Git dan repositori daring GitHub untuk manajemen kode sumber.");

$gen->addSectionHeading("3.4 Jadwal Proyek (perencanaan, pelaksanaan, pelaporan)");
$gen->addBodyParagraph("Rangkaian jadwal pengerjaan proyek PJBL TrendUP terhitung sejak tahap inisiasi gagasan hingga pelaporan akhir dijadwalkan secara sistematis pada tabel berikut:");

$gen->addTableCaption("Tabel 5 Jadwal Pelaksanaan Proyek TrendUP");
$gen->addTable(
    ["No", "Rincian Kegiatan Proyek", "Durasi Waktu Pelaksanaan", "Keterangan / Hasil Luaran"],
    [
        ["1", "Analisis Kebutuhan & Problem Statement", "20 – 24 Juli 2026", "Dokumen kebutuhan fungsional, BMC, dan batasan sistem."],
        ["2", "Persiapan Lingkungan & Setup Proyek", "25 – 26 Juli 2026", "Instalasi Laravel 11, setup VS Code, integrasi Git/GitHub."],
        ["3", "Perancangan UI/UX & Wireframing", "27 – 31 Juli 2026", "Sketsa desain visual antarmuka halaman publik dan admin."],
        ["4", "Implementasi Front-End & Blade Views", "01 – 14 Agustus 2026", "Penyusunan komponen tampilan Blade dan Bootstrap 5.3.3."],
        ["5", "Perancangan Basis Data & Migrasi", "15 – 25 Agustus 2026", "Pembuatan migration tabel relasional dan model Eloquent."],
        ["6", "Implementasi Logika Backend & Auth", "26 Agustus – 15 September 2026", "Pengkodean Controller, middleware admin, dan checkout."],
        ["7", "Fitur Tambahan, Review & Multi-Bahasa", "16 – 25 September 2026", "Implementasi wishlist, ulasan rating, ekspor CSV, sesi ID/EN."],
        ["8", "Pengujian Fungsional (Testing)", "26 September – 15 Oktober 2026", "Pengujian black-box, perbaikan error, optimasi responsivitas."],
        ["9", "Bimbingan & Konsultasi Pembimbing", "16 Oktober – 10 November 2026", "Asistensi berkala bersama Ibu Septi Retno, M.Pd."],
        ["10", "Penyusunan Naskah Laporan Akhir", "11 – 20 November 2026", "Penyelesaian dokumentasi laporan lengkap hasil proyek."]
    ],
    [800, 3200, 2600, 3400]
);

// ==========================================
// 8. BAB IV HASIL PROYEK
// ==========================================
$gen->addChapterHeading("BAB IV", "HASIL PROYEK");

$gen->addSectionHeading("4.1 Hasil Produk (barang/jasa)");
$gen->addBodyParagraph("Proyek ini berhasil menghasilkan produk perangkat lunak berupa aplikasi toko online modern yang terintegrasi penuh (full-stack web application) bernama TrendUP. Produk ini mengintegrasikan antarmuka front-end responsif berbasis framework Laravel 11 dengan basis data relasional. Seluruh modul dirancang untuk memudahkan operasional jual beli produk busana dan aneka koleksi jam.");

$gen->addBodyParagraph("Rincian hasil implementasi antarmuka dan modul fungsional sistem TrendUP dijabarkan sebagai berikut:", false);

$gen->addBullet("1. Halaman Beranda Publik (Landing Page):", "Menyajikan visualisasi hero banner promosi yang memikat, pengenalan identitas toko TrendUP, etalase sorotan kategori utama, serta daftar produk unggulan (Bestseller) dan produk terbaru (New Arrivals). Dilengkapi bilah navigasi atas dengan indikator keranjang dan tombol pergantian bahasa (ID/EN).");
$gen->addFigureBox("TAMPILAN HALAMAN BERANDA (LANDING PAGE)", "Gambar 7 Implementasi Halaman Beranda (Landing Page)");

$gen->addBullet("2. Halaman Katalog Toko (Shop) & Filter Interaktif:", "Menampilkan seluruh koleksi barang dalam format kartu produk modern. Halaman ini dilengkapi fitur pencarian langsung (live search), filterisasi kategori produk, serta pengurutan berdasarkan harga termurah, harga termahal, maupun abjad nama produk.");
$gen->addFigureBox("TAMPILAN HALAMAN KATALOG PRODUK (SHOP) & FILTER", "Gambar 8 Implementasi Halaman Katalog Produk (Shop) & Filter");

$gen->addBullet("3. Halaman Detail Produk & Ulasan Pembeli:", "Menyajikan visual foto produk beresolusi tinggi, informasi lencana promosi (Badge NEW/SALE), ketersediaan kuantitas stok fisik, opsi variasi ukuran (sizes), deskripsi spesifikasi bahan, tombol masukkan ke keranjang belanja, tombol simpan ke daftar wishlist, serta bagian form testimoni rating ulasan konsumen.");
$gen->addFigureBox("TAMPILAN HALAMAN DETAIL PRODUK & ULASAN", "Gambar 9 Implementasi Halaman Detail Produk & Ulasan");

$gen->addBullet("4. Halaman Keranjang Belanja (Shopping Cart):", "Memfasilitasi pembeli untuk meninjau kembali daftar barang yang akan dibeli, mengubah jumlah kuantitas per item barang secara fleksibel, menghapus item belanjaan, serta melihat ringkasan subtotal harga belanja sebelum melangkah ke proses checkout.");
$gen->addFigureBox("TAMPILAN HALAMAN KERANJANG BELANJA (CART)", "Gambar 10 Implementasi Halaman Keranjang Belanja (Cart)");

$gen->addBullet("5. Halaman Checkout & Konfirmasi Pemesanan:", "Menyediakan formulir validasi alamat pengiriman (nama penerima, telepon, alamat rumah, kota, kode pos), opsi pemilihan metode pembayaran (Transfer Bank, Saldo E-Wallet, atau COD), serta kalkulasi total biaya termasuk ongkos kirim. Setelah konfirmasi dikirim, sistem secara otomatis menerbitkan kode transaksi unik (Order Number).");
$gen->addFigureBox("TAMPILAN HALAMAN CHECKOUT & KONFIRMASI PESANAN", "Gambar 11 Implementasi Halaman Checkout & Konfirmasi Pesanan");

$gen->addBullet("6. Halaman Pelacakan Pesanan (Order Tracking):", "Memfasilitasi pembeli untuk memantau status pesanan barang secara independen cukup dengan memasukkan kode unik pesanan tanpa perlu melalui proses login.");
$gen->addFigureBox("TAMPILAN HALAMAN PELACAKAN PESANAN (TRACKING)", "Gambar 12 Implementasi Halaman Pelacakan Pesanan (Tracking)");

$gen->addBullet("7. Panel Dashboard Utama Administrator:", "Menyajikan pusat kendali operasional bagi pengelola toko. Dashboard menyajikan ringkasan indikator performa utama (KPI), meliputi total akumulasi pendapatan, volume pesanan masuk, daftar peringatan produk dengan kuantitas stok yang menipis, serta grafik tren produk terlaris.");
$gen->addFigureBox("TAMPILAN HALAMAN DASHBOARD UTAMA ADMIN", "Gambar 13 Implementasi Halaman Dashboard Utama Admin");

$gen->addBullet("8. Modul Manajemen Produk & Kategori Admin:", "Admin dibekali antarmuka CRUD lengkap untuk memanipulasi data barang (menambah produk baru, mengunggah foto, memperbarui stok fisik dan variasi ukuran, menyunting harga) serta menata hierarki kategori produk.");
$gen->addFigureBox("TAMPILAN HALAMAN MANAJEMEN PRODUK & KATEGORI ADMIN", "Gambar 14 Implementasi Halaman Manajemen Produk & Kategori Admin");

$gen->addBullet("9. Modul Manajemen Pesanan & Laporan Penjualan (Ekspor CSV):", "Admin dapat memantau pesanan masuk secara komprehensif, mengubah status pesanan dari Pending menjadi Processing, Shipped, hingga Completed. Modul laporan memungkinkan admin memfilter data transaksi berdasarkan rentang tanggal dan mengekspor rekapitulasi penjualan ke format berkas CSV.");
$gen->addFigureBox("TAMPILAN HALAMAN MANAJEMEN PESANAN & LAPORAN PENJUALAN", "Gambar 15 Implementasi Halaman Manajemen Pesanan & Laporan Penjualan");

$gen->addSectionHeading("4.2 Penjelasan Produk");
$gen->addBodyParagraph("Sistem informasi toko online TrendUP dibangun dengan mengadopsi standar arsitektur perangkat lunak yang kokoh. Pada lapisan antarmuka (front-end), sistem memanfaatkan Blade Template Engine yang dipadukan dengan pustaka Bootstrap 5.3.3 dan stylesheet kustom, menjamin rendering halaman yang ringan, adaptif, dan responsif di berbagai resolusi layar.");

$gen->addBodyParagraph("Pada lapisan logika server (back-end), seluruh alur dikendalikan oleh Controller yang dipisahkan ke dalam dua namespace: App\\Http\\Controllers\\Site untuk melayani pengguna publik, dan App\\Http\\Controllers\\Admin untuk melayani kebutuhan administratif. Sistem autentikasi didukung penuh oleh session manager Laravel yang dilengkapi enkripsi kata sandi menggunakan standar Bcrypt. Lapisan keamanan sistem diperkuat oleh middleware EnsureUserIsAdmin yang mengaudit setiap permintaan ke rute /admin/*, menolak akses pengguna biasa dengan kode respon HTTP 403 Forbidden. Sementara itu, integrasi basis data ditangani secara otomatis oleh Eloquent ORM, yang menjamin integritas referensial dan keakuratan hubungan antarentitas data.");

$gen->addSectionHeading("4.3 Keunggulan Produk");
$gen->addBodyParagraph("Produk website TrendUP memiliki sejumlah keunggulan komparatif:", false);
$gen->addNumbered("1", "Alur E-Commerce Terintegrasi Penuh (End-to-End)", "Menyediakan pengalaman belanja lengkap mulai dari eksplorasi produk, filter kategori, keranjang belanja, proses pemesanan, penerbitan invoice transaksi, hingga pelacakan resi pesanan mandiri.");
$gen->addNumbered("2", "Pusat Kendali Admin Terpadu & Ekspor Laporan CSV", "Mempermudah pemilik toko memantau produk dengan stok menipis, memproses antrean pesanan masuk, serta merekapitulasi data omzet penjualan berkala yang dapat diunduh ke format spreadsheet CSV.");
$gen->addNumbered("3", "Keamanan Data Berlapis", "Menerapkan enkripsi password Bcrypt, proteksi terhadap serangan Cross-Site Request Forgery (CSRF), pembatasan akses ketat berbasis peran (role-based access control), serta mekanisme snapshot data pada item pesanan.");
$gen->addNumbered("4", "Dukungan Multi-Bahasa Dinamis (ID/EN)", "Pengguna dapat dengan mudah beralih bahasa tampilan antara Bahasa Indonesia dan Bahasa Inggris secara instan melalui penyimpanan preferensi sesi.");
$gen->addNumbered("5", "Arsitektur Kode Terstruktur dan Skalabel", "Dibangun di atas fondasi Laravel 11 dengan arsitektur MVC yang bersih, memudahkan pengembang lain dalam memperluas fungsionalitas aplikasi di masa depan.");

$gen->addSectionHeading("4.4 Kelemahan Produk");
$gen->addBodyParagraph("Di samping berbagai kelebihan yang dimiliki, sistem TrendUP saat ini masih memiliki beberapa batasan fungsional:", false);
$gen->addNumbered("1", "Penyimpanan Keranjang Belanja Sisi Klien", "Data keranjang belanja sebelum checkout saat ini masih diproses pada penyimpanan peramban lokal (client-side JavaScript), sehingga daftar keranjang belum dapat tersinkronisasi secara otomatis jika pengguna beralih perangkat sebelum login.");
$gen->addNumbered("2", "Ketiadaan Integrasi Otomatis Gerbang Pembayaran", "Opsi metode pembayaran (Transfer Bank, E-Wallet, COD) masih bersifat konfirmasi manual dan belum terhubung langsung dengan API payment gateway resmi (seperti Midtrans atau Xendit).");
$gen->addNumbered("3", "Kalkulasi Biaya Pengiriman Masih Bersifat Flat Rate", "Penentuan biaya ongkos kirim saat ini masih menggunakan tarif tetap yang dikonfigurasikan pada menu pengaturan admin, belum terhubung secara dinamis dengan API layanan ekspedisi logistik (seperti RajaOngkir).");
$gen->addNumbered("4", "Antarmuka Khusus Manajemen Pesan Kontak & Newsletter Belum Tersedia", "Data pesan kontak masuk dan email langganan newsletter telah tersimpan di dalam database, namun belum dilengkapi modul antarmuka khusus di panel admin untuk membalas pesan atau melakukan pengiriman pesan massal.");

$gen->addSectionHeading("4.5 Tindak Lanjut");
$gen->addBodyParagraph("Berdasarkan evaluasi terhadap batasan sistem saat ini, rencana tindak lanjut pengembangan aplikasi TrendUP ke depan meliputi:", false);
$gen->addNumbered("1", "Integrasi Gerbang Pembayaran (Payment Gateway)", "Menghubungkan proses checkout dengan API pembayaran pihak ketiga (seperti Midtrans atau Xendit) guna mendukung transaksi instan via QRIS, Virtual Account bank, dan dompet digital dengan verifikasi status pembayaran otomatis.");
$gen->addNumbered("2", "Integrasi API Logistik Ekspedisi (RajaOngkir)", "Mengintegrasikan API ekspedisi kurir agar sistem dapat menghitung ongkos kirim secara presisi berdasarkan bobot barang dan koordinat kota tujuan, serta menyediakan nomor resi pelacakan kurir secara real-time.");
$gen->addNumbered("3", "Sinkronisasi Keranjang Belanja Berbasis Server", "Memindahkan logika penampungan item keranjang belanja ke basis data server untuk pengguna yang telah melakukan autentikasi, sehingga keranjang belanja tetap tersimpan konsisten lintas perangkat.");
$gen->addNumbered("4", "Otomasi Notifikasi Transaksi", "Membangun fitur pengiriman notifikasi instan berupa konfirmasi pesanan dan resi pengiriman secara otomatis ke akun email atau nomor WhatsApp pengguna.");

// ==========================================
// 9. BAB V PENUTUP
// ==========================================
$gen->addChapterHeading("BAB V", "PENUTUP");

$gen->addSectionHeading("5.1 Kesimpulan");
$gen->addBodyParagraph("Berdasarkan seluruh rangkaian proses perancangan, implementasi, dan pengujian yang telah dilaksanakan pada proyek Project Based Learning (PJBL) ini, dapat ditarik beberapa kesimpulan pokok:", false);
$gen->addNumbered("1", "Keberhasilan Pembangunan Aplikasi E-Commerce", "Proyek ini telah berhasil membangun sistem informasi toko online modern bernama TrendUP berbasis framework Laravel 11 dan basis data relasional, yang berjalan secara stabil dan optimal pada web server lokal XAMPP.");
$gen->addNumbered("2", "Ketercapaian Seluruh Kebutuhan Fungsional", "Seluruh modul utama yang dirumuskan pada tahap perencanaan telah berhasil diwujudkan dengan baik, meliputi katalog produk responsif, fitur pencarian dan filter kategori, manajemen keranjang belanja, alur checkout, pelacakan pesanan independen, sistem ulasan/rating, dukungan multi-bahasa, serta panel Dashboard Admin yang menyediakan fasilitas CRUD terpadu dan ekspor laporan penjualan ke format CSV.");
$gen->addNumbered("3", "Penerapan Arsitektur Perangkat Lunak yang Bersih", "Penerapan arsitektur Model-View-Controller (MVC), migrasi database, Eloquent ORM, serta pemisahan otorisasi menggunakan middleware pada Laravel terbukti mampu menghasilkan kode program yang terstruktur, aman dari kerentanan umum, rapi, dan mudah dikembangkan lebih lanjut.");
$gen->addNumbered("4", "Peningkatan Kompetensi Kejuruan Siswa", "Pengerjaan proyek ini memberikan pengalaman belajar yang sangat berharga bagi siswa dalam memahami siklus hidup pengembangan perangkat lunak (SDLC), memperdalam logika pemrograman back-end, serta menumbuhkan kedisiplinan dan tanggung jawab profesional.");

$gen->addSectionHeading("5.2 Saran");
$gen->addBodyParagraph("Guna penyempurnaan dan pengembangan sistem TrendUP di masa mendatang, disarankan beberapa langkah strategis:", false);
$gen->addNumbered("1", "Penerapan Sistem Pembayaran Otomatis", "Diharapkan pada pengembangan tahap lanjutan dapat diintegrasikan layanan Payment Gateway resmi guna mewujudkan verifikasi transaksi yang instan dan meminimalkan beban verifikasi manual oleh admin.");
$gen->addNumbered("2", "Integrasi Layanan Logistik Dinamis", "Perlu dilakukan integrasi dengan layanan API ekspedisi kurir nasional untuk menghitung ongkos kirim secara akurat berdasarkan berat barang dan wilayah penerima.");
$gen->addNumbered("3", "Penyimpanan Keranjang di Sisi Server", "Disarankan agar penampungan data keranjang belanja dimigrasikan ke tabel basis data server bagi pengguna terdaftar untuk menjamin persistensi data belanja di berbagai perangkat.");
$gen->addNumbered("4", "Peningkatan Pengujian Terotomatisasi", "Disarankan untuk melengkapi proyek dengan pengujian perangkat lunak terotomatisasi (Automated Feature & Unit Testing) memanfaatkan PHPUnit bawaan Laravel guna memastikan kestabilan kode saat penambahan fitur baru.");

// ==========================================
// 10. DAFTAR PUSTAKA
// ==========================================
$gen->addChapterHeading("DAFTAR PUSTAKA", "");

$refs = [
    "Arafat, M. (2022). Pembangunan Sistem Informasi Pemesanan Online Berbasis Website pada Usaha Mikro. Jurnal Rekayasa Teknologi dan Informasi, 5(1), 1–8.",
    "Enterprise, J. (2021). Pemrograman Web Praktis dengan PHP dan MySQL. Jakarta: PT Elex Media Komputindo.",
    "Kotler, P., & Armstrong, G. (2018). Principles of Marketing (17th ed.). London: Pearson Education.",
    "Laudon, K. C., & Traver, C. G. (2020). E-Commerce: Business, Technology, Society (16th ed.). London: Pearson Education.",
    "Maharani, P. (2025). Pengembangan Aplikasi Berbasis Web Menggunakan Arsitektur Komponen Modern. Jurnal Informatika dan Sistem Informasi, 8(2), 12–19.",
    "Marcotte, E. (2011). Responsive Web Design. New York: A Book Apart.",
    "Otwell, T. (2024). Laravel Documentation: The PHP Framework for Web Artisans. Diakses dari https://laravel.com/docs",
    "Pressman, R. S., & Maxim, B. R. (2020). Software Engineering: A Practitioner's Approach (9th ed.). New York: McGraw-Hill Education.",
    "Stauffer, M. (2019). Laravel: Up & Running: A Framework for Building Modern PHP Apps (2nd ed.). Sebastopol: O'Reilly Media."
];

foreach ($refs as $ref) {
    $gen->addParagraph($ref, [
        'align' => 'both',
        'bold' => false,
        'size' => 22,
        'before' => 60,
        'after' => 60,
        'line' => 280,
        'indentLeft' => 720,
        'firstLine' => -720 // hanging indent
    ]);
}

// ==========================================
// 11. LAMPIRAN
// ==========================================
$gen->addChapterHeading("LAMPIRAN", "");

$gen->addSectionHeading("Link Repository GitHub");
$gen->addBodyParagraph("Kode sumber lengkap, file migrasi database, controller, dan aset antarmuka proyek toko online TrendUP dapat diakses secara publik melalui tautan repositori GitHub resmi berikut:\nhttps://github.com/akmas-cmd/website-TrendUP.git", false);

$gen->addSectionHeading("Dokumentasi Pengerjaan Proyek");
$gen->addFigureBox("DOKUMENTASI PENGERJAAN & TESTING SISTEM TrendUP", "Gambar 16 Dokumentasi Pengerjaan & Pengujian Sistem");

$gen->addSectionHeading("Struktur Tabel Basis Data Lengkap");
$gen->addBodyParagraph("Berikut adalah dokumentasi skema struktur tabel basis data relasional yang diterapkan pada sistem TrendUP:", false);

// Tabel 6 users
$gen->addTableCaption("Tabel 6 Struktur Tabel users");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "name", "varchar", "255", "Nama lengkap pengguna / pelanggan"],
        ["3", "email", "varchar", "255", "Unique, Alamat email terdaftar"],
        ["4", "phone", "varchar", "255", "Nullable, Nomor kontak telepon / HP"],
        ["5", "address", "text", "-", "Nullable, Alamat tempat tinggal lengkap"],
        ["6", "email_verified_at", "timestamp", "-", "Nullable, Waktu verifikasi email"],
        ["7", "password", "varchar", "255", "Kata sandi akun terenkripsi (Bcrypt)"],
        ["8", "role", "varchar", "255", "Hak akses peran ('admin' atau 'user')"],
        ["9", "is_active", "boolean", "1", "Status aktif akun (1=Aktif, 0=Nonaktif)"],
        ["10", "remember_token", "varchar", "100", "Nullable, Token sesi login permanen"],
        ["11", "created_at", "timestamp", "-", "Waktu rekaman data dibuat"],
        ["12", "updated_at", "timestamp", "-", "Waktu data terakhir diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 7 categories
$gen->addTableCaption("Tabel 7 Struktur Tabel categories");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "key", "varchar", "255", "Unique, Slug kategori (mis: cat_jam_tangan)"],
        ["3", "icon", "varchar", "255", "Nama class ikon visual Font Awesome"],
        ["4", "order", "int", "unsigned", "Nomor urutan posisi tampil kategori"],
        ["5", "created_at", "timestamp", "-", "Waktu data dibuat"],
        ["6", "updated_at", "timestamp", "-", "Waktu data diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 8 products
$gen->addTableCaption("Tabel 8 Struktur Tabel products");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "category_id", "bigint", "unsigned", "Foreign Key -> categories.id (Cascade)"],
        ["3", "name", "varchar", "255", "Nama item produk barang"],
        ["4", "price", "bigint", "unsigned", "Nilai harga satuan produk (Rupiah)"],
        ["5", "stock", "int", "unsigned", "Jumlah sisa stok barang fisik"],
        ["6", "badge", "varchar", "255", "Nullable, Lencana promosi ('NEW', 'SALE')"],
        ["7", "description", "text", "-", "Nullable, Rincian spesifikasi & bahan produk"],
        ["8", "sizes", "varchar", "255", "Nullable, Opsi variasi ukuran ('S,M,L,XL')"],
        ["9", "icon", "varchar", "255", "Nullable, Ikon produk tambahan"],
        ["10", "image", "varchar", "255", "Nullable, Path / nama file gambar produk"],
        ["11", "is_bestseller", "boolean", "1", "Status barang terlaris (Default: 0)"],
        ["12", "created_at", "timestamp", "-", "Waktu rekaman data dibuat"],
        ["13", "updated_at", "timestamp", "-", "Waktu data terakhir diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 9 orders
$gen->addTableCaption("Tabel 9 Struktur Tabel orders");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "user_id", "bigint", "unsigned", "Foreign Key -> users.id (Cascade)"],
        ["3", "order_number", "varchar", "255", "Unique, Kode transaksi unik untuk tracking"],
        ["4", "name", "varchar", "255", "Nama lengkap penerima paket pesanan"],
        ["5", "phone", "varchar", "255", "Nomor telepon aktif penerima"],
        ["6", "email", "varchar", "255", "Alamat email pemesan barang"],
        ["7", "address", "text", "-", "Alamat tujuan pengiriman paket lengkap"],
        ["8", "city", "varchar", "255", "Kota / Kabupaten tujuan pengiriman"],
        ["9", "zip", "varchar", "255", "Kode pos wilayah pengiriman"],
        ["10", "payment_method", "varchar", "255", "Metode bayar ('Transfer Bank', 'E-Wallet', 'COD')"],
        ["11", "subtotal", "bigint", "unsigned", "Akumulasi subtotal harga barang"],
        ["12", "shipping_fee", "bigint", "unsigned", "Biaya ongkos kirim pengiriman"],
        ["13", "total", "bigint", "unsigned", "Total keseluruhan tagihan pembayaran"],
        ["14", "status", "varchar", "255", "Status order ('pending', 'processing', 'shipped', 'completed')"],
        ["15", "created_at", "timestamp", "-", "Waktu transaksi pesanan dibuat"],
        ["16", "updated_at", "timestamp", "-", "Waktu data terakhir diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 10 order_items
$gen->addTableCaption("Tabel 10 Struktur Tabel order_items");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "order_id", "bigint", "unsigned", "Foreign Key -> orders.id (Cascade)"],
        ["3", "product_id", "bigint", "unsigned", "Nullable, FK -> products.id (Set Null)"],
        ["4", "name", "varchar", "255", "Salinan nama produk saat transaksi (Snapshot)"],
        ["5", "price", "bigint", "unsigned", "Salinan harga satuan saat transaksi"],
        ["6", "qty", "int", "unsigned", "Jumlah kuantitas barang yang dibeli"],
        ["7", "icon", "varchar", "255", "Nullable, Ikon produk"],
        ["8", "image", "varchar", "255", "Nullable, Salinan tautan foto barang"],
        ["9", "created_at", "timestamp", "-", "Waktu rincian item disimpan"],
        ["10", "updated_at", "timestamp", "-", "Waktu data diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 11 wishlists
$gen->addTableCaption("Tabel 11 Struktur Tabel wishlists");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "user_id", "bigint", "unsigned", "Foreign Key -> users.id (Cascade)"],
        ["3", "product_id", "bigint", "unsigned", "Foreign Key -> products.id (Cascade)"],
        ["4", "created_at", "timestamp", "-", "Waktu barang ditambahkan ke wishlist"],
        ["5", "updated_at", "timestamp", "-", "Waktu data diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 12 reviews
$gen->addTableCaption("Tabel 12 Struktur Tabel reviews");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "product_id", "bigint", "unsigned", "Foreign Key -> products.id (Cascade)"],
        ["3", "user_id", "bigint", "unsigned", "Foreign Key -> users.id (Cascade)"],
        ["4", "rating", "tinyint", "unsigned", "Skor nilai rating bintang (skala 1-5)"],
        ["5", "comment", "text", "-", "Nullable, Teks ulasan kepuasan pembeli"],
        ["6", "media", "json", "-", "Nullable, Bukti media foto/video format JSON"],
        ["7", "created_at", "timestamp", "-", "Waktu ulasan dikirimkan"],
        ["8", "updated_at", "timestamp", "-", "Waktu data diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 13 sales_reports
$gen->addTableCaption("Tabel 13 Struktur Tabel sales_reports");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "start_date", "date", "-", "Tanggal awal periode rekapitulasi"],
        ["3", "end_date", "date", "-", "Tanggal akhir periode rekapitulasi"],
        ["4", "category", "varchar", "255", "Nullable, Filter kategori (Null = Semua)"],
        ["5", "revenue", "bigint", "unsigned", "Akumulasi total omzet pendapatan bersih"],
        ["6", "orders_count", "int", "unsigned", "Total transaksi yang berstatus selesai"],
        ["7", "created_at", "timestamp", "-", "Waktu laporan dibukukan"],
        ["8", "updated_at", "timestamp", "-", "Waktu laporan diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 14 settings
$gen->addTableCaption("Tabel 14 Struktur Tabel settings");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "key", "varchar", "255", "Unique, Kunci konfigurasi (mis: store_name)"],
        ["3", "value", "text", "-", "Nullable, Nilai teks konfigurasi"],
        ["4", "created_at", "timestamp", "-", "Waktu konfigurasi disimpan"],
        ["5", "updated_at", "timestamp", "-", "Waktu konfigurasi diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 15 bank_accounts
$gen->addTableCaption("Tabel 15 Struktur Tabel bank_accounts");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "bank_name", "varchar", "255", "Nama lembaga perbankan (BCA, Mandiri, BRI)"],
        ["3", "account_number", "varchar", "255", "Nomor rekening tujuan transfer resmi toko"],
        ["4", "account_holder", "varchar", "255", "Nama pemilik rekening yang sah"],
        ["5", "created_at", "timestamp", "-", "Waktu data dibuat"],
        ["6", "updated_at", "timestamp", "-", "Waktu data diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 16 contact_messages
$gen->addTableCaption("Tabel 16 Struktur Tabel contact_messages");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "name", "varchar", "255", "Nama lengkap pengirim pesan"],
        ["3", "email", "varchar", "255", "Alamat email pengirim pesan"],
        ["4", "subject", "varchar", "255", "Topik / subjek pesan yang disampaikan"],
        ["5", "message", "text", "-", "Isi lengkap pesan aduan atau pertanyaan"],
        ["6", "created_at", "timestamp", "-", "Waktu pesan masuk"],
        ["7", "updated_at", "timestamp", "-", "Waktu status pesan diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

// Tabel 17 newsletter_subscribers
$gen->addTableCaption("Tabel 17 Struktur Tabel newsletter_subscribers");
$gen->addTable(
    ["No", "Nama Field", "Tipe Data", "Panjang / Atribut", "Keterangan"],
    [
        ["1", "id", "bigint", "unsigned", "Primary Key, Auto Increment"],
        ["2", "email", "varchar", "255", "Unique, Alamat email pelanggan newsletter"],
        ["3", "created_at", "timestamp", "-", "Waktu langganan newsletter didaftarkan"],
        ["4", "updated_at", "timestamp", "-", "Waktu data diperbarui"]
    ],
    [600, 2400, 1600, 1800, 3600]
);

$gen->addSectionHeading("Lembar Progress Project");
$gen->addBodyParagraph("Lembar monitoring dan kartu kendali progres pengerjaan proyek Project Based Learning (PJBL) yang mencatat asistensi mingguan, evaluasi pencapaian, serta persetujuan guru pembimbing Ibu Septi Retno, M.Pd. terlampir pada lembar fisik bertanda tangan.", false);

// ==========================================
// SAVE FILE
// ==========================================
$outputPath = __DIR__ . '/LAPORAN_PJBL_TRENDUP_M_FACHRUDDIN_AMASY.docx';
$res = $gen->save($outputPath);

if ($res) {
    echo "SUCCESS: File Word berhasil dibuat di: " . $outputPath . "\n";
    echo "Ukuran file: " . round(filesize($outputPath) / 1024, 2) . " KB\n";
} else {
    echo "ERROR: Gagal membuat file Word.\n";
}
