<?php

namespace App\Controllers\Transaksi;

use App\Controllers\BaseController;
use App\Models\KonsumenModel;
use App\Models\NotaIsiModel;
use App\Models\NotaModel;

class NotaDetail extends BaseController
{
    private NotaIsiModel $notaIsiModel;
    private KonsumenModel $konsumenModel;

    public function __construct()
    {
        $this->notaIsiModel = new NotaIsiModel();
        $this->konsumenModel = new KonsumenModel();
    }

    public function index(int $id)
    {
        $nota = (new NotaModel())->find($id);

        return view('transaksi/nota_isi', [
            'pageTitle'     => 'Detail Nota',
            'navTitle'      => 'Detail Nota',
            'navigasi'      => '<a href="/data">Data</a> &nbsp; / &nbsp; <a href="/nota">Nota</a> &nbsp;',
            'id'            => $id,
            'statusDraft'   => (int) $this->notaIsiModel->where('nota_id', $id)->where('status_cetak', 0)->countAllResults(),
            'statusNota'    => (int) ($nota?->status_nota ?? 0),
            'menuKonsumen'  => $this->konsumenModel->getDropdown(),
        ]);
    }
}
