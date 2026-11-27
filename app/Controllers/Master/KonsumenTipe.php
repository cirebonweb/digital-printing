<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\KonsumenTipeModel;
use App\Controllers\Traits\CrudTrait;

class KonsumenTipe extends BaseController
{
    use CrudTrait;

    protected KonsumenTipeModel $model;
    protected $searchable = ['nama'];
    protected $orderable  = ['id', 'nama', 'created_at', 'updated_at'];

    public function __construct()
    {
        $this->model = new KonsumenTipeModel();
    }

    public function index()
    {
        return redirect()->to(site_url('konsumen'));
    }

    protected function dataTabel(\stdClass $row): array
    {
        $aksi = '<div class="btn-group" role="group">';
        $aksi .= '<button class="btn btn-sm btn-dark" type="button" onclick="simpanTipe(' . $row->id . ')"><i class="bi bi-pencil"></i></button>';
        $aksi .= '<button class="btn btn-sm btn-danger" type="button" onclick="hapusTipe(' . $row->id . ')"><i class="bi bi-trash"></i></button>';
        $aksi .= '</div>';

        return [
            $row->id,
            $row->nama,
            $row->created_at,
            $row->updated_at,
            $aksi
        ];
    }

    protected function dataSimpan(): array
    {
        return [
            'id'   => $this->request->getPost('id'),
            'nama' => $this->request->getPost('nama')
        ];
    }
}
