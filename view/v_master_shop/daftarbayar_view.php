
<style>
    .halaman-pembayaran {
        padding: 20px 15px 40px;
    }

    /* Header */
    .header-pembayaran {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 10px;
    }

    .header-pembayaran h2 {
        font-size: 30px;
        font-weight: 500;
        color: #222;
        margin: 0;
        text-transform: uppercase;
    }

    .breadcrumb-pembayaran {
        background: #f5f5f5;
        padding: 12px 15px;
        font-size: 13px;
        color: #888;
    }

    .breadcrumb-pembayaran a {
        color: #17a2b8;
        text-decoration: none;
    }

    /* Card */
    .card-riwayat {
        border: 1px solid #eeeeee;
        border-radius: 0;
        margin-bottom: 20px;
    }

    .card-riwayat .card-header {
        background: #f5f5f5;
        border-bottom: 1px solid #eeeeee;
        padding: 13px 17px;
    }

    .card-riwayat .card-header h5 {
        font-size: 19px;
        font-weight: 600;
        margin: 0;
        color: #333;
    }

    .card-riwayat .card-body {
        padding: 15px;
        background: #fff;
    }

    /* Tabel */
    .tabel-riwayat {
        width: 100%;
        margin-bottom: 0;
        border-collapse: collapse;
    }

    .tabel-riwayat thead th {
        background: #fff;
        color: #777;
        font-size: 13px;
        font-weight: 700;
        padding: 12px 10px;
        border: 1px solid #eeeeee;
        white-space: nowrap;
    }

    .tabel-riwayat tbody td {
        background: #f2f2f2;
        color: #777;
        font-size: 13px;
        padding: 13px 10px;
        border: 1px solid #eeeeee;
        vertical-align: middle;
    }

    .tabel-riwayat tbody tr:hover td {
        background: #eeeeee;
    }

    .tabel-riwayat .btn {
        border-radius: 0;
        font-size: 12px;
        white-space: nowrap;
    }

    .tabel-riwayat .badge {
        border-radius: 0;
        padding: 4px 6px;
        font-size: 11px;
    }

    @media(max-width: 768px) {
        .header-pembayaran h2 {
            font-size: 23px;
        }

        .card-riwayat .card-body {
            padding: 8px;
        }
    }
</style>


<div class="container-fluid halaman-pembayaran">

    <!-- JUDUL DAN BREADCRUMB -->
    <div class="header-pembayaran">

        <h2>DAFTAR PEMBAYARAN</h2>

        <div class="breadcrumb-pembayaran">
            <a href="<?= base_url('shopping'); ?>">Home</a>
            &nbsp; / &nbsp;
            Daftar Pembayaran
        </div>

    </div>


    <!-- CARD RIWAYAT PENYEWAAN -->
    <div class="card card-riwayat">

        <div class="card-header">
            <h5>Riwayat Penyewaan</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table tabel-riwayat">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Sewa</th>
                            <th>Tanggal Sewa</th>
                            <th>Waktu Pengambilan</th>
                            <th>Mobil yang Disewa</th>
                            <th>Status Sewa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($riwayat_sewa)) : ?>

                            <?php $no = 1; ?>

                            <?php foreach ($riwayat_sewa as $s) : ?>

                                <?php
                                // Status untuk menentukan tombol
                                $statusAksi = strtolower(
                                    trim($s['status_sewa'] ?? '')
                                );

                                // Status untuk ditampilkan
                                $statusTampil = $s['status_tampilan']
                                    ?? ($s['status_sewa'] ?? '-');

                                // Warna badge
                                $badge = 'badge-secondary';

                                if (
                                    $statusAksi == 'verifikasi' ||
                                    $statusAksi == 'dp' ||
                                    $statusAksi == 'lunas'
                                ) {
                                    $badge = 'badge-success';

                                } elseif (
                                    $statusAksi == 'menunggu verifikasi'
                                ) {
                                    $badge = 'badge-warning';

                                } elseif ($statusAksi == 'ditolak') {
                                    $badge = 'badge-danger';
                                }
                                ?>

                                <tr>

                                    <!-- NOMOR -->
                                    <td>
                                        <?= $no++; ?>
                                    </td>


                                    <!-- KODE SEWA -->
                                    <td>
                                        <strong>
                                            <?= htmlspecialchars(
                                                $s['kode_sewa'] ?? '-'
                                            ); ?>
                                        </strong>
                                    </td>


                                    <!-- TANGGAL SEWA -->
                                    <td style="min-width:180px;">

                                        <strong>Mulai:</strong>
                                        <br>

                                        <?= !empty($s['tgl_mulai'])
                                            ? date(
                                                'd M Y',
                                                strtotime($s['tgl_mulai'])
                                            )
                                            : '-'; ?>

                                        <hr class="my-2">

                                        <strong>Selesai:</strong>
                                        <br>

                                        <?= !empty($s['tgl_selesai'])
                                            ? date(
                                                'd M Y',
                                                strtotime($s['tgl_selesai'])
                                            )
                                            : '-'; ?>

                                    </td>


                                    <!-- WAKTU PENGAMBILAN -->
                                    <td>

                                        <?= !empty($s['wkt_ambil'])
                                            ? date(
                                                'd M Y H:i',
                                                strtotime($s['wkt_ambil'])
                                            )
                                            : '-'; ?>

                                    </td>


                                    <!-- MOBIL YANG DISEWA -->
                                    <td style="min-width:180px;">

                                        <?= !empty($s['mobil_disewa'])
                                            ? htmlspecialchars(
                                                $s['mobil_disewa']
                                            )
                                            : '-'; ?>

                                    </td>


                                    <!-- STATUS SEWA -->
                                    <td>

                                        <span class="badge <?= $badge; ?>">
                                            <?= htmlspecialchars(
                                                $statusTampil
                                            ); ?>
                                        </span>

                                    </td>


                                    <!-- AKSI -->
                                    <td style="min-width:150px;">

                                        <?php if (
                                            $statusAksi == 'verifikasi'
                                        ) : ?>

                                            <!-- PEMBAYARAN -->
                                            <a href="<?= base_url(
                                                'Bayar_C/pembayaran/' .
                                                $s['kode_sewa']
                                            ); ?>"
                                                class="btn btn-success btn-sm">

                                                <i class="fas fa-money-bill-wave"></i>
                                                Pembayaran

                                            </a>


                                        <?php elseif (
                                            $statusAksi == 'menunggu verifikasi'
                                        ) : ?>

                                            <!-- MENUNGGU VERIFIKASI -->
                                            <button
                                                type="button"
                                                class="btn btn-secondary btn-sm"
                                                disabled>

                                                <i class="fas fa-lock"></i>
                                                Menunggu Verifikasi

                                            </button>


                                        <?php elseif (
                                            $statusAksi == 'dp'
                                        ) : ?>

                                            <!-- PEMBAYARAN TERKUNCI -->
                                            <button
                                                type="button"
                                                class="btn btn-secondary btn-sm"
                                                disabled>

                                                <i class="fas fa-lock"></i>
                                                Pembayaran

                                            </button>

                                            <br>

                                            <!-- PELUNASAN -->
                                            <a href="<?= base_url(
                                                'Bayar_C/pelunasan/' .
                                                $s['kode_sewa']
                                            ); ?>"
                                                class="btn btn-danger btn-sm mt-1">

                                                <i class="fas fa-money-bill-wave"></i>
                                                Pelunasan

                                            </a>


                                        <?php elseif (
                                            $statusAksi == 'lunas'
                                        ) : ?>

                                            <!-- PEMBAYARAN TERKUNCI -->
                                            <button
                                                type="button"
                                                class="btn btn-secondary btn-sm"
                                                disabled>

                                                <i class="fas fa-lock"></i>
                                                Pembayaran

                                            </button>

                                            <br>

                                            <!-- PELUNASAN TERKUNCI -->
                                            <button
                                                type="button"
                                                class="btn btn-secondary btn-sm mt-1"
                                                disabled>

                                                <i class="fas fa-lock"></i>
                                                Pelunasan

                                            </button>


                                        <?php elseif (
                                            $statusAksi == 'ditolak'
                                        ) : ?>

                                            <!-- PEMBAYARAN DITOLAK -->
                                            <button
                                                type="button"
                                                class="btn btn-danger btn-sm"
                                                disabled>

                                                <i class="fas fa-times"></i>
                                                Ditolak

                                            </button>


                                        <?php else : ?>

                                            <!-- STATUS LAINNYA -->
                                            <button
                                                type="button"
                                                class="btn btn-secondary btn-sm"
                                                disabled>

                                                <i class="fas fa-clock"></i>
                                                Belum Bisa Bayar

                                            </button>

                                        <?php endif; ?>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else : ?>

                            <tr>
                                <td colspan="7" class="text-center">
                                    Belum ada riwayat penyewaan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
