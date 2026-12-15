# pertemuan-12

# P12 - Penyelesaian atau Pengembalian Objek Transaksi dengan MVC 
## A. Dokumentasi Persiapan Baseline P11 
### A.1. Workspace dan Artefak P11 
Artefak P11 telah disalin ke workspace `dpwl-nim\` sebagai dasar pengembangan P12. Pengembangan 
dilakukan secara kumulatif dengan mempertahankan struktur aplikasi dan fitur dari pertemuan 
sebelumnya. 
### A.2. Struktur Aplikasi dan Basis Data 
Struktur aplikasi homemade MVC dan konfigurasi basis data MySQL telah diperiksa. Tabel yang 
digunakan dalam proses pengembalian meliputi `t_sewa`, `t_pilih`, `t_mobil`, `t_bayar`, `t_penyewa

### A.3. Pemeriksaan Fitur Serah Terima P11 
Fitur serah terima kendaraan P11 diperiksa melalui aplikasi. Pemeriksaan mencakup daftar transaksi, 
detail transaksi, informasi penyewa dan kendaraan, proses konfirmasi, pencatatan waktu aktual 
pengambilan, perubahan status, serta pencegahan pemrosesan ulang. 
Hasil pemeriksaan: - Status pengujian: [isi sesuai hasil aktual]. - Temuan: [isi jika terdapat kendala]. - Perbaikan: [isi jika dilakukan]. 

### A.4. Pemeriksaan Fitur Pembayaran dan Pelunasan 
Fitur pembayaran DP, verifikasi pembayaran, dan pelunasan diperiksa melalui aplikasi. Pemeriksaan 
mencakup nominal pembayaran, jenis pembayaran, status verifikasi, keterkaitan pembayaran dengan 
transaksi, perubahan status transaksi, serta penyajian informasi pembayaran. 
Hasil pemeriksaan: - Status pengujian: [isi sesuai hasil aktual]. - Temuan: [isi jika terdapat kendala]. - Perbaikan: [isi jika dilakukan].

### A.5. Dokumentasi dan Repositori Git 
Dokumentasi P12 disiapkan pada `pertemuan-12\README.md`. Workspace `dpwl-nim\` digunakan untuk 
pengembangan aplikasi secara kumulatif, sedangkan hasil pekerjaan disimpan pada direktori 
`pertemuan-12\`. 
Pengelolaan versi dilakukan secara bertahap menggunakan Git dengan perintah `git add .`, `git commit -m`, dan `git push`. 

## B. Analisis Persyaratan Pengembalian Kendaraan 
 
P12 mengembangkan proses pengembalian kendaraan setelah transaksi memenuhi persyaratan pembayaran, 
yaitu pembayaran DP dan pelunasan telah diverifikasi valid. Transaksi yang dapat diproses harus 
berstatus `lunas` dan belum pernah dicatat pada tahap pengembalian. 
 
Proses pengembalian menggunakan tabel `t_sewa`, `t_bayar`, `t_penyewa`, `t_pilih`, `t_mobil`, dan 
`t_kembali`. Data pengembalian dicatat pada tingkat transaksi melalui satu record pada tabel 
`t_kembali`, yang mencakup waktu aktual, kondisi pengembalian, keterangan, dan referensi pembayaran 
pelunasan. 
 
Kondisi pengembalian terdiri atas `normal`, `terlambat`, dan `rusak`. Pengembalian normal mengubah 
status transaksi menjadi `selesai` dan kendaraan menjadi `tersedia`. Pengembalian terlambat 
mempertahankan status transaksi `lunas` untuk menunggu proses denda pada P13, sedangkan kendaraan 
menjadi `tersedia`. Pengembalian rusak mengubah status transaksi menjadi `selesai` dan seluruh 
kendaraan dalam transaksi menjadi `tidaktersedia`. 
 
Implementasi direncanakan menggunakan pemisahan tanggung jawab MVC. Model mengelola pengambilan, 
validasi, dan penyimpanan data; Controller menangani permintaan, pengendalian akses, serta alur 
proses; sedangkan View menyajikan informasi dan formulir pengembalian. 
 
Analisis ini menjadi dasar implementasi pada Bagian C sampai dengan F. Pencatatan denda dan riwayat 
transaksi tidak termasuk ruang lingkup implementasi P12.

## C. Implementasi Model Pengembalian 
 
### File yang Diimplementasikan 
 
`application/models/Pengembalian_model.php` 
 
Model Pengembalian bertanggung jawab untuk mengambil data transaksi yang memenuhi persyaratan 
pengembalian, mengambil detail transaksi, membuat kode pengembalian, memvalidasi persyaratan 
pengembalian, serta menyimpan data pengembalian dan memperbarui status transaksi maupun kendaraan. 
 
### Method Model 
 
| Method | Tanggung Jawab | 
|---|---| 
| `__construct()` | Menginisialisasi koneksi basis data MySQLi. | 
| `getDaftarPengembalian()` | Mengambil daftar transaksi yang memenuhi persyaratan pengembalian. | 
| `getDetailPengembalian()` | Mengambil detail transaksi, penyewa, pembayaran pelunasan, dan 
kendaraan. | 
| `getDaftarKendaraan()` | Mengambil daftar kendaraan berdasarkan transaksi. | 
| `buatKodePengembalian()` | Membuat kode pengembalian dengan format `RET/YYYYMMDD/NN`. | 
| `prosesPengembalian()` | Memvalidasi dan memproses pengembalian, menyimpan data, serta memperbarui 
status transaksi dan kendaraan. | 
 
### Implementasi Basis Data 
 - Pengambilan dan pengolahan data menggunakan prepared statement MySQLi. - Relasi data transaksi, penyewa, pembayaran, dan kendaraan diambil melalui kueri lintas tabel. - Proses penyimpanan menggunakan transaksi basis data (`begin_transaction()`, `commit()`, dan 
`rollback()`) untuk menjaga konsistensi perubahan data. 
 
### Status Implementasi dan Pemeriksaan 
 - [x] Model Pengembalian telah diimplementasikan. - [x] Pemeriksaan sintaks PHP telah dilakukan. - [ ] Pengujian fungsional seluruh skenario pengembalian. - [ ] Pemeriksaan konsistensi data pada tabel `t_kembali`, `t_sewa`, dan `t_mobil`. 
 
**Catatan:** Pengujian fungsional dan pemeriksaan konsistensi data secara menyeluruh dilakukan pada 
tahap F.7 setelah seluruh komponen aplikasi terintegrasi. 

## D. Implementasi Controller Pengembalian 
 
### File yang Diimplementasikan 
 
`application/controllers/Pengembalian_controller.php` 
 
Controller Pengembalian bertanggung jawab menangani permintaan untuk menampilkan daftar transaksi, 
menampilkan detail transaksi, dan memproses pengembalian kendaraan. Controller menggunakan 
`Pengembalian_model` sebagai komponen pengelolaan data dan proses bisnis. 
 
### Method Controller 
 
| Method | Tanggung Jawab | 
|---|---| 
| `__construct()` | Memuat helper autentikasi dan menginisialisasi `Pengembalian_model`. | 
| `index()` | Menampilkan daftar transaksi yang memenuhi persyaratan pengembalian. | 
| `detail()` | Menampilkan detail transaksi berdasarkan kode sewa. | 
| `proses()` | Menerima data formulir dan memanggil Model untuk memproses pengembalian. | 
| `wajibMetode()` | Membatasi permintaan berdasarkan metode HTTP. | 
| `redirectDenganPesan()` | Menyimpan pesan notifikasi dan menerapkan pola Post-Redirect-Get (PRG). 
| 
 
### Pengendalian Akses dan Permintaan 
 - Akses Controller dibatasi menggunakan `require_admin_login()`. - Halaman daftar dan detail menggunakan metode HTTP GET. - Proses pengembalian menggunakan metode HTTP POST. - Pesan hasil proses disimpan melalui session `flash_pengembalian`. - Pengalihan halaman menerapkan pola Post-Redirect-Get (PRG). - Validasi persyaratan bisnis dan pencegahan pengembalian ulang tetap dilakukan oleh Model. 
 
### Status Implementasi dan Pemeriksaan 
 - [x] Controller Pengembalian telah diimplementasikan. - [x] Kesesuaian pemanggilan method Controller dan Model telah diperiksa. - [x] Pemeriksaan sintaks PHP telah dilakukan. - [ ] Pengujian fungsional melalui aplikasi setelah integrasi Route dan View. 

## E. Integrasi Route dan Menu Pengembalian Kendaraan 
 
### File yang Diubah 
 
1. `application/config/routes.php` 
2. `application/views/templates/sidebar.php` 
 
### Implementasi Route 
 
Menambahkan tiga route untuk menghubungkan URL dengan `Pengembalian_controller`: 
 
| URL | Controller dan Method | 
|---|---| 
| `admin/pengembalian` | `Pengembalian_controller/index` | 
| `admin/pengembalian/detail/(:any)` | `Pengembalian_controller/detail/$1` | 
| `admin/pengembalian/proses/(:any)` | `Pengembalian_controller/proses/$1` | 
 
### Implementasi Menu 
 
Menambahkan menu **Pengembalian Kendaraan** pada sidebar admin dengan tautan menuju 
`admin/pengembalian`. 
 
### Pemeriksaan 
 - [x] Pemetaan ketiga route telah diperiksa. - [x] Kesesuaian nama Controller dan method telah diperiksa. - [x] Tautan menu Pengembalian Kendaraan telah diperiksa. - [ ] Pengujian navigasi melalui browser setelah View selesai diimplementasikan. 
 
**Catatan:** Pengujian navigasi dan integrasi melalui aplikasi dilakukan pada tahap F.7. 

### F.3. Menampilkan Informasi Transaksi dan Seluruh Kendaraan 
View detail menampilkan informasi transaksi, identitas penyewa, periode sewa, tanggal dan waktu 
pengambilan, serta status transaksi. Informasi tersebut diterima melalui variabel `$detail` dari 
Controller. 
Seluruh kendaraan yang terkait dengan transaksi ditampilkan melalui `$daftarKendaraan`. Informasi 
yang disajikan meliputi nomor polisi, nama kendaraan, tarif snapshot per hari, lama sewa, dan status 
kendaraan. 
Pengembalian dicatat untuk seluruh kendaraan dalam satu transaksi. Oleh karena itu, admin perlu 
memeriksa seluruh kendaraan sebelum menentukan kondisi pengembalian.

### F.4. Menampilkan Informasi Pembayaran Pelunasan

View detail menampilkan kode pembayaran, tanggal pembayaran, nominal pelunasan, metode pembayaran, 
dan status pembayaran. Informasi tersebut diterima melalui variabel `$detail` dari Controller. 
 
Kode pembayaran pelunasan dikirim melalui input tersembunyi `kode_bayar` pada formulir pengembalian. 
Model tetap melakukan validasi untuk memastikan pembayaran berstatus valid, merupakan pembayaran 
milik transaksi yang diproses, dan belum pernah digunakan untuk pencatatan pengembalian. 

### F.5. Menampilkan Formulir dan Persyaratan Pengembalian 
 
View detail menyediakan formulir untuk mencatat kondisi pengembalian kendaraan. Formulir ditampilkan 
apabila transaksi berstatus `lunas`, kode pembayaran pelunasan tersedia, dan daftar kendaraan tidak 
kosong. 
 
Formulir menyediakan pilihan kondisi `normal`, `terlambat`, dan `rusak`, serta kolom keterangan yang 
wajib diisi dengan batas maksimal 255 karakter. Data dikirim menggunakan metode HTTP POST ke route 
proses pengembalian berdasarkan kode transaksi. 
 
Atribut `required` dan `maxlength` digunakan untuk membantu validasi masukan pada sisi peramban. 
Validasi akhir persyaratan pengembalian tetap dilakukan oleh Model. 

### F.6. Menampilkan Kondisi Kendaraan dan Keterangan Pengembalian 
 
Formulir pengembalian menyediakan tiga pilihan kondisi, yaitu `normal`, `terlambat`, dan `rusak`. 
 - Kondisi `normal` mengubah status transaksi menjadi `selesai` dan seluruh kendaraan menjadi 
`tersedia`. - Kondisi `terlambat` mempertahankan status transaksi `lunas` sampai denda diterbitkan dan dibayar 
pada P13, sedangkan seluruh kendaraan menjadi `tersedia`. - Kondisi `rusak` mengubah status transaksi menjadi `selesai` dan seluruh kendaraan dalam transaksi 
menjadi `tidaktersedia`.
Admin wajib mengisi keterangan kondisi pengembalian dengan panjang maksimal 255 karakter. Jika salah 
satu kendaraan dinyatakan rusak, seluruh kendaraan dalam transaksi sementara menjadi tidak tersedia. 
Admin dapat menyesuaikan status kendaraan yang tidak bermasalah melalui Manajemen Kendaraan. 

### F.7. Pengujian Integrasi View, Controller, dan Model 
 
Pengujian dilakukan melalui aplikasi menggunakan akun admin. Pemeriksaan basis data dilakukan 
melalui phpMyAdmin dengan mencocokkan data pada tabel `t_kembali`, `t_sewa`, dan `t_mobil`. 
 
#### Hasil Pengujian 
 
| No. | Skenario | Hasil Aktual | Status | 
|---|---|---|---| 
| 1 | Menampilkan daftar transaksi siap dikembalikan | ... | ... | 
| 2 | Menampilkan detail transaksi dan seluruh kendaraan | ... | ... | 
| 3 | Pengembalian normal | ... | ... | 
| 4 | Pengembalian terlambat | ... | ... | 
| 5 | Pengembalian rusak | ... | ... | 
| 6 | Transaksi belum lunas | ... | ... | 
| 7 | Pembayaran pelunasan tidak valid atau bukan milik transaksi | ... | ... | 
| 8 | Pembayaran pelunasan sudah digunakan | ... | ... | 
| 9 | Transaksi tanpa kendaraan | ... | ... | 
| 10 | Keterangan kosong | ... | ... | 
| 11 | Keterangan melebihi 255 karakter | ... | ... | 
| 12 | Kegagalan penyimpanan dan rollback | ... | ... | 
 
#### Pemeriksaan Basis Data 
 
Pemeriksaan dilakukan terhadap: 
 - `t_kembali`: pencatatan pengembalian dan referensi pembayaran. - `t_sewa`: perubahan status transaksi. - `t_mobil`: perubahan status seluruh kendaraan dalam transaksi. 
 
#### Catatan Pengujian dan Debugging 
 
Tuliskan kendala yang ditemukan, penyebabnya, tindakan perbaikan, dan hasil pengujian ulang. 
 
**Kesimpulan Pengujian:**   
[Isi berdasarkan hasil pengujian aktual. Nyatakan skenario yang berhasil, gagal, atau belum diuji.] 