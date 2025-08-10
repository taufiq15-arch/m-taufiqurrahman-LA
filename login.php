<?php session_start(); ?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Kecamatan Ilir Timur Dua Kota Palembang</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/landingpage/img/logo.png" />

    <link rel="stylesheet" href="assets/dashboard/css/backend-plugin.min.css">
    <link rel="stylesheet" href="assets/dashboard/css/backend.css?v=1.0.0">

    <!-- Sweet Alert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.all.min.js"></script>
</head>

<body class=" " style="background-image: url(assets/landingpage/img/songket.jpg);">
    <!-- loader Start -->
    <div id="loading">
        <div id="loading-center">
        </div>
    </div>
    <!-- loader END -->

    <!-- Notifikasi -->
    <?php if (isset($_SESSION['gagal'])) { ?>
    <script>
    Swal.fire({
        title: "GAGAL!",
        text: "<?= $_SESSION['gagal']; ?>",
        icon: "error"
    });
    </script>
    <?php unset($_SESSION['gagal']);
    } ?>

    <?php if (isset($_SESSION['sukses'])) { ?>
    <script>
    Swal.fire({
        title: "SUKSES!",
        text: "<?= $_SESSION['sukses']; ?>",
        icon: "success"
    });
    </script>
    <?php unset($_SESSION['sukses']);
    } ?>
    <!-- End of Notifikasi -->

    <div class="wrapper">
        <section class="login-content">
            <div class="container h-100">
                <div class="row align-items-center justify-content-center h-100">
                    <div class="col-md-5">
                        <div class="card p-3">
                            <div class="card-body">
                                <div class="auth-logo">
                                    <img src="assets/landingpage/img/logo.png"
                                        class="img-fluid rounded-normal darkmode-logo" alt="logo">
                                    <img src="assets/landingpage/img/logo.png"
                                        class="img-fluid rounded-normal light-logo" alt="logo">
                                </div>
                                <h3 class="mb-3 font-weight-bold text-center">Kecamatan Ilir Timur Dua</h3>
                                <p class="text-center text-secondary mb-4">Silahkan masuk menggunakan NIK dan password
                                    yang telah didaftarkan</p>
                                <form action="./cek-login.php" method="post">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <label class="text-secondary">NIK</label>
                                                <input class="form-control" type="text" placeholder="Masukkan NIK anda"
                                                    pattern="[0-9]{16}" title="Masukkan 16 digit NIK anda" name="nik"
                                                    autocomplete="off" minlength="16" maxlength="16" required autofocus>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mt-2">
                                            <div class="form-group">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <label class="text-secondary">Password</label>
                                                </div>
                                                <input class="form-control" type="password" placeholder="Enter Password"
                                                    name="password" required>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block mt-2"
                                        name="login">Masuk</button>
                                    <div class="text-center mt-2"><a href="./">Kembali</a></div>
                                    <hr>
                                    <div class="col-lg-12 mt-3">
                                        <p class="mb-0 text-center">Belum memiliki akun? <a
                                                href="registrasi.php">Daftar</a></p>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Backend Bundle JavaScript -->
    <script src="assets/dashboard/js/backend-bundle.min.js"></script>
    <!-- Chart Custom JavaScript -->
    <script src="assets/dashboard/js/customizer.js"></script>

    <script src="assets/dashboard/js/sidebar.js"></script>

    <!-- Flextree Javascript-->
    <script src="assets/dashboard/js/flex-tree.min.js"></script>
    <script src="assets/dashboard/js/tree.js"></script>

    <!-- Table Treeview JavaScript -->
    <script src="assets/dashboard/js/table-treeview.js"></script>

    <!-- SweetAlert JavaScript -->
    <script src="assets/dashboard/js/sweetalert.js"></script>

    <!-- Vectoe Map JavaScript -->
    <script src="assets/dashboard/js/vector-map-custom.js"></script>

    <!-- Chart Custom JavaScript -->
    <script src="assets/dashboard/js/chart-custom.js"></script>
    <script src="assets/dashboard/js/charts/01.js"></script>
    <script src="assets/dashboard/js/charts/02.js"></script>

    <!-- slider JavaScript -->
    <script src="assets/dashboard/js/slider.js"></script>

    <!-- Emoji picker -->
    <script src="assets/dashboard/vendor/emoji-picker-element/index.js" type="module"></script>


    <!-- app JavaScript -->
    <script src="assets/dashboard/js/app.js"></script>
</body>

</html>