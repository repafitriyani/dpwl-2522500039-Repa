<?php 
require APPPATH . '/views/templates/header.php'; 
?> 
<script src="<?= htmlspecialchars($adminlte_url . 'bower_components/chart.js/Chart.js', ENT_QUOTES, 'UTF
8') ?>"></script> 
<?php 

require APPPATH . '/views/templates/sidebar.php'; 
$ringkasan = $ringkasan ?? []; 
$errors = $errors ?? []; 
$filter = $filter ?? ['tanggal_mulai' => '', 'tanggal_selesai' => '']; 
$transaksiPerStatus = $transaksiPerStatus ?? []; 
$labelStatus = array_map(static fn(array $baris): string => (string) $baris['status_sewa'], 
$transaksiPerStatus); 
$nilaiStatus = array_map(static fn(array $baris): int => (int) $baris['jumlah'], $transaksiPerStatus); 
$paletStatus = [ 
  ['fill' => 'rgba(0,166,90,0.78)', 'stroke' => '#008d4c'], 
  ['fill' => 'rgba(243,156,18,0.78)', 'stroke' => '#e08e0b'], 
  ['fill' => 'rgba(221,75,57,0.78)', 'stroke' => '#d73925'], 
  ['fill' => 'rgba(96,92,168,0.78)', 'stroke' => '#555299'], 
  ['fill' => 'rgba(0,192,239,0.78)', 'stroke' => '#00a7d0'], 
  ['fill' => 'rgba(160,133,63,0.78)', 'stroke' => '#8a4f2e'], 
  ['fill' => 'rgba(210,84,153,0.78)', 'stroke' => '#c13c85'], 
  ['fill' => 'rgba(57,204,204,0.78)', 'stroke' => '#27a9a9'], 
]; 
$datasetStatus = []; 
foreach ($transaksiPerStatus as $indeks => $baris) { 
  $warna = $paletStatus[$indeks % count($paletStatus)]; 
  $data = array_fill(0, count($transaksiPerStatus), 0); 
  $data[$indeks] = (int) $baris['jumlah']; 
  $datasetStatus[] = [ 
    'label' => (string) $baris['status_sewa'], 
    'fillColor' => $warna['fill'], 
    'strokeColor' => $warna['stroke'], 
    'highlightFill' => $warna['stroke'], 
    'highlightStroke' => $warna['stroke'], 
    'data' => $data, 
  ]; 
} 
$warnaGrafik = ['#00a65a', '#f39c12', '#dd4b39', '#605ca8', '#00c0ef', '#d81b60', '#777777', '#3c8dbc']; 
$opsiJson = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT; 
?> 
<div class="content-wrapper"> 
  <section class="content-header"> 
    <h1>Dasbor Analitik <small>Ringkasan operasional penyewaan kendaraan</small></h1> 
    <ol class="breadcrumb"> 
      <li><a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>"><i class="fa fa
dashboard"></i> Admin</a></li> 
      <li class="active">Dasbor Analitik</li> 
    </ol> 
  </section> 
  <section class="content container-fluid"> 
    <div class="row"> 
      <div class="col-md-12"> 
        <div class="box box-primary"> 
          <div class="box-header with-border"> 
            <h3 class="box-title"><i class="fa fa-filter"></i> Filter Periode Dasbor</h3> 
          </div> 
          <form method="get" action="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>"> 
            <div class="box-body"> 
              <div class="row"> 
                <div class="col-md-4"> 
                  <div class="form-group"><label for="tanggal_mulai">Tanggal Mulai</label><input 
type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" value="<?= 
htmlspecialchars($filter['tanggal_mulai'], ENT_QUOTES, 'UTF-8') ?>" required></div> 
                </div> 
                <div class="col-md-4"> 
                  <div class="form-group"><label for="tanggal_selesai">Tanggal Selesai</label><input 
type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" value="<?= 
htmlspecialchars($filter['tanggal_selesai'], ENT_QUOTES, 'UTF-8') ?>" required></div> 
                </div> 
                <div class="col-md-4"> 
                  <div class="form-group"><label>&nbsp;</label> 
                    <div><button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> 
Terapkan Filter</button> <a href="<?= htmlspecialchars(site_url('admin'), ENT_QUOTES, 'UTF-8') ?>" 
class="btn btn-default">Periode Bulan Ini</a></div> 
                  </div> 
                </div> 
              </div> 
            </div> 
             </form> 
        </div> 
      </div> 
    </div> 
    <?php if ($errors !== []): ?><div class="alert alert-danger"><strong>Data belum dapat 
ditampilkan.</strong> 
        <ul><?php foreach ($errors as $pesan): ?><li><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') 
?></li><?php endforeach; ?></ul> 
      </div><?php endif; ?> 
    <div class="row"> 
      <div class="col-lg-3 col-xs-6"> 
        <div class="small-box bg-aqua"> 
          <div class="inner"> 
            <h3><?= number_format((int) ($ringkasan['total_transaksi'] ?? 0), 0, ',', '.') ?></h3> 
            <p>Total Transaksi</p> 
          </div> 
          <div class="icon"><i class="fa fa-file-text-o"></i></div> 
        </div> 
      </div> 
      <div class="col-lg-3 col-xs-6"> 
        <div class="small-box bg-green"> 
          <div class="inner"> 
            <h3><?= number_format((int) ($ringkasan['total_kendaraan_disewa'] ?? 0), 0, ',', '.') ?></h3> 
            <p>Kendaraan Disewa</p> 
          </div> 
          <div class="icon"><i class="fa fa-car"></i></div> 
        </div> 
      </div> 
      <div class="col-lg-3 col-xs-6"> 
        <div class="small-box bg-yellow"> 
          <div class="inner"> 
            <h3><?= number_format((int) ($ringkasan['total_pembayaran_valid'] ?? 0), 0, ',', '.') ?></h3> 
            <p>Pembayaran Terverifikasi</p> 
          </div> 
          <div class="icon"><i class="fa fa-check-circle"></i></div> 
        </div> 
      </div> 
      <div class="col-lg-3 col-xs-6"> 
        <div class="small-box bg-red"> 
          <div class="inner"> 
            <h3>Rp <?= number_format((int) ($ringkasan['nominal_pembayaran_valid'] ?? 0), 0, ',', '.') 
?></h3> 
            <p>Nominal Pembayaran Valid</p> 
          </div> 
          <div class="icon"><i class="fa fa-money"></i></div> 
        </div> 
      </div> 
      <div class="col-lg-3 col-xs-6"> 
        <div class="small-box bg-purple"> 
          <div class="inner"> 
            <h3><?= number_format((int) ($ringkasan['total_transaksi_selesai'] ?? 0), 0, ',', '.') ?></h3> 
            <p>Transaksi Selesai</p> 
          </div> 
          <div class="icon"><i class="fa fa-flag-checkered"></i></div> 
        </div> 
      </div> 
      <div class="col-lg-3 col-xs-6"> 
        <div class="small-box bg-maroon"> 
          <div class="inner"> 
            <h3><?= number_format((int) ($ringkasan['total_denda'] ?? 0), 0, ',', '.') ?></h3> 
            <p>Denda Tercatat</p> 
          </div> 
          <div class="icon"><i class="fa fa-exclamation-triangle"></i></div> 
        </div> 
      </div> 
    </div> 
    <div class="row"> 
      <div class="col-md-12"> 
        <div class="box box-info"> 
          <div class="box-header with-border"> 
            <h3 class="box-title">Transaksi Berdasarkan Status</h3> 
          </div> 
          <div class="box-body"> 
             <?php if ($labelStatus): ?> 
              <div class="row" style="display:flex; flex-wrap:wrap; align-items:center;"> 
                <div class="col-md-8" style="height:340px; position:relative;"> 
                  <canvas id="grafikStatus" style="width:100%; height:100%;"></canvas> 
                </div> 
                <div class="col-md-4" style="padding:20px 15px;"> 
                  <h4 style="margin-top:0; margin-bottom:18px;">Keterangan Status</h4> 
                  <?php foreach ($labelStatus as $indeks => $label): ?> 
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; 
padding:10px 0; border-bottom:1px solid #f4f4f4;"> 
                      <div style="display:flex; align-items:center; gap:9px; min-width:0;"> 
                        <span aria-hidden="true" style="display:inline-block; width:14px; height:14px; 
flex:0 0 14px; border-radius:3px; background:<?= htmlspecialchars($warnaGrafik[$indeks % 
count($warnaGrafik)], ENT_QUOTES, 'UTF-8') ?>;"></span> 
                        <span style="overflow-wrap:anywhere;"><?= htmlspecialchars($label, ENT_QUOTES, 
'UTF-8') ?></span> 
                      </div> 
                      <strong style="font-size:16px;"><?= number_format((int) $nilaiStatus[$indeks], 0, 
',', '.') ?></strong> 
                    </div> 
                  <?php endforeach; ?> 
                  <div style="display:flex; justify-content:space-between; padding-top:14px; font
size:15px;"> 
                    <strong>Total Transaksi</strong> 
                    <strong><?= number_format(array_sum($nilaiStatus), 0, ',', '.') ?></strong> 
                  </div> 
                </div> 
              </div> 
            <?php else: ?> 
              <div class="text-muted text-center" style="padding:40px 0;">Tidak ada data transaksi pada 
periode ini.</div> 
            <?php endif; ?> 
          </div> 
        </div> 
      </div> 
    </div> 
  </section> 
</div> 
<script> 
  (function() { 
    var labelStatus = <?= json_encode($labelStatus, $opsiJson) ?>; 
    var nilaiStatus = <?= json_encode($nilaiStatus, $opsiJson) ?>; 
    var warna = <?= json_encode($warnaGrafik, $opsiJson) ?>; 
 
    if (typeof Chart === 'undefined' || !Chart.types || !labelStatus.length) { 
      return; 
    } 
 
    var canvas = document.getElementById('grafikStatus'); 
    if (!canvas) return; 
 
    var dataStatus = labelStatus.map(function(label, index) { 
      var color = warna[index % warna.length]; 
      return { 
        value: Number(nilaiStatus[index]) || 0, 
        color: color, 
        highlight: color, 
        label: label 
      }; 
    }); 
 
    try { 
      var konteks = canvas.getContext('2d'); 
      if (!konteks) throw new Error('Canvas 2D tidak tersedia.'); 
 
      // Mempertahankan bentuk Doughnut dengan API Chart.js 1.x. 
      new Chart(konteks).Doughnut(dataStatus, { 
        responsive: true, 
        maintainAspectRatio: false, 
        segmentShowStroke: true, 
        segmentStrokeColor: '#fff', 
        segmentStrokeWidth: 2, 
        showTooltips: false 

         }); 
    } catch (error) { 
      console.error('Gagal membuat grafik transaksi berdasarkan status:', error); 
      var pesan = document.createElement('p'); 
      pesan.className = 'text-warning text-center'; 
      pesan.textContent = 'Grafik tidak dapat ditampilkan. Periksa pustaka Chart.js.'; 
      canvas.parentNode.replaceChild(pesan, canvas); 
    } 
  })(); 
</script> 
<?php require APPPATH . '/views/templates/footer.php'; ?> 



