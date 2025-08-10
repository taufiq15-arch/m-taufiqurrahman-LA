<?php
include '../../config/connect.php';
session_start();

//   Submit
if (isset($_POST['submit'])) {

    $id_masyarakat = $_POST['id_masyarakat'];
    $id_masyarakat = filter_var($id_masyarakat, FILTER_SANITIZE_STRING);
    $isi_konsultasi = $_POST['isi_konsultasi'];
    $isi_konsultasi = filter_var($isi_konsultasi, FILTER_SANITIZE_STRING);
    $id_bidang = $_POST['id_bidang'];
    $id_bidang = filter_var($id_bidang, FILTER_SANITIZE_STRING);
    $tgl_konsultasi = date('Y-m-d H:i:s');
    $tgl_konsultasi2 = date('Y-m-d');

    $lampiran = $_FILES['lampiran']['name'];
    $lampiran = filter_var($lampiran, FILTER_SANITIZE_STRING);
    $ext = pathinfo($lampiran, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;
    $lampiran_size = $_FILES['lampiran']['size'];
    $lampiran_tmp_name = $_FILES['lampiran']['tmp_name'];
    $lampiran_folder = '../../lampiran-konsultasi/' . $rename;

    $select_konsultasi = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ?");
    $select_konsultasi->execute([$tgl_konsultasi2]);
    $total_konsul = $select_konsultasi->rowCount();

    if ($total_konsul <= 20) {

        if (!empty($lampiran)) {
            if ($ext == "pdf") {
                if ($lampiran_size > 2000000) {
                    $_SESSION['gagal'] = "Ukuran lampiran terlalu besar!";
                    header('location:../../layouts/template.php?pages=tambah-konsultasi');
                } else {
                    $add_konsultasi = $conn->prepare("INSERT INTO `konsultasi`(id_masyarakat, tgl_konsultasi, isi_konsultasi, id_bidang, lampiran) VALUES(?,?,?,?,?)");
                    $add_konsultasi->execute([$id_masyarakat, $tgl_konsultasi, $isi_konsultasi, $id_bidang, $rename]);

                    move_uploaded_file($lampiran_tmp_name, $lampiran_folder);

                    $_SESSION['sukses'] = "Data konsultasi berhasil ditambahkan!";
                    header('location:../../layouts/template.php?pages=tambah-konsultasi');
                }
            } else {
                $_SESSION['gagal'] = "Lampiran hanya menerima format PDF!";
                header('location:../../layouts/template.php?pages=tambah-konsultasi');
            }
        } else {
            $add_konsultasi = $conn->prepare("INSERT INTO `konsultasi`(id_masyarakat, tgl_konsultasi, isi_konsultasi, id_bidang) VALUES(?,?,?,?)");
            $add_konsultasi->execute([$id_masyarakat, $tgl_konsultasi, $isi_konsultasi, $id_bidang]);

            $_SESSION['sukses'] = "Data konsultasi berhasil ditambahkan!";
            header('location:../../layouts/template.php?pages=tambah-konsultasi');
        }

    } else {
        $_SESSION['gagal'] = "Data konsultasi hari ini sudah mencapai limit, harap coba lagi besok!";
        header('location:../../layouts/template.php?pages=tambah-konsultasi');
    }

}

//   Edit
if (isset($_POST['update'])) {

    $id_konsultasi = $_POST['id_konsultasi'];
    $id_konsultasi = filter_var($id_konsultasi, FILTER_SANITIZE_STRING);
    $isi_konsultasi = $_POST['isi_konsultasi'];
    $isi_konsultasi = filter_var($isi_konsultasi, FILTER_SANITIZE_STRING);
    $id_bidang = $_POST['id_bidang'];
    $id_bidang = filter_var($id_bidang, FILTER_SANITIZE_STRING);
    $old_lampiran = $_POST['old_lampiran'];
    $old_lampiran = filter_var($old_lampiran, FILTER_SANITIZE_STRING);
    $tgl_konsultasi = date('Y-m-d H:i:s');

    $lampiran = $_FILES['lampiran']['name'];
    $lampiran = filter_var($lampiran, FILTER_SANITIZE_STRING);
    $ext = pathinfo($lampiran, PATHINFO_EXTENSION);
    $rename = unique_id() . '.' . $ext;
    $lampiran_size = $_FILES['lampiran']['size'];
    $lampiran_tmp_name = $_FILES['lampiran']['tmp_name'];
    $lampiran_folder = '../../lampiran-konsultasi/' . $rename;

    $update_konsultasi = $conn->prepare("UPDATE `konsultasi` SET isi_konsultasi = ?, id_bidang = ?, tgl_konsultasi = ? WHERE id_konsultasi = ?");
    $update_konsultasi->execute([$isi_konsultasi, $id_bidang, $tgl_konsultasi, $id_konsultasi]);

    if (!empty($lampiran)) {
        if ($lampiran_size > 2000000) {
            $_SESSION['gagal'] = "Ukuran lampiran terlalu besar!";
            header('location:../../layouts/template.php?pages=data-konsultasi');
        } else {
            $update_lampiran = $conn->prepare("UPDATE `konsultasi` SET lampiran = ? WHERE id_konsultasi = ?");
            $update_lampiran->execute([$rename, $id_konsultasi]);
            move_uploaded_file($lampiran_tmp_name, $lampiran_folder);
            if ($old_lampiran != '' and $old_lampiran != $rename) {
                unlink('../../lampiran-konsultasi/' . $old_lampiran);
            }

            $_SESSION['sukses'] = "Data konsultasi berhasil diupdate!";
            header('location:../../layouts/template.php?pages=data-konsultasi');
        }
    } else {
        $update_lampiran = $conn->prepare("UPDATE `konsultasi` SET lampiran = ? WHERE id_konsultasi = ?");
        $update_lampiran->execute([$old_lampiran, $id_konsultasi]);

        $_SESSION['sukses'] = "Data konsultasi berhasil diupdate!";
        header('location:../../layouts/template.php?pages=data-konsultasi');
    }


}

// Delete 
if (isset($_POST['delete'])) {
    $delete_id = $_POST['id_konsultasi'];
    $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);
    $old_lampiran = $_POST['old_lampiran'];
    $old_lampiran = filter_var($old_lampiran, FILTER_SANITIZE_STRING);

    $verify_konsultasi = $conn->prepare("SELECT * FROM `konsultasi` WHERE id_konsultasi = ? LIMIT 1");
    $verify_konsultasi->execute([$delete_id]);

    if ($verify_konsultasi->rowCount() > 0) {
        $delete_konsultasi = $conn->prepare("DELETE FROM `konsultasi` WHERE id_konsultasi = ?");
        $delete_konsultasi->execute([$delete_id]);
        unlink('../../lampiran-konsultasi/' . $old_lampiran);
        $_SESSION['sukses'] = "Data konsultasi berhasil dihapus!";
        header('location:../../layouts/template.php?pages=data-konsultasi');

    } else {
        $_SESSION['gagal'] = "Data konsultasi tidak ditemukan!";
        header('location:../../layouts/template.php?pages=data-konsultasi');
    }
}

//   Edit Status
if (isset($_POST['update-status'])) {

    $id_konsultasi = $_POST['id_konsultasi'];
    $id_konsultasi = filter_var($id_konsultasi, FILTER_SANITIZE_STRING);
    $status_konsultasi = $_POST['status_konsultasi'];
    $status_konsultasi = filter_var($status_konsultasi, FILTER_SANITIZE_STRING);

    $update_konsultasi = $conn->prepare("UPDATE `konsultasi` SET status_konsultasi = ? WHERE id_konsultasi = ?");
    $update_konsultasi->execute([$status_konsultasi, $id_konsultasi]);

    $_SESSION['sukses'] = "Status konsultasi berhasil diupdate!";
    header('location:../../layouts/template.php?pages=data-konsultasi');
}

// ===== JAWABAN KONSULTASI ===== //
//   Submit
if (isset($_POST['submit-jawaban'])) {

    $id_konsultasi = $_POST['id_konsultasi'];
    $id_konsultasi = filter_var($id_konsultasi, FILTER_SANITIZE_STRING);
    $isi_jawaban = $_POST['isi_jawaban'];
    $isi_jawaban = filter_var($isi_jawaban, FILTER_SANITIZE_STRING);
    $id_petugas = $_POST['id_petugas'];
    $id_petugas = filter_var($id_petugas, FILTER_SANITIZE_STRING);
    $tgl_jawaban = date('Y-m-d H:i:s');

    $select_jawaban_konsultasi = $conn->prepare("SELECT * FROM `jawaban_konsultasi` WHERE id_konsultasi = ?");
    $select_jawaban_konsultasi->execute([$id_konsultasi]);

    if ($select_jawaban_konsultasi->rowCount() > 0) {
        $_SESSION['gagal'] = "Jawaban sudah tersedia!";
        header('location:../../layouts/template.php?pages=data-konsultasi');
    } else {

        $add_jawaban_konsultasi = $conn->prepare("INSERT INTO `jawaban_konsultasi`(id_konsultasi, tgl_jawaban, isi_jawaban, id_petugas) VALUES(?,?,?,?)");
        $add_jawaban_konsultasi->execute([$id_konsultasi, $tgl_jawaban, $isi_jawaban, $id_petugas]);

        $_SESSION['sukses'] = "Jawaban konsultasi berhasil ditambahkan!";
        header('location:../../layouts/template.php?pages=data-konsultasi');

    }


}

//   Edit
if (isset($_POST['update-jawaban'])) {

    $id_jawaban = $_POST['id_jawaban'];
    $id_jawaban = filter_var($id_jawaban, FILTER_SANITIZE_STRING);
    $isi_jawaban = $_POST['isi_jawaban'];
    $isi_jawaban = filter_var($isi_jawaban, FILTER_SANITIZE_STRING);
    $tgl_jawaban = date('Y-m-d H:i:s');

    $update_jawaban = $conn->prepare("UPDATE `jawaban_konsultasi` SET isi_jawaban = ? WHERE id_jawaban = ?");
    $update_jawaban->execute([$isi_jawaban, $id_jawaban]);

    $_SESSION['sukses'] = "Jawaban konsultasi berhasil diedit!";
    header('location:../../layouts/template.php?pages=data-konsultasi');
}

// ===== LIVE CHAT ===== //
//   Submit
if (isset($_POST['kirim-pesan'])) {

    $isi_chat = $_POST['isi_chat'];
    $isi_chat = filter_var($isi_chat, FILTER_SANITIZE_STRING);
    $id_konsultasi = $_POST['id_konsultasi'];
    $id_konsultasi = filter_var($id_konsultasi, FILTER_SANITIZE_STRING);
    $tgl_chat = date('Y-m-d H:i:s');



    if (empty($_POST['id_masyarakat']) || $_POST['id_masyarakat'] == "") {
        $id_petugas = $_POST['id_petugas'];
        $id_petugas = filter_var($id_petugas, FILTER_SANITIZE_STRING);

        $add_live_chat = $conn->prepare("INSERT INTO `live_chat`(id_petugas, tgl_chat, isi_chat, id_konsultasi) VALUES(?,?,?,?)");
        $add_live_chat->execute([$id_petugas, $tgl_chat, $isi_chat, $id_konsultasi]);

        header('location:../../layouts/template.php?pages=live-chat&konsultasi=' . $id_konsultasi);
    } elseif (empty($_POST['id_petugas']) || $_POST['id_petugas'] == "") {
        $id_masyarakat = $_POST['id_masyarakat'];
        $id_masyarakat = filter_var($id_masyarakat, FILTER_SANITIZE_STRING);

        $add_live_chat = $conn->prepare("INSERT INTO `live_chat`(id_masyarakat, tgl_chat, isi_chat, id_konsultasi) VALUES(?,?,?,?)");
        $add_live_chat->execute([$id_masyarakat, $tgl_chat, $isi_chat, $id_konsultasi]);

        header('location:../../layouts/template.php?pages=live-chat&konsultasi=' . $id_konsultasi);
    }

}
?>