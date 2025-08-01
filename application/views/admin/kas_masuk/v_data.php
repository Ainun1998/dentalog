<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('admin/kas_masuk/add/'); ?>" class="btn btn-outline-success mb-3">
    <i class="fas fa-plus-circle"></i> Tambah Data
</a>
&nbsp;
<a href="<?= base_url('admin/kas_masuk/printx/'); ?>" class="btn btn-outline-dark mb-3">
    <i class="fas fa-print"></i> Cetak Laporan Kas Masuk
</a>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Data Kas Masuk</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <!-- <th>Action</th> -->
                    <th>No</th>
                    <th>Sumber</th>
                    <th>Nominal</th>
                    <th>Tgl Masuk</th>
                    <th>Jam Masuk</th>
                    <th>Catatan</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($km as $row) : ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center"><?= $row->masuk_dari; ?></td>
                        <td class="text-center">Rp. <?= number_format($row->nominal_masuk, 0, ',', '.'); ?></td>
                        <td class="text-center"><?= $row->tgl_masuk; ?></td>
                        <td class="text-justify"><?= $row->jam_masuk; ?></td>
                        <td><?= $row->catatan_masuk; ?></td>
                        <td class="text-center">
                            <?= anchor('admin/kas_masuk/edit/' . $row->id_km, '<div class="btn btn-outline-primary"><i class="fas fa-tools"></i> Edit</div>'); ?>
                        </td>
                        <td class="text-center">
                            <a onclick="return confirm('Yakin ingin menghapus data ini?')" href="<?= base_url('admin/kas_masuk/delete/' . $row->id_km) ?>" class="btn btn-outline-danger btn-circle"><i class="fa fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->