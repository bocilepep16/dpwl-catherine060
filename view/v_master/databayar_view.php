
<!-- Page Header -->
<div class="container-fluid bg-secondary mb-5">
    <div class="d-flex flex-column align-items-center justify-content-center"
         style="min-height: 150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">
            Daftar Pembayaran
        </h1>

        <div class="d-inline-flex">
            <p class="m-0">
                <a href="<?= base_url('shopping'); ?>">Home</a>
            </p>

            <p class="m-0 px-2">/</p>

            <p class="m-0">Daftar Pembayaran</p>
        </div>
    </div>
</div>

<!-- Riwayat Penyewaan -->
<div class="container-fluid pt-2">
    <div class="row px-xl-5">
        <div class="col-lg-12">
            <div class="card border-0 mb-4">
                <div class="card-header bg-secondary border-0">
                    <h4 class="font-weight-semi-bold m-0">
                        Riwayat Penyewaan
                    </h4>
                </div>

                <div class="card-body bg-light">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center mb-0">
                            <thead class="bg-secondary text-dark">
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
                            <tbody class="align-middle">
                                <?php if (!empty($dtkeranjang)) : ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($dtkeranjang as $s) : ?>
                                        <tr>

                                            <!-- Nomor -->
                                            <td class="align-middle">
                                                <?= $no++; ?>
                                            </td>

                                            <!-- Kode Sewa -->
                                            <td class="align-middle">
                                                <?= $s['kode_sewa']; ?>
                                            </td>

                                            <!-- Tanggal Sewa -->
                                            <td class="align-middle text-left">

                                                <strong>Mulai:</strong>
                                                <br>

                                                <?= date(
                                                    'd M Y',
                                                    strtotime($s['tgl_mulai'])
                                                ); ?>

                                                <br><br>

                                                <strong>Selesai:</strong>
                                                <br>

                                                <?= date(
                                                    'd M Y',
                                                    strtotime($s['tgl_selesai'])
                                                ); ?>

                                            </td>

                                            <!-- Waktu Pengambilan -->
                                            <td class="align-middle">
                                                <?= date(
                                                    'd M Y H:i',
                                                    strtotime($s['wkt_ambil'])
                                                ); ?>
                                            </td>

                                            <!-- Mobil yang Disewa -->
                                            <td class="align-middle text-left">

                                                <?php
                                                if (!empty($s['mobil'])) :
                                                    foreach ($s['mobil'] as $m) :
                                                ?>

                                                    <?= $m['no_plat']; ?>
                                                    -
                                                    <?= $m['nm_mobil']; ?>

                                                    <br>

                                                <?php
                                                    endforeach;
                                                else :
                                                ?>
                                                    Data mobil tidak tersedia
                                                <?php endif; ?>

                                            </td>

                                            <!-- Status Sewa -->
                                            <td class="align-middle">

                                                <?php if ($s['status_sewa'] == 'DP') : ?>

                                                    <span class="badge badge-success">
                                                        DP
                                                    </span>

                                                <?php elseif ($s['status_sewa'] == 'Lunas') : ?>

                                                    <span class="badge badge-success">
                                                        Lunas
                                                    </span>

                                                <?php elseif ($s['status_sewa'] == 'Verifikasi') : ?>

                                                    <span class="badge badge-warning">
                                                        Verifikasi
                                                    </span>

                                                <?php else : ?>

                                                    <span class="badge badge-secondary">
                                                        <?= $s['status_sewa']; ?>
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <!-- Aksi -->
                                            <td class="align-middle">

                                                <?php if ($s['status_sewa'] == 'Verifikasi') : ?>

                                                    <a href="<?= base_url(
                                                        'Bayar_C/pembayaran/' . $s['kode_sewa']
                                                    ); ?>"
                                                       class="btn btn-success btn-sm">

                                                        <i class="fa fa-money-bill-wave"></i>
                                                        Pembayaran

                                                    </a>

                                                <?php elseif ($s['status_sewa'] == 'DP') : ?>

                                                    <button class="btn btn-secondary btn-sm"
                                                            disabled>

                                                        <i class="fa fa-lock"></i>
                                                        Pembayaran

                                                    </button>

                                                    <br>

                                                    <a href="<?= base_url(
                                                        'Bayar_C/pelunasan/' . $s['kode_sewa']
                                                    ); ?>"
                                                       class="btn btn-danger btn-sm mt-1">

                                                        <i class="fa fa-money-bill-wave"></i>
                                                        Pelunasan

                                                    </a>
                                                <?php elseif ($s['status_sewa'] == 'Lunas') : ?>
                                                    <button class="btn btn-secondary btn-sm"
                                                            disabled>
                                                        <i class="fa fa-lock"></i>
                                                        Pembayaran
                                                    </button>
                                                    <br>
                                                    <button class="btn btn-secondary btn-sm mt-1"
                                                            disabled>
                                                        <i class="fa fa-lock"></i>
                                                        Pelunasan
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
    </div>
</div>
