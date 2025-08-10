<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mb-0 mt-1">
                <h4 class="font-weight-bold">Data Konsultasi Masyarakat</h4>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Konsultasi Masyarakat</li>
                </ol>
            </nav>
            <div class="col-lg-12 col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Data Konsultasi Masyarakat</h4>
                                </div>
                                <div class="header-action">
                                    <?php
                                    if ($role == 'Masyarakat') {
                                        ?>
                                        <a href="?pages=tambah-konsultasi" class="btn btn-primary btn-sm">Tambah
                                            Konsultasi</a>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="table data-table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 1%;">No.</th>
                                                <th>Nama</th>
                                                <th>Alamat</th>
                                                <th>Tgl Konsultasi</th>
                                                <th>Isi Konsultasi</th>
                                                <th>Jawaban Konsultasi</th>
                                                <th>Lampiran</th>
                                                <th>Jenis Konsultasi</th>
                                                <th>Status Konsultasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 0;

                                            if ($role == "Masyarakat"):
                                                $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND masyarakat.id_masyarakat = ? AND konsultasi.status_konsultasi = 'Berkas Tidak Lengkap' ORDER BY konsultasi.id_bidang DESC");
                                                $show_konsultasi->execute([$id_masyarakat]);
                                            elseif ($role == "Petugas"):
                                                $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND konsultasi.id_bidang = ? AND konsultasi.status_konsultasi = 'Berkas Tidak Lengkap' ORDER BY konsultasi.id_bidang DESC");
                                                $show_konsultasi->execute([$id_bidang]);
                                            else:
                                                $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND konsultasi.status_konsultasi = 'Berkas Tidak Lengkap' ORDER BY konsultasi.id_bidang DESC");
                                                $show_konsultasi->execute();
                                            endif;

                                            if ($show_konsultasi->rowCount() > 0) {
                                                while ($fetch_konsultasi = $show_konsultasi->fetch(PDO::FETCH_ASSOC)) {
                                                    $no++;
                                                    $id_konsultasi = $fetch_konsultasi['id_konsultasi'];
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?= $no; ?>.
                                                        </td>
                                                        <td>
                                                            <img src="../upload-img/<?= $fetch_konsultasi['foto']; ?>"
                                                                class="img-fluid avatar-rounded mb-1" alt="user"
                                                                style="width: 3rem;"><br>
                                                            <b><?= $fetch_konsultasi['nm_depan']; ?>
                                                                <?= $fetch_konsultasi['nm_belakang']; ?></b><br> NIK.
                                                            <?= $fetch_konsultasi['nik']; ?>
                                                        </td>
                                                        <td <?= $fetch_konsultasi['alamat']; ?><br>RT
                                                            <?= $fetch_konsultasi['rt']; ?>, RW <?= $fetch_konsultasi['rw']; ?>,
                                                            Kelurahan <?= $fetch_konsultasi['kelurahan']; ?>
                                                        </td>
                                                        <td>
                                                            <?php echo date('d/m/Y H:i', strtotime($fetch_konsultasi['tgl_konsultasi'])); ?>
                                                        </td>
                                                        <td>
                                                            <?= $fetch_konsultasi['isi_konsultasi']; ?>
                                                        </td>
                                                        <td>
                                                            <?php
                                                            $show_jawaban_konsultasi = $conn->prepare("SELECT * FROM `jawaban_konsultasi`, `petugas`, `akun` WHERE jawaban_konsultasi.id_konsultasi = ? AND jawaban_konsultasi.id_petugas = petugas.id_petugas AND petugas.id_akun = akun.id_akun");
                                                            $show_jawaban_konsultasi->execute([$id_konsultasi]);
                                                            if ($show_jawaban_konsultasi->rowCount() > 0) {
                                                                while ($fetch_jawaban_konsultasi = $show_jawaban_konsultasi->fetch(PDO::FETCH_ASSOC)) {
                                                                    ?>
                                                                    <p class="mb-2"><?= $fetch_jawaban_konsultasi['isi_jawaban']; ?></p>
                                                                    <div class="fw-bold text-primary" style="font-size: 0.8rem;">
                                                                        <img src="../upload-img/<?= $fetch_jawaban_konsultasi['foto_petugas']; ?>"
                                                                            class="img-fluid avatar-rounded mb-1" alt="user"
                                                                            style="width: 2rem;"><br>
                                                                        <?= $fetch_jawaban_konsultasi['nm_depan']; ?>
                                                                        <?= $fetch_jawaban_konsultasi['nm_belakang']; ?><br>NIP.
                                                                        <?= $fetch_jawaban_konsultasi['nip']; ?>
                                                                    </div>
                                                                    <?php if ($role == "Petugas") { ?>
                                                                        <button class="btn btn-warning btn-sm btn-edit-jawaban"
                                                                            id="btnEditJawaban" data-toggle="modal"
                                                                            data-target="#modalEditJawaban"
                                                                            data-id_jawaban="<?= $fetch_jawaban_konsultasi['id_jawaban']; ?>"
                                                                            data-isi_jawaban="<?= $fetch_jawaban_konsultasi['isi_jawaban']; ?>"
                                                                            data-isi_konsultasi="<?= $fetch_konsultasi['isi_konsultasi']; ?>">
                                                                            <i class="bi bi-gear"></i></button>
                                                                    <?php }
                                                                }
                                                            } else { ?>

                                                                <?php if ($role == "Petugas") { ?>
                                                                    <div class="text-center">
                                                                        <button class="btn btn-primary btn-sm btn-edit-konsultasi"
                                                                            id="btnJawaban" data-toggle="modal"
                                                                            data-target="#modalJawaban"
                                                                            data-id_konsultasi="<?= $fetch_konsultasi['id_konsultasi']; ?>"
                                                                            data-isi_konsultasi="<?= $fetch_konsultasi['isi_konsultasi']; ?>"
                                                                            data-lampiran="<?= $fetch_konsultasi['lampiran']; ?>"
                                                                            data-id_bidang="<?= $fetch_konsultasi['id_bidang']; ?>"
                                                                            data-status_konsultasi="<?= $fetch_konsultasi['status_konsultasi']; ?>">
                                                                            <i class="bi bi-plus-lg"></i></button>
                                                                    </div>
                                                                <?php } else { ?>
                                                                    <b class="text-danger">Belum ada tanggapan dari petugas</b>
                                                                <?php }
                                                            } ?>
                                                        </td>
                                                        <td>
                                                            <?php if (empty($fetch_konsultasi['lampiran']) || $fetch_konsultasi['lampiran'] == ""): ?>
                                                                <b class="text-danger">Lampiran belum diupload</b>
                                                            <?php else: ?>
                                                                <a href="../lampiran-konsultasi/<?= $fetch_konsultasi['lampiran']; ?>"
                                                                    target="_blank">Lihat
                                                                    Lampiran</a>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td>
                                                            <?= $fetch_konsultasi['nm_bidang']; ?>
                                                        </td>
                                                        <td>
                                                            <?php if ($fetch_konsultasi['status_konsultasi'] == "Selesai"): ?>
                                                                <b
                                                                    class="text-success"><?= $fetch_konsultasi['status_konsultasi']; ?></b>
                                                            <?php elseif ($fetch_konsultasi['status_konsultasi'] == "Berkas Tidak Lengkap"): ?>
                                                                <b
                                                                    class="text-danger"><?= $fetch_konsultasi['status_konsultasi']; ?></b>
                                                            <?php else: ?>
                                                                <b><?= $fetch_konsultasi['status_konsultasi']; ?></b>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php }
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>
</div>