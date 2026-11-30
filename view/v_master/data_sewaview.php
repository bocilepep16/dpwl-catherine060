
<div class="content-wrapper">

    <!-- Judul Halaman -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Data Sewa</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Isi Konten -->
    <section class="content">
        <div class="container-fluid">

            <!-- Pesan Notifikasi -->
            <?php if (!empty($psn)) : ?>
                <div class="alert alert-info alert-dismissible">
                    <?= htmlspecialchars($psn, ENT_QUOTES, 'UTF-8') ?>
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <!-- Card Data Sewa -->
            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-car mr-2"></i>
                        Daftar Transaksi Sewa
                    </h3>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover text-nowrap">

                            <thead class="bg-light">
                                <tr>
                                    <th class="text-center">No.</th>
                                    <th>Kode Sewa</th>
                                    <th>Tanggal Sewa</th>
                                    <th>Waktu Pengambilan</th>
                                    <th>Data Penyewa</th>
                                    <th>Mobil yang Disewa</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($dtsewa)) : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($dtsewa as $s) : ?>
                                        <tr>
                                            <td class="text-center">
                                                <?= $no++ ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($s['kode_sewa']) ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <strong>Mulai:</strong><br>
                                                <?= date('d M Y', strtotime($s['tgl_mulai'])) ?>
                                                <hr class="my-2">
                                                <strong>Selesai:</strong><br>
                                                <?= date('d M Y', strtotime($s['tgl_selesai'])) ?>
                                            </td>

                                            <td>
                                                <i class="far fa-clock text-muted mr-1"></i>
                                                <?= date('d M Y H:i', strtotime($s['wkt_ambil'])) ?>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($s['nm_lngkp060'] ?? '-') ?>
                                                </strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?= htmlspecialchars($s['no_hp060'] ?? '-') ?>
                                                </small>
                                            </td>

                                            <td>
                                                <i class="fas fa-car text-muted mr-1"></i>
                                                <?= htmlspecialchars($s['mobil_disewa'] ?? '-') ?>
                                            </td>

                                            <td class="text-center">
                                                <?php if ($s['status_sewa'] == 'Diajukan') : ?>

                                                    <span class="badge badge-warning p-2">
                                                        Diajukan
                                                    </span>

                                                <?php elseif ($s['status_sewa'] == 'Verifikasi') : ?>

                                                    <span class="badge badge-success p-2">
                                                        Verifikasi
                                                    </span>

                                                <?php else : ?>

                                                    <span class="badge badge-secondary p-2">
                                                        <?= htmlspecialchars($s['status_sewa']) ?>
                                                    </span>

                                                <?php endif; ?>
                                            </td>

                                            <td class="text-center">

                                                <?php if ($s['status_sewa'] == 'Diajukan') : ?>

                                                    <form
                                                        action="<?= base_url('Sewa_C/verifikasi/' . urlencode($s['kode_sewa'])) ?>"
                                                        method="post"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin memverifikasi transaksi ini?')">

                                                        <button type="submit" class="btn btn-success btn-sm">
                                                            <i class="fas fa-check"></i>
                                                            Verifikasi
                                                        </button>
                                                    </form>
                                                <?php elseif ($s['status_sewa'] == 'Verifikasi') : ?>
                                                    <form
                                                        action="<?= base_url('Sewa_C/batalverifikasi/' . urlencode($s['kode_sewa'])) ?>"
                                                        method="post"
                                                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan verifikasi transaksi ini?')">
                                                        <button type="submit" class="btn btn-danger btn-sm">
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
                                        <td colspan="8" class="text-center text-muted p-4">
                                            <i class="fas fa-folder-open fa-2x mb-2"></i>
                                            <br>
                                            Belum ada data transaksi sewa.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
