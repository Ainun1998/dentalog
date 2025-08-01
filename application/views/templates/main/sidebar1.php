<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-danger elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="<?= base_url('assets/') ?>images/logo.svg" alt="Logo" class="brand-image elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><b>SIHOMI</b></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('assets/images/foto/' . $akun['foto']); ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <?php if ($akun['id_mitra']) { ?>
                    <a href="#" class="d-block"><?= $akun['nama_mitra']; ?></a>
                <?php } else { ?>
                    <a href="<?= base_url('auth/logoutx/') ?>" id="autoKlik">Submit</a>
                    <script>
                        var button = document.getElementById("autoKlik");
                        setInterval(function() {
                            button.click();
                        }, 1000);
                    </script>
                <?php } ?>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
                with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="<?= base_url('mitra/dashboard'); ?>" class="nav-link 
                        <?php if ($active == 'Dashboard') {
                            echo 'active';
                        }; ?>">
                        <i class="nav-icon fas fa-desktop"></i>
                        <p>
                            Dashboard
                            <!-- <span class="right badge badge-danger">New</span> -->
                        </p>
                    </a>
                </li>
                <li class="nav-header">Manajemen Data</li>
                <li class="nav-item ">
                    <a href="<?= base_url('mitra/mitra/'); ?>" class="nav-link 
                    <?php if ($active == 'Mitra') {
                        echo 'active';
                    }; ?>">
                        <i class="nav-icon fas fa-user"></i>
                        <p>
                            Profil Saya
                        </p>
                    </a>
                </li>
                <li class="nav-item ">
                    <a href="<?= base_url('mitra/kegiatan'); ?>" class="nav-link 
                    <?php if ($active == 'Kegiatan') {
                        echo 'active';
                    }; ?>">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                            Daftar Kegiatan
                        </p>
                    </a>
                </li>
                <li class="nav-header">Kegiatan</li>
                <li class="nav-item ">
                    <a href="<?= base_url('mitra/kegiatan_aktif'); ?>" class="nav-link 
                    <?php if ($active == 'Kegiatan Aktif') {
                        echo 'active';
                    }; ?>">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                            Kegiatan Aktif
                        </p>
                    </a>
                </li>
                <li class="nav-header">Klasifikiasi</li>
                <li class="nav-item ">
                    <a href="<?= base_url('mitra/kegiatan_aktif/upper'); ?>" class="nav-link 
                    <?php if ($active == 'Kegiatan Aktif Upper') {
                        echo 'active';
                    }; ?>">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                            Mitra Honor > Rp 2 juta
                        </p>
                    </a>
                </li>
                <li class="nav-item ">
                    <a href="<?= base_url('mitra/kegiatan_aktif/under'); ?>" class="nav-link 
                    <?php if ($active == 'Kegiatan Aktif Under') {
                        echo 'active';
                    }; ?>">
                        <i class="nav-icon fas fa-list"></i>
                        <p>
                            Mitra Honor < Rp 2 juta </p>
                    </a>
                </li>
                <li class="nav-header">Session</li>
                <li class="nav-item ">
                    <a href="<?= base_url('auth/logoutx/'); ?>" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>
                            Logout
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">