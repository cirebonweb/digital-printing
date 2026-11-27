<?= $this->extend('layout/app') ?>

<?= $this->section('css') ?>
<?= $this->include('plugin/css_tabel') ?>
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
                            <option value="0">Bahan</option>
                            <option value="1">Material</option>
                        </select>

                        <select id="filter_tipe" class="form-control form-control-sm d-inline-block w-auto mx-1"></select>

                        <table id="tabelData" class="table table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th> <!-- 0 -->
                                    <th>Kategori</th>
                                    <th>Tipe Mesin</th>
                                    <th>Kode</th>
                                    <th>Nama Jenis Bahan</th>
                                    <th>Gramasi</th> <!-- 5 -->
                                    <th>Rumus</th>
                                    <th class="min-tablet-l no-export">Aksi</th>
                                    <th class="none">Tgl. Buat</th>
                                    <th class="none">Tgl. Ubah</th> <!-- 9 -->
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

                        <!-- kategori -->
                        <div class="col-7 mb-4">
                            <label for="kategori">Kategori <span class="text-danger">*</span></label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="0">Bahan (diproses mesin)</option>
                                <option value="1">Material (pendukung)</option>
                            </select>
                        </div>

                        <!-- kode -->
                        <div class="col-5 mb-4">
                            <label for="kode">Kode <span class="text-danger">*</span></label>
                            <input type="text" class="form-control upper" id="kode" name="kode" placeholder="contoh: FLX-260" required>
                        </div>

                        <!-- nama -->
                        <div class="col-12 mb-4">
                            <label for="nama">Nama <span class="text-danger">*</span></label>
                            <input type="text" class="form-control capital" id="nama" name="nama" placeholder="contoh: Flexy 260" required>
                        </div>

                        <!-- mesin_tipe_id (K-100: satu bahan bisa dipakai beberapa mesin) -->
                        <div class="col-12 mb-4 group-mesin">
                            <label class="d-block">Tipe Mesin <span class="text-danger">*</span></label>
                            <div id="grupTipeMesin" class="border rounded px-2 py-1" style="max-height: 190px; overflow-y: auto;">
                                <?php foreach ($menuMesinTipe as $row): ?>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input mesin-tipe" id="tipe_<?= $row->id ?>" name="mesin_tipe_id[]" value="<?= $row->id ?>">
                                        <label class="custom-control-label" for="tipe_<?= $row->id ?>"><?= esc($row->nama) ?></label>
                                    </div>
                                <?php endforeach; ?>
                                <!-- <span class="text-muted small">Centang semua tipe mesin yang cocok dengan bahan ini.</span> -->
                            </div>
                        </div>

                        <!-- gsm -->
                        <div class="col-4 mb-4 group-mesin">
                            <label for="gsm">Gramasi (gsm)</label>
                            <input type="number" class="form-control text-center" id="gsm" name="gsm" value="0" min="0">
                        </div>

                        <!-- rumus -->
                        <div class="col-8 mb-4">
                            <label for="rumus">Rumus <span class="text-danger">*</span></label>
                            <select id="rumus" name="rumus" class="form-control" required>
                                <option value="0">Perkalian Luas</option>
                                <option value="1">Perkalian Qty</option>
                            </select>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" id="btnSubmit" class="btn btn-primary mr-1 float-right">Simpan</button>
                    <button type="button" id="btnClose" class="btn btn-danger float-right" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    const urlThis = '<?= site_url('bahan-jenis') ?>';
</script>
<?= $this->include('plugin/js_tabel_form') ?>
<script src="<?= versi('page/bahan_jenis.min.js') ?>" defer></script>
<?= $this->endSection() ?>