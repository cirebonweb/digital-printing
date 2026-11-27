<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class MasterEksternalSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now()->toDateTimeString();

        // 1. Seed konsumen_tipe (K-30)
        $konsumenTipeData = [
            ['id' => 1, 'nama' => 'Retail', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'nama' => 'Corporate', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'nama' => 'Karyawan', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'nama' => 'Reseller', 'created_at' => $now, 'updated_at' => $now]
        ];

        $this->db->table('konsumen_tipe')->ignore(true)->insertBatch($konsumenTipeData);

        // 2. Seed konsumen (K-94, K-98)
        $konsumenData = [
            [
                'konsumen_tipe_id' => 1, // Retail
                'user_id'          => null,
                'nama'             => 'Ahmad Yani',
                'perusahaan'       => null,
                'alamat'           => 'Jl. Raya Utama No. 12',
                'kota'             => 'Surabaya',
                'whatsapp'         => '081234567890',
                'telegram_id'      => null,
                'email'            => 'umum@gmail.com',
                'divisi'           => 0, // Umum
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'konsumen_tipe_id' => 2, // Corporate
                'user_id'          => null,
                'nama'             => 'Budi Santoso',
                'perusahaan'       => 'PT Maju Bersama Tech',
                'alamat'           => 'Jl. Sudirman No. 45',
                'kota'             => 'Jakarta Selatan',
                'whatsapp'         => '081122334455',
                'telegram_id'      => 'pt_maju_bsm',
                'email'            => 'procurement@majubersama.co.id',
                'divisi'           => 1, // Printing
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'konsumen_tipe_id' => 4, // Reseller
                'user_id'          => null,
                'nama'             => 'Cici Paramita',
                'perusahaan'       => 'CV Media Promosi Direct',
                'alamat'           => 'Jl. Pemuda No. 88',
                'kota'             => 'Semarang',
                'whatsapp'         => '085712345678',
                'telegram_id'      => null,
                'email'            => 'info@mediapromosi.com',
                'divisi'           => 2, // Advertising
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
            [
                'konsumen_tipe_id' => 3, // Karyawan
                'user_id'          => null,
                'nama'             => 'Dani Tambunan',
                'perusahaan'       => 'Internal Company',
                'alamat'           => 'Jl. Kebon Jeruk No. 3',
                'kota'             => 'Surabaya',
                'whatsapp'         => '089611223344',
                'telegram_id'      => null,
                'email'            => 'budi.internal@gmail.com',
                'divisi'           => 0, // Umum
                'created_at'       => $now,
                'updated_at'       => $now,
            ],
        ];

        $this->db->table('konsumen')->ignore(true)->insertBatch($konsumenData);

        // 3. Seed supplier (K-53)
        $supplierData = [
            [
                'nama'       => 'Toko Kertas Makmur',
                'perusahaan' => 'UD Makmur Jaya Paper',
                'alamat'     => 'Jl. Industri No. 10',
                'kota'       => 'Surabaya',
                'kontak'     => '081399887766',
                'email'      => 'sales@makmurpaper.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Distributor Tinta Digital',
                'perusahaan' => 'PT Print Ink Indonesia',
                'alamat'     => 'Kawasan Industri Rungkut Blok B/5',
                'kota'       => 'Surabaya',
                'kontak'     => '082144556677',
                'email'      => 'order@printink.co.id',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Supplier Akrilik & Banner',
                'perusahaan' => 'CV Multi Material',
                'alamat'     => 'Jl. Pahlawan No. 102',
                'kota'       => 'Sidoarjo',
                'kontak'     => '085233441122',
                'email'      => 'multimaterial@yahoo.com',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $this->db->table('supplier')->ignore(true)->insertBatch($supplierData);

        // 4. Seed mitra (K-51, K-53, K-93)
        $mitraData = [
            [
                'nama'       => 'Mitra Mug & Souvenir',
                'perusahaan' => 'CV Souvenir Pro',
                'alamat'     => 'Jl. Mawar No. 15',
                'kota'       => 'Surabaya',
                'kontak'     => '081277889900',
                'email'      => 'souvenirpro@gmail.com',
                'keterangan' => 'Spesialis Mug, Pin, dan Tumbler Custom',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Mitra Laser Cutting',
                'perusahaan' => 'PT Precision Cut',
                'alamat'     => 'Jl. Veteran No. 77',
                'kota'       => 'Gresik',
                'kontak'     => '087855443322',
                'email'      => 'lasercutting@precision.com',
                'keterangan' => 'Spesialis Potong & Engrave Akrilik / Kayu',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Mitra Sablon Kaos',
                'perusahaan' => 'Griya Sablon',
                'alamat'     => 'Jl. Diponegoro No. 40',
                'kota'       => 'Surabaya',
                'kontak'     => '083811223344',
                'email'      => 'griyasablon@gmail.com',
                'keterangan' => 'Vendor Sablon Manual & DTF Apparel',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $this->db->table('mitra')->ignore(true)->insertBatch($mitraData);
    }
}

// php spark db:seed MasterEksternalSeeder