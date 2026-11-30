
<div class="container-fluid">

    <!-- Judul -->
    <div class="row mb-3">
        <div class="col-12">
            <h4>DATA SEWA</h4>
        </div>
    </div>

    <!-- Pesan -->
    <?php if (!empty($psn)) : ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($psn, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Card Data Sewa -->
    <div class="card">

        <div class="card-header">
            <h3 class="card-title">Daftar Transaksi Sewa</h3>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Sewa</th>
                        <th>Tanggal Sewa</th>
                        <th>Waktu Pengambilan</th>
                        <th>Data Penyewa</th>
                        <th>Mobil yang Disewa</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($dtsewa)) : ?>
                        <?php $no = 1; ?>
                        <?php foreach ($dtsewa as $s) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <?= htmlspecialchars($s['kode_sewa']) ?>
                                </td>
                                <td>
                                    <b>Mulai:</b><br>
                                    <?= date('d M Y', strtotime($s['tgl_mulai'])) ?>
                                    <br><br>
                                    <b>Selesai:</b><br>
                                    <?= date('d M Y', strtotime($s['tgl_selesai'])) ?>
                                </td>
                                <td>
                                    <?= date('d M Y H:i', strtotime($s['wkt_ambil'])) ?>
                                </td>
                                <td>
                                    <b>
                                        <?= htmlspecialchars($s['nm_lngkp060'] ?? '-') ?>
                                    </b>
                                    <br>
                                    <?= htmlspecialchars($s['nik060'] ?? '-') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($s['mobil_disewa'] ?? '-') ?>
                                </td>
                                <td>
                                    <?php if ($s['status_sewa'] == 'Diajukan') : ?>

                                        <span class="badge badge-warning">
                                            Diajukan
                                        </span>

                                    <?php elseif ($s['status_sewa'] == 'Verifikasi') : ?>

                                        <span class="badge badge-success">
                                            Verifikasi
                                        </span>

                                    <?php else : ?>

                                        <span class="badge badge-secondary">
                                            <?= htmlspecialchars($s['status_sewa']) ?>
                                        </span>

                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($s['status_sewa'] == 'Diajukan') : ?>

                                        <form
                                            action="<?= base_url('Sewa_C/verifikasi/' . urlencode($s['kode_sewa'])) ?>"
                                            method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?')">

                                            <button type="submit"
                                                class="btn btn-success btn-sm">

                                                <i class="fas fa-check"></i>
                                                Verifikasi

                                            </button>
                                        </form>

                                    <?php elseif ($s['status_sewa'] == 'Verifikasi') : ?>
                                        <form
                                            action="<?= base_url('Sewa_C/batalverifikasi/' . urlencode($s['kode_sewa'])) ?>"
                                            method="post"
                                            onsubmit="return confirm('Apakah Anda yakin ingin membatalkan verifikasi transaksi ini?')">
                                            <button type="submit"
                                                class="btn btn-danger btn-sm">

                                                <i class="fas fa-times"></i>
                                                Batal Verifikasi
                                            </button>
                                        </form>
                                    <?php else : ?>
                                        <span class="text-muted">
                                            Tidak ada aksi
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada data transaksi sewa.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
