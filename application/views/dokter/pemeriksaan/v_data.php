<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('dokter/pemeriksaan/add/'); ?>" class="btn btn-outline-success mb-3">
    <i class="fas fa-plus-circle"></i> Tambah Data
</a>
&nbsp;
<a href="<?= base_url('dokter/pemeriksaan/print/'); ?>" class="btn btn-outline-dark mb-3">
    <i class="fas fa-print"></i> Cetak Laporan Pemeriksaan
</a>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Data Pemeriksaan</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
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
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($pem as $row) : ?>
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
                            <?= anchor('dokter/pasien/detail/' . $row->id_pasien, '<div class="btn btn-outline-info"><i class="fas fa-user"></i> Detail Pasien</div>'); ?>
                        </td>
                        <td class="text-center">
                            <?= anchor('dokter/pemeriksaan/detail/' . $row->id_pemeriksaan, '<div class="btn btn-outline-dark"><i class="fas fa-info-circle"></i> Detail Pemeriksaan</div>'); ?>
                        </td>
                        <td class="text-center">
                            <?= anchor('dokter/pemeriksaan/edit/' . $row->id_pemeriksaan, '<div class="btn btn-outline-primary"><i class="fas fa-tools"></i> Edit</div>'); ?>
                        </td>
                        <td class="text-center">
                            <a onclick="return confirm('Yakin ingin menghapus data ini?')" href="<?= base_url('dokter/pemeriksaan/delete/' . $row->id_pemeriksaan) ?>" class="btn btn-outline-danger btn-circle"><i class="fa fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->