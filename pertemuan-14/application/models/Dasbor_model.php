<?php 
 
class Dasbor_model 
{ 
  private mysqli $db; 
 
  public function __construct() 

 { 
    global $db; 
 
    if (!$db instanceof mysqli) { 
      throw new RuntimeException('Koneksi basis data tidak tersedia.'); 
    } 
 
    $this->db = $db; 
  } 
 
  /** 
   * Menjalankan prepared statement dan mengembalikan satu baris hasil. 
   */ 
  private function ambilSatuBaris(string $sql, string $tipe, array $parameter): array 
  { 
    $stmt = $this->db->prepare($sql); 
 
    if (!$stmt) { 
      throw new RuntimeException('Query ringkasan dasbor gagal disiapkan.'); 
    } 
 
    if ($tipe !== '') { 
      $argumen = [$tipe]; 
      foreach ($parameter as $indeks => &$nilai) { 
        $argumen[] = &$nilai; 
      } 
      unset($nilai); 
      call_user_func_array([$stmt, 'bind_param'], $argumen); 
    } 
 
    if (!$stmt->execute()) { 
      $stmt->close(); 
      throw new RuntimeException('Data ringkasan dasbor gagal diambil.'); 
    } 
 
    $hasil = $stmt->get_result()->fetch_assoc() ?: []; 
    $stmt->close(); 
 
    return $hasil; 
  } 
 
  /** 
   * Menjalankan prepared statement dan mengembalikan seluruh baris hasil. 
   */ 
  private function ambilSemuaBaris(string $sql, string $tipe, array $parameter): array 
  { 
    $stmt = $this->db->prepare($sql); 
 
    if (!$stmt) { 
      throw new RuntimeException('Query laporan dasbor gagal disiapkan.'); 
    } 
 
    if ($tipe !== '') { 
      $argumen = [$tipe]; 
      foreach ($parameter as $indeks => &$nilai) { 
        $argumen[] = &$nilai; 
      } 
      unset($nilai); 
      call_user_func_array([$stmt, 'bind_param'], $argumen); 
    } 
 
    if (!$stmt->execute()) { 
      $stmt->close(); 
      throw new RuntimeException('Data laporan dasbor gagal diambil.'); 
    } 
 
    $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); 
    $stmt->close(); 
 
    return $hasil; 
  } 
 
  /**
 * Mengambil indikator dashboard berdasarkan periode masing-masing sumber. 
   * Transaksi, kendaraan, transaksi selesai, dan denda mengikuti t_sewa.tgl_mulai. 
   * Pembayaran mengikuti t_bayar.tgl_wkt_byr. 
   */ 
  public function getRingkasan(string $tanggalMulai, string $tanggalSelesai): array 
  { 
    $sql = "SELECT 
      ( 
        SELECT COUNT(*) 
        FROM t_sewa s 
        WHERE s.tgl_mulai BETWEEN ? AND ? 
      ) AS total_transaksi, 
      ( 
        SELECT COUNT(*) 
        FROM t_pilih tp 
        INNER JOIN t_sewa s ON s.kode_sewa = tp.kode_sewa 
        WHERE s.tgl_mulai BETWEEN ? AND ? 
      ) AS total_kendaraan_disewa, 
      ( 
        SELECT COUNT(*) 
        FROM t_bayar b 
        WHERE b.sttus_byr = 'valid' 
          AND b.tgl_wkt_byr >= ? 
          AND b.tgl_wkt_byr < DATE_ADD(?, INTERVAL 1 DAY) 
      ) AS total_pembayaran_valid, 
      ( 
        SELECT COALESCE(SUM(b.nominal), 0) 
        FROM t_bayar b 
        WHERE b.sttus_byr = 'valid' 
          AND b.tgl_wkt_byr >= ? 
          AND b.tgl_wkt_byr < DATE_ADD(?, INTERVAL 1 DAY) 
      ) AS nominal_pembayaran_valid, 
      ( 
        SELECT COUNT(*) 
        FROM t_sewa s 
        WHERE s.status_sewa = 'selesai' 
          AND s.tgl_mulai BETWEEN ? AND ? 
      ) AS total_transaksi_selesai, 
      ( 
        SELECT COUNT(*) 
        FROM t_denda d 
        INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali 
        INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar 
        INNER JOIN t_sewa s ON s.kode_sewa = b.kode_sewa 
        WHERE s.tgl_mulai BETWEEN ? AND ? 
      ) AS total_denda"; 
 
    $parameter = [ 
      $tanggalMulai, 
      $tanggalSelesai, 
      $tanggalMulai, 
      $tanggalSelesai, 
      $tanggalMulai, 
      $tanggalSelesai, 
      $tanggalMulai, 
      $tanggalSelesai, 
      $tanggalMulai, 
      $tanggalSelesai, 
      $tanggalMulai, 
      $tanggalSelesai 
    ]; 
 
    return $this->ambilSatuBaris($sql, str_repeat('s', count($parameter)), $parameter); 
  } 
 
  /** Menghitung transaksi berdasarkan status sewa pada tanggal mulai. */ 
  public function getTransaksiPerStatus(string $tanggalMulai, string $tanggalSelesai): array 
  { 
    $sql = "SELECT s.status_sewa, COUNT(*) AS jumlah 
      FROM t_sewa s 
      WHERE s.tgl_mulai BETWEEN ? AND ? 
      GROUP BY s.status_sewa 
      ORDER BY s.status_sewa ASC"; 

       return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]); 
  } 
 
  /** Mengelompokkan transaksi per bulan berdasarkan tanggal mulai sewa. */ 
  public function getTransaksiPerPeriode(string $tanggalMulai, string $tanggalSelesai): array 
  { 
    $sql = "SELECT 
        DATE_FORMAT(s.tgl_mulai, '%Y-%m') AS periode, 
        COUNT(*) AS jumlah 
      FROM t_sewa s 
      WHERE s.tgl_mulai BETWEEN ? AND ? 
      GROUP BY DATE_FORMAT(s.tgl_mulai, '%Y-%m') 
      ORDER BY periode ASC"; 
 
    return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]); 
  } 
 
  /** Mengelompokkan pembayaran valid per bulan berdasarkan waktu pembayaran. */ 
  public function getPembayaranPerPeriode(string $tanggalMulai, string $tanggalSelesai): array 
  { 
    $sql = "SELECT 
        DATE_FORMAT(b.tgl_wkt_byr, '%Y-%m') AS periode, 
        COUNT(*) AS jumlah_pembayaran, 
        COALESCE(SUM(b.nominal), 0) AS nominal_pembayaran 
      FROM t_bayar b 
      WHERE b.sttus_byr = 'valid' 
        AND b.tgl_wkt_byr >= ? 
        AND b.tgl_wkt_byr < DATE_ADD(?, INTERVAL 1 DAY) 
      GROUP BY DATE_FORMAT(b.tgl_wkt_byr, '%Y-%m') 
      ORDER BY periode ASC"; 
 
    return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]); 
  } 
 
  /** 
   * Mengambil laporan transaksi satu baris per transaksi. 
   * Agregasi detail kendaraan, pembayaran, dan denda menggunakan subquery 
   * terpisah agar relasi one-to-many tidak menggandakan nilai agregat. 
   */ 
  public function getLaporanTransaksi(string $tanggalMulai, string $tanggalSelesai): array 
  { 
    $sql = "SELECT 
        s.kode_sewa, 
        s.tgl_mulai, 
        s.tgl_selesai, 
        s.wkt_ambil, 
        s.status_sewa, 
        s.user_plg, 
        p.nm_lngkp, 
        ( 
          SELECT COUNT(*) 
          FROM t_pilih tp 
          WHERE tp.kode_sewa = s.kode_sewa 
        ) AS jumlah_kendaraan, 
        ( 
          SELECT COALESCE(SUM(b.nominal), 0) 
          FROM t_bayar b 
          WHERE b.kode_sewa = s.kode_sewa 
            AND b.sttus_byr = 'valid' 
        ) AS total_pembayaran_valid, 
        ( 
          SELECT COALESCE(SUM(d.telat_jam * d.tarif_per_jam), 0) 
          FROM t_denda d 
          INNER JOIN t_kembali k ON k.kode_kembali = d.kode_kembali 
          INNER JOIN t_bayar b ON b.kode_bayar = k.kode_bayar 
          WHERE b.kode_sewa = s.kode_sewa 
        ) AS total_denda 
      FROM t_sewa s 
      INNER JOIN t_penyewa p ON p.user_plg = s.user_plg 
      WHERE s.tgl_mulai BETWEEN ? AND ? 
      ORDER BY s.tgl_mulai DESC, s.kode_sewa DESC"; 

       return $this->ambilSemuaBaris($sql, 'ss', [$tanggalMulai, $tanggalSelesai]); 
  } 
}
      

