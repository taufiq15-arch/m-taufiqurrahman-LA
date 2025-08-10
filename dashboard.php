<?php if ($role != "Admin" && $role != "Kepala Camat"): ?>
    <div class="content-page"
        style="background-image: url(../assets/landingpage/img/logo.png);background-position: center;background-repeat: no-repeat;background-size: 35rem;">
    <?php else: ?>
        <div class="content-page">
        <?php endif; ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12 mb-4 mt-1">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h4 class="font-weight-bold">Dashbaord</h4>
                    </div>
                </div>

                <?php if ($role != "Admin" && $role != "Kepala Camat"): ?>
                    <div class="col-lg-12 col-md-12">
                        <div class="row">
                            <?php if ($role == 'Masyarakat'): ?>
                                <div class="col-md-12">
                                    <div class="card shadow">
                                        <div class="card-body">
                                            <h4>Selamat Datang di Dashboard <?= $role; ?></h4>
                                            <h5 class="mb-2">Kecamatan Ilir Timur II Kota Palembang</h5>
                                            <p>Halo, <b><?= $nm_depan; ?>         <?= $nm_belakang; ?></b><br>
                                                Selamat datang di layanan digital Kecamatan Ilir Timur II.
                                                Melalui dashboard ini, Anda dapat mengakses berbagai informasi dan layanan
                                                secara
                                                cepat, mudah, dan transparan.</p>
                                            <p>📌 Menu Utama yang Tersedia:</p>
                                            <div>
                                                <ul>
                                                    <li>Layanan Konsultasi</li>
                                                    <li>Rekap Konsultasi</li>
                                                    <li>Jawaban Konsultasi</li>
                                                    <li>Livechat Bersama Petugas Kecamatan</li>
                                                    <li>Penilaian Layanan Konsultasi</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php
                                $show_petugas = $conn->prepare("SELECT * FROM `petugas`, `akun`, `bidang` WHERE petugas.id_akun = akun.id_akun AND petugas.id_bidang = bidang.id_bidang AND petugas.id_petugas = ? ORDER BY akun.role ASC");
                                $show_petugas->execute([$id_petugas]);
                                if ($show_petugas->rowCount() > 0) {
                                    while ($fetch_petugas = $show_petugas->fetch(PDO::FETCH_ASSOC)) {
                                        ?>
                                        <div class="col-lg-4">
                                            <div class="card card-block p-card shadow">
                                                <div class="profile-box">
                                                    <div class="profile-card rounded">
                                                        <img src="../upload-img/<?= $fetch_petugas['foto_petugas']; ?>" alt="profile-bg"
                                                            class="avatar-100 rounded d-block mx-auto img-fluid mb-3" />
                                                        <h3 class="font-600 text-white text-center mb-0">
                                                            <?= $fetch_petugas['nm_depan']; ?>                 <?= $fetch_petugas['nm_belakang']; ?>
                                                        </h3>
                                                        <p class="text-white text-center mb-5"> <?= $fetch_petugas['nip']; ?></p>
                                                    </div>
                                                    <div class="pro-content rounded">
                                                        <div class="d-flex align-items-center mb-3">
                                                            <div class="p-icon mr-3">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="text-primary" width="20"
                                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0M12 12.75h.008v.008H12v-.008Z" />
                                                                </svg>
                                                            </div>
                                                            <p class="mb-0 eml">
                                                                <?= $fetch_petugas['jabatan']; ?><br><?= $fetch_petugas['pangkat']; ?>
                                                            </p>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-3">
                                                            <div class="p-icon mr-3">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="text-primary" width="20"
                                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z" />
                                                                </svg>
                                                            </div>
                                                            <p class="mb-0"><?= $fetch_petugas['unit_kerja']; ?></p>
                                                        </div>
                                                        <div class="d-flex align-items-center mb-3">
                                                            <div class="p-icon mr-3">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="text-primary" width="20"
                                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                                                </svg>

                                                            </div>
                                                            <p class="mb-0"><?= $fetch_petugas['role']; ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="card card-block shadow">
                                                <div class="card-header d-flex justify-content-between pb-0">
                                                    <div class="header-title">
                                                        <h4 class="card-title mb-0">Selamat Datang di Dashboard <?= $role; ?></h4>
                                                        <h5 class="mb-2">Kecamatan Ilir Timur II Kota Palembang</h5>
                                                    </div>
                                                </div>
                                                <div class="card-body">
                                                    <p>Halo, <b><?= $nm_depan; ?>                 <?= $nm_belakang; ?></b><br>
                                                        Selamat datang di layanan digital Kecamatan Ilir Timur II.
                                                        Melalui dashboard ini, Anda dapat mengakses berbagai informasi dan layanan
                                                        secara
                                                        cepat, mudah, dan transparan.</p>
                                                    <h5 class="mb-2 mt-4">📌 Menu Utama yang Tersedia:</h5>
                                                    <ul class="list-unstyled mb-0">
                                                        <li class="mb-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="text-primary mr-2" width="20"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Layanan Konsultasi
                                                        </li>
                                                        <li class="mb-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="text-primary mr-2" width="20"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Rekap Konsultasi
                                                        </li>
                                                        <li class="mb-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="text-primary mr-2" width="20"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Jawaban Konsultasi
                                                        </li>
                                                        <li class="mb-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="text-primary mr-2" width="20"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Livechat Bersama Petugas Kecamatan
                                                        </li>
                                                        <li class="mb-3">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="text-primary mr-2" width="20"
                                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                            Penilaian Layanan Konsultasi
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    <?php }
                                } ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="col-lg-12 col-md-12">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <p class="mb-2 text-secondary">Total Konsultasi - <?= date('d/m/Y'); ?></p>
                                                <div class="d-flex flex-wrap justify-content-start align-items-center">
                                                    <?php
                                                    $now = date('Y-m-d');
                                                    $show_konsultasi = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ?");
                                                    $show_konsultasi->execute([$now]);
                                                    $total_konsultasi = $show_konsultasi->rowCount();
                                                    ?>
                                                    <h5 class="mb-0 font-weight-bold"><?= $total_konsultasi; ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <p class="mb-2 text-secondary">Total Konsultasi Selesai</p>
                                                <div class="d-flex flex-wrap justify-content-start align-items-center">
                                                    <?php
                                                    $now = date('Y-m-d');
                                                    $show_konsultasi2 = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ? AND konsultasi.status_konsultasi = 'Selesai'");
                                                    $show_konsultasi2->execute([$now]);
                                                    $total_konsultasi2 = $show_konsultasi2->rowCount();
                                                    ?>
                                                    <h5 class="mb-0 font-weight-bold"><?= $total_konsultasi2; ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card shadow">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <p class="mb-2 text-secondary">Total Berkas Konsultasi Tidak Lengkap</p>
                                                <div class="d-flex flex-wrap justify-content-start align-items-center">
                                                    <?php
                                                    $now = date('Y-m-d');
                                                    $show_konsultasi3 = $conn->prepare("SELECT * FROM `konsultasi` WHERE DATE(konsultasi.tgl_konsultasi) = ? AND konsultasi.status_konsultasi = 'Berkas Tidak Lengkap'");
                                                    $show_konsultasi3->execute([$now]);
                                                    $total_konsultasi3 = $show_konsultasi3->rowCount();
                                                    ?>
                                                    <h5 class="mb-0 font-weight-bold"><?= $total_konsultasi3; ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="card shadow">
                                    <div class="card-header d-flex justify-content-between">
                                        <div class="header-title">
                                            <h4 class="card-title">Grafik Total Konsultasi Per Hari</h4>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div id="apex-bar2"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            <!-- Page end  -->
        </div>
    </div>