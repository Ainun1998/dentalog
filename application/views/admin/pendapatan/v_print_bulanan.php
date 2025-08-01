<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laporan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .header {
            border-bottom: 2px solid;
            padding: 20px;
            /* margin-top: -150; */
        }

        .logo {
            width: 55px;
            margin-top: -50px;
        }

        .logo1 {
            width: 50px;
            margin-top: -50px;
            float: right;
        }

        .header-title {
            margin-top: -120px;
            text-align: center;
            margin-bottom: -15px;
        }

        .jalan {
            text-align: center;
            font-size: 12px;
            margin-bottom: auto;
        }

        .laporan {
            margin-top: 10px;
            text-align: center;
            font-size: 12px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo">
            <img src="<?= base_url('assets/images/dentlog.png'); ?>" alt="" style="width: 75px; margin-top:2cm; margin-left:-0.5cm; margin-bottom:5px;">
        </div>
        <div class="logo1">
            <!-- <img src="<?= base_url('assets/images/pu.png') ?>" alt="" style="width: 75px; margin-top:-1.2cm; margin-left:-0.5cm; margin-bottom:5px;"> -->
        </div>
        <div class="header-title">
            <div>
                <h4 style="margin-bottom: -20px;">PRAKTEK DOKTER GIGI</h4>
            </div>
            <h2> drg. NANING WIDYANTI</h2>
        </div>
        <div class="jalan">SIP. 19/SIPDM-DPMPTSP/II/2022<br>
            <div style="margin-left: 0cm;">Kontak : 0853-4930-9042</div>
        </div>
    </div><br>
    <div class="laporan"><u><b>LAPORAN DATA PEMERIKSAAN</b></u><br>
    </div>
    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse; font-size: 12px ; " width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Periksa</th>
                <th>ID Pasien</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Keluhan</th>
                <th>Diagnosa</th>
                <th>Terapi</th>
                <th>Lainnya</th>
                <th>Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($pem as $row) :
                if (date('Y-m', strtotime($row->tgl_periksa)) == date('Y-m')) { ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center"><?= $row->tgl_periksa; ?></td>
                        <td class="text-center"><?= $row->id_pasien; ?></td>
                        <td class="text-center"><?= $row->nik; ?></td>
                        <td class="text-center"><?= $row->nama; ?></td>
                        <td class="text-center"><?= $row->keluhan; ?></td>
                        <td class="text-center"><?= $row->diagnosa; ?></td>
                        <td class="text-center"><?= $row->terapi; ?></td>
                        <td class="text-center"><?= $row->lainnya; ?></td>
                        <td class="text-center">Rp. <?= number_format($row->biaya_periksa, 0, ',', '.'); ?></td>
                    </tr>
            <?php }
            endforeach; ?>
            <tr>
                <td colspan="9" align="center"><b>Total Pendapatan</b></td>
                <?php
                $total_biaya = 0;
                foreach ($pem as $rowx) {
                    if (date('Y-m', strtotime($rowx->tgl_periksa)) == date('Y-m')) {
                        $total_biaya += $rowx->biaya_periksa;
                    }
                }
                echo '<td><b> Rp' . number_format($total_biaya, 0, ',', '.') . ' </b></td>';
                ?>
            </tr>
        </tbody>
    </table>
    <br>
    <br>
    <div class="laporan"><u><b>LAPORAN DATA PENJUALAN OBAT</b></u><br>
    </div>
    <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse; font-size: 12px ; " width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Beli</th>
                <th>Pasien</th>
                <th>Tgl Periksa</th>
                <th>ID Pemeriksaan</th>
                <th>Nama Obat</th>
                <th>Jenis</th>
                <th>Dosis</th>
                <th>Harga</th>
                <th>Jumlah Dibeli</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($po as $row) :
                if (date('Y-m', strtotime($row->tgl_keluar)) == date('Y-m')) { ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td align="center"><?= $row->tgl_keluar; ?></td>
                        <td align="center"><?= $row->nama; ?></td>
                        <td align="center"><?= $row->tgl_periksa; ?></td>
                        <td align="center"><?= $row->id_pemeriksaan; ?></td>
                        <td align="center"><?= $row->nama_obat; ?></td>
                        <td align="center"><?= $row->jenis; ?></td>
                        <td align="center"><?= $row->dosis . ' ' . $row->satuan; ?></td>
                        <td align="center">Rp. <?= number_format($row->harga, 0, ',', '.'); ?></td>
                        <td align="center"><?= $row->jumlah_keluar; ?> Pcs/Botol</td>
                    </tr>
            <?php }
            endforeach; ?>
            <tr>
                <td colspan="9" align="center"><b>Total Pendapatan Obat-Obatan</b></td>
                <?php
                $total_biayax = 0;
                foreach ($po as $rowz) {
                    if (date('Y-m', strtotime($rowz->tgl_keluar)) == date('Y-m')) {
                        $total_biayax += $rowz->harga;
                    }
                }
                echo '<td align="center"><b> Rp' . number_format($total_biayax, 0, ',', '.') . ' </b></td>';
                ?>
            </tr>
        </tbody>
    </table>
    <div class="ttd" style="margin-top: 30px; margin-left:13.5cm;">
        <table style="font-size: 10px ; " width="100%">
            <tr>
                <td></td>
                <td colspan="2" align="center"><b> Banjar, <?= date('d-m-Y') ?></b>&nbsp;&nbsp;</td>
            </tr>
            <tr>
                <td></td>
                <td colspan="2" align="center"><b>Pemeriksa</b> <br><br><br><br><br><br><br></td>
            </tr>
            <tr>
                <td></td>
                <td colspan="2" align="center"><b><u>drg. Naning Widyanti</u></b>
                </td>
            </tr>
            <tr>
                <td></td>
                <!-- <td colspan="2" align="center"><b>NIP. 19750412 199603 1 002</b></td> -->
            </tr>
        </table>
    </div>
    <script>
        window.print();
    </script>
</body>

</html>