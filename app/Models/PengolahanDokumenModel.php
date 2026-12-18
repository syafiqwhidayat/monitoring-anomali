<?php

namespace App\Models;

use CodeIgniter\Model;

class PengolahanDokumenModel extends Model
{
    protected $table            = 'pengolahan_dokumen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_kegiatan', 'id_jenis', 'id_wilayah', 'no_sampel',
        'no_bangunan', 'no_rt', 'nama_krt',
        'diterima_sm', 'diterima_ipds', 'diolah', 'clean',
        'id_petugas_entri', 'waktu_entri', 'id_petugas_clean', 'waktu_clean',
        'id_pembuat', 'id_pengubah',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_updated';

    public function bolehAksesKegiatan(int $idKegiatan, int $idUser, ?string $role = null): bool
    {
        $role ??= (string) session('aktif_role');
        if (in_array($role, ['superadmin', 'admin', 'operator'], true)) {
            return true;
        }
        if ($role !== 'mitra') {
            return false;
        }
        $m = new PengolahanPetugasModel();
        return $m->isPetugasKegiatan($idUser, $idKegiatan);
    }

    /**
     * Natural sort order for no_sampel is numeric; DB can sort by no_sampel ASC.
     */
    public function listByJenisWilayah(int $idKegiatan, int $idJenis, string $idWilayah): array
    {
        return $this->where('id_kegiatan', $idKegiatan)
            ->where('id_jenis', $idJenis)
            ->where('id_wilayah', $idWilayah)
            ->orderBy('no_sampel', 'ASC')
            ->findAll();
    }

    /**
     * Toggle a status flag with business rules. Returns updated row or null on error.
     */
    public function toggleStatus(int $id, int $idKegiatan, string $field, int $idUser): ?array
    {
        $row = $this->where('id', $id)->where('id_kegiatan', $idKegiatan)->first();
        if (! $row) {
            return null;
        }

        $now = date('Y-m-d H:i:s');
        $data = ['id_pengubah' => $idUser];

        if ($field === 'diterima_sm') {
            $new = ((int) ($row['diterima_sm'] ?? 0)) ? 0 : 1;
            if ($new === 0) {
                $data['diterima_sm'] = 0;
                if ((int) ($row['diterima_ipds'] ?? 0) === 1 || (int) ($row['diolah'] ?? 0) === 1 || (int) ($row['clean'] ?? 0) === 1) {
                    $data['diterima_ipds'] = 0;
                    $data['diolah'] = 0;
                    $data['id_petugas_entri'] = null;
                    $data['waktu_entri'] = null;
                    $data['clean'] = 0;
                    $data['id_petugas_clean'] = null;
                    $data['waktu_clean'] = null;
                }
            } else {
                $data['diterima_sm'] = 1;
            }
        } elseif ($field === 'diterima_ipds') {
            $new = ((int) ($row['diterima_ipds'] ?? 0)) ? 0 : 1;
            if ($new === 1) {
                $data['diterima_sm'] = 1;
                $data['diterima_ipds'] = 1;
            } else {
                $data['diterima_ipds'] = 0;
                if ((int) ($row['diolah'] ?? 0) === 1 || (int) ($row['clean'] ?? 0) === 1) {
                    $data['diolah'] = 0;
                    $data['id_petugas_entri'] = null;
                    $data['waktu_entri'] = null;
                    $data['clean'] = 0;
                    $data['id_petugas_clean'] = null;
                    $data['waktu_clean'] = null;
                }
            }
        } elseif ($field === 'diolah') {
            $new = ((int) ($row['diolah'] ?? 0)) ? 0 : 1;
            if ($new === 1) {
                $data['diterima_sm'] = 1;
                $data['diterima_ipds'] = 1;
                $data['diolah'] = 1;
                $data['id_petugas_entri'] = $idUser;
                $data['waktu_entri'] = $now;
            } else {
                $data['diolah'] = 0;
                $data['id_petugas_entri'] = null;
                $data['waktu_entri'] = null;
                if ((int) ($row['clean'] ?? 0) === 1) {
                    $data['clean'] = 0;
                    $data['id_petugas_clean'] = null;
                    $data['waktu_clean'] = null;
                }
            }
        } elseif ($field === 'clean') {
            $new = ((int) ($row['clean'] ?? 0)) ? 0 : 1;
            if ($new === 1) {
                $data['diterima_sm'] = 1;
                $data['diterima_ipds'] = 1;
                $data['diolah'] = 1;
                if (empty($row['id_petugas_entri'])) {
                    $data['id_petugas_entri'] = $idUser;
                    $data['waktu_entri'] = $now;
                }
                $data['clean'] = 1;
                $data['id_petugas_clean'] = $idUser;
                $data['waktu_clean'] = $now;
            } else {
                $data['clean'] = 0;
                $data['id_petugas_clean'] = null;
                $data['waktu_clean'] = null;
            }
        } else {
            return null;
        }

        $this->update($id, $data);

        // log aksi (entri/clean) saat status dinyalakan
        try {
            $diolahNowOn = ! empty($data['diolah']) && (int) $data['diolah'] === 1;
            $diolahWasOn = (int) ($row['diolah'] ?? 0) === 1;
            if ($diolahNowOn && ! $diolahWasOn) {
                $this->db->table('pengolahan_aksi_log')->insert([
                    'id_dokumen'  => $id,
                    'id_kegiatan' => $idKegiatan,
                    'aksi'        => 'entri',
                    'id_user'     => (int) ($data['id_petugas_entri'] ?? $idUser),
                    'waktu'       => $now,
                ]);
            }
            if ($field === 'clean' && ! empty($data['clean']) && (int) $data['clean'] === 1) {
                $this->db->table('pengolahan_aksi_log')->insert([
                    'id_dokumen'  => $id,
                    'id_kegiatan' => $idKegiatan,
                    'aksi'        => 'clean',
                    'id_user'     => (int) ($data['id_petugas_clean'] ?? $idUser),
                    'waktu'       => $now,
                ]);
            }
        } catch (\Throwable $e) {
            // tabel log mungkin belum ada; jangan gagalkan toggle utama
        }

        return $this->where('id', $id)->first();
    }

    /**
     * Add a single sample row (manual). Returns id or false.
     */
    public function tambahSampelSatuan(int $idKegiatan, int $idJenis, string $idWilayah, int $noSampel, array $extra = []): int|false
    {
        if ($noSampel < 1) {
            return false;
        }
        $payload = [
            'id_kegiatan' => $idKegiatan,
            'id_jenis'    => $idJenis,
            'id_wilayah'  => $idWilayah,
            'no_sampel'   => $noSampel,
            'no_bangunan' => $extra['no_bangunan'] ?? null,
            'no_rt'       => $extra['no_rt'] ?? null,
            'nama_krt'    => $extra['nama_krt'] ?? null,
            'id_pembuat'  => $extra['id_pembuat'] ?? null,
        ];
        try {
            $ok = $this->insert($payload);
        } catch (\Throwable $e) {
            return false;
        }
        return $ok ? (int) $this->getInsertID() : false;
    }

    /**
     * Generate samples 1..N for a jenis+wilayah; skip existing no_sampel. Returns count inserted.
     */
    public function generateSampel(int $idKegiatan, int $idJenis, int $jumlahMaks, string $idWilayah, int $n, ?int $idPembuat = null): int
    {
        if ($n < 1 || $n > $jumlahMaks) {
            return 0;
        }
        $existing = $this->select('no_sampel')
            ->where('id_kegiatan', $idKegiatan)
            ->where('id_jenis', $idJenis)
            ->where('id_wilayah', $idWilayah)
            ->findAll();
        $existSet = [];
        foreach ($existing as $e) {
            $existSet[(int) $e['no_sampel']] = true;
        }
        $inserted = 0;
        for ($i = 1; $i <= $n; $i++) {
            if (isset($existSet[$i])) {
                continue;
            }
            $ok = $this->insert([
                'id_kegiatan' => $idKegiatan,
                'id_jenis'    => $idJenis,
                'id_wilayah'  => $idWilayah,
                'no_sampel'   => $i,
                'id_pembuat'  => $idPembuat,
            ]);
            if ($ok) {
                $inserted++;
            }
        }
        return $inserted;
    }
}
