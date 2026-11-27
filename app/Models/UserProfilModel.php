<?php

namespace App\Models;

use CodeIgniter\Model;

class UserProfilModel extends Model
{
    protected $table            = 'user_profil';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'user_id',
        'whatsapp',
        'telegram_id',
        'alamat',
        'foto'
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
        'user_id' => [
            'label' => 'User ID',
            'rules' => 'required|is_natural_no_zero|is_unique[user_profil.user_id,id,{id}]'
        ],
        'whatsapp' => [
            'label' => 'Nomor WhatsApp',
            'rules' => 'permit_empty|string|max_length[15]'
        ],
        'telegram_id' => [
            'label' => 'ID Telegram',
            'rules' => 'permit_empty|string|max_length[15]'
        ],
        'alamat' => [
            'label' => 'Alamat',
            'rules' => 'permit_empty|string|max_length[100]'
        ],
        'foto' => [
            'label' => 'Foto Profil',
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
        return $this->db->table('user_profil a')
            ->select('a.id, a.user_id, a.whatsapp, a.telegram_id, a.alamat, a.foto, a.created_at, a.updated_at, b.username as nama_user')
            ->join('users b', 'b.id = a.user_id', 'left');
    }
}