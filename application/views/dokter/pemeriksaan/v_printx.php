<!DOCTYPE html>
<html lang="en">

<head>
    <title>Surat Hasil Pemeriksaan</title>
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
    <div class="laporan"><u><b>SURAT HASIL DETAIL PEMERIKSAAN</b></u><br>
    </div>
    <?php foreach ($pem as $row) : ?>
        <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse; font-size: 12px ; " width="100%">
            <tbody>
                <tr>
                    <td>ID Pasien</td>
                    <td align="justify"><?= $row->id_pasien; ?></td>
                </tr>
                <tr>
                    <td>No Register</td>
                    <td align="justify"><?= $row->no_register; ?></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td align="justify"><?= $row->nama; ?></td>
                </tr>
                <tr>
                    <td>Tgl Periksa</td>
                    <td align="justify"><?= $row->tgl_periksa; ?></td>
                </tr>
                <tr>
                    <td>Keluhan</td>
                    <td align="justify"><?= $row->keluhan; ?></td>
                </tr>
                <tr>
                    <td>Diagnosa</td>
                    <td align="justify"><?= $row->diagnosa; ?></td>
                </tr>
                <tr>
                    <td>Terapi</td>
                    <td align="justify"><?= $row->terapi; ?></td>
                </tr>
            </tbody>
        </table>
        <br>
        <div class="laporan"><u><b>OBAT YANG PERLU DITEBUS</b></u><br>
        <br>
        <table border="1" cellpadding="5" cellspacing="5" style="border-collapse: collapse; font-size: 12px ; " width="100%">
            <thead class="text-center">
                <tr>
                    <th>No</th>
                    <th>Obat</th>
                    <th>Dosis</th>
                    <th>Harga</th>
                    <th>Efek Samping</th>
                    <th>Aturan Pakai</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                <?php $no = 1;
                foreach ($po as $row_po) :
                    if ($row->id_pemeriksaan == $row_po->id_pemeriksaan) { ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><?= $row_po->nama_obat; ?></td>
                            <td align="center"><?= $row_po->dosis . '' . $row_po->satuan; ?></td>
                            <td align="center">Rp. <?= number_format($row_po->harga, 0, ',', '.'); ?></td>
                            <td align="justify"><?= $row_po->efek_samping; ?></td>
                            <td align="justify"><?= $row_po->aturan_pakai; ?></td>
                            <td align="justify"><?= $row_po->keterangan; ?></td>
                        </tr>
                <?php }
                endforeach; ?>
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
        <?php endforeach; ?>
        </div>
        <script>
            window.print();
        </script>
</body>

</html>