<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4 mt-4">
    <h1 class="mt-4"><?= esc($title); ?></h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item text-orange fw-bold">Kelola nama KRT dan cocokkan KRT Unmatch ke KRT Match</li>
    </ol>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= esc(session()->getFlashdata('success')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= esc(session()->getFlashdata('error')); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="card-title mb-0">Filter</h3>
                <div class="text-muted small">Saring daftar assigment</div>
            </div>
            <button class="btn btn-sm btn-outline-secondary d-md-none app-filter-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#filterBodyAssigment" aria-expanded="false" aria-controls="filterBodyAssigment">
                <i class="bi bi-funnel me-1"></i>Tampilkan Filter
            </button>
        </div>
        <div id="filterBodyAssigment" class="collapse app-filter-collapse">
        <div class="card-body">
            <form action="<?= base_url('/assigment'); ?>" method="get">
                <div class="row g-2 align-items-end">
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label small text-muted fw-medium mb-1">Wilayah</label>
                        <select name="wilayah" class="form-select bg-light border-0">
                            <option value="">Semua Wilayah</option>
                            <?php foreach ($wilayah as $wil): ?>
                                <option value="<?= esc($wil['id_wilayah']); ?>" <?= (string) $wil['id_wilayah'] === $filterWilayah ? 'selected' : ''; ?>>
                                    [<?= esc($wil['id_wilayah']); ?>] <?= esc($wil['nm_sls'] ?? '-'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-sm-6 col-md-3">
                        <label class="form-label small text-muted fw-medium mb-1">Status</label>
                        <select name="status" class="form-select bg-light border-0">
                            <option value="">Semua Status</option>
                            <option value="match" <?= $status === 'match' ? 'selected' : ''; ?>>Match</option>
                            <option value="unmatch" <?= $status === 'unmatch' ? 'selected' : ''; ?>>Unmatch</option>
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-4">
                        <label class="form-label small text-muted fw-medium mb-1">Cari Nama / Kode</label>
                        <input type="text" name="q" value="<?= esc($q); ?>" class="form-control bg-light border-0"
                            placeholder="Nama KRT, kd_krt, atau kd_assigment">
                    </div>
                    <div class="col-sm-12 col-md-2 text-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Terapkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="card-title mb-0"><i class="fas fa-address-book text-primary me-1"></i> Daftar Assigment (KRT)</h3>
                <div class="text-muted small"><?= count($rows); ?> data di halaman ini</div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-vcenter card-table table-hover align-middle">
                <thead class="text-center">
                        <tr>
                            <th width="3%">No</th>
                            <th width="16%">Wilayah</th>
                            <th>KRT</th>
                            <th width="14%">Kd Assigment</th>
                            <th width="9%">Status</th>
                            <th width="8%">Catatan</th>
                            <th width="8%">Anomali</th>
                            <th width="13%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (! empty($rows)): ?>
                            <?php
                            $page = isset($_GET['page_assigment']) ? max(1, (int) $_GET['page_assigment']) : 1;
                            $no   = 1 + (($page - 1) * 20);
                            ?>
                            <?php foreach ($rows as $row): ?>
                                <?php $isMatch = $row['kd_assigment'] !== null; ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td>
                                        <div class="fw-bold" style="font-family: monospace; color:#0369A1;"><?= esc($row['id_wilayah']); ?></div>
                                        <small class="text-muted"><?= esc($row['nm_sls'] ?? '-'); ?></small>
                                    </td>
                                    <td>
                                        <strong style="color:#0369A1;"><?= esc($row['nm_krt'] ?? '-'); ?></strong>
                                        <?php if (! empty($row['kd_krt'])): ?>
                                            <small class="text-muted d-block font-monospace">kd_krt: <?= esc($row['kd_krt']); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?= $isMatch ? esc($row['kd_assigment']) : '<span class="text-muted">-</span>'; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge <?= $isMatch ? '' : ''; ?>" style="background-color: <?= $isMatch ? '#94C11F' : '#EE8911'; ?>; color:#fff;">
                                            <?= $isMatch ? 'Match' : 'Unmatch'; ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php $jCat = (int) $row['jml_catatan']; ?>
                                        <span class="badge" style="<?= $jCat > 0 ? 'background-color:#0369A1;color:#fff;' : 'background-color:#f1f5f9;color:#64748b;' ?>"><?= $jCat; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <?php $jAn = (int) $row['jml_anomali']; ?>
                                        <span class="badge" style="<?= $jAn > 0 ? 'background-color:#EE8911;color:#fff;' : 'background-color:#f1f5f9;color:#64748b;' ?>"><?= $jAn; ?></span>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a href="<?= base_url('/assigment/detail/' . $row['id']); ?>" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                        <a href="<?= base_url('/assigment/edit/' . $row['id']); ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-pen"></i> Edit
                                        </a>
                                        <?php if (! $isMatch): ?>
                                            <a href="<?= base_url('/assigment/match/' . $row['id']); ?>" class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-link"></i> Cocokkan
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="fas fa-address-book text-secondary fa-2x mb-2 d-block"></i>
                                    Tidak ada assigment yang cocok dengan filter.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
        </div>

        <?php if (! empty($pager)): ?>
            <div class="card-footer d-flex justify-content-center">
                <?= $pager; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>
