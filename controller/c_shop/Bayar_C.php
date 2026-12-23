<?php
class Bayar_C extends Controller
{
    
    public function daftarPembayaran()
    {
        // Ambil email pelanggan dari session
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.location.href = '" . base_url('login') . "';
            </script>";
            exit;
        }
        // Panggil Model Sewa dan Pembayaran
        $sewa = $this->load->model('m_shop/Sewa_M');
        $bayar = $this->load->model('m_shop/Bayar_M');
        // Ambil riwayat penyewaan pelanggan
        $dt['riwayat_sewa'] = $sewa->riwayat_sewa($email);
        // Sesuaikan status berdasarkan tabel bayar
        foreach ($dt['riwayat_sewa'] as &$s) {

            $pembayaran = $bayar->statusPembayaran(
                $s['kode_sewa']
            );

            // Jika sudah ada pembayaran
            if ($pembayaran !== null) {
                // Status untuk ditampilkan
                $s['status_tampilan'] =
                    $pembayaran['status_tampilan'];
                // Status untuk kondisi tombol
                $s['status_sewa'] =
                    $pembayaran['status_aksi'];

            } else {
                // Jika belum ada pembayaran,
                // gunakan status asli dari tabel sewa
                $s['status_tampilan'] = $s['status_sewa'];
            }
        }
        unset($s);
        // Ambil jumlah keranjang
        $dt['dtkeranjang'] = $sewa->DataKeranjang($email);
        // Tampilkan halaman pelanggan
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/daftarbayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }


    public function pembayaran($kode_sewa)
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            redirect('login');
            exit;
        }
        // Panggil model Sewa dan Pembayaran
        $cekdata = $this->load->model('m_shop/Sewa_M');
        $sewa = $this->load->model('m_shop/Bayar_M');
        // Cek apakah pembayaran sudah pernah dilakukan
        if ($sewa->cekPembayaran($kode_sewa)) {
            echo "<script>
                alert('Pembayaran untuk transaksi ini sudah dikirim!');
                window.location.href = '" .
                    base_url('Bayar_C/daftarPembayaran') . "';
            </script>";
            exit;
        }
        // Ambil transaksi berdasarkan kode sewa
        $dt['dtbayar'] = $sewa->databyr($email, $kode_sewa);
        if (empty($dt['dtbayar'])) {
            echo "<script>
                alert('Data transaksi tidak ditemukan!');
                window.history.back();
            </script>";
            exit;
        }
        // Simpan kode sewa dan kode pembayaran
        $dt['kode_sewa'] = $kode_sewa;
        $dt['kdbyr'] = $sewa->buat_kode_bayar();
        // Hitung total biaya sewa
        $total = 0;
        foreach ($dt['dtbayar'] as $row) {
            $total += $row['hrg_sewa'] * $row['n_hari'];
        }
        // Hitung DP 30% dan sisa pembayaran
        $dt['total_sewa'] = $total;
        $dt['dp'] = round($total * 0.30);
        $dt['sisa'] = $total - $dt['dp'];
        // Ambil jumlah keranjang
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);
        // Tampilkan halaman pembayaran
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/bayar_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function simpanPembayaran($kode_sewa)
    {
        // Cek login pelanggan
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {redirect('login');exit;}
        // Panggil model pembayaran
        $bayar = $this->load->model('m_shop/Bayar_M');
        // Cek transaksi milik pelanggan
        $dtbayar = $bayar->databyr($email, $kode_sewa);
        if (empty($dtbayar)) {echo "<script>
            alert('Data transaksi tidak ditemukan!');
            window.history.back(); </script>";
            exit;}
            // Validasi file
            if (
                !isset($_FILES['ft_byr']) ||
                $_FILES['ft_byr']['error'] !== UPLOAD_ERR_OK
            ) {
                echo "<script>
                    alert('Silakan pilih bukti pembayaran!');
                    window.history.back();
                </script>";
                exit;
            }
            // Validasi ukuran maksimal 2 MB
            if ($_FILES['ft_byr']['size'] > 2 * 1024 * 1024) {
                echo "<script>
                    alert('Ukuran foto maksimal 2 MB!');
                    window.history.back();
                </script>";
                exit;
            }
            // Validasi format foto
            $ekstensi = strtolower(
                pathinfo($_FILES['ft_byr']['name'], PATHINFO_EXTENSION)
            );
            $format = ['jpg', 'jpeg', 'png'];
            $gambar = getimagesize($_FILES['ft_byr']['tmp_name']);
            if (!in_array($ekstensi, $format) || $gambar === false) {
                echo "<script>
                    alert('Format foto harus JPG, JPEG, atau PNG!');
                    window.history.back();
                </script>";
                exit;
            }
            // Hitung total biaya sewa
            $total = 0;
            foreach ($dtbayar as $row) {
                $total += $row['hrg_sewa'] * $row['n_hari'];
            }
            // Menghitung DP 30%
            $nominal = round($total * 0.30);
            // Membuat folder upload otomatis
            $folder = dirname(__DIR__, 2) . '/upload/';
            if (!is_dir($folder)) {
                mkdir($folder, 0775, true);
            }
            // Membuat nama foto otomatis
            $nama_file = 'bukti_' . $kode_sewa . '_' .
                bin2hex(random_bytes(4)) . '.' . $ekstensi;

            // Memindahkan foto ke folder upload
            if (!move_uploaded_file(
                $_FILES['ft_byr']['tmp_name'],
                $folder . $nama_file
            )) {
                echo "<script>
                    alert('Foto gagal diupload!');
                    window.history.back();
                </script>";
                exit;
            }
            // Menyiapkan data pembayaran
            $data = [
                'kode_bayar'  => $bayar->buat_kode_bayar(),
                'tgl_wkt_byr' => date('Y-m-d H:i:s'),
                'ft_byr'      => $nama_file,
                'mtode_byr'   => 'Transfer Bank',
                'jns_byr'     => 'DP',
                'nominal'     => $nominal,
                'sttus_byr'   => 'Menunggu Verifikasi',
                'kode_sewa'   => $kode_sewa
            ];

            // Menyimpan data ke database
            $hasil = $bayar->simpanPembayaran($data);

            if ($hasil) {
                echo "<script>
                    alert('Bukti pembayaran berhasil dikirim!');
                    window.location.href = '" .
                        base_url('Bayar_C/daftarPembayaran') . "';
                </script>";
            } else {
                // Hapus foto jika database gagal menyimpan
                unlink($folder . $nama_file);
                echo "<script>
                    alert('Data pembayaran gagal disimpan!');
                    window.history.back();
                </script>";
            }
            exit;
        }

        public function pelunasan($kode_sewa)
        {
            // Cek login pelanggan
            $email = $this->session->userdata('EmailPlg');

            if (!$email) {
                echo "<script>
                    alert('Silakan login terlebih dahulu!');
                    window.location.href='" . base_url('login') . "';
                </script>";
                exit;
            }

            // Panggil model
            $cekdata = $this->load->model('m_shop/Sewa_M');
            $sewa = $this->load->model('m_shop/Bayar_M');

            // Ambil data berdasarkan email dan kode sewa
            $dt['dtbayar'] = $sewa->databyr(
                $email,
                $kode_sewa
            );

            // Pastikan transaksi ditemukan
            if (empty($dt['dtbayar'])) {
                echo "<script>
                    alert('Data transaksi tidak ditemukan!');
                    window.location.href='" .
                        base_url('Bayar_C/daftarPembayaran') . "';
                </script>";
                exit;
            }

            // Simpan kode sewa
            $dt['kode_sewa'] = $kode_sewa;
            // Buat kode pembayaran
            $dt['kdbyr'] = $sewa->buat_kode_bayar();
            // Hitung total biaya sewa
            $total = 0;
            
            foreach ($dt['dtbayar'] as $row) {
                $total += $row['hrg_sewa'] * $row['n_hari'];
            }
            // Hitung DP dan sisa pembayaran
            $dt['total_sewa'] = $total;
            $dt['dp'] = round($total * 0.30);
            $dt['sisa'] = $total - $dt['dp'];

            // Ambil jumlah keranjang
            $dt['dtkeranjang'] = $cekdata->DataKeranjang($email);

            // Tampilkan halaman pelunasan
            $this->load->view('layoutshop/headershop', $dt);
            $this->load->view('layoutshop/menushop');
            $this->load->view('v_master_shop/bayarlunas_view', $dt);
            $this->load->view('layoutshop/footershop');
        }


        public function simpanlunas($kode_sewa)
        {
            $user = $this->session->userdata('EmailPlg');
            if (!$user) {
                echo "<script>alert('Silakan login terlebih dahulu'); 
            window.location.href='" . base_url('Login_C') . "';</script>";
                return;
            }
            $sewa = $this->load->model('m_shop/Bayar_M');
            $file = $_FILES['ft_byr'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
                echo "<script>alert('File harus JPG, JPEG, atau PNG'); 
            window.history.back();</script>";
                return;
            }
            if ($file['size'] > 2 * 1024 * 1024) {
                echo "<script>alert('Ukuran file maksimal 2 MB'); 
            window.history.back();</script>";
                return;
            }
            $mime = mime_content_type($file['tmp_name']);
            if (!in_array($mime, ['image/jpeg', 'image/png'])) {
                echo "<script>alert('File yang diunggah bukan gambar yang valid'); 
            window.history.back();</script>";
                return;
            }
            $nama_file = 'BYR_' . uniqid() . '.' . $ext;
            $folder = 'upload/pembayaran/';



            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }
            if (!move_uploaded_file($file['tmp_name'], $folder . $nama_file)) {
                echo "<script>alert('Gagal mengunggah bukti pembayaran'); 
            window.history.back();</script>";
                return;
            }
            $sisa = str_replace(['Rp', ' ', '.'], '', $_POST['nominal']);
            $data = [
                'kode_bayar'  => $sewa->buat_kode_bayar(),
                'tgl_wkt_byr' => date('Y-m-d H:i:s'),
                'ft_byr'      => $nama_file,
                'mtode_byr'   => 'Transfer Bank',
                'jns_byr'     => 'Pelunasan',
                'nominal'     => $sisa,
                'sttus_byr'   => 'Menunggu Verifikasi',
                'tgl_wkt_ver' => null,
                'kode_sewa'   => $kode_sewa
            ];
            if ($sewa->simpanPembayaran($data)) {
                echo "<script>alert('Bukti pembayaran berhasil dikirim'); window.location.href='" . base_url('Bayar_C/daftarPembayaran') . "';</script>";
            } else {
                unlink($folder . $nama_file);
                echo "<script>alert('Gagal menyimpan pembayaran');window.history.back();</script>";
            }
        }

    public function verifikasi_bayar($kode_bayar)
    {
        $sewa = $this->load->model('m_shop/Bayar_M');
        $hasil = $sewa->ver_bayar($kode_bayar);

        if ($hasil) {
            echo "<script>
                alert('Status transaksi berhasil diperbarui!');
                window.location.href = '" .
                    base_url('Sewa_C/data_bayar') . "';
            </script>";
        } else {
            echo "<script>
                alert('Gagal memperbarui status transaksi!');
                window.location.href = '" .
                    base_url('Sewa_C/data_bayar') . "';
            </script>";
        }

        exit;
    }

    // Menampilkan kwitansi pembayaran
    public function kwitansi($kode_bayar)
    {
        // Memanggil model pembayaran
        $bayar = $this->load->model('m_shop/Bayar_M');

        // Mengambil data pembayaran
        $dt['dtkwitansi'] = $bayar->detailKwitansi($kode_bayar);

        // Memeriksa data
        if (empty($dt['dtkwitansi'])) {
            echo "<script>
                alert('Data pembayaran tidak ditemukan!');
                window.history.back();
            </script>";
            exit;
        }

        // Menampilkan halaman kwitansi
        $this->load->view(
            'v_master/kwitansi_view',
            $dt
        );
    }

}