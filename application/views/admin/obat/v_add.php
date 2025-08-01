<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('admin/obat/'); ?>" class="btn btn-outline-warning mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a>

<div class="card card-teal">
    <div class="card-header">
        <h3 class="card-title"><b>Tambah Data</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form action="<?= base_url('admin/obat/insert/'); ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nama Obat</label>
                <input type="text" class="form-control" id="nama_obat" name="nama_obat" required>
            </div>
            <div class="form-group">
                <label>Jenis</label>
                <select class="form-control" name="jenis" id="jenis">
                    <option value="Tablet">Tablet</option>
                    <option value="Puyer">Puyer</option>
                    <option value="Sirup">Sirup</option>
                    <option value="Tetes">Tetes</option>
                    <option value="Kapsul">Kapsul</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Dosis</label>
                <input type="number" class="form-control" id="dosis" name="dosis" required>
            </div>
            <div class="form-group">
                <label>Satuan</label>
                <select class="form-control" name="satuan" id="satuan">
                    <option value="mg">mg</option>
                    <option value="ml">ml</option>
                </select>
            </div>
            <div class="form-group">
                <label>Penyedia</label>
                <input type="text" class="form-control" id="penyedia" name="penyedia">
            </div>
            <div class="form-group">
                <label>Efek Samping</label>
                <textarea id="efek_samping" name="efek_samping"></textarea>
            </div>
            <div class="form-group">
                <label>Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" required>
            </div>
            <div class="form-group">
                <label>Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" required>
            </div>
            <div class="form-group">
                <label>Aturan Pakai</label>
                <textarea id="aturan_pakai" name="aturan_pakai"></textarea>
            </div>
            <div class="form-group">
                <label>Keterangan</label>
                <textarea class="form-control" id="keterangan" name="keterangan"></textarea>
            </div>
            <div class="form-group">
                <label>Foto Obat</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="foto_obat" name="foto_obat" required>
                    <label class="custom-file-label">Pilih Gambar</label>
                </div>
                <script>
                    $(document).ready(function() {
                        $("#foto_obat").change(function() {
                            fileobj = document.getElementById('foto_obat').files[0];
                            var fname = fileobj.name;
                            var ext = fname.split(".").pop().toLowerCase();
                            if (ext == "jpg" || ext == "png" || ext == "jpeg") {
                                $("#info_thumbnail").html(fname);
                            } else {
                                alert("Hanya menerima file/gambar dalam bentuk format PNG, JPG, JPEG. Unggah kembali!!!");
                                $("#foto_obat").val("");
                                $("#info_thumbnail").html("Tidak ada file yang terpilih");
                                return false;
                            }
                        });
                        $("#btn_submit").click(function() {
                            var foto_obat = $('#foto_obat').val();
                            if (foto_obat == "") {
                                alert('Unggah gambar dengan benar terlebih dahulu!');
                                return false;
                            }
                        });
                    });
                </script>
            </div>
            <button type="submit" class="btn btn-outline-success"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->