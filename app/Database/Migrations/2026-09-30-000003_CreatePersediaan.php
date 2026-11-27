<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Persediaan: rantai pembelian bahan lalu turunannya menjadi stok.
 *
 * Rantai yang dijamin struktur ini (K-68):
 *   bahan_jenis -> bahan -> bahan_stok (dinamis, 1 baris per roll/paket)
 *   bahan_jenis (kategori material) -> material_stok (statis, 1 baris per jenis)
 * Keduanya lahir dari bahan_order + bahan_order_isi (K-69, K-90).
 *
 * Acuan: K-06 (qty desimal untuk bahan, uang bilangan bulat), K-69 (pemisahan
 * stok dinamis/statis), K-72 (satuan dan isi paket ikut menentukan satuan
 * kolom stok), K-73 (kode stok level 3 dibuat otomatis), K-74 (koreksi stok
 * wajib alasan dan menyimpan nilai sebelum/sesudah), K-76 (cukup memakai
 * kolom status, tanpa kolom is_habis), K-90 (tombol Generate Stok sekali
 * tekan lewat status_stok), K-91 (satu tabel stok_koreksi generik).
 */
class CreatePersediaan extends Migration
{
    public function up()
    {
        // 1. bahan_order - header pembelian (K-90)
        $this->forge->addField([
            'id'           => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'supplier_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'tgl_order'    => ['type' => 'date'],
            'tgl_terima'   => ['type' => 'date', 'null' => true], // diisi saat barang datang
            'no_order'     => ['type' => 'varchar', 'constraint' => 50, 'null' => true],
            'total_qty'    => ['type' => 'mediumint', 'constraint' => 9, 'default' => 0],
            'subtotal'     => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'ongkir'       => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'diskon'       => ['type' => 'int', 'constraint' => 11, 'default' => 0], // nominal (pola lama; K-95 baru berlaku untuk nota)
            'total'        => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'status_order' => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 Order, 1 Diterima
            'status_stok'  => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-90: 0 Belum Generate Stok, 1 Sudah (rincian terkunci)
            'keterangan'   => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'user_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // pembuat order
            'created_at'   => ['type' => 'timestamp', 'null' => true],
            'updated_at'   => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('supplier_id', 'supplier', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bahan_order', true);

        // 2. bahan_order_isi - rincian pembelian; harga supplier disimpan di baris
        //    ini karena harga tiap supplier berbeda dan tidak disimpan di master.
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bahan_order_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'bahan_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'harga_satuan'   => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'harga_paket'    => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'qty_paket'      => ['type' => 'smallint', 'constraint' => 6, 'default' => 0],
            'jumlah'         => ['type' => 'int', 'constraint' => 11, 'default' => 0],
            'keterangan'     => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'timestamp', 'null' => true],
            'updated_at'     => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bahan_order_id', 'bahan_order', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('bahan_id', 'bahan', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bahan_order_isi', true);

        // 3. bahan_stok - stok dinamis, 1 baris per roll/paket (K-69, K-73)
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bahan_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'bahan_order_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // asal pembelian; NULL untuk stok_awal
            'kode'           => ['type' => 'varchar', 'constraint' => 50, 'unique' => true], // K-73 level 3 otomatis: FLX-280-3260-1-001
            'masuk'          => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // luas m2 atau qty satu paket (K-72)
            'pakai'          => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // ditambah oleh trigger cetak (K-88)
            'kondisi'        => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0:Baik, 1:Rusak, 2:Cacat
            'status'         => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0:Aktif, 1:Nonaktif, 2:Habis
            'keterangan'     => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'timestamp', 'null' => true],
            'updated_at'     => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bahan_id', 'bahan', 'id', 'CASCADE', 'RESTRICT');
        // Rujukan opsional (order bisa dihapus): FK bahan_order_id dikosongkan,
        // sedangkan bahan_id tetap RESTRICT karena stok fisik tidak boleh hilang.
        $this->forge->addForeignKey('bahan_order_id', 'bahan_order', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('bahan_stok', true);

        // 4. material_stok - stok statis, 1 baris per bahan_jenis (K-69)
        //    Dipotong saat nota_isi.status = 4 Selesai, bukan lewat tabel cetak.
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bahan_jenis_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'unique' => true], // hanya satu jenis material (statis)
            'masuk'          => ['type' => 'mediumint', 'constraint' => '9', 'default' => 0], // diakumulasi dari bahan_order_isi
            'pakai'          => ['type' => 'mediumint', 'constraint' => '9', 'default' => 0], // diakumulasi dari pemakaian
            'status'         => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 Tersedia, 2 Habis
            'keterangan'     => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'created_at'     => ['type' => 'timestamp', 'null' => true],
            'updated_at'     => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bahan_jenis_id', 'bahan_jenis', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('material_stok', true);

        // 5. stok_koreksi - satu tabel generik untuk semua penyesuaian (K-91)
        //    Mencakup koreksi roll, material, bahan rusak dari supplier, dan
        //    pemakaian operasional batas aman mesin (K-74, K-76). Kolom stok_id
        //    tidak diberi FOREIGN KEY karena bersifat polymorphic (K-91).
        $this->forge->addField([
            'id'           => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'jenis_stok'   => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 bahan_stok, 1 material_stok
            'stok_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'qty_sebelum'  => ['type' => 'decimal', 'constraint' => '9,2', 'default' => 0], // K-74
            'qty_sesudah'  => ['type' => 'decimal', 'constraint' => '9,2', 'default' => 0], // K-74
            'alasan'       => ['type' => 'varchar', 'constraint' => 255], // K-74: wajib alasan tertulis
            'user_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true], // admin gudang/kepala produksi (K-74)
            'created_at'   => ['type' => 'timestamp', 'null' => true],
            'updated_at'   => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('stok_koreksi', true);
    }

    public function down()
    {
        $this->forge->dropTable('stok_koreksi', true);
        $this->forge->dropTable('material_stok', true);
        $this->forge->dropTable('bahan_stok', true);
        $this->forge->dropTable('bahan_order_isi', true);
        $this->forge->dropTable('bahan_order', true);
    }
}
