<?php

namespace App\Models;

use CodeIgniter\Model;

class CatatanPerbaikanModel extends Model
{
    protected $table         = 'catatan_perbaikan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_updated';
    protected $allowedFields = [
        'id_assigment',
        'id_pembuat',
        'kode_catatan',
        'catatan',
        'status',
        'keterangan',
        'id_konfirmator',
        'date_konfirmasi',
        'chat',
    ];

    // Aturan peran berbasis penugasan di wilayah_tugas, bukan group Shield.
    public const PERAN_PEMBUAT    = ['pml', 'koseka'];
    public const PERAN_KONFIRMASI = ['pml', 'koseka'];
    public const PERAN_CHAT       = ['pml', 'ppl', 'koseka'];
    public const PERAN_ASSIGMENT  = ['pml', 'koseka'];

    /**
     * Peran user pada satu kegiatan: ['pml'], ['ppl'], ['koseka'], kombinasi, atau [].
     */
    public function getPeran($idKegiatan, $idUser): array
    {
        if (! $idKegiatan || ! $idUser) {
            return [];
        }

        $rows = $this->db->table('wilayah_tugas')
            ->select('id_pml, id_ppl, id_koseka')
            ->where('id_kegiatan', $idKegiatan)
            ->groupStart()
                ->where('id_pml', $idUser)
                ->orWhere('id_ppl', $idUser)
                ->orWhere('id_koseka', $idUser)
            ->groupEnd()
            ->get()
            ->getResultArray();

        $peran = [];
        foreach ($rows as $row) {
            foreach (['pml', 'ppl', 'koseka'] as $nama) {
                if ((int) $row['id_' . $nama] === (int) $idUser) {
                    $peran[$nama] = true;
                }
            }
        }

        return array_keys($peran);
    }

    public function bolehBuat($idKegiatan, $idUser): bool
    {
        return (bool) array_intersect($this->getPeran($idKegiatan, $idUser), self::PERAN_PEMBUAT);
    }

    public function bolehKonfirmasi($idKegiatan, $idUser): bool
    {
        return (bool) array_intersect($this->getPeran($idKegiatan, $idUser), self::PERAN_KONFIRMASI);
    }

    /** Petugas PML/PPL/Koseka yang ditugaskan boleh kirim chat; admin/operator hanya baca. */
    public function bolehChat($idKegiatan, $idUser): bool
    {
        return (bool) array_intersect($this->getPeran($idKegiatan, $idUser), self::PERAN_CHAT);
    }

    /** Admin/operator/superadmin lihat semua; petugas hanya wilayah tugasnya. */
    public function bolehLihatCatatan(array $row, string $role, int $idKegiatan, int $idUser): bool
    {
        if (in_array($role, ['superadmin', 'admin', 'operator'], true)) {
            return true;
        }

        return $this->punyaWilayah($row, $this->wilayahPeran($idKegiatan, $idUser));
    }

    public function bolehKonfirmasiCatatan(array $row, int $idKegiatan, int $idUser): bool
    {
        if (! $this->bolehKonfirmasi($idKegiatan, $idUser)) {
            return false;
        }

        return $this->punyaWilayah($row, $this->wilayahPeran($idKegiatan, $idUser, self::PERAN_KONFIRMASI));
    }

    /** Edit isi catatan: hanya PML/Koseka yang ditugaskan di wilayah catatan. */
    public function bolehEditCatatan(array $row, int $idKegiatan, int $idUser): bool
    {
        if (! $this->bolehBuat($idKegiatan, $idUser)) {
            return false;
        }

        return $this->punyaWilayah($row, $this->wilayahPeran($idKegiatan, $idUser, self::PERAN_PEMBUAT));
    }

    public function bolehChatCatatan(array $row, int $idKegiatan, int $idUser): bool
    {
        // Catatan yang sudah dijawab dianggap diterima; diskusi ditutup.
        if (($row['status'] ?? '') === 'dijawab') {
            return false;
        }

        if (! $this->bolehChat($idKegiatan, $idUser)) {
            return false;
        }

        return $this->punyaWilayah($row, $this->wilayahPeran($idKegiatan, $idUser, self::PERAN_CHAT));
    }

    private function punyaWilayah(array $row, array $wilayah): bool
    {
        return isset($row['id_wilayah']) && in_array((string) $row['id_wilayah'], $wilayah, true);
    }

    /**
     * Menu Assigment: admin/operator boleh semua, mitra hanya PML/Koseka.
     * PPL sengaja ditolak walau punya penugasan.
     */
    public function bolehKelolaAssigment($role, $idKegiatan, $idUser): bool
    {
        if (in_array($role, ['superadmin', 'admin', 'operator'], true)) {
            return true;
        }

        return $role === 'mitra'
            && (bool) array_intersect($this->getPeran($idKegiatan, $idUser), self::PERAN_ASSIGMENT);
    }

    /**
     * Cari KRT pending (assigment.kd_assigment NULL) yang namanya cocok di wilayah itu.
     * 'pilih' hanya terisi kalau kandidatnya tepat satu; nama dobel tidak auto-pilih.
     */
    public function cocokkanPending($idKegiatan, $idWilayah, $nmKrt): array
    {
        $rows = $this->db->table('assigment')
            ->select('id, id_wilayah, id_kegiatan, kd_krt, nm_krt')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('kd_assigment', null)
            ->get()
            ->getResultArray();

        $target = mb_strtolower(trim((string) $nmKrt));
        $cocok  = array_values(array_filter(
            $rows,
            static fn ($row) => mb_strtolower(trim((string) $row['nm_krt'])) === $target
        ));

        return [
            'pilih'    => count($cocok) === 1 ? (int) $cocok[0]['id'] : null,
            'kandidat' => $cocok,
        ];
    }

    /**
     * Resolusi KRT untuk catatan baru: pakai assigment ber-kd yang cocok lebih dulu,
     * lalu pending yang namanya unik, atau buat baris pending baru.
     * 'id' null + kandidat terisi kalau nama pending dobel (tidak boleh auto-pilih).
     */
    public function pastikanAssigment($idKegiatan, $idWilayah, $nmKrt): array
    {
        $rows = $this->db->table('assigment')
            ->select('id, nm_krt')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('kd_assigment IS NOT NULL', null, false)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $target = mb_strtolower(trim((string) $nmKrt));
        foreach ($rows as $row) {
            if (mb_strtolower(trim((string) $row['nm_krt'])) === $target) {
                return ['id' => (int) $row['id'], 'kandidat' => []];
            }
        }

        $pending = $this->cocokkanPending($idKegiatan, $idWilayah, $nmKrt);
        if ($pending['pilih'] !== null) {
            return ['id' => $pending['pilih'], 'kandidat' => []];
        }
        if ($pending['kandidat'] !== []) {
            return ['id' => null, 'kandidat' => $pending['kandidat']];
        }

        $this->db->table('assigment')->insert([
            'id_wilayah'   => $idWilayah,
            'id_kegiatan'  => $idKegiatan,
            'kd_assigment' => null,
            'nm_krt'       => trim((string) $nmKrt),
        ]);

        return ['id' => (int) $this->db->insertID(), 'kandidat' => []];
    }

    /**
     * Detail catatan + konteks assigment/wilayah/pembuat/konfirmator.
     */
    public function cariDetail(int $id, int $idKegiatan): ?array
    {
        $row = $this->db->table('catatan_perbaikan cp')
            ->select('cp.*, s.id_wilayah, s.id_kegiatan, s.nm_krt, s.kd_assigment, s.kd_krt,
                w.nm_sls, u.name AS nm_pembuat, uk.name AS nm_konfirmator')
            ->join('assigment s', 's.id = cp.id_assigment')
            ->join('wilayah w', 'w.id = s.id_wilayah', 'left')
            ->join('users u', 'u.id = cp.id_pembuat', 'left')
            ->join('users uk', 'uk.id = cp.id_konfirmator', 'left')
            ->where('cp.id', $id)
            ->where('s.id_kegiatan', $idKegiatan)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    /**
     * Wilayah tempat user punya salah satu peran yang diminta pada kegiatan.
     * $peran kosong berarti semua peran (pml/ppl/koseka).
     */
    public function wilayahPeran(int $idKegiatan, int $idUser, array $peran = []): array
    {
        $builder = $this->db->table('wilayah_tugas')
            ->select('id_wilayah')
            ->where('id_kegiatan', $idKegiatan)
            ->groupStart();

        $kolom = $peran === [] ? ['pml', 'ppl', 'koseka'] : $peran;
        $first = true;
        foreach ($kolom as $nama) {
            if (! in_array($nama, ['pml', 'ppl', 'koseka'], true)) {
                continue;
            }
            if ($first) {
                $builder->where('id_' . $nama, $idUser);
                $first = false;
            } else {
                $builder->orWhere('id_' . $nama, $idUser);
            }
        }
        if ($first) {
            // Tidak ada kolom peran valid; jangan kembalikan semua wilayah.
            return [];
        }

        $rows = $builder->groupEnd()->distinct()->get()->getResultArray();

        return array_map(static fn ($row) => (string) $row['id_wilayah'], $rows);
    }

    /**
     * Riwayat dua arah: catatan dan anomali yang menunjuk id_assigment yang sama.
     */
    public function riwayat($idAssigment): array
    {
        $catatan = $this->db->table('catatan_perbaikan cp')
            ->select('cp.*, u.name AS nm_pembuat, uk.name AS nm_konfirmator')
            ->join('users u', 'u.id = cp.id_pembuat', 'left')
            ->join('users uk', 'uk.id = cp.id_konfirmator', 'left')
            ->where('cp.id_assigment', $idAssigment)
            ->orderBy('cp.date_created', 'ASC')
            ->get()
            ->getResultArray();

        $anomali = $this->db->table('anomali a')
            ->select('a.id, a.id_kategori_anomali, a.id_assigment, a.konfirmasi, a.is_lap, a.is_insert, a.date_created, k.kode_anomali, k.detil_anomali')
            ->join('kategori_anomali k', 'k.id = a.id_kategori_anomali', 'left')
            ->where('a.id_assigment', (string) $idAssigment)
            ->where('a.date_deleted', null)
            ->orderBy('a.date_created', 'ASC')
            ->get()
            ->getResultArray();

        return [
            'catatan' => $catatan,
            'anomali' => $anomali,
        ];
    }
}
