<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('dokter/pemeriksaan/'); ?>" class="btn btn-outline-warning mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a>

<?php foreach ($pem as $row) : ?>
    <div class="card card-teal">
        <div class="card-header">
            <h3 class="card-title"><b>Edit Data</b></h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
            <button type="button" class="btn btn-outline-danger mb-3" data-toggle="modal" data-target="#exampleModal">
                <i class="fas fa-pills"></i> Tambahkan Obat
            </button>
            <form action="<?= base_url('dokter/pemeriksaan/update/'); ?>" method="POST">
                <input type="hidden" name="id_pemeriksaan" value="<?= $row->id_pemeriksaan; ?>">
                <div class="form-group">
                    <label>Pasien</label>
                    <select class="form-control" name="id_pasien" id="id_pasien" required>
                        <option value="<?= $row->id_pasien; ?>">~ NIK : <?= $row->nik . ' || ' . $row->nama; ?> ~</option>
                        <?php foreach ($pas as $row_pas) : ?>
                            <option value="<?= $row_pas->id_pasien; ?>">NIK : <?= $row_pas->nik . ' || ' . $row_pas->nama; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Tanggal Periksa</label>
                    <input type="date" class="form-control" id="tgl_periksa" name="tgl_periksa" value="<?= $row->tgl_periksa; ?>">
                </div>
                <div class="form-group">
                    <label>Biaya Periksa</label>
                    <input type="number" class="form-control" id="biaya_periksa" name="biaya_periksa" value="<?= $row->biaya_periksa; ?>">
                </div>
                <div class="form-group">
                    <label>Keluhan</label>
                    <textarea id="keluhan" name="keluhan" required><?= $row->keluhan; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Diagnosa</label>
                    <textarea id="diagnosa" name="diagnosa"><?= $row->diagnosa; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Pengobatan/Terapi</label>
                    <textarea id="terapi" name="terapi"><?= $row->terapi; ?></textarea>
                </div>
                <div class="form-group">
                    <label>Catatan Lainnya</label>
                    <textarea id="lainnya" name="lainnya"><?= $row->lainnya; ?></textarea>
                </div>

                <input type="hidden" id="pendata" name="pendata" value="<?= $akun['nama_pengguna']; ?>">
                <button type="submit" class="btn btn-outline-success"><i class="fas fa-save"></i> Simpan</button>
            </form>
            <br>
            <div class="progress mb-12">
                <div class="progress-bar bg-maroon" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100" style="width: 100%">
                    <span class="sr-only">40% Complete (success)</span>
                </div>
            </div>
            <br>
            <h5>Daftar Obat Pasien</h5>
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
    <!-- /.card -->
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Tambahkan Obat</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="<?= base_url('dokter/pemeriksaan/insertx/'); ?>" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_pemeriksaan" value="<?= $row->id_pemeriksaan; ?>">
                        <div class="form-group">
                            <label>Obat</label>
                            <select class="form-control" name="id_obat" id="id_obat" required>
                                <?php foreach ($ob as $row_ob) : ?>
                                    <option value="<?= $row_ob->id_obat; ?>"><?= $row_ob->nama_obat . ' || ' . $row_ob->dosis . ' ' . $row_ob->satuan; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Penebusan</label>
                            <input type="date" class="form-control" id="tgl_keluar" name="tgl_keluar" value="<?= date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label>Jumlah Dibeli</label>
                            <input type="number" class="form-control" id="jumlah_keluar" name="jumlah_keluar">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Tambahkan</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>