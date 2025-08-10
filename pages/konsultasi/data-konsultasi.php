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
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 0;

                                            if ($role == "Masyarakat"):
                                                $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND masyarakat.id_masyarakat = ? ORDER BY konsultasi.id_bidang DESC");
                                                $show_konsultasi->execute([$id_masyarakat]);
                                            elseif ($role == "Petugas"):
                                                $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang AND konsultasi.id_bidang = ? ORDER BY konsultasi.id_bidang DESC");
                                                $show_konsultasi->execute([$id_bidang]);
                                            else:
                                                $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi`, `masyarakat`, `akun`, `bidang` WHERE konsultasi.id_masyarakat = masyarakat.id_masyarakat AND masyarakat.id_akun = akun.id_akun AND konsultasi.id_bidang = bidang.id_bidang ORDER BY konsultasi.id_bidang DESC");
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
                                                        <td class="text-nowrap">
                                                            <?php
                                                            $now = date('Y-m-d');
                                                            $now_conv = strtotime($now);
                                                            $konsul = date('Y-m-d', strtotime($fetch_konsultasi['tgl_konsultasi']));
                                                            $date_konsul = strtotime($konsul);

                                                            if ($role == 'Masyarakat'):
                                                                $show_live_chat = $conn->prepare("SELECT * FROM `live_chat` WHERE live_chat.id_konsultasi = ? AND live_chat.id_masyarakat IS NULL ORDER BY live_chat.id_chat DESC");
                                                                $show_live_chat->execute([$id_konsultasi]);
                                                            else:
                                                                $show_live_chat = $conn->prepare("SELECT * FROM `live_chat` WHERE live_chat.id_konsultasi = ? AND live_chat.id_petugas IS NULL ORDER BY live_chat.id_chat DESC");
                                                                $show_live_chat->execute([$id_konsultasi]);
                                                            endif;
                                                            $total_chat = $show_live_chat->rowCount();

                                                            if ($now_conv <= $date_konsul) {
                                                                ?>
                                                                <div style="position: relative; display: inline-block;">
                                                                    <a href="?pages=live-chat&konsultasi=<?= $fetch_konsultasi['id_konsultasi']; ?>"
                                                                        class="btn btn-info btn-sm position-relative">
                                                                        <i class="bi bi-chat-dots"></i>
                                                                    </a>
                                                                    <span class="badge badge-danger"
                                                                        style="position: absolute; top: -10px; right: -5px; font-size: 10px; padding: 3px 6px;">
                                                                        <?= $total_chat; ?>
                                                                    </span>
                                                                </div>
                                                            <?php }
                                                            if ($role == 'Masyarakat' && $fetch_konsultasi['status_konsultasi'] != "Selesai") {
                                                                ?>
                                                                <button class="btn btn-warning btn-sm btn-edit-konsultasi"
                                                                    id="btnEdit" data-toggle="modal" data-target="#modalEdit"
                                                                    data-id_konsultasi="<?= $fetch_konsultasi['id_konsultasi']; ?>"
                                                                    data-isi_konsultasi="<?= $fetch_konsultasi['isi_konsultasi']; ?>"
                                                                    data-lampiran="<?= $fetch_konsultasi['lampiran']; ?>"
                                                                    data-id_bidang="<?= $fetch_konsultasi['id_bidang']; ?>"
                                                                    data-status_konsultasi="<?= $fetch_konsultasi['status_konsultasi']; ?>">
                                                                    <i class="bi bi-gear"></i></button>
                                                                <button class="btn btn-danger btn-sm btn-delete-konsultasi"
                                                                    id="btnDelete" data-toggle="modal" data-target="#modalDelete"
                                                                    data-id_konsultasi="<?= $fetch_konsultasi['id_konsultasi']; ?>"
                                                                    data-isi_konsultasi="<?= $fetch_konsultasi['isi_konsultasi']; ?>"
                                                                    data-lampiran="<?= $fetch_konsultasi['lampiran']; ?>">
                                                                    <i class="bi bi-trash"></i></button>
                                                            <?php } elseif ($role == "Petugas") { ?>
                                                                <button class="btn btn-secondary btn-sm btn-edit-konsultasi"
                                                                    id="btnEdit" data-toggle="modal" data-target="#modalApproval"
                                                                    data-id_konsultasi="<?= $fetch_konsultasi['id_konsultasi']; ?>"
                                                                    data-isi_konsultasi="<?= $fetch_konsultasi['isi_konsultasi']; ?>"
                                                                    data-lampiran="<?= $fetch_konsultasi['lampiran']; ?>"
                                                                    data-id_bidang="<?= $fetch_konsultasi['id_bidang']; ?>"
                                                                    data-status_konsultasi="<?= $fetch_konsultasi['status_konsultasi']; ?>">
                                                                    <i class="bi bi-check-lg"></i></button>
                                                            <?php } ?>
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

<!-- Modal -->
<!-- Edit -->
<div id="modalEdit" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEdit" aria-hidden="true">
    <form action="../pages/konsultasi/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Konsultasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12 mb-2">
                            <label for="isi_konsultasi" class="form-label">Isi Konsultasi</label>
                            <textarea name="isi_konsultasi" id="isi_konsultasi" class="form-control isi_konsultasi"
                                style="border: solid 1px gray;" placeholder="Ketik isi konsultasi disini..."
                                required></textarea>
                        </div>

                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label>Lampiran</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="lampiran" accept=".pdf"
                                        id="inputGroupFile01" style="border: solid 1px gray;">
                                    <label class="custom-file-label" for="inputGroupFile01">Hanya
                                        menerima file format pdf</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label for="id_bidang" class="form-label">Jenis Konsultasi</label>
                                <select id="id_bidang" class="custom-select id_bidang" name="id_bidang"
                                    style="border: solid 1px gray;" required>
                                    <option value="" hidden>-Pilih Jenis Konsultasi-</option>
                                    <?php
                                    $show_bidang = $conn->prepare("SELECT * FROM `bidang` WHERE bidang.nm_bidang <> '-' ORDER BY bidang.id_bidang ASC");
                                    $show_bidang->execute();
                                    if ($show_bidang->rowCount() > 0) {
                                        while ($fetch_bidang = $show_bidang->fetch(PDO::FETCH_ASSOC)) {
                                            ?>
                                            <option value="<?= $fetch_bidang['id_bidang']; ?>">
                                                <?= $fetch_bidang['nm_bidang']; ?>
                                            </option>
                                        <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" class="id_konsultasi" id="id_konsultasi" name="id_konsultasi">
                        <input type="hidden" class="lampiran" id="lampiran" name="old_lampiran">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary modal-btn" name="update">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- delete -->
<div id="modalDelete" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalDelete" aria-hidden="true">
    <form action="../pages/konsultasi/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Hapus Data Konsultasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin menghapus konsultasi <b class="isi_konsultasi"></b>?</p>

                </div>
                <input type="hidden" class="id_konsultasi" id="id_konsultasi" name="id_konsultasi">
                <input type="hidden" class="lampiran" id="lampiran" name="old_lampiran">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger modal-btn" name="delete">Hapus</button>
                </div>
            </div>
        </div>
    </form>
</div>


<!-- Submit Jawaban -->
<div id="modalJawaban" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEdit" aria-hidden="true">
    <form action="../pages/konsultasi/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Input Jawaban Konsultasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12 mb-2">
                            <label for="isi_konsultasi" class="form-label">Isi Konsultasi</label>
                            <textarea name="isi_konsultasi" id="isi_konsultasi" class="form-control isi_konsultasi"
                                style="border: solid 1px gray;" placeholder="Ketik isi konsultasi disini..."
                                readonly></textarea>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="isi_jawaban" class="form-label">Jawaban Konsultasi</label>
                            <textarea name="isi_jawaban" id="isi_jawaban" class="form-control"
                                style="border: solid 1px gray;" placeholder="Ketik jawaban konsultasi disini..."
                                required></textarea>
                        </div>
                    </div>
                    <input type="hidden" class="id_konsultasi" id="id_konsultasi" name="id_konsultasi">
                    <input type="hidden" id="id_petugas" name="id_petugas" value="<?= $id_petugas; ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary modal-btn" name="submit-jawaban">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Edit Jawaban -->
<div id="modalEditJawaban" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEdit"
    aria-hidden="true">
    <form action="../pages/konsultasi/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Jawaban Konsultasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12 mb-2">
                            <label for="isi_konsultasi" class="form-label">Isi Konsultasi</label>
                            <textarea name="isi_konsultasi" id="isi_konsultasi" class="form-control isi_konsultasi"
                                style="border: solid 1px gray;" placeholder="Ketik isi konsultasi disini..."
                                readonly></textarea>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="isi_jawaban" class="form-label">Jawaban Konsultasi</label>
                            <textarea name="isi_jawaban" id="isi_jawaban" class="form-control isi_jawaban"
                                style="border: solid 1px gray;" placeholder="Ketik jawaban konsultasi disini..."
                                required></textarea>
                        </div>
                    </div>
                    <input type="hidden" class="id_jawaban" id="id_jawaban" name="id_jawaban">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary modal-btn" name="update-jawaban">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Approval -->
<div id="modalApproval" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEdit" aria-hidden="true">
    <form action="../pages/konsultasi/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Status Konsultasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label for="status_konsultasi" class="form-label">Status Konsultasi</label>
                                <select id="status_konsultasi" class="custom-select status_konsultasi"
                                    name="status_konsultasi" style="border: solid 1px gray;" required>
                                    <option value="" hidden>-Pilih Status Konsultasi-</option>
                                    <option value="Sedang Diproses" hidden>Sedang Diproses</option>
                                    <option value="Selesai">Selesai</option>
                                    <option value="Berkas Tidak Lengkap">Berkas Tidak Lengkap</option>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" class="id_konsultasi" id="id_konsultasi" name="id_konsultasi">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary modal-btn" name="update-status">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>