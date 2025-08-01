<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-pink elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="<?= base_url('assets/') ?>images/dentlog.png" alt="Logo" class="brand-image elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light"><b>DentaLog</b></span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('assets/images/profil/' . $akun['foto_profil']); ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <?php if ($akun['id_akun']) { ?>
                    <a href="#" class="d-block"><?= $akun['nama_pengguna']; ?></a>
                <?php } else { ?>
                    <a href="<?= base_url('auth/logout/') ?>" id="autoKlik">Submit</a>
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
                    <a href="<?= base_url('admin/dashboard'); ?>" class="nav-link 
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
                <?php if ($akun['level'] == 'Administrator') { ?>
                    <li class="nav-header">Manajemen Akun</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/akun/'); ?>" class="nav-link 
                    <?php if ($active == 'Akun') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-user-tie"></i>
                            <p>
                                Data Pengguna
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Cashflow</li>
                    <li class="nav-item">
                        <a href="<?= base_url('admin/kas_keluar/'); ?>" class="nav-link 
                    <?php if ($active == 'KK') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-money-check-alt"></i>
                            <p>
                                Kas Keluar
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/kas_masuk/'); ?>" class="nav-link 
                    <?php if ($active == 'KM') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-money-check-alt"></i>
                            <p>
                                Kas Masuk
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Data Pasien</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/pasien/'); ?>" class="nav-link 
                    <?php if ($active == 'Pasien') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Data Pokok Pasien
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/pemeriksaan/'); ?>" class="nav-link 
                    <?php if ($active == 'Pemeriksaan') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>
                                Pemeriksaan
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Data Produk</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/obat/'); ?>" class="nav-link 
                    <?php if ($active == 'Obat') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-pills"></i>
                            <p>
                                Data Obat
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/penebusan_obat/'); ?>" class="nav-link 
                    <?php if ($active == 'Penebusan Obat') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-notes-medical"></i>
                            <p>
                                Laporan Pembelian Obat
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/restock_obat/'); ?>" class="nav-link 
                    <?php if ($active == 'in') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-notes-medical"></i>
                            <p>
                                Laporan Restock Obat
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Laporan Pendapatan</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/dashboard/pendapatan_harian'); ?>" class="nav-link 
                    <?php if ($active == 'Harian') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-pills"></i>
                            <p>
                                Pendapatan Hari Ini
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/dashboard/pendapatan_bulanan'); ?>" class="nav-link 
                    <?php if ($active == 'Bulanan') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-pills"></i>
                            <p>
                                Pendapatan Bulan Ini
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('admin/dashboard/pendapatan_tahunan'); ?>" class="nav-link 
                    <?php if ($active == 'Tahunan') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-pills"></i>
                            <p>
                                Pendapatan Tahun Ini
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Session</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('auth/logout/'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>
                                Logout
                            </p>
                        </a>
                    </li>
                <?php } elseif ($akun['level'] == 'Dokter') { ?>
                    <li class="nav-header">Data Pasien</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('dokter/pasien/'); ?>" class="nav-link 
                    <?php if ($active == 'Pasien') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Data Pokok Pasien
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('dokter/pemeriksaan/'); ?>" class="nav-link 
                    <?php if ($active == 'Pemeriksaan') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>
                                Pemeriksaan
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Data Produk</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('dokter/obat/'); ?>" class="nav-link 
                    <?php if ($active == 'Obat') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-pills"></i>
                            <p>
                                Data Obat
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Session</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('auth/logout/'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>
                                Logout
                            </p>
                        </a>
                    </li>
                <?php } elseif ($akun['level'] == 'Karyawan') { ?>
                    <li class="nav-header">Data Pasien</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('karyawan/pasien/'); ?>" class="nav-link 
                    <?php if ($active == 'Pasien') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Data Pokok Pasien
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('karyawan/pemeriksaan/'); ?>" class="nav-link 
                    <?php if ($active == 'Pemeriksaan') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-user-md"></i>
                            <p>
                                Pemeriksaan
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Data Produk</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('karyawan/obat/'); ?>" class="nav-link 
                    <?php if ($active == 'Obat') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-pills"></i>
                            <p>
                                Data Obat
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="<?= base_url('karyawan/penebusan_obat/'); ?>" class="nav-link 
                    <?php if ($active == 'Penebusan Obat') {
                        echo 'active';
                    }; ?>">
                            <i class="nav-icon fas fa-notes-medical"></i>
                            <p>
                                Laporan Pembelian Obat
                            </p>
                        </a>
                    </li>
                    <li class="nav-header">Session</li>
                    <li class="nav-item ">
                        <a href="<?= base_url('auth/logout/'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>
                                Logout
                            </p>
                        </a>
                    </li>
                <?php } else { ?>
                    <li class="nav-item ">
                        <a href="<?= base_url('auth/logout/'); ?>" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>
                                Logout
                            </p>
                        </a>
                    </li>
                <?php } ?>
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