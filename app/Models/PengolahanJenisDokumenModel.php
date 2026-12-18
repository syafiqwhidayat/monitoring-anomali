<?php

namespace App\Models;

use CodeIgniter\Model;

class PengolahanJenisDokumenModel extends Model
{
    protected $table            = 'pengolahan_jenis_dokumen';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_kegiatan', 'kode', 'nama', 'jumlah_maks', 'id_pembuat'];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'date_created';
    protected $updatedField  = 'date_updated';

    public function listByKegiatan(int $idKegiatan): array
    {
        return $this->where('id_kegiatan', $idKegiatan)->orderBy('kode', 'ASC')->findAll();
    }
}
