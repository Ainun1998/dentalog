<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('admin/dashboard/print_bulanan/'); ?>" class="btn btn-outline-dark mb-3">
    <i class="fas fa-print"></i> Cetak Laporan Pemeriksaan
</a>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Data Pemeriksaan</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <?php
        $total_biaya = 0;
        foreach ($pem as $rowx) {
            if (date('Y-m', strtotime($rowx->tgl_periksa)) == date('Y-m')) {
                $total_biaya += $rowx->biaya_periksa;
            }
        }
        echo '<div class="btn btn-primary"><b>Total Pendapatan Hari ini : Rp' . number_format($total_biaya, 0, ',', '.') . ' </b></div>';
        ?>
        <br>
        <br>
        <table id="example" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <!-- <th>Action</th> -->
                    <th>No</th>
                    <th>Tgl Periksa</th>
                    <th>ID Pasien</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Keluhan</th>
                    <th>Diagnosa</th>
                    <th>Terapi</th>
                    <th>Biaya</th>
                    <th>Lainnya</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($pem as $row) :
                    if (date('Y-m', strtotime($row->tgl_periksa)) == date('Y-m')) { ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= $row->tgl_periksa; ?></td>
                            <td class="text-center"><?= $row->id_pasien; ?></td>
                            <td class="text-center"><?= $row->nik; ?></td>
                            <td class="text-center"><?= $row->nama; ?></td>
                            <td class="text-center"><?= $row->keluhan; ?></td>
                            <td class="text-center"><?= $row->diagnosa; ?></td>
                            <td class="text-center"><?= $row->terapi; ?></td>
                            <td class="text-center">Rp. <?= number_format($row->biaya_periksa, 0, ',', '.'); ?></td>
                            <td class="text-center"><?= $row->lainnya; ?></td>
                            <td class="text-center">
                                <?= anchor('admin/pasien/detail/' . $row->id_pasien, '<div class="btn btn-outline-info"><i class="fas fa-user"></i> Detail Pasien</div>'); ?>
                            </td>
                            <td class="text-center">
                                <?= anchor('admin/pemeriksaan/detail/' . $row->id_pemeriksaan, '<div class="btn btn-outline-dark"><i class="fas fa-info-circle"></i> Detail Pemeriksaan</div>'); ?>
                            </td>
                        </tr>
                <?php }
                endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->
<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Riwayat Pembelian Obat oleh Pasien</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <?php
        $total_biayax = 0;
        foreach ($po as $rowz) {
            if (date('Y-m', strtotime($rowz->tgl_keluar)) == date('Y-m')) {
                $total_biayax += $rowz->harga;
            }
        }
        echo '<div class="btn btn-primary"><b>Total Pendapatan dari Obat Bulan ini : Rp' . number_format($total_biayax, 0, ',', '.') . ' </b></div>';
        ?>
        <br>
        <br>
        <table id="example1-1" class="table table-bordered table-striped">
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
                foreach ($po as $row) :
                    if(date('Y-m', strtotime($row->tgl_keluar)) == date('Y-m')) {  ?>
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
                <?php }
                endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->
<!-- /.card -->