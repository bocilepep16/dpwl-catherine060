<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">DATA PEMBAYARAN</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="#">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Data PEMBAYARAN
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Daftar Transaksi Pembayaran</h3>
                        </div>
                        <div class="card-body">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Kode Pembayaran</th>
                                        <th>Data Penyewa</th>
                                        <th>Mobil yang disewa</th>
                                        <th>Status bayar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($dtbayar)) : ?>
                                        <?php $no = 1; ?>
                                        <?php foreach ($dtbayar as $s) : ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td>
                                                    <?= htmlspecialchars($s['kode_bayar']) ?><br>
                                                    <?= date('d M Y', strtotime($s['tgl_wkt_byr'])) ?>
                                                </td>
                                                <td>
                                                    <?= htmlspecialchars($s['nm_lngkp060']) ?>
                                                    <br>
                                                    <?= htmlspecialchars($s['no_hp060']) ?>
                                                </td>
                                                <td>
                                                    <?= nl2br(
                                                        htmlspecialchars(
                                                            str_replace(
                                                                '<br>',
                                                                "\n",
                                                                $s['daftar_mobil']
                                                            )
                                                        )
                                                    ) ?>
                                                </td>
                                                <td>
                                                    <span class="badge badge-warning">
                                                        <?= htmlspecialchars($s['sttus_byr']) ?>
                                                    </span>
                                                    <br>
                                                    <?php if ($s['jns_byr'] == 'DP') : ?>
                                                        <?= 'DP : Rp. ' . number_format($s['dp'], 0, ',', '.') ?>
                                                    <?php elseif ($s['jns_byr'] == 'Pelunasan') : ?>
                                                        <?= 'Pelunasan : Rp. ' . number_format($s['sisa'], 0, ',', '.') ?>
                                                    <?php endif; ?>
                                                </td>
                                                <!-- Aksi -->
                                                <td>
                                                    <?php if ($s['sttus_byr'] == 'Menunggu Verifikasi') : ?>

                                                        <a href="<?= base_url('Bayar_C/verifikasi_bayar/' . $s['kode_bayar']) ?>"
                                                            class="btn btn-success btn-sm"
                                                            onclick="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?')">

                                                            <i class="fas fa-check"></i>
                                                            Verifikasi

                                                        </a>

                                                    <?php else : ?>
                                                        <button class="btn btn-secondary btn-sm" disabled>
                                                            <i class="fas fa-check-circle"></i>
                                                            Verifikasi Bayar Selesai
                                                        </button>
                                                    <?php endif; ?>

                                                    <!-- TOMBOL CETAK KWITANSI -->
                                                    <?php if ($s['sttus_byr'] == 'Lunas') : ?>

                                                        <a href="<?= base_url('Bayar_C/kwitansi/' . $s['kode_bayar']) ?>"
                                                            class="btn btn-success btn-sm"> <i class="fas fa-print"></i>
                                                            Cetak Kwitansi
                                                        </a>

                                                    <?php else : ?>
                                                        <button class="btn btn-secondary btn-sm" disabled>
                                                            <i class="fas fa-lock"></i>
                                                            Kwitansi Belum Tersedia
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                Belum ada data penyewaan.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

