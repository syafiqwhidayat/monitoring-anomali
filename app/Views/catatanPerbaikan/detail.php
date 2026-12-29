<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4 mt-4">
    <h1 class="mt-4"><?= esc($title); ?></h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="<?= base_url('/catatan-perbaikan'); ?>">Catatan Perbaikan</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error'); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (! empty(session('errors')) && is_array(session('errors'))): ?>
        <div class="alert alert-danger">
            <?php foreach (session('errors') as $err): ?>
                <div><?= esc($err); ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="row row-cards">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0"><i class="fas fa-clipboard-list me-1 text-primary"></i> Catatan #<?= (int) $row['id']; ?></h3>
                    <?php
                    $badge = [
                        'menunggu'   => 'bg-warning text-dark',
                        'dijawab'    => 'bg-success',
                        'belum'      => 'bg-danger',
                    ];
                    ?>
                    <span class="badge <?= $badge[$row['status']] ?? 'bg-secondary'; ?>"><?= esc($row['status']); ?></span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Wilayah</dt>
                        <dd class="col-sm-9">
                            <span class="fw-bold" style="font-family: monospace; color:#0369A1;"><?= esc($row['id_wilayah']); ?></span>
                            <span class="text-muted ms-2"><?= esc($row['nm_sls'] ?? '-'); ?></span>
                        </dd>
                        <dt class="col-sm-3">KRT</dt>
                        <dd class="col-sm-9">
                            <?= esc($row['nm_krt'] ?? '-'); ?>
                            <?php if (empty($row['kd_assigment'])): ?>
                                <span class="badge bg-orange text-orange-fg ms-1">Unmatch</span>
                                <small class="text-muted d-block">KRT belum tertaut (menunggu import/matching).</small>
                                <?php if (! empty($bolehKelolaAssigment)): ?>
                                    <a href="<?= base_url('/assigment/match/' . (int) $row['id_assigment']); ?>" class="btn btn-sm btn-outline-success mt-2">
                                        <i class="fas fa-link me-1"></i> Pasangkan ke KRT sistem
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="badge bg-info text-dark ms-1">Match</span>
                                <small class="text-muted d-block"><?= esc($row['kd_assigment']); ?></small>
                            <?php endif; ?>
                        </dd>
                        <dt class="col-sm-3">Kode catatan</dt>
                        <dd class="col-sm-9 fw-bold text-danger"><?= esc($row['kode_catatan']); ?></dd>
                        <dt class="col-sm-3">Uraian</dt>
                        <dd class="col-sm-9"><?= nl2br(esc($row['catatan'])); ?></dd>
                        <dt class="col-sm-3">Pembuat</dt>
                        <dd class="col-sm-9">
                            <?= esc($row['nm_pembuat'] ?? '-'); ?>
                            <small class="text-muted d-block"><?= !empty($row['date_created']) ? date('d/m/Y H:i', strtotime($row['date_created'])) : '-'; ?></small>
                        </dd>
                        <?php if (! empty($row['id_konfirmator'])): ?>
                            <dt class="col-sm-3">Konfirmator</dt>
                            <dd class="col-sm-9">
                                <?= esc($row['nm_konfirmator'] ?? '-'); ?>
                                <small class="text-muted d-block"><?= !empty($row['date_konfirmasi']) ? date('d/m/Y H:i', strtotime($row['date_konfirmasi'])) : '-'; ?></small>
                            </dd>
                            <dt class="col-sm-3">Keterangan</dt>
                            <dd class="col-sm-9"><?= nl2br(esc($row['keterangan'] ?? '-')); ?></dd>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            <?php if ($bolehEdit): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header"><h3 class="card-title mb-0"><i class="fas fa-pen me-1 text-primary"></i> Edit Catatan</h3></div>
                    <div class="card-body">
                        <form method="POST" action="<?= base_url('/catatan-perbaikan/update/' . $row['id']); ?>">
                            <?= csrf_field(); ?>
                            <div class="mb-3">
                                <label for="editKodeCatatan" class="form-label fw-bold">Kode catatan</label>
                                <input type="text" name="kode_catatan" id="editKodeCatatan" class="form-control"
                                    value="<?= old('kode_catatan', $row['kode_catatan']); ?>" maxlength="50" required>
                            </div>
                            <div class="mb-3">
                                <label for="editUraian" class="form-label fw-bold">Uraian</label>
                                <textarea name="catatan" id="editUraian" rows="4" class="form-control" required><?= old('catatan', $row['catatan']); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($bolehKonfirmasi): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-warning text-dark"><strong><i class="fas fa-check me-1"></i> Konfirmasi Catatan</strong></div>
                    <div class="card-body">
                        <form method="POST" action="<?= base_url('/catatan-perbaikan/konfirmasi/' . $row['id']); ?>">
                            <?= csrf_field(); ?>
                            <div class="mb-3">
                                <label for="status" class="form-label fw-bold">Status</label>
                                <?php $statusForm = old('status', in_array($row['status'], ['dijawab', 'belum'], true) ? $row['status'] : 'dijawab'); ?>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="dijawab" <?= $statusForm === 'dijawab' ? 'selected' : ''; ?>>dijawab</option>
                                    <option value="belum" <?= $statusForm === 'belum' ? 'selected' : ''; ?>>belum (kurang puas)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                                <textarea name="keterangan" id="keterangan" rows="3" class="form-control"
                                    maxlength="5000" placeholder="Alasan status ini"><?= old('keterangan', $row['keterangan'] ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-1"></i> Simpan Konfirmasi
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

        </div>

        <div class="col-lg-5">
            <?php $chatDitutup = ($row['status'] === 'dijawab'); ?>
            <div class="card shadow-sm mb-4">
                <div class="card-header" style="border-bottom:2px solid #0369A1;">
                    <strong><i class="fas fa-comments me-1"></i> Diskusi Catatan</strong>
                </div>
                <div class="card-body bg-light">
                    <?php if ($chatDitutup): ?>
                        <div class="alert alert-success py-2 small mb-2">
                            <i class="fas fa-lock me-1"></i> Diskusi ditutup karena catatan sudah dijawab.
                        </div>
                    <?php endif; ?>
                    <div class="mb-2 pb-2 border-bottom">
                        <small class="text-muted d-block">Login sebagai:</small>
                        <strong id="chatUserEmail" class="text-primary"></strong>
                        <?php if (! $chatDitutup && ! $bolehKirimChat): ?>
                            <small class="text-muted d-block mt-1">Anda hanya dapat membaca percakapan.</small>
                        <?php endif; ?>
                    </div>
                    <div id="chatContainer" style="height: 320px; overflow-y: auto;" class="d-flex flex-column gap-2 p-2">
                        <div class="text-center py-4"><i class="fas fa-spinner fa-spin"></i> Memuat chat...</div>
                    </div>
                </div>
                <?php if ($bolehKirimChat && ! $chatDitutup): ?>
                    <div class="card-footer">
                        <form id="formSendChat">
                            <input type="hidden" id="chatIdCatatan" value="<?= (int) $row['id']; ?>">
                            <div class="input-group">
                                <input type="text" id="chatInputPesan" class="form-control"
                                    placeholder="Ketik pesan (huruf, angka, ., , ?)"
                                    pattern="[a-zA-Z0-9\s.,?]+"
                                    title="Hanya diperbolehkan huruf, angka, titik, koma, dan tanda tanya."
                                    required>
                                <button type="submit" class="btn btn-primary" id="btnSendChat">
                                    <i class="fas fa-paper-plane"></i> Kirim
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = '<?= csrf_token(); ?>';
        const csrfHash = '<?= csrf_hash(); ?>';
        const chatContainer = document.getElementById('chatContainer');
        const chatUserEmail = document.getElementById('chatUserEmail');
        const chatInputPesan = document.getElementById('chatInputPesan');
        let currentUserEmail = '';

        fetch('<?= base_url('catatan-perbaikan/get-chat/' . (int) $row['id']); ?>', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    currentUserEmail = data.user_email;
                    chatUserEmail.textContent = currentUserEmail;
                    renderChatBubbles(data.chat);
                } else {
                    chatContainer.innerHTML = '<div class="text-center text-danger py-4"><small>' + (data.message || 'Gagal memuat chat.') + '</small></div>';
                }
            })
            .catch(() => {
                chatContainer.innerHTML = '<div class="text-center text-danger py-4"><small>Gagal memuat chat.</small></div>';
            });

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(ch) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[ch];
            });
        }

        function renderChatBubbles(chatList) {
            chatContainer.innerHTML = '';
            if (!chatList || chatList.length === 0) {
                chatContainer.innerHTML = '<div class="text-center text-muted my-auto"><small>Belum ada percakapan.</small></div>';
                return;
            }

            chatList.forEach(item => {
                const isMe = item.email === currentUserEmail;
                const bubbleHtml = `
                <div class="d-flex flex-column ${isMe ? 'align-items-end' : 'align-items-start'}">
                    <small class="text-muted" style="font-size: 10px;">${escapeHtml(item.email)} - ${escapeHtml(item.waktu ?? '')}</small>
                    <div class="p-2 rounded text-break shadow-sm ${isMe ? 'bg-primary text-white' : 'bg-white text-dark border'}" style="max-width: 80%; font-size: 13px;">
                        ${escapeHtml(item.pesan)}
                    </div>
                </div>
            `;
                chatContainer.insertAdjacentHTML('beforeend', bubbleHtml);
            });
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }

        if (chatInputPesan) {
            chatInputPesan.addEventListener('input', function() {
                this.value = this.value.replace(/[^a-zA-Z0-9\s.,?]/g, '');
            });

            document.getElementById('formSendChat').addEventListener('submit', function(e) {
                e.preventDefault();
                const pesan = chatInputPesan.value.trim();
                if (!pesan) return;

                const btnSend = document.getElementById('btnSendChat');
                btnSend.disabled = true;

                const formData = new FormData();
                formData.append('pesan', pesan);
                formData.append(csrfToken, csrfHash);

                fetch('<?= base_url('catatan-perbaikan/send-chat/' . (int) $row['id']); ?>', {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    })
                    .then(res => res.json())
                    .then(data => {
                        btnSend.disabled = false;
                        if (data.success) {
                            chatInputPesan.value = '';
                            renderChatBubbles(data.chat);
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(() => {
                        btnSend.disabled = false;
                        alert('Gagal mengirim pesan.');
                    });
            });
        }
    });
</script>
<?= $this->endSection(); ?>
