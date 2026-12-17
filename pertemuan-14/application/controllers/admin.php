<?php 
 
require_once APPPATH . 'models/Dasbor_model.php'; 
 
class Admin extends Controller 
{ 
  private Dasbor_model $dasborModel; 
 
  public function __construct() 
  { 
    require_once APPPATH . 'helpers/auth_helper.php'; 
    $this->dasborModel = new Dasbor_model(); 
  } 
 
  public function index(): void 
  { 
    require_admin_login(); 
    $this->wajibMetode('GET'); 
 
    $zonaWaktu = new DateTimeZone('Asia/Jakarta'); 
    $hariIni = new DateTimeImmutable('today', $zonaWaktu); 
    $awalBulan = $hariIni->modify('first day of this month'); 
    $tanggalMulaiInput = $_GET['tanggal_mulai'] ?? $awalBulan->format('Y-m-d'); 
    $tanggalSelesaiInput = $_GET['tanggal_selesai'] ?? $hariIni->format('Y-m-d'); 
    $filter = [ 
      'tanggal_mulai' => is_string($tanggalMulaiInput) ? trim($tanggalMulaiInput) : '', 
      'tanggal_selesai' => is_string($tanggalSelesaiInput) ? trim($tanggalSelesaiInput) : '' 
    ]; 
 
    $errors = []; 

     $tanggalMulai = $this->validasiTanggal($filter['tanggal_mulai']); 
    $tanggalSelesai = $this->validasiTanggal($filter['tanggal_selesai']); 
 
    if ($tanggalMulai === null) { 
      $errors[] = 'Tanggal mulai tidak valid. Gunakan format YYYY-MM-DD.'; 
    } 
    if ($tanggalSelesai === null) { 
      $errors[] = 'Tanggal selesai tidak valid. Gunakan format YYYY-MM-DD.'; 
    } 
    if ($tanggalMulai !== null && $tanggalSelesai !== null && $tanggalMulai > $tanggalSelesai) { 
      $errors[] = 'Tanggal mulai tidak boleh melebihi tanggal selesai.'; 
    } 
 
    $data = [ 
      'username' => (string) $_SESSION['admin_username'], 
      'filter' => $filter, 
      'errors' => $errors, 
      'ringkasan' => [], 
      'transaksiPerStatus' => [], 
      'transaksiPerPeriode' => [], 
      'pembayaranPerPeriode' => [] 
    ]; 
 
    if ($errors === []) { 
      try { 
        $mulai = $tanggalMulai->format('Y-m-d'); 
        $selesai = $tanggalSelesai->format('Y-m-d'); 
        $data['ringkasan'] = $this->dasborModel->getRingkasan($mulai, $selesai); 
        $data['transaksiPerStatus'] = $this->dasborModel->getTransaksiPerStatus($mulai, $selesai); 
        $data['transaksiPerPeriode'] = $this->dasborModel->getTransaksiPerPeriode($mulai, $selesai); 
        $data['pembayaranPerPeriode'] = $this->dasborModel->getPembayaranPerPeriode($mulai, $selesai); 
      } catch (Throwable $e) { 
        error_log('Dashboard P14: ' . $e->getMessage()); 
        $data['errors'][] = 'Data dasbor gagal diproses. Periksa koneksi dan struktur basis data.'; 
      } 
    } 
    $this->view('admin/index', $data); 
  } 
 
  private function validasiTanggal(string $nilai): ?DateTimeImmutable 
  { 
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nilai)) { 
      return null; 
    } 
    $tanggal = DateTimeImmutable::createFromFormat('!Y-m-d', $nilai, new DateTimeZone('Asia/Jakarta')); 
    $kesalahan = DateTimeImmutable::getLastErrors(); 
    if ( 
      $tanggal === false || 
      ($kesalahan !== false && ($kesalahan['warning_count'] > 0 || $kesalahan['error_count'] > 0)) || 
      $tanggal->format('Y-m-d') !== $nilai 
    ) { 
      return null; 
    } 
    return $tanggal; 
  } 
 
  private function wajibMetode(string $metode): void 
  { 
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== $metode) { 
      http_response_code(405); 
      header('Allow: ' . $metode); 
      exit('Metode permintaan tidak diizinkan.'); 
    } 
  } 
} 
