<?php

namespace App\Controllers\Bahan;

use App\Controllers\BaseController;
use App\Controllers\Traits\CrudTrait;
use App\Models\BahanJenisMesinTipeModel;
use App\Models\BahanJenisModel;
use App\Models\MesinTipeModel;
use CodeIgniter\Database\BaseBuilder;

class BahanJenis extends BaseController
{
    use CrudTrait {
        simpan as private simpanCrud;
    }

    protected BahanJenisModel $model;
    protected MesinTipeModel $mesinTipeModel;
    protected BahanJenisMesinTipeModel $pivot;

    protected $searchable = ['a.kode', 'a.nama', 'b.nama'];
    // TabelLibrari memetakan order[0][column] ke entri array ini, jadi indeks
    // harus mengikuti urutan <th> pada view. Kolom Aksi (7) memang tanpa urutan.
    protected $orderable  = [
        0 => 'a.id',
        1 => 'a.kategori',
        2 => 'tipe_mesin',
        3 => 'a.kode',
        4 => 'a.nama',
        5 => 'a.gsm',
        6 => 'a.rumus',
        8 => 'a.created_at',
        9 => 'a.updated_at',
    ];

    public function __construct()
    {
        $this->model = new BahanJenisModel();
        $this->mesinTipeModel = new MesinTipeModel();
        $this->pivot = new BahanJenisMesinTipeModel();
    }

    public function index(): string
    {
        return view('bahan/bahan_jenis', [
            'pageTitle'     => 'Jenis Bahan',
            'navigasi'      => '<a href="/bahan">Bahan</a> &nbsp;',
            'menuMesinTipe' => $this->mesinTipeModel->getDropdown()
        ]);
    }

    protected function filterTabel(BaseBuilder $builder): BaseBuilder
    {
        $builder = $this->model->tabel();

        $filterKategori = $this->request->getPost('filter_kategori');
        if ($filterKategori !== null && $filterKategori !== '') {
            $builder->where('a.kategori', $filterKategori);
        }

        // K-100: kompatibilitas lewat pivot, bukan kolom tunggal.
        $filterTipe = $this->request->getPost('filter_tipe');
        if (ctype_digit((string) $filterTipe)) {
            $builder->whereIn('a.id', static function (BaseBuilder $sub) use ($filterTipe) {
                return $sub->select('bahan_jenis_id')
                    ->from('bahan_jenis_mesin_tipe')
                    ->where('mesin_tipe_id', (int) $filterTipe);
            });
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
            (int) $row->kategori ? 'Material' : 'Bahan',
            $row->tipe_mesin ?: '-',
            $row->kode,
            $row->nama,
            (int) $row->gsm > 0 ? $row->gsm . ' gsm' : '-',
            (int) $row->rumus ? 'Perkalian Qty' : 'Perkalian Luas',
            $aksi,
            $row->created_at,
            $row->updated_at
        ];
    }

    /**
     * Simpan jenis bahan + sinkronisasi pasangan tipe mesin.
     * Validasi pilihan tipe dijalankan lebih dulu (K-100): bahan produksi wajib
     * punya minimal satu tipe mesin, material tidak boleh punya sama sekali.
     */
    public function simpan()
    {
        if ($res = $this->ajax()) {
            return $res;
        }

        $kategori = (int) ($this->request->getPost('kategori') ?? 0);

        if ($kategori === 0 && $this->tipeTerpilih() === []) {
            return $this->json(false, 'Pilih minimal satu tipe mesin untuk bahan produksi.');
        }

        if ($kategori === 1 && $this->tipeTerpilih() !== []) {
            return $this->json(false, 'Material tidak boleh terikat pada tipe mesin.');
        }

        return $this->simpanCrud();
    }

    protected function dataSimpan(): array
    {
        $kategori = (int) ($this->request->getPost('kategori') ?? 0);

        return [
            'id'       => $this->request->getPost('id'),
            'kategori' => $kategori,
            'kode'     => $this->request->getPost('kode'),
            'nama'     => $this->request->getPost('nama'),
            'gsm'      => $this->request->getPost('gsm') ?: 0,
            'rumus'    => $this->request->getPost('rumus') ?: 0,
        ];
    }

    /**
     * Dipanggil CrudTrait::simpan() setelah data induk berhasil disimpan,
     * jadi id baru sudah tersedia lewat getInsertID().
     */
    protected function dataSimpanResponse(bool $isInsert, array $data): ?array
    {
        $id = $isInsert ? (int) $this->model->getInsertID() : (int) ($data['id'] ?? 0);

        if ($id > 0) {
            $this->pivot->sinkron($id, (int) ($data['kategori'] ?? 0) === 1 ? [] : $this->tipeTerpilih());
        }

        return null;
    }

    /**
     * Daftar id tipe mesin yang dicentang pada form (checkbox mesin_tipe_id[]).
     */
    protected function tipeTerpilih(): array
    {
        return array_values(array_filter(
            array_map('intval', (array) $this->request->getPost('mesin_tipe_id')),
            static fn (int $id) => $id > 0
        ));
    }
}
