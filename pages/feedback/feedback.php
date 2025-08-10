<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mb-0 mt-1">
                <h4 class="font-weight-bold">Feedback Kinerja Petugas</h4>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Feedback Kinerja Petugas</li>
                </ol>
            </nav>

            <?php if ($role == 'Kepala Camat'): ?>
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <div class="header-title">
                                <h4 class="card-title">Grafik Penilaian Layanan Pegawai</h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="apex-bar"></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <div class="col-lg-12 col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Feedback Kinerja Petugas</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="table data-table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 1%;">No.</th>
                                                <th>Tgl Konsultasi</th>
                                                <th>Isi Konsultasi</th>
                                                <th>Jawaban Konsultasi</th>
                                                <th>Lampiran</th>
                                                <th>Jenis Konsultasi</th>
                                                <th>Status Konsultasi</th>
                                                <th>Nilai Pelayanan Konsultasi</th>
                                                <?php if ($role != "Masyarakat"): ?>
                                                    <th>Evaluasi Pelayanan</th>
                                                <?php endif; ?>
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
                                                                <?php }
                                                            } else { ?>
                                                                <b class="text-danger">Belum ada tanggapan dari petugas</b>
                                                            <?php } ?>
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
                                                        <td>
                                                            <?php
                                                            $show_feedback = $conn->prepare("SELECT * FROM `feedback` WHERE feedback.id_konsultasi = ?");
                                                            $show_feedback->execute([$id_konsultasi]);
                                                            if ($show_feedback->rowCount() > 0) {
                                                                while ($fetch_feedback = $show_feedback->fetch(PDO::FETCH_ASSOC)) {
                                                                    ?>
                                                                    <?php if ($fetch_feedback['nilai_layanan'] == "5"): ?>
                                                                        <div class="text-warning mb-1">
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <span> 5</span>
                                                                        </div>
                                                                        <div>
                                                                            <?= $fetch_feedback['komentar']; ?>
                                                                        </div>
                                                                    <?php elseif ($fetch_feedback['nilai_layanan'] == "4"): ?>
                                                                        <div class="text-warning mb-1">
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <span> 4</span>
                                                                        </div>
                                                                        <div>
                                                                            <?= $fetch_feedback['komentar']; ?>
                                                                        </div>
                                                                    <?php elseif ($fetch_feedback['nilai_layanan'] == "3"): ?>
                                                                        <div class="text-warning mb-1">
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <span> 3</span>
                                                                        </div>
                                                                        <div>
                                                                            <?= $fetch_feedback['komentar']; ?>
                                                                        </div>
                                                                    <?php elseif ($fetch_feedback['nilai_layanan'] == "2"): ?>
                                                                        <div class="text-warning mb-1">
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <span> 2</span>
                                                                        </div>
                                                                        <div>
                                                                            <?= $fetch_feedback['komentar']; ?>
                                                                        </div>
                                                                    <?php elseif ($fetch_feedback['nilai_layanan'] == "1"): ?>
                                                                        <div class="text-warning mb-1">
                                                                            <i class="bi bi-star-fill"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <i class="bi bi-star"></i>
                                                                            <span> 1</span>
                                                                        </div>
                                                                        <div>
                                                                            <?= $fetch_feedback['komentar']; ?>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                <?php }
                                                            } else { ?>

                                                                <b class="text-danger text-center">Belum ada penilaian</b><br>
                                                                <?php
                                                                if ($role == 'Masyarakat' && $fetch_konsultasi['status_konsultasi'] == "Selesai") {
                                                                    ?>
                                                                    <button class="btn btn-primary btn-sm btn-edit-konsultasi mt-2"
                                                                        id="btnFeedback" data-toggle="modal"
                                                                        data-target="#modalFeedback"
                                                                        data-id_konsultasi="<?= $fetch_konsultasi['id_konsultasi']; ?>"
                                                                        data-isi_konsultasi="<?= $fetch_konsultasi['isi_konsultasi']; ?>"
                                                                        data-lampiran="<?= $fetch_konsultasi['lampiran']; ?>"
                                                                        data-id_bidang="<?= $fetch_konsultasi['id_bidang']; ?>"
                                                                        data-status_konsultasi="<?= $fetch_konsultasi['status_konsultasi']; ?>">
                                                                        <i class="bi bi-star"></i> Beri Penilaian</button>
                                                                <?php }
                                                            } ?>
                                                        </td>
                                                        <?php if ($role != "Masyarakat"): ?>
                                                            <td>
                                                                <?php
                                                                $show_feedback = $conn->prepare("SELECT * FROM `feedback` WHERE feedback.id_konsultasi = ?");
                                                                $show_feedback->execute([$id_konsultasi]);
                                                                if ($show_feedback->rowCount() > 0) {
                                                                    while ($fetch_feedback = $show_feedback->fetch(PDO::FETCH_ASSOC)) {
                                                                        $id_feedback = $fetch_feedback['id_feedback'];

                                                                        $show_evaluasi = $conn->prepare("SELECT * FROM `evaluasi` WHERE evaluasi.id_feedback = ?");
                                                                        $show_evaluasi->execute([$id_feedback]);
                                                                        if ($show_evaluasi->rowCount() > 0) {
                                                                            while ($fetch_evaluasi = $show_evaluasi->fetch(PDO::FETCH_ASSOC)) {
                                                                                ?>
                                                                                <div>
                                                                                    <?= $fetch_evaluasi['isi_evaluasi']; ?>
                                                                                </div>
                                                                            <?php }
                                                                        } else { ?>
                                                                            <?php
                                                                            if ($role == 'Kepala Camat') {
                                                                                ?>
                                                                                <form action="../pages/feedback/action.php" method="POST"
                                                                                    class="modal-form" enctype="multipart/form-data">
                                                                                    <div class="row g-2">
                                                                                        <input type="hidden" name="id_feedback"
                                                                                            value="<?= $id_feedback; ?>">
                                                                                        <div class="col-md-12 mb-2">
                                                                                            <textarea name="isi_evaluasi" id="isi_evaluasi"
                                                                                                class="form-control" style="border: solid 1px gray;"
                                                                                                placeholder="Ketik disini..."></textarea>
                                                                                        </div>
                                                                                        <div class="col-md-12">
                                                                                            <button type="submit" class="btn btn-primary btn-sm"
                                                                                                name="submit-evaluasi">Submit</button>
                                                                                        </div>
                                                                                    </div>
                                                                                </form>
                                                                            <?php } else { ?>
                                                                                <b class="text-danger text-center">Belum ada evaluasi </b>
                                                                            <?php }
                                                                        }
                                                                    }
                                                                } ?>
                                                            </td>
                                                        <?php endif; ?>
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
<!-- Feedback -->
<div id="modalFeedback" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEdit" aria-hidden="true">
    <form action="../pages/feedback/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Beri Penilaian Konsultasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label for="nilai_layanan" class="form-label">Nilai Layanan Konsultasi</label>
                                <select id="nilai_layanan" class="custom-select" name="nilai_layanan"
                                    style="border: solid 1px gray;" required>
                                    <option value="1">1 (Sangat Buruk)</option>
                                    <option value="2">2 (Buruk)</option>
                                    <option value="3">3 (Cukup)</option>
                                    <option value="4">4 (Baik)</option>
                                    <option value="5">5 (Sangat Baik)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="komentar" class="form-label">Komentar</label>
                            <textarea name="komentar" id="komentar" class="form-control" style="border: solid 1px gray;"
                                placeholder="Ketik komentar anda disini..."></textarea>
                        </div>
                        <input type="hidden" class="id_konsultasi" id="id_konsultasi" name="id_konsultasi">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary modal-btn" name="submit">Simpan</button>
                </div>
            </div>
        </div>
    </form>
</div>