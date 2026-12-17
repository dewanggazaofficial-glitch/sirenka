<?php
class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "db_sirenka";
    public $koneksi;

    public function __construct() {
        $this->koneksi = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->koneksi->connect_error) {
            die("Koneksi database gagal: " . $this->koneksi->connect_error);
        }
    }

    public function query($sql) {
        return $this->koneksi->query($sql);
    }

    public function tampil_data($sql) {
        $hasil = $this->koneksi->query($sql);
        $data = [];
        if ($hasil && $hasil->num_rows > 0) {
            while ($row = $hasil->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function detail_data($sql) {
        $hasil = $this->koneksi->query($sql);
        return ($hasil && $hasil->num_rows > 0) ? $hasil->fetch_assoc() : null;
    }

    public function escape($str) {
        return $this->koneksi->real_escape_string($str);
    }

    public function getWhere ($tabel, $kondisi){
        $potongan = [];
        foreach ($kondisi as $kolom => $nilai){
            $nilai = $this ->escape($nilai);
            $potongan[] = "$kolom= '$nilai' ";
        }
        $sql = "SELECT * FROM $tabel WHERE " . implode(" AND ", $potongan);
    return $this->tampil_data($sql);
    }

    public function cek_bentrok($id_unit, $tgl_mulai, $tgl_selesai) {
        $sql_trx = "SELECT id_transaksi FROM transaksi 
                    WHERE id_unit = '$id_unit' 
                    AND status_sewa IN ('Menunggu Konfirmasi', 'Disetujui', 'Sedang Disewa')
                    AND (tgl_mulai <= '$tgl_selesai' AND tgl_selesai >= '$tgl_mulai')";
        
        $sql_blk = "SELECT id_blokir FROM blokir_jadwal 
                    WHERE id_unit = '$id_unit' 
                    AND (tgl_mulai <= '$tgl_selesai' AND tgl_selesai >= '$tgl_mulai')";

        $ada_trx = $this->koneksi->query($sql_trx)->num_rows;
        $ada_blk = $this->koneksi->query($sql_blk)->num_rows;

        return ($ada_trx > 0 || $ada_blk > 0);
    }
}
?>