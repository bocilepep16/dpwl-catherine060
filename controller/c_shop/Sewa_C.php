<?php
class Sewa_C extends Controller
{
    public function simpan($no_plat)
    {
        // Ambil email pelanggan dari session
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.history.back();
            </script>";
            exit;
        }

        $sewa = $this->load->model('m_shop/Sewa_M');
        $kode = $sewa->CekTransaksi($email);
        if (!$kode) {
            $kode = $sewa->buat_kode_sewa();
        // HEADER: Tabel sewa
        $data_sewa = [
            'kode_sewa'   => $kode,
            'tgl_mulai'   => date('Y-m-d'),
            'tgl_selesai' => date('Y-m-d'),
            'status_sewa' => 'Keranjang',
            'user_plg060'    => $email
        ];
        $hasil = $sewa->simpan($data_sewa);
        }

        //Cek keberadaan data mobil
        $cekdata = $sewa->CekDataPilih($kode, $no_plat);
        if (!$cekdata) {
          // Data detail
          $hrgmobil = $this->load->model('m_master/Mobil_M');
          $ambilhrg = $hrgmobil->getMobilByPlat($no_plat);
          $data_pilih = [
              'kode_sewa' => $kode,
              'no_plat'   => $no_plat,
              'hrg_sewa'  => $ambilhrg['hrg_hari'],
              'n_hari'    => 0
          ];
          $dtpilih = $sewa->simpandetail($data_pilih);
        } else {
            echo "<script>
                alert('Mobil Sudah dipilih..!');
                window.location.href = '" . base_url('shopping') . "';
            </script>";
            exit;
        }

        if ($dtpilih !== false) {
            echo "<script>
        alert('Mobil berhasil dimasukkan ke keranjang!');
        window.location.href = '" . base_url('shopping') . "';
    </script>";
            exit;
        } else {
            echo "<script>
        alert('Gagal menyimpan data penyewaan!');
        window.history.back();
    </script>";
            exit;
        }
    }

    public function keranjang()
    {
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            echo "<script>
                alert('Silakan login terlebih dahulu!');
                window.location = '" . base_url('login') . "';
            </script>";
                exit;
        }
        $sewa = $this->load->model('m_shop/Sewa_M');
        $datakeranjang = $sewa->DtKeranjang($email);
        $data = [
            'datakeranjang' => $datakeranjang
        ];
        $cekdata = $this->load->model('m_shop/Sewa_M'); // Cari data keranjang
        $dt['dtkeranjang'] = $cekdata->DataKeranjang($this->session->userdata('EmailPlg'));
        $data['pesan'] = $this->session->set_flashdata('pesan');
        $this->load->view('layoutshop/headerShop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/keranjang_view', $data);
        $this->load->view('layoutshop/footershop');
    }

    public function hapus($parameter)
    {
        $data = explode('|', $parameter);
        $no_plat = $data[0];
        $kode_sewa = $data[1];
        $mobil = $this->load->model('m_shop/Sewa_M');
        $hapus = $mobil->HapusDtKeranjang($no_plat, $kode_sewa);
        if ($hapus) {
            echo "<script>alert('Data mobil di keranjang berhasil dihapus!');
            window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        } else {
            echo "<script>alert('Data mobil di keranjang gagal dihapus!');window.history.back();</script>";
        }
    }

    public function updatekeranjang()
    {
        $kode_sewa   = $_POST['kode_sewa'] ?? '';
        $tgl_mulai   = $_POST['tgl_mulai'] ?? '';
        $tgl_selesai = $_POST['tgl_selesai'] ?? '';
        $jam_ambil   = $_POST['jam_ambil'] ?? '';

        // Validasi format tanggal
        $mulai = DateTime::createFromFormat('!Y-m-d', $tgl_mulai);
        $selesai = DateTime::createFromFormat('!Y-m-d', $tgl_selesai);

        if (
            !$mulai ||
            !$selesai ||
            $mulai->format('Y-m-d') !== $tgl_mulai ||
            $selesai->format('Y-m-d') !== $tgl_selesai ||
            $selesai < $mulai ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $jam_ambil)
        ) {
            $this->session->set_flashdata(
                'pesan',
                'Tanggal atau jam tidak valid!'
            );

            redirect('Sewa_C/keranjang');
            exit;
        }
        // Hitung durasi sewa
        $n_hari = max(1, $mulai->diff($selesai)->days);
        // Tanggal pengambilan mengikuti tanggal mulai
        $wkt_ambil = $tgl_mulai . ' ' . $jam_ambil . ':00';
        $model = $this->load->model('m_shop/Sewa_M');
        $data = [
            'kode_sewa'   => $kode_sewa,
            'tgl_mulai'   => $tgl_mulai,
            'tgl_selesai' => $tgl_selesai,
            'wkt_ambil'   => $wkt_ambil,
            'n_hari'      => $n_hari
        ];
        $hasil = $model->UpdateKeranjang($data);
        if ($hasil) {
            $this->session->set_flashdata(
                'pesan',
                'Keranjang berhasil diperbarui!'
            );
        } else {
            $this->session->set_flashdata(
                'pesan',
                'Keranjang gagal diperbarui!'
            );
        }
        redirect('Sewa_C/keranjang');
    }

    public function checkout($kode_sewa)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        // Ambil data checkout
        $dt['dtcheckout'] = $model->datacheckout($kode_sewa);
        // Periksa apakah data ditemukan
        if (empty($dt['dtcheckout'])) {
            echo "<script>
                alert('Data transaksi tidak ditemukan!');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
            exit;
        }
        // Ambil data transaksi pertama
        $sewa = $dt['dtcheckout'][0];
        $dt['kode_sewa']   = $sewa['kode_sewa'];
        $dt['tgl_mulai']   = $sewa['tgl_mulai'];
        $dt['tgl_selesai'] = $sewa['tgl_selesai'];
        $dt['wkt_ambil']   = $sewa['wkt_ambil'];
        // Hitung total pembayaran
        $total_sewa = 0;
        foreach ($dt['dtcheckout'] as $m) {
            $subtotal = $m['hrg_sewa'] * $m['n_hari'];
            $total_sewa += $subtotal;
        }
        
        $dt['total_sewa'] = $total_sewa;
        $dt['dp'] = $total_sewa * 0.30;
        $dt['sisa'] = $total_sewa - $dt['dp'];
        // Ambil data keranjang
        $dt['dtkeranjang'] = $model->DataKeranjang(
            $this->session->userdata('EmailPlg')
        );

        // Tampilkan halaman
        $this->load->view('layoutshop/headershop', $dt);
        $this->load->view('layoutshop/menushop');
        $this->load->view('v_master_shop/checkout_view', $dt);
        $this->load->view('layoutshop/footershop');
    }

    public function checkout_keranjang()
    {
        // Ambil email pelanggan dari session
        $email = $this->session->userdata('EmailPlg');
        if (!$email) {
            redirect('login');
            exit;
        }
        // Ambil model penyewaan
        $model = $this->load->model('m_shop/Sewa_M');
        // Cari kode transaksi pelanggan
        $kode_sewa = $model->CekTransaksi($email);
        if (!$kode_sewa) {
            echo "<script>
                alert('Keranjang masih kosong!');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
            exit;
        }
        // Arahkan ke halaman checkout
        redirect('Sewa_C/checkout/' . $kode_sewa);
    }

    public function ajukantransaksi($kode_sewa = null)
    {
        $model = $this->load->model('m_shop/Sewa_M');
        $hasil = $model->ajukantransaksi($kode_sewa);
        if ($hasil) {
            echo "<script>
                alert('Transaksi berhasil diajukan. Silakan lanjutkan pembayaran DP 30% dari total Pembayaran...');
                window.location.href = '" . base_url('Shopping') . "';
            </script>";
        } else {
            echo "<script>
                alert('Pengajuan transaksi gagal.');
                window.location.href = '" . base_url('Sewa_C/keranjang') . "';
            </script>";
        }
    }

    public function data_sewa()
    {
        if (empty($this->session->userdata('emailuser'))) {
            redirect('Login_C/index');
            exit();
        }
        $sewa = $this->load->model('m_shop/Sewa_M');
        $data['dtsewa'] = $sewa->datasewa();
        $data['psn'] = '';
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('v_master/data_sewaview', $data);
        $this->load->view('layout/footer');
    }

    // Proses Verifikasi
    public function verifikasi($kode_sewa)
    {
        $sewa = $this->load->model('m_shop/Sewa_M');
        $hasil = $sewa->verifikasi($kode_sewa);
        if ($hasil) {
            $this->session->set_flashdata(
                'pesan',
                'Transaksi berhasil diverifikasi!'
            );
        } else {
            $this->session->set_flashdata(
                'pesan',
                'Verifikasi transaksi gagal!'
            );
        }
        redirect('Sewa_C/data_sewa');
        exit();
    }

    // Proses Batal Verifikasi
    public function batalverifikasi($kode_sewa)
    {
        $sewa = $this->load->model('m_shop/Sewa_M');
        $hasil = $sewa->batalverifikasi($kode_sewa);
        if ($hasil) {
            $this->session->set_flashdata('pesan', 'Verifikasi berhasil dibatalkan!');
        } else {
            $this->session->set_flashdata('pesan', 'Batal verifikasi gagal!');
        }
        redirect('Sewa_C/data_sewa');
        exit();
    }

    public function data_bayar()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $model = $this->load->model('m_shop/Sewa_M');
        $dt['dtbayar'] = $model->databayar();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/databayar_view', $dt);
        $this->load->view('layout/footer');
    }

}



