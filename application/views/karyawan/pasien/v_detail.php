<?php $no = 1;
foreach ($pas as $row) : ?>
    <div class="row">
        <div class="col-md-4">
            <a href="<?= base_url('karyawan/pasien/'); ?>" class="btn btn-outline-warning mb-3">
                <i class="fas fa-arrow-circle-left"></i> Kembali
            </a>
            <a href="<?= base_url('karyawan/pasien/print/' . $row->nik); ?>" class="btn btn-outline-primary mb-3">
                <i class="fas fa-print"></i> Print
            </a>
        </div>
        <div class="col-md-4" align="center">
            <?= anchor('karyawan/pasien/edit/' . $row->id_pasien, '<div class="btn btn-outline-primary"><i class="fas fa-tools"></i> Edit Data Pasien</div>'); ?>
        </div>
        <div class="col-md-4" align="right">
            <a onclick="return confirm('Yakin ingin menghapus data ini?')" href="<?= base_url('karyawan/pasien/delete/' . $row->id_pasien) ?>" class="btn btn-outline-danger btn-circle"><i class="fa fa-trash"></i> Hapus Data Pasien</a>
        </div>
    </div>

    <div class="card card-teal">
        <div class="card-header">
            <h3 class="card-title"><b>Detail Data Pasien</b></h3>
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
                        <td>NIK</td>
                        <td class="text-justify"><?= $row->nik; ?></td>
                    </tr>
                    <tr>
                        <td>Nama</td>
                        <td class="text-justify"><?= $row->nama; ?></td>
                    </tr>
                    <tr>
                        <td>Tempat & Tanggal Lahir</td>
                        <td class="text-justify"><?= $row->tempat_lahir . ', ' . $row->tgl_lahir; ?></td>
                    </tr>
                    <tr>
                        <td>Foto</td>
                        <td class="text-justify"><a href="<?= base_url('assets/images/foto/' . $row->foto); ?>" class="btn btn-info" target="_blank"><i class="fas fa-id-card"></i> Lihat Foto</a></td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td class="text-justify"><?= $row->alamat; ?></td>
                    </tr>
                    <tr>
                        <td>Kontak </td>
                        <td class="text-justify">
                            <?php
                            echo $hp = $row->kontak;
                            $wa = ltrim($hp, '0');
                            ?>
                            &nbsp;&nbsp;
                            <a href="https://wa.me/62<?= $wa; ?>" class="btn btn-outline-success" target="_blank">
                                <i class="fab fa-whatsapp"></i> Hubungi WhatsApp
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <td>Catatan </td>
                        <td class="text-justify"><?= $row->catatan; ?></td>
                    </tr>
                </tbody>
            </table>
            <br>
            <br>
            <!-- <a href="<?= base_url('karyawan/pasien/printy/' . $row->id_pasien); ?>" class="btn btn-outline-primary mb-3">
                <i class="fas fa-print"></i> Print
            </a> -->
            <table id="example" class="table table-bordered table-striped">
                <thead class="text-center">
                    <tr>
                        <!-- <th>Action</th> -->
                        <th>No</th>
                        <th>Tgl Periksa</th>
                        <th>Keluhan</th>
                        <th>Diagnosa</th>
                        <th>Terapi</th>
                        <th>Lainnya</th>
                        <th>Action</th>
                        <th>Action</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no = 1;
                    foreach ($pem as $row_pem) :
                        if ($row->id_pasien == $row_pem->id_pasien) { ?>
                            <tr>
                                <td class="text-center"><?= $no++; ?></td>
                                <td class="text-center"><?= $row_pem->tgl_periksa; ?></td>
                                <td class="text-center"><?= $row_pem->keluhan; ?></td>
                                <td class="text-center"><?= $row_pem->diagnosa; ?></td>
                                <td class="text-center"><?= $row_pem->terapi; ?></td>
                                <td class="text-center"><?= $row_pem->lainnya; ?></td>
                                <td class="text-center">
                                    <?= anchor('karyawan/pemeriksaan/detail/' . $row_pem->id_pemeriksaan, '<div class="btn btn-outline-dark"><i class="fas fa-info-circle"></i> Detail Pemeriksaan</div>'); ?>
                                </td>
                                <td class="text-center">
                                    <?= anchor('karyawan/pemeriksaan/edit/' . $row_pem->id_pemeriksaan, '<div class="btn btn-outline-primary"><i class="fas fa-tools"></i> Edit</div>'); ?>
                                </td>
                                <td class="text-center">
                                    <a onclick="return confirm('Yakin ingin menghapus data ini?')" href="<?= base_url('karyawan/pemeriksaan/delete/' . $row_pem->id_pemeriksaan) ?>" class="btn btn-outline-danger btn-circle"><i class="fa fa-trash"></i> Hapus</a>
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