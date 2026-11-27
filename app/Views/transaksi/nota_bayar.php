<?= $this->extend('layout/app') ?>

<?= $this->section('css') ?>
<?= $this->include('plugin/css_tabel') ?>
<link rel="stylesheet" href="<?= versi('plugin/jquery/jquery-ui.min.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('konten') ?>
<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title text-white">Riwayat Pembayaran</h3>
                    </div>

                    <div class="card-body">
                        <table id="tabelBayar" class="table table-bordered table-hover dataTable dtr-inline">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>No. Nota</th>
                                    <th>Tgl. Bayar</th>
                                    <th>Metode</th>
                                    <th>Diterima</th>
                                    <th>Jumlah</th>
                                    <th>Kembalian</th>
                                    <th class="none">User</th>
                                    <th class="none">Dibuat</th>
                                    <th class="none">Diubah</th>
                                    <th class="none no-export">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                    </div>

                    <div class="card-footer">
                        <span class="text-muted">Pembayaran ditambahkan dari halaman detail nota (menu Data Nota &rarr; tombol detail).</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div id="modalBayar" class="modal fade" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary d-flex justify-content-center">
                <h5 class="modal-title"></h5>
            </div>

            <form id="formBayar" class="px-2" data-cek="true">
                <div class="modal-body">
                    <input type="hidden" id="bayar_id" name="id">
                    <input type="hidden" id="bayar_nota_id" name="nota_id" value="0">
                    <div class="row">

                        <div class="col-6 mb-4">
                            <label for="tgl_bayar">Tanggal Bayar <span class="text-danger">*</span></label>
                            <input type="text" class="form-control text-center" id="tgl_bayar" name="tgl_bayar" required readonly>
                        </div>

                        <div class="col-6 mb-4">
                            <label for="metode_bayar">Metode Bayar <span class="text-danger">*</span></label>
                            <select id="metode_bayar" name="metode_bayar" class="form-control" required>
                                <option value="0">Tunai</option>
                                <option value="1">Transfer</option>
                                <option value="2">QRIS</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <div class="form-group row mb-4">
                                <label for="nota_total" class="col-sm-4 col-form-label">Total Nota</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                        <input type="text" class="form-control text-right rupiah" id="nota_total" value="0" maxlength="14" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label for="uang_terima" class="col-sm-4 col-form-label">Uang Terima <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                        <input type="text" class="form-control text-right rupiah" id="uang_terima" name="uang_terima" value="0" maxlength="14" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label for="uang_bayar" class="col-sm-4 col-form-label">Uang Bayar</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                        <input type="text" class="form-control text-right rupiah" id="uang_bayar" name="uang_bayar" value="0" maxlength="14" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label for="nota_sisa" class="col-sm-4 col-form-label">Sisa Nota</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                        <input type="text" class="form-control text-right rupiah" id="nota_sisa" value="0" maxlength="14" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label for="uang_kembali" class="col-sm-4 col-form-label">Uang Kembali</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                                        <input type="text" class="form-control text-right rupiah" id="uang_kembali" name="uang_kembali" value="0" maxlength="14" readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-4">
                                <label class="col-sm-4 col-form-label">Bukti Transfer</label>
                                <div class="col-sm-8">
                                    <!-- Area Dropzone -->
                                    <div id="dropzone_area" class="border rounded p-3 text-center bg-light position-relative" style="border: 2px dashed #989ca0 !important; cursor: pointer;">
                                        <i class="bi bi-cloud-arrow-up text-muted mb-0" style="font-size: 30px;"></i>
                                        <p class="mb-0 small text-muted">Tarik & Lepas file di sini, atau <span class="text-primary font-weight-bold">Klik untuk Pilih File</span></p>
                                        <span id="file_name_preview" class="d-block mt-2 font-weight-bold text-success"></span>

                                        <!-- Hidden Input File -->
                                        <input type="file" name="bukti_transfer" id="bukti_transfer" class="d-none" accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <div class="alert alert-dark mb-0">Uang Bayar dibatasi Total Nota; Uang Kembali = kelebihan Uang Terima di atas Total Nota.</div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSubmitBayar" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<script>
    const urlBayar = '<?= site_url('nota/bayar') ?>';
    const bayarUrl = '<?= site_url('nota/bayar') ?>';
    const notaId = 0;
    const notaStatus = 0;
</script>
<?= $this->include('plugin/js_tabel_form') ?>
<script src="<?= versi('plugin/jquery/jquery-ui.min.js') ?>" defer></script>
<script src="<?= versi('page/nota_bayar.min.js') ?>" defer></script>
<?= $this->endSection() ?>