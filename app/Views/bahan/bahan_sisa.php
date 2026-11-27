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

                        <table id="tabelData" class="table table-bordered table-hover dataTable dtr-inline">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Roll Asal</th>
                                    <th>Lebar</th>
                                    <th>Panjang</th>
                                    <th>Luas</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th class="none">Tgl. Buat</th>
                                    <th class="none">Tgl. Ubah</th>
                                    <th class="no-export">Aksi</th>
                                </tr>
                            </thead>
                        </table>

                    </div> <!-- .card-body -->
                </div> <!-- .card -->
            </div> <!-- .col-md-12 -->
        </div> <!-- .row -->
    </div> <!-- .container-fluid -->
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

                        <!-- status -->
                        <div class="col-12 mb-4">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="0">Tersedia</option>
                                <option value="1">Dipakai</option>
                                <option value="2">Habis</option>
                            </select>
                        </div>

                        <!-- bahan_stok_id -->
                        <div class="col-12 mb-4">
                            <label for="bahan_stok_id">Roll Asal</label>
                            <select id="bahan_stok_id" name="bahan_stok_id" class="form-control">
                                <option value="">-- Pilih Roll --</option>
                                <?php foreach ($menuBahanStok as $row): ?>
                                    <option value="<?= $row->id ?>"><?= esc($row->kode) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- lebar -->
                        <div class="col-4 mb-4">
                            <label for="lebar">Lebar</label>
                            <div class="input-group">
                                <input type="text" class="form-control text-center angka" id="lebar" name="lebar" value="0">
                                <div class="input-group-append"><span class="input-group-text">m</span></div>
                            </div>
                        </div>

                        <!-- panjang -->
                        <div class="col-4 mb-4">
                            <label for="panjang">Panjang</label>
                            <div class="input-group">
                                <input type="text" class="form-control text-center angka" id="panjang" name="panjang" value="0">
                                <div class="input-group-append"><span class="input-group-text">m</span></div>
                            </div>
                        </div>

                        <!-- luas -->
                        <div class="col-4 mb-4">
                            <label for="luas">Luas</label>
                            <div class="input-group">
                                <input type="text" class="form-control text-center angka" id="luas" name="luas" value="0">
                                <div class="input-group-append"><span class="input-group-text">m²</span></div>
                            </div>
                        </div>

                        <!-- keterangan -->
                        <div class="col-12 mb-3">
                            <label for="keterangan">Keterangan</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan">
                        </div>

                    </div> <!-- .row -->
                </div> <!-- .modal-body -->

                <div class="modal-footer">
                    <button type="submit" id="btnSubmit" class="btn btn-primary mr-1 float-right">Simpan</button>
                    <button type="button" id="btnClose" class="btn btn-danger float-right" data-dismiss="modal">Batal</button>
                </div>
            </form>

        </div> <!-- .modal-content -->
    </div> <!-- .modal-dialog -->
</div> <!-- .modalDiv -->
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    const urlThis = '<?= site_url('bahan-sisa') ?>';
</script>
<?= $this->include('plugin/js_tabel_form') ?>
<script src="<?= versi('page/bahan_sisa.min.js') ?>" defer></script>
<?= $this->endSection() ?>
