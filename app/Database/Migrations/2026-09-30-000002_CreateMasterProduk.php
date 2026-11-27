<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Master produksi dan katalog: mesin_tipe, mesin, finishing, jenis bahan +
 * pivot kompatibilitas mesin, bahan, produk, serta dua tabel harga bertingkat.
 *
 * Acuan: K-06 (dimensi desimal 5,2; qty dan uang bilangan bulat),
 * K-13 (kategori produk hanya Cetak/Jasa), K-30/K-31 (harga bertingkat, ambil
 * terendah), K-35/K-50/K-70/K-71 (ukuran mesin dan penentu sisa/limbah),
 * K-49 (finishing menambah ukuran), K-58 (CS memilih produk), K-68/K-72/K-73
 * (rantai bahan_jenis -> bahan, satuan dan kode), K-81 (HPP memuat biaya Mitra),
 * K-94 (nota_isi wajib merujuk produk), K-98 (konvensi tabel),
 * K-100 (kompatibilitas bahan multi-mesin lewat pivot bahan_jenis_mesin_tipe),
 * K-101 (UV tipe mesin tersendiri), K-102 (Press Mug vs Press Kaos),
 * K-103 (gsm/micron/size fleksibel; Mug/Kaos = bahan kategori 0).
 *
 * Harga bertingkat K-30 dipetakan penuh ke mari:
 *   tier 1 harga produk default  -> produk.harga
 *   tier 2 harga diskon produk   -> produk.promo + promo_awal/promo_akhir
 *   tier 3 harga tipe konsumen   -> harga_tipe (konsumen_tipe x produk)
 *   tier 4 harga khusus konsumen -> harga_khusus (konsumen x produk)
 * Tidak ada persen pada `konsumen_tipe`: tier 3 berupa harga absolut supaya
 * pembandingan "ambil terendah" (K-31) tetap satu jenis nilai.
 *
 * ATURAN FOREIGN KEY (urutan argumen CI 4.x: $onUpdate lalu $onDelete):
 *   ON UPDATE = CASCADE, sedangkan ON DELETE tertulis sebagai argumen kelima.
 *   ON DELETE RESTRICT dipakai untuk melindungi data riwayat/turunan
 *   (produk pada nota_isi, nota pada nota_isi/nota_bayar, dll).
 *   ON DELETE CASCADE hanya untuk baris turunan murni (pivot kompatibilitas
 *   dan harga bertingkat). ON DELETE SET NULL untuk rujukan opsional pada
 *   kolom nullable.
 */
class CreateMasterProduk extends Migration
{
    public function up()
    {
        // 1. mesin_tipe - kelompok/tipe mesin (K-101, K-102).
        //    Tujuh baris kanonis: Outdoor, Indoor, UV, Cutting Sticker,
        //    Copy Colour A3+, Press Mug, Press Kaos. Isi barisnya disediakan
        //    MasterProdukSeeder; di sini hanya strukturnya.
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'varchar', 'constraint' => 30],
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->createTable('mesin_tipe', true);

        // 2. mesin - unit produksi berukuran (K-35, K-70, K-71)
        $this->forge->addField([
            'id'            => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mesin_tipe_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'nama'          => ['type' => 'varchar', 'constraint' => 30],
            'print_area'    => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-71: 0 = mesin langsung habis, tanpa sisa/limbah
            'min_lebar'     => ['type' => 'decimal', 'constraint' => '5,2', 'null' => true], // K-75: pemilih cabang sisa vs limbah
            'max_lebar'     => ['type' => 'decimal', 'constraint' => '5,2', 'null' => true], // K-35
            'min_panjang'   => ['type' => 'decimal', 'constraint' => '5,2', 'null' => true], // K-50: kelayakan sisa di cabang sisa
            'created_at'    => ['type' => 'timestamp', 'null' => true],
            'updated_at'    => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->addForeignKey('mesin_tipe_id', 'mesin_tipe', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('mesin', true);

        // 3. finishing
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama'       => ['type' => 'varchar', 'constraint' => 50], // Mata itik standar, Mata itik per m, Slongsong atas bawah, Polos lebihan 5 cm
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->createTable('finishing', true);

        // 4. bahan_jenis - level 1, dipakai CS dan master produk (K-58, K-68, K-100).
        //    Kolom tunggal `mesin_tipe_id` TIDAK dipakai lagi: satu jenis bahan
        //    dapat dipakai beberapa tipe mesin (Flexy = Outdoor + Indoor), jadi
        //    kompatibilitasnya dipetakan di tabel pivot bahan_jenis_mesin_tipe (4b).
        $this->forge->addField([
            'id'         => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kategori'   => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 Bahan cetak (dinamis), 1 Material (statis)
            'kode'       => ['type' => 'varchar', 'constraint' => 15], // K-73 level 1, ditulis manual: FLX-280
            'nama'       => ['type' => 'varchar', 'constraint' => 30], // Flexy 280
            'gsm'        => ['type' => 'smallint', 'constraint' => 6, 'default' => 0], // K-103: gramasi atau angka micron
            'rumus'      => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-68: 0 perkalian luas, 1 perkalian qty
            'created_at' => ['type' => 'timestamp', 'null' => true],
            'updated_at' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode'); // K-73
        $this->forge->createTable('bahan_jenis', true);

        // 4b. bahan_jenis_mesin_tipe - pivot kompatibilitas bahan x tipe mesin (K-100).
        //     Material (kategori 1) tidak boleh punya baris di sini; aturan itu
        //     dijaga controller (BahanJenis::simpan lewat BahanJenisMesinTipeModel).
        //     ON DELETE CASCADE: baris pemetaan murni turunan, ikut hilang bersama
        //     induknya. Kelangsungan bahan/material sendiri tetap dijaga oleh
        //     bahan.bahan_jenis_id dan material_stok.bahan_jenis_id (RESTRICT).
        $this->forge->addField([
            'bahan_jenis_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'mesin_tipe_id'  => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey(['bahan_jenis_id', 'mesin_tipe_id'], true);
        $this->forge->addForeignKey('bahan_jenis_id', 'bahan_jenis', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('mesin_tipe_id', 'mesin_tipe', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bahan_jenis_mesin_tipe', true);

        // 5. bahan - level 2, paket fisik yang dibeli (K-68, K-72, K-73)
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'bahan_jenis_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'kode'           => ['type' => 'varchar', 'constraint' => 30], // K-73 level 2 manual: 3260; K-73 level 1+2 otomatis: FLX-280-3260
            'nama'           => ['type' => 'varchar', 'constraint' => 30], // Flexy 280 gsm (3.2 x 60 m)
            'lebar'          => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // K-06
            'panjang'        => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // K-06
            'isi_paket'      => ['type' => 'decimal', 'constraint' => '8,2', 'default' => 1], // K-72: 1 roll = 192 m², 1 rim = 500 lembar, 1 dus = 12 pcs
            'satuan_1'       => ['type' => 'varchar', 'constraint' => 10], // K-72: m, unit, lembar, pcs
            'satuan_2'       => ['type' => 'varchar', 'constraint' => 10, 'null' => true], // K-72: roll, set, rim, dus
            'created_at'     => ['type' => 'timestamp', 'null' => true],
            'updated_at'     => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('bahan_jenis_id', 'bahan_jenis', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bahan', true);

        // 6. produk - katalog yang dipilih CS saat membuat nota (K-13, K-58, K-94)
        $this->forge->addField([
            'id'                => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kategori'          => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-13: 0 Cetak, 1 Jasa. Selaras nama dgn bahan_jenis.kategori tetapi beda makna (bukan Bahan/Material)
            'nama'              => ['type' => 'varchar', 'constraint' => 50],
            'bahan_jenis_id'    => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // bahan cetak utama (K-58)
            'material_jenis_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // material ikut terpotong, mis. rangka (K-66)
            'lebar'             => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // isian awal nota_isi (pola lama tbl_bahan L)
            'panjang'           => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // isian awal nota_isi (pola lama tbl_bahan P)
            'rumus'             => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-68: 0 luas, 1 qty
            'hpp'               => ['type' => 'int', 'constraint' => 11, 'default' => 0], // K-81: biaya Mitra sudah termasuk HPP
            'harga'             => ['type' => 'int', 'constraint' => 11, 'default' => 0], // K-30 tier 1
            'promo'             => ['type' => 'int', 'constraint' => 11, 'null' => true], // K-30 tier 2 / K-39 promo produk
            'promo_awal'        => ['type' => 'date', 'null' => true], // K-39
            'promo_akhir'       => ['type' => 'date', 'null' => true], // K-39
            'unggulan'          => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // penanda tampilan awal/dasbor
            'status'            => ['type' => 'tinyint', 'constraint' => 1, 'default' => 1], // 0 Nonaktif, 1 Aktif
            'created_at'        => ['type' => 'timestamp', 'null' => true],
            'updated_at'        => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nama');
        $this->forge->addKey('kategori');
        // Rujukan opsional: produk tetap bisa dijual walau jenis bahan/material
        // dihapus, jadi FK-nya dikosongkan (ON DELETE SET NULL).
        $this->forge->addForeignKey('bahan_jenis_id', 'bahan_jenis', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('material_jenis_id', 'bahan_jenis', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('produk', true);

        // 7. harga_tipe - tier 3 K-30: harga absolut per produk per tipe konsumen
        $this->forge->addField([
            'id'               => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'konsumen_tipe_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'produk_id'        => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'harga'            => ['type' => 'int', 'constraint' => 11],
            'created_at'       => ['type' => 'timestamp', 'null' => true],
            'updated_at'       => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['konsumen_tipe_id', 'produk_id']);
        // Baris harga bertingkat murni turunan produk/tipe konsumen.
        $this->forge->addForeignKey('konsumen_tipe_id', 'konsumen_tipe', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('harga_tipe', true);

        // 8. harga_khusus - tier 4 K-30: harga per konsumen untuk produk tertentu
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'konsumen_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'produk_id'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'harga'       => ['type' => 'int', 'constraint' => 11],
            'created_at'  => ['type' => 'timestamp', 'null' => true],
            'updated_at'  => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['konsumen_id', 'produk_id']);
        // Baris harga khusus murni turunan konsumen/produk.
        $this->forge->addForeignKey('konsumen_id', 'konsumen', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('harga_khusus', true);
    }

    public function down()
    {
        $this->forge->dropTable('harga_khusus', true);
        $this->forge->dropTable('harga_tipe', true);
        $this->forge->dropTable('produk', true);
        $this->forge->dropTable('bahan', true);
        // Pivot lebih dulu supaya FK ke bahan_jenis/mesin_tipe tidak menahan.
        $this->forge->dropTable('bahan_jenis_mesin_tipe', true);
        $this->forge->dropTable('bahan_jenis', true);
        $this->forge->dropTable('finishing', true);
        $this->forge->dropTable('mesin', true);
        $this->forge->dropTable('mesin_tipe', true);
    }
}
