<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('admin/kas_keluar/'); ?>" class="btn btn-outline-warning mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a>

<div class="card card-teal">
    <div class="card-header">
        <h3 class="card-title"><b>Edit Data</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form action="<?= base_url('admin/kas_keluar/update/'); ?>" method="POST" enctype="multipart/form-data">
            <?php foreach ($kk as $row) : ?>
                <input type="hidden" id="id_kk" name="id_kk" value="<?= $row->id_kk; ?>" readonly>
                <div class="form-group">
                    <label>Keluar Untuk (Penggunaan)</label>
                    <input type="text" class="form-control" id="keluar_untuk" name="keluar_untuk" value="<?= $row->keluar_untuk; ?>" required>
                </div>
                <div class="form-group">
                    <label>Nominal Masuk</label>
                    <input type="number" class="form-control" id="nominal_keluar" name="nominal_keluar" value="<?= $row->nominal_keluar; ?>" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Masuk</label>
                    <input type="date" class="form-control" id="tgl_keluar" name="tgl_keluar" value="<?= $row->tgl_keluar; ?>" required>
                </div>
                <div class="form-group">
                    <label>Jam Masuk</label>
                    <input type="time" class="form-control" id="jam_keluar" name="jam_keluar" value="<?= $row->jam_keluar; ?>" required>
                </div>
                <div class="form-group">
                    <label>Catatan</label>
                    <textarea class="form-control" id="catatan_keluar" name="catatan_keluar"><?= $row->catatan_keluar; ?></textarea>
                </div>
                <button type="submit" class="btn btn-outline-success"><i class="fas fa-save"></i> Simpan</button>
            <?php endforeach; ?>
        </form>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->