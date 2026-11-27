<?php

namespace App\Models;

use CodeIgniter\Model;

class MitraModel extends Model
{
    protected $table            = 'mitra';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'nama',
        'perusahaan',
        'alamat',
        'kota',
        'kontak',
        'email',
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
        'nama' => [
            'label' => 'Nama Mitra',
            'rules' => 'required|string|min_length[3]|max_length[30]|is_unique[mitra.nama,id,{id}]'
        ],
        'perusahaan' => [
            'label' => 'Nama Perusahaan',
            'rules' => 'permit_empty|string|min_length[3]|max_length[30]'
        ],
        'alamat' => [
            'label' => 'Alamat',
            'rules' => 'permit_empty|string|max_length[100]'
        ],
        'kota' => [
            'label' => 'Kota',
            'rules' => 'permit_empty|string|max_length[20]'
        ],
        'kontak' => [
            'label' => 'Nomor Kontak',
            'rules' => 'permit_empty|string|max_length[20]'
        ],
        'email' => [
            'label' => 'Email',
            'rules' => 'permit_empty|valid_email|max_length[100]'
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
        return $this->db->table('mitra')
            ->select('id, nama, perusahaan, alamat, kota, kontak, email, keterangan, created_at, updated_at');
    }

    /**
     * Mendapatkan daftar nama mitra untuk dropdown menu.
     */
    public function getDropdown()
    {
        return $this
            ->select('id, nama, keterangan')
            ->orderBy('nama', 'ASC')
            ->findAll();
    }

    /**
     * Mendapatkan detail informasi mitra.
     * @param mixed $id
     */
    public function getDetail($id)
    {
        return $this
            ->select('nama, perusahaan, alamat, kota, kontak, email, keterangan')
            ->where('id', $id)
            ->first();
    }
}
