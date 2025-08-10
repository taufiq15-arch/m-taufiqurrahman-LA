<?php
include '../../config/connect.php';
session_start();

//   Submit
if (isset($_POST['submit'])) {

    //Menghitung jumlah input 
    $number = count($_POST["nm_bidang"]);
    if ($number > 0) {
        for ($i = 0; $i < $number; $i++) {
            if (trim($_POST["nm_bidang"][$i] != '')) {
                $add_bidang = $conn->prepare("INSERT INTO `bidang`(nm_bidang) VALUES(?)");
                $add_bidang->execute([($_POST["nm_bidang"][$i])]);
            }
        }
        //jika berhasil input
        $_SESSION['sukses'] = "Data bidang berhasil ditambahkan!";
        header('location:../../layouts/template.php?pages=data-bidang');
    } else {
        $_SESSION['gagal'] = "Data bidang tidak ditemukan!";
        header('location:../../layouts/template.php?pages=data-bidang');
    }


}

//   Edit
if (isset($_POST['update'])) {

    $id_bidang = $_POST['id_bidang'];
    $id_bidang = filter_var($id_bidang, FILTER_SANITIZE_STRING);
    $nm_bidang = $_POST['nm_bidang'];
    $nm_bidang = filter_var($nm_bidang, FILTER_SANITIZE_STRING);


    $update_bidang = $conn->prepare("UPDATE `bidang` SET nm_bidang = ? WHERE id_bidang = ?");
    $update_bidang->execute([$nm_bidang, $id_bidang]);

    $_SESSION['sukses'] = "Data bidang berhasil diupdate!";
    header('location:../../layouts/template.php?pages=data-bidang');

}

// Delete 
if (isset($_POST['delete'])) {
    $delete_id = $_POST['id_bidang'];
    $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);

    $verify_bidang = $conn->prepare("SELECT * FROM `bidang` WHERE id_bidang = ? LIMIT 1");
    $verify_bidang->execute([$delete_id]);

    if ($verify_bidang->rowCount() > 0) {
        $delete_bidang = $conn->prepare("DELETE FROM `bidang` WHERE id_bidang = ?");
        $delete_bidang->execute([$delete_id]);
        $_SESSION['sukses'] = "Data bidang berhasil dihapus!";
        header('location:../../layouts/template.php?pages=data-bidang');

    } else {
        $_SESSION['gagal'] = "Data bidang tidak ditemukan!";
        header('location:../../layouts/template.php?pages=data-bidang');
    }
}
?>