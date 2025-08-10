<?php
if (isset($_GET['konsultasi'])) {
    $konsultasi = $_GET['konsultasi'];
}
?>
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
                                    <h5 class="card-title mb-1">Livechat</h5>
                                    <div>
                                        <?php if ($role == "Masyarakat"): ?>
                                        <img src="../upload-img/<?= $foto; ?>" class="img-fluid avatar-rounded mb-1"
                                            alt="user" style="width: 3rem;">
                                        <?php else: ?>
                                        <img src="../upload-img/<?= $foto_petugas; ?>"
                                            class="img-fluid avatar-rounded mb-1" alt="user" style="width: 3rem;">
                                        <?php endif; ?>
                                        <b><?= $nm_depan; ?>
                                            <?= $nm_belakang; ?></b>
                                    </div>
                                </div>
                                <div class="header-action">
                                    <a href="?pages=data-konsultasi" class="btn btn-outline-danger btn-sm"><i
                                            class="bi bi-arrow-left"></i> Kembali</a>
                                </div>
                            </div>
                            <hr>
                            <div class="card-body pt-4 bg-grey">
                                <?php
                                $show_live_chat = $conn->prepare("SELECT * FROM `live_chat` WHERE live_chat.id_konsultasi = ? ORDER BY live_chat.id_chat ASC");
                                $show_live_chat->execute([$konsultasi]);
                                if ($show_live_chat->rowCount() > 0) {
                                    while ($fetch_live_chat = $show_live_chat->fetch(PDO::FETCH_ASSOC)) {
                                        $petugas = $fetch_live_chat['id_petugas'];
                                        $masyarakat = $fetch_live_chat['id_masyarakat'];
                                        ?>

                                <?php if ($role == "Masyarakat"): ?>
                                <div class="chat-content">
                                    <?php if (empty($petugas) && !empty($masyarakat)): ?>
                                    <div class="chat">
                                        <div class="chat-body">
                                            <div class="chat-message">
                                                <span style="font-size:0.7rem;" class="text-end">
                                                    <?php echo date('d M Y', strtotime($fetch_live_chat['tgl_chat'])); ?>
                                                    /
                                                    <?php echo date('H:i', strtotime($fetch_live_chat['tgl_chat'])); ?></span><br>
                                                <?= $fetch_live_chat['isi_chat']; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php elseif (!empty($petugas) && empty($masyarakat)): ?>
                                    <div class="chat chat-left">
                                        <div class="chat-body">
                                            <div class="chat-message">
                                                <span style="font-size:0.7rem;" class="text-end">
                                                    <?php echo date('d M Y', strtotime($fetch_live_chat['tgl_chat'])); ?>
                                                    /
                                                    <?php echo date('H:i', strtotime($fetch_live_chat['tgl_chat'])); ?></span><br>
                                                <?= $fetch_live_chat['isi_chat']; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php else: ?>
                                <div class="chat-content">
                                    <?php if (empty($masyarakat) && !empty($petugas)): ?>
                                    <div class="chat">
                                        <div class="chat-body">
                                            <div class="chat-message">
                                                <span style="font-size:0.7rem;" class="text-end">
                                                    <?php echo date('d M Y', strtotime($fetch_live_chat['tgl_chat'])); ?>
                                                    /
                                                    <?php echo date('H:i', strtotime($fetch_live_chat['tgl_chat'])); ?></span><br>
                                                <?= $fetch_live_chat['isi_chat']; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php elseif (!empty($masyarakat) && empty($petugas)): ?>
                                    <div class="chat chat-left">
                                        <div class="chat-body">
                                            <div class="chat-message">
                                                <span style="font-size:0.7rem;" class="text-end">
                                                    <?php echo date('d M Y', strtotime($fetch_live_chat['tgl_chat'])); ?>
                                                    /
                                                    <?php echo date('H:i', strtotime($fetch_live_chat['tgl_chat'])); ?></span><br>
                                                <?= $fetch_live_chat['isi_chat']; ?>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                <?php }
                                } ?>
                            </div>
                            <hr>
                            <?php if ($role == "Masyarakat" || $role == "Petugas"): ?>
                            <div class="card-footer">
                                <form action="../pages/konsultasi/action.php" method="POST" class="modal-form"
                                    enctype="multipart/form-data">
                                    <?php if ($role == "Masyarakat"): ?>
                                    <input type="hidden" name="id_masyarakat" value="<?= $id_masyarakat; ?>">
                                    <input type="hidden" name="id_petugas" value="">
                                    <?php else: ?>
                                    <input type="hidden" name="id_petugas" value="<?= $id_petugas; ?>">
                                    <input type="hidden" name="id_masyarakat" value="">
                                    <?php endif; ?>
                                    <input type="hidden" name="id_konsultasi" value="<?= $konsultasi; ?>">
                                    <div class="message-form d-flex flex-direction-column align-items-center">
                                        <div class="d-flex flex-grow-1 mr-3">
                                            <input type="text" class="form-control" placeholder="Ketik disini ..."
                                                name="isi_chat" style="border: solid 1px gray;" autofocus required />
                                        </div>
                                        <button type="submit" class="btn btn-primary" name="kirim-pesan"><i
                                                class="bi bi-send"></i></button>
                                    </div>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>
</div>