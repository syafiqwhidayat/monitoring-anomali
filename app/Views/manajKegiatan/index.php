<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4 mt-4">
    <h1 class="mt-4"><?= esc($title); ?></h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item text-orange fw-bold">Kelola daftar kegiatan (hanya superadmin / admin provinsi)</li>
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

    <div class="card mb-4 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h3 class="card-title mb-0"><i class="fas fa-list text-primary me-1"></i> Daftar Kegiatan</h3>
            </div>
            <a href="<?= base_url('/manajemen-kegiatan/create'); ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Kegiatan
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-vcenter card-table table-hover align-middle">
                    <thead class="text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="12%">Kode</th>
                            <th>Nama Kegiatan</th>
                            <th>Detil</th>
                            <th width="8%">RT</th>
                            <th width="10%">Level Wilayah</th>
                            <th width="8%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($listKegiatan)): ?>
                            <?php $no = 1 + (($currentPage - 1) * $perPage); ?>
                            <?php foreach ($listKegiatan as $row): ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="fw-bold" style="font-family: monospace;"><?= esc($row['kode_kegiatan'] ?? '-'); ?></td>
                                    <td>
                                        <strong><?= esc($row['nama_kegiatan'] ?? '-'); ?></strong>
                                        <?php if ((int) session('aktif_kegiatan') === (int) $row['id']): ?>
                                            <span class="badge bg-success ms-1">Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><small><?= esc($row['detil_kegiatan'] ?? '-'); ?></small></td>
                                    <td class="text-center">
                                        <?= ((int) ($row['is_rt'] ?? 0) === 1)
                                            ? '<span class="badge" style="background-color:#94C11F;color:#fff;">Ya</span>'
                                            : '<span class="badge bg-secondary-lt text-secondary">Tidak</span>'; ?>
                                    </td>
                                    <td class="text-center"><?= esc($row['level_wilayah'] ?? '-'); ?></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('/manajemen-kegiatan/edit/' . $row['id']); ?>" class="btn btn-sm btn-outline-primary" title="Edit kegiatan">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">Belum ada kegiatan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($pager)): ?>
                <div class="d-flex justify-content-center mt-3">
                    <?= $pager->links('kegiatan', 'my_pager'); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
