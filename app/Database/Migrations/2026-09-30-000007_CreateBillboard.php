<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBillboard extends Migration
{
    public function up()
    {
        // bb_jenis - Jenis Billboard
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'varchar', 'constraint' => 30], // Baliho Frontlight, Baliho Backlight, Neon Box
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->createTable('bb_jenis', true);

        // bb_lahan - Pemilik Lahan Billboard
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'biaya'      => ['type' => 'int', 'constraint' => 11], // biaya sewa lahan dalam hitungan bulan
            'periode'    => ['type' => 'tinyint', 'constraint' => 2], // masa sewa lahan dalam hitungan bulan
            'tgl_bayar'  => ['type' => 'date'], // tanggal pembayaran sewa lahan
            'tgl_awal'   => ['type' => 'date'], // tanggal awal sewa lahan
            'tgl_akhir'  => ['type' => 'date'], // tanggal akhir sewa lahan
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bb_lahan');

        // bb - Data Billboard
        $this->forge->addField([
            'id'           => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bb_jenis_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'bb_lahan_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'kode'         => ['type' => 'varchar', 'constraint' => 10], // BL-001, BL-002, BL-003
            'nama'         => ['type' => 'varchar', 'constraint' => 100], // Baliho A. Yani
            'lebar'        => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'panjang'      => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'jumlah'       => ['type' => 'tinyint', 'constraint' => 2],   // banyaknya bb pada satu lokasi yang sama (unit)
            'alamat'       => ['type' => 'varchar', 'constraint' => 100], // Jl. Ahmad Yani By Pass - Kota Cirebon
            'kota'         => ['type' => 'varchar', 'constraint' => 20],  // Kota Cirebon
            'latitude'     => ['type' => 'double', 'null' => true],
            'longitude'    => ['type' => 'double', 'null' => true],
            'status_sewa'  => ['type' => 'tinyint', 'constraint' => 1, 'default' => 1], // 0 = Tersewa, 1 = Tersedia
            'status_aktif' => ['type' => 'tinyint', 'constraint' => 1, 'default' => 1], // 0 = Nonaktif (tidak bisa disewa), 1 = Aktif (bisa disewa)
            'foto'         => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'keterangan'   => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'user_buat'    => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_ubah'    => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'   => ['type' => 'timestamp', 'null' => true],
            'updated_at'   => ['type' => 'timestamp', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bb_jenis_id', 'bb_jenis', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('bb_lahan_id', 'bb_lahan', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_buat', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_ubah', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bb');

        // bb_sewa - Sewa Billboard
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bb_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'konsumen_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // konsumen yang menyewa billboard
            'periode'     => ['type' => 'tinyint', 'constraint' => 2], // masa sewa billboard dalam hitungan bulan
            'tgl_bayar'   => ['type' => 'date'], // tanggal pembayaran sewa lahan
            'tgl_awal'    => ['type' => 'date', 'null' => true], // tanggal awal sewa billboard
            'tgl_akhir'   => ['type' => 'date', 'null' => true], // tanggal akhir sewa billboard
            'status'      => ['type' => 'tinyint', 'constraint' => 1, 'default' => 1], // 0 = Aktif, 1 = Selesai
            'created_at'  => ['type' => 'timestamp', 'null' => true],
            'updated_at'  => ['type' => 'timestamp', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bb_id', 'bb', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('konsumen_id', 'konsumen', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bb_sewa');

        // bb_bayar - Pembayaran Lahan Billboard
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bb_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'bb_lahan_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'nomor'       => ['type' => 'varchar', 'constraint' => 10, 'null' => true], // nomor bukti pembayaran
            'biaya'       => ['type' => 'int', 'constraint' => 11], // biaya sewa lahan dalam hitungan bulan
            'periode'     => ['type' => 'tinyint', 'constraint' => 2], // masa sewa lahan dalam hitungan bulan
            'tgl_bayar'   => ['type' => 'date'], // tanggal pembayaran sewa lahan
            'tgl_awal'    => ['type' => 'date'], // tanggal awal sewa lahan
            'tgl_akhir'   => ['type' => 'date'], // tanggal akhir sewa lahan
            'created_at'  => ['type' => 'timestamp', 'null' => true],
            'updated_at'  => ['type' => 'timestamp', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bb_id', 'bb', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('bb_lahan_id', 'bb_lahan', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bb_bayar');
    }

    public function down()
    {
        $this->forge->dropTable('bb_sewa');
        $this->forge->dropTable('bb');
        $this->forge->dropTable('bb_lahan');
        $this->forge->dropTable('bb_jenis');
        $this->forge->dropTable('bb_bayar');
    }
}
