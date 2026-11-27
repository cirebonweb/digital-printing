<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Dropdown extends ResourceController
{
    protected $format = 'json';

    // Map nama resource URL ke Model masing-masing
    protected $models = [
        'konsumen-tipe' => \App\Models\KonsumenTipeModel::class,
        'mesin-tipe'    => \App\Models\MesinTipeModel::class,
        'produk'        => \App\Models\ProdukModel::class,
        'konsumen'      => \App\Models\KonsumenModel::class,
        'supplier'      => \App\Models\SupplierModel::class,
        'finishing'     => \App\Models\FinishingModel::class,
        'material'      => \App\Models\BahanJenisModel::class,
    ];
    protected $dropdownMethods = [
        'material' => 'getMaterial',
    ];

    public function getList($resource = null)
    {
        if (!$resource || !array_key_exists($resource, $this->models)) {
            return $this->failNotFound('Dropdown tidak ditemukan.');
        }

        $modelClass = $this->models[$resource];
        $model      = new $modelClass();

        // Panggil metode dropdown khusus jika resource memiliki filter tertentu.
        $method = $this->dropdownMethods[$resource] ?? 'getDropdown';
        if (method_exists($model, $method)) {
            $data = $model->{$method}();
        } else {
            // Fallback default jika model belum/tidak punya getDropdown()
            $data = $model->select('id, nama')->orderBy('nama', 'ASC')->findAll();
        }

        return $this->respond($data);
    }
}
