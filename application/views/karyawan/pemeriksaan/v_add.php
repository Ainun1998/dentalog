<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('karyawan/pemeriksaan/'); ?>" class="btn btn-outline-warning mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a>

<div class="card card-teal">
    <div class="card-header">
        <h3 class="card-title"><b>Tambah Data</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form action="<?= base_url('karyawan/pemeriksaan/insert/'); ?>" method="POST">
            <div class="form-group">
                <label>Pasien</label>
                <select class="form-control" name="id_pasien" id="id_pasien" required>
                    <option>~Pilih Data Pasien~</option>
                    <?php foreach ($pas as $row_pas) : ?>
                        <option value="<?= $row_pas->id_pasien; ?>">NIK : <?= $row_pas->nik . ' || ' . $row_pas->nama; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Periksa</label>
                <input type="date" class="form-control" id="tgl_periksa" name="tgl_periksa" value="<?= date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label>Keluhan</label>
                <textarea id="keluhan" name="keluhan" required></textarea>
            </div>
            <div class="form-group">
                <label>Diagnosa</label>
                <textarea id="diagnosa" name="diagnosa"></textarea>
            </div>
            <div class="form-group">
                <label>Pengobatan/Terapi</label>
                <textarea id="terapi" name="terapi"></textarea>
            </div>
            <div class="form-group">
                <label>Catatan Lainnya</label>
                <textarea id="lainnya" name="lainnya"></textarea>
            </div>
            <input type="hidden" id="pendata" name="pendata" value="<?= $akun['nama_pengguna']; ?>">
            <button type="submit" class="btn btn-outline-success"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->