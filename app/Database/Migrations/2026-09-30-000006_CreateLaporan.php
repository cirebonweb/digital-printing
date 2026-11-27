<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Laporan harian (penutupan kas) beserta isian dan catatannya.
 *
 * Acuan: K-29 (petugas laporan memakai users.id; data lama hanya berisi nama
 * sehingga disiapkan kolom nama cadangan), K-96 (modul pengeluaran khusus
 * ditunda, tetap memakai kolom pengeluaran pada laporan_isi), K-98.
 *
 * laporan_isi.nota_id berisi NULL untuk baris isian manual (pengeluaran
 * operasional, setoran lain) dan terisi bila baris ditarik dari nota. Nama
 * konsumen disimpan sebagai snapshot agar laporan tidak ikut berubah ketika
 * master diperbaiki, sekaligus menampung data lama yang hanya punya nama.
 */
class CreateLaporan extends Migration
{
    public function up()
    {
        // 1. laporan - satu baris per hari penutupan kas
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'tanggal'     => ['type' => 'date'],
            'pemasukan'   => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'pengeluaran' => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'pendapatan'  => ['type' => 'int', 'constraint' => 11, 'default' => 0], // pemasukan - pengeluaran
            'tunai'       => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'transfer'    => ['type' => 'int', 'constraint' => 11, 'default' => 0], // total bayar transfer/QRIS hari itu
            'user_serah'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // K-29
            'user_terima' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // K-29
            'user_tahu'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // K-29
            'keterangan'  => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'user_buat'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_ubah'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'timestamp', 'null' => true],
            'updated_at'  => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('tanggal');
        $this->forge->addForeignKey('user_serah', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_terima', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_tahu', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_buat', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_ubah', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('laporan', true);

        // 2. laporan_isi - rincian pemasukan/pengeluaran harian
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'laporan_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'nota_id'     => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // NULL = isian manual
            'nama'        => ['type' => 'varchar', 'constraint' => 100, 'null' => true], // snapshot; menampung nama data lama
            'qty'         => ['type' => 'smallint', 'constraint' => 6, 'default' => 0],
            'satuan'      => ['type' => 'varchar', 'constraint' => 10, 'null' => true],
            'harga'       => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'pemasukan'   => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'pengeluaran' => ['type' => 'int', 'constraint' => 11, 'default' => 0], // K-96
            'keterangan'  => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'user_buat'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_ubah'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'timestamp', 'null' => true],
            'updated_at'  => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('laporan_id', 'laporan', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('nota_id', 'nota', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_buat', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_ubah', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('laporan_isi', true);

        // 3. laporan_log - jejak perubahan penutupan kas (halaman log laporan)
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'laporan_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_id'    => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'aksi'       => ['type' => 'varchar', 'constraint' => 30], // buat, ubah, hapus
            'catatan'    => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('laporan_id', 'laporan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('laporan_log', true);
    }

    public function down()
    {
        $this->forge->dropTable('laporan_log', true);
        $this->forge->dropTable('laporan_isi', true);
        $this->forge->dropTable('laporan', true);
    }
}
