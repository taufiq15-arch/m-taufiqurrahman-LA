<?php
include '../../config/connect.php';
session_start();

//   Submit
if (isset($_POST['submit'])) {

    $nik = $_POST['nik'];
    $nik = filter_var($nik, FILTER_SANITIZE_STRING);
    $password = md5($_POST['nik']);
    $password = filter_var($password, FILTER_SANITIZE_STRING);
    $nm_depan = $_POST['nm_depan'];
    $nm_depan = filter_var($nm_depan, FILTER_SANITIZE_STRING);
    $nm_belakang = $_POST['nm_belakang'];
    $nm_belakang = filter_var($nm_belakang, FILTER_SANITIZE_STRING);
    $role = $_POST['role'];
    $role = filter_var($role, FILTER_SANITIZE_STRING);
    $nip = $_POST['nip'];
    $nip = filter_var($nip, FILTER_SANITIZE_STRING);
    $jabatan = $_POST['jabatan'];
    $jabatan = filter_var($jabatan, FILTER_SANITIZE_STRING);
    $pangkat = $_POST['pangkat'];
    $pangkat = filter_var($pangkat, FILTER_SANITIZE_STRING);
    $unit_kerja = $_POST['unit_kerja'];
    $unit_kerja = filter_var($unit_kerja, FILTER_SANITIZE_STRING);
    $id_bidang = $_POST['id_bidang'];
    $id_bidang = filter_var($id_bidang, FILTER_SANITIZE_STRING);

    $foto_petugas = $_FILES['foto_petugas']['name'];
    $foto_petugas = filter_var($foto_petugas, FILTER_SANITIZE_STRING);
    $ext = pathinfo($foto_petugas, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;
    $foto_petugas_size = $_FILES['foto_petugas']['size'];
    $foto_petugas_tmp_name = $_FILES['foto_petugas']['tmp_name'];
    $foto_petugas_folder = '../../upload-img/' . $rename;

    $select_akun = $conn->prepare("SELECT * FROM `akun` WHERE nik = ?");
    $select_akun->execute([$nik]);

    if ($select_akun->rowCount() > 0) {
        $_SESSION['gagal'] = "Akun sudah terdaftar!";
        header('location:../../layouts/template.php?pages=data-petugas');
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

        $add_petugas = $conn->prepare("INSERT INTO `petugas`(nip, jabatan, pangkat, unit_kerja, id_bidang, id_akun, foto_petugas) VALUES(?,?,?,?,?,?,?)");
        $add_petugas->execute([$nip, $jabatan, $pangkat, $unit_kerja, $id_bidang, $id_akun, $rename]);

        move_uploaded_file($foto_petugas_tmp_name, $foto_petugas_folder);

        $_SESSION['sukses'] = "Data petugas berhasil ditambahkan!";
        header('location:../../layouts/template.php?pages=data-petugas');

    }

}

//   Edit
if (isset($_POST['update'])) {

    $nik = $_POST['nik'];
    $nik = filter_var($nik, FILTER_SANITIZE_STRING);
    $password = md5($_POST['nik']);
    $password = filter_var($password, FILTER_SANITIZE_STRING);
    $nm_depan = $_POST['nm_depan'];
    $nm_depan = filter_var($nm_depan, FILTER_SANITIZE_STRING);
    $nm_belakang = $_POST['nm_belakang'];
    $nm_belakang = filter_var($nm_belakang, FILTER_SANITIZE_STRING);
    $role = $_POST['role'];
    $role = filter_var($role, FILTER_SANITIZE_STRING);
    $nip = $_POST['nip'];
    $nip = filter_var($nip, FILTER_SANITIZE_STRING);
    $jabatan = $_POST['jabatan'];
    $jabatan = filter_var($jabatan, FILTER_SANITIZE_STRING);
    $pangkat = $_POST['pangkat'];
    $pangkat = filter_var($pangkat, FILTER_SANITIZE_STRING);
    $unit_kerja = $_POST['unit_kerja'];
    $unit_kerja = filter_var($unit_kerja, FILTER_SANITIZE_STRING);
    $id_bidang = $_POST['id_bidang'];
    $id_bidang = filter_var($id_bidang, FILTER_SANITIZE_STRING);
    $old_foto = $_POST['old_foto'];
    $old_foto = filter_var($old_foto, FILTER_SANITIZE_STRING);
    $id_akun = $_POST['id_akun'];
    $id_akun = filter_var($id_akun, FILTER_SANITIZE_STRING);
    $id_petugas = $_POST['id_petugas'];
    $id_petugas = filter_var($id_petugas, FILTER_SANITIZE_STRING);

    $foto_petugas = $_FILES['foto_petugas']['name'];
    $foto_petugas = filter_var($foto_petugas, FILTER_SANITIZE_STRING);
    $ext = pathinfo($foto_petugas, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;
    $foto_petugas_size = $_FILES['foto_petugas']['size'];
    $foto_petugas_tmp_name = $_FILES['foto_petugas']['tmp_name'];
    $foto_petugas_folder = '../../upload-img/' . $rename;

    $update_akun = $conn->prepare("UPDATE `akun` SET nik = ?, password = ?, nm_depan = ?, nm_belakang = ?, role = ? WHERE id_akun = ?");
    $update_akun->execute([$nik, $password, $nm_depan, $nm_belakang, $role, $id_akun]);

    $update_petugas = $conn->prepare("UPDATE `petugas` SET nip = ?, jabatan = ?, pangkat = ?, unit_kerja = ?, id_bidang = ? WHERE id_petugas = ?");
    $update_petugas->execute([$nip, $jabatan, $pangkat, $unit_kerja, $id_bidang, $id_petugas]);

    if (!empty($foto_petugas)) {
        if ($foto_petugas_size > 2000000) {
            $_SESSION['gagal'] = "Ukuran Foto terlalu besar!";
            header('location:../../layouts/template.php?pages=data-petugas');
        } else {
            $update_foto_petugas = $conn->prepare("UPDATE `petugas` SET foto_petugas = ? WHERE id_petugas = ?");
            $update_foto_petugas->execute([$rename, $id_petugas]);
            move_uploaded_file($foto_petugas_tmp_name, $foto_petugas_folder);
            if ($old_foto != '' and $old_foto != $rename) {
                unlink('../../upload-img/' . $old_foto);
            }

            $_SESSION['sukses'] = "Data petugas berhasil diupdate!";
            header('location:../../layouts/template.php?pages=data-petugas');
        }
    } else {
        $update_foto_petugas = $conn->prepare("UPDATE `petugas` SET foto_petugas = ? WHERE id_petugas = ?");
        $update_foto_petugas->execute([$old_foto, $id_petugas]);

        $_SESSION['sukses'] = "Data petugas berhasil diupdate!";
        header('location:../../layouts/template.php?pages=data-petugas');
    }


}

// Delete 
if (isset($_POST['delete'])) {
    $delete_id = $_POST['id_akun'];
    $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);

    $verify_akun = $conn->prepare("SELECT * FROM `akun` WHERE id_akun = ? LIMIT 1");
    $verify_akun->execute([$delete_id]);

    if ($verify_akun->rowCount() > 0) {
        $delete_akun = $conn->prepare("DELETE FROM `akun` WHERE id_akun = ?");
        $delete_akun->execute([$delete_id]);
        $_SESSION['sukses'] = "Data petugas berhasil dihapus!";
        header('location:../../layouts/template.php?pages=data-petugas');

    } else {
        $_SESSION['gagal'] = "Data petugas tidak ditemukan!";
        header('location:../../layouts/template.php?pages=data-petugas');
    }
}

if (isset($_POST['delete-masyarakat'])) {
    $delete_id = $_POST['id_akun'];
    $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);

    $verify_akun = $conn->prepare("SELECT * FROM `akun` WHERE id_akun = ? LIMIT 1");
    $verify_akun->execute([$delete_id]);

    if ($verify_akun->rowCount() > 0) {
        $delete_akun = $conn->prepare("DELETE FROM `akun` WHERE id_akun = ?");
        $delete_akun->execute([$delete_id]);
        $_SESSION['sukses'] = "Data masyarakat berhasil dihapus!";
        header('location:../../layouts/template.php?pages=data-masyarakat');

    } else {
        $_SESSION['gagal'] = "Data masyarakat tidak ditemukan!";
        header('location:../../layouts/template.php?pages=data-masyarakat');
    }
}
?>