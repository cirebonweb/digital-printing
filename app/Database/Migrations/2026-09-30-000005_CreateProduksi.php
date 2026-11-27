<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Produksi: file cetak (pekerjaan), alokasi item, serta hasil pemakaian bahan.
 *
 * Acuan: K-46 (nomor file cetak sendiri, item dikenal sebagai {nota}.{item}),
 * K-51/K-52/K-53/K-54 (jalur Internal/Mitra melekat pada pekerjaan, bukan pada
 * produk), K-55/K-71 (mesin print_area = 0 langsung habis), K-64/K-65/K-88
 * (cetak sebagai poros: status, pemotongan stok, kemunculan sisa/limbah),
 * K-75 (satu baris cetak menghasilkan tepat satu sisa ATAU limbah ATAU tidak
 * ada), K-77 (many-to-many nota_isi ke file cetak lewat cetak_isi),
 * K-78/K-82/K-86 (kode status), K-85 (kolom lokasi file), K-87 (cetak ulang
 * parsial dibuatkan file cetak baru).
 *
 * Jasa (K-79, K-83) tidak masuk tabel ini: statusnya menempel pada nota_isi.
 * Kolom cetak_id pada bahan_sisa dan bahan_limbah dibuat unik agar kaidah
 * "tepat satu keluaran" (K-75) dijaga langsung oleh database.
 */
class CreateProduksi extends Migration
{
    public function up()
    {
        // 1. cetak - satu file cetak / satu pekerjaan produksi (K-46, K-64)
        $this->forge->addField([
            'id'            => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mesin_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // NULL pada jalur Mitra
            'bahan_stok_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // pemakaian dari roll utuh
            'bahan_sisa_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // pemakaian dari potongan sisa; FK ditambahkan belakangan
            'kode'          => ['type' => 'varchar', 'constraint' => 10], // K-46: nomor file sendiri, mis. {tahun}-{bulan}-{nomorurut}, contoh: 2026-10-001
            'lebar'         => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // ukuran area kerja (K-06)
            'panjang'       => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'luas'          => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // luas terpakai, dasar pemotongan stok (K-88)
            'lokasi'        => ['type' => 'varchar', 'constraint' => 255, 'null' => true], // K-85: path/link file desain gabungan
            'status'        => ['type' => 'tinyint', 'constraint' => 1, 'default' => 1], // K-78: 0 Draft, 1 Antrian, 2 Pending, 3 Proses, 4 Selesai, 5 Batal
            'is_cetak'      => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-65/K-88: 1 = trigger: nota_isi.status_cetak, bahan_sisa, bahan_limbah
            'keterangan'    => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'user_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // operator (K-47)
            'created_at'    => ['type' => 'timestamp', 'null' => true],
            'updated_at'    => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode'); // K-46
        // cetak adalah baris riwayat produksi: mesin dan operator tidak boleh
        // terhapus selama masih dirujuk (ON DELETE RESTRICT, bukan SET NULL).
        $this->forge->addForeignKey('mesin_id', 'mesin', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('bahan_stok_id', 'bahan_stok', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('cetak', true);

        // 2. cetak_isi - tabel alokasi many-to-many nota_isi ke file cetak (K-77)
        //    Tanpa hasil qty: cukup status per alokasi (K-86).
        $this->forge->addField([
            'id'           => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'cetak_id'     => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'nota_isi_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'created_at'   => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cetak_id', 'cetak', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('nota_isi_id', 'nota_isi', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('cetak_isi', true);

        // 3. bahan_sisa - potongan bahan yang masih layak cetak (K-48, K-50)
        $this->forge->addField([
            'id'            => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'cetak_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // K-75: tepat satu sisa per baris cetak
            'bahan_stok_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // roll asal potongan
            'lebar'         => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'panjang'       => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'luas'          => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'status'        => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 Tersedia, 1 Dipakai, 2 Habis
            'keterangan'    => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'created_at'    => ['type' => 'timestamp', 'null' => true],
            'updated_at'    => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('cetak_id'); // K-75: tepat satu sisa per baris cetak
        $this->forge->addForeignKey('cetak_id', 'cetak', 'id', 'CASCADE', 'RESTRICT');
        // Asal roll sisa bersifat opsional: FK dikosongkan bila baris roll dihapus.
        $this->forge->addForeignKey('bahan_stok_id', 'bahan_stok', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('bahan_sisa', true);

        // 4. bahan_limbah - potongan yang tidak layak pakai (K-48, K-70)
        //    Bahan operasional (tes print, batas aman mesin) TIDAK dicatat di
        //    sini: pemakaiannya lewat stok_koreksi (K-48, K-76).
        $this->forge->addField([
            'id'            => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'cetak_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // K-75: tepat satu limbah per baris cetak
            'bahan_stok_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'lebar'         => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'panjang'       => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'luas'          => ['type' => 'decimal', 'constraint' => '9,2', 'default' => 0],
            'keterangan'    => ['type' => 'varchar', 'constraint' => 255, 'null' => true], // sebab: sobek, cacat, di bawah minimum mesin (K-50)
            'user_id'       => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // pencatat
            'created_at'    => ['type' => 'timestamp', 'null' => true],
            'updated_at'    => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('cetak_id'); // K-75: tepat satu limbah per baris cetak
        $this->forge->addForeignKey('cetak_id', 'cetak', 'id', 'CASCADE', 'RESTRICT');
        // Asal roll limbah opsional; pencatatnya bagian riwayat -> RESTRICT.
        $this->forge->addForeignKey('bahan_stok_id', 'bahan_stok', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bahan_limbah', true);

        // 5. FK sirkular: bahan_sisa baru ada setelah tabel cetak dibuat, jadi
        //    fk_cetak_bahan_sisa ditambahkan lewat ALTER TABLE (dilepas di down()).
        $this->db->query('ALTER TABLE `cetak` ADD CONSTRAINT `fk_cetak_bahan_sisa` FOREIGN KEY (`bahan_sisa_id`) REFERENCES `bahan_sisa`(`id`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    public function down()
    {
        // FK sirkular fk_cetak_bahan_sisa harus dilepas sebelum tabel cetak dihapus.
        try {
            $this->db->query('ALTER TABLE `cetak` DROP FOREIGN KEY `fk_cetak_bahan_sisa`');
        } catch (\Throwable $e) {
            // Constraint sudah tidak ada (mis. up() gagal di tengah jalan).
        }

        $this->forge->dropTable('bahan_limbah', true);
        $this->forge->dropTable('bahan_sisa', true);
        $this->forge->dropTable('cetak_isi', true);
        $this->forge->dropTable('cetak', true);
    }
}
