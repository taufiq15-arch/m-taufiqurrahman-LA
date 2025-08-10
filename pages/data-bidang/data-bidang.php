<div class="content-page">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mb-0 mt-1">
                <h4 class="font-weight-bold">Data Bidang</h4>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="#">Master Data</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Data Bidang</li>
                </ol>
            </nav>
            <div class="col-lg-12 col-md-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card shadow">
                            <div class="card-header d-flex justify-content-between">
                                <div class="header-title">
                                    <h4 class="card-title">Data Bidang Petugas</h4>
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
                                    <table id="example" class="table data-table table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 1%;">No.</th>
                                                <th>Nama Bidang</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 0;
                                            $show_bidang = $conn->prepare("SELECT * FROM `bidang` ORDER BY bidang.id_bidang ASC");
                                            $show_bidang->execute();
                                            if ($show_bidang->rowCount() > 0) {
                                                while ($fetch_bidang = $show_bidang->fetch(PDO::FETCH_ASSOC)) {
                                                    $no++;
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?= $no; ?>.
                                                        </td>
                                                        <td>
                                                            <?= $fetch_bidang['nm_bidang']; ?>
                                                        </td>
                                                        <td>

                                                            <?php
                                                            if ($role == 'Admin') {
                                                                ?>
                                                                <button class="btn btn-warning btn-sm btn-edit-bidang" id="btnEdit"
                                                                    data-toggle="modal" data-target="#modalEdit"
                                                                    data-id_bidang="<?= $fetch_bidang['id_bidang']; ?>"
                                                                    data-nm_bidang="<?= $fetch_bidang['nm_bidang']; ?>">
                                                                    <i class="bi bi-gear"></i></button>
                                                                <button class="btn btn-danger btn-sm btn-delete-bidang"
                                                                    id="btnDelete" data-toggle="modal" data-target="#modalDelete"
                                                                    data-id_bidang="<?= $fetch_bidang['id_bidang']; ?>"
                                                                    data-nm_bidang="<?= $fetch_bidang['nm_bidang']; ?>">
                                                                    <i class="bi bi-trash"></i></button>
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
<!-- Tambah Data -->
<div id="modalAddData" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <form action="../pages/data-bidang/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Data Bidang Petugas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table mb-0" id="dynamic_field">
                            <thead>
                                <tr>
                                    <th>Nama Bidang</th>
                                    <th class="w-1">#</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <input type="text" class="form-control" id="nm_bidang" name="nm_bidang[]"
                                            style="border: solid 1px gray;" placeholder="Masukkan Nama Bidang" autofocus
                                            required>
                                    </td>
                                    <td><button type="button" name="add" id="add" class="btn btn-success btn-sm"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round"
                                                class="icon icon-tabler icons-tabler-outline icon-tabler-plus">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                <path d="M12 5l0 14" />
                                                <path d="M5 12l14 0" />
                                            </svg></button></td>
                                </tr>
                            </tbody>
                        </table>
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
    <form action="../pages/data-bidang/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Data Bidang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row g-2">
                        <div class="col-md-12">
                            <label for="nm_bidang" class="form-label">Nama Bidang</label>
                            <input type="text" class="form-control nm_bidang" id="nm_bidang" name="nm_bidang"
                                style="border: solid 1px gray;" placeholder="Masukkan Nama Bidang" required>
                        </div>
                        <input type="hidden" class="id_bidang" id="id_bidang" name="id_bidang">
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
    <form action="../pages/data-bidang/action.php" method="POST" class="modal-form" enctype="multipart/form-data">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white">Hapus Data Bidang</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Apakah anda yakin menghapus <b class="nm_bidang"></b>?</p>

                </div>
                <input type="hidden" class="id_bidang" id="id_bidang" name="id_bidang">
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger modal-btn" name="delete">Hapus</button>
                </div>
            </div>
        </div>
    </form>
</div>