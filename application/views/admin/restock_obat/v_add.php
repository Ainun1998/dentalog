<a href="<?= base_url('admin/restock_obat/'); ?>" class="btn btn-primary mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a>

<div class="card card-teal">
    <div class="card-header">
        <h3 class="card-title"><b>Tambah Transaksi Obat Restock</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form action="<?= base_url('admin/restock_obat/insert/'); ?>" method="POST">
            <?php foreach ($ob as $rowob) : ?>
                <input type="hidden" name="id_obat" value="<?= $rowob->id_obat; ?>">
                <input type="hidden" name="stok" value="<?= $rowob->stok; ?>">
                <div class="form-group">
                    <label>Obat</label>
                    <input type="text" class="form-control" value="<?= $rowob->penyedia . ' || ' . $rowob->nama_obat . ' - ' . $rowob->dosis . ' ' . $rowob->satuan; ?>" readonly>
                </div>
                <div class="form-group">
                    <label>Sisa Stok Tersedia Saat Ini</label>
                    <input type="text" class="form-control" value="<?= $rowob-> stok . ' ' . $rowob->jenis; ?>" readonly>
                </div>
            <?php endforeach; ?>
            <div class="form-group">
                <label>Tanggal Obat Restock</label>
                <input type="date" class="form-control" id="tgl_masuk" name="tgl_masuk">
            </div>
            <div class="form-group">
                <label>Jumlah</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah">
            </div>
            <div class="form-group">
                <label>Catatan Terkait Obat Restock</label>
                <textarea name="catatan_ro" id="catatan_ro" rows="3" class="form-control"></textarea>
            </div>
            <!-- <input type="hidden" name="pendata" value="<?= $akun['nama_pengguna']; ?>"> -->
            <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->