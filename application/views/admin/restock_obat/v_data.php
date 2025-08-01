<?= $this->session->flashdata('message'); ?>
<div class="row">
    <div class="col-lg-6">
        <a href="<?= base_url('admin/restock_obat/select'); ?>" class="btn btn-success mb-3">
            <i class="fas fa-plus-circle"></i> Tambah Transaksi Barang Masuk
        </a>
    </div>
    <div class="col-lg-6 text-right">
        <button class="btn btn-dark mb-3" data-toggle="modal" data-target="#modal-default">
            <i class="fas fa-download"></i> Unduh/Cetak Laporan
        </button>
    </div>
</div>

<div class="card card-pink">
    <div class="card-header">
        <h3 class="card-title">Data Transaksi Obat Restock</h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Penyedia</th>
                    <th>Obat</th>
                    <th>Tanggal Masuk</th>
                    <th>Jumlah Masuk</th>
                    <th>Catatan</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($ro as $row) :
                    if ($row->status_ro == 'Konfirmasi') {
                ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= $row->penyedia; ?></td>
                            <td class="text-center"><?= $row->nama_obat . ' - ' . $row-> dosis . ' ' . $row->satuan; ?></td>
                            <td class="text-center"><?= $row->tgl_masuk; ?></td>
                            <td class="text-center"><?= $row->jumlah . ' ' . $row->jenis; ?></td>
                            <td class="text-center"><?= $row->catatan_ro; ?></td>
                            <td class="text-center">
                                <form action="<?= base_url('admin/restock_obat/reject/'); ?>" method="POST">
                                    <input type="hidden" name="id_ro" value="<?= $row->id_ro; ?>">
                                    <input type="hidden" name="id_obat" value="<?= $row->id_obat; ?>">
                                    <input type="hidden" name="jumlah" value="<?= $row->jumlah; ?>">
                                    <input type="hidden" name="stok" value="<?= $row->stok; ?>">
                                    <button type="suroit" onclick="return confirm('Yakin ingin menghapus data ini?')" class="btn btn-danger btn-circle"><i class="fa fa-trash"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                <?php }
                endforeach; ?>
            </tbody>
            <tfoot class="text-center">
                <tr>
                    <th>No</th>
                    <th>Kategori</th>
                    <th>Barang</th>
                    <th>Tanggal Masuk</th>
                    <th>Jumlah Masuk</th>
                    <th>Catatan</th>
                    <th>Action</th>
                </tr>
            </tfoot>
        </table>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->



<!-- Modal unduh file -->
<div class="modal fade" id="modal-default">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Laporan</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Pilih laporan berdasarkan tanggal masuk : <br>
                <form action="<?= base_url('admin/restock_obat/file/'); ?>" method="POST">
                    <div class="form-group">
                        <label>Tanggal Awal</label>
                        <input type="date" class="form-control" id="tgl_awal" name="tgl_awal">
                    </div>
                    <div class="form-group">
                        <label>Tanggal Akhir</label>
                        <input type="date" class="form-control" id="tgl_akhir" name="tgl_akhir">
                    </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="suroit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
                <button type="button" class="btn btn-success" data-dismiss="modal"><i class="fas fa-times-circle"></i> Tutup</button>
                </form>

            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->