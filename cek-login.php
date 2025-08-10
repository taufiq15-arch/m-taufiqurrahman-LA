<?php
include 'config/connect.php';
session_start();

if (isset($_POST['login'])) {

    $nik = $_POST['nik'];
    $nik = filter_var($nik, FILTER_SANITIZE_STRING);
    $password = md5($_POST['password']);
    $password = filter_var($password, FILTER_SANITIZE_STRING);

    $select_akun = $conn->prepare("SELECT * FROM `akun` WHERE nik = ? AND password = ?");
    $select_akun->execute([$nik, $password]);
    $row = $select_akun->fetch(PDO::FETCH_ASSOC);

    $id_akun = $row['id_akun'];

    if ($select_akun->rowCount() > 0) {

        $select_petugas = $conn->prepare("SELECT * FROM `petugas` WHERE id_akun = ?");
        $select_petugas->execute([$id_akun]);
        $rows = $select_petugas->fetch(PDO::FETCH_ASSOC);

        if ($select_petugas->rowCount() > 0) {
            $_SESSION['nik'] = $row['nik'];
            $_SESSION['password'] = $row['password'];
            $_SESSION['id_akun'] = $row['id_akun'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['nm_depan'] = $row['nm_depan'];
            $_SESSION['nm_belakang'] = $row['nm_belakang'];
            $_SESSION['id_petugas'] = $rows['id_petugas'];
            $_SESSION['nip'] = $rows['nip'];
            $_SESSION['jabatan'] = $rows['jabatan'];
            $_SESSION['pangkat'] = $rows['pangkat'];
            $_SESSION['unit_kerja'] = $rows['unit_kerja'];
            $_SESSION['foto_petugas'] = $rows['foto_petugas'];
            $_SESSION['id_bidang'] = $rows['id_bidang'];
            setcookie('id_akun', $row['id_akun'], time() + 60 * 60 * 24 * 30, '/');
            header('location:layouts/template.php?pages=dashboard');
        } else {

            $select_masyarakat = $conn->prepare("SELECT * FROM `masyarakat` WHERE id_akun = ?");
            $select_masyarakat->execute([$id_akun]);
            $row2 = $select_masyarakat->fetch(PDO::FETCH_ASSOC);

            $_SESSION['nik'] = $row['nik'];
            $_SESSION['password'] = $row['password'];
            $_SESSION['id_akun'] = $row['id_akun'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['nm_depan'] = $row['nm_depan'];
            $_SESSION['nm_belakang'] = $row['nm_belakang'];
            $_SESSION['id_masyarakat'] = $row2['id_masyarakat'];
            $_SESSION['alamat'] = $row2['alamat'];
            $_SESSION['rt'] = $row2['rt'];
            $_SESSION['rw'] = $row2['rw'];
            $_SESSION['kelurahan'] = $row2['kelurahan'];
            $_SESSION['posisi'] = $row2['posisi'];
            $_SESSION['foto'] = $row2['foto'];
            setcookie('id_akun', $row['id_akun'], time() + 60 * 60 * 24 * 30, '/');
            header('location:layouts/template.php?pages=dashboard');
        }

    } else {
        $_SESSION['gagal'] = "NIK atau password salah!";
        header('location:login.php');
    }

}

if (isset($_POST['registrasi'])) {

    $nik = $_POST['nik'];
    $nik = filter_var($nik, FILTER_SANITIZE_STRING);
    $password = md5($_POST['password']);
    $password = filter_var($password, FILTER_SANITIZE_STRING);
    $nm_depan = $_POST['nm_depan'];
    $nm_depan = filter_var($nm_depan, FILTER_SANITIZE_STRING);
    $nm_belakang = $_POST['nm_belakang'];
    $nm_belakang = filter_var($nm_belakang, FILTER_SANITIZE_STRING);
    $role = "Masyarakat";
    $alamat = $_POST['alamat'];
    $alamat = filter_var($alamat, FILTER_SANITIZE_STRING);
    $rt = $_POST['rt'];
    $rt = filter_var($rt, FILTER_SANITIZE_STRING);
    $rw = $_POST['rw'];
    $rw = filter_var($rw, FILTER_SANITIZE_STRING);
    $kelurahan = $_POST['kelurahan'];
    $kelurahan = filter_var($kelurahan, FILTER_SANITIZE_STRING);
    $posisi = $_POST['posisi'];
    $posisi = filter_var($posisi, FILTER_SANITIZE_STRING);

    $foto = $_FILES['foto']['name'];
    $foto = filter_var($foto, FILTER_SANITIZE_STRING);
    $ext = pathinfo($foto, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;
    $foto_size = $_FILES['foto']['size'];
    $foto_tmp_name = $_FILES['foto']['tmp_name'];
    $foto_folder = 'upload-img/' . $rename;

    $select_akun = $conn->prepare("SELECT * FROM `akun` WHERE nik = ?");
    $select_akun->execute([$nik]);

    if ($select_akun->rowCount() > 0) {
        $_SESSION['gagal'] = "Akun sudah terdaftar!";
        header('location:registrasi.php');
    } else {

        $count_akun = $conn->prepare("SELECT * FROM `akun` ORDER BY id_akun DESC LIMIT 1");
        $count_akun->execute();
        $row = $count_akun->fetch(PDO::FETCH_ASSOC);

        if ($count_akun->rowCount() > 0) {
            $akun = $row['id_akun'];
            $id_akun = $akun + 1;
        } else {
            $id_akun = 1;
        }

        $add_akun = $conn->prepare("INSERT INTO `akun`(id_akun, nik, password, nm_depan, nm_belakang, role) VALUES(?,?,?,?,?,?)");
        $add_akun->execute([$id_akun, $nik, $password, $nm_depan, $nm_belakang, $role]);

        $add_masyarakat = $conn->prepare("INSERT INTO `masyarakat`(alamat, rt, rw, kelurahan, posisi, id_akun, foto) VALUES(?,?,?,?,?,?,?)");
        $add_masyarakat->execute([$alamat, $rt, $rw, $kelurahan, $posisi, $id_akun, $rename]);

        move_uploaded_file($foto_tmp_name, $foto_folder);

        $_SESSION['sukses'] = "Akun berhasil dibuat, silahkan login!";
        header('location:login.php');

    }
}

?>