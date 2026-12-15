<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid px-4 mt-4">
    <h1 class="mt-4"><?= esc($title); ?></h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item text-orange fw-bold">Catatan perbaikan KRT dari PML/Koseka untuk PPL</li>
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

    <!-- Filter: HP = accordion tertutup, desktop = terbuka -->
    <div class="card border-primary mb-3 shadow-sm">
        <div class="card-header bg-primary p-0 d-md-none" id="headingFilter">
            <h2 class="mb-0 w-100">
                <button class="btn bg-primary text-white w-100 d-flex justify-content-between align-items-center p-3 border-0 rounded-top"
                    type="button" data-bs-toggle="collapse" data-bs-target="#collapseFilter"
                    aria-expanded="false" aria-controls="collapseFilter">
                    <span class="fw-bold text-white"><i class="fas fa-filter me-2"></i>Filter Catatan Perbaikan</span>
                    <i class="fas fa-chevron-down text-white"></i>
                </button>
            </h2>
        </div>
        <div class="card-header bg-primary text-white fw-bold d-none d-md-block">
            <i class="fas fa-filter me-2"></i>Filter Catatan Perbaikan
        </div>

        <div id="collapseFilter" class="collapse d-md-block" aria-labelledby="headingFilter">
            <div class="card-body">
                <form method="GET" action="<?= current_url(); ?>" class="row g-3" id="formFilterCatatan">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Sub SLS</label>
                        <select name="fil-subsls" id="filSubSls" class="form-select form-control">
                            <option value="">-- Semua Sub SLS --</option>
                            <?php foreach ($listSubSls as $sub): ?>
                                <option value="<?= esc($sub['id_wilayah']); ?>" <?= ($filterSubSls === (string) $sub['id_wilayah']) ? 'selected' : ''; ?>>
                                    [<?= esc($sub['id_wilayah']); ?>] <?= esc($sub['nm_sls'] ?? '-'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Nama KRT</label>
                        <select name="fil-krt" id="filKrt" class="form-select form-control" <?= $filterSubSls === '' ? 'disabled' : ''; ?>>
                            <option value=""><?= $filterSubSls === '' ? '-- Pilih Sub SLS dulu --' : '-- Semua KRT --'; ?></option>
                            <?php foreach ($listKrt as $krt): ?>
                                <option value="<?= esc($krt['nm_krt']); ?>" <?= ($filterKrt === (string) $krt['nm_krt']) ? 'selected' : ''; ?>>
                                    <?= esc($krt['nm_krt']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Status Catatan</label>
                        <select name="fil-status" class="form-select form-control">
                            <option value="" <?= ($filterStatus === '') ? 'selected' : ''; ?>>Semua</option>
                            <option value="belum" <?= ($filterStatus === 'belum') ? 'selected' : ''; ?>>Belum dijawab</option>
                            <option value="sudah" <?= ($filterStatus === 'sudah') ? 'selected' : ''; ?>>Sudah dijawab</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-50">Filter</button>
                        <a href="<?= current_url(); ?>" class="btn btn-secondary w-50">Reset</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-light">
            <div>
                <i class="fas fa-clipboard-list text-primary me-1"></i> Daftar Catatan Perbaikan
                <span class="badge bg-secondary text-white ms-1"><?= count($catatan); ?> di halaman ini</span>
            </div>
            <?php if ($bolehBuat): ?>
                <a href="<?= base_url('/catatan-perbaikan/create'); ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Buat Catatan
                </a>
            <?php endif; ?>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle" width="100%" cellspacing="0">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="3%">No</th>
                            <th width="16%">Wilayah / KRT</th>
                            <th width="8%">Kode</th>
                            <th>Catatan</th>
                            <th width="10%">Status</th>
                            <th width="12%">Chat Terakhir</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($catatan)): ?>
                            <?php
                            $page = isset($_GET['page_catatan']) ? (int) $_GET['page_catatan'] : 1;
                            $no   = 1 + (($page - 1) * 15);
                            $badge = [
                                'menunggu'   => 'bg-warning text-dark',
                                'dijawab'    => 'bg-success',
                                'belum'      => 'bg-danger',
                            ];

                            // Grouping per KRT (id_assigment) agar wilayah+KRT sama digabung.
                            $groupCounts = [];
                            foreach ($catatan as $row) {
                                $key = (string) ($row['id_assigment'] ?? $row['id']);
                                $groupCounts[$key] = ($groupCounts[$key] ?? 0) + 1;
                            }
                            $processed = [];
                            ?>
                            <?php foreach ($catatan as $row): ?>
                                <?php
                                $key = (string) ($row['id_assigment'] ?? $row['id']);
                                $isFirst = ! in_array($key, $processed, true);
                                if ($isFirst) {
                                    $rowspan = $groupCounts[$key];
                                    $processed[] = $key;
                                }

                                $chatData       = ! empty($row['chat']) ? json_decode((string) $row['chat'], true) : [];
                                $hasChat        = is_array($chatData) && count($chatData) > 0;
                                $lastChat       = $hasChat ? end($chatData) : null;
                                $lastChatTime   = $lastChat['waktu'] ?? null;
                                $lastChatSender = $lastChat['email'] ?? null;
                                $showOrangeDot  = $hasChat && ($lastChatSender !== $currentUserEmail);
                                ?>
                                <tr>
                                    <td class="text-center align-middle"><?= $no++; ?></td>

                                    <?php if ($isFirst): ?>
                                        <td rowspan="<?= $rowspan; ?>" class="align-middle" style="background-color: #f8f9fa;">
                                            <div class="fw-bold mb-1" style="font-family: monospace; font-size: 13px;">
                                                <?= esc($row['nm_sls'] ?? '-'); ?><br>
                                                <span class="text-muted">(<?= esc($row['id_wilayah']); ?>)</span>
                                            </div>
                                            <hr class="my-1">
                                            <strong class="d-block"><?= esc($row['nm_krt'] ?? '-'); ?></strong>
                                            <?php if (empty($row['kd_assigment'])): ?>
                                                <span class="badge bg-orange text-orange-fg mt-1">KRT belum tertaut</span>
                                            <?php else: ?>
                                                <small class="text-muted d-block"><?= esc($row['kd_assigment']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>

                                    <td class="text-center fw-bold text-danger align-middle"><?= esc($row['kode_catatan']); ?></td>
                                    <td>
                                        <small><?= nl2br(esc($row['catatan'])); ?></small>
                                        <small class="d-block text-muted mt-1">oleh <?= esc($row['nm_pembuat'] ?? '-'); ?> · <?= !empty($row['date_created']) ? date('d/m/Y H:i', strtotime($row['date_created'])) : '-'; ?></small>
                                    </td>
                                    <td class="text-center align-middle">
                                        <span class="badge <?= $badge[$row['status']] ?? 'bg-light text-dark'; ?>">
                                            <?= esc($row['status'] !== '' ? $row['status'] : '-'); ?>
                                        </span>
                                        <?php if (!empty($row['keterangan'])): ?>
                                            <small class="d-block text-muted mt-1"><?= esc(mb_strimwidth((string) $row['keterangan'], 0, 60, '...')); ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <small><?= !empty($lastChatTime) ? date('d/m/Y H:i', strtotime($lastChatTime)) : '-'; ?></small>
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="<?= base_url('/catatan-perbaikan/detail/' . $row['id']); ?>"
                                                class="btn btn-sm btn-outline-primary" title="Lihat detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($row['status'] !== 'dijawab'): ?>
                                                <div class="btn-chat-container">
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-warning btn-open-chat"
                                                        data-id="<?= (int) $row['id']; ?>"
                                                        data-label="<?= esc(($row['nm_krt'] ?? '-') . ' / ' . ($row['kode_catatan'] ?? '')); ?>"
                                                        title="Buka chat catatan">
                                                        <i class="fas fa-comments"></i>
                                                    </button>
                                                    <?php if ($showOrangeDot): ?>
                                                        <span class="chat-badge-dot" title="Ada pesan baru"></span>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="fas fa-clipboard-check text-success fa-2x mb-2 d-block"></i>
                                    Belum ada catatan perbaikan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($pager)): ?>
                <div class="d-flex justify-content-center mt-3">
                    <?= $pager; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Chat Catatan -->
<div class="modal fade" id="modalChat" tabindex="-1" aria-labelledby="modalChatLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalChatLabel"><i class="fas fa-comments me-2"></i> Diskusi Catatan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body bg-light">
                <div class="mb-2 pb-2 border-bottom">
                    <small class="text-muted d-block">Login sebagai:</small>
                    <strong id="chatUserEmail" class="text-primary"></strong>
                    <small class="text-muted d-block mt-1" id="chatCatatanLabel"></small>
                </div>
                <div id="chatHistory" class="chat-history-container mb-3 p-2 bg-white border rounded">
                    <div class="text-center text-muted my-5" id="chatLoader">
                        <i class="fas fa-spinner fa-spin fa-2x"></i>
                        <p class="mt-2 small">Memuat percakapan...</p>
                    </div>
                </div>
                <form id="formKirimChat">
                    <input type="hidden" id="chatIdCatatan">
                    <div class="input-group">
                        <textarea id="chatPesanInput" class="form-control" rows="2" placeholder="Ketik pesan..." required></textarea>
                        <button type="submit" class="btn btn-primary" id="btnKirimChat">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                    <small class="text-muted mt-1 d-block" style="font-size: 0.7rem;">* Pesan hanya huruf, angka, titik, koma, dan tanda tanya.</small>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .chat-history-container { height: 320px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; }
    .chat-bubble { max-width: 85%; padding: 8px 12px; border-radius: 12px; font-size: 0.85rem; position: relative; word-wrap: break-word; }
    .chat-bubble.me { align-self: flex-end; background-color: #dcf8c6; border: 1px solid #c2e8a5; border-bottom-right-radius: 2px; }
    .chat-bubble.other { align-self: flex-start; background-color: #f1f0f0; border: 1px solid #e0e0e0; border-bottom-left-radius: 2px; }
    .chat-sender { font-size: 0.7rem; font-weight: bold; margin-bottom: 3px; display: block; }
    .chat-time { font-size: 0.65rem; color: #888; text-align: right; margin-top: 4px; display: block; }
    .btn-chat-container { position: relative; display: inline-block; }
    .chat-badge-dot { position: absolute; top: -4px; right: -4px; width: 12px; height: 12px; background-color: #fd7e14; border: 2px solid #ffffff; border-radius: 50%; z-index: 10; box-shadow: 0 0 4px rgba(253, 126, 20, 0.8); }
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const currentUserEmail = <?= json_encode($currentUserEmail); ?>;
    const modalChatEl = document.getElementById('modalChat');
    const modalChat = new bootstrap.Modal(modalChatEl);
    const chatHistory = document.getElementById('chatHistory');
    const chatInput = document.getElementById('chatPesanInput');
    const chatIdInput = document.getElementById('chatIdCatatan');
    const chatLoader = document.getElementById('chatLoader');
    const chatUserEmailLabel = document.getElementById('chatUserEmail');
    const chatCatatanLabel = document.getElementById('chatCatatanLabel');
    const csrfName = '<?= csrf_token() ?>';
    let csrfHash = '<?= csrf_hash() ?>';

    function escapeHtml(text) {
        if (!text) return '';
        return text.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }

    function renderChat(dataChat) {
        chatHistory.innerHTML = '';
        if (!dataChat || dataChat.length === 0) {
            chatHistory.innerHTML = '<div class="text-center text-muted my-auto"><i class="fas fa-comment-slash fa-2x mb-2"></i><p class="small">Belum ada diskusi.<br>Mulai percakapan sekarang.</p></div>';
            return;
        }
        dataChat.forEach(chat => {
            const isMe = (chat.email === currentUserEmail);
            const bubbleClass = isMe ? 'me' : 'other';
            const senderName = isMe ? 'Saya' : chat.email;
            chatHistory.innerHTML += `
                <div class="chat-bubble ${bubbleClass}">
                    <span class="chat-sender ${isMe ? 'text-success' : 'text-primary'}">${escapeHtml(senderName)}</span>
                    <div class="chat-text">${escapeHtml(chat.pesan)}</div>
                    <span class="chat-time">${escapeHtml(chat.waktu)}</span>
                </div>`;
        });
        chatHistory.scrollTop = chatHistory.scrollHeight;
    }

    document.querySelectorAll('.btn-open-chat').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.dataset.id;
            chatIdInput.value = id;
            chatCatatanLabel.textContent = this.dataset.label || '';
            chatInput.value = '';
            chatHistory.innerHTML = '';
            chatHistory.appendChild(chatLoader);
            chatLoader.style.display = 'block';
            modalChat.show();

            fetch(`<?= base_url('catatan-perbaikan/get-chat/'); ?>${id}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(r => r.json())
                .then(data => {
                    chatLoader.style.display = 'none';
                    if (data.success) {
                        chatUserEmailLabel.textContent = data.user_email;
                        renderChat(data.chat);
                    } else {
                        chatHistory.innerHTML = `<div class="text-danger text-center my-auto">${escapeHtml(data.message || 'Gagal memuat chat.')}</div>`;
                    }
                })
                .catch(() => {
                    chatLoader.style.display = 'none';
                    chatHistory.innerHTML = '<div class="text-danger text-center my-auto">Gagal memuat chat.</div>';
                });
        });
    });

    document.getElementById('formKirimChat').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = chatIdInput.value;
        const pesan = chatInput.value.trim();
        if (!pesan) return;

        const btnKirim = document.getElementById('btnKirimChat');
        btnKirim.disabled = true;
        btnKirim.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

        const formData = new URLSearchParams();
        formData.append('pesan', pesan);
        formData.append(csrfName, csrfHash);

        fetch(`<?= base_url('catatan-perbaikan/send-chat/'); ?>${id}`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: formData.toString()
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                chatInput.value = '';
                renderChat(data.chat);
                // hilangkan dot pada baris yang sedang dibuka
                const btn = document.querySelector(`.btn-open-chat[data-id="${id}"]`);
                const dot = btn ? btn.parentElement.querySelector('.chat-badge-dot') : null;
                if (dot) dot.remove();
            } else {
                alert(data.message || 'Gagal mengirim pesan.');
            }
        })
        .catch(() => alert('Terjadi kesalahan jaringan.'))
        .finally(() => {
            btnKirim.disabled = false;
            btnKirim.innerHTML = '<i class="fas fa-paper-plane"></i>';
        });
    });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const subSls = document.getElementById('filSubSls');
    const krt = document.getElementById('filKrt');
    const form = document.getElementById('formFilterCatatan');
    if (!subSls || !krt || !form) return;

    // Ganti Sub SLS harus memuat ulang daftar KRT; pilihan KRT lama tidak berlaku lagi.
    subSls.addEventListener('change', function() {
        krt.value = '';
        form.submit();
    });
});
</script>
<?= $this->endSection(); ?>
