<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanLimbahModel extends Model
{
    protected $table            = 'bahan_limbah';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'cetak_id',
        'bahan_stok_id',
        'lebar',
        'panjang',
        'luas',
        'keterangan',
        'user_id'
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
        'cetak_id' => [
            'label' => 'Cetak',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'bahan_stok_id' => [
            'label' => 'Stok Roll Asal',
            'rules' => 'permit_empty|is_natural_no_zero'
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
        'keterangan' => [
            'label' => 'Keterangan',
            'rules' => 'permit_empty|string|max_length[255]'
        ],
        'user_id' => [
            'label' => 'User ID',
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
        return $this->db->table('bahan_limbah a')
            ->select('a.id, a.cetak_id, a.bahan_stok_id, a.lebar, a.panjang, a.luas, a.keterangan, a.user_id, a.created_at, a.updated_at, b.kode as kode_stok_asal, c.kode as kode_cetak, d.username as pencatat')
            ->join('bahan_stok b', 'b.id = a.bahan_stok_id', 'left')
            ->join('cetak c', 'c.id = a.cetak_id', 'left')
            ->join('users d', 'd.id = a.user_id', 'left');
    }

    /**
     * Mendapatkan daftar limbah bahan.
     */
    public function getDropdown()
    {
        return $this->select('id, luas, keterangan')->orderBy('created_at', 'DESC')->findAll();
    }
}
