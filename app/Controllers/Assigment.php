<?php

namespace App\Controllers;

use App\Models\AssigmentModel;
use App\Models\CatatanPerbaikanModel;
use Config\Database;
use Config\Services;

class Assigment extends BaseController
{
    private AssigmentModel $assigmentModel;
    private CatatanPerbaikanModel $catatanModel;
    private \CodeIgniter\Database\BaseConnection $db;

    public function __construct()
    {
        $this->assigmentModel = new AssigmentModel();
        $this->catatanModel   = new CatatanPerbaikanModel();
        $this->db             = Database::connect();
    }

    public function index()
    {
        $ctx = $this->konteks();
        if ($ctx === null) {
            return redirect()->to(base_url('access-denied'));
        }

        $status = $this->request->getGet('status');
        $status = is_string($status) ? $status : '';
        if (! in_array($status, ['match', 'unmatch'], true)) {
            $status = '';
        }

        $qGet          = $this->request->getGet('q');
        $wilayahGet    = $this->request->getGet('wilayah');
        $q             = is_string($qGet) ? trim($qGet) : '';
        $filterWilayah = is_string($wilayahGet) ? trim($wilayahGet) : '';

        // Mitra tidak boleh menyaring wilayah di luar tugasnya.
        if ($filterWilayah !== '' && $ctx['wilayah'] !== null && ! in_array($filterWilayah, $ctx['wilayah'], true)) {
            $filterWilayah = '';
        }

        $queryWilayah = $filterWilayah !== '' ? [$filterWilayah] : $ctx['wilayah'];

        $perPage = 20;
        $pageGet = $this->request->getGet('page_assigment');
        $page    = max(1, is_numeric($pageGet) ? (int) $pageGet : 1);
        $total   = $this->assigmentModel->hitungDaftar($ctx['kegiatan'], $queryWilayah, $status, $q);
        $rows    = $this->assigmentModel->daftar($ctx['kegiatan'], $queryWilayah, $status, $q, $perPage, ($page - 1) * $perPage);
        $pager   = Services::pager();

        return view('assigment/index', [
            'title'         => 'Assigment (KRT)',
            'rows'          => $rows,
            'pager'         => $pager->makeLinks($page, $perPage, $total, 'my_pager', 0, 'assigment'),
            'status'        => $status,
            'q'             => $q,
            'filterWilayah' => $filterWilayah,
            'wilayah'       => $this->assigmentModel->wilayahTersedia($ctx['kegiatan'], $ctx['wilayah']),
        ]);
    }

    /** Detail satu assigment: identitas KRT + seluruh catatan dan anomali terkait. */
    public function detail($id)
    {
        $ctx = $this->konteks();
        if ($ctx === null) {
            return redirect()->to(base_url('access-denied'));
        }

        $row = $this->assigmentModel->cari((int) $id, $ctx['kegiatan'], $ctx['wilayah']);
        if ($row === null) {
            return redirect()->to('/assigment')
                ->with('error', 'Data assigment tidak ditemukan pada kegiatan atau wilayah tugas Anda.');
        }

        $riwayat = $this->catatanModel->riwayat((int) $row['id']);

        return view('assigment/detail', [
            'title'   => 'Detail Assigment',
            'row'     => $row,
            'catatan' => $riwayat['catatan'],
            'anomali' => $riwayat['anomali'],
        ]);
    }

    public function edit($id)
    {
        $ctx = $this->konteks();
        if ($ctx === null) {
            return redirect()->to(base_url('access-denied'));
        }

        $row = $this->assigmentModel->cari((int) $id, $ctx['kegiatan'], $ctx['wilayah']);
        if ($row === null) {
            return redirect()->to('/assigment')
                ->with('error', 'Data assigment tidak ditemukan pada kegiatan atau wilayah tugas Anda.');
        }

        return view('assigment/edit', [
            'title'  => 'Edit Nama KRT',
            'row'    => $row,
            'relasi' => $this->assigmentModel->hitungRelasi((int) $row['id']),
        ]);
    }

    public function update($id)
    {
        $ctx = $this->konteks();
        if ($ctx === null) {
            return redirect()->to(base_url('access-denied'));
        }

        $row = $this->assigmentModel->cari((int) $id, $ctx['kegiatan'], $ctx['wilayah']);
        if ($row === null) {
            return redirect()->to('/assigment')
                ->with('error', 'Data assigment tidak ditemukan pada kegiatan atau wilayah tugas Anda.');
        }

        $nmKrtPost = $this->request->getPost('nm_krt');
        $nmKrt     = is_string($nmKrtPost) ? trim($nmKrtPost) : '';

        if ($nmKrt === '' || mb_strlen($nmKrt) > 255) {
            return redirect()->to('/assigment/edit/' . $row['id'])->withInput()
                ->with('errors', ['nm_krt' => 'Nama KRT wajib diisi, maksimal 255 karakter.']);
        }

        if ($this->assigmentModel->namaDobel($ctx['kegiatan'], (string) $row['id_wilayah'], $nmKrt, (int) $row['id'])
            && ! $this->request->getPost('confirm_duplikat')) {
            return redirect()->to('/assigment/edit/' . $row['id'])->withInput()
                ->with('duplikat', 'Nama KRT "' . $nmKrt . '" sudah dipakai di wilayah ini. Centang konfirmasi untuk tetap menyimpan.');
        }

        $this->assigmentModel->ubahNama((int) $row['id'], $ctx['kegiatan'], $nmKrt);

        return redirect()->to('/assigment')->with('success', 'Nama KRT berhasil diperbarui.');
    }

    public function match($id)
    {
        $ctx = $this->konteks();
        if ($ctx === null) {
            return redirect()->to(base_url('access-denied'));
        }

        $row = $this->assigmentModel->cari((int) $id, $ctx['kegiatan'], $ctx['wilayah']);
        if ($row === null) {
            return redirect()->to('/assigment')
                ->with('error', 'Data assigment tidak ditemukan pada kegiatan atau wilayah tugas Anda.');
        }
        if ($row['kd_assigment'] !== null) {
            return redirect()->to('/assigment')
                ->with('error', 'Hanya baris Unmatch yang bisa dicocokkan manual.');
        }

        $targets = $this->assigmentModel->targetMatch($ctx['kegiatan'], (string) $row['id_wilayah']);
        $src = mb_strtolower(trim((string) ($row['nm_krt'] ?? '')));
        usort($targets, static function ($a, $b) use ($src): int {
            similar_text($src, mb_strtolower(trim((string) ($a['nm_krt'] ?? ''))), $pa);
            similar_text($src, mb_strtolower(trim((string) ($b['nm_krt'] ?? ''))), $pb);
            if ($pa === $pb) {
                return strcmp((string) ($a['nm_krt'] ?? ''), (string) ($b['nm_krt'] ?? ''));
            }
            return $pb <=> $pa; // paling mirip di atas
        });

        return view('assigment/match', [
            'title'   => 'Cocokkan KRT Manual',
            'row'     => $row,
            'targets' => $targets,
            'relasi'  => $this->assigmentModel->hitungRelasi((int) $row['id']),
        ]);
    }

    public function doMatch($id)
    {
        $ctx = $this->konteks();
        if ($ctx === null) {
            return redirect()->to(base_url('access-denied'));
        }

        $row = $this->assigmentModel->cari((int) $id, $ctx['kegiatan'], $ctx['wilayah']);
        if ($row === null || $row['kd_assigment'] !== null) {
            return redirect()->to('/assigment')
                ->with('error', 'Hanya baris Unmatch di wilayah tugas Anda yang bisa dicocokkan manual.');
        }

        $targetPost = $this->request->getPost('target_id');
        $targetId   = is_string($targetPost) ? (int) $targetPost : 0;
        $target     = $this->assigmentModel->cari($targetId, $ctx['kegiatan'], $ctx['wilayah']);

        if ($target === null
            || $target['kd_assigment'] === null
            || (string) $target['id_wilayah'] !== (string) $row['id_wilayah']
            || (int) $target['id'] === (int) $row['id']) {
            return redirect()->to('/assigment/match/' . $row['id'])
                ->with('error', 'Target harus KRT Match lain di wilayah yang sama.');
        }

        $relasi = $this->assigmentModel->hitungRelasi((int) $row['id']);

        if (! $this->assigmentModel->gabungkan((int) $row['id'], (int) $target['id'], $ctx['kegiatan'])) {
            return redirect()->to('/assigment/match/' . $row['id'])
                ->with('error', 'Penggabungan gagal. Tidak ada data yang diubah.');
        }

        return redirect()->to('/assigment')->with(
            'success',
            sprintf(
                'KRT "%s" digabungkan ke "%s". %d catatan dan %d anomali dipindahkan.',
                $row['nm_krt'],
                $target['nm_krt'],
                $relasi['catatan'],
                $relasi['anomali']
            )
        );
    }

    /** Konteks akses menu Assigment; null berarti user tidak berhak. */
    private function konteks(): ?array
    {
        $idKegiatan = (int) session('aktif_kegiatan');
        $idUser     = (int) auth()->id();
        $role       = (string) session('aktif_role');

        if (! $this->catatanModel->bolehKelolaAssigment($role, $idKegiatan, $idUser)) {
            return null;
        }

        $wilayah = in_array($role, ['superadmin', 'admin', 'operator'], true)
            ? null
            : $this->wilayahKelola($idKegiatan, $idUser);

        return [
            'kegiatan' => $idKegiatan,
            'wilayah'  => $wilayah,
        ];
    }

    /** Wilayah tempat user menjadi PML/Koseka (PPL tidak termasuk). */
    private function wilayahKelola(int $idKegiatan, int $idUser): array
    {
        $rows = $this->db->table('wilayah_tugas')
            ->select('id_wilayah')
            ->distinct()
            ->where('id_kegiatan', $idKegiatan)
            ->groupStart()
                ->where('id_pml', $idUser)
                ->orWhere('id_koseka', $idUser)
            ->groupEnd()
            ->get()
            ->getResultArray();

        return array_map(static fn ($row) => (string) $row['id_wilayah'], $rows);
    }
}
