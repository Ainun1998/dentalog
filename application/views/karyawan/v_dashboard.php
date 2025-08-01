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
                            <a href="<?= base_url('karyawan/dashboard/print/'); ?>" class="dropdown-item" style="color: black;">Cetak</a>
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
                        foreach ($pem as $row):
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
                                        <?= anchor('karyawan/pasien/detail/' . $row->id_pasien, '<div class="btn btn-outline-info"><i class="fas fa-info-circle"></i> Detail Pasien</div>'); ?>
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