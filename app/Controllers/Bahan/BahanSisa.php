<?php

namespace App\Controllers\Bahan;

use App\Controllers\BaseController;
use App\Controllers\Traits\CrudTrait;
use App\Models\BahanSisaModel;
use App\Models\BahanStokModel;

class BahanSisa extends BaseController
{
    use CrudTrait;

    protected BahanSisaModel $model;
    protected BahanStokModel $bahanStokModel;

    protected $searchable = ['a.keterangan', 'b.kode'];
    protected $orderable  = ['a.id', 'a.lebar', 'a.panjang', 'a.luas', 'a.status'];

    public function __construct()
    {
        $this->model = new BahanSisaModel();
        $this->bahanStokModel = new BahanStokModel();
        helper('format');
    }

    public function index(): string
    {
        return view('bahan/bahan_sisa', [
            'pageTitle'     => 'Sisa Bahan',
            'navTitle'      => 'Sisa Bahan',
            'navigasi'      => 'Bahan Baku &nbsp;',
            'menuBahanStok' => $this->bahanStokModel->getDropdown()
        ]);
    }

    protected function dataTabel(\stdClass $row): array
    {
        $statusBadge = [
            0 => '<span class="lencana bg-success">Tersedia</span>',
            1 => '<span class="lencana bg-warning">Dipakai</span>',
            2 => '<span class="lencana bg-secondary">Habis</span>',
        ];

        $aksi = '<div class="btn-group" role="group">';
        $aksi .= '<button class="btn btn-sm btn-dark" type="button" onclick="simpan(' . $row->id . ')">edit</button>';
        $aksi .= '<button class="btn btn-sm btn-danger" type="button" onclick="hapus(' . $row->id . ')">hapus</button>';
        $aksi .= '</div>';

        return [
            $row->id,
            $row->kode_stok_asal ?: '-',
            (formatDesimal($row->lebar) ?? 0) . ' m',
            (formatDesimal($row->panjang) ?? 0) . ' m',
            (formatDesimal($row->luas) ?? 0) . ' m²',
            $statusBadge[(int) $row->status] ?? '-',
            $row->keterangan ?: '-',
            $row->created_at,
            $row->updated_at,
            $aksi
        ];
    }

    protected function dataSimpan(): array
    {
        return [
            'id'            => $this->request->getPost('id'),
            'cetak_id'      => $this->request->getPost('cetak_id') ?: null,
            'bahan_stok_id' => $this->request->getPost('bahan_stok_id') ?: null,
            'lebar'         => $this->request->getPost('lebar') ?? 0.00,
            'panjang'       => $this->request->getPost('panjang') ?? 0.00,
            'luas'          => $this->request->getPost('luas') ?? 0.00,
            'status'        => $this->request->getPost('status') ?? 0,
            'keterangan'    => $this->request->getPost('keterangan'),
        ];
    }
}
