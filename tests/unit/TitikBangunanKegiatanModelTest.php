<?php

use App\Models\TitikBangunanKegiatanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class TitikBangunanKegiatanModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $refresh = true;

    private function seedPetugas(): void
    {
        $this->db->table('wilayah_tugas')->insertBatch([
            ['id_wilayah' => 'W1', 'id_kegiatan' => 1, 'id_pml' => 10, 'id_ppl' => 11, 'id_koseka' => 12],
            ['id_wilayah' => 'W2', 'id_kegiatan' => 1, 'id_pml' => 10, 'id_ppl' => 13, 'id_koseka' => null],
        ]);
    }

    public function testPeranPplPmlKosekaDariWilayahTugas(): void
    {
        $this->seedPetugas();
        $model = new TitikBangunanKegiatanModel();

        $this->assertSame(['ppl'], $model->getPeran(1, 11));
        $this->assertSame(['ppl'], $model->getPeran(1, 13));
        $this->assertSame(['pml'], $model->getPeran(1, 10));
        $this->assertSame(['koseka'], $model->getPeran(1, 12));
        $this->assertSame([], $model->getPeran(1, 99));
        $this->assertSame([], $model->getPeran(2, 11));
    }

    public function testHanyaPplYangBolehKelola(): void
    {
        $this->seedPetugas();
        $model = new TitikBangunanKegiatanModel();

        $this->assertTrue($model->bolehKelola(1, 11));   // ppl
        $this->assertTrue($model->bolehKelola(1, 13));   // ppl
        $this->assertFalse($model->bolehKelola(1, 10));  // pml hanya pantau
        $this->assertFalse($model->bolehKelola(1, 12));  // koseka hanya pantau
        $this->assertFalse($model->bolehKelola(1, 99));  // bukan petugas
    }

    public function testBolehKelolaWilayahHanyaUntukPplPadaWilayahDanKegiatanYangTepat(): void
    {
        $this->seedPetugas();
        $model = new TitikBangunanKegiatanModel();

        // PPL 11 di W1 kegiatan 1 -> boleh
        $this->assertTrue($model->bolehKelolaWilayah(1, 11, 'W1'));
        // PPL 11 bukan di W2
        $this->assertFalse($model->bolehKelolaWilayah(1, 11, 'W2'));
        // PPL 13 di W2
        $this->assertTrue($model->bolehKelolaWilayah(1, 13, 'W2'));
        // PML/Koseka punya penugasan tapi bukan PPL -> tidak boleh kelola
        $this->assertFalse($model->bolehKelolaWilayah(1, 10, 'W1'));
        $this->assertFalse($model->bolehKelolaWilayah(1, 12, 'W1'));
        // Bukan petugas
        $this->assertFalse($model->bolehKelolaWilayah(1, 99, 'W1'));
        // Kegiatan berbeda
        $this->assertFalse($model->bolehKelolaWilayah(2, 11, 'W1'));
        // id_wilayah kosong
        $this->assertFalse($model->bolehKelolaWilayah(1, 11, ''));
    }

    public function testBolehLihatBerlakuUntukSemuaPetugas(): void
    {
        $this->seedPetugas();
        session()->set('aktif_role', 'mitra');
        $model = new TitikBangunanKegiatanModel();

        // PPL boleh lihat
        $this->assertTrue($model->bolehLihat(1, 11));
        // PML boleh lihat (read-only)
        $this->assertTrue($model->bolehLihat(1, 10));
        // Koseka boleh lihat (read-only)
        $this->assertTrue($model->bolehLihat(1, 12));
        // Bukan petugas -> false
        $this->assertFalse($model->bolehLihat(1, 99));
        // Kegiatan berbeda -> false
        $this->assertFalse($model->bolehLihat(2, 11));
    }

    public function testListByWilayahScopeKegiatanDanWilayah(): void
    {
        $this->seedPetugas();
        $this->db->table('titik_bangunan_kegiatan')->insertBatch([
            ['id_kegiatan' => 1, 'id_wilayah' => 'W1', 'no_bangunan' => '01', 'nama_krt' => 'Budi',  'latitude' => -0.5, 'longitude' => 100.3, 'id_pembuat' => 11],
            ['id_kegiatan' => 1, 'id_wilayah' => 'W1', 'no_bangunan' => '02', 'nama_krt' => 'Siti',  'latitude' => -0.4, 'longitude' => 100.4, 'id_pembuat' => 11],
            ['id_kegiatan' => 1, 'id_wilayah' => 'W2', 'no_bangunan' => '01', 'nama_krt' => 'Andi',  'latitude' => -0.3, 'longitude' => 100.5, 'id_pembuat' => 13],
            ['id_kegiatan' => 2, 'id_wilayah' => 'W1', 'no_bangunan' => '01', 'nama_krt' => 'Lain',  'latitude' => -0.1, 'longitude' => 100.1, 'id_pembuat' => 11],
        ]);

        $model = new TitikBangunanKegiatanModel();
        $rows = $model->listByWilayah(1, 'W1');

        $this->assertCount(2, $rows);
        $this->assertSame('01', $rows[0]['no_bangunan']);
        $this->assertSame('02', $rows[1]['no_bangunan']);
    }

    public function testFindScopedMembatasiKegiatan(): void
    {
        $this->seedPetugas();
        $this->db->table('titik_bangunan_kegiatan')->insert([
            'id_kegiatan' => 1, 'id_wilayah' => 'W1', 'no_bangunan' => '01', 'nama_krt' => 'Budi',
            'latitude' => -0.5, 'longitude' => 100.3, 'id_pembuat' => 11,
        ]);

        $model = new TitikBangunanKegiatanModel();
        $this->assertNotNull($model->findScoped(1, 1));
        $this->assertNull($model->findScoped(1, 2));
        $this->assertNull($model->findScoped(999, 1));
    }

    public function testSumberDanKoordinatValidasi(): void
    {
        $model = new TitikBangunanKegiatanModel();

        $this->assertTrue($model->sumberValid('gps'));
        $this->assertTrue($model->sumberValid('manual'));
        $this->assertTrue($model->sumberValid('geser'));
        $this->assertFalse($model->sumberValid(''));
        $this->assertFalse($model->sumberValid('lain'));

        $this->assertTrue($model->koordinatValid(-6.2, 106.8));
        $this->assertTrue($model->koordinatValid(-90, -180));
        $this->assertTrue($model->koordinatValid(90, 180));

        $this->assertFalse($model->koordinatValid(91, 0));
        $this->assertFalse($model->koordinatValid(0, 181));
        // 0,0 ditolak (bisa jadi data tanpa geotag)
        $this->assertFalse($model->koordinatValid(0.0, 0.0));
    }

    public function testBolehEksporHanyaUntukOrganik(): void
    {
        $model = new TitikBangunanKegiatanModel();

        // Organik: boleh ekspor
        $this->assertTrue($model->bolehEkspor('superadmin'));
        $this->assertTrue($model->bolehEkspor('admin'));
        $this->assertTrue($model->bolehEkspor('operator'));

        // Mitra: tidak boleh
        $this->assertFalse($model->bolehEkspor('mitra'));
        $this->assertFalse($model->bolehEkspor(null));
        $this->assertFalse($model->bolehEkspor(''));
    }

    public function testFindExportRowsMencakupAtributWilayahDanFilterIdWilayah(): void
    {
        $this->seedPetugas();
        $this->db->table('wilayah')->insertBatch([
            ['id' => 'W1', 'kd_kab' => '01', 'kd_kec' => '010', 'kd_des' => '001', 'kd_sls' => '0001', 'kd_subsls' => '0001A', 'nm_sls' => 'SLS-1'],
            ['id' => 'W2', 'kd_kab' => '01', 'kd_kec' => '010', 'kd_des' => '001', 'kd_sls' => '0003', 'kd_subsls' => '0003A', 'nm_sls' => 'SLS-3'],
        ]);
        $this->db->table('titik_bangunan_kegiatan')->insertBatch([
            ['id_kegiatan' => 1, 'id_wilayah' => 'W1', 'no_bangunan' => '01', 'nama_krt' => 'Budi', 'latitude' => -0.5, 'longitude' => 100.3, 'sumber_koordinat' => 'manual', 'id_pembuat' => 11],
            ['id_kegiatan' => 1, 'id_wilayah' => 'W1', 'no_bangunan' => '02', 'nama_krt' => 'Siti', 'latitude' => -0.4, 'longitude' => 100.4, 'sumber_koordinat' => 'gps', 'id_pembuat' => 11],
            ['id_kegiatan' => 1, 'id_wilayah' => 'W2', 'no_bangunan' => '01', 'nama_krt' => 'Andi', 'latitude' => -0.3, 'longitude' => 100.5, 'sumber_koordinat' => 'geser', 'id_pembuat' => 13],
            ['id_kegiatan' => 2, 'id_wilayah' => 'W1', 'no_bangunan' => '01', 'nama_krt' => 'Lain', 'latitude' => -0.1, 'longitude' => 100.1, 'sumber_koordinat' => 'manual', 'id_pembuat' => 11],
        ]);

        $model = new TitikBangunanKegiatanModel();

        // Tanpa filter id_wilayah -> hanya kegiatan 1, semua wilayah, terurut
        $rows = $model->findExportRows(1);
        $this->assertCount(3, $rows);
        $this->assertSame('Budi', $rows[0]['nama_krt']);
        $this->assertSame('01', $rows[0]['no_bangunan']);
        $this->assertSame('0001A', $rows[0]['kd_subsls']);
        $this->assertSame('SLS-1', $rows[0]['nm_sls']);
        $this->assertSame('01', $rows[0]['kd_kab']);
        // Kegiatan 2 harus keluar
        $this->assertSame('W2', $rows[2]['id_wilayah']);
        $this->assertStringNotContainsString('Lain', json_encode($rows));

        // Filter id_wilayah
        $rowsW1 = $model->findExportRows(1, 'W1');
        $this->assertCount(2, $rowsW1);
        foreach ($rowsW1 as $r) {
            $this->assertSame('W1', $r['id_wilayah']);
        }

        // Scope kegiatan: kegiatan 2 punya 1 titik (W1); tidak ada untuk W2
        $rowsK2 = $model->findExportRows(2, 'W1');
        $this->assertCount(1, $rowsK2);
        $this->assertSame('Lain', $rowsK2[0]['nama_krt']);
        $this->assertCount(0, $model->findExportRows(2, 'W2'));
    }
}
