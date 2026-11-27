<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('dropdown/(:segment)', 'Dropdown::getList/$1');

/**
 * Routes untuk Transaksi & Laporan
 */
$routes->group('', ['namespace' => 'App\Controllers\Transaksi'], function ($routes) {

    // URL: /nota
    $routes->group('nota', function ($routes) {
        $routes->get('', 'Nota::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Nota::tabel');
        $routes->post('getid', 'Nota::getId');
        $routes->post('simpan', 'Nota::simpan');
        $routes->post('hapus', 'Nota::hapus');

        // URL halaman detail: /nota/detail/{id}
        $routes->get('detail/(:num)', 'NotaDetail::index/$1');

        // Endpoint CRUD nota_isi
        $routes->match(['GET', 'POST'], 'isi/tabel', 'NotaIsi::tabel');
        $routes->post('isi/getid', 'NotaIsi::getId');
        $routes->post('isi/loadproduk', 'NotaIsi::loadProduk');
        $routes->post('isi/simpan', 'NotaIsi::simpan');
        $routes->post('isi/hapus', 'NotaIsi::hapus');
        $routes->post('isi/produksi', 'NotaIsi::produksi');

        // Halaman daftar dan endpoint CRUD nota_bayar
        $routes->get('bayar', 'NotaBayar::index');
        $routes->match(['GET', 'POST'], 'bayar/tabel', 'NotaBayar::tabel');
        $routes->post('bayar/getid', 'NotaBayar::getId');
        $routes->post('bayar/simpan', 'NotaBayar::simpan');
        $routes->post('bayar/hapus', 'NotaBayar::hapus');
    });

    // URL: /laporan
    $routes->group('laporan', function ($routes) {
        $routes->get('', 'Laporan::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Laporan::tabel');
        $routes->post('getid', 'Laporan::getId');
        $routes->post('simpan', 'Laporan::simpan');
        $routes->post('hapus', 'Laporan::hapus');
    });

    // URL: /log-pembayaran
    $routes->group('log-pembayaran', function ($routes) {
        $routes->get('', 'LogPembayaran::index');
        $routes->match(['GET', 'POST'], 'tabel', 'LogPembayaran::tabel');
        $routes->post('getid', 'LogPembayaran::getId');
        $routes->post('simpan', 'LogPembayaran::simpan');
        $routes->post('hapus', 'LogPembayaran::hapus');
    });

    // URL: /log-laporan
    $routes->group('log-laporan', function ($routes) {
        $routes->get('', 'LogLaporan::index');
        $routes->match(['GET', 'POST'], 'tabel', 'LogLaporan::tabel');
        $routes->post('getid', 'LogLaporan::getId');
        $routes->post('simpan', 'LogLaporan::simpan');
        $routes->post('hapus', 'LogLaporan::hapus');
    });
});

/**
 * Routes untuk Produksi
 */
$routes->group('', ['namespace' => 'App\Controllers\Produksi'], function ($routes) {

    // URL: /cetak
    $routes->group('cetak', function ($routes) {
        $routes->get('', 'Cetak::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Cetak::tabel');
        $routes->post('getid', 'BahanJenis::getId');
        $routes->post('simpan', 'BahanJenis::simpan');
        $routes->post('hapus', 'BahanJenis::hapus');
    });
});


/**
 * Routes untuk Bahan Baku
 */
$routes->group('', ['namespace' => 'App\Controllers\Bahan'], function ($routes) {

    // URL: /bahan-jenis
    $routes->group('bahan-jenis', function ($routes) {
        $routes->get('', 'BahanJenis::index');
        $routes->match(['GET', 'POST'], 'tabel', 'BahanJenis::tabel');
        $routes->post('getid', 'BahanJenis::getId');
        $routes->post('simpan', 'BahanJenis::simpan');
        $routes->post('hapus', 'BahanJenis::hapus');
    });

    // URL: /bahan
    $routes->group('bahan', function ($routes) {
        $routes->get('', 'Bahan::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Bahan::tabel');
        $routes->post('getid', 'Bahan::getId');
        $routes->post('getbahanjenis', 'Bahan::getBahanJenis');
        $routes->post('simpan', 'Bahan::simpan');
        $routes->post('hapus', 'Bahan::hapus');
    });

    // URL: /bahan-order
    $routes->group('bahan-order', function ($routes) {
        $routes->get('', 'BahanOrder::index');
        $routes->match(['GET', 'POST'], 'tabel', 'BahanOrder::tabel');
        $routes->post('getid', 'BahanOrder::getId');
        $routes->post('simpan', 'BahanOrder::simpan');
        $routes->post('tambahstok', 'BahanOrder::tambahStok');
        $routes->post('gettotal', 'BahanOrder::getTotal');

        // URL: /bahan-order/isi
        $routes->get('isi', 'BahanOrderIsi::index');
        $routes->match(['GET', 'POST'], 'isi/tabel', 'BahanOrderIsi::tabel');
        $routes->post('isi/getid', 'BahanOrderIsi::getId');
        $routes->post('isi/getbahan', 'BahanOrderIsi::getBahan');
        $routes->post('isi/simpan', 'BahanOrderIsi::simpan');
        $routes->post('isi/hapus', 'BahanOrderIsi::hapus');
    });

    // URL: /bahan-stok
    $routes->group('bahan-stok', function ($routes) {
        $routes->get('', 'BahanStok::index');
        $routes->match(['GET', 'POST'], 'tabel', 'BahanStok::tabel');
        $routes->post('getid', 'BahanStok::getId');
        $routes->post('simpan', 'BahanStok::simpan');
        $routes->post('hapus', 'BahanStok::hapus');
    });

    // URL: /material-stok
    $routes->group('material-stok', function ($routes) {
        $routes->get('', 'MaterialStok::index');
        $routes->match(['GET', 'POST'], 'tabel', 'MaterialStok::tabel');
        $routes->post('getid', 'MaterialStok::getId');
        $routes->post('simpan', 'MaterialStok::simpan');
        $routes->post('hapus', 'MaterialStok::hapus');
    });

    // URL: /bahan-sisa
    $routes->group('bahan-sisa', function ($routes) {
        $routes->get('', 'BahanSisa::index');
        $routes->match(['GET', 'POST'], 'tabel', 'BahanSisa::tabel');
        $routes->post('getid', 'BahanSisa::getId');
        $routes->post('simpan', 'BahanSisa::simpan');
        $routes->post('hapus', 'BahanSisa::hapus');
    });

    // URL: /bahan-limbah
    $routes->group('bahan-limbah', function ($routes) {
        $routes->get('', 'BahanLimbah::index');
        $routes->match(['GET', 'POST'], 'tabel', 'BahanLimbah::tabel');
        $routes->post('getid', 'BahanLimbah::getId');
        $routes->post('simpan', 'BahanLimbah::simpan');
        $routes->post('hapus', 'BahanLimbah::hapus');
    });
});


/**
 * Routes untuk Master Data
 */
$routes->group('', ['namespace' => 'App\Controllers\Master'], function ($routes) {

    // URL: /konsumen
    $routes->group('konsumen', function ($routes) {
        $routes->get('', 'Konsumen::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Konsumen::tabel');
        $routes->post('getid', 'Konsumen::getId');
        $routes->post('simpan', 'Konsumen::simpan');
        $routes->post('hapus', 'Konsumen::hapus');
    });

    // URL: /supplier
    $routes->group('supplier', function ($routes) {
        $routes->get('', 'Supplier::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Supplier::tabel');
        $routes->post('getid', 'Supplier::getId');
        $routes->post('simpan', 'Supplier::simpan');
        $routes->post('hapus', 'Supplier::hapus');
    });

    // URL: /mitra
    $routes->group('mitra', function ($routes) {
        $routes->get('', 'Mitra::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Mitra::tabel');
        $routes->post('getid', 'Mitra::getId');
        $routes->post('simpan', 'Mitra::simpan');
        $routes->post('hapus', 'Mitra::hapus');
    });

    // URL: /mesin
    $routes->group('mesin', function ($routes) {
        $routes->get('', 'Mesin::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Mesin::tabel');
        $routes->post('getid', 'Mesin::getId');
        $routes->post('simpan', 'Mesin::simpan');
        $routes->post('hapus', 'Mesin::hapus');
    });

    // URL: /produk
    $routes->group('produk', function ($routes) {
        $routes->get('', 'Produk::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Produk::tabel');
        $routes->post('getid', 'Produk::getId');
        $routes->post('getbahanjenis', 'Produk::getBahanJenis');
        $routes->post('simpan', 'Produk::simpan');
        $routes->post('hapus', 'Produk::hapus');
    });

    // URL: /konsumen-tipe
    $routes->group('konsumen-tipe', function ($routes) {
        $routes->get('', 'KonsumenTipe::index');
        $routes->match(['GET', 'POST'], 'tabel', 'KonsumenTipe::tabel');
        $routes->post('getid', 'KonsumenTipe::getId');
        $routes->post('simpan', 'KonsumenTipe::simpan');
        $routes->post('hapus', 'KonsumenTipe::hapus');
    });

    // URL: /mesin-tipe
    $routes->group('mesin-tipe', function ($routes) {
        $routes->get('', 'MesinTipe::index');
        $routes->match(['GET', 'POST'], 'tabel', 'MesinTipe::tabel');
        $routes->post('getid', 'MesinTipe::getId');
        $routes->post('simpan', 'MesinTipe::simpan');
        $routes->post('hapus', 'MesinTipe::hapus');
    });

    // URL: /harga-tipe
    $routes->group('harga-tipe', function ($routes) {
        $routes->get('', 'HargaTipe::index');
        $routes->match(['GET', 'POST'], 'tabel', 'HargaTipe::tabel');
        $routes->post('getid', 'HargaTipe::getId');
        $routes->post('simpan', 'HargaTipe::simpan');
        $routes->post('hapus', 'HargaTipe::hapus');
    });

    // URL: /harga-khusus
    $routes->group('harga-khusus', function ($routes) {
        $routes->get('', 'HargaKhusus::index');
        $routes->match(['GET', 'POST'], 'tabel', 'HargaKhusus::tabel');
        $routes->post('getid', 'HargaKhusus::getId');
        $routes->post('simpan', 'HargaKhusus::simpan');
        $routes->post('hapus', 'HargaKhusus::hapus');
    });

    // URL: /finishing
    $routes->group('finishing', function ($routes) {
        $routes->get('', 'Finishing::index');
        $routes->match(['GET', 'POST'], 'tabel', 'Finishing::tabel');
        $routes->post('getid', 'Finishing::getId');
        $routes->post('simpan', 'Finishing::simpan');
        $routes->post('hapus', 'Finishing::hapus');
    });
});



service('auth')->routes($routes);
