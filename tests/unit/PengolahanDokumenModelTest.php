<?php

use App\Models\PengolahanDokumenModel;
use App\Models\PengolahanJenisDokumenModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class PengolahanDokumenModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh = true;

    private function seedBase(): int
    {
        $this->db->table('kegiatan')->insert(['id' => 1, 'nama_kegiatan' => 'Keg Test']);
        $this->db->table('wilayah')->insert(['id' => 'W1', 'nm_sls' => 'SLS 1']);
        $this->db->table('users')->insert(['id' => 10, 'name' => 'Petugas']);
        return 1;
    }

    public function testGenerateSampelDanListUrut(): void
    {
        $this->seedBase();
        $jenisModel = new PengolahanJenisDokumenModel();
        $jenisId = $jenisModel->insert([
            'id_kegiatan' => 1,
            'kode' => 'TES',
            'nama' => 'Tes Jenis',
            'jumlah_maks' => 5,
            'id_pembuat' => 10,
        ], true);

        $dokModel = new PengolahanDokumenModel();
        $inserted = $dokModel->generateSampel(1, (int) $jenisId, 5, 'W1', 3, 10);
        $this->assertSame(3, $inserted);

        $rows = $dokModel->listByJenisWilayah(1, (int) $jenisId, 'W1');
        $this->assertCount(3, $rows);
        $this->assertSame(1, (int) $rows[0]['no_sampel']);
        $this->assertSame(2, (int) $rows[1]['no_sampel']);
        $this->assertSame(3, (int) $rows[2]['no_sampel']);

        // generate lagi N=3 tidak menambah duplikat
        $inserted2 = $dokModel->generateSampel(1, (int) $jenisId, 5, 'W1', 3, 10);
        $this->assertSame(0, $inserted2);
    }

    public function testToggleIpdsMenyalakanSm(): void
    {
        $this->seedBase();
        $jenisModel = new PengolahanJenisDokumenModel();
        $jenisId = $jenisModel->insert([
            'id_kegiatan' => 1, 'kode' => 'TES', 'nama' => 'Tes', 'jumlah_maks' => 2, 'id_pembuat' => 10,
        ], true);
        $dokModel = new PengolahanDokumenModel();
        $dokModel->generateSampel(1, (int) $jenisId, 2, 'W1', 1, 10);
        $rows = $dokModel->listByJenisWilayah(1, (int) $jenisId, 'W1');
        $id = (int) $rows[0]['id'];

        $updated = $dokModel->toggleStatus($id, 1, 'diterima_ipds', 10);
        $this->assertSame(1, (int) $updated['diterima_ipds']);
        $this->assertSame(1, (int) $updated['diterima_sm']);
    }

    public function testToggleDiolahMencatatPetugasDanWaktu(): void
    {
        $this->seedBase();
        $jenisModel = new PengolahanJenisDokumenModel();
        $jenisId = $jenisModel->insert([
            'id_kegiatan' => 1, 'kode' => 'TES', 'nama' => 'Tes', 'jumlah_maks' => 2, 'id_pembuat' => 10,
        ], true);
        $dokModel = new PengolahanDokumenModel();
        $dokModel->generateSampel(1, (int) $jenisId, 2, 'W1', 1, 10);
        $rows = $dokModel->listByJenisWilayah(1, (int) $jenisId, 'W1');
        $id = (int) $rows[0]['id'];

        $updated = $dokModel->toggleStatus($id, 1, 'diolah', 10);
        $this->assertSame(1, (int) $updated['diolah']);
        $this->assertSame(10, (int) $updated['id_petugas_entri']);
        $this->assertNotEmpty($updated['waktu_entri']);

        $updated2 = $dokModel->toggleStatus($id, 1, 'diolah', 10);
        $this->assertSame(0, (int) $updated2['diolah']);
        $this->assertNull($updated2['id_petugas_entri']);
        $this->assertNull($updated2['waktu_entri']);
    }
}
