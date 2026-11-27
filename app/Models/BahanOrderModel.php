<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanOrderModel extends Model
{
    protected $table            = 'bahan_order';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false; // FK RESTRICT → bahan_stok, bahan_order_isi
    protected $protectFields    = true;
    protected $allowedFields    = [
        'supplier_id',
        'tgl_order',
        'tgl_terima',
        'no_order',
        'total_qty',
        'subtotal',
        'ongkir',
        'diskon',
        'total',
        'keterangan',
        'status_order',
        'status_stok',
        'user_id',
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
        'supplier_id' => [
            'label' => 'Nama Supplier',
            'rules' => 'required|is_natural_no_zero'
        ],
        'tgl_order' => [
            'label' => 'Tanggal Order',
            'rules' => 'required|valid_date'
        ],
        'tgl_terima' => [
            'label' => 'Tanggal Terima',
            'rules' => 'permit_empty|valid_date'
        ],
        'no_order' => [
            'label' => 'Nomor Order',
            'rules' => 'permit_empty|string|max_length[50]'
        ],
        'total_qty' => [
            'label' => 'Total Item',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'subtotal' => [
            'label' => 'Subtotal',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'ongkir' => [
            'label' => 'Ongkir',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'diskon' => [
            'label' => 'Diskon',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'total' => [
            'label' => 'Total',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'keterangan' => [
            'label' => 'Keterangan',
            'rules' => 'permit_empty|string|max_length[255]'
        ],
        'status_order' => [
            'label' => 'Status Order',
            'rules' => 'permit_empty|in_list[0,1]'
        ],
        'status_stok' => [
            'label' => 'Status Stok',
            'rules' => 'permit_empty|in_list[0,1]'
        ],
        'user_id' => [
            'label' => 'User',
            'rules' => 'permit_empty|is_natural_no_zero'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * @var \CodeIgniter\Database\BaseConnection $db
     */
    public function tabel()
    {
        return $this->db->table('bahan_order a')
            ->select('a.id, a.tgl_order, a.tgl_terima, a.no_order, a.total_qty, a.subtotal, a.ongkir, a.diskon, a.total, a.keterangan, a.status_order, a.status_stok, a.created_at, a.updated_at, b.nama as supplier')
            ->join('supplier b', 'b.id = a.supplier_id', 'left');
    }

    /**
     * Mendapatkan detail bahan_order untuk html lain.
     * @param mixed $id
     */
    public function getDataOrder($id)
    {
        return $this->db->table('bahan_order a')
            ->select('a.id, a.tgl_order, a.no_order, a.status_stok, b.nama as supplier, b.perusahaan, b.alamat, b.kota, b.kontak, b.email')
            ->join('supplier b', 'b.id = a.supplier_id', 'left')
            ->where('a.id', $id)
            ->get()->getRow();
    }

    /**
     * @param mixed $id
     * Mendapatkan informasi total
     */
    public function getTotal($id)
    {
        return $this->select('subtotal, ongkir, total')
            ->where('id', $id)
            ->first();
    }
}
