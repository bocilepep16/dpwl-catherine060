<?php
$data = $dtkwitansi[0];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pembayaran</title>

    <link rel="stylesheet" href="<?= base_url('AdminLTE-3.0.2/plugins/fontawesome-free/css/all.min.css') ?>">

    <style>
        /* RESET CSS */
        * {
            box-sizing: border-box;
        }

        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
            font-size: 15px;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* CONTAINER UTAMA */
        .kwitansi {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 35px 5%;
            background: white;
        }

        /* JUDUL */
        .judul {
            text-align: center;
            margin-bottom: 25px;
        }

        .judul h3 {
            font-size: 26px;
            font-weight: bold;
            margin: 0 0 8px 0;
            color: #222;
        }

        .judul small {
            font-size: 14px;
            color: #777;
        }

        /* GARIS */
        .garis {
            border-top: 2px solid #007bff;
            margin: 20px 0;
        }

        /* SUBJUDUL */
        .subjudul {
            color: #007bff;
            font-weight: bold;
            font-size: 16px;
            margin-bottom: 12px;
        }

        /* INFORMASI PEMBAYARAN */
        .info {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info td {
            padding: 10px 8px;
            font-size: 15px;
            vertical-align: middle;
        }

        /* KOLOM LABEL */
        .info td:first-child {
            width: 220px;
            white-space: nowrap;
            font-weight: normal;
        }

        /* KOLOM TITIK DUA */
        .info td:nth-child(2) {
            width: 25px;
            text-align: center;
        }

        /* KOLOM ISI */
        .info td:nth-child(3) {
            width: auto;
        }

        /* NOMINAL */
        .nominal {
            color: #007bff;
            font-weight: bold;
        }

        /* TABEL MOBIL */
        .mobil {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .mobil th,
        .mobil td {
            border: 1px solid #ddd;
            padding: 12px;
            font-size: 14px;
        }

        .mobil th {
            background: #f4f6f9;
            text-align: center;
            font-weight: bold;
            color: #333;
        }

        .mobil td {
            vertical-align: middle;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 35px;
            font-size: 14px;
        }

        .footer p {
            margin-bottom: 10px;
        }

        /* TOMBOL */
        .tombol {
            text-align: center;
            margin-top: 30px;
        }

        .btn-cetak {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-kembali {
            background-color: #6c757d;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-cetak:hover {
            background-color: #0069d9;
        }

        .btn-kembali:hover {
            background-color: #5a6268;
        }

        /* RESPONSIVE TABLET DAN HP */
        @media screen and (max-width: 768px) {

            .kwitansi {
                padding: 20px 15px;
            }

            .judul h3 {
                font-size: 21px;
            }

            .info {
                table-layout: auto;
            }

            .info td {
                font-size: 13px;
                padding: 8px 4px;
            }

            .info td:first-child {
                width: 1%;
                white-space: nowrap;
            }

            .info td:nth-child(2) {
                width: 20px;
            }

            .mobil th,
            .mobil td {
                padding: 8px 5px;
                font-size: 12px;
            }

            .subjudul {
                font-size: 14px;
            }

            .tombol button {
                margin-bottom: 8px;
            }
        }

        /* PENGATURAN CETAK */
        @media print {

            body {
                background: white;
                margin: 0;
                padding: 0;
            }

            .kwitansi {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                background: white;
            }

            .info td {
                font-size: 12px;
                padding: 7px 5px;
            }

            .info td:first-child {
                width: 220px;
                white-space: nowrap;
            }

            .no-print {
                display: none !important;
            }

            .mobil {
                width: 100%;
            }

            @page {
                size: A4 portrait;
                margin: 15mm;
            }
        }

    </style>
</head>

<body>

    <div class="kwitansi">

        <!-- JUDUL -->
        <div class="judul">

            <h3>RENTAL MOBIL</h3>

            <small>BUKTI PEMBAYARAN</small>

        </div>

        <div class="garis"></div>


        <!-- INFORMASI PEMBAYARAN -->
        <div class="subjudul">
            INFORMASI PEMBAYARAN
        </div>

        <table class="info">

            <tr>
                <td><b>Kode Pembayaran</b></td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($data['kode_bayar']) ?>
                </td>
            </tr>

            <tr>
                <td><b>Kode Sewa</b></td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($data['kode_sewa']) ?>
                </td>
            </tr>

            <tr>
                <td><b>Nama Penyewa</b></td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($data['nm_lngkp060']) ?>
                </td>
            </tr>

            <tr>
                <td><b>Jenis Pembayaran</b></td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($data['jns_byr']) ?>
                </td>
            </tr>

            <tr>
                <td><b>Metode Pembayaran</b></td>
                <td>:</td>
                <td>
                    <?= htmlspecialchars($data['mtode_byr']) ?>
                </td>
            </tr>

            <tr>
                <td><b>Nominal</b></td>
                <td>:</td>
                <td class="nominal">
                    Rp <?= number_format($data['nominal'], 0, ',', '.') ?>
                </td>
            </tr>

            <tr>
                <td><b>Tanggal Pembayaran</b></td>
                <td>:</td>
                <td>
                    <?= date('d-m-Y H:i', strtotime($data['tgl_wkt_byr'])) ?>
                </td>
            </tr>

        </table>


        <!-- MOBIL YANG DISEWA -->
        <div class="subjudul" style="margin-top: 25px;">
            MOBIL YANG DISEWA
        </div>

        <table class="mobil">

            <thead>
                <tr>
                    <th width="8%">No.</th>
                    <th width="25%">No. Plat</th>
                    <th width="32%">Nama Mobil</th>
                    <th width="35%">Jenis Transmisi</th>
                </tr>
            </thead>

            <tbody>

                <?php $no = 1; ?>

                <?php foreach ($dtkwitansi as $mobil) : ?>

                    <tr>

                        <td align="center">
                            <?= $no++ ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mobil['no_plat']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mobil['nm_mobil']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mobil['transmisi'] ?? '-') ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>


        <hr style="margin-top: 25px;">


        <!-- FOOTER -->
        <div class="footer">

            <p>
                Terima kasih telah menggunakan layanan kami.
            </p>

            <b>RENTAL MOBIL</b>

        </div>


        <!-- TOMBOL -->
        <div class="tombol no-print">

            <button type="button"
                class="btn-cetak"
                onclick="window.print()">

                <i class="fas fa-print"></i>
                Cetak Bukti Pembayaran

            </button>

            <button type="button"
                class="btn-kembali"
                onclick="window.history.back()">

                <i class="fas fa-arrow-left"></i>
                Kembali

            </button>

        </div>

    </div>

</body>

</html>
