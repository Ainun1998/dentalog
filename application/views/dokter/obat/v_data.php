<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('dokter/obat/printx/'); ?>" class="btn btn-outline-dark mb-3">
    <i class="fas fa-print"></i> Cetak Laporan Data Obat
</a>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Data Obat</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <!-- <th>Action</th> -->
                    <th>No</th>
                    <th>Status</th>
                    <th>Nama_obat</th>
                    <th>Jenis</th>
                    <th>Dosis</th>
                    <th>Penyedia</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Efek Samping</th>
                    <th>Aturan Pakai</th>
                    <th>Keterangan</th>
                    <th>Action</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($ob as $row) : ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center">
                            <?php
                            if ($row->stok <= 10) {
                                echo '<button type="button" class="btn btn-danger"><i class="fas fa-times"></i> Stok Tipis</button>';
                            } else {
                                echo '<button type="button" class="btn btn-success"><i class="fas fa-check"></i> Stok Aman</button>';
                            }
                            ?>
                        </td>
                        <td class="text-center"><?= $row->nama_obat; ?></td>
                        <td class="text-center"><?= $row->jenis; ?></td>
                        <td class="text-center"><?= $row->dosis . ' ' . $row->satuan; ?></td>
                        <td class="text-center"><?= $row->penyedia; ?></td>
                        <td class="text-center">Rp. <?= number_format($row->harga, 0, ',', '.'); ?></td>
                        <td class="text-center"><?= $row->stok; ?></td>
                        <td class="text-justify"><?= $row->efek_samping; ?></td>
                        <td class="text-justify"><?= $row->aturan_pakai; ?></td>
                        <td class="text-justify"><?= $row->keterangan; ?></td>
                        <td class="text-center">
                            <a href="<?= base_url('assets/images/foto_obat/' . $row->foto_obat) ?>" class="btn btn-outline-success" target="_blank">
                                <i class="fas fa-images"></i> Lihat Gambar
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->