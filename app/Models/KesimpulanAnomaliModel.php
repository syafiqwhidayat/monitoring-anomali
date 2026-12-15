<?php

namespace App\Models;

use CodeIgniter\Model;

class KesimpulanAnomaliModel extends Model
{
    protected $table = 'kesimpulan_anomali';
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'date_created';
    protected $updatedField = 'date_updated';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_kategori_anomali',
        'kode_wilayah',
        'detil_anomali',
        'hasil_kesimpulan',
        'is_request',
        'date_created',
        'date_updated'
    ];

    /**
     * Get records that need summarization.
     * These are records where is_request = 1 and there is a newer confirmation in the anomali table.
     */
    public function getPendingSummaries()
    {
        $db = \Config\Database::connect();

        $builder = $this->builder();
        $builder->select('kesimpulan_anomali.*, kategori_anomali.detil_anomali, kategori_anomali.definisi_anomali');
        $builder->join('kategori_anomali', 'kategori_anomali.id = kesimpulan_anomali.id_kategori_anomali');
        $builder->join('anomali', 'anomali.id_kategori_anomali = kesimpulan_anomali.id_kategori_anomali');
        
        $builder->where('kesimpulan_anomali.is_request', 1);
        $builder->where('anomali.konfirmasi IS NOT NULL');
        $builder->where('anomali.konfirmasi !=', '');
        $builder->where('anomali.is_sistem', 0);
        
        // Logic: Only if confirmation was updated after the last summary update
        $builder->where('anomali.date_updated >', 'kesimpulan_anomali.date_updated');
        
        // Grouping and concatenating the new confirmations for the prompt
        $builder->groupBy('kesimpulan_anomali.id');
        $builder->select("GROUP_CONCAT(DISTINCT anomali.konfirmasi SEPARATOR '\\n') as teksJawabanBaru");
        
        return $builder->get()->getResultArray();
    }

    public function updateSummary($id, $hasil_kesimpulan)
    {
        return $this->update($id, [
            'hasil_kesimpulan' => $hasil_kesimpulan,
            'date_updated'     => date('Y-m-d H:i:s')
        ]);
    }
}
