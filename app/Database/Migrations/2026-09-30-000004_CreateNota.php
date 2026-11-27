<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Transaksi nota (dokumen yang juga berfungsi sebagai SPK) beserta baris
 * pesanan dan pembayaran.
 *
 * Acuan: K-08/K-37 (nomor nota 5 digit dipertahankan dari aplikasi lama),
 * K-12/K-22 (Nota Batal, bukan hapus), K-14/K-41 (status pengambilan barang),
 * K-16 (penanda kunci: waktu dan pelaku), K-24 (pembayaran bebas jumlah),
 * K-30/K-31 (harga snapshot di nota_isi), K-44/K-89 (SPK = nota, tanpa tabel
 * sendiri), K-46 (penanda item {nota}.{item}), K-57 (harga minimum per baris),
 * K-78/K-82/K-83 (status ringkas per item), K-94 (wajib memilih produk),
 * K-95 (diskon persen dan nominal disimpan dua kolom).
 *
 * Yang sengaja TIDAK ada di sini:
 * - tabel `spk` (K-44, K-89): SPK adalah nota yang diserahkan ke produksi;
 * - kolom jalur Internal/Mitra pada nota atau produk (K-52, K-63): jalur
 *   melekat pada pekerjaan, yaitu tabel `cetak`;
 * - kolom jumlah diambil per transaksi (K-41): cukup status dan keterangan;
 * - kolom status cetak rinci pada nota_isi (K-78): hanya status ringkas,
 *   pembaruan dilakukan trigger dari tabel `cetak`.
 */
class CreateNota extends Migration
{
    public function up()
    {
        // 1. nota - header transaksi sekaligus SPK (K-44, K-89)
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'konsumen_id'    => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'no_nota'        => ['type' => 'varchar', 'constraint' => 10], // K-08: 5 digit, nomor lama dipertahankan (K-37)
            'tgl_nota'       => ['type' => 'date'],
            'subtotal'       => ['type' => 'int', 'constraint' => 11, 'default' => 0], // jumlah jumlah seluruh nota_isi
            'diskon_persen'  => ['type' => 'tinyint', 'constraint' => 3, 'unsigned' => true, 'default' => 0], // K-95
            'diskon_nominal' => ['type' => 'int', 'constraint' => 11, 'default' => 0], // K-95: nilai akhir tersimpan, hasil persen dibulatkan ke atas kelipatan 500 (K-56)
            'total'          => ['type' => 'int', 'constraint' => 11, 'default' => 0], // subtotal - diskon_nominal
            'bayar'          => ['type' => 'int', 'constraint' => 11, 'default' => 0], // akumulasi nota_bayar, dipelihara trigger
            'sisa'           => ['type' => 'int', 'constraint' => 11, 'default' => 0], // total - bayar
            'status_nota'    => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 Belum Bayar, 1 Belum Lunas, 2 Lunas, 3 Nota Batal (K-22)
            'status_barang'  => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-14/K-41: 0 Belum Diambil, 1 Sudah Diambil, 2 Diambil Sebagian
            'tgl_ambil'      => ['type' => 'date', 'null' => true],
            'keterangan'     => ['type' => 'varchar', 'constraint' => 255, 'null' => true], // wajib diisi saat Nota Batal (K-22) dan catatan pengambilan (K-41)
            'user_buat'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_ubah'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'user_kunci'     => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // K-16: penanda pelaku kunci
            'tgl_kunci'      => ['type' => 'datetime', 'null' => true], // K-16: penanda waktu kunci
            'created_at'     => ['type' => 'timestamp', 'null' => true],
            'updated_at'     => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('no_nota'); // K-37
        $this->forge->addForeignKey('konsumen_id', 'konsumen', 'id', 'CASCADE', 'RESTRICT');
        // Petugas nota adalah bagian riwayat: ON DELETE RESTRICT.
        $this->forge->addForeignKey('user_buat', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_ubah', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_kunci', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('nota', true);

        // 2. nota_isi - baris pesanan; harga bersifat snapshot (K-30, K-94)
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nota_id'        => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'produk_id'      => ['type' => 'int', 'constraint' => 11, 'unsigned' => true], // K-94: wajib produk master
            'finishing_id'   => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // K-49
            'kode'           => ['type' => 'varchar', 'constraint' => 15, 'null' => true], // K-46: {no_nota}-{urutan}, mis. 12345-001
            'tema'           => ['type' => 'varchar', 'constraint' => 100, 'null' => true], // pola lama (data lama memakai kolom Tema)
            'lebar'          => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // K-06
            'panjang'        => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0],
            'luas'           => ['type' => 'decimal', 'constraint' => '5,2', 'default' => 0], // hasil lebar x panjang x qty (K-68)
            'qty'            => ['type' => 'smallint', 'constraint' => 6, 'default' => 0], // K-06: bilangan bulat
            'harga'          => ['type' => 'int', 'constraint' => 11, 'default' => 0], // K-31: harga terendah dari promo/tipe/khusus
            'harga_min'      => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // K-57: toggle, hanya untuk rumus perkalian luas
            'jumlah'         => ['type' => 'int', 'constraint' => 11, 'default' => 0], // subtotal baris sebelum diskon nota
            'diskon_persen'  => ['type' => 'tinyint', 'constraint' => 3, 'unsigned' => true, 'default' => 0], // K-95
            'diskon_nominal' => ['type' => 'int', 'constraint' => 11, 'default' => 0], // K-95
            'status_cetak'   => ['type' => 'tinyint', 'constraint' => 1, 'default' => 1], // K-78/K-82/K-83: 0 Draft, 1 Antrian, 2 Pending, 3 Proses, 4 Selesai, 5 Batal; insert baru dari aplikasi selalu 0 Draft (lihat NotaIsi::dataSimpan), (Jasa default 3)
            'keterangan'     => ['type' => 'varchar', 'constraint' => 255, 'null' => true], // K-94: permintaan finishing custom
            'created_at'     => ['type' => 'timestamp', 'null' => true],
            'updated_at'     => ['type' => 'timestamp', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode'); // K-46
        $this->forge->addForeignKey('nota_id', 'nota', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('finishing_id', 'finishing', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('nota_isi', true);

        // 3. nota_bayar - pembayaran bebas jumlah, satu baris per transaksi bayar
        //    (K-24: tidak lagi terpaku pada dua slot pembayaran seperti aplikasi lama)
        $this->forge->addField([
            'id'             => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nota_id'        => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'metode_bayar'   => ['type' => 'tinyint', 'constraint' => 1, 'default' => 0], // 0 Tunai, 1 Transfer Bank, 2 QRIS
            'tgl_bayar'      => ['type' => 'date'],
            'uang_terima'    => ['type' => 'int', 'constraint' => 11, 'default' => 0], // uang yang diberikan konsumen (input)
            'uang_bayar'     => ['type' => 'int', 'constraint' => 11, 'default' => 0], // nominal yang dicatat sebagai pembayaran: nota.bayar (kunci)
            'uang_kembali'   => ['type' => 'int', 'constraint' => 11, 'default' => 0], // diterima - jumlah (kalkulasi)
            'bukti_transfer' => ['type' => 'varchar', 'constraint' => 255, 'null' => true], // Simpan lokasi dan upload file bukti transfer
            'keterangan'     => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'user_id'        => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => true], // pencatat pembayaran
            'created_at'     => ['type' => 'timestamp', 'null' => true],
            'updated_at'     => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('nota_id', 'nota', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('nota_bayar', true);
    }

    public function down()
    {
        $this->forge->dropTable('nota_bayar', true);
        $this->forge->dropTable('nota_isi', true);
        $this->forge->dropTable('nota', true);
    }
}
