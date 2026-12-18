<aside class="navbar navbar-vertical navbar-expand-lg" id="sidebar-main">
    <div class="container-fluid">
        <div class="navbar-brand navbar-brand-autodark">
            <a href="<?= base_url() ?>">
                <img src="<?= base_url('img/logo.png') ?>"
                    width="110"
                    height="48"
                    alt="Sidik Anomali"
                    class="navbar-brand-image">
            </a>
        </div>

        <div class="collapse navbar-collapse" id="sidebar-menu">
            <ul class="navbar-nav pt-lg-3">

                <!-- Home -->
                <li class="nav-item <?= url_is('/') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/') ?>">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-home">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M5 12l-2 0l9 -9l9 9l-2 0" />
                                <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7" />
                                <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Home</span>
                    </a>
                </li>

                <!-- Monitoring -->
                <li class="nav-item dropdown <?= url_is('peta*') || url_is('se/monitoring*') || url_is('monitoring*') || url_is('monitoring-sel*') || url_is('monitoring-petugas*') || url_is('pengolahan/monitoring') ? 'active' : '' ?>">
                    <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-device-desktop-analytics">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M3 5a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1l0 -10" />
                                <path d="M7 20h10" />
                                <path d="M9 16v4" />
                                <path d="M15 16v4" />
                                <path d="M9 12v-4" />
                                <path d="M12 12v-1" />
                                <path d="M15 12v-2" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Monitoring</span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-column">
                            <?php if (session('aktif_role') !== 'mitra'): ?>
                                <a class="dropdown-item" href="<?= base_url('/peta') ?>">Cakupan Titik Bangunan</a>
                                <a class="dropdown-item" href="<?= base_url('/se/monitoring') ?>">Monitoring Keseluruhan</a>
                            <?php endif; ?>
                            <a class="dropdown-item" href="<?= base_url('/pengolahan/monitoring') ?>">Monitoring Pengolahan</a>
                        </div>
                        <?php if (session('aktif_role') !== 'mitra'): ?>
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="<?= base_url('/monitoring') ?>">Monitoring Anomali All</a>
                                <a class="dropdown-item" href="<?= base_url('/monitoring-sel') ?>">Monitoring Anomali Tertentu</a>
                                <a class="dropdown-item" href="<?= base_url('/monitoring-petugas') ?>">Evaluasi Petugas</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </li>

                <!-- Broadcast -->
                <li class="nav-item <?= url_is('broadcast*') ? 'active' : '' ?>">
                    <a class="nav-link" href="<?= base_url('/broadcast') ?>">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-flag-share">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M13.13 14.833a5.002 5.002 0 0 1 -1.13 -.833a5 5 0 0 0 -7 0v-9a5 5 0 0 1 7 0a5 5 0 0 0 7 0v8" />
                                <path d="M5 21v-7" />
                                <path d="M16 22l5 -5" />
                                <path d="M21 21.5v-4.5h-4.5" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Broadcast</span>
                    </a>
                </li>

                <?php if (session('aktif_role') !== 'mitra'): ?>
                    <!-- Identifikasi -->
                    <li class="nav-item dropdown <?= url_is('identifikasi*') ? 'active' : '' ?>">
                        <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-zoom-question">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" />
                                    <path d="M21 21l-6 -6" />
                                    <path d="M10 13l0 .01" />
                                    <path d="M10 10a1.5 1.5 0 1 0 -1.14 -2.474" />
                                </svg>
                            </span>
                            <span class="nav-link-title">Identifikasi</span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="<?= base_url('identifikasi/anades') ?>">Analisis Deskriptif</a>
                                <a class="dropdown-item" href="<?= base_url('identifikasi/kategorik') ?>">Analisis Kategorik</a>
                            </div>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Lapangan -->
                <li class="nav-item dropdown <?= url_is('catatan-perbaikan*') || url_is('titik-bangunan*') ? 'active' : '' ?>">
                    <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clipboard-list">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 5h-2a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-12a2 2 0 0 0 -2 -2h-2" />
                                <path d="M9 3m0 2a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v0a2 2 0 0 1 -2 2h-2a2 2 0 0 1 -2 -2z" />
                                <path d="M9 12l.01 0" />
                                <path d="M13 12l2 0" />
                                <path d="M9 16l.01 0" />
                                <path d="M13 16l2 0" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Lapangan</span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item" href="<?= base_url('/catatan-perbaikan') ?>">Catatan Perbaikan</a>
                            <a class="dropdown-item" href="<?= base_url('/titik-bangunan') ?>">Titik Bangunan</a>
                        </div>
                    </div>
                </li>

                <!-- Pengolahan -->
                <li class="nav-item dropdown <?= (url_is('pengolahan') || url_is('pengolahan/manajemen')) ? 'active' : '' ?>">
                    <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-adjustments-horizontal">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M14 6m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M4 6l8 0" />
                                <path d="M16 6l4 0" />
                                <path d="M8 12m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M4 12l2 0" />
                                <path d="M10 12l10 0" />
                                <path d="M17 18m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0" />
                                <path d="M4 18l11 0" />
                                <path d="M19 18l1 0" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Pengolahan</span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item" href="<?= base_url('/pengolahan') ?>">Input Progres Pengolahan</a>
                            <?php if (in_array(session('aktif_role'), ['superadmin', 'admin'], true)): ?>
                                <a class="dropdown-item" href="<?= base_url('/pengolahan/manajemen') ?>">Manajemen Pengolahan</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </li>

                <!-- Anomali -->
                <li class="nav-item dropdown <?= url_is('anomali*') ? 'active' : '' ?>">
                    <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-bug">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 9v-1a3 3 0 0 1 6 0v1" />
                                <path d="M8 9h8a6 6 0 0 1 1 3v3a5 5 0 0 1 -10 0v-3a6 6 0 0 1 1 -3" />
                                <path d="M3 13l4 0" />
                                <path d="M17 13l4 0" />
                                <path d="M12 20l0 -6" />
                                <path d="M4 19l3.35 -2" />
                                <path d="M20 19l-3.35 -2" />
                                <path d="M4 7l3.75 2.4" />
                                <path d="M20 7l-3.75 2.4" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Anomali</span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item" href="<?= base_url('/anomali') ?>">Konfirmasi Anomali</a>
                            <a class="dropdown-item" href="<?= base_url('/anomali/desktop') ?>">Konfirmasi Anomali Desktop</a>
                            <a class="dropdown-item" href="<?= base_url('/anomali/listEdit') ?>">Edit Konfirmasi Anomali</a>
                            <?php if (session('aktif_role') !== 'mitra'): ?>
                                <a class="dropdown-item" href="<?= base_url('/anomali/konfirmasiBulk') ?>">Konfirmasi Bulk Anomali</a>
                            <?php endif; ?>
                            <a class="dropdown-item" href="<?= base_url('/anomali/konfir-fasih') ?>">Konfirmasi Fasih</a>
                            <a class="dropdown-item" href="<?= base_url('/anomali/pesan-list') ?>">Pesan Anomali</a>
                        </div>
                        <?php if (session('aktif_role') !== 'mitra'): ?>
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="<?= base_url('/anomali/rekap-anomali') ?>">Rekap By Assigment</a>
                                <a class="dropdown-item" href="<?= base_url('/anomali/log') ?>">Log Upload Konfirmasi</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </li>

                <!-- Assigment -->
                <li class="nav-item dropdown <?= url_is('assigment*') ? 'active' : '' ?>">
                    <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-users">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Assigment</span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item" href="<?= base_url('/assigment') ?>">Assigment (KRT)</a>
                            <a class="dropdown-item" href="<?= base_url('/assigment?status=unmatch') ?>">Matching Assigment</a>
                        </div>
                    </div>
                </li>

                <?php if (session('aktif_role') !== 'mitra'): ?>
                    <!-- Manajemen Anomali -->
                    <li class="nav-item dropdown <?= url_is('manajemen-anomali*') ? 'active' : '' ?>">
                        <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5" />
                                    <path d="M12 12l8 -4.5" />
                                    <path d="M12 12l0 9" />
                                    <path d="M12 12l-8 -4.5" />
                                    <path d="M16 5.25l-8 4.5" />
                                </svg>
                            </span>
                            <span class="nav-link-title">Manajemen Anomali</span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="<?= base_url('/manajemen-anomali/list') ?>">Manajemen Anomali</a>
                                <?php if (in_array(session('aktif_role'), ['superadmin', 'admin'], true)): ?>
                                    <a class="dropdown-item" href="<?= base_url('/manajemen-anomali/log') ?>">Log Upload Anomali</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endif; ?>

                <?php $isAdmin = in_array(session('aktif_role'), ['superadmin', 'admin'], true); ?>
                <?php if ($isAdmin || session('aktif_role') === 'operator'): ?>
                    <!-- Manajemen Akun -->
                    <li class="nav-item dropdown <?= url_is('user*') || url_is('wilayah*') ? 'active' : '' ?>">
                        <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-user">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0" />
                                    <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                </svg>
                            </span>
                            <span class="nav-link-title">Manajemen Akun</span>
                        </a>
                        <div class="dropdown-menu">
                            <?php if ($isAdmin): ?>
                                <div class="dropdown-menu-column">
                                    <a class="dropdown-item" href="<?= base_url('/user/organik') ?>">Manajemen User Organik</a>
                                    <a class="dropdown-item" href="<?= base_url('/user/mitra') ?>">Manajemen User Mitra</a>
                                </div>
                            <?php endif; ?>
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="<?= base_url('/wilayah') ?>">Manajemen Wilayah Tugas</a>
                                <a class="dropdown-item" href="<?= base_url('/wilayah/logs') ?>">Log Upload Wilayah Tugas</a>
                            </div>
                        </div>
                    </li>
                <?php endif; ?>

                <?php
                $_user = auth()->user();
                $_canManageKegiatan = session('aktif_role') === 'superadmin'
                    || (session('aktif_role') === 'admin' && $_user && (string) $_user->wilayah_kerja === '1300');
                ?>
                <?php if ($_canManageKegiatan): ?>
                    <!-- Manajemen Kegiatan -->
                    <li class="nav-item dropdown <?= url_is('manajemen-kegiatan*') ? 'active' : '' ?>">
                        <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-icons">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M3 6.5a3.5 3.5 0 1 0 7 0a3.5 3.5 0 1 0 -7 0" />
                                    <path d="M2.5 21h8l-4 -7l-4 7" />
                                    <path d="M14 3l7 7" />
                                    <path d="M14 10l7 -7" />
                                    <path d="M14 14h7v7h-7l0 -7" />
                                </svg>
                            </span>
                            <span class="nav-link-title">Manajemen Kegiatan</span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-menu-column">
                                <a class="dropdown-item" href="<?= base_url('/manajemen-kegiatan') ?>">Daftar / Kelola Kegiatan</a>
                            </div>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if (session('aktif_role') !== 'mitra'): ?>
                    <!-- Generate SQL -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-type-sql">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path d="M14 3v4a1 1 0 0 0 1 1h4" />
                                    <path d="M5 20.25c0 .414 .336 .75 .75 .75h1.25a1 1 0 0 0 1 -1v-1a1 1 0 0 0 -1 -1h-1a1 1 0 0 1 -1 -1v-1a1 1 0 0 1 1 -1h1.25a.75 .75 0 0 1 .75 .75" />
                                    <path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" />
                                    <path d="M18 15v6h2" />
                                    <path d="M13 15a2 2 0 0 1 2 2v2a2 2 0 1 1 -4 0v-2a2 2 0 0 1 2 -2" />
                                    <path d="M14 20l1.5 1.5" />
                                </svg>
                            </span>
                            <span class="nav-link-title">Generate SQL</span>
                        </a>
                        <div class="dropdown-menu">
                            <div class="dropdown-menu-column">
                                <span class="dropdown-item disabled">
                                    Generate SQL Lab <span class="badge bg-orange text-orange-fg mx-1">Soon</span>
                                </span>
                            </div>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- Helpdesk Fasih -->
                <li class="nav-item dropdown <?= url_is('fasihhelpdesk*') ? 'active' : '' ?>">
                    <a class="nav-link dropdown-toggle" data-bs-auto-close="false" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">
                        <span class="nav-link-icon d-md-none d-lg-inline-block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-lifebuoy">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                <path d="M15 15l3.35 3.35" />
                                <path d="M9 15l-3.35 3.35" />
                                <path d="M5.65 5.65l3.35 3.35" />
                                <path d="M18.35 5.65l-3.35 3.35" />
                            </svg>
                        </span>
                        <span class="nav-link-title">Helpdesk Fasih</span>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-menu-column">
                            <a class="dropdown-item" href="<?= base_url('fasihhelpdesk') ?>">Knowledge Base</a>
                            <a class="dropdown-item" href="<?= base_url('fasihhelpdesk/listLaporan') ?>">Lapor Fasih</a>
                        </div>
                    </div>
                </li>

            </ul>
        </div>
    </div>
</aside>
