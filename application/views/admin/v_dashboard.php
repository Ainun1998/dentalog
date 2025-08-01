<div class="row">
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
            <span class="info-box-icon bg-indigo elevation-1"><i class="fas fa-calendar"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Hari ini</span>
                <span class="info-box-number">
                    <?= date('Y-m-d'); ?>
                </span>
            </div>

        </div>

    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-users"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pengguna</span>
                <span class="info-box-number">
                    <?= $this->M_akun->count(); ?> Orang
                </span>
            </div>

        </div>

    </div>


    <div class="clearfix hidden-md-up"></div>
    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-maroon elevation-1"><i class="fas fa-user"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pasien Tercatat</span>
                <span class="info-box-number">
                    <?= $this->M_pasien->count(); ?> Orang
                </span>
            </div>

        </div>

    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-user-md"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Total Laporan Penanganan</span>
                <span class="info-box-number">
                    <?= $this->M_pemeriksaan->count(); ?> Penanganan
                </span>
            </div>

        </div>

    </div>

</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-pink">
            <div class="card-header">
                <h5 class="card-title">Penanganan Terdata Hari ini</h5>
                <div class="card-tools">
                    <!-- <button type="button" class="btn btn-tool" data-card-widget="collapse">
                        <i class="fas fa-minus"></i>
                    </button> -->
                    <div class="btn-group">
                        <button type="button" class="btn btn-tool dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-print"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right" role="menu">
                            <!-- <a href="#" class="dropdown-item">Action</a> -->
                            <a href="<?= base_url('admin/dashboard/print/'); ?>" class="dropdown-item" style="color: black;">Cetak</a>
                            <!-- <a href="#" class="dropdown-item">Something else here</a>
                            <a class="dropdown-divider"></a>
                            <a href="#" class="dropdown-item">Separated link</a> -->
                        </div>
                    </div>
                    <button type="button" class="btn btn-tool" data-card-widget="remove">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <table id="example" class="table table-bordered table-striped">
                    <thead class="text-center">
                        <tr>
                            <!-- <th>Action</th> -->
                            <th>No</th>
                            <th>Tgl Periksa</th>
                            <th>No Register</th>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Keluhan</th>
                            <th>Diagnosa</th>
                            <th>Terapi</th>
                            <th>Lainnya</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1;
                        foreach ($pem as $row) :
                            if ($row->tgl_periksa == date('Y-m-d')) { ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td class="text-center"><?= $row->tgl_periksa; ?></td>
                                    <td class="text-center"><?= $row->no_register; ?></td>
                                    <td class="text-center"><?= $row->nik; ?></td>
                                    <td class="text-center"><?= $row->nama; ?></td>
                                    <td class="text-center"><?= $row->keluhan; ?></td>
                                    <td class="text-center"><?= $row->diagnosa; ?></td>
                                    <td class="text-center"><?= $row->terapi; ?></td>
                                    <td class="text-center"><?= $row->lainnya; ?></td>
                                    <td class="text-center">
                                        <?= anchor('admin/pasien/detail/' . $row->id_pasien, '<div class="btn btn-outline-info"><i class="fas fa-info-circle"></i> Detail Pasien</div>'); ?>
                                    </td>
                                </tr>
                        <?php }
                        endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Data Kas Keluar Bulan Ini</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <?php
        $total_keluar = 0;
        foreach ($kk as $row1) {
            if (date('Y-m', strtotime($row1->tgl_keluar)) == date('Y-m')) {
                $total_keluar += $row1->nominal_keluar;
            }
        }
        echo '<div class="btn btn-primary"><b>Total Pengeluaran Bulan Ini : Rp' . number_format($total_keluar, 0, ',', '.') . ' </b></div>';
        ?>
        <br>
        <table id="example1-1" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <!-- <th>Action</th> -->
                    <th>No</th>
                    <th>Penggunaan</th>
                    <th>Nominal</th>
                    <th>Tgl Keluar</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($kk as $rowx) :
                    if (date('Y-m', strtotime($rowx->tgl_keluar)) == date('Y-m')) { ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= $rowx->keluar_untuk; ?></td>
                            <td class="text-center">Rp. <?= number_format($rowx->nominal_keluar, 0, ',', '.'); ?></td>
                            <td class="text-center"><?= $rowx->tgl_keluar; ?></td>
                            <td><?= $rowx->catatan_keluar; ?></td>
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
        <h3 class="card-title"><b>Data Kas Masuk Bulan Ini</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <?php
        $total_masuk = 0;
        foreach ($km as $row2) {
            if (date('Y-m', strtotime($row2->tgl_masuk)) == date('Y-m')) {
                $total_masuk += $row2->nominal_masuk;
            }
        }
        echo '<div class="btn btn-primary"><b>Total Pemasukan Bulan Ini : Rp' . number_format($total_masuk, 0, ',', '.') . ' </b></div>';
        ?>
        <br>
        <table id="example1-2" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <!-- <th>Action</th> -->
                    <th>No</th>
                    <th>Sumber</th>
                    <th>Nominal</th>
                    <th>Tgl Masuk</th>
                    <th>Catatan</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($km as $rowy) :
                    if (date('Y-m', strtotime($rowy->tgl_masuk)) == date('Y-m')) { ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= $rowy->masuk_dari; ?></td>
                            <td class="text-center">Rp. <?= number_format($rowy->nominal_masuk, 0, ',', '.'); ?></td>
                            <td class="text-center"><?= $rowy->tgl_masuk; ?></td>
                            <td><?= $rowy->catatan_masuk; ?></td>
                        </tr>
                <?php }
                endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->