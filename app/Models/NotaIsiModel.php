<?php

namespace App\Models;

use CodeIgniter\Model;

class NotaIsiModel extends Model
{
    protected $table            = 'nota_isi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'nota_id',
        'produk_id',
        'finishing_id',
        'kode',
        'tema',
        'lebar',
        'panjang',
        'luas',
        'qty',
        'harga',
        'harga_min',
        'jumlah',
        'diskon_persen',
        'diskon_nominal',
        'status_cetak',
        'keterangan'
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
        'nota_id' => [
            'label' => 'Nota',
            'rules' => 'required|is_natural_no_zero'
        ],
        'produk_id' => [
            'label' => 'Produk',
            'rules' => 'required|is_natural_no_zero'
        ],
        'finishing_id' => [
            'label' => 'Finishing',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'kode' => [
            'label' => 'Kode Item',
            'rules' => 'permit_empty|string|max_length[15]|is_unique[nota_isi.kode,id,{id}]'
        ],
        'tema' => [
            'label' => 'Tema',
            'rules' => 'permit_empty|string|max_length[100]'
        ],
        'lebar' => [
            'label' => 'Lebar',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'panjang' => [
            'label' => 'Panjang',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'luas' => [
            'label' => 'Luas',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'qty' => [
            'label' => 'Qty',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'harga' => [
            'label' => 'Harga',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'harga_min' => [
            'label' => 'Harga Minimum',
            'rules' => 'permit_empty|in_list[0,1]'
        ],
        'jumlah' => [
            'label' => 'Jumlah',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'diskon_persen' => [
            'label' => 'Diskon Persen',
            'rules' => 'permit_empty|is_natural|less_than_equal_to[100]'
        ],
        'diskon_nominal' => [
            'label' => 'Diskon Nominal',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'status_cetak' => [
            'label' => 'Status Cetak',
            'rules' => 'permit_empty|in_list[0,1,2,3,4,5]'
            // 0: Draft, 1: Antrian, 2: Pending, 3: Proses, 4: Selesai, 5: Batal
        ],
        'keterangan' => [
            'label' => 'Keterangan',
            'rules' => 'permit_empty|string|max_length[255]'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function tabel()
    {
        return $this->db->table('nota_isi a')
            ->select('a.id, a.nota_id, a.produk_id, a.finishing_id, a.kode, a.tema, a.lebar, a.panjang, a.luas, a.qty, a.harga, a.harga_min, a.jumlah, a.diskon_persen, a.diskon_nominal, a.status_cetak, a.keterangan, a.created_at, a.updated_at, c.nama as produk, d.nama as finishing')
            ->join('nota b', 'b.id = a.nota_id', 'left')
            ->join('produk c', 'c.id = a.produk_id', 'left')
            ->join('finishing d', 'd.id = a.finishing_id', 'left')
            ->orderBy('a.id', 'ASC'); // tabel sedikit data: urutan dari server
    }

    /**
     * @param mixed $id
     */
    public function getIdCustom($id)
    {
        return $this
            ->select('nota_isi.id, nota_isi.nota_id, nota_isi.produk_id, nota_isi.finishing_id, nota_isi.kode, nota_isi.tema, nota_isi.lebar, nota_isi.panjang, nota_isi.luas, nota_isi.qty, nota_isi.harga, nota_isi.harga_min, nota_isi.jumlah, nota_isi.diskon_persen, nota_isi.diskon_nominal, nota_isi.status_cetak, nota_isi.keterangan, produk.kategori, produk.rumus')
            ->join('produk', 'produk.id = nota_isi.produk_id', 'left')
            ->find($id);
    }
}
