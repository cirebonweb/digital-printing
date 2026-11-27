<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Models\MitraModel;
use App\Controllers\Traits\CrudTrait;

class Mitra extends BaseController
{
    use CrudTrait;

    protected MitraModel $model;
    protected $searchable = ['nama', 'perusahaan', 'keterangan'];
    protected $orderable  = ['id', 'nama', 'perusahaan', 'alamat', 'kota', 'kontak', 'keterangan'];

    public function __construct()
    {
        $this->model = new MitraModel();
    }

    public function index(): string
    {
        return view('master/mitra', [
            'pageTitle' => 'Data Mitra',
            'navTitle'  => 'Mitra',
            'navigasi'  => 'Master Data &nbsp;'
        ]);
    }

    protected function dataTabel(\stdClass $row): array
    {
        $aksi = '<div class="btn-group" role="group">';
        $aksi .= '<button class="btn btn-sm btn-dark" type="button" onclick="simpan(' . $row->id . ')">edit</button>';
        $aksi .= '<button class="btn btn-sm btn-danger" type="button" onclick="hapus(' . $row->id . ')">hapus</button>';
        $aksi .= '</div>';

        return [
            $row->id,
            $row->nama,
            $row->perusahaan,
            $row->alamat,
            $row->kota,
            $row->kontak,
            $row->email,
            $row->keterangan,
            $row->created_at,
            $row->updated_at,
            $aksi
        ];
    }

    protected function dataSimpan(): array
    {
        return [
            'id'         => $this->request->getPost('id'),
            'nama'       => $this->request->getPost('nama'),
            'perusahaan' => $this->request->getPost('perusahaan'),
            'alamat'     => $this->request->getPost('alamat'),
            'kota'       => $this->request->getPost('kota'),
            'kontak'     => $this->request->getPost('kontak'),
            'email'      => $this->request->getPost('email'),
            'keterangan' => $this->request->getPost('keterangan'),
        ];
    }
}
