<?php

use App\Models\AssigmentModel;
use App\Models\CatatanPerbaikanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class AssigmentModelTest extends CIUnitTestCase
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

    public function testAksesMenuAssigmentTolakPpl(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();

        $this->assertTrue($model->bolehKelolaAssigment('superadmin', 1, 99));
        $this->assertTrue($model->bolehKelolaAssigment('admin', 1, 99));
        $this->assertTrue($model->bolehKelolaAssigment('operator', 1, 99));
        $this->assertTrue($model->bolehKelolaAssigment('mitra', 1, 10));  // pml
        $this->assertTrue($model->bolehKelolaAssigment('mitra', 1, 12));  // koseka
        $this->assertFalse($model->bolehKelolaAssigment('mitra', 1, 11)); // ppl
        $this->assertFalse($model->bolehKelolaAssigment('mitra', 1, 99)); // bukan petugas
    }

    public function testUbahNamaTidakMengubahKdAssigment(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 1, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K1', 'nm_krt' => 'Budi'],
            ['id' => 2, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Siti'],
        ]);

        $model = new AssigmentModel();
        $this->assertTrue($model->ubahNama(1, 1, '  Budi Baru  '));
        $this->assertTrue($model->ubahNama(2, 1, 'Siti Baru'));

        $match = $this->db->table('assigment')->where('id', 1)->get()->getRowArray();
        $this->assertSame('Budi Baru', $match['nm_krt']);
        $this->assertSame('K1', $match['kd_assigment']);

        $unmatch = $this->db->table('assigment')->where('id', 2)->get()->getRowArray();
        $this->assertSame('Siti Baru', $unmatch['nm_krt']);
        $this->assertNull($unmatch['kd_assigment']);
    }

    public function testNamaDobelCaseInsensitiveDanMengabaikanDiriSendiri(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 1, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K1', 'nm_krt' => 'Budi'],
            ['id' => 2, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Siti'],
        ]);

        $model = new AssigmentModel();

        $this->assertTrue($model->namaDobel(1, 'W1', '  budi ', 2));
        $this->assertFalse($model->namaDobel(1, 'W1', 'Budi', 1));
        $this->assertFalse($model->namaDobel(1, 'W2', 'Budi', 2));
    }

    public function testGabungkanMemindahkanRelasiLaluMenghapusSumber(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 5, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi lama'],
            ['id' => 6, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K6', 'nm_krt' => 'Budi resmi'],
        ]);
        $this->db->table('catatan_perbaikan')->insertBatch([
            ['id' => 50, 'id_assigment' => 5, 'id_pembuat' => 10, 'kode_catatan' => '1.1', 'catatan' => 'A'],
            ['id' => 51, 'id_assigment' => 5, 'id_pembuat' => 10, 'kode_catatan' => '1.2', 'catatan' => 'B'],
            ['id' => 52, 'id_assigment' => 6, 'id_pembuat' => 10, 'kode_catatan' => '1.3', 'catatan' => 'C'],
        ]);
        $this->db->table('anomali')->insertBatch([
            ['id' => 60, 'id_assigment' => '5', 'date_deleted' => null],
            ['id' => 61, 'id_assigment' => '5', 'date_deleted' => '2026-01-01 00:00:00'],
            ['id' => 62, 'id_assigment' => '6', 'date_deleted' => null],
        ]);

        $model = new AssigmentModel();
        $this->assertTrue($model->gabungkan(5, 6, 1));

        $this->assertSame(0, $this->db->table('assigment')->where('id', 5)->countAllResults());
        $this->assertSame(3, $this->db->table('catatan_perbaikan')->where('id_assigment', 6)->countAllResults());
        $this->assertSame(0, $this->db->table('anomali')->where('id_assigment', '5')->countAllResults());
        $this->assertSame(3, $this->db->table('anomali')->where('id_assigment', '6')->countAllResults());
    }

    public function testGabungkanMenolakSumberYangSudahMatchTanpaMemindahkanRelasi(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 5, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K5', 'nm_krt' => 'Sumber'],
            ['id' => 6, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K6', 'nm_krt' => 'Target'],
        ]);
        $this->db->table('catatan_perbaikan')->insert([
            'id' => 50, 'id_assigment' => 5, 'id_pembuat' => 10, 'kode_catatan' => '1.1', 'catatan' => 'A',
        ]);

        $model = new AssigmentModel();
        $this->assertFalse($model->gabungkan(5, 6, 1));

        $this->assertSame(1, $this->db->table('catatan_perbaikan')->where('id_assigment', 5)->countAllResults());
        $this->assertSame(1, $this->db->table('assigment')->where('id', 5)->countAllResults());
    }

    public function testCariMembatasiKegiatanDanWilayah(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 1, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K1', 'nm_krt' => 'Budi'],
            ['id' => 2, 'id_wilayah' => 'W2', 'id_kegiatan' => 1, 'kd_assigment' => 'K2', 'nm_krt' => 'Siti'],
            ['id' => 3, 'id_wilayah' => 'W3', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Andi'],
        ]);

        $model = new AssigmentModel();

        $this->assertNotNull($model->cari(1, 1, null));
        $this->assertNotNull($model->cari(1, 1, ['W1']));
        $this->assertNull($model->cari(2, 1, ['W1'])); // wilayah lain
        $this->assertNull($model->cari(1, 2, ['W1'])); // kegiatan lain

        $targets = $model->targetMatch(1, 'W1');
        $this->assertCount(1, $targets);
        $this->assertSame('K1', $targets[0]['kd_assigment']);
    }

    public function testDaftarMenghitungRelasiDanFilter(): void
    {
        $this->db->table('wilayah')->insertBatch([
            ['id' => 'W1', 'nm_sls' => 'Desa Satu'],
            ['id' => 'W2', 'nm_sls' => 'Desa Dua'],
        ]);
        $this->db->table('assigment')->insertBatch([
            ['id' => 1, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi'],
            ['id' => 2, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K2', 'nm_krt' => 'Siti'],
            ['id' => 3, 'id_wilayah' => 'W2', 'id_kegiatan' => 1, 'kd_assigment' => 'K3', 'nm_krt' => 'Andi'],
        ]);
        $this->db->table('catatan_perbaikan')->insert([
            'id' => 50, 'id_assigment' => 1, 'id_pembuat' => 10, 'kode_catatan' => '1.1', 'catatan' => 'A',
        ]);
        $this->db->table('anomali')->insertBatch([
            ['id' => 60, 'id_assigment' => '1', 'date_deleted' => null],
            ['id' => 61, 'id_assigment' => '1', 'date_deleted' => '2026-01-01 00:00:00'],
            ['id' => 62, 'id_assigment' => '2', 'date_deleted' => null],
        ]);

        $model = new AssigmentModel();

        $this->assertSame(3, $model->hitungDaftar(1, null, '', ''));
        $this->assertSame(1, $model->hitungDaftar(1, ['W1'], 'unmatch', ''));
        $this->assertSame(1, $model->hitungDaftar(1, ['W1'], 'match', 'siti'));
        $this->assertSame(1, $model->hitungDaftar(1, null, '', 'K2'));

        $rows = $model->daftar(1, ['W1'], '', '', 10, 0);
        $this->assertCount(2, $rows);
        $this->assertSame('Desa Satu', $rows[0]['nm_sls']);
        $this->assertSame(1, (int) $rows[0]['jml_catatan']);
        $this->assertSame(1, (int) $rows[0]['jml_anomali']); // anomali terhapus tidak dihitung
        $this->assertSame(1, (int) $rows[1]['jml_anomali']);
    }

    public function testGetOrInsertMenautkanPendingUnikTanpaInsertDobel(): void
    {
        $this->db->table('assigment')->insert([
            'id' => 10, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi',
        ]);

        $model = new AssigmentModel();
        $id = $model->getOrInsert([
            'id_assigment' => 'KD-001',
            'id_wilayah'   => 'W1',
            'nurt'         => '001',
            'nama_krt'     => ' budi ',
        ], 1);

        $this->assertSame(10, (int) $id);
        $this->assertSame(1, $this->db->table('assigment')->countAllResults());
        $row = $this->db->table('assigment')->where('id', 10)->get()->getRowArray();
        $this->assertSame('KD-001', $row['kd_assigment']);
        $this->assertSame('001', $row['kd_krt']);
    }

    public function testGetOrInsertTidakAutoLinkNamaDobel(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 10, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi'],
            ['id' => 11, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi'],
        ]);

        $model = new AssigmentModel();
        $id = $model->getOrInsert([
            'id_assigment' => 'KD-002',
            'id_wilayah'   => 'W1',
            'nama_krt'     => 'Budi',
        ], 1);

        $this->assertNotSame(10, (int) $id);
        $this->assertNotSame(11, (int) $id);
        $this->assertSame(3, $this->db->table('assigment')->countAllResults()); // insert baru, pending tetap
        $this->assertSame(2, $this->db->table('assigment')->where('kd_assigment', null)->countAllResults());
        $baru = $this->db->table('assigment')->where('id', $id)->get()->getRowArray();
        $this->assertSame('KD-002', $baru['kd_assigment']);
    }

    public function testGetOrInsertAbaikanKdKosongSaatLookup(): void
    {
        $this->db->table('assigment')->insert([
            'id' => 10, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Lama',
        ]);

        $model = new AssigmentModel();
        $id = $model->getOrInsert([
            'id_assigment' => '',
            'id_wilayah'   => 'W1',
            'nama_krt'     => 'Baru',
        ], 1);

        // kd kosong tidak boleh menaut ke baris pending mana pun; harus insert baru.
        $this->assertNotSame(10, (int) $id);
        $this->assertSame(2, $this->db->table('assigment')->countAllResults());
        $row = $this->db->table('assigment')->where('id', 10)->get()->getRowArray();
        $this->assertNull($row['kd_assigment']);
    }
}
