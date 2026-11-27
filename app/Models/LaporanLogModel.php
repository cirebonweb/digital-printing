<?php

namespace App\Models;

use CodeIgniter\Model;

class LaporanLogModel extends Model
{
    protected $table            = 'laporan_log';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'laporan_id',
        'user_id',
        'aksi',
        'catatan'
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
        'laporan_id' => [
            'label' => 'Laporan',
            'rules' => 'required|is_natural_no_zero'
        ],
        'user_id' => [
            'label' => 'User',
            'rules' => 'permit_empty|is_natural_no_zero'
        ],
        'aksi' => [
            'label' => 'Aksi',
            'rules' => 'required|string|max_length[30]'
        ],
        'catatan' => [
            'label' => 'Catatan',
            'rules' => 'permit_empty|string|max_length[255]'
        ]
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    public function tabel()
    {
        return $this->db->table('laporan_log a')
            ->select('a.id, a.laporan_id, a.user_id, a.aksi, a.catatan, a.created_at, a.updated_at, b.tanggal as laporan_tanggal, c.username as user_nama')
            ->join('laporan b', 'b.id = a.laporan_id', 'left')
            ->join('users c', 'c.id = a.user_id', 'left');
    }
}
