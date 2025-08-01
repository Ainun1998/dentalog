<?= $this->session->flashdata('message'); ?>
<a href="<?= base_url('karyawan/pasien/'); ?>" class="btn btn-outline-warning mb-3">
    <i class="fas fa-arrow-circle-left"></i> Kembali
</a>

<div class="card card-teal">
    <div class="card-header">
        <h3 class="card-title"><b>Tambah Data</b></h3>
    </div>
    <!-- /.card-header -->
    <div class="card-body">
        <form action="<?= base_url('karyawan/pasien/insert/'); ?>" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>No Register</label>
                <input type="number" class="form-control" id="no_register" name="no_register" required>
            </div>
            <div class="form-group">
                <label>NIK</label>
                <input type="number" class="form-control" id="nik" name="nik" required>
            </div>
            <div class="form-group">
                <label>Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" required>
            </div>
            <div class="form-group">
                <label>Alamat Tempat Tinggal</label>
                <input type="text" class="form-control" id="alamat" name="alamat" required>
            </div>
            <div class="form-group">
                <label>Kontak/Nomor Telepon/Whats App</label>
                <input type="number" class="form-control" id="kontak" name="kontak" required>
            </div>
            <div class="form-group">
                <label>Foto</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="foto" name="foto" required>
                    <label class="custom-file-label">Pilih Gambar</label>
                </div>
                <script>
                    $(document).ready(function() {
                        $("#foto").change(function() {
                            fileobj = document.getElementById('foto').files[0];
                            var fname = fileobj.name;
                            var ext = fname.split(".").pop().toLowerCase();
                            if (ext == "jpg" || ext == "png" || ext == "jpeg") {
                                $("#info_thumbnail").html(fname);
                            } else {
                                alert("Hanya menerima file/gambar dalam bentuk format PNG, JPG, JPEG. Unggah kembali!!!");
                                $("#foto").val("");
                                $("#info_thumbnail").html("Tidak ada file yang terpilih");
                                return false;
                            }
                        });
                        $("#btn_submit").click(function() {
                            var foto = $('#foto').val();
                            if (foto == "") {
                                alert('Unggah gambar dengan benar terlebih dahulu!');
                                return false;
                            }
                        });
                    });
                </script>
            </div>
            <div class="form-group">
                <label>Catatan</label>
                <textarea id="summernote" name="catatan"></textarea>
            </div>
            <button type="submit" class="btn btn-outline-success"><i class="fas fa-save"></i> Simpan</button>
        </form>
    </div>
    <!-- /.card-body -->
</div>
<!-- /.card -->