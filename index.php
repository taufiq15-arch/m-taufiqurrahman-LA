<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Kecamatan Ilir Timur Dua Kota Palembang</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/landingpage/img/logo.png" rel="icon">
    <link href="assets/landingpage/img/logo.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/landingpage/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/landingpage/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/landingpage/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/landingpage/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/landingpage/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/landingpage/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="index.php" class="logo d-flex align-items-center me-auto">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <img src="assets/landingpage/img/logo.png" alt="">
                <h1 class="sitename">Si Camer</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Beranda<br></a></li>
                    <li><a href="#about">Tentang Kami</a></li>
                    <li><a href="#services">Layanan</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#contact">Kontak</a></li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <a class="btn-getstarted" href="login.php">Masuk</a>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
                        <h1 class="text-white">Selamat Datang Di Website Kecamatan Ilir Timur Dua</h1>
                        <p class="text-white" style="font-size: 1.3rem;">Jl. Yos Sudarso No.1, 3 Ilir, Kec. Ilir Tim.
                            II, Kota
                            Palembang,
                            Sumatera
                            Selatan 30111</p>
                        <div class="d-flex">
                            <a href="#about" class="btn btn-danger rounded-pill px-4">Tentang Kami</a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-1 order-lg-2 hero-img text-center">
                        <img src="assets/landingpage/img/logo.png" class="img-fluid animated" style="width: 20rem;"
                            alt="">
                    </div>
                </div>
            </div>

        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Tentang Kami</h2>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-5">

                    <div class="content col-xl-5 d-flex flex-column" data-aos="fade-up" data-aos-delay="100">
                        <h3>Pelayanan Cepat, Masyarakat Terlayani, Ilir Timur Dua Maju Bersama</h3>
                        <p>
                            Camat Responsive adalah sebuah aplikasi berbasis website yang dirancang sebagai media
                            digital untuk memfasilitasi konsultasi antara masyarakat dan pihak kecamatan Ilir Timur II.
                            Aplikasi ini memungkinkan warga untuk menyampaikan aspirasi, keluhan, maupun permintaan
                            informasi secara cepat dan mudah. Selain itu, Camat Responsive juga berfungsi sebagai alat
                            pengawasan kinerja petugas kecamatan secara transparan dan real-time, sehingga mendukung
                            terciptanya pelayanan publik yang responsif, akuntabel, dan berorientasi pada kebutuhan
                            masyarakat.
                        </p>
                    </div>

                    <div class="col-xl-7" data-aos="fade-up" data-aos-delay="200">
                        <div class="row gy-4">

                            <div class="col-md-6 icon-box position-relative">
                                <i class="bi bi-briefcase"></i>
                                <h4><a href="" class="stretched-link">Media Konsultasi Digital</a></h4>
                                <p>Camat Responsive hadir sebagai platform digital yang memudahkan masyarakat untuk
                                    menyampaikan aspirasi, keluhan, dan konsultasi secara langsung kepada pihak
                                    kecamatan</p>
                            </div><!-- Icon-Box -->

                            <div class="col-md-6 icon-box position-relative">
                                <i class="bi bi-gem"></i>
                                <h4><a href="" class="stretched-link">Pengawasan Kinerja Petugas</a></h4>
                                <p>Aplikasi ini dilengkapi fitur pemantauan kinerja petugas kecamatan secara real-time,
                                    guna meningkatkan transparansi dan akuntabilitas layanan publik</p>
                            </div><!-- Icon-Box -->

                            <div class="col-md-6 icon-box position-relative">
                                <i class="bi bi-broadcast"></i>
                                <h4><a href="" class="stretched-link">Akses Mudah dan Cepat</a></h4>
                                <p>Berbasis website, aplikasi ini dapat diakses kapan saja dan di mana saja, memberikan
                                    kemudahan bagi masyarakat dalam berinteraksi dengan pihak kecamatan</p>
                            </div><!-- Icon-Box -->

                            <div class="col-md-6 icon-box position-relative">
                                <i class="bi bi-easel"></i>
                                <h4><a href="" class="stretched-link">Mendukung Pemerintahan Responsif</a></h4>
                                <p>Camat Responsive mendukung terwujudnya pelayanan publik yang lebih tanggap, efisien,
                                    dan berorientasi pada kebutuhan masyarakat</p>
                            </div><!-- Icon-Box -->

                        </div>
                    </div>

                </div>

            </div>

        </section><!-- /About Section -->

        <!-- Stats Section -->
        <section id="stats" class="stats section">

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4 align-items-center">

                    <div class="col-lg-5">
                        <img src="assets/landingpage/img/city-hall.png" alt="" class="img-fluid">
                    </div>

                    <div class="col-lg-7">

                        <div class="row gy-4">

                            <div class="col-lg-6">
                                <div class="stats-item d-flex">
                                    <i class="bi bi-arrows-fullscreen flex-shrink-0"></i>
                                    <div>
                                        <span data-purecounter-start="0" data-purecounter-end="6"
                                            data-purecounter-duration="1" class="purecounter"></span>
                                        <p><strong>Kelurahan</strong> <span>pada Kecamatan Ilir Timur II di Kota
                                                Palembang</span></p>
                                    </div>
                                </div>
                            </div><!-- End Stats Item -->

                            <div class="col-lg-6">
                                <div class="stats-item d-flex">
                                    <i class="bi bi-people flex-shrink-0"></i>
                                    <div>
                                        <span data-purecounter-start="0" data-purecounter-end="85222"
                                            data-purecounter-duration="1" class="purecounter"></span>
                                        <p><strong>Jumlah penduduk</strong> <span>Kecamatan Ilir Timur II pada tahun
                                                2021</span></p>
                                    </div>
                                </div>
                            </div><!-- End Stats Item -->

                            <div class="col-lg-6">
                                <div class="stats-item d-flex">
                                    <i class="bi bi-signpost-split flex-shrink-0"></i>
                                    <div>
                                        <span data-purecounter-start="0" data-purecounter-end="44"
                                            data-purecounter-duration="1" class="purecounter"></span>
                                        <p><strong>Rukun Warga (RW)</strong> <span>pada Kecamatan Ilir Timur II</span>
                                        </p>
                                    </div>
                                </div>
                            </div><!-- End Stats Item -->

                            <div class="col-lg-6">
                                <div class="stats-item d-flex">
                                    <i class="bi bi-signpost-2 flex-shrink-0"></i>
                                    <div>
                                        <span data-purecounter-start="0" data-purecounter-end="191"
                                            data-purecounter-duration="1" class="purecounter"></span>
                                        <p><strong>Rukun Tetangga (RT)</strong> <span>pada Kecamatan Ilir Timur
                                                II</span></p>
                                    </div>
                                </div>
                            </div><!-- End Stats Item -->

                        </div>

                    </div>

                </div>

            </div>

        </section><!-- /Stats Section -->

        <!-- Services Section -->
        <section id="services" class="services section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Layanan Masyarakat</h2>
                <p>Pelayanan Online untuk Warga Ilir Timur II</p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row gy-4">

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                        <div class="service-item position-relative">
                            <i class="bi bi-activity"></i>
                            <h4><a href="" class="stretched-link">Konsultasi Digital</a></h4>
                            <p>Ajukan pertanyaan atau saran kepada Camat atau staf kecamatan.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item position-relative">
                            <i class="bi bi-envelope-paper"></i>
                            <h4><a href="" class="stretched-link">Surat Menyurat</a></h4>
                            <p>Permohonan Surat Pengantar, Domisili, Tidak Mampu, dan lainnya.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item position-relative">
                            <i class="bi bi-diagram-3"></i>
                            <h4><a href="" class="stretched-link">Pengaduan Masyarakat</a></h4>
                            <p>Laporkan masalah lingkungan, sosial, atau pelayanan publik.</p>
                        </div>
                    </div><!-- End Service Item -->

                    <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
                        <div class="service-item position-relative">
                            <i class="bi bi-calendar4-week"></i>
                            <h4><a href="" class="stretched-link">Cek Status Permohonan</a></h4>
                            <p>Lacak status layanan yang telah diajukan sebelumnya.</p>
                        </div>
                    </div><!-- End Service Item -->

                </div>

            </div>

        </section><!-- /Services Section -->

        <!-- Faq Section -->
        <section id="faq" class="faq section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Pertanyaan yang Sering Diajukan (FAQ)</h2>
                <p>FAQ ini dirancang untuk menjawab pertanyaan umum warga terkait sistem, layanan, dan penggunaannya.
                </p>
            </div><!-- End Section Title -->

            <div class="container">

                <div class="row faq-item" data-aos="fade-up" data-aos-delay="100">
                    <div class="col-lg-5 d-flex">
                        <i class="bi bi-question-circle"></i>
                        <h4>Apa itu Sistem Informasi Camat Responsif?</h4>
                    </div>
                    <div class="col-lg-7">
                        <p>
                            Sistem Informasi Camat Responsif adalah platform digital yang disediakan oleh Kecamatan Ilir
                            Timur II untuk memudahkan warga dalam melakukan konsultasi, pengaduan, dan pemantauan
                            kinerja
                            pelayanan publik secara online.


                        </p>
                    </div>
                </div><!-- End F.A.Q Item-->

                <div class="row faq-item" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-5 d-flex">
                        <i class="bi bi-question-circle"></i>
                        <h4>Siapa saja yang bisa menggunakan sistem ini?</h4>
                    </div>
                    <div class="col-lg-7">
                        <p>
                            Seluruh warga yang berdomisili atau memiliki keperluan di wilayah Kecamatan Ilir Timur 2,
                            Kota Palembang, dapat menggunakan sistem ini tanpa dipungut biaya.


                        </p>
                    </div>
                </div><!-- End F.A.Q Item-->

                <div class="row faq-item" data-aos="fade-up" data-aos-delay="300">
                    <div class="col-lg-5 d-flex">
                        <i class="bi bi-question-circle"></i>
                        <h4>Apa saja layanan yang tersedia dalam sistem ini?</h4>
                    </div>
                    <div class="col-lg-7">
                        <p>
                            Layanan yang tersedia antara lain:
                        </p>
                        <ul>
                            <li>Konsultasi langsung dengan Camat dan staf kecamatan.</li>
                            <li>Pengajuan surat-surat administratif secara online.</li>
                            <li>Pelaporan pengaduan masyarakat.</li>
                            <li>Cek status permohonan layanan.</li>
                        </ul>
                    </div>
                </div><!-- End F.A.Q Item-->

                <div class="row faq-item" data-aos="fade-up" data-aos-delay="400">
                    <div class="col-lg-5 d-flex">
                        <i class="bi bi-question-circle"></i>
                        <h4>Apakah layanan ini tersedia 24 jam?</h4>
                    </div>
                    <div class="col-lg-7">
                        <p>
                            Ya, sistem dapat diakses 24 jam. Namun, tanggapan terhadap pertanyaan atau permohonan akan
                            diproses pada jam kerja, yaitu Senin–Jumat pukul 08.00–16.00 WIB.
                        </p>
                    </div>
                </div><!-- End F.A.Q Item-->

                <div class="row faq-item" data-aos="fade-up" data-aos-delay="500">
                    <div class="col-lg-5 d-flex">
                        <i class="bi bi-question-circle"></i>
                        <h4>Bagaimana cara mengajukan pengaduan?</h4>
                    </div>
                    <div class="col-lg-7">
                        <p>
                            Silakan klik menu “Pengaduan Masyarakat”, isi formulir secara lengkap, lalu kirim. Anda akan
                            mendapatkan nomor pelacakan untuk memantau progres penyelesaian aduan Anda.
                        </p>
                    </div>
                </div><!-- End F.A.Q Item-->

            </div>

        </section><!-- /Faq Section -->

        <!-- Contact Section -->
        <section id="contact" class="contact section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Hubungi kami</h2>
            </div><!-- End Section Title -->

            <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">

                <div class="row gy-4">

                    <div class="col-lg-5">
                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h3>Alamat</h3>
                                <p>Jl. Yos Sudarso No.1, 3 Ilir, Kec. Ilir Tim. II, Kota Palembang, Sumatera Selatan
                                    30111</p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                            <i class="bi bi-telephone flex-shrink-0"></i>
                            <div>
                                <h3>Telepon</h3>
                                <p>0711-710042</p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                            <i class="bi bi-envelope flex-shrink-0"></i>
                            <div>
                                <h3>Email</h3>
                                <p>kota@palembang.go.id
                                </p>
                            </div>
                        </div><!-- End Info Item -->

                    </div>

                    <div class="col-lg-7">
                        <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up"
                            data-aos-delay="500">
                            <div class="row gy-4">

                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control" placeholder="Nama" required="">
                                </div>

                                <div class="col-md-6 ">
                                    <input type="email" class="form-control" name="email" placeholder="Email"
                                        required="">
                                </div>

                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="subject" placeholder="Judul"
                                        required="">
                                </div>

                                <div class="col-md-12">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Pesan"
                                        required=""></textarea>
                                </div>

                                <div class="col-md-12 text-center">
                                    <div class="loading">Loading</div>
                                    <div class="error-message"></div>
                                    <div class="sent-message">Your message has been sent. Thank you!</div>

                                    <button type="submit">Kirim</button>
                                </div>

                            </div>
                        </form>
                    </div><!-- End Contact Form -->

                </div>

            </div>

        </section><!-- /Contact Section -->

    </main>

    <footer id="footer" class="footer">

        <div class="container">
            <div class="copyright text-center ">
                <p>© <span>Copyright</span> <strong class="px-1 sitename">Kecamatan Ilir Timur II</strong> <span>All
                        Rights
                        Reserved</span></p>
            </div>
            <div class="credits">
                Designed by <a href="#/">M. Taufiqurrahman</a>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/landingpage/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/landingpage/vendor/php-email-form/validate.js"></script>
    <script src="assets/landingpage/vendor/aos/aos.js"></script>
    <script src="assets/landingpage/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/landingpage/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/landingpage/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/landingpage/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/landingpage/vendor/isotope-layout/isotope.pkgd.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/landingpage/js/main.js"></script>

</body>

</html>