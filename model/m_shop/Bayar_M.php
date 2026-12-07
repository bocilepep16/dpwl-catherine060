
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

    // Simpan pembayaran dan ubah status sewa menjadi DP
    public function simpanPembayaran($data)
    {
        // Mulai transaksi database
        $this->db->begin_transaction();

        // Simpan data pembayaran
        $stmt = $this->db->prepare("
            INSERT INTO bayar
            (kode_bayar, tgl_wkt_byr, ft_byr, mtode_byr, jns_byr, nominal,
                sttus_byr, tgl_wkt_ver, kode_sewa)
            VALUES (?, ?, ?, ?, ?, ?, ?, NULL, ?)
        ");
        if (!$stmt) {
            $this->db->rollback();
            return false;
        }
        $stmt->bind_param(
            "sssssdss",
            $data['kode_bayar'],
            $data['tgl_wkt_byr'],
            $data['ft_byr'],
            $data['mtode_byr'],
            $data['jns_byr'],
            $data['nominal'],
            $data['sttus_byr'],
            $data['kode_sewa']
        );
        if (!$stmt->execute()) {
            $stmt->close();
            $this->db->rollback();
            return false;
        }
        $stmt->close();
        // Update status sewa menjadi DP
        $update = $this->db->prepare("
            UPDATE sewa
            SET status_sewa = 'DP'
            WHERE kode_sewa = ?
            AND status_sewa = 'Verifikasi'
        ");
        if (!$update) {
            $this->db->rollback();
            return false;
        }
        $update->bind_param("s", $data['kode_sewa']);
        if (!$update->execute() || $update->affected_rows < 1) {
            $update->close();
            $this->db->rollback();
            return false;
        }
        $update->close();
        // Simpan seluruh perubahan
        $this->db->commit();
        return true;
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
}
