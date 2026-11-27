<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'kategori',
        'nama',
        'bahan_jenis_id',
        'material_jenis_id',
        'lebar',
        'panjang',
        'rumus',
        'hpp',
        'harga',
        'promo',
        'promo_awal',
        'promo_akhir',
        'unggulan',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'id' => [
            'label' => 'ID',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'kategori' => [
            'label' => 'Kategori Produk',
            'rules' => 'permit_empty|in_list[0,1]' // 0 Cetak, 1 Jasa
        ],
        'nama' => [
            'label' => 'Nama Produk',
            'rules' => 'required|string|max_length[100]|is_unique[produk.nama,id,{id}]'
        ],
        'bahan_jenis_id' => [
            'label' => 'Bahan',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'material_jenis_id' => [
            'label' => 'Material',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'satuan' => [
            'label' => 'Satuan',
            'rules' => 'permit_empty|string|max_length[10]'
        ],
        'lebar' => [
            'label' => 'Lebar Default',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'panjang' => [
            'label' => 'Panjang Default',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'rumus' => [
            'label' => 'Rumus',
            'rules' => 'permit_empty|in_list[0,1]'
        ],
        'hpp' => [
            'label' => 'HPP',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'harga' => [
            'label' => 'Harga',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'promo' => [
            'label' => 'Promo',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'promo_awal' => [
            'label' => 'Promo Awal',
            'rules' => 'permit_empty|valid_date'
        ],
        'promo_akhir' => [
            'label' => 'Promo Akhir',
            'rules' => 'permit_empty|valid_date'
        ],
        'unggulan' => [
            'label' => 'Unggulan',
            'rules' => 'permit_empty|in_list[0,1]'
        ],
        'status' => [
            'label' => 'Status',
            'rules' => 'permit_empty|in_list[0,1]'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function tabel()
    {
        // K-100: tipe mesin diambil dari pivot bahan_jenis_mesin_tipe sehingga
        // satu jenis bahan bisa muncul sebagai beberapa tipe ("Indoor, Outdoor").
        return $this->db->table('produk a')
            ->select('a.id, a.kategori, a.nama, a.rumus, a.hpp, a.harga, a.promo, a.promo_awal, a.promo_akhir, a.created_at, a.updated_at, b.nama as bahan')
            ->join('bahan_jenis b', 'b.id = a.bahan_jenis_id', 'left');

        // return $this->db->table('produk a')
        //     ->select('a.id, a.kategori, a.nama, a.bahan_jenis_id, a.material_jenis_id, a.lebar, a.panjang, a.rumus, a.hpp, a.harga, a.promo, a.promo_awal, a.promo_akhir, a.unggulan, a.status, a.created_at, a.updated_at, b.nama as bahan, d.nama as material, GROUP_CONCAT(DISTINCT e.nama ORDER BY e.nama SEPARATOR ", ") as mesin')
        //     ->join('bahan_jenis b', 'b.id = a.bahan_jenis_id', 'left')
        //     ->join('bahan_jenis d', 'd.id = a.material_jenis_id', 'left')
        //     ->join('bahan_jenis_mesin_tipe c', 'c.bahan_jenis_id = b.id', 'left')
        //     ->join('mesin_tipe e', 'e.id = c.mesin_tipe_id', 'left')
        //     ->groupBy('a.id, a.kategori, a.nama, a.bahan_jenis_id, a.material_jenis_id, a.lebar, a.panjang, a.rumus, a.hpp, a.harga, a.promo, a.promo_awal, a.promo_akhir, a.unggulan, a.status, a.created_at, a.updated_at, b.nama, d.nama');
    }

    /**
     * Custom getId untuk mendapatkan tipe mesin bahan produk ini.
     * K-100: form hanya butuh SATU tipe yang cocok untuk menyaring pilihan
     * jenis bahan (page/produk.min.js).
     * @param mixed $id
     */
    public function getIdCustom($id)
    {
        $row = $this->find($id);

        if (!$row) {
            return null;
        }

        $pivot = $this->db->table('bahan_jenis_mesin_tipe')
            ->selectMin('mesin_tipe_id')
            ->where('bahan_jenis_id', $row->bahan_jenis_id)
            ->get()->getRow();

        $row->mesin_tipe_id = $pivot?->mesin_tipe_id;

        return $row;
    }

    /**
     * Mendapatkan daftar produk untuk dropdown menu.
     */
    public function getDropdown()
    {
        return $this
            ->select('id, nama, lebar, panjang, rumus, harga')
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    /**
     * @param mixed $kategori
     * Mendapatkan list produk berdasarkan kategori (0 Cetak, 1 Jasa)
     * digunakan pada halaman /nota/detail/{id}
     */
    public function loadProduk($kategori)
    {
        return $this
            ->select('id, nama, lebar, panjang, rumus, harga')
            ->where('kategori', $kategori)
            ->orderBy('nama', 'ASC')
            ->findAll();
    }
}
