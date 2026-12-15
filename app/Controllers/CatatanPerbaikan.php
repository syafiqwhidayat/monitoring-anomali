<?php

namespace App\Controllers;

use App\Models\CatatanPerbaikanModel;
use Config\Database;
use Config\Services;

class CatatanPerbaikan extends BaseController
{
    private CatatanPerbaikanModel $catatanModel;
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->catatanModel = new CatatanPerbaikanModel();
        $this->db           = Database::connect();
    }

    public function index()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();
        $peran      = $this->catatanModel->getPeran($idKegiatan, $idUser);

        $filterSubSls = trim((string) ($this->request->getGet('fil-subsls') ?? ''));
        $filterKrt    = trim((string) ($this->request->getGet('fil-krt') ?? ''));
        $filterStatus = trim((string) ($this->request->getGet('fil-status') ?? ''));
        if (! in_array($filterStatus, ['', 'sudah', 'belum'], true)) {
            $filterStatus = '';
        }

        $builder = $this->db->table('catatan_perbaikan cp')
            ->select('cp.id, cp.id_assigment, cp.kode_catatan, cp.catatan, cp.status, cp.keterangan, cp.chat, cp.date_created,
                s.id_wilayah, s.nm_krt, s.kd_assigment, w.nm_sls, u.name AS nm_pembuat')
            ->join('assigment s', 's.id = cp.id_assigment')
            ->join('wilayah w', 'w.id = s.id_wilayah', 'left')
            ->join('users u', 'u.id = cp.id_pembuat', 'left')
            ->where('s.id_kegiatan', $idKegiatan);

        // Petugas (termasuk mitra tanpa penugasan) hanya melihat wilayah tugasnya;
        // admin/operator organik tanpa peran boleh melihat semua.
        if ($peran !== [] || session('aktif_role') === 'mitra') {
            $wilayah = $this->wilayahPetugas($idKegiatan, $idUser);
            if ($wilayah === []) {
                $builder->where('1 = 0', null, false);
                $filterSubSls = '';
            } else {
                $builder->whereIn('s.id_wilayah', $wilayah);
                if ($filterSubSls !== '' && ! in_array($filterSubSls, $wilayah, true)) {
                    $filterSubSls = ''; // jangan tembus ke wilayah luar tugas
                }
            }
        }

        if ($filterSubSls !== '') {
            $builder->where('s.id_wilayah', $filterSubSls);
        }

        $listKrt = $this->listKrt($idKegiatan, $filterSubSls);
        if ($filterKrt !== '' && ! in_array($filterKrt, array_column($listKrt, 'nm_krt'), true)) {
            $filterKrt = ''; // nama itu bukan bagian dari sub SLS terpilih
        }
        if ($filterKrt !== '') {
            $builder->where('s.nm_krt', $filterKrt);
        }

        if ($filterStatus === 'belum') {
            $builder->whereIn('cp.status', ['menunggu', 'belum']);
        } elseif ($filterStatus === 'sudah') {
            $builder->where('cp.status', 'dijawab');
        }

        $allData = $builder->get()->getResultArray();

        // Urut: catatan pertama dibuat di atas; jika ada chat, urutkan juga by chat terakhir asc.
        usort($allData, static function ($a, $b): int {
            $chatA = ! empty($a['chat']) ? json_decode((string) $a['chat'], true) : [];
            $chatB = ! empty($b['chat']) ? json_decode((string) $b['chat'], true) : [];
            $lastA = (is_array($chatA) && ! empty($chatA)) ? (end($chatA)['waktu'] ?? '') : '';
            $lastB = (is_array($chatB) && ! empty($chatB)) ? (end($chatB)['waktu'] ?? '') : '';
            $cmp = strcmp((string) ($a['date_created'] ?? ''), (string) ($b['date_created'] ?? ''));
            if ($cmp !== 0) {
                return $cmp;
            }
            return strcmp($lastA, $lastB);
        });

        $perPage = 15;
        $page    = max(1, (int) ($this->request->getGet('page_catatan') ?? 1));
        $total   = count($allData);
        $rows    = array_slice($allData, ($page - 1) * $perPage, $perPage);

        $pager = Services::pager();
        $currentUserEmail = session('email') ?? (function_exists('auth') && auth()->user() ? auth()->user()->email : '');

        return view('catatanPerbaikan/list', [
            'title'            => 'Catatan Perbaikan',
            'catatan'          => $rows,
            'pager'            => $pager->makeLinks($page, $perPage, $total, 'my_pager', 0, 'catatan'),
            'bolehBuat'        => $this->catatanModel->bolehBuat($idKegiatan, $idUser),
            'peran'            => $peran,
            'filterSubSls'     => $filterSubSls,
            'filterKrt'        => $filterKrt,
            'filterStatus'     => $filterStatus,
            'listSubSls'       => $this->listSubSls($idKegiatan, $idUser, $peran),
            'listKrt'          => $listKrt,
            'currentUserEmail' => $currentUserEmail,
        ]);
    }

    public function create()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->catatanModel->bolehBuat($idKegiatan, $idUser)) {
            return redirect()->to('/catatan-perbaikan')
                ->with('error', 'Hanya PML/Koseka yang ditugaskan pada kegiatan ini yang boleh membuat catatan.');
        }

        return view('catatanPerbaikan/form', [
            'title'   => 'Buat Catatan Perbaikan',
            'wilayah' => $this->wilayahPembuat($idKegiatan, $idUser),
        ]);
    }

    public function store()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->catatanModel->bolehBuat($idKegiatan, $idUser)) {
            return redirect()->to('/catatan-perbaikan')
                ->with('error', 'Hanya PML/Koseka yang ditugaskan pada kegiatan ini yang boleh membuat catatan.');
        }

        if (! $this->validate([
            'id_wilayah'   => 'required|max_length[16]',
            'nm_krt'       => 'required|max_length[255]',
            'kode_catatan' => 'required|max_length[50]',
            'catatan'      => 'required',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $idWilayah = trim((string) $this->request->getPost('id_wilayah'));
        $nmKrt     = trim((string) $this->request->getPost('nm_krt'));
        $kode      = trim((string) $this->request->getPost('kode_catatan'));
        $catatan   = trim((string) $this->request->getPost('catatan'));

        // Batas kepercayaan: wilayah harus benar-benar tugas PML/Koseka ini.
        $wilayahBoleh = array_column($this->wilayahPembuat($idKegiatan, $idUser), 'id_wilayah');
        if (! in_array($idWilayah, array_map('strval', $wilayahBoleh), true)) {
            return redirect()->back()->withInput()
                ->with('error', 'Wilayah itu bukan tugas Anda pada kegiatan aktif.');
        }

        $this->db->transStart();

        $assigment = $this->catatanModel->pastikanAssigment($idKegiatan, $idWilayah, $nmKrt);
        if ($assigment['id'] === null) {
            $this->db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', 'Ada lebih dari satu KRT pending dengan nama itu. Gunakan nama yang membedakan atau hubungi admin.');
        }

        $this->catatanModel->insert([
            'id_assigment' => $assigment['id'],
            'id_pembuat'   => $idUser,
            'kode_catatan' => $kode,
            'catatan'      => $catatan,
            'status'       => 'menunggu',
        ]);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->withInput()
                ->with('error', 'Catatan gagal disimpan. Coba lagi.');
        }

        return redirect()->to('/catatan-perbaikan')
            ->with('success', 'Catatan perbaikan berhasil dibuat.');
    }

    /**
     * Opsi nama KRT untuk autocomplete, dibatasi ke id_wilayah tugas PML/Koseka ini.
     */
    public function searchKrt()
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->catatanModel->bolehBuat($idKegiatan, $idUser)) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Tidak berhak']);
        }

        $idWilayah = trim((string) $this->request->getGet('id_wilayah'));
        $q         = trim((string) $this->request->getGet('q'));

        $wilayahBoleh = array_column($this->wilayahPembuat($idKegiatan, $idUser), 'id_wilayah');
        if ($idWilayah === '' || ! in_array($idWilayah, array_map('strval', $wilayahBoleh), true)) {
            return $this->response->setJSON([]);
        }

        $builder = $this->db->table('assigment')
            ->select("nm_krt, MAX(CASE WHEN kd_assigment IS NOT NULL THEN 1 ELSE 0 END) AS has_kd", false)
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('nm_krt IS NOT NULL', null, false)
            ->where("TRIM(nm_krt) != ''", null, false)
            ->groupBy('nm_krt')
            ->orderBy('has_kd', 'DESC')
            ->orderBy('nm_krt', 'ASC')
            ->limit(20);

        if ($q !== '') {
            $builder->like('nm_krt', mb_substr($q, 0, 100));
        }

        $rows = $builder->get()->getResultArray();

        return $this->response->setJSON(array_map(static fn ($row) => [
            'nm_krt' => (string) $row['nm_krt'],
            'has_kd' => (int) $row['has_kd'] === 1,
        ], $rows));
    }

    /** Semua wilayah tempat user menjadi PML/PPL/Koseka pada kegiatan aktif. */
    private function wilayahPetugas(int $idKegiatan, int $idUser): array
    {
        $rows = $this->db->table('wilayah_tugas')
            ->select('id_wilayah')
            ->distinct()
            ->where('id_kegiatan', $idKegiatan)
            ->groupStart()
                ->where('id_pml', $idUser)
                ->orWhere('id_ppl', $idUser)
                ->orWhere('id_koseka', $idUser)
            ->groupEnd()
            ->get()
            ->getResultArray();

        return array_map(static fn ($row) => (string) $row['id_wilayah'], $rows);
    }

    /** Wilayah yang boleh dibuatkan catatan: hanya tugas PML/Koseka user ini. */
    private function wilayahPembuat(int $idKegiatan, int $idUser): array
    {
        return $this->db->table('wilayah_tugas wt')
            ->select('wt.id_wilayah, w.nm_sls')
            ->join('wilayah w', 'w.id = wt.id_wilayah', 'left')
            ->distinct()
            ->where('wt.id_kegiatan', $idKegiatan)
            ->groupStart()
                ->where('wt.id_pml', $idUser)
                ->orWhere('wt.id_koseka', $idUser)
            ->groupEnd()
            ->orderBy('wt.id_wilayah', 'ASC')
            ->get()
            ->getResultArray();
    }

    /** Opsi filter Sub SLS, dibatasi ke wilayah tugas bila petugas/mitra. */
    private function listSubSls(int $idKegiatan, int $idUser, array $peran): array
    {
        $builder = $this->db->table('wilayah_tugas wt')
            ->select('wt.id_wilayah, w.nm_sls')
            ->join('wilayah w', 'w.id = wt.id_wilayah', 'inner')
            ->distinct()
            ->where('wt.id_kegiatan', $idKegiatan);

        if ($peran !== [] || session('aktif_role') === 'mitra') {
            $builder->groupStart()
                ->where('wt.id_pml', $idUser)
                ->orWhere('wt.id_ppl', $idUser)
                ->orWhere('wt.id_koseka', $idUser)
            ->groupEnd();
        }

        return $builder->orderBy('wt.id_wilayah', 'ASC')->get()->getResultArray();
    }

    /** Nama KRT yang tersedia pada satu Sub SLS (untuk filter). */
    private function listKrt(int $idKegiatan, string $idWilayah): array
    {
        if ($idWilayah === '') {
            return [];
        }

        return $this->db->table('assigment')
            ->select('nm_krt')
            ->distinct()
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('nm_krt IS NOT NULL', null, false)
            ->where("TRIM(nm_krt) != ''", null, false)
            ->orderBy('nm_krt', 'ASC')
            ->get()
            ->getResultArray();
    }

    /** Detail catatan + form konfirmasi + chat. */
    public function detail($id)
    {
        $ctx = $this->konteksCatatan((int) $id);
        if ($ctx instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $ctx;
        }

        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        return view('catatanPerbaikan/detail', [
            'title'              => 'Detail Catatan Perbaikan',
            'row'                => $ctx['row'],
            'bolehEdit'          => $this->catatanModel->bolehEditCatatan($ctx['row'], $idKegiatan, $idUser),
            'bolehKonfirmasi'    => $this->catatanModel->bolehKonfirmasiCatatan($ctx['row'], $idKegiatan, $idUser),
            'bolehKirimChat'     => $this->catatanModel->bolehChatCatatan($ctx['row'], $idKegiatan, $idUser),
            'bolehKelolaAssigment' => $this->catatanModel->bolehKelolaAssigment((string) session('aktif_role'), $idKegiatan, $idUser),
        ]);
    }

    /** Simpan perubahan kode + uraian catatan oleh PML/Koseka. */
    public function update($id)
    {
        $ctx = $this->konteksCatatan((int) $id);
        if ($ctx instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $ctx;
        }

        $row        = $ctx['row'];
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->catatanModel->bolehEditCatatan($row, $idKegiatan, $idUser)) {
            return redirect()->to('/catatan-perbaikan/detail/' . $row['id'])
                ->with('error', 'Hanya PML/Koseka yang ditugaskan pada wilayah ini yang boleh mengedit catatan.');
        }

        $rules = [
            'kode_catatan' => 'required|max_length[50]',
            'catatan'      => 'required',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->catatanModel->update((int) $row['id'], [
            'kode_catatan' => trim((string) $this->request->getPost('kode_catatan')),
            'catatan'      => trim((string) $this->request->getPost('catatan')),
        ]);

        return redirect()->to('/catatan-perbaikan/detail/' . $row['id'])
            ->with('success', 'Catatan perbaikan berhasil diperbarui.');
    }

    /** Konfirmasi status catatan oleh PML/Koseka yang ditugaskan di wilayahnya. */
    public function konfirmasi($id)
    {
        $ctx = $this->konteksCatatan((int) $id);
        if ($ctx instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $ctx;
        }

        $row        = $ctx['row'];
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->catatanModel->bolehKonfirmasiCatatan($row, $idKegiatan, $idUser)) {
            return redirect()->to('/catatan-perbaikan/detail/' . $row['id'])
                ->with('error', 'Hanya PML/Koseka yang ditugaskan pada wilayah ini yang boleh konfirmasi.');
        }

        $rules = [
            'status'     => 'required|in_list[dijawab,belum]',
            'keterangan' => 'permit_empty|max_length[5000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->catatanModel->update((int) $row['id'], [
            'status'          => (string) $this->request->getPost('status'),
            'keterangan'      => trim((string) $this->request->getPost('keterangan')),
            'id_konfirmator'  => $idUser,
            'date_konfirmasi' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/catatan-perbaikan/detail/' . $row['id'])
            ->with('success', 'Konfirmasi catatan berhasil disimpan.');
    }

    /** Ambil chat catatan; admin/operator/superadmin boleh baca, petugas bertugas boleh baca. */
    public function getChat($id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $ctx = $this->konteksCatatanJson((int) $id);
        if ($ctx instanceof \CodeIgniter\HTTP\ResponseInterface) {
            return $ctx;
        }

        $chatData = ! empty($ctx['row']['chat']) ? json_decode((string) $ctx['row']['chat'], true) : [];

        return $this->response->setJSON([
            'success'    => true,
            'chat'       => is_array($chatData) ? $chatData : [],
            'user_email' => auth()->user()->email ?? 'user@bps.go.id',
        ]);
    }

    /** Kirim chat catatan; hanya PML/PPL/Koseka yang ditugaskan di wilayahnya. */
    public function sendChat($id)
    {
        if (! $this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Akses ditolak']);
        }

        $ctx = $this->konteksCatatanJson((int) $id);
        if ($ctx instanceof \CodeIgniter\HTTP\ResponseInterface) {
            return $ctx;
        }

        $row        = $ctx['row'];
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();

        if (! $this->catatanModel->bolehChatCatatan($row, $idKegiatan, $idUser)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Anda tidak berhak mengirim chat pada catatan ini.',
            ]);
        }

        $pesan     = trim((string) $this->request->getPost('pesan'));
        $userEmail = auth()->user()->email ?? 'unknown@bps.go.id';

        if ($pesan === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesan tidak boleh kosong']);
        }

        // Sama dengan Anom::sendChat agar perilaku chat konsisten.
        if (! preg_match('/^[a-zA-Z0-9\s.,?]+$/', $pesan)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Pesan hanya boleh berisi huruf, angka, titik, koma, dan tanda tanya.',
            ]);
        }

        $existingChat = ! empty($row['chat']) ? json_decode((string) $row['chat'], true) : [];
        if (! is_array($existingChat)) {
            $existingChat = [];
        }

        $existingChat[] = [
            'email' => $userEmail,
            'pesan' => $pesan,
            'waktu' => date('Y-m-d H:i:s'),
        ];

        $updated = $this->catatanModel->update((int) $row['id'], [
            'chat' => json_encode($existingChat, JSON_UNESCAPED_UNICODE),
        ]);

        return $this->response->setJSON([
            'success' => (bool) $updated,
            'chat'    => $existingChat,
            'message' => $updated ? 'Pesan terkirim' : 'Gagal menyimpan pesan',
        ]);
    }

    /**
     * Muat catatan dan pastikan user boleh melihatnya.
     * @return array{row: array}|RedirectResponse
     */
    private function konteksCatatan(int $id)
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();
        $role       = (string) session('aktif_role');
        $row        = $this->catatanModel->cariDetail($id, $idKegiatan);

        if ($row === null) {
            return redirect()->to('/catatan-perbaikan')->with('error', 'Catatan tidak ditemukan.');
        }

        if (! $this->catatanModel->bolehLihatCatatan($row, $role, $idKegiatan, $idUser)) {
            return redirect()->to(base_url('access-denied'));
        }

        return ['row' => $row];
    }

    /** Versi JSON untuk endpoint AJAX chat. */
    private function konteksCatatanJson(int $id)
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();
        $role       = (string) session('aktif_role');
        $row        = $this->catatanModel->cariDetail($id, $idKegiatan);

        if ($row === null) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Catatan tidak ditemukan.']);
        }

        if (! $this->catatanModel->bolehLihatCatatan($row, $role, $idKegiatan, $idUser)) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
        }

        return ['row' => $row];
    }

}
