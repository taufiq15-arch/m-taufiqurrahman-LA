<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mb-0 mt-1">
                <h4 class="font-weight-bold">Data Petugas</h4>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item">Kelola Pengguna</li>
                    <li class="breadcrumb-item active" aria-current="page">Data Petugas</li>
                </ol>
            </nav>
            <div class="col-lg-12 col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Data Petugas</h4>
                                </div>
                                <div class="header-action">
                                    <?php
                                    if ($role == 'Admin') {
                                        ?>
                                        <button class="btn btn-primary btn-sm" data-toggle="modal"
                                            data-target="#modalAddData">Tambah
                                            Data</button>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example"
                                        class="table data-table table-striped table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th style="width: 1%;">No.</th>
                                                <th>Nama Petugas</th>
                                                <th>Jabatan</th>
                                                <th>Pangkat</th>
                                                <th>Unit Kerja</th>
                                                <th>Bidang</th>
                                                <?php
                                                if ($role == 'Admin') {
                                                    ?>
                                                    <th>Action</th>
                                                <?php } ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 0;
                                            $show_petugas = $conn->prepare("SELECT * FROM `petugas`, `akun`, `bidang` WHERE petugas.id_akun = akun.id_akun AND petugas.id_bidang = bidang.id_bidang ORDER BY akun.role ASC");
                                            $show_petugas->execute();
                                            if ($show_petugas->rowCount() > 0) {
                                                while ($fetch_petugas = $show_petugas->fetch(PDO::FETCH_ASSOC)) {
                                                    $no++;
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?= $no; ?>.
                                                        </td>
                                                        <td>
                                                            <img src="../upload-img/<?= $fetch_petugas['foto_petugas']; ?>"
                                                                class="img-fluid avatar-rounded mb-1" alt="user"
                                                                style="width: 3rem;"><br>
                                                            <b><?= $fetch_petugas['nm_depan']; ?>
                                                                <?= $fetch_petugas['nm_belakang']; ?></b><br><span>NIP.
                                                                <?= $fetch_petugas['nip']; ?></span>
                                                        </td>
                                                        <td>
                                                            <?= $fetch_petugas['jabatan']; ?>
                                                        </td>
                                                        <td>
                                                            <?= $fetch_petugas['pangkat']; ?>
                                                        </td>
                                                        <td>
                                                            <?= $fetch_petugas['unit_kerja']; ?>
                                                        </td>
                                                        <td>
                                                            <?= $fetch_petugas['nm_bidang']; ?>
                                                        </td>
                                                        <?php
                                                        if ($role == 'Admin') {
                                                            ?>
                                                            <td>

                                                                <button class="btn btn-warning btn-sm btn-edit-petugas" id="btnEdit"
                                                                    data-toggle="modal" data-target="#modalEdit"
                                                                    data-id_petugas="<?= $fetch_petugas['id_petugas']; ?>"
                                                                    data-id_akun="<?= $fetch_petugas['id_akun']; ?>"
                                                                    data-nm_depan="<?= $fetch_petugas['nm_depan']; ?>"
                                                                    data-nm_belakang="<?= $fetch_petugas['nm_belakang']; ?>"
                                                                    data-nik="<?= $fetch_petugas['nik']; ?>"
                                                                    data-role="<?= $fetch_petugas['role']; ?>"
                                                                    data-nip="<?= $fetch_petugas['nip']; ?>"
                                                                    data-jabatan="<?= $fetch_petugas['jabatan']; ?>"
                                                                    data-pangkat="<?= $fetch_petugas['pangkat']; ?>"
                                                                    data-unit_kerja="<?= $fetch_petugas['unit_kerja']; ?>"
                                                                    data-id_bidang="<?= $fetch_petugas['id_bidang']; ?>"
                                                                    data-foto_petugas="<?= $fetch_petugas['foto_petugas']; ?>">
                                                                    <i class="bi bi-gear"></i></button>
                                                                <button class="btn btn-danger btn-sm btn-delete-petugas"
                                                                    id="btnDelete" data-toggle="modal" data-target="#modalDelete"
                                                                    data-id_akun="<?= $fetch_petugas['id_akun']; ?>"
                                                                    data-nm_depan="<?= $fetch_petugas['nm_depan']; ?>"
                                                                    data-nm_belakang="<?= $fetch_petugas['nm_belakang']; ?>">
                                                                    <i class="bi bi-trash"></i></button>
                                                            </td>
                                                        <?php } ?>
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
<!-- Tambah Data -->
<div id="modalAddData" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <form action="../pages/kelola-pengguna/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Petugas Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12 mb-3">
                            <h5>Data Akun Petugas</h5>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="nik" class="form-label">NIK Petugas</label>
                            <input type="text" class="form-control" id="nik" name="nik" style="border: solid 1px gray;"
                                placeholder="Masukkan NIK Petugas" pattern="[0-9]{16}"
                                title="Masukkan 16 digit NIK petugas" autocomplete="off" minlength="16" maxlength="16"
                                required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="nm_depan" class="form-label">Nama Depan</label>
                            <input type="text" class="form-control" id="nm_depan" name="nm_depan"
                                style="border: solid 1px gray;" placeholder="Masukkan Nama Depan" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="nm_belakang" class="form-label">Nama Belakang</label>
                            <input type="text" class="form-control" id="nm_belakang" name="nm_belakang"
                                style="border: solid 1px gray;" placeholder="Masukkan Nama Belakang">
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label for="role" class="form-label">Role</label>
                                <select id="role" class="custom-select" name="role" style="border: solid 1px gray;"
                                    required>
                                    <option value="" hidden>-Pilih Role-</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Petugas">Petugas</option>
                                    <option value="Kepala Camat">Kepala Camat</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-12 mb-3">
                            <h5>Data Petugas</h5>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="nip" class="form-label">NIP Petugas</label>
                            <input type="text" class="form-control" id="nip" name="nip" style="border: solid 1px gray;"
                                placeholder="Masukkan NIP Petugas" autocomplete="off" maxlength="20" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan"
                                style="border: solid 1px gray;" placeholder="Masukkan Jabatan" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="pangkat" class="form-label">Pangkat</label>
                            <input type="text" class="form-control" id="pangkat" name="pangkat"
                                style="border: solid 1px gray;" placeholder="Masukkan Pangkat">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="unit_kerja" class="form-label">Unit Kerja</label>
                            <input type="text" class="form-control" id="unit_kerja" name="unit_kerja"
                                style="border: solid 1px gray;" placeholder="Masukkan Unit Kerja">
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Foto Petugas</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="foto_petugas" accept="image/*"
                                        id="inputGroupFile01" style="border: solid 1px gray;">
                                    <label class="custom-file-label" for="inputGroupFile01">Choose
                                        file</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label for="id_bidang" class="form-label">Bidang Petugas</label>
                                <select id="id_bidang" class="custom-select" name="id_bidang"
                                    style="border: solid 1px gray;" required>
                                    <option value="" hidden>-Pilih Bidang-</option>
                                    <?php
                                    $show_bidang = $conn->prepare("SELECT * FROM `bidang` ORDER BY bidang.id_bidang ASC");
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
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary modal-btn" name="submit">Submit</button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Edit -->
<div id="modalEdit" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalEdit" aria-hidden="true">
    <form action="../pages/kelola-pengguna/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Petugas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12 mb-3">
                            <h5>Data Akun Petugas</h5>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="nik" class="form-label">NIK Petugas</label>
                            <input type="text" class="form-control nik" id="nik" name="nik"
                                style="border: solid 1px gray;" placeholder="Masukkan NIK Petugas" pattern="[0-9]{16}"
                                title="Masukkan 16 digit NIK petugas" autocomplete="off" minlength="16" maxlength="16"
                                required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="nm_depan" class="form-label">Nama Depan</label>
                            <input type="text" class="form-control nm_depan" id="nm_depan" name="nm_depan"
                                style="border: solid 1px gray;" placeholder="Masukkan Nama Depan" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="nm_belakang" class="form-label">Nama Belakang</label>
                            <input type="text" class="form-control nm_belakang" id="nm_belakang" name="nm_belakang"
                                style="border: solid 1px gray;" placeholder="Masukkan Nama Belakang">
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label for="role" class="form-label">Role</label>
                                <select id="role" class="custom-select role" name="role" style="border: solid 1px gray;"
                                    required>
                                    <option value="" hidden>-Pilih Role-</option>
                                    <option value="Admin">Admin</option>
                                    <option value="Petugas">Petugas</option>
                                    <option value="Kepala Camat">Kepala Camat</option>
                                </select>
                            </div>
                        </div>
                        <hr>
                        <div class="col-md-12 mb-3">
                            <h5>Data Petugas</h5>
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="nip" class="form-label">NIP Petugas</label>
                            <input type="text" class="form-control nip" id="nip" name="nip"
                                style="border: solid 1px gray;" placeholder="Masukkan NIP Petugas" autocomplete="off"
                                maxlength="20" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" class="form-control jabatan" id="jabatan" name="jabatan"
                                style="border: solid 1px gray;" placeholder="Masukkan Jabatan" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="pangkat" class="form-label">Pangkat</label>
                            <input type="text" class="form-control pangkat" id="pangkat" name="pangkat"
                                style="border: solid 1px gray;" placeholder="Masukkan Pangkat">
                        </div>
                        <div class="col-md-12 mb-2">
                            <label for="unit_kerja" class="form-label">Unit Kerja</label>
                            <input type="text" class="form-control unit_kerja" id="unit_kerja" name="unit_kerja"
                                style="border: solid 1px gray;" placeholder="Masukkan Unit Kerja">
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Foto Petugas</label>
                                <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="foto_petugas" accept="image/*"
                                        id="inputGroupFile01" style="border: solid 1px gray;">
                                    <label class="custom-file-label" for="inputGroupFile01">Choose
                                        file</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 mb-2">
                            <div class="form-group">
                                <label for="id_bidang" class="form-label">Bidang Petugas</label>
                                <select id="id_bidang" class="custom-select id_bidang" name="id_bidang"
                                    style="border: solid 1px gray;" required>
                                    <option value="" hidden>-Pilih Bidang-</option>
                                    <?php
                                    $show_bidang = $conn->prepare("SELECT * FROM `bidang` ORDER BY bidang.id_bidang ASC");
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
                    </div>

                    <input type="hidden" class="id_akun" id="id_akun" name="id_akun">
                    <input type="hidden" class="id_petugas" id="id_petugas" name="id_petugas">
                    <input type="hidden" class="foto_petugas" id="old_foto" name="old_foto">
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
    <form action="../pages/kelola-pengguna/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Hapus Data Petugas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin menghapus petugas <b class="nm_depan"></b> <b class="nm_belakang"></b>?</p>

                </div>
                <input type="hidden" class="id_akun" id="id_akun" name="id_akun">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger modal-btn" name="delete">Hapus</button>
                </div>
            </div>
        </div>
    </form>
</div>