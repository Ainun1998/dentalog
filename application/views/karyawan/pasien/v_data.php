<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('karyawan/pasien/add/'); ?>" class="btn btn-outline-success mb-3">
    <i class="fas fa-plus-circle"></i> Tambah Data
</a>
&nbsp;
<a href="<?= base_url('karyawan/pasien/printx/'); ?>" class="btn btn-outline-dark mb-3">
    <i class="fas fa-print"></i> Cetak Laporan Data Pasien
</a>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title"><b>Data Pasien</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <!-- <th>Action</th> -->
                    <th>No</th>
                    <th>No Register</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>TTL</th>
                    <th>Alamat</th>
                    <th>Kontak</th>
                    <th>Action</th>
                    <th>Action</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($pas as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center"><?= $row->no_register; ?></td>
                        <td class="text-center"><?= $row->nik; ?></td>
                        <td class="text-center"><?= $row->nama; ?></td>
                        <td class="text-center"><?= $row->tempat_lahir . ',' . $row->tgl_lahir; ?></td>
                        <td class="text-center"><?= $row->alamat; ?></td>
                        <td class="text-center">
                            <?php
                            $wa = ltrim($row->kontak, '0');
                            ?>
                            <a href="https://wa.me/62<?= $wa; ?>" class="btn btn-outline-success" target="_blank">
                                <i class="fab fa-whatsapp"></i> Hubungi WhatsApp
                            </a>
                        </td>
                        <td class="text-center">
                            <?= anchor('karyawan/pasien/detail/' . $row->id_pasien, '<div class="btn btn-outline-info"><i class="fas fa-info-circle"></i> Detail</div>'); ?>
                        </td>
                        <td class="text-center">
                            <?= anchor('karyawan/pasien/edit/' . $row->id_pasien, '<div class="btn btn-outline-primary"><i class="fas fa-tools"></i> Edit</div>'); ?>
                        </td>
                        <td class="text-center">
                            <a onclick="return confirm('Yakin ingin menghapus data ini?')"
                                href="<?= base_url('karyawan/pasien/delete/' . $row->id_pasien) ?>"
                                class="btn btn-outline-danger btn-circle"><i class="fa fa-trash"></i> Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->