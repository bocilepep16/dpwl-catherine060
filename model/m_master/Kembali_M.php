<?php
class Kembali_M extends Model
{
    public function daftar_kembali()
    {
        $sql = "SELECT s.kode_sewa, s.tgl_mulai, s.tgl_selesai, s.status_sewa, p.nm_lngkp, p.no_hp,
        GROUP_CONCAT(DISTINCT CONCAT(m.no_plat, ' - ', m.nm_mobil) SEPARATOR '<br>') AS daftar_mobil,
        b.kode_bayar, b.status_byr, b.jns_byr, k.kode_kembali, k.tgl_wkt_blk, k.stts_blk FROM sewa s
        JOIN penyewa p ON s.user_plg = p.user_plg
        JOIN pilih pi ON s.kode_sewa = pi.kode_sewa
        JOIN mobil m ON pi.no_plat = m.no_plat
        LEFT JOIN bayar b ON s.kode_sewa = b.kode_sewa AND b.jns_byr = 'Pelunasan'
        LEFT JOIN kembali k ON b.kode_bayar = k.kode_bayar WHERE s.status_sewa = 'Lunas'
        GROUP BY s.kode_sewa, s.tgl_mulai, s.tgl_selesai, s.status_sewa, p.nm_lngkp, p.no_hp, b.kode_bayar,
        b.status_byr, b.jns_byr, k.kode_kembali, k.tgl_wkt_blk, k.stts_blk ORDER BY s.tgl_selesai DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();
        return $hasil;
    }
}
