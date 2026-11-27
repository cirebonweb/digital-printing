<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanModel extends Model
{
    protected $table            = 'laporan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'tanggal',
        'pemasukan',
        'pengeluaran',
        'pendapatan',
        'tunai',
        'transfer',
        'user_diserahkan',
        'user_diterima',
        'user_diketahui',
        'keterangan',
        'user_buat',
        'user_ubah'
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
        'tanggal' => [
            'label' => 'Tanggal',
            'rules' => 'required|valid_date|is_unique[laporan.tanggal,id,{id}]'
        ],
        'pemasukan' => [
            'label' => 'Pemasukan',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'pengeluaran' => [
            'label' => 'Pengeluaran',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'pendapatan' => [
            'label' => 'Pendapatan',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'tunai' => [
            'label' => 'Tunai',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'transfer' => [
            'label' => 'Transfer',
            'rules' => 'permit_empty|integer|greater_than_equal_to[0]'
        ],
        'user_serah' => [
            'label' => 'Diserahkan',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'user_terima' => [
            'label' => 'Diterima',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'user_tahu' => [
            'label' => 'Diketahui',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'keterangan' => [
            'label' => 'Keterangan',
            'rules' => 'permit_empty|string|max_length[255]'
        ],
        'user_buat' => [
            'label' => 'User Buat',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'user_ubah' => [
            'label' => 'User Ubah',
            'rules' => 'permit_empty|is_natural_no_zero'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function tabel()
    {
        return $this->db->table('laporan a')
            ->select('a.id, a.tanggal, a.pemasukan, a.pengeluaran, a.pendapatan, a.tunai, a.transfer, a.keterangan, a.user_buat, a.user_ubah, a.created_at, a.updated_at, b.username as nama_serah, c.username as nama_terima, d.username as nama_tahu')
            ->join('users b', 'b.id = a.user_serah', 'left')
            ->join('users c', 'c.id = a.user_terima', 'left')
            ->join('users d', 'd.id = a.user_tahu', 'left');
    }
}
