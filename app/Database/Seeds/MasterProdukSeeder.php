<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class MasterProdukSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now()->toDateTimeString();

        // 1. mesin_tipe - 7 kelompok kanonis (K-101, K-102).
        //    Id tidak di-hardcode agar aman terhadap urutan auto-increment
        //    (pelajaran dari migrasi 000008): ambil id-nya kembali lewat nama.
        $mesinTipeData = [];
        foreach (['Outdoor', 'Indoor', 'UV', 'Cutting Sticker', 'Copy Colour A3+', 'Press Mug', 'Press Kaos'] as $namaTipe) {
            $mesinTipeData[] = ['nama' => $namaTipe, 'created_at' => $now, 'updated_at' => $now];
        }
        $this->db->table('mesin_tipe')->ignore(true)->insertBatch($mesinTipeData);

        $tipe = [];
        foreach ($this->db->table('mesin_tipe')->select('id, nama')->get()->getResult() as $row) {
            $tipe[$row->nama] = (int) $row->id;
        }

        // 2. mesin - Unit produksi berukuran (K-35, K-70, K-71)
        //    Tipe dirujuk lewat nama → id ($tipe) agar tidak bergantung urutan id.
        $mesinData = [
            [
                'id'            => 1,
                'mesin_tipe_id' => $tipe['Outdoor'],
                'nama'          => 'Allwin KM512i',
                'print_area'    => 1, // Ada sisa/limbah
                'min_lebar'     => 1,
                'max_lebar'     => 3.20,
                'min_panjang'   => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 2,
                'mesin_tipe_id' => $tipe['Indoor'],
                'nama'          => 'Roland XL-3203',
                'print_area'    => 1,
                'min_lebar'     => 1,
                'max_lebar'     => 3.2,
                'min_panjang'   => 2,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 3,
                'mesin_tipe_id' => $tipe['Copy Colour A3+'],
                'nama'          => 'Fuji Xerox PrimeLink C9065',
                'print_area'    => 0, // Mesin langsung habis (statis A3+)
                'min_lebar'     => 0.21,
                'max_lebar'     => 0.32,
                'min_panjang'   => 0.30,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'id'            => 4,
                'mesin_tipe_id' => $tipe['Press Mug'], // K-102: beda dari Press Kaos
                'nama'          => 'SUN MUG GKT-01',
                'print_area'    => 0, // Langsung habis per unit
                'min_lebar'     => null,
                'max_lebar'     => null,
                'min_panjang'   => null,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('mesin')->ignore(true)->insertBatch($mesinData);

        // 3. finishing - Opsi pekerjaan akhir nota
        $finishingData = [
            ['id' => 1, 'nama' => 'Mata itik standar', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama' => 'Mata itik per meter', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama' => 'Slongsong atas bawah', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'nama' => 'Polos lebihan 5 cm', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'nama' => 'Laminasi Glossy A3+', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'nama' => 'Laminasi Doff A3+', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'nama' => 'Potong pas gambar', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('finishing')->ignore(true)->insertBatch($finishingData);

        // 4. bahan_jenis - Level 1 (Jenis/Kategori umum bahan & material)
        $bahanJenisData = [
            [
                'id'         => 1,
                'kategori'   => 0, // Bahan cetak (dinamis/luas)
                'kode'       => 'FLX-280',
                'nama'       => 'Flexy China 280',
                'gsm'        => 280,
                'rumus'      => 0, // Perkalian luas
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 2,
                'kategori'   => 0,
                'kode'       => 'FLX-340',
                'nama'       => 'Flexy Korea 340',
                'gsm'        => 340,
                'rumus'      => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 3,
                'kategori'   => 0,
                'kode'       => 'AP-260',
                'nama'       => 'Art Paper / Art Carton 260',
                'gsm'        => 260,
                'rumus'      => 1, // Perkalian qty (lembaran)
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 4,
                'kategori'   => 0,
                'kode'       => 'STK-VNL',
                'nama'       => 'Stiker Vinyl A3+',
                'gsm'        => 120,
                'rumus'      => 1, // Perkalian qty
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 5,
                'kategori'   => 0, // K-103c: Mug = bahan dinamis (antri Press Mug)
                'kode'       => 'MUG-WHT',
                'nama'       => 'Mug Polos Putih Standard',
                'gsm'        => 0, // Tanpa gsm/size, pembeda lewat nama (K-103b)
                'rumus'      => 1, // Perkalian qty
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 6,
                'kategori'   => 0, // K-103c: Kaos = bahan dinamis (antri Press Kaos)
                'kode'       => 'KAOS-CTN-24',
                'nama'       => 'Kaos Cotton Combed 24s',
                'gsm'        => 180, // Gramasi kaos hanya penanda, bukan ukuran roll
                'rumus'      => 1, // Perkalian qty
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id'         => 7,
                'kategori'   => 1, // Material: rangka/aksesori paket, tanpa pivot (K-103c)
                'kode'       => 'XBN-STN',
                'nama'       => 'Rangka X-Banner 60',
                'gsm'        => 0,
                'rumus'      => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        $this->db->table('bahan_jenis')->ignore(true)->insertBatch($bahanJenisData);

        // 4b. bahan_jenis_mesin_tipe - kompatibilitas bahan ↔ tipe mesin (K-100).
        //     Satu jenis bahan bisa dipakai beberapa tipe mesin sekaligus, mis.
        //     Flexy → "Outdoor, Indoor" (dokumen 09-sampel-bahan.md seksi 1).
        //     Material (kategori 1) tidak pernah punya pasangan.
        $petaBahanJenis = [];
        foreach ($this->db->table('bahan_jenis')->select('id, kode')->get()->getResult() as $row) {
            $petaBahanJenis[$row->kode] = (int) $row->id;
        }

        $kompatibilitas = [
            'FLX-280'     => ['Outdoor', 'Indoor'],  // Flexy China 280
            'FLX-340'     => ['Outdoor', 'Indoor'],  // Flexy Korea 340
            'AP-260'      => ['Copy Colour A3+'],    // Art Paper / Art Carton A3+
            'STK-VNL'     => ['Copy Colour A3+'],    // Stiker Vinyl lembaran A3+
            'MUG-WHT'     => ['Press Mug'],          // K-103c: mug dinamis, antri Press Mug
            'KAOS-CTN-24' => ['Press Kaos'],         // K-103c: kaos dinamis, antri Press Kaos
        ];

        $pivotData = [];
        foreach ($kompatibilitas as $kode => $daftarTipe) {
            if (! isset($petaBahanJenis[$kode])) {
                continue;
            }

            foreach ($daftarTipe as $namaTipe) {
                if (! isset($tipe[$namaTipe])) {
                    continue;
                }

                $pivotData[] = [
                    'bahan_jenis_id' => $petaBahanJenis[$kode],
                    'mesin_tipe_id'  => $tipe[$namaTipe],
                ];
            }
        }

        if ($pivotData !== []) {
            $this->db->table('bahan_jenis_mesin_tipe')->ignore(true)->insertBatch($pivotData);
        }

        // 5. bahan - Level 2 (Stok/Paket fisik yang dibeli)
        $bahanData = [
            [
                'id'             => 1,
                'bahan_jenis_id' => 1, // FLX-280
                'kode'           => 'FLX-280-3260',
                'nama'           => 'Flexy 280 3260',
                'lebar'          => 3.2,
                'panjang'        => 60,
                'isi_paket'      => 192, // 3.2 * 60 = 192 m²
                'satuan_1'       => 'm',
                'satuan_2'       => 'roll',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 2,
                'bahan_jenis_id' => 2, // FLX-340
                'kode'           => 'FLX-340-3260',
                'nama'           => 'Flexy Korea 340 3260',
                'lebar'          => 3.2,
                'panjang'        => 60,
                'isi_paket'      => 192,
                'satuan_1'       => 'm',
                'satuan_2'       => 'roll',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 3,
                'bahan_jenis_id' => 3, // AP-260
                'kode'           => 'AP-260',
                'nama'           => 'Art Paper 260',
                'lebar'          => 0.33,
                'panjang'        => 0.48,
                'isi_paket'      => 100, // 1 rim = 100 lembar
                'satuan_1'       => 'lembar',
                'satuan_2'       => 'rim',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 4,
                'bahan_jenis_id' => 5, // MUG-WHT
                'kode'           => 'MUG-WHT',
                'nama'           => 'Mug Putih Polos Import',
                'lebar'          => 0.00,
                'panjang'        => 0.00,
                'isi_paket'      => 36,
                'satuan_1'       => 'pcs',
                'satuan_2'       => 'dus',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'id'             => 5,
                'bahan_jenis_id' => 6, // KAOS-CTN-24
                'kode'           => 'KAOS-CTN-24',
                'nama'           => 'Kaos Cotton Combed 24s',
                'lebar'          => 0.00,
                'panjang'        => 0.00,
                'isi_paket'      => 10, // 1 pack = 10 pcs (dokumen seksi 6)
                'satuan_1'       => 'pcs',
                'satuan_2'       => 'pack',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ];
        $this->db->table('bahan')->ignore(true)->insertBatch($bahanData);

        // 6. produk - Katalog jual untuk CS
        $produkData = [
            [
                'id'                => 1,
                'kategori'          => 0, // Cetak
                'nama'              => 'Cetak Flexy 280',
                'bahan_jenis_id'    => 1, // FLX-280
                'material_jenis_id' => null,
                'lebar'             => 1.00,
                'panjang'           => 1.00,
                'rumus'             => 0, // Luas
                'hpp'               => 12000,
                'harga'             => 25000, // Tier 1 Umum/Retail
                'promo'             => null,
                'promo_awal'        => null,
                'promo_akhir'       => null,
                'unggulan'          => 1,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 2,
                'kategori'          => 0, // Cetak
                'nama'              => 'Cetak Flexy 340',
                'bahan_jenis_id'    => 2, // FLX-340
                'material_jenis_id' => null,
                'lebar'             => 1.00,
                'panjang'           => 1.00,
                'rumus'             => 0, // Luas
                'hpp'               => 18000,
                'harga'             => 35000,
                'promo'             => 30000, // Harga promo aktif
                'promo_awal'        => '2026-10-01',
                'promo_akhir'       => '2026-10-31',
                'unggulan'          => 1,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 3,
                'kategori'          => 0, // Cetak
                'nama'              => 'Cetak Kartu Nama AP 260',
                'bahan_jenis_id'    => 3, // AP-260
                'material_jenis_id' => null,
                'lebar'             => 0.09,
                'panjang'           => 0.05,
                'rumus'             => 1, // Qty
                'hpp'               => 15000,
                'harga'             => 35000,
                'promo'             => null,
                'promo_awal'        => null,
                'promo_akhir'       => null,
                'unggulan'          => 0,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 4,
                'kategori'          => 0, // Cetak + Material
                'nama'              => 'X-Banner Flexy 280 + Rangka',
                'bahan_jenis_id'    => 1, // Flexy 280
                'material_jenis_id' => 7, // Rangka X-Banner (kategori 1 / material)
                'lebar'             => 0.60,
                'panjang'           => 1.60,
                'rumus'             => 1, // Qty
                'hpp'               => 35000,
                'harga'             => 65000,
                'promo'             => null,
                'promo_awal'        => null,
                'promo_akhir'       => null,
                'unggulan'          => 1,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 5,
                'kategori'          => 0, // Merchandising
                'nama'              => 'Cetak Mug Press Custom',
                'bahan_jenis_id'    => 5, // Mug Polos
                'material_jenis_id' => null,
                'lebar'             => 0.20,
                'panjang'           => 0.08,
                'rumus'             => 1, // Qty
                'hpp'               => 12000,
                'harga'             => 25000,
                'promo'             => null,
                'promo_awal'        => null,
                'promo_akhir'       => null,
                'unggulan'          => 0,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
            [
                'id'                => 6,
                'kategori'          => 1, // Jasa
                'nama'              => 'Jasa Desain / Setting File',
                'bahan_jenis_id'    => null,
                'material_jenis_id' => null,
                'lebar'             => 0.00,
                'panjang'           => 0.00,
                'rumus'             => 1, // Qty
                'hpp'               => 0,
                'harga'             => 50000,
                'promo'             => null,
                'promo_awal'        => null,
                'promo_akhir'       => null,
                'unggulan'          => 0,
                'status'            => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ],
        ];
        $this->db->table('produk')->ignore(true)->insertBatch($produkData);

        // 7. harga_tipe - Tier 3 K-30 (Harga berdasar tipe konsumen)
        // Konsumen Tipe: 1 = Retail, 2 = Corporate, 3 = Karyawan, 4 = Reseller
        $hargaTipeData = [
            // Banner 280 (Produk ID 1)
            ['konsumen_tipe_id' => 2, 'produk_id' => 1, 'harga' => 22000, 'created_at' => $now, 'updated_at' => $now], // Corporate
            ['konsumen_tipe_id' => 4, 'produk_id' => 1, 'harga' => 18000, 'created_at' => $now, 'updated_at' => $now], // Reseller

            // Kartu Nama AP 260 (Produk ID 3)
            ['konsumen_tipe_id' => 2, 'produk_id' => 3, 'harga' => 30000, 'created_at' => $now, 'updated_at' => $now],
            ['konsumen_tipe_id' => 4, 'produk_id' => 3, 'harga' => 25000, 'created_at' => $now, 'updated_at' => $now],

            // X-Banner (Produk ID 4)
            ['konsumen_tipe_id' => 2, 'produk_id' => 4, 'harga' => 55000, 'created_at' => $now, 'updated_at' => $now],
            ['konsumen_tipe_id' => 4, 'produk_id' => 4, 'harga' => 50000, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('harga_tipe')->ignore(true)->insertBatch($hargaTipeData);

        // 8. harga_khusus - Tier 4 K-30 (Harga spesial per konsumen spesifik)
        $hargaKhususData = [
            // Contoh: Konsumen ID 2 (mis. PT Maju Bersama) dapat harga spesial khusus Banner 280
            ['konsumen_id' => 2, 'produk_id' => 1, 'harga' => 20000, 'created_at' => $now, 'updated_at' => $now],
            // Konsumen ID 3 (mis. CV Media Promosi) dapat harga khusus Mug Custom
            ['konsumen_id' => 3, 'produk_id' => 5, 'harga' => 20000, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('harga_khusus')->ignore(true)->insertBatch($hargaKhususData);
    }
}

// php spark db:seed MasterProdukSeeder