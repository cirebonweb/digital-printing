<?php

namespace App\Models;

use CodeIgniter\Model;

class MaterialStokModel extends Model
{
    protected $table            = 'material_stok';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = [
        'bahan_jenis_id', // bahan_jenis.id (kategori 1 = material)
        'masuk', // diakumulasi dari bahan_order_isi
        'pakai', // diakumulasi dari pemakaian
        'status',
        'keterangan',
    ];

    // Timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validasi server-side
    protected $validationRules = [
        'bahan_jenis_id' => ['label' => 'Jenis Material', 'rules' => 'required|is_natural_no_zero'],
        'masuk'          => ['label' => 'Stok Masuk', 'rules' => 'permit_empty|integer'],
        'pakai'          => ['label' => 'Stok Pakai', 'rules' => 'permit_empty|integer'],
        'status'         => ['label' => 'Status', 'rules' => 'required|in_list[0,1,2]'],
        'keterangan'     => ['label' => 'Keterangan', 'rules' => 'permit_empty|string|max_length[255]'],
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * @var \CodeIgniter\Database\BaseConnection $db
     */
    public function tabel()
    {
        return $this->db->table('material_stok a')
            ->select('a.id, a.bahan_jenis_id, a.masuk, a.pakai, a.status, a.keterangan, a.created_at, a.updated_at, b.kode, b.nama as jenis')
            ->join('bahan_jenis b', 'b.id = a.bahan_jenis_id');
    }

    /**
     * Custom getId
     * @param mixed $id
     */
    public function getId($id)
    {
        return $this->db->table('material_stok a')
            ->select('a.id, a.bahan_jenis_id, a.masuk, a.pakai, a.status, a.keterangan, b.kode, b.nama as nama')
            ->join('bahan_jenis b', 'b.id = a.bahan_jenis_id', 'left')
            ->where('a.id', $id)
            ->get()->getRow();
    }

    /**
     * Menambahkan stok material (digunakan saat generate stok dari bahan_order_isi).
     */
    public function tambahMasuk(int $jenisId, int $qty): bool
    {
        // material_stok bersifat statis: satu baris agregat per bahan_jenis (K-69)
        $existing = $this->where('bahan_jenis_id', $jenisId)->first();
        if ($existing) {
            // update stok yang sudah ada
            return $this->update($existing->id, [
                'masuk' => (int) $existing->masuk + $qty,
            ]);
        }

        // insert baru
        return (bool) $this->insert([
            'bahan_jenis_id' => $jenisId,
            'masuk'          => $qty,
            'pakai'          => 0,
            'status'         => 0, // Tersedia
        ]);
    }

    /**
     * Mengambil stok tersedia (status 0).
     */
    public function getStokTersedia()
    {
        return $this
            ->select('id, bahan_jenis_id, masuk, pakai, status, keterangan')
            ->where('status', 0)
            ->findAll();
    }

    /**
     * Mengambil stok berdasarkan bahan_jenis_id dan status.
     */
    public function getStokByJenis(int $jenisId, int $status = 0)
    {
        return $this
            ->where('bahan_jenis_id', $jenisId)
            ->where('status', $status)
            ->orderBy('id', 'ASC')
            ->findAll();
    }

    /**
     * Mencari baris stok material berdasarkan jenis material.
     * material_stok bersifat statis (satu baris per bahan_jenis), tanpa dimensi.
     */
    public function cariStok(int $jenisId): ?object
    {
        return $this->where('bahan_jenis_id', $jenisId)->first();
    }
}
