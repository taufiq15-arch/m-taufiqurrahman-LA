<?php
ob_start();
error_reporting(0);
$page = $_GET['pages'];

// Dashboard
if ($page == 'dashboard') {
    include "dashboard.php";
} elseif ($page == 'data-bidang') {
    include "pages/data-bidang/data-bidang.php";
} elseif ($page == 'data-petugas') {
    include "pages/kelola-pengguna/data-petugas.php";
} elseif ($page == 'data-masyarakat') {
    include "pages/kelola-pengguna/data-masyarakat.php";
} elseif ($page == 'tambah-konsultasi') {
    include "pages/konsultasi/tambah-konsultasi.php";
} elseif ($page == 'data-konsultasi') {
    include "pages/konsultasi/data-konsultasi.php";
} elseif ($page == 'konsultasi-selesai') {
    include "pages/konsultasi/konsultasi-selesai.php";
} elseif ($page == 'konsultasi-proses') {
    include "pages/konsultasi/konsultasi-proses.php";
} elseif ($page == 'live-chat') {
    include "pages/konsultasi/live-chat.php";
} elseif ($page == 'feedback') {
    include "pages/feedback/feedback.php";
} else {
    include "pages-error-404.php";
}
?>