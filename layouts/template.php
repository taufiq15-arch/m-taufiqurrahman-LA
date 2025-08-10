<?php
session_start();
include '../config/connect.php';
// Apabila user belum login
if (empty($_SESSION['nik']) and empty($_SESSION['password'])) {
    $_SESSION['gagal'] = "Harap login terlebih dahulu!";
    header('location:../login.php');
}

if ($_SESSION['role'] == "Masyarakat") {
    $nik = $_SESSION['nik'];
    $id_akun = $_SESSION['id_akun'];
    $role = $_SESSION['role'];
    $nm_depan = $_SESSION['nm_depan'];
    $nm_belakang = $_SESSION['nm_belakang'];
    $id_masyarakat = $_SESSION['id_masyarakat'];
    $alamat = $_SESSION['alamat'];
    $rt = $_SESSION['rt'];
    $rw = $_SESSION['rw'];
    $kelurahan = $_SESSION['kelurahan'];
    $posisi = $_SESSION['posisi'];
    $foto = $_SESSION['foto'];
} else {
    $nik = $_SESSION['nik'];
    $id_akun = $_SESSION['id_akun'];
    $role = $_SESSION['role'];
    $nm_depan = $_SESSION['nm_depan'];
    $nm_belakang = $_SESSION['nm_belakang'];
    $id_petugas = $_SESSION['id_petugas'];
    $nip = $_SESSION['nip'];
    $jabatan = $_SESSION['jabatan'];
    $pangkat = $_SESSION['pangkat'];
    $unit_kerja = $_SESSION['unit_kerja'];
    $foto_petugas = $_SESSION['foto_petugas'];
    $id_bidang = $_SESSION['id_bidang'];
}
?>


<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Dashboard | Kecamatan Ilir Timur Dua Kota Palembang</title>

    <!-- Favicon -->
    <link href="../assets/landingpage/img/logo.png" rel="icon">
    <link href="../assets/landingpage/img/logo.png" rel="apple-touch-icon">

    <link rel="stylesheet" href="../assets/dashboard/css/backend-plugin.min.css">
    <link rel="stylesheet" href="../assets/dashboard/css/backend.css?v=1.0.0">

    <!-- Chatbox -->
    <link rel="stylesheet" href="../assets/dashboard/css/chat.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Datatables -->
    <link href="../assets/vendor/DataTables/datatables.min.css" rel="stylesheet" />

    <!-- Sweet Alert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.all.min.js"></script>

    <style>
    .dataTables_filter {
        text-align: left !important;
    }

    .dataTables_filter label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    </style>
</head>

<body class="  ">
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

    <!-- Wrapper Start -->
    <div class="wrapper">
        <!-- Sidebar -->
        <?php include 'sidebar.php'; ?>
        <!-- End of Sidebar -->
        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <nav class="navbar navbar-expand-lg navbar-light p-0">
                    <div class="side-menu-bt-sidebar">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-secondary wrapper-menu" width="30"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </div>
                    <div class="d-flex align-items-center">
                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-label="Toggle navigation">
                            <svg xmlns="http://www.w3.org/2000/svg" class="text-secondary" width="30" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16m-7 6h7" />
                            </svg>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ml-auto navbar-list align-items-center">
                                <li class="nav-item nav-icon dropdown">
                                    <?php
                                    if ($role == "Masyarakat"):
                                        $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND masyarakat.id_masyarakat = ? AND konsultasi.status_konsultasi = 'Sedang Diproses' ORDER BY konsultasi.id_konsultasi DESC");
                                        $show_konsultasi->execute([$id_masyarakat]);
                                    elseif ($role == "Petugas"):
                                        $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND konsultasi.id_bidang = ? AND konsultasi.status_konsultasi = 'Sedang Diproses' ORDER BY konsultasi.id_konsultasi DESC");
                                        $show_konsultasi->execute([$id_bidang]);
                                    else:
                                        $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND konsultasi.status_konsultasi = 'Sedang Diproses' ORDER BY konsultasi.id_konsultasi DESC");
                                        $show_konsultasi->execute();
                                    endif;

                                    $jumlah_notif = $show_konsultasi->rowCount();
                                    ?>
                                    <a href="#" class="search-toggle dropdown-toggle" id="notification-dropdown"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                                        style="position: relative;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25"
                                            class="h-6 w-6 text-secondary" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                        </svg>
                                        <?php if ($jumlah_notif > 0): ?>
                                        <span class="badge badge-danger"
                                            style="position: absolute; top: 15px; right: 0px; font-size: 10px; padding: 2px 5px;">
                                            <?= $jumlah_notif; ?>
                                        </span>

                                        <?php else: ?>
                                        <span class="badge badge-danger"
                                            style="position: absolute; top: 15px; right: 0px; font-size: 10px; padding: 2px 5px;">
                                            0
                                        </span>
                                        <?php endif; ?>
                                    </a>
                                    <div class="iq-sub-dropdown dropdown-menu" aria-labelledby="notification-dropdown">
                                        <div class="card shadow-none m-0 border-0">
                                            <div class="p-3 card-header-border">
                                                <h6 class="text-center">
                                                    Notifikasi Konsultasi
                                                </h6>
                                            </div>
                                            <div class="card-body overflow-auto card-header-border p-0 card-body-list"
                                                style="max-height: 500px;">
                                                <ul class="dropdown-menu-1 overflow-auto list-style-1 mb-0">
                                                    <?php
                                                    if ($role == "Masyarakat"):
                                                        $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND masyarakat.id_masyarakat = ? AND konsultasi.status_konsultasi = 'Sedang Diproses' ORDER BY konsultasi.id_konsultasi DESC LIMIT 5");
                                                        $show_konsultasi->execute([$id_masyarakat]);
                                                    elseif ($role == "Petugas"):
                                                        $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND konsultasi.id_bidang = ? AND konsultasi.status_konsultasi = 'Sedang Diproses' ORDER BY konsultasi.id_konsultasi DESC LIMIT 5");
                                                        $show_konsultasi->execute([$id_bidang]);
                                                    else:
                                                        $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND konsultasi.status_konsultasi = 'Sedang Diproses' ORDER BY konsultasi.id_konsultasi DESC LIMIT 5");
                                                        $show_konsultasi->execute();
                                                    endif;

                                                    if ($show_konsultasi->rowCount() > 0) {
                                                        while ($fetch_konsultasi = $show_konsultasi->fetch(PDO::FETCH_ASSOC)) {
                                                            $id_konsultasi = $fetch_konsultasi['id_konsultasi'];
                                                            ?>
                                                    <li class="dropdown-item-1 float-none p-3">
                                                        <div
                                                            class="list-item d-flex justify-content-start align-items-start">
                                                            <div class="avatar">
                                                                <div class="avatar-img avatar-danger avatar-20">
                                                                    <span>
                                                                        <img src="../upload-img/<?= $fetch_konsultasi['foto']; ?>"
                                                                            class="img-fluid avatar-rounded" alt="user"
                                                                            style="width: 3.5rem;"><br>
                                                                    </span>
                                                                </div>
                                                            </div>
                                                            <div class="list-style-detail ml-2 mr-2">
                                                                <h6 class="font-weight-bold">
                                                                    <?= $fetch_konsultasi['nm_depan']; ?>
                                                                    <?= $fetch_konsultasi['nm_belakang']; ?></b><br>
                                                                    NIK.
                                                                    <?= $fetch_konsultasi['nik']; ?>
                                                                </h6>
                                                                <p class="m-0">
                                                                    <small
                                                                        class="text-secondary"><?= $fetch_konsultasi['isi_konsultasi']; ?></small>
                                                                </p>
                                                                <p class="m-0">
                                                                    <small class="text-secondary">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="text-secondary mr-1" width="15"
                                                                            fill="none" viewBox="0 0 24 24"
                                                                            stroke="currentColor">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                        </svg>
                                                                        <?php echo date('d/m/Y H:i', strtotime($fetch_konsultasi['tgl_konsultasi'])); ?></small>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <?php }
                                                    } ?>
                                                </ul>
                                            </div>
                                            <div class="card-footer text-muted text-center p-3">
                                                <a href="?pages=data-konsultasi"
                                                    class="mb-0 text-primary font-weight-bold">Lihat Semua
                                                    Konsultasi</a>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li class="nav-item nav-icon dropdown">
                                    <a href="#" class="nav-item nav-icon dropdown-toggle pr-0 search-toggle"
                                        id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <?php
                                        if ($role == "Masyarakat"):
                                            $select_user = $conn->prepare("SELECT * FROM `masyarakat`, `akun` WHERE masyarakat.id_akun = akun.id_akun AND akun.id_akun = ?");
                                            $select_user->execute([$id_akun]);

                                        else:
                                            $select_user = $conn->prepare("SELECT * FROM `petugas`, `akun` WHERE petugas.id_akun = akun.id_akun AND akun.id_akun = ?");
                                            $select_user->execute([$id_akun]);

                                        endif;

                                        if ($select_user->rowCount() > 0) {
                                            while ($fetch_user = $select_user->fetch(PDO::FETCH_ASSOC)) {
                                                if ($role == "Masyarakat"):
                                                    ?>
                                        <img src="../upload-img/<?= $fetch_user['foto']; ?>"
                                            class="img-fluid avatar-rounded" alt="user">
                                        <?php else: ?>
                                        <img src="../upload-img/<?= $fetch_user['foto_petugas']; ?>"
                                            class="img-fluid avatar-rounded" alt="user">
                                        <?php endif; ?>
                                        <span class="mb-0 ml-2 user-name"><?= $fetch_user['nm_depan']; ?>
                                            <?= $fetch_user['nm_belakang']; ?></span>
                                        <?php }
                                        } ?>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                        <li class="dropdown-item  d-flex svg-icon border-top">
                                            <svg class="svg-icon mr-0 text-secondary" id="h-05-p" width="20"
                                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            <a href="../logout.php">Logout</a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Content -->
        <?php include '../function.php'; ?>
        <!-- End of Content -->
    </div>
    <!-- Wrapper End-->
    <footer class="iq-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <span class="mr-1">
                        Copyright
                        <script>
                        document.write(new Date().getFullYear())
                        </script>© <a href="#" class="">Kecamatan Ilir Timur Dua Kota Palembang</a>
                        All Rights Reserved.
                    </span>
                </div>
            </div>
        </div>
    </footer> <!-- Backend Bundle JavaScript -->
    <script src="../assets/dashboard/js/backend-bundle.min.js"></script>
    <!-- Chart Custom JavaScript -->
    <script src="../assets/dashboard/js/customizer.js"></script>

    <script src="../assets/dashboard/js/sidebar.js"></script>

    <!-- Flextree Javascript-->
    <script src="../assets/dashboard/js/flex-tree.min.js"></script>
    <script src="../assets/dashboard/js/tree.js"></script>

    <!-- Table Treeview JavaScript -->
    <script src="../assets/dashboard/js/table-treeview.js"></script>

    <!-- SweetAlert JavaScript -->
    <script src="../assets/dashboard/js/sweetalert.js"></script>

    <!-- Vectoe Map JavaScript -->
    <script src="../assets/dashboard/js/vector-map-custom.js"></script>

    <!-- Chart Custom JavaScript -->
    <script src="../assets/dashboard/js/chart-custom.js"></script>
    <script src="../assets/dashboard/js/charts/01.js"></script>
    <script src="../assets/dashboard/js/charts/02.js"></script>

    <!-- slider JavaScript -->
    <script src="../assets/dashboard/js/slider.js"></script>

    <!-- Emoji picker -->
    <script src="../assets/dashboard/vendor/emoji-picker-element/index.js" type="module"></script>


    <!-- app JavaScript -->
    <script src="../assets/dashboard/js/app.js"></script>


    <!-- Datatables -->
    <script src="../assets/vendor/DataTables/datatables.min.js"></script>

    <script>
    $('#example').dataTable({
        dom:
            // Row pertama: kiri search, kanan buttons
            "<'row mb-3'<'col-md-12'f>>" +

            "<'row'<'col-md-12'B>>" +

            // Row kedua: tabel
            "<'row'<'col-md-12'tr>>" +

            // Row ketiga: kiri page length, kanan pagination
            "<'row mt-3'<'col-md-6'l><'col-md-6 text-end'p>>",

        buttons: [{
                extend: 'print',
                text: '<i class="fas fa-print"></i> Print',
                className: 'btn btn-secondary rounded me-2'
            },
            {
                extend: 'excelHtml5',
                text: '<i class="fas fa-file-excel"></i> Excel',
                className: 'btn btn-success rounded me-2'
            },
            {
                extend: 'pdfHtml5',
                text: '<i class="fas fa-file-pdf"></i> PDF',
                className: 'btn btn-danger rounded'
            }
        ]
    });
    </script>

    <!-- Get Data with Ajax -->
    <script>
    // Get data bidang
    $('.btn-edit-bidang').click(function() {
        let id_bidang = $(this).data('id_bidang');
        let nm_bidang = $(this).attr('data-nm_bidang');
        $('.id_bidang').val(id_bidang);
        $('.nm_bidang').attr('value', nm_bidang);
    });

    $('.btn-delete-bidang').click(function() {
        let id_bidang = $(this).data('id_bidang');
        let nm_bidang = $(this).attr('data-nm_bidang');
        $('.id_bidang').val(id_bidang);
        $('.nm_bidang').empty();
        $('.nm_bidang').append(nm_bidang);
    });

    // Get data petugas
    $('.btn-edit-petugas').click(function() {
        let id_petugas = $(this).data('id_petugas');
        let id_akun = $(this).attr('data-id_akun');
        let nik = $(this).attr('data-nik');
        let nm_depan = $(this).attr('data-nm_depan');
        let nm_belakang = $(this).attr('data-nm_belakang');
        let nip = $(this).attr('data-nip');
        let jabatan = $(this).attr('data-jabatan');
        let pangkat = $(this).attr('data-pangkat');
        let unit_kerja = $(this).attr('data-unit_kerja');
        let foto_petugas = $(this).attr('data-foto_petugas');
        let id_bidang = $(this).attr('data-id_bidang');
        let role = $(this).attr('data-role');
        $('.id_petugas').val(id_petugas);
        $('.id_akun').attr('value', id_akun);
        $('.nik').attr('value', nik);
        $('.nm_depan').attr('value', nm_depan);
        $('.nm_belakang').attr('value', nm_belakang);
        $('.nip').attr('value', nip);
        $('.jabatan').attr('value', jabatan);
        $('.pangkat').attr('value', pangkat);
        $('.unit_kerja').attr('value', unit_kerja);
        $('.foto_petugas').attr('value', foto_petugas);
        $('.id_bidang').prop('value', id_bidang);
        $('.role').prop('value', role);
    });

    $('.btn-delete-petugas').click(function() {
        let id_akun = $(this).data('id_akun');
        let nm_depan = $(this).attr('data-nm_depan');
        let nm_belakang = $(this).attr('data-nm_belakang');
        $('.id_akun').val(id_akun);
        $('.nm_depan').empty();
        $('.nm_depan').append(nm_depan);
        $('.nm_belakang').empty();
        $('.nm_belakang').append(nm_belakang);
    });

    // Get Data Masyarakat
    $('.btn-delete-masyarakat').click(function() {
        let id_akun = $(this).data('id_akun');
        let nm_depan = $(this).attr('data-nm_depan');
        let nm_belakang = $(this).attr('data-nm_belakang');
        $('.id_akun').val(id_akun);
        $('.nm_depan').empty();
        $('.nm_depan').append(nm_depan);
        $('.nm_belakang').empty();
        $('.nm_belakang').append(nm_belakang);
    });

    // Get data konsultasi
    $('.btn-edit-konsultasi').click(function() {
        let id_konsultasi = $(this).data('id_konsultasi');
        let isi_konsultasi = $(this).attr('data-isi_konsultasi');
        let lampiran = $(this).attr('data-lampiran');
        let id_bidang = $(this).attr('data-id_bidang');
        let status_konsultasi = $(this).attr('data-status_konsultasi');
        $('.id_konsultasi').val(id_konsultasi);
        $('.isi_konsultasi').text(isi_konsultasi);
        $('.lampiran').attr('value', lampiran);
        $('.id_bidang').prop('value', id_bidang);
        $('.status_konsultasi').prop('value', status_konsultasi);
    });

    $('.btn-delete-konsultasi').click(function() {
        let id_konsultasi = $(this).data('id_konsultasi');
        let isi_konsultasi = $(this).attr('data-isi_konsultasi');
        let lampiran = $(this).attr('data-lampiran');
        $('.id_konsultasi').val(id_konsultasi);
        $('.isi_konsultasi').empty();
        $('.isi_konsultasi').append(isi_konsultasi);
        $('.lampiran').attr('value', lampiran);
    });

    // Get data jawaban
    $('.btn-edit-jawaban').click(function() {
        let id_jawaban = $(this).data('id_jawaban');
        let isi_jawaban = $(this).attr('data-isi_jawaban');
        let isi_konsultasi = $(this).attr('data-isi_konsultasi');
        $('.id_jawaban').val(id_jawaban);
        $('.isi_jawaban').text(isi_jawaban);
        $('.isi_konsultasi').text(isi_konsultasi);
    });
    </script>

    <!-- Konfigurasi Multiple Input Untuk Data Bidang -->
    <script>
    $(document).ready(function() {
        var i = 1;
        $('#add').click(function() {
            i++;
            $('#dynamic_field').append('<tr id="row' + i +
                '"><td><input type="text" class="form-control" id="nm_bidang" name="nm_bidang[]" placeholder="Masukkan Nama Bidang" style="border: solid 1px gray;"></td><td><button type = "button" name = "remove" id = "' +
                i +
                '" class="btn btn-danger btn-sm btn_remove "><svg  xmlns="http://www.w3.org/2000/svg"  width="24"  height="24"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"  class="icon icon-tabler icons-tabler-outline icon-tabler-x"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg></button></td></tr>'
            );
        });


        $(document).on('click', '.btn_remove', function() {
            var button_id = $(this).attr("id");
            $('#row' + button_id + '').remove();
        });
    });
    </script>

    <?php
    $hari_ini = date('Y-m-d');
    $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ?");
    $show_konsultasi->execute([$hari_ini]);
    $total_konsultasi = $show_konsultasi->rowCount();

    $kemarin = date('Y-m-d', strtotime('-1 days', strtotime($hari_ini)));
    $show_konsultasi4 = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ?");
    $show_konsultasi4->execute([$kemarin]);
    $total_konsultasi4 = $show_konsultasi4->rowCount();

    $kemarin_lusa = date('Y-m-d', strtotime('-2 days', strtotime($hari_ini)));
    $show_konsultasi5 = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ?");
    $show_konsultasi5->execute([$kemarin_lusa]);
    $total_konsultasi5 = $show_konsultasi5->rowCount();

    $tiga_hari_lalu = date('Y-m-d', strtotime('-3 days', strtotime($hari_ini)));
    $show_konsultasi2 = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ?");
    $show_konsultasi2->execute([$besok]);
    $total_konsultasi2 = $show_konsultasi2->rowCount();

    $empat_hari_lalu = date('Y-m-d', strtotime('-4 days', strtotime($hari_ini)));
    $show_konsultasi3 = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ?");
    $show_konsultasi3->execute([$lusa]);
    $total_konsultasi3 = $show_konsultasi3->rowCount();
    ?>

    <!-- Konfigurasi Bar Chart -->
    <script>
    var barOptions = {
        series: [{
            name: 'Total Konsultasi',
            data: [<?= $total_konsultasi3; ?>, <?= $total_konsultasi2; ?>, <?= $total_konsultasi5; ?>,
                <?= $total_konsultasi4; ?>, <?= $total_konsultasi; ?>
            ],
        }, ],
        chart: {
            type: "bar",
            height: 350,
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: "55%",
                endingShape: "rounded",
            },
        },
        dataLabels: {
            enabled: false,
        },
        stroke: {
            show: true,
            width: 2,
            colors: ["transparent"],
        },
        xaxis: {
            categories: ['<?= $empat_hari_lalu; ?>', '<?= $tiga_hari_lalu; ?>', '<?= $kemarin_lusa; ?>',
                '<?= $kemarin; ?>',
                '<?= $hari_ini; ?>'
            ],
        },
        yaxis: {
            title: {
                text: "Total Konsultasi",
            },
        },
        fill: {
            opacity: 1,
        },
        tooltip: {
            y: {
                formatter: function(val) {
                    return val
                },
            },
        },
    }
    var bar = new ApexCharts(document.querySelector("#apex-bar2"), barOptions)
    bar.render()
    </script>

    <script>
    if (jQuery("#apex-bar").length) {
        options = {
            chart: {
                height: 350,
                type: "bar",
            },
            plotOptions: {
                bar: {
                    horizontal: !0,
                },
            },
            dataLabels: {
                enabled: !1,
            },
            colors: ["#4788ff"],
            series: [{
                data: [<?php
                    $skor_akhir1 = 0;
                    $select_konsultasi = $conn->prepare("SELECT * FROM `jawaban_konsultasi`, `petugas` WHERE jawaban_konsultasi.id_petugas = petugas.id_petugas GROUP BY jawaban_konsultasi.id_petugas ORDER BY petugas.id_petugas DESC");
                    $select_konsultasi->execute();
                    if ($select_konsultasi->rowCount() > 0) {
                        while ($fetch_konsultasi = $select_konsultasi->fetch(PDO::FETCH_ASSOC)) {
                            $id_konsultasi = $fetch_konsultasi['id_konsultasi'];

                            $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `feedback` WHERE konsultasi.id_konsultasi = feedback.id_konsultasi AND konsultasi.id_konsultasi = ?");
                            $show_konsultasi->execute([$id_konsultasi]);
                            if ($show_konsultasi->rowCount() > 0) {
                                while ($fetch_konsultasi2 = $show_konsultasi->fetch(PDO::FETCH_ASSOC)) {
                                    $nilai_layanan = $fetch_konsultasi2['nilai_layanan'];

                                    $skor_akhir = $nilai_layanan;
                                    $skor_akhir1 += $skor_akhir;
                                    $total = $skor_akhir1;

                                    echo $total . ',';
                                }
                            }
                        }
                    }
                    ?>],
            }, ],
            xaxis: {
                categories: [<?php
                    $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `jawaban_konsultasi`, `petugas`, `feedback`, `akun` WHERE konsultasi.id_konsultasi = jawaban_konsultasi.id_konsultasi AND jawaban_konsultasi.id_petugas = petugas.id_petugas AND petugas.id_akun = akun.id_akun AND akun.role = 'Petugas' AND konsultasi.id_konsultasi = feedback.id_konsultasi GROUP BY petugas.id_petugas ORDER BY petugas.id_petugas DESC");
                    $show_konsultasi->execute();
                    if ($show_konsultasi->rowCount() > 0) {
                        while ($fetch_konsultasi = $show_konsultasi->fetch(PDO::FETCH_ASSOC)) {
                            $nm_depan = $fetch_konsultasi['nm_depan'];
                            $nm_belakang = $fetch_konsultasi['nm_belakang'];
                            echo '"' . $nm_depan . " " . $nm_belakang . '"' . ',';
                        }
                    }
                    ?>],
            },
        };
        (chart = new ApexCharts(
            document.querySelector("#apex-bar"),
            options
        )).render();
        const body = document.querySelector("body");
        if (body.classList.contains("dark")) {
            apexChartUpdate(chart, {
                dark: true,
            });
        }
    }
    </script>
</body>

</html>