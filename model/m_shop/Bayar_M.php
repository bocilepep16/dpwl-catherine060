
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
            AND sewa.user_plg = penyewa.user_plg
            AND pilih.no_plat = mobil.no_plat
            AND sewa.user_plg = ?
            ORDER BY sewa.kode_sewa DESC
        ");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $hasil;
    }

    
}
