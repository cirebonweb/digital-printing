<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanModel extends Model
{
    protected $table            = 'bahan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false; // bahan_order_isi, bahan_stok, bahan_sisa, bahan_limbah
    protected $protectFields    = true;
    protected $allowedFields = [
        'bahan_jenis_id',
        'kode',
        'nama',
        'lebar',
        'panjang',
        'isi_paket',
        'satuan_1',
        'satuan_2'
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
        'bahan_jenis_id' => [
            'label' => 'Jenis Bahan',
            'rules' => 'required|is_natural_no_zero'
        ],
        'kode' => [
            'label' => 'Kode Bahan',
            'rules' => 'required|string|min_length[2]|max_length[15]'
        ],
        'nama' => [
            'label' => 'Nama Bahan',
            'rules' => 'required|string|min_length[3]|max_length[30]|is_unique[bahan.nama,id,{id}]'
        ],
        'lebar' => [
            'label' => 'Lebar',
            'rules' => 'permit_empty|decimal'
        ],
        'panjang' => [
            'label' => 'Panjang',
            'rules' => 'permit_empty|decimal'
        ],
        'isi_paket' => [
            'label' => 'Isi Paket',
            'rules' => 'permit_empty|decimal'
        ],
        'satuan_1' => [
            'label' => 'Satuan Kecil',
            'rules' => 'permit_empty|string|max_length[10]'
        ],
        'satuan_2' => [
            'label' => 'Satuan Besar',
            'rules' => 'permit_empty|string|max_length[10]'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * @var \CodeIgniter\Database\BaseConnection $db
     */
    public function tabel()
    {
        // K-100: tipe mesin digabung dari pivot karena satu jenis bahan bisa
        // dipakai beberapa mesin (mis. Flexy → "Indoor, Outdoor").
        return $this->db->table('bahan a')
            ->select('a.id, a.kode as kode_bahan, a.nama as nama_bahan, a.lebar, a.panjang, a.isi_paket, a.satuan_1, a.satuan_2, a.created_at, a.updated_at, b.kategori, b.kode as kode_jenis, b.gsm, b.rumus, GROUP_CONCAT(DISTINCT d.nama ORDER BY d.nama SEPARATOR ", ") as tipe_mesin')
            ->join('bahan_jenis b', 'b.id = a.bahan_jenis_id', 'left')
            ->join('bahan_jenis_mesin_tipe c', 'c.bahan_jenis_id = b.id', 'left')
            ->join('mesin_tipe d', 'd.id = c.mesin_tipe_id', 'left')
            ->groupBy('a.id, a.kode, a.nama, a.lebar, a.panjang, a.isi_paket, a.satuan_1, a.satuan_2, a.created_at, a.updated_at, b.kategori, b.gsm, b.rumus');
    }

    /**
     * Custom getId untuk mendapatkan tipe mesin jenis bahan ini.
     * K-100: bahan tidak menyimpan tipe mesin sendiri, jadi yang dikembalikan
     * adalah SATU tipe yang cocok — form hanya memakainya untuk menyaring
     * pilihan jenis bahan (page/bahan.min.js).
     * @param mixed $id
     */
    public function getId($id)
    {
        $row = $this
            ->select('bahan.*, bahan_jenis.kategori, bahan_jenis.rumus')
            ->join('bahan_jenis', 'bahan_jenis.id = bahan.bahan_jenis_id', 'left')
            ->find($id);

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
     * Mendapatkan daftar nama bahan untuk dropdown menu.
     */
    public function getDropdown()
    {
        return $this->select('id, nama, satuan_2')->orderBy('nama', 'ASC')->findAll();
    }

    /**
     * Mendapatkan data bahan berdasarkan filter tipe mesin (lewat pivot).
     * Hanya kategori 0 (bahan produksi) yang dibutuhkan operator/purchasing.
     * @param mixed $id
     */
    public function getBahanMesin($id)
    {
        return $this
            ->select('bahan.id, bahan.kode, bahan.nama, bahan.lebar, bahan.panjang, bahan.isi_paket, bahan.satuan_1, bahan.satuan_2, bahan_jenis.rumus')
            ->join('bahan_jenis', 'bahan_jenis.id = bahan.bahan_jenis_id', 'inner')
            ->join('bahan_jenis_mesin_tipe p', 'p.bahan_jenis_id = bahan_jenis.id', 'inner')
            ->where('p.mesin_tipe_id', $id)
            ->where('bahan_jenis.kategori', 0)
            ->orderBy('bahan.nama', 'ASC')
            ->findAll();
    }

    /**
     * Mendapatkan seluruh material (bahan_jenis.kategori = 1) untuk order bahan.
     */
    public function getMaterial()
    {
        return $this
            ->select('bahan.id, bahan.kode, bahan.nama, bahan.lebar, bahan.panjang, bahan.isi_paket, bahan.satuan_1, bahan.satuan_2, bahan_jenis.rumus')
            ->join('bahan_jenis', 'bahan_jenis.id = bahan.bahan_jenis_id', 'inner')
            ->where('bahan_jenis.kategori', 1)
            ->orderBy('bahan.nama', 'ASC')
            ->findAll();
    }
}
