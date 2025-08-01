<a href="<?= base_url('admin/restock_obat/'); ?>" class="btn btn-primary mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a> 

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title">Data Obat</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Jenis</th>
                    <th>Obat</th>
                    <th>Action</th>
                    <th>Penyedia</th>
                    <th>Stok</th>
                    <th>Keterangan</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($ob as $row) :
                ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center"><?= $row->jenis; ?></td>
                        <td class="text-center"><?= $row->nama_obat.' - '. $row->dosis; ?></td>
                        <td class="text-center">
                            <?= anchor('admin/restock_obat/add/' . $row->id_obat, '<div class="btn btn-info"><i class="fas fa-plus-circle"></i> Pilih</div>'); ?>
                        </td>
                        <td class="text-center"><?= $row->penyedia; ?></td>
                        <td class="text-center"><?= $row->stok; ?></td>
                        <td class="text-center"><?= $row->keterangan; ?></td>
                        <td>
                            <div style="width: 100px; height: auto; display: block; margin-left: auto; margin-right: auto;">
                                <img src="<?= base_url('assets/images/foto_obat/' . $row->foto_obat); ?>" class="img-thumbnail" alt="Foto barang">
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="text-center">
                <tr>
                    <th>No</th>
                    <th>Jenis</th>
                    <th>Obat</th>
                    <th>Action</th>
                    <th>Penyedia</th>
                    <th>Stok</th>
                    <th>Keterangan</th>
                    <th>Foto</th>
                </tr>
            </tfoot>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->

