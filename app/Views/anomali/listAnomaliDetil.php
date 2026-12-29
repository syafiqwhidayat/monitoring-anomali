<div id="listAnomIndividu" class="w-100 pe-1">
    <?php if (! empty($catatanTerkait)): ?>
        <div class="card border-0 mb-3 bg-white shadow-xs p-3" style="border-radius: 14px; border: 1px solid #eaf0f6 !important;">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <strong class="text-dark" style="font-size: 0.85rem;"><i class="fas fa-clipboard-list me-1 text-warning"></i> Catatan Perbaikan KRT ini</strong>
                <span class="badge bg-secondary-lt text-secondary"><?= count($catatanTerkait); ?> catatan</span>
            </div>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($catatanTerkait as $cp): ?>
                    <?php
                    $badge = ['menunggu' => 'bg-warning text-dark', 'dijawab' => 'bg-success', 'belum' => 'bg-danger'];
                    ?>
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-2 border border-light-subtle bg-light">
                        <div class="small">
                            <span class="fw-bold text-danger me-1"><?= esc($cp['kode_catatan']); ?></span>
                            <span class="text-muted">oleh <?= esc($cp['nm_pembuat'] ?? '-'); ?></span>
                            <span class="text-muted ms-1"><?= ! empty($cp['date_created']) ? date('d/m/Y H:i', strtotime($cp['date_created'])) : ''; ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge <?= $badge[$cp['status']] ?? 'bg-secondary'; ?>"><?= esc($cp['status']); ?></span>
                            <a href="<?= base_url('/catatan-perbaikan/detail/' . (int) $cp['id']); ?>" class="btn btn-sm btn-outline-primary py-0 px-2">Detail</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php foreach ($listAnom as $l): ?>
        <div class="card border-0 mb-3 bg-white shadow-xs p-3 p-md-4" style="border-radius: 14px; border: 1px solid #eaf0f6 !important;">

            <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3 gap-2 flex-wrap">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <span class="text-muted font-monospace" style="font-size: 0.75rem;">id: anom-<strong class="text-dark"><?= esc($l['id']); ?></strong></span>
                    <span class="badge bg-red-lt text-red font-monospace fw-bold px-2 py-1 rounded" style="font-size: 0.725rem;">
                        <?= esc($l['kdAnom']); ?>
                    </span>
                </div>
                <div id="feedback-<?= $l['id']; ?>" class="small fw-bold text-success" style="font-size: 0.75rem;"></div>
            </div>

            <form class="anomali-form-submit m-0">
                <input name="id" type="hidden" value="<?= $l['id']; ?>">

                <div class="row g-3">
                    <div class="col-12 col-lg-5 mb-1">
                        <label class="text-muted fw-semibold mb-1-5 d-block" style="font-size: 0.75rem;">Detil Anomali</label>
                        <div class="p-3 rounded-3 h-100" style="background-color: #fdfaf6; border-left: 4px solid #f59e0b; box-shadow: inset 0 0 4px rgba(0,0,0,0.01);">
                            <p class="mb-0 text-dark" style="font-size: 0.825rem; text-align: justify; line-height: 1.5; word-break: break-word;">
                                <?= esc($l['detilAnom']); ?>
                            </p>
                        </div>
                    </div>

                    <div class="col-12 col-lg-5 mb-1">
                        <label class="text-muted fw-semibold mb-1-5 d-block" style="font-size: 0.75rem;">Data Fasih</label>
                        <div class="p-3 rounded-3 h-100" style="background-color: #f8fafc; border-left: 4px solid #2b6af3; box-shadow: inset 0 0 4px rgba(0,0,0,0.02);">
                            <?php
                            $jsonData = json_decode($l['isi_fasih'] ?? '', true);
                            if (json_last_error() === JSON_ERROR_NONE && is_array($jsonData)):
                            ?>
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($jsonData as $key => $val): ?>
                                        <?php
                                        // Cek apakah angka dan bukan kode KBLI (jika KBLI/kode tertentu biasanya berupa string angka yang tidak ingin diberi pemisah ribuan)
                                        $isNumeric = is_numeric($val) && !preg_match('/kbli|kode|id|nik|kk/i', $key);
                                        $displayVal = $isNumeric ? number_format((float)$val, 0, ',', '.') : $val;
                                        ?>
                                        <div class="d-flex align-items-center justify-content-between p-2 rounded-2 bg-white border border-light-subtle shadow-sm">
                                            <span class="fw-semibold" style="font-size: 0.775rem; color:#0369A1;">
                                                <i class="bi bi-tag-fill me-1" style="color:#0369A1; opacity:.7;"></i><?= esc($key); ?>
                                            </span>
                                            <span class="<?= $isNumeric ? 'font-monospace fw-bold text-success bg-success-subtle' : 'fw-bold text-dark bg-light border' ?> px-2 py-1 rounded" style="font-size: 0.8rem; letter-spacing: 0.5px;">
                                                <?= esc($displayVal); ?>
                                            </span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p class="mb-0 text-dark" style="font-size: 0.825rem; text-align: justify; line-height: 1.5; word-break: break-word;">
                                    <?= esc($l['isi_fasih']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12 col-md-8 col-lg-5">
                        <label class="text-muted fw-semibold mb-1-5 d-block" style="font-size: 0.75rem;" for="konfirmasi-<?= $l['id']; ?>">Catatan Konfirmasi</label>
                        <textarea
                            id="konfirmasi-<?= $l['id']; ?>"
                            name="konfirmasi"
                            placeholder="Tuliskan alasan / justifikasi konfirmasi kebenaran data di sini..."
                            rows="3"
                            style="font-size: 0.825rem; border-radius: 8px; border: 1px solid #cbd5e1; resize: vertical;"
                            class="form-control p-2-5 text-start bg-white focus-ring"
                            aria-label="Isi Catatan Konfirmasi"><?= (old('konfirmasi')) ? old('konfirmasi') : esc($l['konfirmasi']); ?></textarea>
                    </div>

                    <div class="col-12 col-md-4 col-lg-2 d-flex flex-column justify-content-between gap-2.5">
                        <div class="mb-1">
                            <label class="text-muted fw-semibold mb-1-5 d-block" style="font-size: 0.75rem;">Status Validasi</label>
                            <div class="d-flex align-items-center bg-light p-2-5 rounded-3 w-100 justify-content-start border border-light-subtle">
                                <label class="form-check form-switch m-0 d-flex align-items-center">
                                    <input class="form-check-input" type="checkbox" name="kondisi_lapangan" value="1" <?= ($l['is_lap']) ? 'checked' : ''; ?>>
                                    <span class="form-check-label text-dark fw-bold ms-2" style="user-select: none; font-size: 0.775rem; white-space: nowrap;">
                                        Sesuai Lapangan
                                    </span>
                                </label>
                            </div>
                        </div>

                        <div class="d-grid mt-auto">
                            <button type="submit" id="submit-button" class="btn submit-button py-2 px-2 text-white fw-bold d-flex align-items-center justify-content-center gap-1 w-100 shadow-xs" style="border-radius: 8px; font-size: 0.8rem; background-color: #EE8911; border-color:#EE8911;" data-id="<?= $l['id']; ?>">
                                <i class="bi bi-pencil-square"></i>
                                Ubah Konfirmasi
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    <?php endforeach; ?>
</div>