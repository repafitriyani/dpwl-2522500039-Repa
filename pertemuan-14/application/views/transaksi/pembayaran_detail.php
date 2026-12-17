<?php

// Mengamankan output.
$e = static function ($value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

// Memanggil template website.
require __DIR__ . '/../katalog/header.php';
require __DIR__ . '/../katalog/navbar.php';

// Mengambil data detail pembayaran.
$bayar = $detail;

$statusPembayaran = $bayar['sttus_byr'] ?? '';

$labelStatus = [
    'pending' => 'Menunggu verifikasi',
    'valid' => 'Terverifikasi',
    'invalid' => 'Tidak valid'
];

$statusTeks = $labelStatus[$statusPembayaran]
    ?? $statusPembayaran;

$waktuUnggah = !empty($bayar['tgl_wkt_byr'])
    ? $bayar['tgl_wkt_byr']
    : '-';

$waktuVerifikasi = !empty($bayar['tgl_wkt_ver'])
    ? $bayar['tgl_wkt_ver']
    : '-';

$formatTanggal = static function ($tanggal): string {
    if (empty($tanggal)) {
        return '-';
    }

    $waktu = strtotime($tanggal);

    return $waktu ? date('Y-m-d', $waktu) : (string) $tanggal;
};

?>

<style>
    .halaman-detail-pembayaran {
        padding-top: 45px;
        padding-bottom: 50px;
        min-height: 400px;
    }

    .judul-detail {
        font-size: 30px;
        font-weight: 400;
        color: #343a40;
        margin-bottom: 18px;
    }

    .kotak-informasi {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 20px;
        margin-bottom: 25px;
        background: #fff;
    }

    .tabel-informasi {
        margin-bottom: 0;
    }

    .tabel-informasi th {
        width: 34%;
        font-weight: 600;
        color: #222;
        border: none;
        padding: 7px 0;
    }

    .tabel-informasi td {
        color: #555;
        border: none;
        padding: 7px 0;
    }

    .panel-kendaraan {
        border: 1px solid #ddd;
        border-radius: 5px;
        margin-bottom: 25px;
        overflow: hidden;
    }

    .judul-panel {
        background: #f5f5f5;
        padding: 12px 16px;
        border-bottom: 1px solid #ddd;
        font-size: 18px;
        color: #333;
    }

    .isi-panel {
        padding: 16px;
    }

    .tabel-kendaraan {
        margin-bottom: 0;
    }

    .kotak-upload {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 17px;
        margin-bottom: 25px;
    }

    .kotak-upload h5 {
        font-weight: 600;
        margin-bottom: 10px;
    }

    .deskripsi-upload {
        color: #aaa;
        margin-bottom: 20px;
    }

    .btn-upload {
        background: #59ab78;
        border-color: #59ab78;
        color: #fff;
    }

    .btn-upload:hover {
        background: #438e60;
        color: #fff;
    }

    .btn-kembali {
        color: #777;
        border: 1px solid #999;
        background: #fff;
    }

    .btn-kembali:hover {
        background: #f1f1f1;
        color: #333;
    }

    .bukti-gambar {
        max-width: 400px;
        max-height: 350px;
        object-fit: contain;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 5px;
    }

    @media (max-width: 576px) {
        .judul-detail {
            font-size: 25px;
        }

        .tabel-informasi th {
            width: 45%;
        }
    }
</style>


<section class="halaman-detail-pembayaran">

    <div class="container">

        <h1 class="judul-detail">
            Detail Pembayaran DP
        </h1>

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

            <div class="alert alert-<?= $jenisAlert ?>">
                <?= $e($flash['message']) ?>
            </div>

        <?php endif; ?>


        <!-- Informasi Pembayaran -->
        <div class="kotak-informasi">

            <table class="table tabel-informasi">

                <tbody>

                    <tr>
                        <th>Kode pembayaran</th>
                        <td>
                            <?= $e($bayar['kode_bayar']) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Kode transaksi sewa</th>
                        <td>
                            <?= $e($bayar['kode_sewa']) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Periode sewa</th>
                        <td>
                            <?= $e($formatTanggal($bayar['tgl_mulai'])) ?>
                            s.d.
                            <?= $e($formatTanggal($bayar['tgl_selesai'])) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Waktu rencana pengambilan</th>
                        <td>
                            <?= $e($bayar['wkt_ambil'] ?? '-') ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Nominal DP</th>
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
                        <th>Metode</th>
                        <td>
                            <?= $e($bayar['mtode_byr']) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Status pembayaran</th>
                        <td>
                            <?= $e($statusTeks) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Status transaksi</th>
                        <td>
                            <?= $e($bayar['status_sewa']) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Waktu unggah</th>
                        <td>
                            <?= $e($waktuUnggah) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Waktu verifikasi</th>
                        <td>
                            <?= $e($waktuVerifikasi) ?>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>


        <!-- Kendaraan yang Dipesan -->
        <div class="panel-kendaraan">

            <div class="judul-panel">
                Kendaraan yang dipesan
            </div>

            <div class="isi-panel">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped tabel-kendaraan">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>No. Polisi</th>
                                <th>Nama Kendaraan</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($bayar['daftar_kendaraan'])) : ?>

                                <?php foreach (
                                    $bayar['daftar_kendaraan']
                                    as $nomor => $mobil
                                ) : ?>

                                    <tr>
                                        <td>
                                            <?= $nomor + 1 ?>
                                        </td>

                                        <td>
                                            <?= $e($mobil['no_plat']) ?>
                                        </td>

                                        <td>
                                            <?= $e($mobil['nm_mobil']) ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else : ?>

                                <tr>
                                    <td colspan="3" class="text-center">
                                        Tidak ada kendaraan yang ditemukan.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        <!-- Informasi Bukti Pembayaran -->
        <?php if (empty($bayar['ft_byr'])) : ?>

            <div class="alert alert-warning">
                Bukti pembayaran belum diunggah.
            </div>

        <?php else : ?>

            <div class="alert alert-success">
                Bukti pembayaran sudah diunggah.
            </div>

            <div class="kotak-upload">

                <h5>Bukti pembayaran</h5>

                <img
                    src="<?= $e(base_url(
                        'uploads/bayar/' .
                        rawurlencode(basename($bayar['ft_byr']))
                    )) ?>"
                    alt="Bukti Pembayaran"
                    class="img-fluid bukti-gambar"
                >

            </div>

        <?php endif; ?>


        <!-- Form Upload atau Ganti Bukti Transfer -->
        <?php if (
            $bayar['sttus_byr'] === 'pending' &&
            $bayar['mtode_byr'] === 'transfer'
        ) : ?>

            <div class="kotak-upload">

                <h5>Unggah atau ganti bukti transfer</h5>

                <p class="deskripsi-upload">
                    Format JPEG, PNG, atau WEBP; ukuran maksimal 5 MB.
                </p>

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

                    <div class="form-group">

                        <label for="ft_byr">
                            Berkas bukti pembayaran
                        </label>

                        <input
                            type="file"
                            name="ft_byr"
                            id="ft_byr"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp"
                            required
                        >

                    </div>

                    <button
                        type="submit"
                        class="btn btn-upload"
                    >
                        <i class="fa fa-upload"></i>
                        Upload bukti pembayaran
                    </button>

                </form>

            </div>

        <?php endif; ?>


        <!-- Kembali -->
        <a
            href="<?= $e(site_url('pembayaran')) ?>"
            class="btn btn-kembali"
        >
            Kembali ke daftar pembayaran
        </a>

    </div>

</section>


<?php

require __DIR__ . '/../katalog/footer.php';

?>
