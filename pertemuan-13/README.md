# pertemuan-13

# P13 - Denda Keterlambatan dan Riwayat Transaksi dengan MVC 
 
## A. Dokumentasi Persiapan Baseline P12 
 
### A.1. Workspace dan Artefak P12 
 
Artefak P12 telah disalin ke workspace `dpwl-nim\` sebagai dasar pengembangan P13. Pengembangan 
dilakukan secara kumulatif dengan mempertahankan struktur aplikasi dan fitur dari pertemuan 
sebelumnya. 
 
### A.2. Struktur Aplikasi dan Basis Data 
 
Struktur aplikasi homemade MVC dan konfigurasi basis data MySQL telah diperiksa. Tabel yang 
digunakan dalam proses denda dan riwayat transaksi meliputi `t_sewa`, `t_pilih`, `t_mobil`, 
`t_bayar`, `t_penyewa`, `t_kembali`, dan `t_denda`. 
 
Hasil pemeriksaan konfigurasi dan koneksi basis data: 
 - Status pemeriksaan: [isi sesuai hasil aktual]. - Temuan: [isi jika terdapat kendala]. - Perbaikan: [isi jika dilakukan]. 

### A.3. Pemeriksaan Fitur Pengembalian P12 
Fitur pengembalian kendaraan P12 diperiksa melalui aplikasi. Pemeriksaan mencakup daftar transaksi, 
detail pengembalian, informasi penyewa dan kendaraan, pembayaran pelunasan, pencatatan waktu aktual, 
kondisi pengembalian, serta pencegahan pemrosesan pengembalian berulang. 
Hasil pemeriksaan: - Status pengujian: [isi sesuai hasil aktual]. - Temuan: [isi jika terdapat kendala]. - Perbaikan: [isi jika dilakukan]. 
Data pengembalian pada tabel `t_kembali` digunakan sebagai salah satu sumber data dalam pengembangan 
fitur denda P13. 

### A.4. Pemeriksaan Relasi Data Transaksi, Pembayaran, dan Pengembalian 
Relasi data transaksi, kendaraan, penyewa, pembayaran, pengembalian, dan denda telah diperiksa 
berdasarkan struktur basis data aplikasi. 
Relasi yang digunakan: - `t_sewa` dengan `t_pilih` berdasarkan `kode_sewa`. - `t_pilih` dengan `t_mobil` berdasarkan `no_plat`. - `t_bayar` dengan transaksi berdasarkan `kode_sewa`. - `t_kembali` dengan pembayaran berdasarkan `kode_bayar`. - `t_denda` dengan pengembalian berdasarkan `kode_kembali`. - `t_sewa` dengan penyewa berdasarkan `user_plg`. 
Hasil pemeriksaan: - Status pemeriksaan: [isi sesuai hasil aktual]. - Temuan: [isi jika terdapat kendala]. - Perbaikan: [isi jika dilakukan]. 

## B. Analisis Persyaratan Denda dan Riwayat Transaksi 
 
P13 mengembangkan fitur pencatatan denda keterlambatan dan riwayat transaksi penyewa. Denda dapat 
dicatat apabila transaksi berstatus `lunas`, pembayaran pelunasan berstatus `valid`, pengembalian 
berstatus `terlambat`, dan data pengembalian belum memiliki pencatatan denda. 
 
Penentuan kelayakan denda mengikuti status pengembalian yang ditetapkan admin. Selisih waktu antara 
waktu seharusnya dan waktu aktual pengembalian digunakan sebagai informasi pendukung. Total denda 
dihitung berdasarkan jumlah jam keterlambatan dikalikan tarif per jam, dengan tarif awal Rp50.000. 
 
Pengelolaan denda menggunakan tabel `t_sewa`, `t_bayar`, `t_kembali`, dan `t_denda`. Informasi 
kendaraan dan penyewa diperoleh melalui tabel `t_pilih`, `t_mobil`, dan `t_penyewa`. Relasi denda 
dengan pengembalian menggunakan `kode_kembali`. 
 
Setelah pencatatan denda berhasil, status transaksi berubah menjadi `selesai` dan seluruh kendaraan 
dalam transaksi berubah menjadi `tersedia`. Penyimpanan data denda dan perubahan status dilakukan 
secara konsisten menggunakan transaksi basis data. 
 
Riwayat transaksi mengambil seluruh transaksi berdasarkan `user_plg` penyewa yang sedang login. 
Informasi yang disajikan meliputi status transaksi, kendaraan, pembayaran, proses operasional, 
pengembalian, dan denda apabila tersedia. 
 
Implementasi direncanakan menggunakan pemisahan tanggung jawab MVC. Model mengelola pengambilan, 
validasi, perhitungan, dan penyimpanan data; Controller menangani permintaan, pengendalian akses, 
serta alur proses; sedangkan View menyajikan informasi denda dan riwayat transaksi. 

## C. Implementasi Model Denda dan Riwayat Transaksi 
 
### C.1. Implementasi Model Denda 

Model Denda diimplementasikan pada `application/models/Denda_model.php` menggunakan PHP dan MySQLi. 
 
File ini menyediakan method untuk: 
 - Mengambil daftar pengembalian terlambat yang belum memiliki denda. - Mengambil daftar denda yang sudah tercatat. - Mengambil detail pengembalian dan detail bukti denda. - Mengambil daftar kendaraan dalam transaksi. - Membuat kode denda dengan format `FINE/YYYYMMDD/N`. - Memproses pencatatan denda menggunakan transaksi basis data. 
 
Method `prosesDenda()` memvalidasi persyaratan pengembalian dan status transaksi, mencegah 
pencatatan denda ganda, menyimpan data ke tabel `t_denda`, serta memperbarui status transaksi 
menjadi `selesai` dan status kendaraan menjadi `tersedia`. 
 
Penyimpanan denda dan perubahan status dilakukan dalam satu transaksi basis data. Apabila proses 
mengalami kegagalan, perubahan dibatalkan melalui mekanisme `rollback`. 

### C.2. Implementasi Model Riwayat Transaksi 
 
Model Riwayat Transaksi diimplementasikan pada `application/models/Transaksi_model.php` melalui 
penambahan method `getRiwayatTransaksi()` menggunakan PHP dan MySQLi. 
 
Method ini digunakan untuk mengambil seluruh riwayat transaksi berdasarkan identitas penyewa 
(`user_plg`), meliputi: 
 - Data utama transaksi dari tabel `t_sewa`. - Rincian kendaraan dari tabel `t_pilih` dan `t_mobil`. - Riwayat pembayaran dari tabel `t_bayar`. - Data pengembalian dari tabel `t_kembali` yang dihubungkan melalui `kode_bayar`. - Data denda dari tabel `t_denda` yang ditelusuri melalui relasi pengembalian dan pembayaran. 
 
Pengambilan data dilakukan menggunakan prepared statement. Setiap kelompok data disusun berdasarkan 
`kode_sewa` agar kendaraan, pembayaran, pengembalian, dan denda dapat ditampilkan sesuai transaksi 
masing-masing. 
 
Total denda dihitung berdasarkan perkalian `telat_jam` dengan `tarif_per_jam` tanpa menambahkan 
kolom total denda pada tabel `t_denda`. Data riwayat diurutkan berdasarkan tanggal mulai transaksi 
secara menurun sehingga transaksi terbaru ditampilkan lebih dahulu. 

### D.1. Membuat Controller Denda 
 
Controller Denda dibuat pada `application/controllers/Denda_controller.php` untuk menangani proses 
pengelolaan denda oleh admin. 
 
Controller ini menyediakan method untuk: 
 - `index()` menampilkan daftar pengembalian terlambat yang belum memiliki denda dan daftar denda 
yang telah tercatat. - `detail()` menampilkan detail pengembalian terlambat beserta kendaraan dalam transaksi. - `cetak()` menampilkan bukti denda yang telah dicatat. - `proses()` menerima jumlah jam keterlambatan dan tarif per jam, kemudian meneruskan pencatatan 
kepada Model. 
 
Controller membatasi akses menggunakan `require_admin_login()` dan memeriksa metode HTTP melalui 
`wajibMetode()`. Permintaan untuk menampilkan halaman menggunakan GET, sedangkan pemrosesan denda 
menggunakan POST. 
Setelah proses berhasil atau gagal, pesan hasil disimpan dalam session dan pengguna diarahkan 
melalui `redirectDenganPesan()` menggunakan pola Post-Redirect-Get (PRG). Validasi aturan bisnis dan 
penyimpanan data tetap dilakukan oleh `Denda_model.php`.

### D.2. Memodifikasi Controller Penyewa untuk Menampilkan Riwayat Transaksi 
 
Berkas `application/controllers/Penyewa_controller.php` dimodifikasi dengan menambahkan method 
`riwayatTransaksi()`. Method ini menangani permintaan halaman riwayat transaksi penyewa yang sedang 
login. 
 
Proses yang diterapkan meliputi: 
 
1. Memeriksa session `penyewa_user_plg` untuk memastikan penyewa telah login. 
2. Membatasi akses halaman menggunakan metode HTTP GET. 
3. Mengambil identitas penyewa dari session. 
4. Memanggil `getRiwayatTransaksi()` pada `Transaksi_model` untuk memperoleh data transaksi milik 
penyewa. 
5. Mengirimkan data riwayat transaksi dan jumlah kendaraan pada keranjang aktif ke view 
`penyewa/riwayat_transaksi`. 
6. Menangani kesalahan pengambilan data menggunakan pencatatan error dan respons HTTP 500. 
 
Penambahan method ini mempertahankan pemisahan tanggung jawab MVC. Controller menangani validasi 
akses dan alur permintaan, Model mengambil data dari basis data, sedangkan View menampilkan riwayat 
transaksi. 
 
**Verifikasi:** 
 - Pastikan method `riwayatTransaksi()` berada di dalam class `Penyewa_controller`. - Pastikan pemanggilan `getRiwayatTransaksi()` sesuai dengan method pada `Transaksi_model`. - Pastikan view `penyewa/riwayat_transaksi` tersedia. - Pastikan route `penyewa/riwayat-transaksi` mengarah ke `Penyewa_controller/riwayatTransaksi`. 

### E.1. Menambahkan Route Denda dan Riwayat Transaksi 
 
Berkas `application/config/routes.php` dimodifikasi dengan menambahkan lima route P13 tanpa 
menghapus route dari pertemuan sebelumnya. 
 
Route yang ditambahkan: 
 
| URL                         | Tujuan                    | 
| --------------------------- | ------------------------- | 
| `admin/denda`               | Daftar denda              | 
| `admin/denda/detail/(:any)` | Detail denda              | 
| `admin/denda/proses/(:any)` | Proses pencatatan denda   | 
| `admin/denda/cetak/(:any)`  | Pencetakan bukti denda    | 
| `penyewa/riwayat-transaksi` | Riwayat transaksi penyewa | 
 
Route denda diarahkan ke `Denda_controller`, sedangkan route riwayat transaksi diarahkan ke method 
`riwayatTransaksi()` pada `Penyewa_controller`. 
 
**Verifikasi:** 
 - Route P2–P12 tetap dipertahankan. - Seluruh route P13 mengarah ke Controller dan method yang sesuai. - Tidak terdapat duplikasi pemetaan URL. - Pengujian akses URL dilakukan setelah integrasi Controller dan View selesai. 

### E.2. Mengintegrasikan Menu Denda pada Sidebar Admin 
 
Berkas `application/views/templates/sidebar.php` dimodifikasi dengan menambahkan menu **Denda 
Keterlambatan** pada navigasi admin. 
 
Menu ditempatkan setelah menu **Pengembalian Kendaraan** dan diarahkan ke URL `admin/denda` melalui 
fungsi `site_url()`. 
 
Ikon `fa-money` digunakan untuk menandai menu denda. Fungsi `htmlspecialchars()` diterapkan pada URL 
untuk mengamankan nilai atribut HTML. 
 
**Verifikasi:** 
 - Menu Denda Keterlambatan tampil pada sidebar admin. - Menu mengarah ke halaman `admin/denda`. - Menu-menu dari pertemuan sebelumnya tetap tersedia. - Tampilan dan navigasi sidebar tidak mengalami perubahan yang tidak diperlukan.

### E.3. Mengintegrasikan Navigasi Riwayat pada Navbar Penyewa 
 
Berkas `application/views/templates/navbar.php` dimodifikasi dengan menambahkan menu **Riwayat** 
pada navigasi penyewa. 
 
Menu diarahkan ke URL `penyewa/riwayat-transaksi` melalui fungsi `site_url()`. Fungsi `e()` 
diterapkan untuk mengamankan URL sebagai atribut HTML.  
 
**Verifikasi:** 
 - Menu Riwayat tersedia pada navbar penyewa. - Menu mengarah ke halaman `penyewa/riwayat-transaksi`. - Menu hanya ditambahkan pada navigasi penyewa. - Menu navigasi dari pertemuan sebelumnya tetap dipertahankan. - Pengujian akses dan tampilan halaman dilakukan setelah integrasi View selesai. 


### F.1. Membuat View Daftar Denda (`denda.php`) 
 
Berkas `application/views/admin/denda.php` dibuat sebagai halaman administrasi untuk menampilkan 
pengembalian terlambat yang belum didenda dan pengembalian terlambat yang dendanya sudah tercatat. 
 
Halaman menampilkan informasi transaksi, penyewa, waktu pengembalian, pembayaran, jumlah kendaraan, 
dan informasi denda. Admin dapat membuka halaman detail untuk memproses denda atau membuka bukti 
denda untuk dicetak. 
 
View menerima data dari Controller melalui variabel `$daftarDenda`, `$daftarDendaTercatat`, dan 
`$flash`. Proses pengambilan data tetap menjadi tanggung jawab Model, sedangkan View bertugas 
menyajikan data. 
 
**Verifikasi:** 
 - Halaman daftar denda menggunakan template AdminLTE. - Daftar pengembalian terlambat dan daftar denda tercatat ditampilkan secara terpisah. - Kondisi daftar kosong ditangani. - Tautan Detail / Proses dan Cetak Bukti Denda mengarah ke route yang sesuai. - Keluaran data diamankan sebelum ditampilkan ke HTML. 

### F.2. Membuat View Detail dan Proses Denda (`denda_detail.php`) 
 
Berkas `application/views/admin/denda_detail.php` dibuat untuk menampilkan informasi lengkap 
pengembalian terlambat dan menyediakan formulir pencatatan denda. 
 
Halaman menampilkan informasi transaksi, penyewa, pembayaran pelunasan, pengembalian kendaraan, dan 
daftar kendaraan dalam transaksi. Admin dapat menentukan jumlah jam keterlambatan serta tarif denda 
per jam sebelum menyimpan pencatatan denda. 
 
Durasi keterlambatan dihitung berdasarkan waktu pengembalian terjadwal dan aktual. Sistem memberikan 
rekomendasi jumlah jam dengan pembulatan ke atas, tetapi keputusan jumlah jam dan tarif akhir tetap 
berada pada admin. 
 
Formulir mengirimkan data `telat_jam` dan `tarif_per_jam` menggunakan metode POST ke route 
`admin/denda/proses/{kode_kembali}`. Estimasi total denda diperbarui menggunakan JavaScript, 
sedangkan validasi dan penyimpanan dilakukan oleh Controller dan Model. 
 
**Verifikasi:** 
 - Informasi transaksi, penyewa, pembayaran, dan pengembalian ditampilkan. - Daftar kendaraan dalam transaksi ditampilkan. - Rekomendasi jumlah jam dan tarif awal ditampilkan. - Estimasi total denda berubah ketika input diperbarui. - Formulir mengirimkan data melalui metode POST. - Tombol Simpan Denda dan navigasi kembali berfungsi sesuai route yang ditetapkan. 

### F.3. Membuat View Cetak Bukti Denda (`denda_cetak.php`) 
Berkas `application/views/admin/denda_cetak.php` dibuat untuk menampilkan bukti pencatatan denda 
keterlambatan yang dapat dicetak oleh admin. 
Dokumen memuat kode denda, kode pengembalian, kode transaksi, identitas penyewa, rincian kendaraan, 
jumlah jam keterlambatan, tarif denda per jam, total denda, dan informasi pelunasan transaksi. 
Total denda dihitung berdasarkan perkalian jumlah jam keterlambatan dengan tarif denda per jam. 
Tampilan cetak diatur menggunakan CSS `@media print` dengan ukuran kertas A4 orientasi potret. 
Navigasi administrasi dan tombol yang tidak diperlukan disembunyikan ketika dokumen dicetak. 
**Verifikasi:** - Data denda dan transaksi ditampilkan sesuai kode denda yang dipilih. - Identitas penyewa dan rincian kendaraan ditampilkan. - Total denda sesuai hasil perhitungan. - Informasi pelunasan ditampilkan. - Tombol Cetak Bukti Denda menjalankan fasilitas cetak peramban. - Tata letak cetak menggunakan ukuran A4 potret. - Elemen navigasi tidak ikut tercetak.

### F.4. Membuat View Riwayat Transaksi Penyewa 
Membuat file `application/views/penyewa/riwayat_transaksi.php` untuk menampilkan riwayat transaksi 
penyewa. Informasi yang ditampilkan meliputi status transaksi, rincian kendaraan, pembayaran, 
pengembalian, dan denda keterlambatan. 
View menggunakan template penyewa yang terdiri atas `header.php`, `navbar.php`, dan `footer.php`. 
Data transaksi diterima melalui variabel `$riwayat` yang dikirimkan oleh `Penyewa_controller` 
berdasarkan hasil pengolahan `Transaksi_model`. 
Rincian pembayaran, pengembalian, dan denda ditampilkan menggunakan komponen Bootstrap Collapse. 
Informasi internal pengembalian (`ket_blk`) tidak ditampilkan kepada penyewa. 
**Verifikasi:** - View dapat diakses melalui route `penyewa/riwayat-transaksi`. - Daftar transaksi dan rincian datanya ditampilkan sesuai hasil query.

