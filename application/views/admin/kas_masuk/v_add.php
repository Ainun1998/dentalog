<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('admin/kas_masuk/'); ?>" class="btn btn-outline-warning mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a>

<div class="card card-teal">
    <div class="card-header">
        <h3 class="card-title"><b>Tambah Data</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form action="<?= base_url('admin/kas_masuk/insert/'); ?>" method="POST">
            <div class="form-group">
                <label>Masuk Dari (Sumber)</label>
                <input type="text" class="form-control" id="masuk_dari" name="masuk_dari" required>
            </div>
            <div class="form-group">
                <label>Tanggal Masuk</label>
                <input type="date" class="form-control" id="tgl_masuk" name="tgl_masuk" value="<?= date('Y-m-d'); ?>" required>
            </div>
            <div class="form-group">
                <label>Jam Masuk</label>
                <input type="time" class="form-control" id="jam_masuk" name="jam_masuk" value="<?= date('H:i:s'); ?>" required>
            </div>
            <div class="form-group">
                <label>Nominal Masuk</label>
                <input type="number" class="form-control" id="nominal_masuk" name="nominal_masuk" required>
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea class="form-control" id="catatan_masuk" name="catatan_masuk"></textarea>
            </div>
            <button type="submit" class="btn btn-outline-success"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->