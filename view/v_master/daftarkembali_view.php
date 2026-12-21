<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>DATA PENGEMBALIAN</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item">
                            <a href="<?= base_url('Dashboard_C'); ?>">Home</a>
                        </li>
                        <li class="breadcrumb-item active">
                            Data Pengembalian
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        Daftar Transaksi Pengembalian Mobil
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr class="text-center">
                                    <th width="4%">No.</th>
                                    <th>Kode Sewa</th>
                                    <th>Data Penyewa</th>
                                    <th>Mobil yang Disewa</th>
                                    <th>Status Bayar</th>
                                    <th>Status Pengembalian</th>
                                    <th width="17%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($dtkembali)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($dtkembali as $row): ?>
                                        <tr>
                                            <td class="text-center">
                                                <?= $no++; ?>
                                            </td>
                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($row['kode_sewa']); ?>
                                                </strong>
                                                <br>
                                                <small class="text-muted">
                                                    <?= date('d M Y', strtotime($row['tgl_mulai'])); ?>
                                                    s/d
                                                    <?= date('d M Y', strtotime($row['tgl_selesai'])); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($row['nm_lngkp060']); ?>
                                                <br>
                                                <?= htmlspecialchars($row['no_hp060']); ?>
                                            </td>
                                            <td>
                                                <?= $row['daftar_mobil']; ?>
                                            </td>
                                            <td>
                                                <?php if ($row['sttus_byr'] == 'Lunas'): ?>
                                                    <span class="badge badge-success">
                                                        Lunas
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning">
                                                        <?= htmlspecialchars($row['sttus_byr']); ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if (empty($row['kode_kembali'])): ?>
                                                    <span class="badge badge-warning">
                                                        Belum Dikembalikan
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-success">
                                                        Selesai
                                                    </span>
                                                    <br>
                                                    <small class="text-muted">
                                                        <?= date('d-m-Y H:i', strtotime($row['tgl_wkt_blk'])); ?>
                                                    </small>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if (empty($row['kode_kembali'])): ?>
                                                    <a href="<?= base_url('Kembali_C/form_pengembalian/' . $row['kode_bayar']); ?>"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fas fa-car"></i>
                                                        Proses Pengembalian
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?= base_url('Kembali_C/detail/' . $row['kode_kembali']); ?>"
                                                        class="btn btn-success btn-sm">
                                                        <i class="fas fa-check-circle"></i>
                                                        Detail Pengembalian
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            Belum ada data pengembalian mobil.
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
