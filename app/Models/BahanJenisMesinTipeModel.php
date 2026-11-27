<?php

namespace App\Models;

use CodeIgniter\Model;

class BahanJenisMesinTipeModel extends Model
{
    protected $table            = 'bahan_jenis_mesin_tipe';
    protected $primaryKey       = 'bahan_jenis_id';
    protected $useAutoIncrement = false;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['bahan_jenis_id', 'mesin_tipe_id'];

    protected $useTimestamps = false;

    protected $validationRules = [
        'bahan_jenis_id' => [
            'label' => 'Jenis Bahan',
            'rules' => 'required|is_natural_no_zero',
        ],
        'mesin_tipe_id' => [
            'label' => 'Tipe Mesin',
            'rules' => 'required|is_natural_no_zero',
        ],
    ];
    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Daftar id tipe mesin yang dipasangkan ke satu jenis bahan.
     * Dipakai form edit (centang checkbox) — K-100.
     */
    public function getTipeIds(int $bahanJenisId): array
    {
        return array_map(
            static fn ($row) => (int) $row->mesin_tipe_id,
            $this->where('bahan_jenis_id', $bahanJenisId)->findAll()
        );
    }

    /**
     * Cek apakah satu jenis bahan terpasang pada tipe mesin tertentu.
     * Dipakai validasi form bahan: bahan produksi hanya boleh memakai jenis
     * bahan yang memang terpasang pada tipe mesin pilihannya — K-100.
     */
    public function adaPasangan(int $bahanJenisId, int $mesinTipeId): bool
    {
        return $this
            ->where('bahan_jenis_id', $bahanJenisId)
            ->where('mesin_tipe_id', $mesinTipeId)
            ->countAllResults() > 0;
    }

    /**
     * Sinkronisasi pasangan pivot: hapus yang tak dicentang, tambah yang baru.
     * Id tipe mesin yang tidak ada di master mesin_tipe dibuang lebih dulu agar
     * tidak menabrak foreign key. Material (kategori 1) tidak boleh punya
     * pasangan — pemanggil wajib mengosongkan $tipeIds untuk kategori 1.
     */
    public function sinkron(int $bahanJenisId, array $tipeIds): void
    {
        if ($bahanJenisId < 1) {
            return;
        }

        $valid = array_map(
            static fn ($row) => (int) $row->id,
            $this->db->table('mesin_tipe')->select('id')->get()->getResult()
        );

        $baru = array_values(array_unique(array_intersect(array_map('intval', $tipeIds), $valid)));
        $lama = $this->getTipeIds($bahanJenisId);

        foreach (array_diff($lama, $baru) as $tipeId) {
            $this->where('bahan_jenis_id', $bahanJenisId)->where('mesin_tipe_id', $tipeId)->delete();
        }

        foreach (array_diff($baru, $lama) as $tipeId) {
            $this->insert(['bahan_jenis_id' => $bahanJenisId, 'mesin_tipe_id' => $tipeId]);
        }
    }
}
