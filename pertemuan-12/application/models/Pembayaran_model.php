
<?php

class Pembayaran_model
{
    private mysqli $db;

    public function __construct()
    {
        global $db;
        $this->db = $db;
    }

    // =====================================================
    // P9: MENGAMBIL SELURUH PEMBAYARAN MILIK PENYEWA
    // =====================================================

    public function getPembayaranPenyewa(string $userPlg): array
    {
        $stmt = $this->db->prepare(
            "SELECT
                b.kode_bayar,
                b.tgl_wkt_byr,
                b.ft_byr,
                b.mtode_byr,
                b.jns_byr,
                b.nominal,
                b.sttus_byr,
                b.tgl_wkt_ver,
                b.kode_sewa,

                s.tgl_mulai,
                s.tgl_selesai,
                s.wkt_ambil,
                s.status_sewa

            FROM t_bayar b

            INNER JOIN t_sewa s
                ON s.kode_sewa = b.kode_sewa

            WHERE s.user_plg = ?

            ORDER BY b.tgl_wkt_byr DESC"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Query daftar pembayaran gagal disiapkan.'
            );
        }

        $stmt->bind_param('s', $userPlg);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Daftar pembayaran gagal diambil.'
            );
        }

        $pembayaran = $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $pembayaran;
    }

    // =====================================================
    // P9: MENGAMBIL DETAIL PEMBAYARAN MILIK PENYEWA
    // =====================================================

    public function getDetailPembayaran(
        string $kodeBayar,
        string $userPlg
    ): ?array {

        $stmt = $this->db->prepare(
            "SELECT
                b.kode_bayar,
                b.tgl_wkt_byr,
                b.ft_byr,
                b.mtode_byr,
                b.jns_byr,
                b.nominal,
                b.sttus_byr,
                b.tgl_wkt_ver,
                b.kode_sewa,

                s.tgl_mulai,
                s.tgl_selesai,
                s.wkt_ambil,
                s.status_sewa

            FROM t_bayar b

            INNER JOIN t_sewa s
                ON s.kode_sewa = b.kode_sewa

            WHERE b.kode_bayar = ?
                AND s.user_plg = ?

            LIMIT 1"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Query detail pembayaran gagal disiapkan.'
            );
        }

        $stmt->bind_param('ss', $kodeBayar, $userPlg);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Detail pembayaran gagal diambil.'
            );
        }

        $detail = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($detail === null) {
            return null;
        }

        // Mengambil kendaraan yang dipesan.
        $stmt = $this->db->prepare(
            "SELECT
                m.no_plat,
                m.nm_mobil

            FROM t_pilih tp

            INNER JOIN t_mobil m
                ON m.no_plat = tp.no_plat

            WHERE tp.kode_sewa = ?

            ORDER BY m.nm_mobil ASC"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Query kendaraan gagal disiapkan.'
            );
        }

        $kodeSewa = (string) $detail['kode_sewa'];

        $stmt->bind_param('s', $kodeSewa);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Data kendaraan gagal diambil.'
            );
        }

        $detail['daftar_kendaraan'] =
            $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $detail;
    }

    // =====================================================
    // P9: MENGAMBIL PEMBAYARAN BERDASARKAN KODE
    // =====================================================

    public function getPembayaranByKode(
        string $kodeBayar,
        string $userPlg
    ): ?array {

        $stmt = $this->db->prepare(
            "SELECT
                b.kode_bayar,
                b.ft_byr,
                b.nominal,
                b.sttus_byr,
                b.mtode_byr,
                b.jns_byr,
                b.kode_sewa,
                s.status_sewa

            FROM t_bayar b

            INNER JOIN t_sewa s
                ON s.kode_sewa = b.kode_sewa

            WHERE b.kode_bayar = ?
                AND s.user_plg = ?

            LIMIT 1"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Pencarian pembayaran gagal disiapkan.'
            );
        }

        $stmt->bind_param('ss', $kodeBayar, $userPlg);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Pencarian pembayaran gagal dijalankan.'
            );
        }

        $hasil = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        return $hasil ?: null;
    }

    // =====================================================
    // P9: MENYIMPAN NAMA FILE BUKTI TRANSFER
    // =====================================================

    public function simpanBukti(
        string $kodeBayar,
        string $userPlg,
        string $namaFile
    ): bool {

        $stmt = $this->db->prepare(
            "UPDATE t_bayar b

            INNER JOIN t_sewa s
                ON s.kode_sewa = b.kode_sewa

            SET b.ft_byr = ?

            WHERE b.kode_bayar = ?
                AND s.user_plg = ?
                AND b.mtode_byr = 'transfer'
                AND b.sttus_byr = 'pending'"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Penyimpanan bukti pembayaran gagal disiapkan.'
            );
        }

        $stmt->bind_param(
            'sss',
            $namaFile,
            $kodeBayar,
            $userPlg
        );

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Bukti pembayaran gagal disimpan.'
            );
        }

        $berhasil = $stmt->affected_rows === 1;

        $stmt->close();

        return $berhasil;
    }

    // =====================================================
    // P9: MENGAMBIL PEMBAYARAN YANG PERLU DIVERIFIKASI
    // =====================================================

    public function getDaftarVerifikasi(): array
    {
        $stmt = $this->db->prepare(
            "SELECT
                b.kode_bayar,
                b.tgl_wkt_byr,
                b.ft_byr,
                b.mtode_byr,
                b.jns_byr,
                b.nominal,
                b.sttus_byr,
                b.kode_sewa,

                s.user_plg,
                s.tgl_mulai,
                s.tgl_selesai,

                p.nm_lngkp

            FROM t_bayar b

            INNER JOIN t_sewa s
                ON s.kode_sewa = b.kode_sewa

            INNER JOIN t_penyewa p
                ON p.user_plg = s.user_plg

            WHERE b.sttus_byr = 'pending'
                AND b.mtode_byr = 'transfer'
                AND b.ft_byr IS NOT NULL
                AND b.ft_byr <> ''
                AND s.status_sewa = 'diajukan'

            ORDER BY b.tgl_wkt_byr ASC"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Daftar verifikasi gagal disiapkan.'
            );
        }

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Daftar verifikasi gagal diambil.'
            );
        }

        $hasil = $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $hasil;
    }

    // =====================================================
    // P9: VERIFIKASI PEMBAYARAN OLEH ADMIN
    // =====================================================

    public function verifikasi(
        string $kodeBayar,
        string $status
    ): bool {

        if (!in_array($status, ['valid', 'invalid'], true)) {
            throw new InvalidArgumentException(
                'Status verifikasi tidak valid.'
            );
        }

        $this->db->begin_transaction();

        try {

            // Mengunci dan mengambil data pembayaran serta penyewaan.
            $stmt = $this->db->prepare(
                "SELECT
                    b.kode_sewa,
                    b.sttus_byr,
                    b.mtode_byr,
                    b.ft_byr,
                    s.status_sewa

                FROM t_bayar b

                INNER JOIN t_sewa s
                    ON s.kode_sewa = b.kode_sewa

                WHERE b.kode_bayar = ?

                LIMIT 1

                FOR UPDATE"
            );

            if (!$stmt) {
                throw new RuntimeException(
                    'Pemeriksaan pembayaran gagal disiapkan.'
                );
            }

            $stmt->bind_param('s', $kodeBayar);

            if (!$stmt->execute()) {
                $stmt->close();

                throw new RuntimeException(
                    'Pemeriksaan pembayaran gagal dijalankan.'
                );
            }

            $data = $stmt->get_result()->fetch_assoc();

            $stmt->close();

            // Memastikan pembayaran memenuhi syarat verifikasi.
            if (
                $data === null ||
                $data['sttus_byr'] !== 'pending' ||
                $data['status_sewa'] !== 'diajukan' ||
                $data['mtode_byr'] !== 'transfer' ||
                empty($data['ft_byr'])
            ) {
                throw new RuntimeException(
                    'Pembayaran tidak ditemukan, belum memiliki bukti transfer, atau sudah diverifikasi.'
                );
            }

            // Mengubah status pembayaran.
            $stmt = $this->db->prepare(
                "UPDATE t_bayar

                SET
                    sttus_byr = ?,
                    tgl_wkt_ver = NOW()

                WHERE kode_bayar = ?
                    AND sttus_byr = 'pending'"
            );

            if (!$stmt) {
                throw new RuntimeException(
                    'Perubahan status pembayaran gagal disiapkan.'
                );
            }

            $stmt->bind_param('ss', $status, $kodeBayar);

            if (!$stmt->execute()) {
                $stmt->close();

                throw new RuntimeException(
                    'Status pembayaran gagal diperbarui.'
                );
            }

            $berhasil = $stmt->affected_rows === 1;

            $stmt->close();

            if (!$berhasil) {
                throw new RuntimeException(
                    'Status pembayaran tidak berhasil diubah.'
                );
            }

            // Mengubah status penyewaan sesuai hasil verifikasi.
            $statusSewa = $status === 'valid'
                ? 'disetujui'
                : 'ditolak';

            $kodeSewa = (string) $data['kode_sewa'];

            $stmt = $this->db->prepare(
                "UPDATE t_sewa

                SET status_sewa = ?

                WHERE kode_sewa = ?
                    AND status_sewa = 'diajukan'"
            );

            if (!$stmt) {
                throw new RuntimeException(
                    'Perubahan status penyewaan gagal disiapkan.'
                );
            }

            $stmt->bind_param('ss', $statusSewa, $kodeSewa);

            if (!$stmt->execute()) {
                $stmt->close();

                throw new RuntimeException(
                    'Status penyewaan gagal diperbarui.'
                );
            }

            $berhasil = $stmt->affected_rows === 1;

            $stmt->close();

            if (!$berhasil) {
                throw new RuntimeException(
                    'Status penyewaan tidak berhasil diubah.'
                );
            }

            // Menyimpan seluruh perubahan ke database.
            $this->db->commit();

            return true;

        } catch (Throwable $e) {

            // Membatalkan perubahan jika terjadi kesalahan.
            $this->db->rollback();

            throw $e;
        }
    }

    // =====================================================
    // P10: MENGAMBIL DAFTAR TRANSAKSI PELUNASAN
    // =====================================================

    public function getDaftarPelunasan(): array
    {
        $stmt = $this->db->prepare(
            "SELECT
                s.kode_sewa,
                s.tgl_mulai,
                s.tgl_selesai,
                s.status_sewa,

                p.user_plg,
                p.nm_lngkp,
                p.no_hp,

                COALESCE((
                    SELECT SUM(tp.hrg_sewa * tp.n_hari)
                    FROM t_pilih tp
                    WHERE tp.kode_sewa = s.kode_sewa
                ), 0) AS total_transaksi,

                COALESCE((
                    SELECT SUM(b.nominal)
                    FROM t_bayar b
                    WHERE b.kode_sewa = s.kode_sewa
                        AND b.sttus_byr = 'valid'
                ), 0) AS total_terbayar

            FROM t_sewa s

            INNER JOIN t_penyewa p
                ON p.user_plg = s.user_plg

            WHERE s.status_sewa = 'disetujui'

                AND EXISTS (
                    SELECT 1
                    FROM t_pilih tp
                    WHERE tp.kode_sewa = s.kode_sewa
                )

            ORDER BY s.tgl_mulai DESC, s.kode_sewa DESC"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Daftar pelunasan gagal disiapkan.'
            );
        }

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Daftar pelunasan gagal diambil.'
            );
        }

        $hasil = $stmt
            ->get_result()
            ->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        // Menghitung total transaksi dan sisa kewajiban.
        foreach ($hasil as &$item) {

            $item['total_transaksi'] =
                (int) $item['total_transaksi'];

            $item['total_terbayar'] =
                (int) $item['total_terbayar'];

            $item['sisa_kewajiban'] = max(
                0,
                $item['total_transaksi'] - $item['total_terbayar']
            );

            // Menentukan status pelunasan.
            $item['status_pelunasan'] =
                $item['sisa_kewajiban'] <= 0
                    ? 'lunas'
                    : 'belum lunas';
        }

        unset($item);

        return $hasil;
    }

    // =====================================================
    // P10: MENGAMBIL DETAIL TRANSAKSI PELUNASAN
    // =====================================================

    public function getDetailPelunasan(string $kodeSewa): ?array
    {
        $kodeSewa = trim($kodeSewa);

        if ($kodeSewa === '') {
            throw new InvalidArgumentException(
                'Kode transaksi sewa wajib diisi.'
            );
        }

        $stmt = $this->db->prepare(
            "SELECT
                s.kode_sewa,
                s.tgl_mulai,
                s.tgl_selesai,
                s.wkt_ambil,
                s.status_sewa,

                p.user_plg,
                p.nm_lngkp,
                p.no_hp,
                p.nik,
                p.almt_lngkp,

                COALESCE((
                    SELECT SUM(tp.hrg_sewa * tp.n_hari)
                    FROM t_pilih tp
                    WHERE tp.kode_sewa = s.kode_sewa
                ), 0) AS total_transaksi,

                COALESCE((
                    SELECT SUM(b.nominal)
                    FROM t_bayar b
                    WHERE b.kode_sewa = s.kode_sewa
                        AND b.sttus_byr = 'valid'
                ), 0) AS total_terbayar

            FROM t_sewa s

            INNER JOIN t_penyewa p
                ON p.user_plg = s.user_plg

            WHERE s.kode_sewa = ?

            LIMIT 1"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Query detail pelunasan gagal disiapkan.'
            );
        }

        $stmt->bind_param('s', $kodeSewa);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Detail transaksi pelunasan gagal diambil.'
            );
        }

        $detail = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        if ($detail === null) {
            return null;
        }

        $detail['total_transaksi'] =
            (int) $detail['total_transaksi'];

        $detail['total_terbayar'] =
            (int) $detail['total_terbayar'];

        $detail['sisa_kewajiban'] = max(
            0,
            $detail['total_transaksi'] - $detail['total_terbayar']
        );

        // Mengambil riwayat pembayaran.
        $stmt = $this->db->prepare(
            "SELECT
                kode_bayar,
                tgl_wkt_byr,
                mtode_byr,
                jns_byr,
                nominal,
                sttus_byr,
                ft_byr,
                tgl_wkt_ver

            FROM t_bayar

            WHERE kode_sewa = ?

            ORDER BY tgl_wkt_byr ASC, kode_bayar ASC"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Query riwayat pembayaran gagal disiapkan.'
            );
        }

        $stmt->bind_param('s', $kodeSewa);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Riwayat pembayaran gagal diambil.'
            );
        }

        $detail['riwayat_pembayaran'] =
            $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        // Mengambil detail kendaraan.
        $stmt = $this->db->prepare(
            "SELECT
                m.no_plat,
                m.nm_mobil,
                tp.hrg_sewa,
                tp.n_hari,
                (tp.hrg_sewa * tp.n_hari) AS subtotal

            FROM t_pilih tp

            INNER JOIN t_mobil m
                ON m.no_plat = tp.no_plat

            WHERE tp.kode_sewa = ?

            ORDER BY m.nm_mobil ASC, m.no_plat ASC"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Query detail kendaraan pelunasan gagal disiapkan.'
            );
        }

        $stmt->bind_param('s', $kodeSewa);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Detail kendaraan pelunasan gagal diambil.'
            );
        }

        $detail['daftar_kendaraan'] =
            $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $detail;
    }

    // =====================================================
    // P10: MEMBUAT KODE PEMBAYARAN PELUNASAN
    // =====================================================

    private function buatKodeBayarPelunasan(
        string $tanggalKode
    ): string {

        $pola = 'PAY/' . $tanggalKode . '/%';

        $stmt = $this->db->prepare(
            "SELECT kode_bayar
            FROM t_bayar
            WHERE kode_bayar LIKE ?
            ORDER BY kode_bayar DESC
            LIMIT 1"
        );

        if (!$stmt) {
            throw new RuntimeException(
                'Pembuatan kode pembayaran gagal disiapkan.'
            );
        }

        $stmt->bind_param('s', $pola);

        if (!$stmt->execute()) {
            $stmt->close();

            throw new RuntimeException(
                'Pembuatan kode pembayaran gagal dijalankan.'
            );
        }

        $terakhir = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        $nomorBerikutnya = 1;

        if ($terakhir !== null) {
            $bagianKode = explode(
                '/',
                (string) $terakhir['kode_bayar']
            );

            $nomorBerikutnya =
                ((int) end($bagianKode)) + 1;
        }

        if ($nomorBerikutnya > 99) {
            throw new RuntimeException(
                'Nomor pembayaran harian telah mencapai batas 99.'
            );
        }

        return sprintf(
            'PAY/%s/%02d',
            $tanggalKode,
            $nomorBerikutnya
        );
    }

    // =====================================================
    // P10: MENYIMPAN PELUNASAN OLEH ADMIN
    // =====================================================

    public function simpanPelunasan(
        string $kodeSewa,
        string $metodeBayar,
        ?string $namaFileBukti = null
    ): string {

        $kodeSewa = trim($kodeSewa);
        $metodeBayar = trim($metodeBayar);

        if ($kodeSewa === '') {
            throw new InvalidArgumentException(
                'Kode transaksi sewa wajib diisi.'
            );
        }

        if (!in_array($metodeBayar, ['tunai', 'transfer'], true)) {
            throw new InvalidArgumentException(
                'Metode pembayaran tidak valid.'
            );
        }

        if ($metodeBayar === 'transfer') {

            $namaFileBukti = trim((string) $namaFileBukti);

            if ($namaFileBukti === '') {
                throw new InvalidArgumentException(
                    'Bukti transfer wajib tersedia.'
                );
            }

        } else {
            $namaFileBukti = null;
        }

        // Menggunakan kunci yang sama dengan proses checkout.
        $namaKunci = 'dpwl_payment_code_sequence';

        $kunciDiperoleh = false;
        $transaksiDimulai = false;

        try {

            // Mengunci proses pembuatan kode pembayaran.
            $stmt = $this->db->prepare(
                'SELECT GET_LOCK(?, 10) AS lock_status'
            );

            if (!$stmt) {
                throw new RuntimeException(
                    'Kunci pembuatan kode pembayaran gagal disiapkan.'
                );
            }

            $stmt->bind_param('s', $namaKunci);

            if (!$stmt->execute()) {
                $stmt->close();

                throw new RuntimeException(
                    'Kunci pembuatan kode pembayaran gagal dijalankan.'
                );
            }

            $hasilKunci = $stmt->get_result()->fetch_assoc();

            $stmt->close();

            if ((int) ($hasilKunci['lock_status'] ?? 0) !== 1) {
                throw new RuntimeException(
                    'Proses pembayaran sedang digunakan. Silakan coba kembali.'
                );
            }

            $kunciDiperoleh = true;

            // Memulai transaksi database.
            $this->db->begin_transaction();

            $transaksiDimulai = true;

            // Mengambil data transaksi dan menguncinya.
            $stmt = $this->db->prepare(
                "SELECT
                    s.kode_sewa,
                    s.status_sewa,

                    COALESCE((
                        SELECT SUM(tp.hrg_sewa * tp.n_hari)
                        FROM t_pilih tp
                        WHERE tp.kode_sewa = s.kode_sewa
                    ), 0) AS total_transaksi,

                    COALESCE((
                        SELECT SUM(b.nominal)
                        FROM t_bayar b
                        WHERE b.kode_sewa = s.kode_sewa
                            AND b.sttus_byr = 'valid'
                    ), 0) AS total_terbayar

                FROM t_sewa s

                WHERE s.kode_sewa = ?

                LIMIT 1

                FOR UPDATE"
            );

            if (!$stmt) {
                throw new RuntimeException(
                    'Pemeriksaan transaksi pelunasan gagal disiapkan.'
                );
            }

            $stmt->bind_param('s', $kodeSewa);

            if (!$stmt->execute()) {
                $stmt->close();

                throw new RuntimeException(
                    'Pemeriksaan transaksi pelunasan gagal dijalankan.'
                );
            }

            $transaksi = $stmt->get_result()->fetch_assoc();

            $stmt->close();

            if ($transaksi === null) {
                throw new RuntimeException(
                    'Transaksi sewa tidak ditemukan.'
                );
            }

            // Hanya transaksi yang sudah disetujui yang dapat dilunasi.
            if ($transaksi['status_sewa'] !== 'disetujui') {
                throw new RuntimeException(
                    'Status transaksi belum memenuhi syarat pelunasan.'
                );
            }

            $totalTransaksi = (int) $transaksi['total_transaksi'];

            $totalTerbayar = (int) $transaksi['total_terbayar'];

            $sisaKewajiban = $totalTransaksi - $totalTerbayar;

            if ($totalTransaksi <= 0 || $sisaKewajiban <= 0) {
                throw new RuntimeException(
                    'Transaksi tidak memiliki sisa kewajiban untuk dilunasi.'
                );
            }

            if ($sisaKewajiban > 8388607) {
                throw new RuntimeException(
                    'Sisa kewajiban melebihi kapasitas kolom nominal pada database.'
                );
            }

            // Memastikan belum ada record pelunasan sebelumnya.
            $stmt = $this->db->prepare(
                "SELECT kode_bayar
                FROM t_bayar
                WHERE kode_sewa = ?
                    AND jns_byr = 'pelunasan'
                LIMIT 1
                FOR UPDATE"
            );

            if (!$stmt) {
                throw new RuntimeException(
                    'Pemeriksaan pelunasan sebelumnya gagal disiapkan.'
                );
            }

            $stmt->bind_param('s', $kodeSewa);

            if (!$stmt->execute()) {
                $stmt->close();

                throw new RuntimeException(
                    'Pemeriksaan pelunasan sebelumnya gagal dijalankan.'
                );
            }

            $pelunasanAda =
                $stmt->get_result()->fetch_assoc() !== null;

            $stmt->close();

            if ($pelunasanAda) {
                throw new RuntimeException(
                    'Transaksi ini sudah memiliki record pelunasan.'
                );
            }

            // Mengambil waktu pembayaran dari database.
            $hasilWaktu = $this->db->query(
                "SELECT
                    DATE_FORMAT(NOW(), '%Y%m%d') AS tanggal_kode,
                    NOW() AS waktu_pembayaran"
            );

            if (!$hasilWaktu) {
                throw new RuntimeException(
                    'Waktu pembayaran gagal dibaca.'
                );
            }

            $waktu = $hasilWaktu->fetch_assoc();

            $hasilWaktu->free();

            $tanggalKode = (string) ($waktu['tanggal_kode'] ?? '');

            $waktuPembayaran =
                (string) ($waktu['waktu_pembayaran'] ?? '');

            if (
                !preg_match('/^\d{8}$/', $tanggalKode) ||
                $waktuPembayaran === ''
            ) {
                throw new RuntimeException(
                    'Waktu pembayaran tidak valid.'
                );
            }

            // Membuat kode pembayaran.
            $kodeBayar =
                $this->buatKodeBayarPelunasan($tanggalKode);

            // Menyimpan pembayaran pelunasan.
            $stmt = $this->db->prepare(
                "INSERT INTO t_bayar (
                    kode_bayar,
                    tgl_wkt_byr,
                    ft_byr,
                    mtode_byr,
                    jns_byr,
                    nominal,
                    sttus_byr,
                    tgl_wkt_ver,
                    kode_sewa
                ) VALUES (
                    ?, ?, ?, ?, 'pelunasan', ?, 'valid', NOW(), ?
                )"
            );

            if (!$stmt) {
                throw new RuntimeException(
                    'Pencatatan pelunasan gagal disiapkan.'
                );
            }

            $stmt->bind_param(
                'ssssis',
                $kodeBayar,
                $waktuPembayaran,
                $namaFileBukti,
                $metodeBayar,
                $sisaKewajiban,
                $kodeSewa
            );

            if (!$stmt->execute()) {
                $stmt->close();

                throw new RuntimeException(
                    'Pelunasan gagal disimpan.'
                );
            }

            $stmt->close();

            /*
             * Status sewa tetap disetujui.
             * Status lunas dihitung dari total pembayaran valid.
             */

            // Menyimpan seluruh perubahan.
            $this->db->commit();

            $transaksiDimulai = false;

            return $kodeBayar;

        } catch (Throwable $e) {

            // Membatalkan perubahan jika terjadi kesalahan.
            if ($transaksiDimulai) {
                $this->db->rollback();
            }

            throw $e;

        } finally {

            // Melepaskan kunci pembayaran.
            if ($kunciDiperoleh) {

                $stmt = $this->db->prepare(
                    'SELECT RELEASE_LOCK(?)'
                );

                if ($stmt) {
                    $stmt->bind_param('s', $namaKunci);

                    $stmt->execute();

                    $stmt->close();
                }
            }
        }
    }
}
