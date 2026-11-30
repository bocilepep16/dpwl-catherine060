<div class="container-fluid py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="font-weight-bold">Pembayaran Sewa Mobil</h2>
            <p class="text-muted">
                Silakan lakukan pembayaran DP dan upload bukti transfer.
            </p>
        </div>
        <div class="row">
            <!-- Ringkasan Transaksi -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Ringkasan Transaksi</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%">Kode Sewa</td>
                                <td>
                                    <strong>
                                        <?= htmlspecialchars($dtbayar['kode_sewa']) ?>
                                    </strong>
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Penyewa</td>
                                <td>
                                    <?= htmlspecialchars($dtbayar['nm_lngkp']) ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Nomor HP</td>
                                <td>
                                    <?= htmlspecialchars($dtbayar['no_hp']) ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanggal Mulai</td>
                                <td>
                                    <?= date('d M Y', strtotime($dtbayar['tgl_mulai'])) ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Tanggal Selesai</td>
                                <td>
                                    <?= date('d M Y', strtotime($dtbayar['tgl_selesai'])) ?>
                                </td>
                            </tr>
                            <tr>
                                <td>Waktu Pengambilan</td>
                                <td>
                                    <?= date('d M Y H:i', strtotime($dtbayar['wkt_ambil'])) ?>
                                </td>
                            </tr>
                        </table>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Biaya Sewa</span>
                            <strong>
                                Rp <?= number_format($dtbayar['total_sewa'], 0, ',', '.') ?>
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>DP (30%)</span>
                            <strong class="text-primary">
                                Rp <?= number_format($dtbayar['dp'], 0, ',', '.') ?>
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Sisa Pembayaran</span>
                            <strong>
                                Rp <?= number_format(
                                        $dtbayar['total_sewa'] - $dtbayar['dp'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Form Pembayaran -->
            <div class="col-lg-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Upload Bukti Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Informasi Pembayaran</strong>
                            <p class="mb-0 mt-2">
                                Silakan transfer DP sebesar 30% dari total
                                biaya sewa sesuai nominal yang tertera.
                            </p>
                            <p class="mb-0 mt-2">
                                Informasi rekening tujuan dapat ditampilkan
                                di bagian ini sesuai rekening resmi penyedia rental.
                            </p>
                        </div>
                        <form
                            action="<?= base_url('Sewa_C/simpanPembayaran/' . $dtbayar['kode_sewa']) ?>"
                            method="POST"
                            enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Nominal Pembayaran DP</label>
                                <input type="text"
                                    class="form-control"
                                    value="Rp <?= number_format($dtbayar['dp'], 0, ',', '.') ?>"
                                    readonly>
                            </div>
                            <div class="form-group">
                                <label>Metode Pembayaran</label>
                                <input type="text"
                                    class="form-control"
                                    value="Transfer Bank"
                                    readonly>
                            </div>
                            <div class="form-group">
                                <label>Bukti Transfer</label>
                                <input type="file"
                                    name="ft_byr"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png"
                                    required>
                                <small class="text-muted">
                                    Format JPG, JPEG, PNG. Maksimal 2 MB.
                                </small>
                            </div>
                            <hr>
                            <button type="submit"
                                class="btn btn-success btn-block">
                                <i class="fas fa-upload"></i>
                                Kirim Bukti Pembayaran
                            </button>
                            <a href="<?= base_url('Sewa_C/keranjang') ?>"
                                class="btn btn-secondary btn-block">
                                Kembali
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
