<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\MesinTipeModel;
use App\Controllers\Traits\CrudTrait;

class MesinTipe extends BaseController
{
    use CrudTrait;

    protected MesinTipeModel $model;
    protected $searchable = ['nama'];
    protected $orderable  = ['id', 'nama', 'created_at', 'updated_at'];

    public function __construct()
    {
        $this->model = new MesinTipeModel();
    }

    public function index()
    {
        return redirect()->to(site_url('mesin'));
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
            'nama' => $this->request->getPost('nama'),
        ];
    }

    protected function dataSimpanResponse(bool $isInsert, array $data): ?array
    {
        $id = $isInsert ? (int) $this->model->getInsertID() : (int) ($data['id'] ?? 0);
        $tipe = $id > 0 ? $this->model->find($id) : null;
        return $tipe ? ['id' => (int) $tipe->id, 'nama' => $tipe->nama] : null;
    }
}
