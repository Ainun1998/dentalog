<?= $this->session->flashdata('message'); ?>
<p class="login-box-msg">Masukkan NIK anda jika ingin melihat data riwayat anda...</p>

<form action="<?= base_url('auth/search_processed/'); ?>" method="POST">
    <div class="input-group mb-3">
        <input type="text" class="form-control" placeholder="NIK" name="nik" id="nik">
        <div class="input-group-append">
            <div class="input-group-text">
                <span class="fas fa-user-tie"></span>
            </div>
        </div>
    </div>
    <?= form_error('sobat_id', '<small class="text-danger pl-3">', '</small>'); ?>
    <div class="text-center">
        <div class="row">
            <div class="col-sm-12">
                <button type="submit" class="btn btn-outline-primary btn-block"><i class="fas fa-search"></i> Cari</button>
            </div>
        </div>
        <br>
        <a href="https://wa.me/6285349309042?text=Nama%20%3A%0ANIK%20%3A%0ATTL%20%3A%0AAlamat%20%3A%0AKeluhan%20%3A" class="btn btn-outline-success btn-block" target="_blank">
            <i class="fab fa-whatsapp"></i> Daftar di WhatsApp
        </a>

    </div>
</form>

<p class="mt-2 mb-1">
    <a href="<?= base_url('auth/') ?>">Login Karyawan...</a>
</p>