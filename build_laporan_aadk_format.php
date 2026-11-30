<?php

require_once __DIR__ . '/DocxReportGenerator.php';

$gen = new DocxReportGenerator();

// ==========================================
// 1. COVER / HALAMAN JUDUL
// ==========================================
$gen->addParagraph("LAPORAN PROJECT BASED LEARNING (PJBL)", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 120,
    'after' => 40
]);
$gen->addParagraph("WEBSITE TOKO ONLINE TRENDUP", [
    'align' => 'center',
    'bold' => true,
    'size' => 32,
    'before' => 40,
    'after' => 40
]);
$gen->addParagraph("KOMPETENSI KEAHLIAN REKAYASA PERANGKAT LUNAK", [
    'align' => 'center',
    'bold' => true,
    'size' => 26,
    'before' => 40,
    'after' => 20
]);
$gen->addParagraph("SEMESTER GANJIL 2026/2027", [
    'align' => 'center',
    'bold' => true,
    'size' => 26,
    'before' => 20,
    'after' => 240
]);

$gen->addFigureBox("LOGO SMK NEGERI 4 MALANG", "Silakan sisipkan gambar logo SMK Negeri 4 Malang di sini");

$gen->addParagraph("PENYUSUN :", [
    'align' => 'center',
    'bold' => true,
    'size' => 24,
    'before' => 240,
    'after' => 40
]);
$gen->addParagraph("M. Fachruddin A’masy\t\t(25599 / 02108.0411)", [
    'align' => 'center',
    'bold' => false,
    'size' => 24,
    'before' => 20,
    'after' => 180
]);

$gen->addParagraph("PEMBIMBING", [
    'align' => 'center',
    'bold' => true,
    'size' => 24,
    'before' => 100,
    'after' => 40
]);
$gen->addParagraph("Septi Retno, M.Pd.", [
    'align' => 'center',
    'bold' => false,
    'size' => 24,
    'before' => 20,
    'after' => 240
]);

$gen->addParagraph("PEMERINTAH KOTA MALANG", [
    'align' => 'center',
    'bold' => true,
    'size' => 24,
    'before' => 120,
    'after' => 20
]);
$gen->addParagraph("DINAS PENDIDIKAN", [
    'align' => 'center',
    'bold' => true,
    'size' => 24,
    'before' => 20,
    'after' => 20
]);
$gen->addParagraph("SEKOLAH MENENGAH KEJURUAN NEGERI 4 MALANG", [
    'align' => 'center',
    'bold' => true,
    'size' => 24,
    'before' => 20,
    'after' => 40
]);
$gen->addParagraph("JL. Tanimbar 22 Malang 65117, telp/fax (0341) 357798", [
    'align' => 'center',
    'bold' => false,
    'size' => 20,
    'before' => 20,
    'after' => 20
]);
$gen->addParagraph("Web : https://smkn4malang.sch.id / Email : Surat@smkn4-mlg.com", [
    'align' => 'center',
    'bold' => false,
    'size' => 20,
    'before' => 20,
    'after' => 120
]);

// ==========================================
// 2. KATA PENGANTAR
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("Kata Pengantar", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 160,
    'after' => 200
]);

$gen->addBodyParagraph("Assalamu’alaikum Wr. Wb.", false);
$gen->addBodyParagraph("Puji syukur kehadirat Allah SWT yang telah memberikan rahmat, taufik, dan hidayah-Nya sehingga laporan Project Based Learning dengan judul Website “TrendUP” ini dapat terselesaikan.");
$gen->addBodyParagraph("Penulis menyadari bahwa laporan ini tidak akan berhasil tanpa bantuan dari beberapa pihak. Oleh karena itu, penulis ingin menyampaikan rasa hormat dan terima kasih kepada:", false);

$gen->addBullet("", "Bapak/Ibu Kepala SMK Negeri 4 Malang yang telah memberikan izin, kesempatan, serta dukungan kepada penulis dalam pelaksanaan kegiatan Project Based Learning (PJBL) sehingga penyusunan laporan ini dapat terlaksana dengan baik.");
$gen->addBullet("", "Ibu Septi Retno, M.Pd. selaku Guru Pembimbing di SMK Negeri 4 Malang yang telah memberikan bimbingan, masukan, serta pendampingan kepada penulis selama pelaksanaan kegiatan Project Based Learning (PJBL) sehingga laporan ini dapat diselesaikan dengan baik.");
$gen->addBullet("", "Teman-teman dan keluarga yang telah memberikan dukungan, motivasi, bantuan, serta berbagi pengalaman dan masukan selama pelaksanaan kegiatan Project Based Learning (PJBL) hingga penyusunan laporan ini dapat diselesaikan.");

$gen->addBodyParagraph("Demi kesempurnaan laporan ini, penulis mengharapkan kritik dan saran yang bersifat membangun. Dan harapan saya, laporan ini dapat bermanfaat bagi semua pihak.");
$gen->addBodyParagraph("Wassalamu’alaikum Wr. Wb.", false);

$gen->addParagraph("Malang, 27 November 2026", ['align' => 'right', 'bold' => false, 'size' => 24, 'before' => 200, 'after' => 40]);
$gen->addParagraph("Penulis", ['align' => 'right', 'bold' => false, 'size' => 24, 'before' => 0, 'after' => 240]);
$gen->addParagraph("M. Fachruddin A’masy", ['align' => 'right', 'bold' => true, 'size' => 24, 'before' => 0, 'after' => 120]);

// ==========================================
// 3. DAFTAR ISI
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("DAFTAR ISI", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 160,
    'after' => 200
]);

$toc = [
    ["Kata Pengantar", "ii"],
    ["DAFTAR ISI", "iii"],
    ["DAFTAR GAMBAR", "iv"],
    ["DAFTAR TABEL", "v"],
    ["BAB I PENDAHULUAN", "1"],
    ["    1.1 Latar Belakang", "1"],
    ["    1.2 Tujuan", "2"],
    ["    1.3 Manfaat", "2"],
    ["BAB II KAJIAN PUSTAKA", "3"],
    ["    2.1 Website", "3"],
    ["    2.2 Toko Online (E-Commerce)", "3"],
    ["    2.3 Basis Data Relasional (MySQL)", "4"],
    ["    2.4 Payment Gateway dan Ekspedisi (Midtrans & RajaOngkir)", "4"],
    ["    2.5 Framework Laravel", "5"],
    ["BAB III PROSES KERJA", "6"],
    ["    3.1 Desain Produk", "6"],
    ["    3.2 Alur Perencanaan dan Pelaksanaan", "7"],
    ["    3.3 Alat dan Bahan", "8"],
    ["    3.4 Jadwal Proyek (Perencanaan, pelaksanaan, pelaporan)", "8"],
    ["BAB IV HASIL PROYEK", "10"],
    ["    4.1 Hasil Produk (Barang/Jasa)", "10"],
    ["    4.2 Fitur Proyek", "12"],
    ["    4.3 Keunggulan Proyek", "12"],
    ["    4.4 Kelemahan Proyek", "13"],
    ["    4.5 Tindak Lanjut", "13"],
    ["BAB V PENUTUP", "14"],
    ["    5.1 Kesimpulan", "14"],
    ["    5.2 Saran", "14"],
    ["Daftar Pustaka", "15"],
    ["Lampiran-Lampiran", "16"],
    ["PROFIL PENULIS", "18"],
];

foreach ($toc as $item) {
    $isBold = strpos($item[0], 'BAB ') === 0 || in_array($item[0], [
        'Kata Pengantar', 'DAFTAR ISI', 'DAFTAR GAMBAR', 'DAFTAR TABEL',
        'Daftar Pustaka', 'Lampiran-Lampiran', 'PROFIL PENULIS'
    ]);
    $dots = str_repeat('.', max(3, 72 - strlen($item[0])));
    $gen->addParagraph($item[0] . " " . $dots . " " . $item[1], [
        'align' => 'left',
        'bold' => $isBold,
        'size' => 22,
        'before' => $isBold ? 80 : 30,
        'after' => $isBold ? 40 : 30,
        'line' => 280
    ]);
}

// ==========================================
// 4. DAFTAR GAMBAR
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("DAFTAR GAMBAR", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 160,
    'after' => 200
]);

$figList = [
    ["Gambar 3.1.1 Wireframe Login dan Register", "6"],
    ["Gambar 3.1.2 Wireframe Beranda", "6"],
    ["Gambar 3.2.1 ERD TrendUP", "7"],
    ["Gambar 3.2.2 Usecase TrendUP", "8"],
    ["Gambar 4.1.1 Tampilan Halaman Login dan Register", "10"],
    ["Gambar 4.1.2 Tampilan Halaman Beranda", "10"],
    ["Gambar 4.1.3 Tampilan Halaman Shop (Katalog Produk)", "11"],
    ["Gambar 4.1.4 Tampilan Halaman Detail Produk dan Ulasan", "11"],
    ["Gambar 4.1.5 Tampilan Halaman Keranjang (Cart) dan Wishlist", "11"],
    ["Gambar 4.1.6 Tampilan Halaman Checkout dan Lacak Pesanan", "12"],
    ["Gambar 4.1.7 Tampilan Halaman Profil Pengguna", "12"],
    ["Gambar 4.1.8 Tampilan Halaman Dashboard Admin", "12"],
    ["Lampiran 1 Dokumentasi Tahap Perencanaan", "16"],
    ["Lampiran 2 Dokumentasi Tahap Pelaksanaan", "16"],
    ["Lampiran 3 Dokumentasi Tahap Pelaporan", "16"],
    ["Lampiran 4 Struktur Database TrendUP", "17"],
];

foreach ($figList as $item) {
    $dots = str_repeat('.', max(3, 72 - strlen($item[0])));
    $gen->addParagraph($item[0] . " " . $dots . " " . $item[1], [
        'align' => 'left',
        'bold' => false,
        'size' => 22,
        'before' => 40,
        'after' => 40,
        'line' => 280
    ]);
}

// ==========================================
// 5. DAFTAR TABEL
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("DAFTAR TABEL", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 160,
    'after' => 200
]);

$tabList = [
    ["3.4.1 Tabel Jadwal Proyek", "8"],
];

foreach ($tabList as $item) {
    $dots = str_repeat('.', max(3, 72 - strlen($item[0])));
    $gen->addParagraph($item[0] . " " . $dots . " " . $item[1], [
        'align' => 'left',
        'bold' => false,
        'size' => 22,
        'before' => 40,
        'after' => 40,
        'line' => 280
    ]);
}

// ==========================================
// 6. BAB I PENDAHULUAN
// ==========================================
$gen->addChapterHeading("BAB I", "PENDAHULUAN");

$gen->addSectionHeading("1.1 Latar Belakang");
$gen->addBodyParagraph("Masalah utama yang sering dihadapi dalam aktivitas jual beli produk fashion dan jam tangan secara konvensional saat ini adalah keterbatasan jangkauan pasar serta pengelolaan data stok dan pesanan yang masih dilakukan secara manual. Ketika jumlah pelanggan meningkat, pengelola toko sering kali kesulitan mencatat pesanan masuk, memantau ketersediaan ukuran maupun stok produk, serta menghitung ongkos kirim dan pembayaran secara cepat dan akurat.");
$gen->addBodyParagraph("Kondisi pencatatan yang terpisah dan belum terintegrasi ini membuat pembeli maupun pengelola toko mengalami kendala. Pembeli kesulitan melihat katalog produk terbaru secara lengkap beserta ulasan dari pelanggan lain, merasa ragu dalam memantau status pengiriman pesanannya, hingga membutuhkan waktu lebih lama untuk melakukan konfirmasi pembayaran secara manual.");
$gen->addBodyParagraph("Website TrendUP ini dibuat khusus sebagai solusi untuk mengatasi permasalahan tersebut. Website ini hadir untuk membantu para pelanggan agar bisa mencari, memilih, dan membeli produk fashion maupun jam tangan dengan lebih mudah, cepat, dan terpercaya. Di sisi lain, website ini juga memudahkan pihak admin toko dalam mengelola produk, kategori, pesanan, pelanggan, serta laporan penjualan secara terpusat dalam satu sistem.");

$gen->addSectionHeading("1.2 Tujuan");
$gen->addBodyParagraph("Setiap proyek perlu memiliki tujuan yang jelas agar arah dan hasil yang diharapkan dapat terukur. Tujuan dari proyek ini adalah:", false);
$gen->addNumbered("1", "", "Menyediakan platform toko online yang terpusat untuk menampilkan katalog produk fashion dan jam tangan secara lengkap dan terstruktur.");
$gen->addNumbered("2", "", "Memudahkan proses pemesanan, perhitungan ongkos kirim otomatis, pembayaran digital, dan pelacakan status pesanan bagi pelanggan.");
$gen->addNumbered("3", "", "Membantu admin toko dalam mengelola data produk, kategori, stok, pesanan, ulasan pelanggan, dan laporan penjualan secara efisien.");

$gen->addSectionHeading("1.3 Manfaat");
$gen->addBodyParagraph("Proyek ini memberikan manfaat praktis dan edukatif, baik untuk siswa, guru, maupun sekolah. Manfaat yang diperoleh antara lain:", false);
$gen->addNumbered("1", "", "Dapat diakses dengan mudah kapan saja dan di mana saja melalui peramban web.");
$gen->addNumbered("2", "", "Menjadi media transaksi belanja online yang rapi, aman, dan informatif bagi pelanggan.");
$gen->addNumbered("3", "", "Meningkatkan kompetensi siswa di bidang pengembangan aplikasi web full-stack menggunakan framework Laravel.");

// ==========================================
// 7. BAB II KAJIAN PUSTAKA
// ==========================================
$gen->addChapterHeading("BAB II", "KAJIAN PUSTAKA");

$gen->addBodyParagraph("Bab kajian pustaka berfungsi untuk menjelaskan teori-teori dasar dan landasan konseptual yang menjadi dasar dari proyek ini. Kajian pustaka menyajikan teori tentang pengertian website, toko online (e-commerce), basis data relasional (MySQL), payment gateway dan integrasi ekspedisi, serta Framework Laravel.");

$gen->addSectionHeading("2.1 Website");
$gen->addBodyParagraph("Website dalam sistem informasi digital merupakan sekumpulan laman berisikan dokumen multimedia yang disediakan melalui jalur koneksi internet dan diakses oleh pengguna melalui perangkat lunak peramban (browser) menggunakan protokol Hypertext Transfer Protocol (HTTP). Website berfungsi sebagai sarana penyedia informasi, media promosi, serta platform transaksi digital yang mampu memperluas jangkauan pasar tanpa dibatasi oleh waktu dan tempat. Website menyajikan berbagai bentuk informasi digital, seperti teks, gambar diam maupun bergerak, animasi, dan suara, baik yang bersifat statis maupun dinamis yang masing-masing dihubungkan melalui jaringan halaman. (Susantho, H. 2022: 2)");

$gen->addSectionHeading("2.2 Toko Online (E-Commerce)");
$gen->addBodyParagraph("Toko online atau electronic commerce (e-commerce) merupakan sistem perdagangan berbasis elektronik yang memanfaatkan jaringan internet untuk memfasilitasi proses promosi, pemesanan, pembayaran, hingga pemantauan pengiriman barang atau jasa secara daring. Melalui toko online, penjual dapat menampilkan katalog produk beserta deskripsi, harga, variasi ukuran, dan stok secara real-time kepada calon pembeli dari berbagai wilayah.");
$gen->addBodyParagraph("Penerapan e-commerce memberikan efisiensi tinggi bagi pelaku usaha maupun konsumen karena memangkas proses transaksi konvensional. Konsumen dapat membandingkan produk, menyimpan barang ke daftar keinginan (wishlist), menambahkan produk ke keranjang belanja (cart), membaca ulasan dari pembeli sebelumnya, serta melakukan pembayaran secara praktis tanpa harus datang langsung ke toko fisik. (Laudon & Traver, 2021: 12)");

$gen->addSectionHeading("2.3 Basis Data Relasional (MySQL)");
$gen->addBodyParagraph("Basis data relasional merupakan sistem pengorganisasian data dalam bentuk tabel-tabel yang saling berhubungan melalui kunci utama (primary key) dan kunci tamu (foreign key). Struktur relasional menjaga konsistensi, integritas, serta keamanan data sehingga menghindari terjadinya duplikasi data yang tidak perlu dalam sebuah sistem informasi.");
$gen->addBodyParagraph("MySQL merupakan salah satu Relational Database Management System (RDBMS) yang bersifat open-source, cepat, dan andal untuk pengembangan aplikasi web modern. Pada proyek TrendUP, MySQL digunakan untuk menyimpan seluruh entitas data penting seperti pengguna (users), kategori (categories), produk (products), pesanan (orders), detail pesanan (order_items), ulasan (reviews), hingga laporan penjualan (sales_reports). (Nugroho, B. 2019: 45)");

$gen->addSectionHeading("2.4 Payment Gateway dan Ekspedisi (Midtrans & RajaOngkir)");
$gen->addBodyParagraph("Payment gateway merupakan layanan perantara pembayaran elektronik yang menghubungkan aplikasi toko online dengan berbagai kanal pembayaran resmi seperti transfer bank (Virtual Account), kartu kredit, e-wallet, maupun gerai ritel. Dalam proyek TrendUP, integrasi Midtrans Snap memungkinkan proses verifikasi status pembayaran pesanan berjalan otomatis melalui mekanisme callback/webhook.");
$gen->addBodyParagraph("Selain pembayaran, perhitungan ongkos kirim merupakan komponen penting dalam toko online. Integrasi API layanan ekspedisi seperti RajaOngkir memungkinkan sistem mengambil data provinsi, kota/kabupaten, serta menghitung tarif pengiriman secara dinamis berdasarkan berat barang dan kurir yang dipilih oleh pelanggan saat melakukan checkout.");

$gen->addSectionHeading("2.5 Framework Laravel");
$gen->addBodyParagraph("Framework atau kerangka kerja berperan sebagai fondasi utama yang menyediakan pustaka kode, fungsi, dan struktur terorganisir untuk mempercepat alur kerja pengembang dalam membangun aplikasi web modern. Dengan kerangka kerja, pengembang dapat memanfaatkan kembali komponen perangkat lunak yang sudah teruji sehingga fokus utama dapat dialokasikan pada logika bisnis aplikasi sementara fungsi-fungsi dasar ditangani secara langsung oleh kerangka kerja.");
$gen->addBodyParagraph("Laravel merupakan framework PHP modern berbasis arsitektur Model-View-Controller (MVC) yang dirancang untuk memfasilitasi pembangunan aplikasi web berkinerja tinggi dengan sintaks yang ekspresif dan rapi. Laravel menyediakan fitur unggulan seperti sistem routing, Blade Template Engine, Eloquent ORM, migrasi basis data, serta sistem autentikasi dan middleware keamanan yang memadai untuk membangun aplikasi e-commerce yang terstruktur. (Otwell, T. 2024)");

// ==========================================
// 8. BAB III PROSES KERJA
// ==========================================
$gen->addChapterHeading("BAB III", "PROSES KERJA");

$gen->addSectionHeading("3.1 Desain Produk");
$gen->addBodyParagraph("Produk PJBL pada semester ganjil ini adalah berupa website toko online bernama TrendUP, yang terdiri dari tampilan Front-end berbasis Blade dan sistem Back-end berbasis Laravel 11. Desain tampilan website ini dibuat untuk mempermudah aktivitas pencarian produk fashion dan jam tangan, pengelolaan keranjang belanja, proses checkout, serta pengelolaan toko pada dashboard admin. Perancangan desain produk bertujuan untuk menghasilkan tampilan aplikasi yang modern, rapi, dan mudah digunakan oleh pelanggan maupun administrator.");

$gen->addFigureBox("WIREFRAME LOGIN DAN REGISTER TRENDUP", "Gambar 3.1.1 Wireframe Login dan Register");
$gen->addFigureBox("WIREFRAME BERANDA TRENDUP", "Gambar 3.1.2 Wireframe Beranda");

$gen->addSectionHeading("3.2 Alur Perencanaan dan Pelaksanaan");
$gen->addNumbered("1", "Identifikasi Kebutuhan", "Menentukan tujuan aplikasi toko online TrendUP, fitur utama untuk pelanggan dan admin, serta teknologi yang akan digunakan.");
$gen->addNumbered("2", "Perencanaan Desain", "Menyusun konsep aplikasi, alur pengguna, Use Case Diagram, dan Entity Relationship Diagram (ERD).");
$gen->addNumbered("3", "Perancangan Desain", "Membuat desain tampilan antarmuka aplikasi (UI/UX) yang menarik, responsif, dan fungsional.");
$gen->addNumbered("4", "Pengembangan Website", "Mengimplementasikan desain ke dalam Laravel Blade views, membangun controller, model, migrasi basis data MySQL, serta integrasi Midtrans, RajaOngkir, dan Laravel Socialite.");
$gen->addNumbered("5", "Uji Coba & Evaluasi", "Melakukan uji coba fitur dan alur penggunaan website mulai dari registrasi, belanja, checkout, hingga dashboard admin, lalu memperbaiki kesalahan yang ditemukan.");
$gen->addNumbered("6", "Presentasi & Dokumentasi", "Mendokumentasikan proses dan hasil aplikasi, serta menyusun laporan dan presentasi proyek.");

$gen->addFigureBox("ENTITY RELATIONSHIP DIAGRAM (ERD) TRENDUP", "Gambar 3.2.1 ERD TrendUP");
$gen->addFigureBox("USE CASE DIAGRAM TRENDUP", "Gambar 3.2.2 Usecase TrendUP");

$gen->addSectionHeading("3.3 Alat dan Bahan");
$gen->addBodyParagraph("Alat dan bahan yang digunakan dalam mengerjakan proyek sebagaimana berikut:", false);
$gen->addNumbered("1", "", "Laptop & Smartphone.");
$gen->addNumbered("2", "", "Visual Studio Code.");
$gen->addNumbered("3", "", "Figma & Web Browser.");
$gen->addNumbered("4", "", "Framework Laravel 11 (PHP 8.2+) & Composer.");
$gen->addNumbered("5", "", "MySQL & XAMPP.");
$gen->addNumbered("6", "", "Midtrans API, RajaOngkir API, dan Laravel Socialite.");
$gen->addNumbered("7", "", "Microsoft Word.");

$gen->addSectionHeading("3.4 Jadwal Proyek (Perencanaan, pelaksanaan, pelaporan)");
$gen->addTableCaption("3.4.1 Tabel Jadwal Proyek");
$gen->addTable(
    ["Tahapan", "Waktu", "Kegiatan"],
    [
        ["Perencanaan", "3 – 7 September 2026", "Analisis Kebutuhan Sistem dan Perancangan Data"],
        ["", "10 – 14 September 2026", "Perancangan Basis Data (ERD) dan Perancangan Interaksi Fungsional Sistem (Usecase)"],
        ["Pelaksanaan", "15 – 23 September 2026", "Pembuatan Desain Halaman-Halaman Pada Proyek"],
        ["", "24 – 27 September 2026", "Pembuatan Basis Data dan Migrasi Tabel (MySQL)"],
        ["", "28 September – 9 November 2026", "Implementasi Desain menjadi Front-End (Blade) dan Integrasi Back-End (Laravel)"],
        ["", "9 – 20 November 2026", "Implementasi Fitur Interaktif (Midtrans, RajaOngkir, Socialite) dan Pengujian Sistem"],
        ["Pelaporan", "25 November 2026", "Finalisasi Laporan"],
        ["", "1 Desember 2026", "Presentasi Akhir"],
    ],
    [1800, 2600, 5600]
);

// ==========================================
// 9. BAB IV HASIL PROYEK
// ==========================================
$gen->addChapterHeading("BAB IV", "HASIL PROYEK");

$gen->addSectionHeading("4.1 Hasil Produk (Barang/Jasa)");
$gen->addBodyParagraph("Hasil produk dari proyek ini adalah website toko online TrendUP yang dilengkapi dengan tampilan Front-end dan sistem Back-end berbasis Laravel 11 untuk mempermudah aktivitas belanja produk fashion dan jam tangan secara daring. Website ini dirancang agar mudah digunakan dan menarik sehingga pengguna dapat mengakses fitur utama seperti menjelajahi katalog produk, membaca dan menulis ulasan, mengelola wishlist dan keranjang, melakukan checkout dengan perhitungan ongkos kirim serta pembayaran digital, hingga melacak status pesanan dengan nyaman.");

$gen->addFigureBox("TAMPILAN HALAMAN LOGIN DAN REGISTER TRENDUP", "Gambar 4.1.1 Tampilan Halaman Login dan Register");
$gen->addFigureBox("TAMPILAN HALAMAN BERANDA TRENDUP", "Gambar 4.1.2 Tampilan Halaman Beranda");
$gen->addFigureBox("TAMPILAN HALAMAN SHOP (KATALOG PRODUK) TRENDUP", "Gambar 4.1.3 Tampilan Halaman Shop (Katalog Produk)");
$gen->addFigureBox("TAMPILAN HALAMAN DETAIL PRODUK DAN ULASAN TRENDUP", "Gambar 4.1.4 Tampilan Halaman Detail Produk dan Ulasan");
$gen->addFigureBox("TAMPILAN HALAMAN KERANJANG (CART) DAN WISHLIST TRENDUP", "Gambar 4.1.5 Tampilan Halaman Keranjang (Cart) dan Wishlist");
$gen->addFigureBox("TAMPILAN HALAMAN CHECKOUT DAN LACAK PESANAN TRENDUP", "Gambar 4.1.6 Tampilan Halaman Checkout dan Lacak Pesanan");
$gen->addFigureBox("TAMPILAN HALAMAN PROFIL PENGGUNA TRENDUP", "Gambar 4.1.7 Tampilan Halaman Profil Pengguna");
$gen->addFigureBox("TAMPILAN HALAMAN DASHBOARD ADMIN TRENDUP", "Gambar 4.1.8 Tampilan Halaman Dashboard Admin");

$gen->addSectionHeading("4.2 Fitur Proyek");
$gen->addBodyParagraph("Fitur proyek website TrendUP sebagai berikut:", false);
$gen->addNumbered("1", "", "Login, Registrasi, dan Login Media Sosial (Google & Facebook menggunakan Laravel Socialite).");
$gen->addNumbered("2", "", "Menjelajahi katalog produk berdasarkan kategori, pencarian kata kunci, dan filter produk.");
$gen->addNumbered("3", "", "Melihat detail produk, memilih ukuran, serta membaca dan mengirim ulasan produk beserta media.");
$gen->addNumbered("4", "", "Mengelola daftar keinginan (Wishlist) dan keranjang belanja (Cart).");
$gen->addNumbered("5", "", "Proses Checkout terintegrasi dengan pemilihan wilayah serta ongkos kirim RajaOngkir dan pembayaran Midtrans.");
$gen->addNumbered("6", "", "Melacak status pesanan (Order Tracking) serta melihat dan mengubah profil pengguna.");
$gen->addNumbered("7", "", "Dashboard Admin untuk mengelola data produk, kategori, pesanan, pelanggan, ulasan, laporan penjualan, dan pengaturan toko.");

$gen->addSectionHeading("4.3 Keunggulan Proyek");
$gen->addBodyParagraph("Keunggulan proyek website TrendUP sebagai berikut:", false);
$gen->addNumbered("1", "", "Tampilan antarmuka modern, responsif, dan mendukung pergantian bahasa (Indonesia dan Inggris).");
$gen->addNumbered("2", "", "Kemudahan bertransaksi dengan perhitungan ongkos kirim otomatis dan dukungan pembayaran digital Midtrans.");
$gen->addNumbered("3", "", "Sistem terintegrasi antara halaman pelanggan dan Dashboard Admin dengan pembatasan hak akses berbasis role.");
$gen->addNumbered("4", "", "Dilengkapi fitur ulasan produk dengan lampiran media serta pelacakan pesanan secara langsung.");

$gen->addSectionHeading("4.4 Kelemahan Proyek");
$gen->addBodyParagraph("Kelemahan proyek website TrendUP sebagai berikut:", false);
$gen->addNumbered("1", "", "Membutuhkan akses internet untuk memuat layanan eksternal seperti Midtrans, RajaOngkir, dan login media sosial.");
$gen->addNumbered("2", "", "Jumlah variasi produk dan stok awal pada katalog masih terbatas pada data uji.");
$gen->addNumbered("3", "", "Konfigurasi API pembayaran dan ekspedisi masih berjalan pada lingkungan sandbox/pengembangan.");

$gen->addSectionHeading("4.5 Tindak Lanjut");
$gen->addBodyParagraph("Kami akan menambahkan dan memperbarui data katalog produk beserta variasi ukuran dan stok secara berkala. Selain itu, melakukan optimalisasi performa, memigrasikan integrasi pembayaran dan ekspedisi ke mode produksi, serta menerapkan pemeliharaan dan pengamanan sistem secara rutin pada website TrendUP.");

// ==========================================
// 10. BAB V PENUTUP
// ==========================================
$gen->addChapterHeading("BAB V", "PENUTUP");

$gen->addSectionHeading("5.1 Kesimpulan");
$gen->addBodyParagraph("TrendUP adalah website toko online yang menyediakan berbagai produk fashion dan jam tangan beserta sistem pengelolaan transaksi secara terpusat. Website ini dibuat untuk membantu pelanggan mencari produk yang diinginkan, melihat detail dan ulasan produk, mengelola keranjang dan wishlist, serta melakukan proses checkout dan pelacakan pesanan dengan mudah. Selain itu, website ini juga dilengkapi Dashboard Admin untuk mengelola produk, kategori, pesanan, pelanggan, ulasan, dan laporan penjualan sehingga operasional toko menjadi lebih cepat, rapi, dan efisien.");

$gen->addSectionHeading("5.2 Saran");
$gen->addBodyParagraph("Saran proyek website TrendUP sebagai berikut:", false);
$gen->addNumbered("1", "", "Penambahan variasi data produk fashion dan jam tangan beserta foto produk yang lebih beragam.");
$gen->addNumbered("2", "", "Optimalisasi performa website agar dapat diakses dengan cepat dan stabil pada berbagai jenis perangkat.");
$gen->addNumbered("3", "", "Memastikan tata letak website menyesuaikan diri secara otomatis pada berbagai ukuran layar perangkat (mobile, tablet, dan desktop).");

// ==========================================
// 11. DAFTAR PUSTAKA
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("Daftar Pustaka", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 160,
    'after' => 200
]);

$gen->addBodyParagraph("Arafat, Muhajir, Yunita Trimarsiah, dan Hendy Susantho. 2022. Rancang Bangun Sistem Informasi Pemesanan Online Percetakan Sriwijaya Multi Grafika Berbasis Website. INTECH (Informatika dan Teknologi). Baturaja: Universitas Mahakarya Asia.", false);
$gen->addBodyParagraph("Laudon, Kenneth C., dan Carol Guercio Traver. 2021. E-Commerce: Business, Technology, Society. Edisi ke-16. Harlow: Pearson Education.", false);
$gen->addBodyParagraph("Nugroho, Bunafit. 2019. Aplikasi Pemrograman Web Dinamis dengan PHP dan MySQL. Yogyakarta: Gava Media.", false);
$gen->addBodyParagraph("Otwell, Taylor. 2024. Laravel 11.x Official Documentation. Diakses melalui https://laravel.com/docs/11.x.", false);

// ==========================================
// 12. LAMPIRAN-LAMPIRAN
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("Lampiran-Lampiran", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 160,
    'after' => 200
]);

$gen->addSectionHeading("Lampiran 1 Dokumentasi Tahap Perencanaan");
$gen->addFigureBox("DOKUMENTASI TAHAP PERENCANAAN", "Lampiran 1 Dokumentasi Tahap Perencanaan");

$gen->addSectionHeading("Lampiran 2 Dokumentasi Tahap Pelaksanaan");
$gen->addFigureBox("DOKUMENTASI TAHAP PELAKSANAAN", "Lampiran 2 Dokumentasi Tahap Pelaksanaan");

$gen->addSectionHeading("Lampiran 3 Dokumentasi Tahap Pelaporan");
$gen->addFigureBox("DOKUMENTASI TAHAP PELAPORAN", "Lampiran 3 Dokumentasi Tahap Pelaporan");

$gen->addSectionHeading("Lampiran 4 Struktur Database TrendUP");
$gen->addBodyParagraph("Struktur basis data relasional pada proyek website TrendUP terdiri dari 12 tabel utama yang dikelola melalui migrasi Laravel, yaitu:", false);
$gen->addTable(
    ["No", "Nama Tabel", "Keterangan Fungsi"],
    [
        ["1", "users", "Menyimpan data akun pengguna, admin, role, status aktif, alamat, dan login sosial."],
        ["2", "categories", "Menyimpan daftar kategori produk fashion dan jam tangan."],
        ["3", "products", "Menyimpan katalog produk, harga, stok, deskripsi, ukuran, dan gambar."],
        ["4", "wishlists", "Menyimpan daftar produk favorit yang ditandai oleh pengguna."],
        ["5", "orders", "Menyimpan transaksi pesanan, alamat pengiriman, ongkos kirim, dan status Midtrans."],
        ["6", "order_items", "Menyimpan rincian item produk, ukuran, harga, dan jumlah pada setiap pesanan."],
        ["7", "reviews", "Menyimpan rating, komentar, dan lampiran media ulasan produk dari pembeli."],
        ["8", "sales_reports", "Menyimpan rekapitulasi laporan penjualan berdasarkan periode dan kategori."],
        ["9", "settings", "Menyimpan konfigurasi pengaturan toko dan notifikasi."],
        ["10", "bank_accounts", "Menyimpan daftar rekening bank resmi toko untuk pembayaran."],
        ["11", "contact_messages", "Menyimpan pesan dan pertanyaan yang dikirim melalui halaman kontak."],
        ["12", "newsletter_subscribers", "Menyimpan daftar email pelanggan yang berlangganan newsletter."],
    ],
    [600, 2600, 6800]
);

// ==========================================
// 13. PROFIL PENULIS
// ==========================================
$gen->addPageBreak();
$gen->addParagraph("PROFIL PENULIS", [
    'align' => 'center',
    'bold' => true,
    'size' => 28,
    'before' => 160,
    'after' => 200
]);

$gen->addBodyParagraph("Penulis bernama M. Fachruddin A’masy dengan NIS 25599 / 02108.0411. Saat ini penulis merupakan peserta didik kelas XI Program Keahlian Rekayasa Perangkat Lunak (RPL) di SMK Negeri 4 Malang. Penulis memiliki minat di bidang pengembangan perangkat lunak, khususnya dalam pembuatan website, desain antarmuka (UI/UX), dan pengelolaan basis data.");
$gen->addBodyParagraph("Selama menempuh pendidikan di SMK Negeri 4 Malang, penulis aktif mengikuti berbagai kegiatan pembelajaran berbasis proyek, Project Based Learning (PjBL), yang bertujuan untuk meningkatkan kompetensi di bidang teknologi informasi. Proyek yang dikerjakan pada semester ini adalah website toko online ‘TrendUP’ berbasis framework Laravel 11. Melalui pengalaman tersebut, penulis memperoleh kemampuan dalam menganalisis kebutuhan pengguna, merancang sistem, mengembangkan aplikasi web full-stack, serta mengelola proyek secara terstruktur.");
$gen->addBodyParagraph("Penulis berharap ilmu dan pengalaman yang diperoleh selama masa pendidikan di SMK Negeri 4 Malang dapat menjadi bekal untuk melanjutkan studi maupun berkarier di bidang teknologi informasi, serta mampu memberikan kontribusi positif bagi masyarakat melalui pengembangan perangkat lunak yang bermanfaat.");

// ==========================================
// SAVE FILE
// ==========================================
$outputPath = __DIR__ . '/LAPORAN_PJBL_TRENDUP.docx';
$res = $gen->save($outputPath);

if ($res) {
    echo "SUCCESS: File Word berhasil dibuat di: " . $outputPath . "\n";
    echo "Ukuran file: " . round(filesize($outputPath) / 1024, 2) . " KB\n";
} else {
    echo "ERROR: Gagal membuat file Word.\n";
}
