<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Master pihak eksternal: konsumen, tipe konsumen, supplier, dan Mitra.
 *
 * Acuan: K-30 (harga tipe konsumen), K-51/K-53/K-93 (Mitra),
 * K-98 (tabel singular, hard delete, created_at/updated_at wajib),
 * K-99 (login dan peran memakai CodeIgniter Shield).
 *
 * CATATAN 1 - `konsumen_tipe` sengaja TIDAK punya kolom diskon. Potongan untuk
 * grup konsumen (Corporate/Karyawan/Reseller) sudah dijawab K-30 lewat tabel
 * `harga_tipe` (harga absolut per produk per tipe) pada migrasi
 * CreateMasterProduk. Kolom persen di sini membuat dua sumber harga untuk satu
 * tier dan menabrak aturan "ambil yang terendah" (K-31).
 *
 * CATATAN 2 - Kolom petugas memakai int unsigned karena PK `users` Shield
 * adalah int(11) unsigned. Jalankan `php spark migrate --all` supaya migrasi
 * Shield (2020-12-28-223112) berjalan lebih dulu.
 */
class CreateMasterEksternal extends Migration
{
    public function up()
    {
        // 1. konsumen_tipe - Retail, Corporate, Karyawan, Reseller (K-30)
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'varchar', 'constraint' => 30],
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->createTable('konsumen_tipe', true);

        // 2. konsumen - pihak yang dicetakkan nota (K-94, K-98)
        $this->forge->addField([
            'id'               => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'konsumen_tipe_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true], // penentu harga tipe (K-30)
            'user_id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // disiapkan bila konsumen bisa login
            'nama'             => ['type' => 'varchar', 'constraint' => 30], // unik, sama seperti tbl_konsumen lama
            'perusahaan'       => ['type' => 'varchar', 'constraint' => 30, 'null' => true],
            'alamat'           => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'kota'             => ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'whatsapp'         => ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'telegram_id'      => ['type' => 'varchar', 'constraint' => 50, 'null' => true], // disiapkan, belum dipakai
            'email'            => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'divisi'           => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 Umum, 1 Printing, 2 Advertising (pola lama, belum ada K)
            'created_at'       => ['type' => 'timestamp', 'null' => true],
            'updated_at'       => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        // Urutan argumen CI 4.x: ke-4 = ON UPDATE, ke-5 = ON DELETE.
        // ON DELETE RESTRICT: tipe konsumen/akun yang masih dirujuk tidak boleh terhapus.
        $this->forge->addForeignKey('konsumen_tipe_id', 'konsumen_tipe', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('konsumen', true);

        // 3. supplier - pemasok bahan/material (K-53)
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'varchar', 'constraint' => 30],
            'perusahaan' => ['type' => 'varchar', 'constraint' => 30, 'null' => true],
            'alamat'     => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'kota'       => ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'kontak'     => ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'email'      => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->createTable('supplier', true);

        // 4. mitra - pihak luar yang mengerjakan pesanan (K-51, K-53, K-93)
        //    Struktur disamakan dengan supplier + kolom keterangan (K-93).
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'varchar', 'constraint' => 30],
            'perusahaan' => ['type' => 'varchar', 'constraint' => 30, 'null' => true],
            'alamat'     => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'kota'       => ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'kontak'     => ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'email'      => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'keterangan' => ['type' => 'varchar', 'constraint' => 255, 'null' => true], // K-93: layanan spesifik, mis. "Spesialis Mug"
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->createTable('mitra', true);
    }

    public function down()
    {
        $this->forge->dropTable('mitra', true);
        $this->forge->dropTable('supplier', true);
        $this->forge->dropTable('konsumen', true);
        $this->forge->dropTable('konsumen_tipe', true);
    }
}
