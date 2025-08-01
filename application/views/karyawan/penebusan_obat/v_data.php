<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('admin/penebusan_obat/printx/'); ?>" class="btn btn-outline-dark mb-3">
    <i class="fas fa-print"></i> Cetak Laporan
</a>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Riwayat Pembelian Obat oleh Pasien</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <!-- <th>Action</th> -->
                    <th>No</th>
                    <th>Tgl Beli</th>
                    <th>Pasien</th>
                    <th>Tgl Periksa</th>
                    <th>ID Pemeriksaan</th>
                    <th>Nama Obat</th>
                    <th>Jenis</th>
                    <th>Dosis</th>
                    <th>Harga</th>
                    <th>Jumlah Dibeli</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($po as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center"><?= $row->tgl_keluar; ?></td>
                        <td class="text-center"><?= $row->nama; ?></td>
                        <td class="text-center"><?= $row->tgl_periksa; ?></td>
                        <td class="text-center"><?= $row->id_pemeriksaan; ?></td>
                        <td class="text-center"><?= $row->nama_obat; ?></td>
                        <td class="text-center"><?= $row->jenis; ?></td>
                        <td class="text-center"><?= $row->dosis . ' ' . $row->satuan; ?></td>
                        <td class="text-center">Rp. <?= number_format($row->harga, 0, ',', '.'); ?></td>
                        <td class="text-center"><?= $row->jumlah_keluar; ?> Pcs/Botol</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->