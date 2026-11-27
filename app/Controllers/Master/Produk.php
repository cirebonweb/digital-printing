<?php

namespace App\Controllers\Master;

use App\Controllers\BaseController;
use App\Controllers\Traits\CrudTrait;
use App\Models\BahanJenisModel;
use App\Models\ProdukModel;
use CodeIgniter\Database\BaseBuilder;

class Produk extends BaseController
{
    use CrudTrait;

    protected ProdukModel $model;
    protected BahanJenisModel $bahanJenisModel;
    protected $searchable = ['a.nama', 'b.nama'];
    protected $orderable  = ['a.id', 'a.kategori', 'b.nama', 'a.nama'];

    public function __construct()
    {
        $this->model = new ProdukModel();
        $this->bahanJenisModel = new BahanJenisModel();
    }

    public function index(): string
    {
        return view('master/produk', [
            'pageTitle' => 'Data Produk',
            'navTitle'  => 'Produk',
            'navigasi'  => 'Master Data &nbsp;',
        ]);
    }

    protected function filterTabel(BaseBuilder $builder): BaseBuilder
    {
        $builder = $this->model->tabel();
        
        $filterKategori = $this->request->getPost('filter_kategori');
        if ($filterKategori !== null && $filterKategori !== '') {
            $builder->where('a.kategori', $filterKategori);
        }

        return $builder;
    }

    protected function dataTabel(\stdClass $row): array
    {
        $aksi = '<div class="btn-group" role="group">';
        $aksi .= '<button class="btn btn-sm btn-dark" type="button" onclick="simpan(' . $row->id . ')">edit</button>';
        $aksi .= '<button class="btn btn-sm btn-danger" type="button" onclick="hapus(' . $row->id . ')">hapus</button>';
        $aksi .= '</div>';

        return [
            $row->id,
           (int) $row->kategori ? 'Jasa' : 'Cetak',
            $row->bahan ?: '-',
            $row->nama,
            $row->hpp,
            $row->harga,
            $row->promo === null ? '0' : $row->promo,
            $row->promo_awal,
            $row->promo_akhir,
            (int) $row->rumus === 1 ? 'Perkalian Qty' : 'Perkalian Luas',
            $row->created_at,
            $row->updated_at,
            $aksi
        ];
    }

    protected function dataSimpan(): array
    {
        return [
            'id'                => $this->request->getPost('id'),
            'kategori'          => $this->request->getPost('kategori') ?? 0,
            'nama'              => $this->request->getPost('nama'),
            'bahan_jenis_id'    => $this->request->getPost('bahan_jenis_id') ?: null,
            'material_jenis_id' => $this->request->getPost('material_jenis_id') ?: null,
            'lebar'             => $this->request->getPost('lebar') ?? 0,
            'panjang'           => $this->request->getPost('panjang') ?? 0,
            'rumus'             => $this->request->getPost('rumus') ?? 0,
            'hpp'               => $this->request->getPost('hpp') ?? 0,
            'harga'             => $this->request->getPost('harga') ?? 0,
            'promo'             => $this->request->getPost('promo') ?: null,
            'promo_awal'        => $this->request->getPost('promo_awal') ?: null,
            'promo_akhir'       => $this->request->getPost('promo_akhir') ?: null,
            'unggulan'          => $this->request->getPost('unggulan') ?? 0,
            'status'            => $this->request->getPost('status') ?? 1,
        ];

    }

    public function getBahanJenis()
    {
        $id = $this->request->getPost('mesin_id');
        if (!$id || !is_numeric($id)) {
            return $this->response->setJSON([]);
        }

        return $this->response->setJSON($this->bahanJenisModel->getBahanMesin((int) $id));
    }
}
