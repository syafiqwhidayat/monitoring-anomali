<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
    <div>
        <h2 class="mb-1">Monitoring Pengolahan</h2>
        <div class="text-muted small">Kegiatan: <?= esc($namaKegiatan ?? '-') ?></div>
    </div>
    <a href="<?= base_url('pengolahan') ?>" class="btn btn-outline-secondary btn-sm">Ke Input Progres</a>
</div>

<div class="card shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body">
        <h5 class="mb-1">Rekap per Wilayah & Jenis</h5>
        <div class="text-muted small mb-3">Ringkasan status dokumen. “Masuk” = total sampel tercatat.</div>
        <?php if (!empty($rekap)): ?>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr>
                            <th>Wilayah</th>
                            <th>Jenis</th>
                            <th class="text-end">Total (Masuk)</th>
                            <th class="text-end">SM</th>
                            <th class="text-end">IPDS</th>
                            <th class="text-end">Diolah</th>
                            <th class="text-end">Clean</th>
                            <th class="text-end">% Clean</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rekap as $r): ?>
                            <?php $total = (int)($r['total'] ?? 0); $clean = (int)($r['clean'] ?? 0); $pct = $total > 0 ? round(($clean/$total)*100,1) : 0; ?>
                            <tr>
                                <td><?= esc($r['nm_sls'] ?? '-') ?></td>
                                <td><?= esc(($r['kode'] ?? '') . ' - ' . ($r['nama'] ?? '')) ?></td>
                                <td class="text-end"><?= $total ?></td>
                                <td class="text-end"><?= (int) ($r['sm'] ?? 0) ?></td>
                                <td class="text-end"><?= (int) ($r['ipds'] ?? 0) ?></td>
                                <td class="text-end"><?= (int) ($r['diolah'] ?? 0) ?></td>
                                <td class="text-end"><?= $clean ?></td>
                                <td class="text-end">
                                    <?= $pct ?>%
                                    <div class="progress" style="height:4px; min-width:60px;">
                                        <div class="progress-bar bg-success" style="width: <?= $pct ?>%"></div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-muted small">Belum ada data rekap (pastikan tabel <code>pengolahan_dokumen</code> ada dan ada data sampel).</div>
        <?php endif; ?>
    </div>
</div>

<div class="card shadow-sm mb-3" style="border-radius:12px;">
    <div class="card-body">
        <h5 class="mb-1">Capaian Petugas Pengolahan</h5>
        <div class="text-muted small mb-3">Berdasarkan data terakhir tercatat (siapa yang menandai Diolah/Clean pada dokumen). Untuk riwayat cleaning berkali-kali atau timeline per tanggal, masih perlu pengembangan lanjutan (butuh log waktu).</div>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <div class="fw-semibold small mb-2">Top Petugas Entri (Diolah)</div>
                <?php if (!empty($capaianPetugas['entri'])): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($capaianPetugas['entri'] as $cp): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><?= esc($cp['name'] ?? ('ID ' . $cp['id_user'])) ?></span>
                                <span class="badge bg-primary rounded-pill"><?= (int)$cp['jml'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-muted small">Belum ada data.</div>
                <?php endif; ?>
            </div>
            <div class="col-12 col-md-6">
                <div class="fw-semibold small mb-2">Top Petugas Clean</div>
                <?php if (!empty($capaianPetugas['clean'])): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($capaianPetugas['clean'] as $cp): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span><?= esc($cp['name'] ?? ('ID ' . $cp['id_user'])) ?></span>
                                <span class="badge bg-success rounded-pill"><?= (int)$cp['jml'] ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-muted small">Belum ada data.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>