<?php

namespace App\Models;

use CodeIgniter\Model;

class PengolahanPetugasModel extends Model
{
    protected $table            = 'pengolahan_petugas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_kegiatan', 'id_user', 'id_pembuat'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'date_created';
    protected $updatedField  = '';

    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Kegiatan yang ditugaskan ke user sebagai petugas pengolahan (mitra).
     */
    public function getKegiatanByUser(int $userId): array
    {
        return $this->select('pengolahan_petugas.id_kegiatan AS id, k.nama_kegiatan AS nama, k.is_rt, k.level_wilayah')
            ->join('kegiatan k', 'k.id = pengolahan_petugas.id_kegiatan')
            ->where('pengolahan_petugas.id_user', $userId)
            ->orderBy('pengolahan_petugas.id_kegiatan', 'DESC')
            ->findAll();
    }

    public function isPetugasKegiatan(int $userId, int $idKegiatan): bool
    {
        return (bool) $this->where('id_user', $userId)->where('id_kegiatan', $idKegiatan)->first();
    }

    /**
     * Akses menu pengolahan: organik (superadmin/admin/operator) atau mitra
     * yang terdaftar sebagai petugas pengolahan pada kegiatan aktif.
     */
    public function bolehAkses(string $role, int $userId, int $idKegiatan): bool
    {
        if (in_array($role, ['superadmin', 'admin', 'operator'], true)) {
            return true;
        }

        if ($role === 'mitra' && $idKegiatan > 0) {
            try {
                return $this->isPetugasKegiatan($userId, $idKegiatan);
            } catch (\Throwable $e) {
                // Tabel pengolahan_petugas belum ada (sebelum P2).
                return false;
            }
        }

        return false;
    }
}
