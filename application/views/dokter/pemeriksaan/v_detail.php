<?php $no = 1;
foreach ($pem as $row) : ?>
    <div class="row">
        <div class="col-md-4">
            <a href="<?= base_url('dokter/pemeriksaan/'); ?>" class="btn btn-outline-warning mb-3">
                <i class="fas fa-arrow-circle-left"></i> Kembali
            </a>
            <a href="<?= base_url('dokter/pemeriksaan/printx/' . $row->id_pemeriksaan); ?>" class="btn btn-outline-primary mb-3">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
        <div class="col-md-4" align="center">
            <?= anchor('dokter/pemeriksaan/edit/' . $row->id_pemeriksaan, '<div class="btn btn-outline-primary"><i class="fas fa-tools"></i> Edit Data Pemeriksaan</div>'); ?>
        </div>
        <div class="col-md-4" align="right">
            <a onclick="return confirm('Yakin ingin menghapus data ini?')" href="<?= base_url('dokter/pemeriksaan/delete/' . $row->id_pemeriksaan) ?>" class="btn btn-outline-danger btn-circle"><i class="fa fa-trash"></i> Hapus Data Pemeriksaan</a>
        </div>
    </div>

    <div class="card card-teal">
        <div class="card-header">
            <h3 class="card-title"><b>Detail Data Pemeriksaan</b></h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">

            <br>
            <table class="table table-bordered table-striped">
                <thead class="text-center">
                    <tr>
                        <th>Data</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>ID Pasien</td>
                        <td class="text-justify"><?= $row->id_pasien; ?></td>
                    </tr>
                    <tr>
                        <td>No Register</td>
                        <td class="text-justify"><?= $row->no_register; ?></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td class="text-justify"><?= $row->nama; ?></td>
                    </tr>
                    <tr>
                        <td>Tgl Periksa</td>
                        <td class="text-justify"><?= $row->tgl_periksa; ?></td>
                    </tr>
                    <tr>
                        <td>Keluhan</td>
                        <td class="text-justify"><?= $row->keluhan; ?></td>
                    </tr>
                    <tr>
                        <td>Diagnosa</td>
                        <td class="text-justify"><?= $row->diagnosa; ?></td>
                    </tr>
                    <tr>
                        <td>Terapi</td>
                        <td class="text-justify"><?= $row->terapi; ?></td>
                    </tr>
                    <tr>
                        <td>Biaya</td>
                        <td class="text-justify">Rp. <?= number_format($row->biaya_periksa, 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
            <br>
            <br>
            <table id="example" class="table table-bordered table-striped">
                <thead class="text-center">
                    <tr>
                        <!-- <th>Action</th> -->
                        <th>No</th>
                        <th>Obat</th>
                        <th>Dosis</th>
                        <th>Harga</th>
                        <th>Jumlah Dibeli</th>
                        <th>Efek Samping</th>
                        <th>Aturan Pakai</th>
                        <th>Keterangan</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1;
                    foreach ($po as $row_po) :
                        if ($row->id_pemeriksaan == $row_po->id_pemeriksaan) { ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center"><?= $row_po->nama_obat; ?></td>
                                <td class="text-center"><?= $row_po->dosis . '' . $row_po->satuan; ?></td>
                                <td class="text-center">Rp. <?= number_format($row_po->harga, 0, ',', '.'); ?></td>
                                <td class="text-center"><?= $row_po->jumlah_keluar; ?> Pcs/Botol</td>
                                <td class="text-center"><?= $row_po->efek_samping; ?></td>
                                <td class="text-center"><?= $row_po->aturan_pakai; ?></td>
                                <td class="text-center"><?= $row_po->keterangan; ?></td>
                                <td class="text-center">
                                    <form action="<?= base_url('dokter/pemeriksaan/deletex/'); ?>" method="POST">
                                        <input type="hidden" name="id_pemeriksaan" value="<?= $row->id_pemeriksaan; ?>">
                                        <input type="hidden" name="id_po" value="<?= $row_po->id_po; ?>">
                                        <button type="submit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-outline-danger btn-circle"><i class="fa fa-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                    <?php }
                    endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- /.card-body -->
    </div>
<?php endforeach; ?>
<!-- /.card -->