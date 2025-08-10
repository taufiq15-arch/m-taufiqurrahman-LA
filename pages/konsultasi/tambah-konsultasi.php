<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mb-0 mt-1">
                <h4 class="font-weight-bold">Konsultasi Masyarakat</h4>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Konsultasi Masyarakat</li>
                </ol>
            </nav>
            <div class="col-lg-12 col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Form Konsultasi Masyarakat</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="../pages/konsultasi/action.php" method="POST" class="modal-form"
                                    enctype="multipart/form-data">
                                    <div class="row g-2">
                                        <div class="col-md-10 mb-2">
                                            <label for="nama" class="form-label">Nama</label>
                                            <input type="text" class="form-control" id="nama" name="nama"
                                                style="border: solid 1px gray;"
                                                value="<?= $nm_depan; ?> <?= $nm_belakang; ?>" readonly>
                                        </div>
                                        <div class="col-md-2 mb-2">
                                            <label for="posisi" class="form-label">Posisi</label>
                                            <input type="text" class="form-control" id="posisi" name="posisi"
                                                style="border: solid 1px gray;" value="<?= $posisi; ?>" readonly>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <label for="alamat" class="form-label">Alamat</label>
                                            <textarea name="alamat" id="alamat" class="form-control"
                                                style="border: solid 1px gray;"
                                                readonly><?= $alamat; ?>, RT <?= $rt; ?>, RW <?= $rw; ?>, Kelurahan <?= $kelurahan; ?></textarea>
                                        </div>

                                        <div class="col-md-12 mb-2">
                                            <label for="isi_konsultasi" class="form-label">Isi Konsultasi</label>
                                            <textarea name="isi_konsultasi" id="isi_konsultasi" class="form-control"
                                                style="border: solid 1px gray;"
                                                placeholder="Ketik isi konsultasi disini..." required></textarea>
                                        </div>

                                        <div class="col-md-12 mb-2">
                                            <div class="form-group">
                                                <label>Lampiran <span class="text-danger">*</span><span
                                                        class="text-secondary" style="font-size: 0.9rem;">(Max. ukuran
                                                        file 2MB &
                                                        hanya menerima
                                                        pdf)</span></label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="lampiran"
                                                        accept=".pdf" id="inputGroupFile01"
                                                        style="border: solid 1px gray;">
                                                    <label class="custom-file-label" for="inputGroupFile01">Hanya
                                                        menerima file format pdf</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12 mb-2">
                                            <div class="form-group">
                                                <label for="id_bidang" class="form-label">Jenis Konsultasi</label>
                                                <select id="id_bidang" class="custom-select" name="id_bidang"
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

                                        <input type="hidden" name="id_masyarakat" id="id_masyarakat"
                                            value="<?= $id_masyarakat; ?>">
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary btn-sm"
                                                name="submit">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>
</div>