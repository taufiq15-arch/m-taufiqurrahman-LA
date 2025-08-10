<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mb-0 mt-1">
                <h4 class="font-weight-bold">Data Masyarakat</h4>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Pages</a></li>
                    <li class="breadcrumb-item">Kelola Pengguna</li>
                    <li class="breadcrumb-item active" aria-current="page">Data Masyarakat</li>
                </ol>
            </nav>
            <div class="col-lg-12 col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Data Masyarakat</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example"
                                        class="table data-table table-striped table-bordered text-center">
                                        <thead>
                                            <tr>
                                                <th style="width: 1%;">No.</th>
                                                <th>Nama</th>
                                                <th>Alamat</th>
                                                <th>Posisi</th>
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
                                            $show_masyarakat = $conn->prepare("SELECT * FROM `masyarakat`, `akun` WHERE masyarakat.id_akun = akun.id_akun ORDER BY masyarakat.id_masyarakat ASC");
                                            $show_masyarakat->execute();
                                            if ($show_masyarakat->rowCount() > 0) {
                                                while ($fetch_masyarakat = $show_masyarakat->fetch(PDO::FETCH_ASSOC)) {
                                                    $no++;
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?= $no; ?>.
                                                        </td>
                                                        <td>
                                                            <img src="../upload-img/<?= $fetch_masyarakat['foto']; ?>"
                                                                class="img-fluid avatar-rounded mb-1" alt="user"
                                                                style="width: 3rem;"><br>
                                                            <b><?= $fetch_masyarakat['nm_depan']; ?>
                                                                <?= $fetch_masyarakat['nm_belakang']; ?></b><br> NIK.
                                                            <?= $fetch_masyarakat['nik']; ?>
                                                        </td>
                                                        <td>
                                                            <?= $fetch_masyarakat['alamat']; ?><br>RT
                                                            <?= $fetch_masyarakat['rt']; ?> RW
                                                            <?= $fetch_masyarakat['rw']; ?>, Kelurahan
                                                            <?= $fetch_masyarakat['kelurahan']; ?>, Kecamatan Ilir Timur II
                                                        </td>
                                                        <td>
                                                            <?= $fetch_masyarakat['posisi']; ?>
                                                        </td>
                                                        <?php
                                                        if ($role == 'Admin') {
                                                            ?>
                                                            <td>
                                                                <button class="btn btn-danger btn-sm btn-delete-masyarakat"
                                                                    id="btnDelete" data-toggle="modal" data-target="#modalDelete"
                                                                    data-id_akun="<?= $fetch_masyarakat['id_akun']; ?>"
                                                                    data-nm_depan="<?= $fetch_masyarakat['nm_depan']; ?>"
                                                                    data-nm_belakang="<?= $fetch_masyarakat['nm_belakang']; ?>">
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
<!-- delete -->
<div id="modalDelete" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="modalDelete" aria-hidden="true">
    <form action="../pages/kelola-pengguna/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Hapus Data Petugas Masyarakat</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin menghapus masyarakat <b class="nm_depan"></b> <b class="nm_belakang"></b>?</p>

                </div>
                <input type="hidden" class="id_akun" id="id_akun" name="id_akun">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger modal-btn" name="delete-masyarakat">Hapus</button>
                </div>
            </div>
        </div>
    </form>
</div>