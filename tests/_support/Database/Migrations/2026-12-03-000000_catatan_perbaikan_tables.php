<?php

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class CatatanPerbaikanTables extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'id'     => ['type' => 'VARCHAR', 'constraint' => 16],
            'nm_sls' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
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

        $this->forge->addField('id');
        $this->forge->addField([
            'id_wilayah'   => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
            'id_kegiatan'  => ['type' => 'INT', 'constraint' => 11],
            'kd_assigment' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'kd_krt'       => ['type' => 'VARCHAR', 'constraint' => 3, 'null' => true],
            'kd_art'       => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],
            'nm_krt'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'nm_art'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'kd_nrt'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'nm_nrt'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->createTable('assigment', true);

        $this->forge->addField('id');
        $this->forge->addField([
            'id_kategori_anomali' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'id_assigment'        => ['type' => 'VARCHAR', 'constraint' => 24],
            'konfirmasi'          => ['type' => 'TEXT', 'null' => true],
            'is_lap'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_insert'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'date_created'        => ['type' => 'DATETIME', 'null' => true],
            'date_deleted'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->createTable('anomali', true);

        $this->forge->addField('id');
        $this->forge->addField([
            'kode_anomali'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'detil_anomali' => ['type' => 'TEXT', 'null' => true],
        ]);
        $this->forge->createTable('kategori_anomali', true);

        $this->forge->addField('id');
        $this->forge->addField([
            'id_assigment'    => ['type' => 'INT', 'constraint' => 11],
            'id_pembuat'      => ['type' => 'INT', 'constraint' => 11],
            'kode_catatan'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'catatan'         => ['type' => 'TEXT'],
            'status'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'menunggu'],
            'keterangan'      => ['type' => 'TEXT', 'null' => true],
            'id_konfirmator'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'date_konfirmasi' => ['type' => 'DATETIME', 'null' => true],
            'chat'            => ['type' => 'TEXT', 'null' => true],
            'date_created'    => ['type' => 'DATETIME', 'null' => true],
            'date_updated'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->createTable('catatan_perbaikan', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('catatan_perbaikan', true);
        $this->forge->dropTable('kategori_anomali', true);
        $this->forge->dropTable('anomali', true);
        $this->forge->dropTable('assigment', true);
        $this->forge->dropTable('wilayah_tugas', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('wilayah', true);
    }
}
