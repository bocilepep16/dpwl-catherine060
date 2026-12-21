<?php
class Kembali_M extends Model
{
    public function daftar_kembali()
    {
        $sql = "SELECT
                    s.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.status_sewa,
                    p.nm_lngkp060,
                    p.no_hp060,

                    GROUP_CONCAT(
                        DISTINCT CONCAT(m.no_plat, ' - ', m.nm_mobil)
                        SEPARATOR '<br>'
                    ) AS daftar_mobil,

                    b.kode_bayar,
                    b.sttus_byr,
                    b.jns_byr,

                    k.kode_kembali,
                    k.tgl_wkt_blk,
                    k.stts_blk

                FROM sewa s

                JOIN penyewa p
                    ON s.user_plg060 = p.user_plg060

                JOIN pilih pi
                    ON s.kode_sewa = pi.kode_sewa

                JOIN mobil m
                    ON pi.no_plat = m.no_plat

                JOIN bayar b
                    ON s.kode_sewa = b.kode_sewa

                LEFT JOIN kembali k
                    ON b.kode_bayar = k.kode_bayar

                WHERE b.jns_byr = 'Pelunasan'
                AND b.sttus_byr = 'Terverifikasi'

                GROUP BY
                    s.kode_sewa,
                    s.tgl_mulai,
                    s.tgl_selesai,
                    s.status_sewa,
                    p.nm_lngkp060,
                    p.no_hp060,
                    b.kode_bayar,
                    b.sttus_byr,
                    b.jns_byr,
                    k.kode_kembali,
                    k.tgl_wkt_blk,
                    k.stts_blk

                ORDER BY s.tgl_selesai DESC";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            die("Query gagal: " . $this->db->error);
        }

        $stmt->execute();

        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();
        return $hasil;
    }
}
