
<!-- RIWAYAT PENYEWAAN PELANGGAN -->

<div class="container-fluid mt-4">

    <div class="row">
        <div class="col-12">
            <!-- Judul -->
            <h5 class="mb-3 font-weight-bold">
                Riwayat Penyewaan
            </h5>

            <!-- Tabel Riwayat Penyewaan -->
            <div class="table-responsive">
                <table class="table table-hover table-striped">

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
                                <tr>
                                    <!-- Nomor -->
                                    <td>
                                        <?= $no++ ?>
                                    </td>

                                    <!-- Kode Sewa -->
                                    <td>
                                        <strong>
                                            <?= htmlspecialchars($s['kode_sewa'] ?? '-') ?>
                                        </strong>
                                    </td>

                                    <!-- Tanggal Sewa -->
                                    <td>
                                        <strong>Mulai:</strong><br>

                                        <?= !empty($s['tgl_mulai'])
                                            ? date('d M Y', strtotime($s['tgl_mulai']))
                                            : '-' ?>
                                        <hr class="my-2">
                                        <strong>Selesai:</strong><br>

                                        <?= !empty($s['tgl_selesai'])
                                            ? date('d M Y', strtotime($s['tgl_selesai']))
                                            : '-' ?>
                                    </td>

                                    <!-- Waktu Pengambilan -->
                                    <td>
                                        <?= !empty($s['wkt_ambil'])
                                            ? date('d M Y H:i', strtotime($s['wkt_ambil']))
                                            : '-' ?>
                                    </td>
                                    <!-- Mobil yang Disewa -->
                                    <td>
                                        <?= !empty($s['mobil_disewa'])
                                            ? htmlspecialchars($s['mobil_disewa'])
                                            : '-' ?>
                                    </td>
                                    <!-- Status Sewa -->
                                    <td>
                                        <?php
                                        $status = strtolower(
                                            trim($s['status_sewa'] ?? '')
                                        );

                                        if ($status == 'verifikasi') {
                                            $badge = 'badge-success';

                                        } elseif ($status == 'diajukan') {
                                            $badge = 'badge-warning';

                                        } elseif ($status == 'disetujui') {
                                            $badge = 'badge-success';

                                        } elseif ($status == 'ditolak') {
                                            $badge = 'badge-danger';

                                        } else {
                                            $badge = 'badge-secondary';
                                        }
                                        ?>
                                        <span class="badge <?= $badge ?>">
                                            <?= htmlspecialchars($s['status_sewa'] ?? '-') ?>
                                        </span>
                                    </td>

                                    <!-- Aksi Pembayaran -->
                                    <td>
                                        <?php if ($status == 'dp') : ?>
                                            <button type="button"
                                                class="btn btn-secondary btn-sm" disabled>
                                                <i class="fas fa-lock"></i>
                                                Menunggu Verifikasi
                                            </button>
                                        <?php elseif ($status == 'verifikasi') : ?>
                                            <a href="<?= base_url('Bayar_C/pembayaran/' . $s['kode_sewa']) ?>"
                                                class="btn btn-success btn-sm">
                                                <i class="fas fa-money-bill"></i>
                                                Pembayaran
                                            </a>
                                        <?php else : ?>
                                            <button type="button"
                                                class="btn btn-secondary btn-sm" disabled>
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

<!-- AKHIR RIWAYAT PENYEWAAN PELANGGAN -->
