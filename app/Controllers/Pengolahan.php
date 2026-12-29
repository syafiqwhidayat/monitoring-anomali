<?php

namespace App\Controllers;

use App\Models\PengolahanDokumenModel;
use App\Models\PengolahanJenisDokumenModel;
use App\Models\PengolahanPetugasModel;
use App\Models\UserModel;
use App\Models\WilayahModel;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Pengolahan extends BaseController
{
    public function index()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        $idKegiatan = (int) session('aktif_kegiatan');
        $this->data['title'] = 'Input Progres Pengolahan';
        $this->data['subjudul'] = 'Pengolahan';
        $this->data['kegiatan'] = $idKegiatan;
        $this->data['namaKegiatan'] = session('nama_kegiatan');
        $this->data['role'] = $role;

        try {
            $jenisModel = new PengolahanJenisDokumenModel();
            $this->data['listJenis'] = $jenisModel->listByKegiatan($idKegiatan);
        } catch (\Throwable $e) {
            $this->data['listJenis'] = [];
        }
        try {
            $petugasModel = new PengolahanPetugasModel();
            $this->data['listPetugas'] = $petugasModel
                ->select('pengolahan_petugas.id_user, users.name')
                ->join('users', 'users.id = pengolahan_petugas.id_user', 'left')
                ->where('pengolahan_petugas.id_kegiatan', $idKegiatan)
                ->orderBy('users.name', 'ASC')
                ->findAll();
        } catch (\Throwable $e) {
            $this->data['listPetugas'] = [];
        }
        try {
            $db = \Config\Database::connect();
            $rows = $db->table('wilayah_tugas wt')
                ->select('w.id, w.nm_sls')
                ->join('wilayah w', 'w.id = wt.id_wilayah', 'left')
                ->where('wt.id_kegiatan', $idKegiatan)
                ->groupBy('w.id, w.nm_sls')
                ->orderBy('w.nm_sls', 'ASC')
                ->get()->getResultArray();
            $this->data['listWilayah'] = $rows;
        } catch (\Throwable $e) {
            $this->data['listWilayah'] = [];
        }

        $idJenis = (int) ($this->request->getGet('id_jenis') ?? 0);
        $idWilayah = (string) ($this->request->getGet('id_wilayah') ?? '');
        $this->data['filterJenis'] = $idJenis;
        $this->data['filterWilayah'] = $idWilayah;
        $this->data['listDokumen'] = [];
        if ($idJenis > 0 && $idWilayah !== '') {
            try {
                $dokModel = new PengolahanDokumenModel();
                $this->data['listDokumen'] = $dokModel->listByJenisWilayah($idKegiatan, $idJenis, $idWilayah);
            } catch (\Throwable $e) {
                $this->data['listDokumen'] = [];
            }
        }

        return view('pengolahan/index', $this->data);
    }

    public function manajemen()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin'], true)) {
            return redirect()->to(base_url('pengolahan'))->with('error', 'Halaman manajemen hanya untuk admin.');
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $this->data['title'] = 'Manajemen Pengolahan';
        $this->data['subjudul'] = 'Pengolahan';
        $this->data['kegiatan'] = $idKegiatan;
        $this->data['namaKegiatan'] = session('nama_kegiatan');
        $this->data['role'] = $role;

        try {
            $jenisModel = new PengolahanJenisDokumenModel();
            $this->data['listJenis'] = $jenisModel->listByKegiatan($idKegiatan);
        } catch (\Throwable $e) {
            $this->data['listJenis'] = [];
        }
        try {
            $petugasModel = new PengolahanPetugasModel();
            $this->data['listPetugas'] = $petugasModel
                ->select('pengolahan_petugas.id, pengolahan_petugas.id_user, users.name, ai.secret as email')
                ->join('users', 'users.id = pengolahan_petugas.id_user', 'left')
                ->join('auth_identities ai', "ai.user_id = users.id AND ai.type = 'email_password'", 'left')
                ->where('pengolahan_petugas.id_kegiatan', $idKegiatan)
                ->orderBy('users.name', 'ASC')
                ->findAll();
        } catch (\Throwable $e) {
            $this->data['listPetugas'] = [];
        }
        try {
            $db = \Config\Database::connect();
            $rows = $db->table('wilayah_tugas wt')
                ->select('w.id, w.nm_sls')
                ->join('wilayah w', 'w.id = wt.id_wilayah', 'left')
                ->where('wt.id_kegiatan', $idKegiatan)
                ->groupBy('w.id, w.nm_sls')
                ->orderBy('w.nm_sls', 'ASC')
                ->get()->getResultArray();
            $this->data['listWilayah'] = $rows;
        } catch (\Throwable $e) {
            $this->data['listWilayah'] = [];
        }

        $idJenis = (int) ($this->request->getGet('edit_jenis') ?? 0);
        $idWilayah = (string) ($this->request->getGet('edit_wilayah') ?? '');
        $this->data['editJenis'] = $idJenis;
        $this->data['editWilayah'] = $idWilayah;
        $this->data['listDokumenEdit'] = [];
        if ($idJenis > 0 && $idWilayah !== '') {
            try {
                $dokModel = new PengolahanDokumenModel();
                $this->data['listDokumenEdit'] = $dokModel->listByJenisWilayah($idKegiatan, $idJenis, $idWilayah);
            } catch (\Throwable $e) {
                $this->data['listDokumenEdit'] = [];
            }
        }

        return view('pengolahan/manajemen', $this->data);
    }

    public function monitoring()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $this->data['title'] = 'Monitoring Pengolahan';
        $this->data['subjudul'] = 'Pengolahan';
        $this->data['kegiatan'] = $idKegiatan;
        $this->data['namaKegiatan'] = session('nama_kegiatan');

        $rows = [];
        try {
            $db = \Config\Database::connect();
            $rows = $db->table('pengolahan_dokumen pd')
                ->select('pd.id_jenis, pd.id_wilayah, pjd.kode, pjd.nama, w.nm_sls,
                    COUNT(*) AS total,
                    SUM(pd.diterima_sm) AS sm,
                    SUM(pd.diterima_ipds) AS ipds,
                    SUM(pd.diolah) AS diolah,
                    SUM(pd.clean) AS clean')
                ->join('pengolahan_jenis_dokumen pjd', 'pjd.id = pd.id_jenis', 'left')
                ->join('wilayah w', 'w.id = pd.id_wilayah', 'left')
                ->where('pd.id_kegiatan', $idKegiatan)
                ->groupBy('pd.id_jenis, pd.id_wilayah, pjd.kode, pjd.nama, w.nm_sls')
                ->orderBy('w.nm_sls', 'ASC')
                ->orderBy('pjd.kode', 'ASC')
                ->get()->getResultArray();
        } catch (\Throwable $e) {
            $rows = [];
        }
        foreach ($rows as &$r) {
            $total = (int) ($r['total'] ?? 0);
            $clean = (int) ($r['clean'] ?? 0);
            $r['pct_clean'] = $total > 0 ? round(($clean / $total) * 100, 1) : 0.0;
        }
        unset($r);
        $this->data['rekap'] = $rows;

        // capaian per petugas
        $capaian = ['entri' => [], 'clean' => []];
        try {
            $db = \Config\Database::connect();
            $entri = $db->table('pengolahan_dokumen pd')
                ->select('pd.id_petugas_entri as id_user, u.name, COUNT(*) as jml')
                ->join('users u', 'u.id = pd.id_petugas_entri', 'left')
                ->where('pd.id_kegiatan', $idKegiatan)
                ->where('pd.id_petugas_entri IS NOT NULL')
                ->groupBy('pd.id_petugas_entri, u.name')
                ->orderBy('jml', 'DESC')
                ->get()->getResultArray();
            $capaian['entri'] = $entri;
            $clean = $db->table('pengolahan_dokumen pd')
                ->select('pd.id_petugas_clean as id_user, u.name, COUNT(*) as jml')
                ->join('users u', 'u.id = pd.id_petugas_clean', 'left')
                ->where('pd.id_kegiatan', $idKegiatan)
                ->where('pd.id_petugas_clean IS NOT NULL')
                ->groupBy('pd.id_petugas_clean, u.name')
                ->orderBy('jml', 'DESC')
                ->get()->getResultArray();
            $capaian['clean'] = $clean;
        } catch (\Throwable $e) {
            $capaian = ['entri' => [], 'clean' => []];
        }
        $this->data['capaianPetugas'] = $capaian;

        return view('pengolahan/monitoring', $this->data);
    }

    public function storeJenis()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin'], true)) {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $kode = trim((string) $this->request->getPost('kode'));
        $nama = trim((string) $this->request->getPost('nama'));
        $jumlahMaks = (int) $this->request->getPost('jumlah_maks');
        if ($kode === '' || $nama === '' || $jumlahMaks < 1) {
            return redirect()->back()->with('error', 'Kode, nama, dan jumlah maksimal wajib diisi (>=1).');
        }
        try {
            $m = new PengolahanJenisDokumenModel();
            $exists = $m->where('id_kegiatan', $idKegiatan)->where('kode', $kode)->first();
            if ($exists) {
                return redirect()->back()->with('error', 'Kode "' . $kode . '" sudah dipakai untuk kegiatan ini.');
            }
            $m->insert([
                'id_kegiatan' => $idKegiatan,
                'kode' => $kode,
                'nama' => $nama,
                'jumlah_maks' => $jumlahMaks,
                'id_pembuat' => (int) auth()->id(),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan jenis. Periksa koneksi/tabel atau data duplikat.');
        }
        return redirect()->back()->with('success', 'Jenis dokumen ditambahkan.');
    }

    public function storePetugas()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin'], true)) {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $email = trim((string) $this->request->getPost('email'));
        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect()->back()->with('error', 'Email petugas tidak valid.');
        }
        try {
            $db = \Config\Database::connect();
            $row = $db->table('auth_identities')
                ->select('user_id')
                ->where('type', 'email_password')
                ->where('secret', $email)
                ->get()->getRowArray();
            if (! $row || empty($row['user_id'])) {
                return redirect()->back()->with('error', 'User dengan email tersebut tidak ditemukan.');
            }
            $idUser = (int) $row['user_id'];
            $m = new PengolahanPetugasModel();
            $m->insert([
                'id_kegiatan' => $idKegiatan,
                'id_user' => $idUser,
                'id_pembuat' => (int) auth()->id(),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan petugas (mungkin sudah terdaftar).');
        }
        return redirect()->back()->with('success', 'Petugas pengolahan ditambahkan.');
    }

    public function deletePetugas()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin'], true)) {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $id = (int) $this->request->getPost('id');
        if ($id < 1) {
            return redirect()->back()->with('error', 'Data tidak valid.');
        }
        try {
            $m = new PengolahanPetugasModel();
            $m->where('id', $id)->where('id_kegiatan', $idKegiatan)->delete();
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menghapus petugas.');
        }
        return redirect()->back()->with('success', 'Petugas dihapus.');
    }

    public function generateSampel()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if ($role === 'mitra') {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $idJenis = (int) $this->request->getPost('id_jenis');
        $idWilayah = (string) $this->request->getPost('id_wilayah');
        $n = (int) $this->request->getPost('n');
        if ($idJenis < 1 || $idWilayah === '' || $n < 1) {
            return redirect()->back()->with('error', 'Pilih jenis, wilayah, dan isi N >= 1.');
        }
        try {
            $jenisModel = new PengolahanJenisDokumenModel();
            $jenis = $jenisModel->find($idJenis);
            if (! $jenis || (int) $jenis['id_kegiatan'] !== $idKegiatan) {
                return redirect()->back()->with('error', 'Jenis tidak valid.');
            }
            if ($n > (int) $jenis['jumlah_maks']) {
                return redirect()->back()->with('error', 'N tidak boleh melebihi jumlah maksimal (' . (int) $jenis['jumlah_maks'] . ').');
            }
            $dokModel = new PengolahanDokumenModel();
            $inserted = $dokModel->generateSampel($idKegiatan, $idJenis, (int) $jenis['jumlah_maks'], $idWilayah, $n, (int) auth()->id());
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal generate sampel.');
        }
        return redirect()->back()->with('success', 'Generate selesai. Ditambahkan: ' . $inserted . ' sampel.');
    }

    public function tambahSampel()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if ($role === 'mitra') {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $idJenis = (int) $this->request->getPost('id_jenis');
        $idWilayah = (string) $this->request->getPost('id_wilayah');
        $noSampel = (int) $this->request->getPost('no_sampel');
        if ($idJenis < 1 || $idWilayah === '' || $noSampel < 1) {
            return redirect()->back()->with('error', 'Data tidak lengkap.');
        }
        try {
            $dokModel = new PengolahanDokumenModel();
            $ok = $dokModel->tambahSampelSatuan($idKegiatan, $idJenis, $idWilayah, $noSampel, [
                'no_bangunan' => $this->request->getPost('no_bangunan'),
                'no_rt' => $this->request->getPost('no_rt'),
                'nama_krt' => $this->request->getPost('nama_krt'),
                'id_pembuat' => (int) auth()->id(),
            ]);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menambah sampel (mungkin no_sampel sudah ada).');
        }
        if (! $ok) {
            return redirect()->back()->with('error', 'Gagal menambah sampel (mungkin no_sampel sudah ada).');
        }
        return redirect()->back()->with('success', 'Sampel ditambahkan.');
    }

    public function uploadSampel()
    {
        if (! $this->bolehAksesPengolahan()) {
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin'], true)) {
            return redirect()->back()->with('error', 'Tidak diizinkan.');
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $idJenis = (int) $this->request->getPost('id_jenis');
        if ($idJenis < 1) {
            return redirect()->back()->with('error', 'Pilih jenis dokumen.');
        }
        $file = $this->request->getFile('file_sampel');
        if (! $file || ! $file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }
        $ext = strtolower($file->getExtension());
        if (! in_array($ext, ['xlsx', 'xls'], true)) {
            return redirect()->back()->with('error', 'File harus .xlsx atau .xls.');
        }
        try {
            $spreadsheet = IOFactory::load($file->getTempName());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);
            if (count($rows) < 2) {
                return redirect()->back()->with('error', 'File kosong atau tidak ada data.');
            }
            $headerRow = array_shift($rows);
            $colMap = [];
            foreach ($headerRow as $col => $val) {
                $key = strtolower(trim((string) $val));
                $colMap[$key] = $col;
            }
            if (! isset($colMap['idsubsls']) || ! isset($colMap['nama_krt'])) {
                return redirect()->back()->with('error', 'Header wajib: idsubsls, nama_krt (dan opsional: nomor_bangunan, nomor_ruta).');
            }
            $db = \Config\Database::connect();
            $wilRows = $db->table('wilayah_tugas wt')->select('wt.id_wilayah')->where('wt.id_kegiatan', $idKegiatan)->get()->getResultArray();
            $validWil = [];
            foreach ($wilRows as $wr) {
                $validWil[(string) $wr['id_wilayah']] = true;
            }
            $dokModel = new PengolahanDokumenModel();
            $inserted = 0;
            $skipped = 0;
            $maxNoByWil = [];
            foreach ($rows as $r) {
                $idsubsls = trim((string) ($r[$colMap['idsubsls']] ?? ''));
                $namaKrt = trim((string) ($r[$colMap['nama_krt']] ?? ''));
                if ($idsubsls === '' || $namaKrt === '') {
                    $skipped++;
                    continue;
                }
                if (! isset($validWil[$idsubsls])) {
                    $skipped++;
                    continue;
                }
                if (! isset($maxNoByWil[$idsubsls])) {
                    $maxRow = $dokModel->selectMax('no_sampel', 'mx')
                        ->where('id_kegiatan', $idKegiatan)->where('id_jenis', $idJenis)->where('id_wilayah', $idsubsls)
                        ->first();
                    $maxNoByWil[$idsubsls] = (int) ($maxRow['mx'] ?? 0);
                }
                $maxNoByWil[$idsubsls]++;
                $noSampel = $maxNoByWil[$idsubsls];
                $noBangunan = isset($colMap['nomor_bangunan']) ? trim((string) ($r[$colMap['nomor_bangunan']] ?? '')) : '';
                $noRuta = isset($colMap['nomor_ruta']) ? trim((string) ($r[$colMap['nomor_ruta']] ?? '')) : '';
                $ok = $dokModel->insert([
                    'id_kegiatan' => $idKegiatan,
                    'id_jenis' => $idJenis,
                    'id_wilayah' => $idsubsls,
                    'no_sampel' => $noSampel,
                    'no_bangunan' => $noBangunan !== '' ? $noBangunan : null,
                    'no_rt' => $noRuta !== '' ? $noRuta : null,
                    'nama_krt' => $namaKrt,
                    'id_pembuat' => (int) auth()->id(),
                ]);
                if ($ok) {
                    $inserted++;
                } else {
                    $skipped++;
                }
            }
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal membaca/upload file: ' . $e->getMessage());
        }
        return redirect()->back()->with('success', "Upload selesai. Ditambahkan: {$inserted}, dilewati: {$skipped}.");
    }

    public function updateSampel()
    {
        $isAjax = $this->request->isAJAX();
        if (! $this->bolehAksesPengolahan()) {
            if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => 'Akses ditolak.']);
            return redirect()->to(base_url('access-denied'));
        }
        $role = (string) session('aktif_role');
        if (! in_array($role, ['superadmin', 'admin'], true)) {
            $msg = 'Tidak diizinkan.';
            if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => $msg]);
            return redirect()->back()->with('error', $msg);
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $id = (int) $this->request->getPost('id');
        if ($id < 1) {
            $msg = 'Data tidak valid.';
            if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => $msg]);
            return redirect()->back()->with('error', $msg);
        }
        $data = [
            'no_bangunan' => trim((string) $this->request->getPost('no_bangunan')) ?: null,
            'no_rt' => trim((string) $this->request->getPost('no_rt')) ?: null,
            'nama_krt' => trim((string) $this->request->getPost('nama_krt')) ?: null,
            'id_pengubah' => (int) auth()->id(),
        ];
        try {
            $dokModel = new PengolahanDokumenModel();
            $dokModel->where('id', $id)->where('id_kegiatan', $idKegiatan)->set($data)->update();
        } catch (\Throwable $e) {
            $msg = 'Gagal mengupdate data sampel.';
            if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => $msg]);
            return redirect()->back()->with('error', $msg);
        }
        $msg = 'Data sampel diperbarui.';
        if ($isAjax) return $this->response->setJSON(['ok' => true, 'msg' => $msg]);
        return redirect()->back()->with('success', $msg);
    }

    public function toggleStatus()
    {
        $isAjax = $this->request->isAJAX();
        if (! $this->bolehAksesPengolahan()) {
            if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => 'Akses ditolak.']);
            return redirect()->to(base_url('access-denied'));
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $id = (int) $this->request->getPost('id');
        $field = (string) $this->request->getPost('field');
        $allowed = ['diterima_sm', 'diterima_ipds', 'diolah', 'clean'];
        if ($id < 1 || ! in_array($field, $allowed, true)) {
            $msg = 'Permintaan tidak valid.';
            if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => $msg]);
            return redirect()->back()->with('error', $msg);
        }
        $role = (string) session('aktif_role');
        $idUserAksi = (int) auth()->id();
        if (in_array($role, ['superadmin', 'admin'], true)) {
            $idPetugasAksi = (int) $this->request->getPost('id_petugas_aksi');
            if ($idPetugasAksi > 0) {
                try {
                    $pm = new \App\Models\PengolahanPetugasModel();
                    if ($pm->where('id_kegiatan', $idKegiatan)->where('id_user', $idPetugasAksi)->first()) {
                        $idUserAksi = $idPetugasAksi;
                    }
                } catch (\Throwable $e) {
                    // keep default
                }
            }
        }
        try {
            $dokModel = new PengolahanDokumenModel();
            $updated = $dokModel->toggleStatus($id, $idKegiatan, $field, $idUserAksi);
            if (! $updated) {
                $msg = 'Data tidak ditemukan.';
                if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => $msg]);
                return redirect()->back()->with('error', $msg);
            }
        } catch (\Throwable $e) {
            $msg = 'Gagal mengubah status.';
            if ($isAjax) return $this->response->setJSON(['ok' => false, 'msg' => $msg]);
            return redirect()->back()->with('error', $msg);
        }
        $msg = 'Status diperbarui.';
        if ($isAjax) {
            return $this->response->setJSON([
                'ok'   => true,
                'msg'  => $msg,
                'data' => [
                    'diterima_sm'   => (int) ($updated['diterima_sm'] ?? 0),
                    'diterima_ipds' => (int) ($updated['diterima_ipds'] ?? 0),
                    'diolah'        => (int) ($updated['diolah'] ?? 0),
                    'clean'         => (int) ($updated['clean'] ?? 0),
                ],
            ]);
        }
        return redirect()->back()->with('success', $msg);
    }

    private function bolehAksesPengolahan(): bool
    {
        if (! auth()->loggedIn()) {
            return false;
        }
        $role = (string) session('aktif_role');
        if (in_array($role, ['superadmin', 'admin', 'operator'], true)) {
            return true;
        }
        if ($role !== 'mitra') {
            return false;
        }
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser = (int) auth()->id();
        if ($idKegiatan <= 0 || $idUser <= 0) {
            return false;
        }
        try {
            $m = new PengolahanPetugasModel();
            return $m->isPetugasKegiatan($idUser, $idKegiatan);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
