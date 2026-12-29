<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<div class="container" jenis-konf="0">
    <div class="mb-3">
        <div class="text-muted small mb-1">Monitoring</div>
        <h2 class="mb-0">Statistik Anomali Terpilih</h2>
    </div>
    <form action="<?= base_url('/monitoring-sel') ?>" method="get">
        <input type="hidden" name="fil-anomali-old" value="<?= $filterAnomali; ?>">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-0">Filter</h3>
                    <div class="text-muted small">Pilih kode anomali, wilayah, dan status</div>
                </div>
                <button class="btn btn-sm btn-outline-secondary d-md-none app-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filterBodyMonSel" aria-expanded="false" aria-controls="filterBodyMonSel">
                    <i class="bi bi-funnel me-1"></i>Tampilkan Filter
                </button>
            </div>
            <div id="filterBodyMonSel" class="collapse app-filter-collapse">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-6 col-md-3">
                            <label class="form-label">Pilih Kode Anomali</label>
                            <select name="fil-anomali" class="form-select" id="filter-anomali" placeholder="Cari kode anomali...">
                                <?php foreach ($listKodeAnom as $l): ?>
                                    <option value="<?= $l['id']; ?>" <?= ($l['id'] == $filterAnomali) ? 'selected' : ''; ?>><?= $l['nama']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label class="form-label">Kabupaten</label>
                            <select name="sel-kab" class="form-select">
                                <option value="">Semua Kabupaten</option>
                                <?php foreach ($list_kab ?? [] as $kab): ?>
                                    <option value="<?= $kab['id']; ?>" <?= ($sel_kab == $kab['id']) ? 'selected' : ''; ?>><?= $kab['nama']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6 col-md-3">
                            <label class="form-label">Status Anomali</label>
                            <select name="fil-stat" class="form-select" id="filter-stat">
                                <option value=''>Semua Status</option>
                                <?php foreach ($listStatus as $l): ?>
                                    <option value="<?= $l['value']; ?>" <?= ($l['value'] == $filterStatus) ? 'selected' : ''; ?>><?= $l['nama']; ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 text-nowrap" id="tombolFilterEdit">
                                <i class="bi bi-funnel me-1"></i>Pilih Anomali
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="card card-stacked">
        <div class="card-body">
            <div class="row align-items-center">
                <!-- Bagian Kiri: Identitas Utama -->
                <div class="col-md-auto text-center mb-3 mb-md-0">
                    <div class="avatar avatar-xl rounded-pill bg-primary-lt mb-2" style="width: 80px; height: 80px; font-size: 1.5rem; font-weight: bold;">
                        <?= $kode_anomali; ?>
                    </div>
                    <div>
                        <span class="badge <?= ($is_public) ? 'bg-success-lt' : 'bg-warning-lt'; ?> px-2 py-1">
                            <i class="bi <?= ($is_public) ? 'bi-eye-fill' : 'bi-eye-slash-fill'; ?> me-1"></i>
                            <?= ($is_public) ? 'Public' : 'Internal Only'; ?>
                        </span>
                    </div>
                </div>

                <!-- Bagian Tengah: Judul dan Badge Flag -->
                <div class="col">
                    <div class="row">
                        <div class="d-flex align-items-center">
                            <h1 class="m-0 me-2">Statistik Anomali <?= $kode_anomali; ?></h1>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-warning text-warning-fg rounded-pill">Prioritas <?= $flag ?: "?"; ?></span>
                        </div>


                        <!-- Detail & Definisi (Ditambahkan) -->
                        <div class="text-muted mt-2">
                            <div class="row">
                                <div class="col-md-6">
                                    <h4 class="mb-1 text-dark">Definisi Anomali</h4>
                                    <p class="text-secondary small">
                                        <!-- Isi dengan variabel definisi jika ada, atau teks statis -->
                                        <?= $definisi ?? "Belum ada Definisi Anomali"; ?>
                                    </p>
                                </div>
                                <div class="col-md-6 border-start">
                                    <h4 class="mb-1 text-dark">Detail Teknis</h4>
                                    <p class="text-primary small">
                                        <!-- Isi dengan variabel definisi jika ada, atau teks statis -->
                                        <?= $detil ?? "Belum ada Detil Anomali"; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm">
        <div class="card-body">
        <div class="row">
            <div class="col-12 col-md-6">
                <div class="chartJumlahAnomali">
                    <canvas id="grafikAnomali" aria-label="grafik_jumlah_anomali" role="img">
                        <p>Browser Kamu tidak Support Canvas Element</p>
                    </canvas>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="row">
                    <div class="col d-flex flex-column align-items-center gap-1">
                        <button type="button" class="btn btn-primary-bps label-bps" disabled>Total Anomali: <?= $dataHead['total seluruh']; ?></button>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="d-flex">
                            <canvas id="grafPersenAnom" aria-label="grafik_persen_anomali" role="img">
                                <p>Browser Kamu tidak Support Canvas Element</p>
                            </canvas>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <canvas id="grafTimeline" class="gefPersenFlag1" aria-label="grafik_timeline" role="img">
                            <p>Browser Kamu tidak Support Canvas Element</p>
                        </canvas>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div id="canvas-container" style="width: 100%; height: 400px;">
                            <canvas id="myWordCloud"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    <div class="card mb-3 position-relative">
        <div class="card-status-top" style="background:#7c3aed;"></div>
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">
                <i class="bi bi-robot me-2" style="color:#7c3aed;"></i>Kesimpulan Konfirmasi Anomali
                <span class="badge ai-badge ms-1">AI</span>
            </h3>

            <?php if (session('aktif_role') === 'superadmin'): ?>
                <div class="card-actions">
                    <form action="<?= base_url('/monitoring-sel/update-request') ?>" method="POST" class="d-inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_kategori_anomali" value="<?= $filterAnomali; ?>">
                        <input type="hidden" name="kode_wilayah" value="<?= $kodeWilayahDb; ?>">

                        <?php if (isset($kesimpulan['is_request']) && $kesimpulan['is_request'] == 1): ?>
                            <input type="hidden" name="is_request" value="0">
                            <button type="submit" class="btn btn-danger btn-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-player-stop-filled me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M17 4h-10a3 3 0 0 0 -3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3 -3v-10a3 3 0 0 0 -3 -3z" stroke-width="0" fill="currentColor"></path>
                                </svg>
                                Stop Kesimpulan
                            </button>
                        <?php else: ?>
                            <input type="hidden" name="is_request" value="1">
                            <button type="submit" class="btn btn-purple btn-sm text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-cpu me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M5 5m0 1a1 1 0 0 1 1 -1h12a1 1 0 0 1 1 1v12a1 1 0 0 1 -1 1h-12a1 1 0 0 1 -1 -1z"></path>
                                    <path d="M9 9h6v6h-6z"></path>
                                    <path d="M3 10h2"></path>
                                    <path d="M3 14h2"></path>
                                    <path d="M19 10h2"></path>
                                    <path d="M19 14h2"></path>
                                    <path d="M10 3v2"></path>
                                    <path d="M14 3v2"></path>
                                    <path d="M10 19v2"></path>
                                    <path d="M14 19v2"></path>
                                </svg>
                                Request Kesimpulan AI
                            </button>
                        <?php endif; ?>
                    </form>
                </div>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-6 col-md-4">
                    <span class="text-muted d-block small">Kode Wilayah Analisis</span>
                    <strong class="text-dark"><?= esc($kodeWilayahDb); ?></strong>
                </div>
                <?php if (!empty($kesimpulan['hasil_kesimpulan'])): ?>
                    <div class="col-6 col-md-4">
                        <span class="text-muted d-block small">Waktu Generate Kesimpulan</span>
                        <strong class="text-dark"><?= esc(date('d-m-Y H:i', strtotime($kesimpulan['date_updated']))); ?></strong>
                    </div>
                <?php endif; ?>
                <div class="col-12 col-md-4">
                    <span class="text-muted d-block small">Sumber Penarikan Data</span>
                    <span class="badge bg-purple-lt font-weight-bold">Generative AI Engine</span>
                </div>
            </div>

            <div class="hr-text hr-text-left mb-3" style="color:#7c3aed;">Hasil Penarikan Kesimpulan AI</div>
            <div class="p-3 rounded border" style="background:#f8f5ff;border-color:#ddd6fe !important;">
                <?php if (!empty($kesimpulan['hasil_kesimpulan'])): ?>
                    <div class="text-dark" style="line-height: 1.7;">
                        <?php
                        $cleanText = str_replace(' * ', "\n* ", $kesimpulan['hasil_kesimpulan']);
                        $lines = preg_split('/\r?\n/', trim((string)$cleanText));
                        foreach ($lines as $line):
                            $line = trim($line);
                            if ($line === '') continue;
                            $line = preg_replace('/^[\*\-\x{2022}]\s*/u', '', $line);
                        ?>
                            <div class="ai-bullet"><span class="dot"></span><div><?= esc($line); ?></div></div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-3 text-muted">
                        <div class="mb-2" style="font-size:1.6rem;color:#7c3aed;"><i class="bi bi-robot"></i></div>
                        <p class="m-0 font-weight-medium text-secondary">
                            Tidak ada kesimpulan untuk kategori anomali dan wilayah ini.
                        </p>
                        <?php if (isset($kesimpulan['is_request']) && $kesimpulan['is_request'] == 1): ?>
                            <small class="d-block mt-1" style="color:#7c3aed;">
                                <span class="spinner-border spinner-border-sm me-1" role="status"></span>
                                Antrean sistem aktif: Model AI akan menghasilkan kesimpulan pada besok...
                            </small>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="card mb-3">
        <div class="card-header">
            <h3 class="card-title mb-0">Top 5 Konfirmasi Anomali Terbaru</h3>
        </div>
        <div class="table-responsive d-none d-md-block">
            <table class="table table-vcenter card-table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col" class="text-center">Kode Wilayah</th>
                        <th scope="col" class="text-center">Kode Anomali</th>
                        <th scope="col">Detil Konfirmasi</th>
                        <th scope="col">Jawaban Konfirmasi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $nomorBaris = 1; ?>
                    <?php foreach ($dataTop5 as $dat): ?>
                        <tr>
                            <th scope="row"><?= $nomorBaris++; ?></th>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-primary-bps rounded-pill text-nowrap"><?= esc($dat['id_wilayah']); ?></button>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-warning-bps rounded-pill text-nowrap"><?= esc($dat['kode_anomali']); ?></button>
                                </div>
                            </td>
                            <td><?= esc($dat['detil_anomali']); ?></td>
                            <td><?= esc($dat['konfirmasi']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="d-md-none p-2">
            <?php $nomorBaris = 1; foreach ($dataTop5 as $dat): ?>
                <div class="card mb-2 shadow-sm border-0" style="border-radius:10px;">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge" style="background:var(--app-primary-soft);color:var(--app-primary);border:1px solid #bfdbfe;"><?= esc($dat['id_wilayah']); ?></span>
                                <span class="badge" style="background:var(--app-accent-soft);color:#92400e;border:1px solid #fde68a;"><?= esc($dat['kode_anomali']); ?></span>
                            </div>
                            <span class="text-muted small">#<?= $nomorBaris++; ?></span>
                        </div>
                        <div class="small mb-1"><span class="kv-key-inline">Detil:</span> <?= esc($dat['detil_anomali']); ?></div>
                        <div class="small"><span class="kv-key-inline">Jawaban:</span> <?= esc($dat['konfirmasi']); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($dataTop5)): ?><div class="text-muted small p-3">Belum ada data.</div><?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.umd.min.js" integrity="sha512-Y51n9mtKTVBh3Jbx5pZSJNDDMyY+yGe77DGtBPzRlgsf/YLCh13kSZ3JmfHGzYFCmOndraf0sQgfM654b7dJ3w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wordcloud2.js/1.2.2/wordcloud2.min.js"></script>

    <script>
        // import {
        //     Colors
        // } from 'chart.js';
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Ambil konteks canvas
            const ctx = document.getElementById('grafikAnomali');
            const persenAnom = document.getElementById('grafPersenAnom');
            const timelineAnom = document.getElementById('grafTimeline');
            const wordCld = document.getElementById('myWordCloud');
            const container = document.getElementById('canvas-container');
            const dbData = <?php echo $dataWordCloud; ?>;
            // console.log(ctx);

            // menghitung weight untuk wordcloud
            const totalData = dbData.length;
            let dynamicWeightFactor = 5;
            if (totalData > 0 && totalData <= 5) {
                dynamicWeightFactor = 40; // Sangat sedikit data
            } else if (totalData > 5 && totalData <= 20) {
                dynamicWeightFactor = 15; // Data sedang
            } else {
                dynamicWeightFactor = 5; // Data banyak (default Anda)
            }

            // option legend
            const legend_donut = {
                legend: {
                    position: 'bottom'
                }
            };

            const getBaseOptions = (judul) => {
                return {
                    legend: {
                        position: 'bottom' // Standar legend Anda
                    },
                    title: {
                        display: true,
                        text: judul, // Judul akan berubah sesuai input
                        font: {
                            size: 16
                        }
                    }
                }
            };

            // 2. Inisialisasi Chart.js
            const myChart = new Chart(ctx, {
                type: 'bar', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $data_proses_wilayah['labels'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                            label: <?= $data_proses_wilayah['datesets'][0]['label'] ?>,
                            data: <?= $data_proses_wilayah['datesets'][0]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                            backgroundColor: '#94C11F',
                            borderColor: 'rgba(255, 255, 255, 1)',
                            borderWidth: 1
                        },
                        {
                            label: <?= $data_proses_wilayah['datesets'][1]['label'] ?>,
                            data: <?= $data_proses_wilayah['datesets'][1]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                            backgroundColor: '#0369A1',
                            borderColor: 'rgba(255, 255, 255, 1)',
                            borderWidth: 1
                        },
                        {
                            label: <?= $data_proses_wilayah['datesets'][2]['label'] ?>,
                            data: <?= $data_proses_wilayah['datesets'][2]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                            backgroundColor: '#EE8911',
                            borderColor: 'rgba(255, 255, 255, 1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        x: {
                            stacked: true,
                        },
                        y: {
                            stacked: true
                        }
                    }
                }
            });

            const grafPersenAnom = new Chart(persenAnom, {
                type: 'doughnut', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $data_proses['label'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                        data: <?= $data_proses['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                        backgroundColor: ['#94C11F', '#0369A1', '#B3B3B3'],
                        borderColor: 'rgba(255, 255, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: getBaseOptions('Persentase Anomali')
                }
            });

            const grafTimeline = new Chart(timelineAnom, {
                type: 'line', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $dataTimeline['labels']; ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                            label: <?= $dataTimeline['datasets'][1]['label']; ?>,
                            data: <?= $dataTimeline['datasets'][1]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                            backgroundColor: '#94C11F',
                            borderColor: '#ffffff',
                            borderWidth: 1,
                            fill: true
                        },
                        {
                            label: <?= $dataTimeline['datasets'][0]['label']; ?>,
                            data: <?= $dataTimeline['datasets'][0]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                            backgroundColor: '#0369A1',
                            borderColor: '#ffffff',
                            borderWidth: 1,
                            fill: true
                        }
                    ]
                },
                options: {
                    maintainAspectRatio: false,
                    plugins: getBaseOptions('Timeline Anomali'),
                    scales: {
                        y: {
                            // beginAtZero: true,
                            ticks: {
                                // Cara paling efektif: Memaksa step antar angka adalah 1
                                stepSize: 1,
                            }
                        }
                    }
                }
            });

            // 1. Ambil nilai maksimal dari data
            const maxVal = Math.max(...dbData.map(d => d[1]));
            // 2. Normalisasi data agar ukuran font masuk akal (misal 10px - 80px)
            const normalizedData = dbData.map(d => {
                // Rumus sederhana: (nilai / max) * ukuran_maksimal_yang_diinginkan
                // Ditambah 10 agar kata yang nilainya 1 tetap terbaca
                let size = (d[1] / maxVal) * 80 + 10;
                return [d[0], size];
            });
            const dpr = window.devicePixelRatio || 1;
            wordCld.width = container.offsetWidth * dpr;
            wordCld.height = container.offsetHeight * dpr;
            wordCld.style.width = container.offsetWidth + 'px';
            wordCld.style.height = container.offsetHeight + 'px';
            setTimeout(function() {
                WordCloud(wordCld, {
                    list: normalizedData,
                    fontFamily: 'Segoe UI, Arial, sans-serif',
                    fontWeight: 'bold',

                    // Warna: Menggunakan warna utama BPS dan variasi transparansinya
                    color: function(word, weight) {
                        return (weight > 20) ? '#0369A1' : '#38bdf8';
                    },

                    backgroundColor: '#ffffff',
                    gridSize: 15, // Jarak antar kata
                    weightFactor: 1, //dynamicWeightFactor, // Faktor pengali ukuran (sesuaikan jika kata terlalu kecil)
                    rotateRatio: 0.3, // Persentase kata yang tampil vertikal (0.3 = 30%)
                    rotationSteps: 2, // Sudut rotasi (hanya horizontal dan vertikal)
                    ellipticity: 0.65, // Membuat bentuk sebaran agak oval (lebih estetik)
                    shuffle: false, // Mengacak posisi setiap kali refresh
                    drawOutOfBound: false, // Jangan gambar kata jika melebihi canvas
                    shrinkToFit: true, // Otomatis mengecilkan kata jika tidak muat
                })
            }, 900)
        })
    </script>

    <style>
        .chartJumlahAnomali {
            /* position: relative; */
            height: 100%;
            /* kontrol tinggi */
            /* width: 100%; lebar mengikuti container */
        }

        #grafPersenAnom {
            /* position: relative; */
            width: 25vw;
            /* kontrol tinggi */
            /* width: 100%; lebar mengikuti container */
        }

        #grafTimeline {
            /* width: 15vw; */
            height: 30vh;
        }
    </style>

    <?= $this->endSection(); ?>