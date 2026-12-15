<?php

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class TitikBangunanKegiatanTables extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        // Tabel konteks minimal untuk unit test TitikBangunanKegiatanModel.
        // Pola: tanpa FK keras (mengikuti migration catatan-perbaikan).
        $this->forge->addField([
            'id'         => ['type' => 'VARCHAR', 'constraint' => 16],
            'nm_sls'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'kd_subsls'  => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'kd_sls'     => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'kd_des'     => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'kd_kec'     => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
            'kd_kab'     => ['type' => 'VARCHAR', 'constraint' => 32, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('wilayah', true);

        $this->forge->addField('id');
        $this->forge->addField([
            'name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->createTable('users', true);

        $this->forge->addField('id');
        $this->forge->addField([
            'id_wilayah'  => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
            'id_kegiatan' => ['type' => 'INT', 'constraint' => 11],
            'id_ppl'      => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'id_pml'      => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'id_koseka'   => ['type' => 'INT', 'constraint' => 11, 'null' => true],
        ]);
        $this->forge->createTable('wilayah_tugas', true);

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_kegiatan'     => ['type' => 'INT', 'constraint' => 11],
            'id_wilayah'      => ['type' => 'VARCHAR', 'constraint' => 16],
            'no_bangunan'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'nama_krt'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'latitude'        => ['type' => 'DECIMAL', 'constraint' => '10,7'],
            'longitude'       => ['type' => 'DECIMAL', 'constraint' => '10,7'],
            'sumber_koordinat'=> ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'manual'],
            'id_pembuat'      => ['type' => 'INT', 'constraint' => 11],
            'id_pengubah'     => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'date_created'    => ['type' => 'DATETIME', 'null' => true],
            'date_updated'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        // Unique key: nomor bangunan unik per (id_wilayah, id_kegiatan).
        $this->forge->addUniqueKey(['id_wilayah', 'id_kegiatan', 'no_bangunan'], 'uk_tbk_wil_keg_no');
        $this->forge->addKey(['id_kegiatan', 'id_wilayah'], false, false, 'idx_tbk_keg_wil');
        $this->forge->addKey('id_pembuat', false, false, 'idx_tbk_pembuat');
        $this->forge->createTable('titik_bangunan_kegiatan', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('titik_bangunan_kegiatan', true);
        $this->forge->dropTable('wilayah_tugas', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('wilayah', true);
    }
}
