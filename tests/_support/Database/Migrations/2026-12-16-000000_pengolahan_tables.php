<?php

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class PengolahanTables extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        // Helper tables (minimal) for unit tests
        $this->forge->addField('id');
        $this->forge->addField([
            'nama_kegiatan' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->createTable('kegiatan', true);

        $this->forge->addField([
            'id'        => ['type' => 'VARCHAR', 'constraint' => 16],
            'nm_sls'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('wilayah', true);

        $this->forge->addField('id');
        $this->forge->addField([
            'name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->createTable('users', true);

        // pengolahan_jenis_dokumen
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_kegiatan'  => ['type' => 'INT', 'constraint' => 11],
            'kode'         => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 150],
            'jumlah_maks'  => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true],
            'id_pembuat'   => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'date_created' => ['type' => 'DATETIME', 'null' => true],
            'date_updated' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_kegiatan', 'kode'], 'uk_pjd_keg_kode');
        $this->forge->addKey('id_kegiatan', false, false, 'idx_pjd_keg');
        $this->forge->createTable('pengolahan_jenis_dokumen', true);

        // pengolahan_petugas
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_kegiatan'  => ['type' => 'INT', 'constraint' => 11],
            'id_user'      => ['type' => 'INT', 'constraint' => 11],
            'id_pembuat'   => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'date_created' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_kegiatan', 'id_user'], 'uk_ppet_keg_user');
        $this->forge->addKey('id_user', false, false, 'idx_ppet_user');
        $this->forge->addKey('id_kegiatan', false, false, 'idx_ppet_keg');
        $this->forge->createTable('pengolahan_petugas', true);

        // pengolahan_dokumen
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_kegiatan'      => ['type' => 'INT', 'constraint' => 11],
            'id_jenis'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_wilayah'       => ['type' => 'VARCHAR', 'constraint' => 16],
            'no_sampel'        => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true],
            'no_bangunan'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'no_rt'            => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'nama_krt'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'diterima_sm'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'diterima_ipds'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'diolah'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'clean'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'id_petugas_entri' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'waktu_entri'      => ['type' => 'DATETIME', 'null' => true],
            'id_petugas_clean' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'waktu_clean'      => ['type' => 'DATETIME', 'null' => true],
            'id_pembuat'       => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'id_pengubah'      => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'date_created'     => ['type' => 'DATETIME', 'null' => true],
            'date_updated'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['id_jenis', 'id_wilayah', 'no_sampel'], 'uk_pdok_jenis_wil_sampel');
        $this->forge->addKey(['id_kegiatan', 'id_jenis'], false, false, 'idx_pdok_keg_jenis');
        $this->forge->addKey(['id_kegiatan', 'id_wilayah'], false, false, 'idx_pdok_keg_wil');
        $this->forge->addKey('id_petugas_entri', false, false, 'idx_pdok_entri');
        $this->forge->addKey('id_petugas_clean', false, false, 'idx_pdok_clean');
        $this->forge->createTable('pengolahan_dokumen', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('pengolahan_dokumen', true);
        $this->forge->dropTable('pengolahan_petugas', true);
        $this->forge->dropTable('pengolahan_jenis_dokumen', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('wilayah', true);
        $this->forge->dropTable('kegiatan', true);
    }
}
