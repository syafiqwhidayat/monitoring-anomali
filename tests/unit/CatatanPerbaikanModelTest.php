<?php

use App\Models\CatatanPerbaikanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class CatatanPerbaikanModelTest extends CIUnitTestCase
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

    public function testPeranDiambilDariWilayahTugasPerKegiatan(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();

        $this->assertSame(['pml'], $model->getPeran(1, 10));
        $this->assertSame(['ppl'], $model->getPeran(1, 11));
        $this->assertSame(['koseka'], $model->getPeran(1, 12));
        $this->assertSame([], $model->getPeran(1, 99));
        $this->assertSame([], $model->getPeran(2, 10));
    }

    public function testHanyaPmlDanKosekaBolehBuatCatatan(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();

        $this->assertTrue($model->bolehBuat(1, 10));  // pml
        $this->assertTrue($model->bolehBuat(1, 12));  // koseka
        $this->assertFalse($model->bolehBuat(1, 11)); // ppl
        $this->assertFalse($model->bolehBuat(1, 99)); // bukan petugas
    }

    public function testPmlDanKosekaBolehKonfirmasi(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();

        $this->assertTrue($model->bolehKonfirmasi(1, 10));  // pml
        $this->assertFalse($model->bolehKonfirmasi(1, 11)); // ppl
        $this->assertTrue($model->bolehKonfirmasi(1, 12));  // koseka
        $this->assertFalse($model->bolehKonfirmasi(1, 99)); // bukan petugas
    }

    public function testNamaDobelTidakAutoPilih(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 1, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi'],
            ['id' => 2, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi'],
            ['id' => 3, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Siti'],
            ['id' => 4, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K4', 'nm_krt' => 'Budi'],
        ]);

        $model = new CatatanPerbaikanModel();

        $dobel = $model->cocokkanPending(1, 'W1', '  budi ');
        $this->assertNull($dobel['pilih']);
        $this->assertCount(2, $dobel['kandidat']);

        $tunggal = $model->cocokkanPending(1, 'W1', 'Siti');
        $this->assertSame(3, $tunggal['pilih']);
        $this->assertCount(1, $tunggal['kandidat']);

        $lainWilayah = $model->cocokkanPending(1, 'W2', 'Siti');
        $this->assertNull($lainWilayah['pilih']);
        $this->assertSame([], $lainWilayah['kandidat']);
    }

    public function testPastikanAssigmentPakaiBarisAdaAtauBuatPending(): void
    {
        $this->db->table('assigment')->insertBatch([
            ['id' => 1, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K1', 'nm_krt' => 'Budi'],
            ['id' => 2, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Siti'],
            ['id' => 3, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Dobel'],
            ['id' => 4, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Dobel'],
        ]);

        $model = new CatatanPerbaikanModel();

        // Nama cocok dengan KRT yang sudah punya kd_assigment -> pakai id lama.
        $this->assertSame(['id' => 1, 'kandidat' => []], $model->pastikanAssigment(1, 'W1', '  budi '));

        // Pending tunggal -> pakai id pending, tidak menambah baris.
        $this->assertSame(['id' => 2, 'kandidat' => []], $model->pastikanAssigment(1, 'W1', 'Siti'));

        // Pending dobel -> tidak memilih, tidak menambah baris.
        $dobel = $model->pastikanAssigment(1, 'W1', 'Dobel');
        $this->assertNull($dobel['id']);
        $this->assertCount(2, $dobel['kandidat']);

        $this->assertSame(4, $this->db->table('assigment')->countAllResults());

        // Tidak ada yang cocok -> buat baris pending baru.
        $baru = $model->pastikanAssigment(1, 'W1', 'Andi');
        $this->assertNotNull($baru['id']);
        $this->assertSame(5, $this->db->table('assigment')->countAllResults());
        $row = $this->db->table('assigment')->where('id', $baru['id'])->get()->getRowArray();
        $this->assertNull($row['kd_assigment']);
        $this->assertSame('Andi', $row['nm_krt']);
    }

    public function testWilayahPeranDibatasiPeranYangDiminta(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();

        $this->assertSame(['W1', 'W2'], $model->wilayahPeran(1, 10)); // pml di dua wilayah
        $this->assertSame(['W1'], $model->wilayahPeran(1, 11)); // ppl
        $this->assertSame(['W1'], $model->wilayahPeran(1, 11, ['ppl']));
        $this->assertSame([], $model->wilayahPeran(1, 11, ['pml']));
        $this->assertSame([], $model->wilayahPeran(1, 11, ['admin']));
        $this->assertSame([], $model->wilayahPeran(1, 99));
    }

    public function testPeranChatMencakupPmlPplDanKoseka(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();

        $this->assertTrue($model->bolehChat(1, 10));
        $this->assertTrue($model->bolehChat(1, 11));
        $this->assertTrue($model->bolehChat(1, 12));
        $this->assertFalse($model->bolehChat(1, 99));
        $this->assertFalse($model->bolehChat(2, 10));
    }

    public function testBolehLihatKonfirmasiDanChatDibatasiWilayah(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();
        $rowW1 = ['id_wilayah' => 'W1'];
        $rowW2 = ['id_wilayah' => 'W2'];

        // Admin lihat semua, tapi tidak boleh chat/konfirmasi kalau bukan petugas.
        $this->assertTrue($model->bolehLihatCatatan($rowW2, 'admin', 1, 99));
        $this->assertFalse($model->bolehKonfirmasiCatatan($rowW1, 1, 99));
        $this->assertFalse($model->bolehChatCatatan($rowW1, 1, 99));

        // PML hanya pada wilayahnya; PPL tidak boleh konfirmasi.
        $this->assertTrue($model->bolehLihatCatatan($rowW1, 'mitra', 1, 11));
        $this->assertFalse($model->bolehLihatCatatan($rowW2, 'mitra', 1, 11));
        $this->assertFalse($model->bolehKonfirmasiCatatan($rowW1, 1, 11));

        // Koseka boleh chat dan konfirmasi di wilayahnya.
        $this->assertTrue($model->bolehChatCatatan($rowW1, 1, 12));
        $this->assertTrue($model->bolehKonfirmasiCatatan($rowW1, 1, 12));
        $this->assertFalse($model->bolehKonfirmasiCatatan($rowW2, 1, 12));

        // PPL di W2 punya chat W2, bukan W1.
        $this->assertTrue($model->bolehChatCatatan($rowW2, 1, 13));
        $this->assertFalse($model->bolehChatCatatan($rowW1, 1, 13));
    }

    public function testHanyaPmlDanKosekaBolehEditDiWilayahnya(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();
        $rowW1 = ['id_wilayah' => 'W1'];
        $rowW2 = ['id_wilayah' => 'W2'];

        $this->assertTrue($model->bolehEditCatatan($rowW1, 1, 10));  // pml di W1
        $this->assertTrue($model->bolehEditCatatan($rowW1, 1, 12));  // koseka di W1
        $this->assertFalse($model->bolehEditCatatan($rowW1, 1, 11)); // ppl tidak boleh edit
        $this->assertFalse($model->bolehEditCatatan($rowW1, 1, 99)); // bukan petugas
        $this->assertFalse($model->bolehEditCatatan($rowW2, 1, 12)); // koseka hanya di W1
    }

    public function testChatTertutupSaatCatatanDijawab(): void
    {
        $this->seedPetugas();
        $model = new CatatanPerbaikanModel();

        $dijawab   = ['id_wilayah' => 'W1', 'status' => 'dijawab'];
        $belum     = ['id_wilayah' => 'W1', 'status' => 'belum'];
        $menunggu  = ['id_wilayah' => 'W1', 'status' => 'menunggu'];

        $this->assertFalse($model->bolehChatCatatan($dijawab, 1, 10));
        $this->assertTrue($model->bolehChatCatatan($belum, 1, 10));
        $this->assertTrue($model->bolehChatCatatan($menunggu, 1, 10));
    }

    public function testCariDetailMembatasiKegiatanDanMenyertakanChat(): void
    {
        $this->db->table('assigment')->insert([
            'id' => 8, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => 'K8', 'nm_krt' => 'Budi',
        ]);
        $this->db->table('catatan_perbaikan')->insert([
            'id' => 80, 'id_assigment' => 8, 'id_pembuat' => 10, 'kode_catatan' => '1.30',
            'catatan' => 'Cek UL', 'status' => 'belum', 'keterangan' => 'Belum diperbaiki',
            'id_konfirmator' => 11, 'date_konfirmasi' => '2026-01-02 10:00:00',
            'chat' => '[{"email":"ppl@bps.go.id","pesan":"Sudah dicek","waktu":"2026-01-02 09:00:00"}]',
        ]);

        $model = new CatatanPerbaikanModel();
        $row = $model->cariDetail(80, 1);

        $this->assertNotNull($row);
        $this->assertSame('K8', $row['kd_assigment']);
        $this->assertSame('belum', $row['status']);
        $this->assertSame('Belum diperbaiki', $row['keterangan']);
        $this->assertSame(11, (int) $row['id_konfirmator']);
        $this->assertStringContainsString('Sudah dicek', $row['chat']);
        $this->assertNull($model->cariDetail(80, 2));
    }

    public function testRiwayatMenggabungkanCatatanDanAnomaliAktif(): void
    {
        $this->db->table('assigment')->insert([
            'id' => 7, 'id_wilayah' => 'W1', 'id_kegiatan' => 1, 'kd_assigment' => null, 'nm_krt' => 'Budi',
        ]);
        $this->db->table('anomali')->insertBatch([
            ['id' => 70, 'id_assigment' => '7', 'konfirmasi' => '', 'date_created' => '2026-01-01 00:00:00', 'date_deleted' => null],
            ['id' => 71, 'id_assigment' => '7', 'konfirmasi' => '', 'date_created' => '2026-01-02 00:00:00', 'date_deleted' => '2026-01-03 00:00:00'],
        ]);

        $model = new CatatanPerbaikanModel();
        $model->insert([
            'id_assigment' => 7,
            'id_pembuat'   => 10,
            'kode_catatan' => '1.30',
            'catatan'      => 'Perbaiki nama',
        ]);

        $riwayat = $model->riwayat(7);

        $this->assertCount(1, $riwayat['catatan']);
        $this->assertSame('1.30', $riwayat['catatan'][0]['kode_catatan']);
        $this->assertCount(1, $riwayat['anomali']);
        $this->assertSame('70', (string) $riwayat['anomali'][0]['id']);
    }
}
