
<?php

class Bayar_M extends Model
{
    // Mengambil daftar pembayaran pelanggan
    public function daftarPembayaran($email)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM sewa, pilih, penyewa, mobil
            WHERE sewa.kode_sewa = pilih.kode_sewa
            AND sewa.user_plg060 = penyewa.user_plg060
            AND pilih.no_plat = mobil.no_plat
            AND sewa.user_plg060 = ?
            ORDER BY sewa.kode_sewa DESC
        ");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    public function buat_kode_bayar()
    {
        $sql = "SELECT MAX(CAST(SUBSTRING(kode_bayar, 3) AS UNSIGNED)) AS nomor
                FROM bayar";
        $hasil = $this->db->query($sql);
        $data = $hasil->fetch_assoc();
        $nomor = ($data['nomor'] ?? 0) + 1;
        return 'BY' . str_pad($nomor, 5, '0', STR_PAD_LEFT);
    }

    // Mengambil data transaksi berdasarkan pelanggan dan kode sewa
    public function databyr($email, $kode_sewa)
    {
        $stmt = $this->db->prepare("
            SELECT *
            FROM sewa
            JOIN pilih ON sewa.kode_sewa = pilih.kode_sewa
            JOIN penyewa ON sewa.user_plg060 = penyewa.user_plg060
            JOIN mobil ON pilih.no_plat = mobil.no_plat
            WHERE sewa.user_plg060 = ?
            AND sewa.kode_sewa = ?
        ");

        $stmt->bind_param("ss", $email, $kode_sewa);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $hasil;
    }
    
    public function simpanPembayaran($data)
    {
        // Simpan pembayaran ke tabel bayar
        $stmt = $this->db->prepare("
            INSERT INTO bayar
            (
                kode_bayar,
                tgl_wkt_byr,
                ft_byr,
                mtode_byr,
                jns_byr,
                nominal,
                sttus_byr,
                tgl_wkt_ver,
                kode_sewa
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param(
            "sssssdsss",
            $data['kode_bayar'],
            $data['tgl_wkt_byr'],
            $data['ft_byr'],
            $data['mtode_byr'],
            $data['jns_byr'],
            $data['nominal'],
            $data['sttus_byr'],
            $data['tgl_wkt_ver'],
            $data['kode_sewa']
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }


    // Mengecek apakah transaksi sudah memiliki pembayaran
    public function cekPembayaran($kode_sewa)
    {
        $stmt = $this->db->prepare("
            SELECT kode_bayar
            FROM bayar
            WHERE kode_sewa = ?
            LIMIT 1
        ");
        $stmt->bind_param("s", $kode_sewa);
        $stmt->execute();
        $hasil = $stmt->get_result()->num_rows;
        $stmt->close();
        return $hasil > 0;
    }

    // Mengambil status pembayaran berdasarkan kode sewa
    public function statusPembayaran($kode_sewa)
    {
        $stmt = $this->db->prepare("
            SELECT jns_byr, sttus_byr
            FROM bayar
            WHERE kode_sewa = ?
            ORDER BY tgl_wkt_byr DESC
            LIMIT 1
        ");

        $stmt->bind_param("s", $kode_sewa);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$hasil) {
            return null;
        }
        $jenis = strtolower(trim($hasil['jns_byr']));
        $status = strtolower(trim($hasil['sttus_byr']));

        // Pembayaran sudah diverifikasi admin
        // Mendukung status lama Lunas dan status baru Lunas
        if (
            $status == 'terverifikasi' ||
            $status == 'lunas'
        ) {
            if ($jenis == 'dp') {
                return [
                    'status_tampilan' => 'DP - Lunas',
                    'status_aksi' => 'DP'
                ];
            }

            if ($jenis == 'pelunasan') {
                return [
                    'status_tampilan' => 'Lunas',
                    'status_aksi' => 'Lunas'
                ];
            }
        }

        // Pembayaran masih menunggu verifikasi
        if ($status == 'menunggu verifikasi') {

            return [
                'status_tampilan' => strtoupper($jenis) .
                    ' - Menunggu Verifikasi',
                'status_aksi' => 'Menunggu Verifikasi'
            ];
        }

        // Pembayaran ditolak
        if ($status == 'ditolak') {

            return [
                'status_tampilan' => strtoupper($jenis) .
                    ' - Ditolak',
                'status_aksi' => 'Ditolak'
            ];
        }

        return [
            'status_tampilan' => $hasil['sttus_byr'],
            'status_aksi' => 'Menunggu Verifikasi'
        ];
    }


    public function ver_bayar($kode_bayar)
    {
        // Memulai transaksi database
        $this->db->begin_transaction();

        // Update status pembayaran
        $stmt = $this->db->prepare("
            UPDATE bayar
            SET sttus_byr = 'Lunas',
                tgl_wkt_ver = NOW()
            WHERE kode_bayar = ?
            AND sttus_byr = 'Menunggu Verifikasi'
        ");
        if (!$stmt) {
            $this->db->rollback();
            return false;
        }
        $stmt->bind_param("s", $kode_bayar);
        if (!$stmt->execute() || $stmt->affected_rows < 1) {
            $stmt->close();
            $this->db->rollback();
            return false;
        }
        $stmt->close();
        // Ubah status mobil menjadi Disewa
        // Hanya jika pembayaran yang diverifikasi adalah DP
        $stmt1 = $this->db->prepare("
            UPDATE mobil m
            INNER JOIN pilih p
                ON m.no_plat = p.no_plat
            INNER JOIN bayar b
                ON p.kode_sewa = b.kode_sewa
            SET m.status_unit = 'Disewa'
            WHERE b.kode_bayar = ?
            AND b.jns_byr = 'DP'
            AND b.sttus_byr = 'Lunas'
        ");

        if (!$stmt1) {
            $this->db->rollback();
            return false;
        }

        $stmt1->bind_param("s", $kode_bayar);
        if (!$stmt1->execute()) {
            $stmt1->close();
            $this->db->rollback();
            return false;
        }
        $stmt1->close();
        // Simpan seluruh perubahan
        $this->db->commit();
        return true;
    }

    // Mengambil data pembayaran untuk kwitansi
    public function detailKwitansi($kode_bayar)
    {
        $stmt = $this->db->prepare("
            SELECT
                b.kode_bayar,
                b.kode_sewa,
                b.tgl_wkt_byr,
                b.mtode_byr,
                b.jns_byr,
                b.nominal,
                p.nm_lngkp060,
                pi.no_plat,
                m.nm_mobil,
                m.transmisi
            FROM bayar b
            LEFT JOIN sewa s
                ON b.kode_sewa = s.kode_sewa
            LEFT JOIN penyewa p
                ON s.user_plg060 = p.user_plg060
            LEFT JOIN pilih pi
                ON b.kode_sewa = pi.kode_sewa
            LEFT JOIN mobil m
                ON pi.no_plat = m.no_plat
            WHERE b.kode_bayar = ?
            ORDER BY pi.no_plat ASC
        ");

        if (!$stmt) {
            die("Kesalahan SQL: " . $this->db->error);
        }
        $stmt->bind_param("s", $kode_bayar);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

}
