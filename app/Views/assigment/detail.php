<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4 mt-4">
    <h1 class="mt-4"><?= esc($title); ?></h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('/assigment'); ?>">Assigment (KRT)</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>

    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong style="color:#0369A1;"><i class="fas fa-address-book me-1"></i> <?= esc($row['nm_krt'] ?? '-'); ?></strong>
            <span class="badge" style="background-color: <?= $row['kd_assigment'] !== null ? '#94C11F' : '#EE8911'; ?>; color:#fff;">
                <?= $row['kd_assigment'] !== null ? 'Match' : 'Unmatch'; ?>
            </span>
        </div>
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">Wilayah</dt>
                <dd class="col-sm-9">
                    <span class="fw-bold" style="font-family: monospace;"><?= esc($row['id_wilayah']); ?></span>
                    <span class="text-muted ms-2"><?= esc($row['nm_sls'] ?? '-'); ?></span>
                </dd>
                <dt class="col-sm-3">Kd KRT</dt>
                <dd class="col-sm-9"><?= esc($row['kd_krt'] ?? '-'); ?></dd>
                <dt class="col-sm-3">Kd Assigment</dt>
                <dd class="col-sm-9"><?= esc($row['kd_assigment'] ?? '-'); ?></dd>
            </dl>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="<?= base_url('/assigment'); ?>" class="btn btn-link px-0">Kembali</a>
            <a href="<?= base_url('/assigment/edit/' . $row['id']); ?>" class="btn btn-outline-primary ms-auto">
                <i class="fas fa-pen me-1"></i> Edit Nama
            </a>
            <?php if ($row['kd_assigment'] === null): ?>
                <a href="<?= base_url('/assigment/match/' . $row['id']); ?>" class="btn btn-outline-success">
                    <i class="fas fa-link me-1"></i> Cocokkan
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div>
                <h3 class="card-title mb-0"><i class="fas fa-clipboard-list me-1 text-primary"></i> Catatan Perbaikan</h3>
                <div class="text-muted small mt-1"><?= count($catatan); ?> catatan</div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($catatan)): ?>
                <div class="p-3 text-muted small">Belum ada catatan perbaikan untuk assigment ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-vcenter card-table table-striped align-middle mb-0">
                        <thead class="text-center">
                            <tr>
                                <th width="8%">Kode</th>
                                <th>Uraian</th>
                                <th width="12%">Status</th>
                                <th width="22%">Jawaban</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $badge = [
                                'menunggu'   => 'bg-warning text-dark',
                                'dijawab'    => 'bg-success',
                                'belum'      => 'bg-danger',
                            ];
                            ?>
                            <?php foreach ($catatan as $cp): ?>
                                <tr>
                                    <td class="fw-bold text-danger"><?= esc($cp['kode_catatan']); ?></td>
                                    <td>
                                        <small><?= nl2br(esc($cp['catatan'])); ?></small>
                                        <small class="d-block text-muted mt-1">
                                            oleh <?= esc($cp['nm_pembuat'] ?? '-'); ?>
                                            · <?= ! empty($cp['date_created']) ? date('d/m/Y H:i', strtotime($cp['date_created'])) : '-'; ?>
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?= $badge[$cp['status']] ?? 'bg-secondary'; ?>"><?= esc($cp['status']); ?></span>
                                    </td>
                                    <td>
                                        <?php if (! empty($cp['keterangan'])): ?>
                                            <small><?= nl2br(esc($cp['keterangan'])); ?></small>
                                        <?php else: ?>
                                            <small class="text-muted">-</small>
                                        <?php endif; ?>
                                        <?php if (! empty($cp['id_konfirmator'])): ?>
                                            <small class="d-block text-muted mt-1">
                                                <?= esc($cp['nm_konfirmator'] ?? '-'); ?>
                                                · <?= ! empty($cp['date_konfirmasi']) ? date('d/m/Y H:i', strtotime($cp['date_konfirmasi'])) : '-'; ?>
                                            </small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url('/catatan-perbaikan/detail/' . (int) $cp['id']); ?>" class="btn btn-sm btn-outline-primary py-0 px-2">Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <div>
                <h3 class="card-title mb-0"><i class="fas fa-triangle-exclamation me-1 text-warning"></i> Anomali Aktif Terkait</h3>
                <div class="text-muted small mt-1"><?= count($anomali); ?> anomali</div>
            </div>
        </div>
        <div class="card-body p-0">
            <?php if (empty($anomali)): ?>
                <div class="p-3 text-muted small">Belum ada anomali aktif untuk assigment ini.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm table-vcenter card-table table-striped align-middle mb-0">
                        <thead class="text-center">
                            <tr>
                                <th width="8%">ID</th>
                                <th width="15%">Kategori</th>
                                <th>Jawaban</th>
                                <th width="15%">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($anomali as $an): ?>
                                <tr>
                                    <td><?= esc($an['id']); ?></td>
                                    <td>
                                        <small class="fw-bold"><?= esc($an['kode_anomali'] ?? ($an['id_kategori_anomali'] ?? '-')); ?></small>
                                        <?php if (! empty($an['detil_anomali'])): ?>
                                            <small class="d-block text-muted"><?= esc(mb_strimwidth((string) $an['detil_anomali'], 0, 80, '...')); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php $k = trim((string) ($an['konfirmasi'] ?? '')); ?>
                                        <?= $k !== '' ? nl2br(esc($k)) : '<span class="text-muted">-</span>'; ?>
                                    </td>
                                    <td class="small text-muted"><?= ! empty($an['date_created']) ? date('d/m/Y H:i', strtotime($an['date_created'])) : '-'; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
