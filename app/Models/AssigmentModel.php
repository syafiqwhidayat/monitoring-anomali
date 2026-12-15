<?php

namespace App\Models;

use App\Validation\CustomRules;
use CodeIgniter\Model;
use PhpParser\Node\Stmt\Case_;

class AssigmentModel extends Model
{
    protected $table = 'assigment';
    protected $useTimestamps = false;
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_wilayah', 'id_kegiatan', 'kd_krt', 'kd_art', 'nm_krt', 'nm_art', 'id_bs', 'kd_assigment', 'kd_nrt', 'nm_nrt'];
    protected $validationRules = [
        'id_wilayah' => 'required',

    ];
    protected $validationMessages = [
        'id_kegiatan' => [
            'is_not_unique' => 'Wialyah tidak ditemukan pada database'
        ],
    ];

    /**
     * Query dasar daftar assigment pada satu kegiatan, sudah difilter wilayah,
     * status Match/Unmatch, dan keyword.
     */
    private function queryDaftar(int $idKegiatan, ?array $wilayah, string $status, string $q)
    {
        $builder = $this->db->table('assigment a')
            ->where('a.id_kegiatan', $idKegiatan);

        if ($wilayah !== null) {
            if ($wilayah === []) {
                $builder->where('1 = 0', null, false);
            } else {
                $builder->whereIn('a.id_wilayah', $wilayah);
            }
        }

        if ($status === 'match') {
            $builder->where('a.kd_assigment IS NOT NULL', null, false);
        } elseif ($status === 'unmatch') {
            $builder->where('a.kd_assigment', null);
        }

        if ($q !== '') {
            $builder->groupStart()
                ->like('a.nm_krt', $q)
                ->orLike('a.kd_assigment', $q)
                ->orLike('a.kd_krt', $q)
                ->groupEnd();
        }

        return $builder;
    }

    public function hitungDaftar(int $idKegiatan, ?array $wilayah, string $status, string $q): int
    {
        return $this->queryDaftar($idKegiatan, $wilayah, $status, $q)->countAllResults();
    }

    public function daftar(int $idKegiatan, ?array $wilayah, string $status, string $q, int $limit, int $offset): array
    {
        $cp = $this->db->prefixTable('catatan_perbaikan');
        $an = $this->db->prefixTable('anomali');

        // shortcut: hitung relasi per baris lewat subquery; ganti ke agregat join kalau halaman lambat di data besar.
        return $this->queryDaftar($idKegiatan, $wilayah, $status, $q)
            ->select('a.id, a.id_wilayah, a.kd_krt, a.nm_krt, a.kd_assigment, w.nm_sls')
            ->select("(SELECT COUNT(*) FROM {$cp} cp WHERE cp.id_assigment = a.id) AS jml_catatan", false)
            ->select("(SELECT COUNT(*) FROM {$an} an WHERE an.id_assigment = CAST(a.id AS CHAR) AND an.date_deleted IS NULL) AS jml_anomali", false)
            ->join('wilayah w', 'w.id = a.id_wilayah', 'left')
            ->orderBy('a.id_wilayah', 'ASC')
            ->orderBy('a.nm_krt', 'ASC')
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();
    }

    /** Wilayah yang punya baris assigment pada kegiatan ini, dibatasi wilayah tugas. */
    public function wilayahTersedia(int $idKegiatan, ?array $wilayah): array
    {
        if ($wilayah === []) {
            return [];
        }

        $builder = $this->db->table('assigment a')
            ->select('a.id_wilayah, w.nm_sls')
            ->join('wilayah w', 'w.id = a.id_wilayah', 'left')
            ->distinct()
            ->where('a.id_kegiatan', $idKegiatan)
            ->orderBy('a.id_wilayah', 'ASC');

        if ($wilayah !== null) {
            $builder->whereIn('a.id_wilayah', $wilayah);
        }

        return $builder->get()->getResultArray();
    }

    /** Ambil satu baris assigment yang boleh dikelola; null jika beda kegiatan/wilayah. */
    public function cari(int $id, int $idKegiatan, ?array $wilayah): ?array
    {
        $row = $this->db->table('assigment a')
            ->select('a.*, w.nm_sls')
            ->join('wilayah w', 'w.id = a.id_wilayah', 'left')
            ->where('a.id', $id)
            ->where('a.id_kegiatan', $idKegiatan)
            ->get()
            ->getRowArray();

        if ($row === null) {
            return null;
        }
        if ($wilayah !== null && ! in_array((string) $row['id_wilayah'], $wilayah, true)) {
            return null;
        }

        return $row;
    }

    /** Kandidat target manual matching: baris Match di wilayah yang sama. */
    public function targetMatch(int $idKegiatan, string $idWilayah): array
    {
        return $this->db->table('assigment')
            ->select('id, kd_assigment, kd_krt, nm_krt')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('kd_assigment IS NOT NULL', null, false)
            ->orderBy('nm_krt', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function hitungRelasi(int $idAssigment): array
    {
        return [
            'catatan' => $this->db->table('catatan_perbaikan')->where('id_assigment', $idAssigment)->countAllResults(),
            'anomali' => $this->db->table('anomali')->where('id_assigment', (string) $idAssigment)->where('date_deleted', null)->countAllResults(),
        ];
    }

    /** Nama dobel di subsls+kegiatan yang sama; dibandingkan case-insensitive. */
    public function namaDobel(int $idKegiatan, string $idWilayah, string $nmKrt, int $kecualiId): bool
    {
        $rows = $this->db->table('assigment')
            ->select('id, nm_krt')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('id !=', $kecualiId)
            ->get()
            ->getResultArray();

        $target = mb_strtolower(trim($nmKrt));
        foreach ($rows as $row) {
            if (mb_strtolower(trim((string) $row['nm_krt'])) === $target) {
                return true;
            }
        }

        return false;
    }

    /** Ubah label nama KRT; kd_assigment tidak pernah disentuh di sini. */
    public function ubahNama(int $id, int $idKegiatan, string $nmKrt): bool
    {
        return $this->db->table('assigment')
            ->where('id', $id)
            ->where('id_kegiatan', $idKegiatan)
            ->update(['nm_krt' => trim($nmKrt)]);
    }

    /**
     * Gabungkan baris Unmatch ke baris Match: pindahkan catatan + anomali,
     * lalu hapus baris sumber dalam satu transaksi.
     */
    public function gabungkan(int $idSumber, int $idTarget, int $idKegiatan): bool
    {
        $this->db->transStart();

        $this->db->table('catatan_perbaikan')
            ->where('id_assigment', $idSumber)
            ->update(['id_assigment' => $idTarget]);

        // anomali.id_assigment bertipe varchar; kirim string agar nilainya tidak berubah format.
        $this->db->table('anomali')
            ->where('id_assigment', (string) $idSumber)
            ->update(['id_assigment' => (string) $idTarget]);

        $this->db->table('assigment')
            ->where('id', $idSumber)
            ->where('id_kegiatan', $idKegiatan)
            ->where('kd_assigment', null)
            ->delete();
        $terhapus = $this->db->affectedRows() === 1;

        if (! $terhapus) {
            // Jangan biarkan relasi pindah kalau baris sumber tidak jadi terhapus.
            $this->db->transRollback();

            return false;
        }

        $this->db->transComplete();

        return $this->db->transStatus();
    }

    /**
     * Cari satu baris pending (kd_assigment NULL) dengan nama KRT yang sama.
     * Return id bila unik; null bila tidak ada / dobel (jangan auto-link).
     */
    public function cariPendingUnikUntukImport(int $idKegiatan, string $idWilayah, string $nmKrt): ?int
    {
        $target = mb_strtolower(trim($nmKrt));
        if ($target === '') {
            return null;
        }

        $rows = $this->db->table('assigment')
            ->select('id, nm_krt')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_wilayah', $idWilayah)
            ->where('kd_assigment', null)
            ->get()
            ->getResultArray();

        $cocok = [];
        foreach ($rows as $row) {
            if (mb_strtolower(trim((string) $row['nm_krt'])) === $target) {
                $cocok[] = (int) $row['id'];
            }
        }

        return count($cocok) === 1 ? $cocok[0] : null;
    }

    /** Isi kd_assigment (dan field kosong) pada baris pending yang sudah ada. */
    public function tautkanKdAssigment(int $id, array $data): void
    {
        $row = $this->db->table('assigment')->select('kd_krt, kd_art, nm_krt, nm_art, kd_nrt, nm_nrt')->where('id', $id)->get()->getRowArray();
        if ($row === null) {
            return;
        }

        $update = ['kd_assigment' => $data['kd_assigment']];
        foreach (['kd_krt', 'kd_art', 'nm_krt', 'nm_art', 'kd_nrt', 'nm_nrt'] as $field) {
            if (array_key_exists($field, $data) && $data[$field] !== null && trim((string) ($row[$field] ?? '')) === '') {
                $update[$field] = $data[$field];
            }
        }

        $this->db->table('assigment')->where('id', $id)->update($update);
    }

    public function getOrInsert($data, $idKegiatan = null)
    {
        $idKegiatan = $idKegiatan ?? ($data['id_kegiatan'] ?? null);
        $kdAssigment = $data['id_assigment'] ?? $data['kd_assigment'] ?? null;

        // 1. Cek apakah id_rtart sudah ada (guard: kd_assigment kosong = pending, jangan di-lookup)
        if (! empty($kdAssigment)) {
            $existing = $this
                ->where('kd_assigment', $kdAssigment)
                ->where('id_kegiatan', $idKegiatan)
                ->first();

            if ($existing) {
                // Jika ada, kembalikan primary key (id)-nya
                return $existing['id'];
            }
        }

        // 1b. Cocokkan ke KRT pending (nama unik) agar catatan PML/Koseka ikut tertaut.
        $nmKrt = trim((string) ($data['nama_krt'] ?? $data['nm_krt'] ?? ''));
        if (! empty($kdAssigment) && $nmKrt !== '' && ! empty($data['id_wilayah']) && ! empty($idKegiatan)) {
            $pendingId = $this->cariPendingUnikUntukImport((int) $idKegiatan, (string) $data['id_wilayah'], $nmKrt);
            if ($pendingId !== null) {
                $this->tautkanKdAssigment($pendingId, [
                    'kd_assigment' => $kdAssigment,
                    'kd_krt' => $data['nurt'] ?? $data['kd_krt'] ?? null,
                    'kd_art' => $data['nuart'] ?? $data['kd_art'] ?? null,
                    'nm_krt' => $nmKrt,
                    'nm_art' => $data['nama_art'] ?? $data['nm_art'] ?? null,
                    'kd_nrt' => $data['kode_nrt'] ?? $data['kd_nrt'] ?? null,
                    'nm_nrt' => $data['nama_nrt'] ?? $data['nm_nrt'] ?? null,
                ]);

                return $pendingId;
            }
            // Nama dobel / tidak ada kandidat: lanjut insert baru (tidak auto-link).
        }

        // 2. Jika belum ada, insert data baru
        $dataBaru = [
            'kd_assigment' => $kdAssigment,
            'id_wilayah' => $data['id_wilayah'],
            'id_kegiatan' => $idKegiatan,
            'kd_krt' => $data['nurt'] ?? $data['kd_krt'] ?? null,
            'kd_art' => $data['nuart'] ?? $data['kd_art'] ?? null,
            'nm_krt' => $data['nama_krt'] ?? $data['nm_krt'] ?? null,
            'nm_art' => $data['nama_art'] ?? $data['nm_art'] ?? null,
            'kd_nrt' => $data['kode_nrt'] ?? $data['kd_nrt'] ?? null,
            'nm_nrt' => $data['nama_nrt'] ?? $data['nm_nrt'] ?? null,
        ];
        $this->insert($dataBaru);

        // Kembalikan ID yang baru saja dibuat
        return $this->insertID();
    }
}
