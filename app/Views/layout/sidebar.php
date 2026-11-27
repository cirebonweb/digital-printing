<!-- Transaksi -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon bi bi-calculator"></i>
        <p>Transaksi<i class="right bi bi-chevron-right"></i></p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="<?= url_to('nota') ?>" class="nav-link<?= (current_url() == base_url('nota')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Nota</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('laporan') ?>" class="nav-link<?= (current_url() == base_url('laporan')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Laporan</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('log-pembayaran') ?>" class="nav-link<?= (current_url() == base_url('log-pembayaran')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Log Pembayaran</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('log-laporan') ?>" class="nav-link<?= (current_url() == base_url('log-laporan')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Log Laporan</p>
            </a>
        </li>

    </ul>
</li>

<!-- Produksi -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon bi bi-rocket-takeoff"></i>
        <p>Produksi<i class="right bi bi-chevron-right"></i></p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="<?= url_to('cetak') ?>" class="nav-link<?= (current_url() == base_url('cetak')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Data Cetak</p>
            </a>
        </li>

    </ul>
</li>

<!-- Menu Bahan Baku -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon bi bi-box-seam"></i>
        <p>Bahan Baku<i class="right bi bi-chevron-right"></i></p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="<?= url_to('bahan-jenis') ?>" class="nav-link<?= (current_url() == base_url('bahan-jenis')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Jenis Bahan</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('bahan') ?>" class="nav-link<?= (current_url() == base_url('bahan')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Bahan & Material</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('bahan-order') ?>" class="nav-link<?= (current_url() == base_url('bahan-order')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Order Bahan</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('bahan-stok') ?>" class="nav-link<?= (current_url() == base_url('bahan-stok')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Stok Bahan</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('material-stok') ?>" class="nav-link<?= (current_url() == base_url('material-stok')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Stok Material</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('bahan-sisa') ?>" class="nav-link<?= (current_url() == base_url('bahan-sisa')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Sisa Bahan</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('bahan-limbah') ?>" class="nav-link<?= (current_url() == base_url('bahan-limbah')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Limbah Bahan</p>
            </a>
        </li>

    </ul>
</li>

<!-- Menu Master Data -->
<li class="nav-item">
    <a href="#" class="nav-link">
        <i class="nav-icon bi bi-layers"></i>
        <p>Master Data<i class="right bi bi-chevron-right"></i></p>
    </a>

    <ul class="nav nav-treeview">

        <li class="nav-item">
            <a href="<?= url_to('konsumen') ?>" class="nav-link<?= (current_url() == base_url('konsumen')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Data Konsumen</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('supplier') ?>" class="nav-link<?= (current_url() == base_url('supplier')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Data Supplier</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('mitra') ?>" class="nav-link<?= (current_url() == base_url('mitra')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Data Mitra</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('mesin') ?>" class="nav-link<?= (current_url() == base_url('mesin')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Data Mesin</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('produk') ?>" class="nav-link<?= (current_url() == base_url('produk')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Data Produk</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('harga-tipe') ?>" class="nav-link<?= (current_url() == base_url('harga-tipe')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Harga Tipe</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('harga-khusus') ?>" class="nav-link<?= (current_url() == base_url('harga-khusus')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Harga Khusus</p>
            </a>
        </li>

        <li class="nav-item">
            <a href="<?= url_to('finishing') ?>" class="nav-link<?= (current_url() == base_url('finishing')) ? ' active' : '' ?>">
                <i class="nav-icon bi bi-arrow-return-right"></i>
                <p>Finishing</p>
            </a>
        </li>

    </ul>
</li>