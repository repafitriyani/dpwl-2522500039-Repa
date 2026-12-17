<?php 
 
require_once APPPATH . 'models/Dasbor_model.php'; 
 
class Laporan_controller extends Controller 
{ 
  private Dasbor_model $model; 
 
  public function __construct() 
  { 
    require_once APPPATH . 'helpers/auth_helper.php'; 

     $this->model = new Dasbor_model(); 
  } 
 
  public function sewa(): void 
  { 
    require_admin_login(); 
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') { 
      http_response_code(405); 
      header('Allow: GET'); 
      exit('Metode permintaan tidak diizinkan.'); 
    } 
 
    $zonaWaktu = new DateTimeZone('Asia/Jakarta'); 
    $hariIni = new DateTimeImmutable('today', $zonaWaktu); 
    $awalBulan = $hariIni->modify('first day of this month'); 
    $mulaiInput = $_GET['tanggal_mulai'] ?? $awalBulan->format('Y-m-d'); 
    $selesaiInput = $_GET['tanggal_selesai'] ?? $hariIni->format('Y-m-d'); 
    $filter = [ 
      'tanggal_mulai' => is_string($mulaiInput) ? trim($mulaiInput) : '', 
      'tanggal_selesai' => is_string($selesaiInput) ? trim($selesaiInput) : '' 
    ]; 
 
    $tanggalMulai = $this->validasiTanggal($filter['tanggal_mulai']); 
    $tanggalSelesai = $this->validasiTanggal($filter['tanggal_selesai']); 
    $errors = []; 
    if ($tanggalMulai === null) $errors[] = 'Tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.'; 
    if ($tanggalSelesai === null) $errors[] = 'Tanggal selesai tidak valid. Gunakan format YYYY-MM-DD.'; 
    if ($tanggalMulai !== null && $tanggalSelesai !== null && $tanggalMulai > $tanggalSelesai) { 
      $errors[] = 'Tanggal mulai tidak boleh melebihi tanggal selesai.'; 
    } 
 
    $laporan = []; 
    if ($errors === []) { 
      try { 
        $laporan = $this->model->getLaporanTransaksi( 
          $tanggalMulai->format('Y-m-d'), 
          $tanggalSelesai->format('Y-m-d') 
        ); 
      } catch (Throwable $e) { 
        error_log('Laporan sewa P14: ' . $e->getMessage()); 
        $errors[] = 'Laporan sewa gagal diproses. Periksa koneksi dan struktur basis data.'; 
      } 
    } 
 
    // Rekapitulasi dihitung dari baris laporan yang sama agar konsisten 
    // dengan transaksi yang ditampilkan setelah filter periode diterapkan. 
    $totalPembayaranSewa = 0.0; 
    $totalDenda = 0.0; 
    if ($errors === []) { 
      foreach ($laporan as $baris) { 
        $totalPembayaranSewa += (float) ($baris['total_pembayaran_valid'] ?? 0); 
        $totalDenda += (float) ($baris['total_denda'] ?? 0); 
      } 
    } 
 
    $this->view('admin/laporan_sewa', [ 
      'username' => (string) $_SESSION['admin_username'], 
      'filter' => $filter, 
      'errors' => $errors, 
      'laporan' => $laporan, 
      'total_pembayaran_sewa' => $totalPembayaranSewa, 
      'total_denda' => $totalDenda 
    ]); 
  } 
 
  private function validasiTanggal(string $nilai): ?DateTimeImmutable 
  { 
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) return null; 
    $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $nilai, new DateTimeZone('Asia/Jakarta')); 
    $kesalahan = DateTimeImmutable::getLastErrors(); 
    if ($tanggal === false || ($kesalahan !== false && ($kesalahan['warning_count'] > 0 || 
$kesalahan['error_count'] > 0)) || $tanggal->format('Y-m-d') !== $nilai) return null; 
    return $tanggal; 

 } 
} 

