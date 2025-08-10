<?php
include '../../config/connect.php';
session_start();

//   Submit
if (isset($_POST['submit'])) {

    $id_konsultasi = $_POST['id_konsultasi'];
    $id_konsultasi = filter_var($id_konsultasi, FILTER_SANITIZE_STRING);
    $nilai_layanan = $_POST['nilai_layanan'];
    $nilai_layanan = filter_var($nilai_layanan, FILTER_SANITIZE_STRING);
    $komentar = $_POST['komentar'];
    $komentar = filter_var($komentar, FILTER_SANITIZE_STRING);
    $tgl_feedback = date('Y-m-d');

    $add_feedback = $conn->prepare("INSERT INTO `feedback`(id_konsultasi, tgl_feedback, nilai_layanan, komentar) VALUES(?,?,?,?)");
    $add_feedback->execute([$id_konsultasi, $tgl_feedback, $nilai_layanan, $komentar]);

    $_SESSION['sukses'] = "Penilaian berhasil ditambahkan!";
    header('location:../../layouts/template.php?pages=feedback');

}

if (isset($_POST['submit-evaluasi'])) {

    $id_feedback = $_POST['id_feedback'];
    $id_feedback = filter_var($id_feedback, FILTER_SANITIZE_STRING);
    $isi_evaluasi = $_POST['isi_evaluasi'];
    $isi_evaluasi = filter_var($isi_evaluasi, FILTER_SANITIZE_STRING);
    $tgl_evaluasi = date('Y-m-d');

    $add_evaluasi = $conn->prepare("INSERT INTO `evaluasi`(id_feedback, tgl_evaluasi, isi_evaluasi) VALUES(?,?,?)");
    $add_evaluasi->execute([$id_feedback, $tgl_evaluasi, $isi_evaluasi]);

    $_SESSION['sukses'] = "Evaluasi berhasil ditambahkan!";
    header('location:../../layouts/template.php?pages=feedback');

}
?>