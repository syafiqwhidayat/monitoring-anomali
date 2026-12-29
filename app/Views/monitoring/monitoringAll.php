<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.umd.min.js" integrity="sha512-Y51n9mtKTVBh3Jbx5pZSJNDDMyY+yGe77DGtBPzRlgsf/YLCh13kSZ3JmfHGzYFCmOndraf0sQgfM654b7dJ3w==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<div class="container" jenis-konf="0">
    <div class="mb-3">
        <div class="text-muted small mb-1">Monitoring</div>
        <h2 class="mb-0">Statistik Seluruh Anomali</h2>
    </div>
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="card-title mb-0">Filter</h3>
                <div class="text-muted small">Saring level/status anomali</div>
            </div>
            <button class="btn btn-sm btn-outline-secondary d-md-none app-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filterBodyMonAll" aria-expanded="false" aria-controls="filterBodyMonAll">
                <i class="bi bi-funnel me-1"></i>Tampilkan Filter
            </button>
        </div>
        <div id="filterBodyMonAll" class="collapse app-filter-collapse">
            <div class="card-body">
                <form action="<?= base_url('/monitoring') ?>" method="get">
                    <div class="row g-2 align-items-end">
                        <div class="col-sm-6 col-md-4">
                            <label class="form-label small mb-1">Level Anomali</label>
                            <select name="fil-level" class="form-select" id="filter-level">
                                <?php foreach ($listLevel as $l): ?>
                                    <option value="<?= $l['id']; ?>" <?= ($l['id'] == $filterLevel) ? 'selected' : ''; ?>>Anomali <?= ($l['id'] == null) ? "Semua" : $l['id']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <label class="form-label small mb-1">Status Anomali</label>
                            <select name="fil-stat" class="form-select" id="filter-stat">
                                <option value=''>Semua Status</option>
                                <?php foreach ($listStatus as $l): ?>
                                    <option value="<?= $l['value']; ?>" <?= ($l['value'] == $filterStatus) ? 'selected' : ''; ?>><?= $l['nama']; ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-4 d-grid">
                            <button type="submit" class="btn btn-primary" id="tombolFilterEdit">Terapkan Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-8">
            <div class="flip-card h-100" id="flipGrafikAnomali">
                <div class="flip-card-inner" style="min-height:430px;">
                    <div class="flip-face flip-front card h-100">
                        <button type="button" class="flip-toggle" data-flip="#flipGrafikAnomali" title="Lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
                        <div class="card-header with-flip">
                            <h3 class="card-title mb-0">Anomali per Wilayah</h3>
                            <div class="text-muted small">Perbandingan jumlah anomali sesuai filter</div>
                        </div>
                        <div class="card-body">
                            <div class="chartJumlahAnomali">
                                <canvas id="grafikAnomali" aria-label="grafik_jumlah_anomali" role="img">
                                    <p>Browser Kamu tidak Support Canvas Element</p>
                                </canvas>
                            </div>
                        </div>
                    </div>
                    <div class="flip-face flip-back card h-100">
                        <button type="button" class="flip-toggle" data-flip="#flipGrafikAnomali" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
                        <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
                        <div class="card-body small">
                            <p>Grafik ini menampilkan jumlah anomali per wilayah/kategori sesuai filter yang dipilih.</p>
                            <ul class="mb-2">
                                <li><span class="badge" style="background:#94C11F;color:#fff;">Hijau</span> = kategori/status hijau.</li>
                                <li><span class="badge" style="background:#0369A1;color:#fff;">Biru</span> = kategori/status biru.</li>
                                <li><span class="badge" style="background:#EE8911;color:#fff;">Oranye</span> = kategori/status oranye.</li>
                            </ul>
                            <div class="alert alert-info py-2 mb-0">Tinggi bar = jumlah anomali. Gunakan filter level/status untuk mempersempit tampilan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="flip-card h-100" id="flipTotalAnomali">
                <div class="flip-card-inner" style="min-height:430px;">
                    <div class="flip-face flip-front card h-100">
                        <button type="button" class="flip-toggle" data-flip="#flipTotalAnomali" title="Lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
                        <div class="card-header with-flip">
                            <h3 class="card-title mb-0">Total Anomali</h3>
                            <div class="text-muted small">Ringkasan jumlah anomali</div>
                        </div>
                        <div class="card-body d-flex flex-column justify-content-center gap-3">
                            <div class="p-3 rounded border" style="background:#f8fafc;">
                                <div class="text-muted small">Total Anomali</div>
                                <div class="fw-bold" style="font-size:1.8rem;color:#0369A1;"><?= number_format($dataHead['total seluruh'], 0, ',', '.'); ?></div>
                            </div>
                            <div class="p-3 rounded border" style="background:#f8fafc;">
                                <div class="text-muted small">Total Public</div>
                                <div class="fw-bold" style="font-size:1.5rem;color:#94C11F;"><?= number_format($dataHead['total public'], 0, ',', '.'); ?></div>
                            </div>
                            <div class="p-3 rounded border" style="background:#f8fafc;">
                                <div class="text-muted small">Total Non Public</div>
                                <div class="fw-bold" style="font-size:1.5rem;color:#EE8911;"><?= number_format($dataHead['total non public'], 0, ',', '.'); ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="flip-face flip-back card h-100">
                        <button type="button" class="flip-toggle" data-flip="#flipTotalAnomali" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
                        <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
                        <div class="card-body small">
                            <p>Card ini merangkum jumlah anomali berdasarkan cakupan.</p>
                            <ul class="mb-2">
                                <li><strong>Total Anomali</strong> = seluruh anomali (public + non public).</li>
                                <li><strong>Total Public</strong> = anomali pada cakupan public.</li>
                                <li><strong>Total Non Public</strong> = anomali pada cakupan non public.</li>
                            </ul>
                            <div class="alert alert-info py-2 mb-0">Angka mengikuti filter level/status yang sedang dipilih.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flip-card mb-3" id="flipPersenAnomali">
        <div class="flip-card-inner" style="min-height:420px;">
            <div class="flip-face flip-front card">
                <button type="button" class="flip-toggle" data-flip="#flipPersenAnomali" title="Lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
                <div class="card-header with-flip">
                    <h3 class="card-title mb-0">Persentase Anomali</h3>
                    <div class="text-muted small">Persentase total, public/non public, dan flag</div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <div class="text-center small text-muted mb-1">Total</div>
                            <div class="chart-box-sm"><canvas id="grafPersenAnom" aria-label="grafik_persen_anomali" role="img"><p>Browser Kamu tidak Support Canvas Element</p></canvas></div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="text-center small text-muted mb-1">Public</div>
                            <div class="chart-box-sm"><canvas id="grafPersenAnomPublic" aria-label="grafik_persen_anomali_public" role="img"><p>Browser Kamu tidak Support Canvas Element</p></canvas></div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="text-center small text-muted mb-1">Non Public</div>
                            <div class="chart-box-sm"><canvas id="grafPersenAnomNonPublic" aria-label="grafik_persen_anomali_non_public" role="img"><p>Browser Kamu tidak Support Canvas Element</p></canvas></div>
                        </div>
                    </div>
                    <hr class="my-3">
                    <div class="row g-3">
                        <div class="col-4">
                            <div class="text-center small text-muted mb-1">Flag 1</div>
                            <div class="chart-box-sm"><canvas id="grafPersenAnomFlag1" class="gefPersenFlag" aria-label="grafik_persen_anomali_flag1" role="img"><p>Browser Kamu tidak Support Canvas Element</p></canvas></div>
                        </div>
                        <div class="col-4">
                            <div class="text-center small text-muted mb-1">Flag 2</div>
                            <div class="chart-box-sm"><canvas id="grafPersenAnomFlag2" class="gefPersenFlag" aria-label="grafik_persen_anomali_flag2" role="img"><p>Browser Kamu tidak Support Canvas Element</p></canvas></div>
                        </div>
                        <div class="col-4">
                            <div class="text-center small text-muted mb-1">Flag 3</div>
                            <div class="chart-box-sm"><canvas id="grafPersenAnomFlag3" class="gefPersenFlag" aria-label="grafik_persen_anomali_flag3" role="img"><p>Browser Kamu tidak Support Canvas Element</p></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flip-face flip-back card">
                <button type="button" class="flip-toggle" data-flip="#flipPersenAnomali" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
                <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
                <div class="card-body small">
                    <p>Card ini menampilkan persentase anomali berdasarkan cakupan dan flag.</p>
                    <ul class="mb-2">
                        <li><strong>Total/Public/Non Public</strong>: proporsi anomali pada masing-masing cakupan.</li>
                        <li><strong>Flag 1/2/3</strong>: proporsi anomali per flag.</li>
                        <li>Warna mengikuti palet status yang sama (hijau/biru/oranye/abu sesuai kategori).</li>
                    </ul>
                    <div class="alert alert-info py-2 mb-0">Baca nilai persen pada chart untuk melihat porsi tiap kategori.</div>
                </div>
            </div>
        </div>
    </div>

    <div class="flip-card mb-3" id="flipTimeline">
        <div class="flip-card-inner" style="min-height:300px;">
            <div class="flip-face flip-front card">
                <button type="button" class="flip-toggle" data-flip="#flipTimeline" title="Lihat penjelasan angka" aria-label="Balik card penjelasan"><i class="bi bi-arrow-left-right"></i></button>
                <div class="card-header with-flip"><h3 class="card-title mb-0">Timeline Anomali</h3></div>
                <div class="card-body">
                    <div class="chart-container-timeline">
                        <canvas id="grafTimeline" aria-label="grafik_timeline" role="img">
                            <p>Browser Kamu tidak Support Canvas Element</p>
                        </canvas>
                    </div>
                </div>
            </div>
            <div class="flip-face flip-back card">
                <button type="button" class="flip-toggle" data-flip="#flipTimeline" title="Kembali ke tampilan depan" aria-label="Balik card kembali"><i class="bi bi-arrow-left-right"></i></button>
                <div class="card-header with-flip"><h3 class="card-title mb-0">Apa maksud angkanya?</h3></div>
                <div class="card-body small">
                    <p>Timeline menunjukkan jumlah konfirmasi/aktivitas anomali berdasarkan waktu.</p>
                    <ul class="mb-2">
                        <li>Sumbu mendatar = tanggal/waktu.</li>
                        <li>Sumbu tegak = jumlah.</li>
                        <li>Warna garis mengikuti kategori status yang sama (hijau/biru/oranye).</li>
                    </ul>
                </div>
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
                        <th scope="col">Kode Wilayah</th>
                        <th scope="col">Jenis Anomali</th>
                        <th scope="col">Detil Anomali</th>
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
                                    <button type="button" class="btn btn-primary-bps rounded-pill"><?= esc($dat['id_wilayah']); ?></button>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <button type="button" class="btn btn-warning-bps rounded-pill"><?= esc($dat['kode_anomali']); ?></button>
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

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Ambil konteks canvas
            const ctx = document.getElementById('grafikAnomali');
            const persenAnom = document.getElementById('grafPersenAnom');
            const persenAnomPublic = document.getElementById('grafPersenAnomPublic');
            const persenAnomNonPublic = document.getElementById('grafPersenAnomNonPublic');
            const persenAnomNonFlag1 = document.getElementById('grafPersenAnomFlag1');
            const persenAnomNonFlag2 = document.getElementById('grafPersenAnomFlag2');
            const persenAnomNonFlag3 = document.getElementById('grafPersenAnomFlag3');
            const timelineAnom = document.getElementById('grafTimeline');
            // console.log(ctx);

            // option legend
            const legend_donut = {
                legend: {
                    position: 'bottom'
                }
            };

            const getBaseOptions = (judul) => {
                return {
                    legend: {
                        position: 'bottom', // Standar legend Anda
                        labels: {
                            boxWidth: 12,
                        }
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
                    labels: <?= $dataCharJmlAnom['labels'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                            label: <?= $dataCharJmlAnom['datesets'][0]['label'] ?>,
                            data: <?= $dataCharJmlAnom['datesets'][0]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                            backgroundColor: '#94C11F',
                            borderColor: 'rgba(255, 255, 255, 1)',
                            borderWidth: 1
                        },
                        {
                            label: <?= $dataCharJmlAnom['datesets'][1]['label'] ?>,
                            data: <?= $dataCharJmlAnom['datesets'][1]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                            backgroundColor: '#0369A1',
                            borderColor: 'rgba(255, 255, 255, 1)',
                            borderWidth: 1
                        },
                        {
                            label: <?= $dataCharJmlAnom['datesets'][2]['label'] ?>,
                            data: <?= $dataCharJmlAnom['datesets'][2]['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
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
                    labels: <?= $dataProses['label'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                        data: <?= $dataProses['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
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

            const grafPersenAnomPublic = new Chart(persenAnomPublic, {
                type: 'doughnut', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $dataProsesPublic['label'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                        data: <?= $dataProsesPublic['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                        backgroundColor: ['#94C11F', '#0369A1', '#B3B3B3'],
                        borderColor: 'rgba(255, 255, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: getBaseOptions('Persentase Anomali Public')
                }
            });

            const grafPersenAnomNonPublic = new Chart(persenAnomNonPublic, {
                type: 'doughnut', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $dataProsesNonPublic['label'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                        data: <?= $dataProsesNonPublic['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                        backgroundColor: ['#94C11F', '#0369A1', '#B3B3B3'],
                        borderColor: 'rgba(255, 255, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: getBaseOptions('Persentase Anomali Non Public')
                }
            });

            const grafPersenAnomFlag1 = new Chart(persenAnomNonFlag1, {
                type: 'doughnut', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $dataProsesFlag1['label'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                        data: <?= $dataProsesFlag1['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                        backgroundColor: ['#94C11F', '#0369A1', '#B3B3B3'],
                        borderColor: 'rgba(255, 255, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: getBaseOptions('Persentase Anomali Flag1')
                }
            });

            const grafPersenAnomFlag2 = new Chart(persenAnomNonFlag2, {
                type: 'doughnut', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $dataProsesFlag2['label'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                        data: <?= $dataProsesFlag2['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                        backgroundColor: ['#94C11F', '#0369A1', '#B3B3B3'],
                        borderColor: 'rgba(255, 255, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: getBaseOptions('Persentase Anomali Flag2')
                }
            });

            const grafPersenAnomFlag3 = new Chart(persenAnomNonFlag3, {
                type: 'doughnut', // Tipe grafik (bar, line, pie)
                data: {
                    labels: <?= $dataProsesFlag3['label'] ?>, // Mengambil data Jan, Feb, Mar dari PHP
                    datasets: [{
                        data: <?= $dataProsesFlag3['nilai'] ?>, // Mengambil data 10, 45, 30 dari PHP
                        backgroundColor: ['#94C11F', '#0369A1', '#B3B3B3'],
                        borderColor: 'rgba(255, 255, 255, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    // indexAxis: 'y',
                    maintainAspectRatio: false,
                    plugins: getBaseOptions('Persentase Anomali Flag3')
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
                    plugins: getBaseOptions('Timeline Anomali')
                }
            });
        })
    </script>

    <style>
        /* Pembungkus grafik Donut/Pie kecil (persentase) */
        .chart-box-sm {
            position: relative;
            width: 100%;
            height: 220px;
            max-height: 220px;
        }
        .chart-box-sm canvas {
            width: 100% !important;
            height: 100% !important;
            max-height: 220px;
        }
        /* Pembungkus grafik Donut/Pie */
        .chart-container-donut {
            position: relative;
            width: 100%;
            /* Di HP tingginya dibuat 250px agar proporsional, di PC bisa mengikuti */
            height: 250px;
        }

        /* Pembungkus grafik Timeline */
        .chart-container-timeline {
            position: relative;
            width: 100%;
            min-height: 50vh;
            /* Minimal 1/4 layar */
            max-height: 50vh;
            /* Maksimal 1/4 layar */
        }

        /* Pastikan canvas memaksa mengisi pembungkusnya */
        .chart-container-donut canvas,
        .chart-container-timeline canvas {
            width: 100% !important;
            height: 100% !important;
        }

        .chartJumlahAnomali {
            position: relative;
            width: 100%;
            min-height: 50vh;
            /* Minimal setengah layar HP */
            max-height: 100vh;
            /* Maksimal 1 layar penuh HP */
        }

        .chartJumlahAnomali canvas,
        .chart-container-timeline canvas {
            width: 100% !important;
            height: 100% !important;
        }

        /* * OPSI TAMBAHAN: Jika di monitor PC/Laptop tingginya dirasa terlalu besar, */
        /* Anda bisa membatasinya khusus untuk layar komputer saja */
        @media (min-width: 768px) {
            */ .chartJumlahAnomali {
                min-height: 400px;
                max-height: 500px;
            }

            .chart-container-timeline {
                min-height: 300px;
                max-height: 300px;
            }
        }
    </style>

    <?= $this->endSection(); ?>
