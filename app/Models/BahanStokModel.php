<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanStokModel extends Model
{
    protected $table            = 'bahan_stok';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false; // FK RESTRICT → bahan_sisa, bahan_limbah, cetak
    protected $protectFields    = true;
    protected $allowedFields = [
        'bahan_id',
        'bahan_order_id',
        'kode',
        'masuk',
        'pakai',
        'kondisi',
        'status',
        'keterangan'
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
        'bahan_id' => [
            'label' => 'Bahan',
            'rules' => 'required|is_natural_no_zero'
        ],
        'kode' => [
            'label' => 'Kode Stok',
            'rules' => 'permit_empty|string|max_length[50]'
        ],
        'masuk' => [
            'label' => 'Stok Masuk',
            'rules' => 'required|decimal|greater_than_equal_to[0]'
        ],
        'pakai' => [
            'label' => 'Stok Pakai',
            'rules' => 'permit_empty|decimal|greater_than_equal_to[0]'
        ],
        'kondisi' => [
            'label' => 'Kondisi',
            'rules' => 'permit_empty|in_list[0,1,2]'
        ],
        'status' => [
            'label' => 'Status',
            'rules' => 'permit_empty|in_list[0,1,2]'
        ],
        'keterangan' => [
            'label' => 'Keterangan',
            'rules' => 'permit_empty|string|max_length[255]'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * @var \CodeIgniter\Database\BaseConnection $db
     */
    public function tabel()
    {
        return $this->db->table('bahan_stok a')
            ->select('a.id, a.bahan_id, a.bahan_order_id, a.kode, a.masuk, a.pakai, a.kondisi, a.status, a.keterangan, a.created_at, a.updated_at, b.nama as nama_bahan, b.satuan_1, e.gsm, e.nama as nama_jenis, c.nama as nama_supplier')
            ->join('bahan b', 'b.id = a.bahan_id', 'left')
            ->join('bahan_jenis e', 'e.id = b.bahan_jenis_id', 'left')
            ->join('bahan_order d', 'd.id = a.bahan_order_id', 'left')
            ->join('supplier c', 'c.id = d.supplier_id', 'left');
    }

    /**
     * Custom getId
     * @param mixed $id
     */
    public function getId($id)
    {
        return $this->db->table('bahan_stok a')
            ->select('a.id, a.kode, a.masuk, a.pakai, a.kondisi, a.status, a.keterangan, b.nama as nama_bahan, e.gsm, e.nama as nama_jenis, c.nama as nama_supplier')
            ->join('bahan b', 'b.id = a.bahan_id', 'left')
            ->join('bahan_jenis e', 'e.id = b.bahan_jenis_id', 'left')
            ->join('bahan_order d', 'd.id = a.bahan_order_id', 'left')
            ->join('supplier c', 'c.id = d.supplier_id', 'left')
            ->where('a.id', $id)
            ->get()->getRow();
    }

    /**
     * Mendapatkan daftar roll bahan untuk dropdown (dipakai bahan_sisa/bahan_limbah).
     */
    public function getDropdown()
    {
        return $this->select('id, kode, kondisi, status')
            ->orderBy('kode', 'ASC')
            ->findAll();
    }
}
