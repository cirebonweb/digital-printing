<?= $this->extend('layout/app') ?>

<?= $this->section('css') ?>
<?= $this->include('plugin/css_tabel') ?>
<link rel="stylesheet" href="<?= versi('plugin/select2/css/select2.min.css') ?>">
<link rel="stylesheet" href="<?= versi('plugin/jquery/jquery-ui.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('konten') ?>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">

                        <select id="filter_kategori" class="form-control form-control-sm d-inline-block w-auto mx-1">
                            <option value=""># Kategori</option>
                            <option value="0">Cetak</option>
                            <option value="1">Jasa</option>
                        </select>

                        <table id="tabelData" class="table table-striped table-bordered table-hover dataTable dtr-inline">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th class="min-tablet">Kategori</th>
                                    <th class="min-tablet">Bahan</th>
                                    <th>Nama Produk</th>
                                    <th class="min-tablet">HPP</th>
                                    <th>Harga</th>
                                    <th class="min-tablet">Promo</th>
                                    <th class="none">Tgl. Awal Promo</th>
                                    <th class="none">Tgl. Akhir Promo</th>
                                    <th class="none">Rumus</th>
                                    <th class="none">Tgl. Buat</th>
                                    <th class="none">Tgl. Ubah</th>
                                    <th class="min-tablet no-export">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="modalDiv" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary d-flex justify-content-center">
                <h5 class="modal-title"></h5>
            </div>

            <form id="formData" class="px-2" data-cek="true">
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">
                    <div class="row">

                        <div class="col-6 mb-4">
                            <label for="kategori">Kategori Produk <span class="text-danger">*</span></label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="0">Cetak</option>
                                <option value="1">Jasa</option>
                            </select>
                        </div>

                        <div class="col-6 mb-4">
                            <label for="mesin_tipe_id">Tipe Mesin</label>
                            <select id="mesin_tipe_id" name="mesin_tipe_id" class="form-control" style="width:100%;"></select>
                        </div>

                        <div class="col-12 mb-4">
                            <label for="nama">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control capital" id="nama" name="nama" minlength="3" maxlength="100" required>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="bahan_jenis_id">Bahan Cetak</label>
                            <select id="bahan_jenis_id" name="bahan_jenis_id" class="form-control select2" style="width:100%;" disabled>
                                <option value="">-- Pilih --</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="material_jenis_id">Material (Paket)</label>
                            <select id="material_jenis_id" name="material_jenis_id" class="form-control select2" style="width:100%;"></select>
                        </div>

                        <!-- <div class="col-6 col-md-3 mb-4">
                            <label for="satuan">Satuan Default</label>
                            <input type="text" class="form-control" id="satuan" name="satuan" placeholder="pcs, m2, box, rim">
                        </div> -->

                        <div class="col-12 mb-4">
                            <label for="rumus">Metode Hitung (Rumus) <span class="text-danger">*</span></label>
                            <select id="rumus" name="rumus" class="form-control">
                                <option value="0">Perkalian Luas (Lebar x Panjang x Qty x Harga)</option>
                                <option value="1">Perkalian Qty (Qty x Harga)</option>
                            </select>
                        </div>

                        <div class="col-6 col-md-3 mb-4">
                            <label for="lebar">Lebar (m)</label>
                            <input type="number" class="form-control text-center" id="lebar" name="lebar" value="1" min="0" maxlength="6" required>
                            <!-- <div class="input-group">
                                <input type="text" class="form-control text-center angka" id="lebar" name="lebar" value="1" minlength="1" maxlength="6" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">m</span>
                                </div>
                            </div> -->
                        </div>

                        <div class="col-6 col-md-3 mb-4">
                            <label for="panjang">Panjang (m)</label>
                            <input type="number" class="form-control text-center" id="panjang" name="panjang" value="1" min="0" maxlength="6" required>
                            <!-- <div class="input-group">
                                <input type="text" class="form-control text-center angka" id="panjang" name="panjang" value="1" minlength="1" maxlength="6" required>
                                <div class="input-group-append">
                                    <span class="input-group-text">m</span>
                                </div>
                            </div> -->
                        </div>

                        <div class="col-6 mb-4">
                            <label for="hpp">HPP Produk</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                <input type="text" class="form-control text-right rupiah" id="hpp" name="hpp" value="0" minlength="1" maxlength="14">
                            </div>
                        </div>

                        <div class="col-6 mb-4">
                            <label for="harga">Harga Produk <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                <input type="text" class="form-control text-right rupiah" id="harga" name="harga" value="0" minlength="3" maxlength="14" required>
                            </div>
                        </div>

                        <!-- <div class="col-6 col-md-4 mb-4">
                            <label for="harga_min">Harga Minimal</label>
                            <div class="input-group">
                                <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                <input type="text" class="form-control text-right rupiah" id="harga_min" name="harga_min" value="0" minlength="1" maxlength="14">
                            </div>
                        </div> -->

                        <div class="col-6 mb-4">
                            <label for="promo">Harga Promo</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text" id="promoCek"><input type="checkbox"></span>
                                </div>
                                <input type="text" class="form-control text-right rupiah" id="promo" name="promo" value="" minlength="3" maxlength="14">
                            </div>
                        </div>

                        <div class="col-6 mb-4">
                            <label for="promo_awal">Tgl. Awal Promo</label>
                            <input type="text" class="form-control text-center tanggal" id="promo_awal" name="promo_awal" autocomplete="off">
                        </div>

                        <div class="col-6 mb-4">
                            <label for="promo_akhir">Tgl. Akhir Promo</label>
                            <input type="text" class="form-control text-center tanggal" id="promo_akhir" name="promo_akhir" autocomplete="off">
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    const urlThis = '<?= site_url('produk') ?>';
</script>
<?= $this->include('plugin/js_tabel_form') ?>
<script src="<?= versi('plugin/select2/js/select2.min.js') ?>" defer></script>
<script src="<?= versi('plugin/jquery/jquery-ui.min.js') ?>" defer></script>
<script src="<?= versi('page/produk.min.js') ?>" defer></script>
<?= $this->endSection() ?>