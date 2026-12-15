<?php

namespace App\Models;

use CodeIgniter\Model;

class TitikBangunanKegiatanModel extends Model
{
    protected $table         = 'titik_bangunan_kegiatan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_updated';
    protected $allowedFields = [
        'id_kegiatan',
        'id_wilayah',
        'no_bangunan',
        'nama_krt',
        'latitude',
        'longitude',
        'sumber_koordinat',
        'id_pembuat',
        'id_pengubah',
    ];

    // Aturan peran sama dengan catatan-perbaikan: berbasis penugasan di wilayah_tugas.
    // Mitra PPL boleh tambah/edit/hapus/geser; PML/Koseka read-only pantau.
    public const PERAN_KELOLA = ['ppl'];
    public const PERAN_LIHAT  = ['ppl', 'pml', 'koseka'];

    /**
     * Peran user pada satu kegiatan: ['ppl'], ['pml'], ['koseka'], kombinasi, atau [].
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

    public function bolehLihat(int $idKegiatan, int $idUser): bool
    {
        if (in_array((string) session('aktif_role'), ['superadmin', 'admin', 'operator'], true)) {
            return true;
        }

        return (bool) array_intersect($this->getPeran($idKegiatan, $idUser), self::PERAN_LIHAT);
    }

    /** Mitra boleh kelola hanya user dengan peran PPL. */
    public function bolehKelola(int $idKegiatan, int $idUser): bool
    {
        return (bool) array_intersect($this->getPeran($idKegiatan, $idUser), self::PERAN_KELOLA);
    }

    /**
     * Apakah user adalah PPL pada (id_kegiatan, id_wilayah). User boleh mengelola
     * catatan di wilayah itu selama kegiatan aktif.
     */
    public function bolehKelolaWilayah(int $idKegiatan, int $idUser, string $idWilayah): bool
    {
        if ($idWilayah === '') {
            return false;
        }
        if (! $this->bolehKelola($idKegiatan, $idUser)) {
            return false;
        }

        $row = $this->db->table('wilayah_tugas')
            ->select('id_wilayah')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('id_ppl', $idUser)
            ->limit(1)
            ->get()
            ->getRowArray();

        return $row !== null;
    }

    /** Mitra boleh LIHAT (read-only) hanya pada (kegiatan, wilayah) yang ditugaskan
     *  dengan peran apa pun (ppl/pml/koseka). Admin/organik tidak lewat sini. */
    public function bolehLihatWilayah(int $idKegiatan, int $idUser, string $idWilayah): bool
    {
        if ($idWilayah === '') {
            return false;
        }

        $role = (string) session('aktif_role');
        if (in_array($role, ['superadmin', 'admin', 'operator'], true)) {
            return true;
        }

        $row = $this->db->table('wilayah_tugas')
            ->select('id_wilayah')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->groupStart()
                ->where('id_pml', $idUser)
                ->orWhere('id_ppl', $idUser)
                ->orWhere('id_koseka', $idUser)
            ->groupEnd()
            ->limit(1)
            ->get()
            ->getRowArray();

        return $row !== null;
    }

    /** Lihat titik pada scope (kegiatan, wilayah). Dipakai route JSON. */
    public function listByWilayah(int $idKegiatan, string $idWilayah): array
    {
        return $this->db->table('titik_bangunan_kegiatan')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->orderBy('no_bangunan', 'ASC')
            ->get()
            ->getResultArray();
    }

    /** Cari satu baris dengan scope (kegiatan, id). */
    public function findScoped(int $id, int $idKegiatan): ?array
    {
        $row = $this->db->table('titik_bangunan_kegiatan')
            ->where('id', $id)
            ->where('id_kegiatan', $idKegiatan)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    public function sumberValid(string $sumber): bool
    {
        return in_array($sumber, ['gps', 'manual', 'geser'], true);
    }

    public function koordinatValid(float $lat, float $lng): bool
    {
        return $lat >= -90 && $lat <= 90 && $lng >= -180 && $lng <= 180
            && ! (abs($lat) < 1e-9 && abs($lng) < 1e-9); // tolak 0,0 yang biasanya import tanpa geotag
    }

    /**
     * Apakah role boleh akses ekspor CSV/GeoJSON lintas wilayah.
     * Biasanya hanya organik (superadmin/admin/operator). Mitra tidak boleh.
     */
    public function bolehEkspor(?string $role = null): bool
    {
        $role ??= (string) session('aktif_role');
        return in_array($role, ['superadmin', 'admin', 'operator'], true);
    }

    /**
     * Baris siap ekspor: titik + atribut wilayah (kd_kab..kd_subsls, nm_sls).
     * $idsubsls null/kosong = semua wilayah pada kegiatan.
     * Hanya titik pada ($idKegiatan, $idsubsls) yang dikembalikan.
     * Ekspor dilakukan hanya via endpoint yang membatasi role ke organik.
     */
    public function findExportRows(int $idKegiatan, ?string $idsubsls = null): array
    {
        $builder = $this->db->table('titik_bangunan_kegiatan t')
            ->select("t.id_kegiatan, t.id_wilayah,
                w.kd_kab, w.kd_kec, w.kd_des, w.kd_sls, w.kd_subsls, w.nm_sls,
                t.no_bangunan, t.nama_krt,
                t.latitude, t.longitude, t.sumber_koordinat,
                t.id_pembuat, t.id_pengubah,
                t.date_created, t.date_updated")
            ->join('wilayah w', 'w.id = t.id_wilayah', 'left')
            ->where('t.id_kegiatan', $idKegiatan)
            ->orderBy('t.id_wilayah', 'ASC')
            ->orderBy('t.no_bangunan', 'ASC');

        if ($idsubsls !== null && $idsubsls !== '') {
            $builder->where('t.id_wilayah', $idsubsls);
        }

        return $builder->get()->getResultArray();
    }
}
