<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanJenisModel extends Model
{
    protected $table            = 'bahan_jenis';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false; // FK RESTRICT → bahan, produk, material_stok
    protected $protectFields    = true;
    protected $allowedFields = [
        'kategori',
        'kode',
        'nama',
        'gsm',
        'rumus'
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi server-side
    protected $validationRules = [
        'id' => [
            'label' => 'ID',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'kategori' => [
            'label' => 'Kategori',
            'rules' => 'required|in_list[0,1]'
        ],
        'kode' => [
            'label' => 'Kode',
            'rules' => 'required|string|min_length[2]|max_length[15]'
        ],
        'nama' => [
            'label' => 'Nama Bahan',
            'rules' => 'required|string|min_length[3]|max_length[30]|is_unique[bahan_jenis.nama,id,{id}]'
        ],
        'gsm' => [
            'label' => 'Gramasi',
            'rules' => 'permit_empty|is_natural|less_than_equal_to[9999]'
        ],
        'rumus' => [
            'label' => 'Rumus',
            'rules' => 'permit_empty|in_list[0,1]'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * @var \CodeIgniter\Database\BaseConnection $db
     */
    public function tabel()
    {
        // K-100: tipe mesin tampil sebagai daftar gabungan dari pivot
        // (mis. "Outdoor, Indoor" untuk Flexy), bukan satu kolom FK.
        return $this->db->table('bahan_jenis a')
            ->select('a.id, a.kategori, a.kode, a.nama, a.gsm, a.rumus, a.created_at, a.updated_at, GROUP_CONCAT(DISTINCT b.nama ORDER BY b.nama SEPARATOR \', \') as tipe_mesin')
            ->join('bahan_jenis_mesin_tipe p', 'p.bahan_jenis_id = a.id', 'left')
            ->join('mesin_tipe b', 'b.id = p.mesin_tipe_id', 'left')
            ->groupBy('a.id, a.kategori, a.kode, a.nama, a.gsm, a.rumus, a.created_at, a.updated_at');
    }

    /**
     * Ambil satu jenis bahan + daftar id tipe mesin pasangannya (K-100).
     * 'mesin_tipe_id' sengaja berbentuk array agar grup checkbox pada form
     * (page/bahan_jenis.min.js) dapat mencentang lebih dari satu tipe.
     * @param mixed $id
     */
    public function getIdCustom($id)
    {
        $row = $this->find($id);
        if (!$row) {
            return null;
        }

        $row->mesin_tipe_id = array_map(
            static fn ($r) => (int) $r->mesin_tipe_id,
            $this->db->table('bahan_jenis_mesin_tipe')
                ->select('mesin_tipe_id')
                ->where('bahan_jenis_id', (int) $row->id)
                ->orderBy('mesin_tipe_id', 'ASC')
                ->get()->getResult()
        );

        return $row;
    }

    /**
     * Mendapatkan daftar kategori bahan/material untuk dropdown menu.
     */
    public function getDropdown()
    {
        return $this->select('id, nama, kode, rumus')
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    /**
     * Dropdown bahan produksi saja (kategori = 0), dipakai master produk dan form bahan.
     */
    public function getBahanProduksi()
    {
        return $this->select('id, kode, nama, gsm, rumus')
            ->where('kategori', 0)
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    /**
     * Dropdown material saja (kategori = 1), dipakai master produk (paket harga).
     */
    public function getMaterial()
    {
        return $this->select('id, kode, nama')
            ->where('kategori', 1)
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    /**
     * Mendapatkan jenis bahan produksi berdasarkan filter mesin_tipe_id.
     * Material tidak diikutkan karena tidak terikat mesin.
     * K-100: lewat pivot agar bahan multi-tipe (mis. Flexy FLX-280) muncul
     * pada setiap tipe pasangannya (Outdoor DAN Indoor).
     * @param mixed $id
     */
    public function getBahanMesin($id)
    {
        return $this
            ->select('bahan_jenis.id, bahan_jenis.kode, bahan_jenis.nama, bahan_jenis.gsm, bahan_jenis.rumus')
            ->join('bahan_jenis_mesin_tipe p', 'p.bahan_jenis_id = bahan_jenis.id', 'inner')
            ->where('p.mesin_tipe_id', $id)
            ->where('bahan_jenis.kategori', 0)
            ->orderBy('bahan_jenis.nama', 'ASC')
            ->findAll();
    }

    /**
     * Mendapatkan jenis bahan cetak berdasarkan tipe mesin atau seluruh jenis material.
     * K-100: bahan (kategori 0) difilter lewat pivot; material (kategori 1)
     * tidak pernah punya pasangan pivot.
     */
    public function getForBahan(int $kategori, ?int $mesinTipeId = null): array
    {
        if (!in_array($kategori, [0, 1], true) || ($kategori === 0 && $mesinTipeId === null)) {
            return [];
        }

        if ($kategori === 1) {
            $builder = $this->select('id, kode, nama, rumus')->where('kategori', 1);

            // Jaga-jaga: material yang terlanjur punya pasangan pivot disingkirkan.
            $dipakai = array_map(
                static fn ($row) => (int) $row->bahan_jenis_id,
                $this->db->table('bahan_jenis_mesin_tipe')->select('bahan_jenis_id')->get()->getResult()
            );
            if ($dipakai !== []) {
                $builder->whereNotIn('id', $dipakai);
            }

            return $builder->orderBy('nama', 'ASC')->findAll();
        }

        return $this
            ->select('bahan_jenis.id, bahan_jenis.kode, bahan_jenis.nama, bahan_jenis.rumus')
            ->join('bahan_jenis_mesin_tipe p', 'p.bahan_jenis_id = bahan_jenis.id', 'inner')
            ->where('bahan_jenis.kategori', 0)
            ->where('p.mesin_tipe_id', $mesinTipeId)
            ->orderBy('bahan_jenis.nama', 'ASC')
            ->findAll();
    }
}
