
<?php

// Fungsi untuk mengamankan output.
$e = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

// Memanggil template website penyewa.
require __DIR__ . '/../katalog/header.php';
require __DIR__ . '/../katalog/navbar.php';

// Fungsi format tanggal.
$formatTanggal = static function ($tanggal): string {
    if (empty($tanggal)) {
        return '-';
    }

    $waktu = strtotime($tanggal);

    return $waktu ? date('Y-m-d', $waktu) : (string) $tanggal;
};

?>

<style>
    .halaman-pembayaran {
        min-height: 350px;
        padding-top: 45px;
        padding-bottom: 50px;
    }

    .judul-pembayaran {
        font-size: 30px;
        font-weight: 400;
        color: #343a40;
        margin-bottom: 10px;
    }

    .deskripsi-pembayaran {
        color: #b5b5b5;
        margin-bottom: 35px;
    }

    .tabel-pembayaran {
        width: 100%;
        margin-bottom: 15px;
        vertical-align: middle;
    }

    .tabel-pembayaran th {
        background-color: #f5f6f8;
        color: #222;
        font-weight: 600;
        white-space: nowrap;
        padding: 12px 9px;
    }

    .tabel-pembayaran td {
        padding: 12px 9px;
        color: #555;
    }

    .tabel-pembayaran tbody tr {
        background-color: #f1f1f1;
    }

    .tabel-pembayaran .btn-detail {
        color: #3d83d9;
        border: 1px solid #3d83d9;
        background-color: transparent;
        padding: 7px 12px;
        border-radius: 4px;
        text-decoration: none;
        cursor: pointer;
    }

    .tabel-pembayaran .btn-detail:hover {
        color: white;
        background-color: #3d83d9;
    }

    .btn-katalog {
        background-color: #59ab78;
        border-color: #59ab78;
        color: white;
        padding: 9px 14px;
        border-radius: 4px;
        text-decoration: none;
        display: inline-block;
    }

    .btn-katalog:hover {
        background-color: #438e60;
        color: white;
    }

    .detail-pembayaran {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 20px;
        margin-top: 20px;
        margin-bottom: 20px;
        background-color: #fff;
    }

    .detail-pembayaran[hidden] {
        display: none !important;
    }

    .detail-pembayaran h5 {
        color: #59ab78;
    }

    @media (max-width: 768px) {
        .judul-pembayaran {
            font-size: 25px;
        }

        .tabel-pembayaran {
            min-width: 950px;
        }
    }
</style>

<!-- Halaman Pembayaran -->
<section class="halaman-pembayaran">

    <div class="container">

        <!-- Judul Halaman -->
        <h1 class="judul-pembayaran">
            Pembayaran Saya
        </h1>

        <p class="deskripsi-pembayaran">
            Daftar pembayaran uang muka (DP) transaksi sewa Anda.
        </p>

        <!-- Notifikasi -->
        <?php if (!empty($flash)) : ?>

            <?php
            $jenisAlert = 'info';

            if ($flash['type'] === 'success') {
                $jenisAlert = 'success';
            } elseif ($flash['type'] === 'error') {
                $jenisAlert = 'danger';
            }
            ?>

            <div class="alert alert-<?= $jenisAlert ?>" role="alert">
                <?= $e($flash['message']) ?>
            </div>

        <?php endif; ?>


        <!-- Tabel Pembayaran -->
        <?php if (!empty($pembayaran)) : ?>

            <div class="table-responsive">

                <table class="table table-bordered tabel-pembayaran">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pembayaran</th>
                            <th>Kode Sewa</th>
                            <th>Periode Sewa</th>
                            <th>Nominal DP</th>
                            <th>Status Pembayaran</th>
                            <th>Bukti</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($pembayaran as $nomor => $bayar) : ?>

                            <?php
                            $status = $bayar['sttus_byr'];

                            if ($status === 'valid') {
                                $statusTeks = 'Terverifikasi';
                            } elseif ($status === 'invalid') {
                                $statusTeks = 'Ditolak';
                            } else {
                                $statusTeks = 'Menunggu verifikasi';
                            }

                            $sudahUpload = !empty($bayar['ft_byr']);

                            $kodeId = preg_replace(
                                '/[^A-Za-z0-9_-]/',
                                '-',
                                (string) $bayar['kode_bayar']
                            );

                            $idDetail = 'detail-' . $kodeId;
                            ?>

                            <tr>

                                <td>
                                    <?= $nomor + 1 ?>
                                </td>

                                <td>
                                    <?= $e($bayar['kode_bayar']) ?>
                                </td>

                                <td>
                                    <?= $e($bayar['kode_sewa']) ?>
                                </td>

                                <td>
                                    <?= $e($formatTanggal($bayar['tgl_mulai'])) ?>
                                    s.d.
                                    <?= $e($formatTanggal($bayar['tgl_selesai'])) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $bayar['nominal'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?= $e($statusTeks) ?>
                                </td>

                                <td>
                                    <?= $sudahUpload
                                        ? 'Sudah diunggah'
                                        : 'Belum diunggah'
                                    ?>
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn-detail"
                                        data-target="<?= $e($idDetail) ?>"
                                        aria-expanded="false"
                                    >
                                        Detail
                                    </button>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>


            <!-- Detail Setiap Pembayaran -->
            <?php foreach ($pembayaran as $bayar) : ?>

                <?php
                $kodeId = preg_replace(
                    '/[^A-Za-z0-9_-]/',
                    '-',
                    (string) $bayar['kode_bayar']
                );

                $idDetail = 'detail-' . $kodeId;
                ?>

                <div
                    class="detail-pembayaran"
                    id="<?= $e($idDetail) ?>"
                    hidden
                >

                    <h5>
                        Detail Pembayaran:
                        <?= $e($bayar['kode_bayar']) ?>
                    </h5>

                    <hr>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <h5>Informasi Pembayaran</h5>

                            <table class="table table-bordered">

                                <tr>
                                    <th>Kode Pembayaran</th>
                                    <td>
                                        <?= $e($bayar['kode_bayar']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Kode Sewa</th>
                                    <td>
                                        <?= $e($bayar['kode_sewa']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Pembayaran</th>
                                    <td>
                                        <?= $e($bayar['tgl_wkt_byr']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Nominal Pembayaran</th>
                                    <td>
                                        Rp <?= number_format(
                                            (float) $bayar['nominal'],
                                            0,
                                            ',',
                                            '.'
                                        ) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <td>
                                        <?= $e($bayar['mtode_byr']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Jenis Pembayaran</th>
                                    <td>
                                        <?= $e($bayar['jns_byr']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Pembayaran</th>
                                    <td>
                                        <?= $e($bayar['sttus_byr']) ?>
                                    </td>
                                </tr>

                            </table>

                        </div>


                        <div class="col-md-6 mb-3">

                            <h5>Informasi Penyewaan</h5>

                            <table class="table table-bordered">

                                <tr>
                                    <th>Tanggal Mulai Sewa</th>
                                    <td>
                                        <?= $e($bayar['tgl_mulai']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Tanggal Selesai Sewa</th>
                                    <td>
                                        <?= $e($bayar['tgl_selesai']) ?>
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Penyewaan</th>
                                    <td>
                                        <?= $e($bayar['status_sewa']) ?>
                                    </td>
                                </tr>

                            </table>

                        </div>

                    </div>


                    <!-- Upload Bukti Transfer -->
                    <?php if (
                        $bayar['sttus_byr'] === 'pending' &&
                        $bayar['mtode_byr'] === 'transfer'
                    ) : ?>

                        <hr>

                        <h5>
                            <i class="fa fa-upload"></i>
                            Upload Bukti Transfer
                        </h5>

                        <form
                            action="<?= $e(site_url('pembayaran/upload-bukti')) ?>"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            <input
                                type="hidden"
                                name="kode_bayar"
                                value="<?= $e($bayar['kode_bayar']) ?>"
                            >

                            <div class="mb-3">

                                <label class="form-label">
                                    Pilih Bukti Transfer
                                </label>

                                <input
                                    type="file"
                                    name="ft_byr"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    required
                                >

                                <div class="form-text">
                                    Format JPG, PNG, atau WEBP.
                                    Maksimal 5 MB.
                                </div>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-success"
                            >
                                <i class="fa fa-upload"></i>
                                Upload Bukti Pembayaran
                            </button>

                        </form>

                    <?php endif; ?>


                    <!-- Menampilkan Bukti Pembayaran -->
                    <?php if (!empty($bayar['ft_byr'])) : ?>

                        <hr>

                        <h5>
                            <i class="fa fa-image"></i>
                            Bukti Pembayaran
                        </h5>

                        <img
                            src="<?= $e(base_url(
                                'uploads/bayar/' .
                                rawurlencode(
                                    basename($bayar['ft_byr'])
                                )
                            )) ?>"
                            alt="Bukti Pembayaran"
                            class="img-fluid rounded border"
                            style="max-width: 400px;"
                        >

                    <?php endif; ?>

                </div>

            <?php endforeach; ?>


        <?php else : ?>

            <div class="alert alert-info" role="alert">
                <i class="fa fa-info-circle"></i>
                Belum ada data pembayaran.
            </div>

        <?php endif; ?>


        <!-- Tombol Kembali ke Katalog -->
        <div class="mt-3">

            <a
                href="<?= $e(site_url('katalog/daftarMobil')) ?>"
                class="btn-katalog"
            >
                Kembali ke katalog
            </a>

        </div>

    </div>

</section>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const tombolDetail = document.querySelectorAll('.btn-detail');

    tombolDetail.forEach(function (tombol) {

        tombol.addEventListener('click', function () {

            const idTarget = tombol.getAttribute('data-target');
            const bagianDetail = document.getElementById(idTarget);

            if (!bagianDetail) {
                return;
            }

            const sedangTerbuka = !bagianDetail.hidden;

            // Tutup seluruh detail pembayaran lainnya.
            document.querySelectorAll('.detail-pembayaran').forEach(function (detail) {
                detail.hidden = true;
            });

            // Kembalikan semua tombol ke tulisan Detail.
            tombolDetail.forEach(function (btn) {
                btn.textContent = 'Detail';
                btn.setAttribute('aria-expanded', 'false');
            });

            // Buka detail yang dipilih jika sebelumnya masih tertutup.
            if (!sedangTerbuka) {
                bagianDetail.hidden = false;
                tombol.textContent = 'Tutup Detail';
                tombol.setAttribute('aria-expanded', 'true');

                bagianDetail.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }

        });

    });

});
</script>


<?php

// Memanggil footer website penyewa.
require __DIR__ . '/../katalog/footer.php';

?>
