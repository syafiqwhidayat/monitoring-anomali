<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<?php
$role = session('aktif_role') ?? (auth()->loggedIn() ? (auth()->user()->getGroups()[0] ?? '') : '');
$namaKegiatan = session('nama_kegiatan') ?? '';
$isAdminLike = in_array($role, ['superadmin', 'admin', 'operator'], true);
$primaryUrl = $isAdminLike ? base_url('/monitoring') : base_url('/anomali');
$primaryLabel = $isAdminLike ? 'Buka Monitoring' : 'Konfirmasi Anomali';
?>
<!-- Hero Section -->
<div class="py-5 bg-primary-lt border-bottom">
    <div class="container-xl">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 text-center text-lg-start">
                <?php if ($namaKegiatan): ?>
                    <div class="mb-3">
                        <span class="badge bg-blue-lt text-blue px-3 py-2" style="font-size:.8rem;">
                            Kegiatan aktif: <?= esc($namaKegiatan); ?>
                        </span>
                    </div>
                <?php endif; ?>
                <h1 class="display-5 fw-bold mb-3">Monitoring Kualitas Data <br><span class="text-primary">Terintegrasi.</span></h1>
                <p class="lead text-secondary mb-4">
                    <strong>SIDIK ANOMALI</strong> adalah sistem untuk mengidentifikasi, mengonfirmasi, dan memastikan kualitas data BPS tetap terjaga.
                </p>
                <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-2">
                    <a href="<?= $primaryUrl; ?>" class="btn btn-primary btn-lg px-4 rounded-pill">
                        <?= esc($primaryLabel); ?>
                    </a>
                    <a href="<?= base_url('/anomali'); ?>" class="btn btn-white btn-lg px-4 rounded-pill">Daftar Anomali</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <img src="<?= base_url('img/logo.png') ?>" alt="Sidik Anomali" style="max-width: 280px; width: 100%;">
            </div>
        </div>
    </div>
</div>

<!-- Statistik Section -->
<div class="py-5">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-md-4">
                <div class="card card-sm shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <span class="bg-blue text-white avatar avatar-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                </svg>
                            </span>
                            <div class="ms-3">
                                <div class="h2 fw-bold mb-0"><?= number_format((float) ($total_petugas ?? 0), 0, ',', '.') ?></div>
                                <div class="text-secondary">Petugas Terdaftar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-sm shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <span class="bg-green text-white avatar avatar-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M9 11l3 3l8 -8" />
                                    <path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9" />
                                </svg>
                            </span>
                            <div class="ms-3">
                                <div class="h2 fw-bold mb-0"><?= number_format((float) ($total_kegiatan ?? 0), 0, ',', '.') ?></div>
                                <div class="text-secondary">Kegiatan Terdaftar</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-sm shadow-sm border-red-lt">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <span class="bg-red text-white avatar avatar-lg">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 9v4" />
                                    <path d="M12 17h.01" />
                                    <path d="M19.033 19h-14.066a1.967 1.967 0 0 1 -1.7 -2.95l7.033 -12a1.967 1.967 0 0 1 3.4 0l7.033 12a1.967 1.967 0 0 1 -1.7 2.95z" />
                                </svg>
                            </span>
                            <div class="ms-3">
                                <div class="h2 fw-bold mb-0"><?= number_format((float) ($total_anomali ?? 0), 0, ',', '.') ?></div>
                                <div class="text-secondary">Anomali Terdeteksi</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Akses Cepat -->
<div class="pb-5">
    <div class="container-xl">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="h3 mb-1">Akses Cepat</h2>
                <div class="text-secondary">Menu utama sesuai kebutuhan kerja Anda.</div>
            </div>
        </div>
        <div class="row row-cards">
            <div class="col-sm-6 col-lg-4">
                <a class="card card-link shadow-sm h-100" href="<?= base_url('/anomali'); ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar bg-azure-lt text-azure me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" /><path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" /><path d="M9 14l2 2l4 -4" /></svg>
                            </span>
                            <div class="fw-bold">Konfirmasi Anomali</div>
                        </div>
                        <div class="text-secondary small">Lihat dan konfirmasi anomali pada kegiatan aktif.</div>
                    </div>
                </a>
            </div>

            <?php if ($isAdminLike): ?>
            <div class="col-sm-6 col-lg-4">
                <a class="card card-link shadow-sm h-100" href="<?= base_url('/monitoring'); ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar bg-green-lt text-green me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M9 8m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /><path d="M15 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z" /></svg>
                            </span>
                            <div class="fw-bold">Monitoring</div>
                        </div>
                        <div class="text-secondary small">Pantau progres konfirmasi, capaian, dan anomali prioritas.</div>
                    </div>
                </a>
            </div>
            <?php endif; ?>

            <div class="col-sm-6 col-lg-4">
                <a class="card card-link shadow-sm h-100" href="<?= base_url('/pengolahan'); ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar bg-orange-lt text-orange me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M17 21h-10a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z" /><path d="M9 17h6" /><path d="M9 13h6" /></svg>
                            </span>
                            <div class="fw-bold">Pengolahan</div>
                        </div>
                        <div class="text-secondary small">Input dan pantau progres pengolahan dokumen.</div>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-lg-4">
                <a class="card card-link shadow-sm h-100" href="<?= base_url('/catatan-perbaikan'); ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar bg-yellow-lt text-yellow me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 3m0 2a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2v14a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2z" /><path d="M9 7l6 0" /><path d="M9 11l6 0" /><path d="M9 15l4 0" /></svg>
                            </span>
                            <div class="fw-bold">Catatan Perbaikan</div>
                        </div>
                        <div class="text-secondary small">Catat, tindak lanjuti, dan lihat status perbaikan.</div>
                    </div>
                </a>
            </div>

            <?php if ($isAdminLike): ?>
            <div class="col-sm-6 col-lg-4">
                <a class="card card-link shadow-sm h-100" href="<?= base_url('/identifikasi/anades'); ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar bg-purple-lt text-purple me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M20 11a8.1 8.1 0 0 0 -6.986 -6.918a8.095 8.095 0 0 0 -8.019 3.918" /><path d="M4 13a8.1 8.1 0 0 0 15 3" /><path d="M19 16m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M5 8m-1 0a1 1 0 1 0 2 0a1 1 0 1 0 -2 0" /><path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" /></svg>
                            </span>
                            <div class="fw-bold">Identifikasi</div>
                        </div>
                        <div class="text-secondary small">Analisis deskriptif dan kategorikal untuk cek konsistensi data.</div>
                    </div>
                </a>
            </div>
            <?php endif; ?>

            <div class="col-sm-6 col-lg-4">
                <a class="card card-link shadow-sm h-100" href="<?= base_url('/broadcast'); ?>">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-2">
                            <span class="avatar bg-cyan-lt text-cyan me-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 20v-6h4v6" /><path d="M10 10v-6h4v6" /><path d="M3 10h18" /><path d="M4 10l2 10" /><path d="M18 20l2 -10" /></svg>
                            </span>
                            <div class="fw-bold">Broadcast</div>
                        </div>
                        <div class="text-secondary small">Lihat pengumuman dan informasi terbaru untuk petugas.</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<div id="tentang" class="py-5 bg-white">
    <div class="container-xl">
        <div class="section-header text-center mb-5">
            <h2 class="section-title">Kenapa Menggunakan SIDIK?</h2>
            <p class="section-subtitle text-secondary">Tiga pilar utama dalam menjaga akurasi data lapangan.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="mb-3 text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler-device-computer-camera" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                        <path d="M12 10m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0" />
                        <path d="M8 16l-2.091 3.486a1 1 0 0 0 .857 1.514h10.468a1 1 0 0 0 .857 -1.514l-2.091 -3.486" />
                    </svg>
                </div>
                <h3>Deteksi Cerdas</h3>
                <p class="text-secondary">Mengenali kesalahan input, duplikasi petugas, hingga ketidaksesuaian kode wilayah secara instan saat upload.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3 text-green">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler-users-group" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M10 13a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                        <path d="M8 21v-1a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v1" />
                        <path d="M15 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                        <path d="M17 10h2a2 2 0 0 1 2 2v1" />
                        <path d="M5 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                        <path d="M3 13v-1a2 2 0 0 1 2 -2h2" />
                    </svg>
                </div>
                <h3>Kolaborasi Tim</h3>
                <p class="text-secondary">Hubungkan PPL dan PML dalam satu wadah diskusi untuk menyelesaikan temuan anomali di lapangan.</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3 text-red">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler-report-analytics" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                        <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                        <path d="M9 17v-5" />
                        <path d="M12 17v-1" />
                        <path d="M15 17v-3" />
                    </svg>
                </div>
                <h3>Log Transparan</h3>
                <p class="text-secondary">Setiap perubahan dan error terdokumentasi dengan rapi untuk keperluan audit kualitas data.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
