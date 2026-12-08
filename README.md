# Panduan Aplikasi Manajemen Proyek

Aplikasi ini membantu Super Admin dan perusahaan anggota mengelola perusahaan, proyek, dokumen, jadwal kegiatan, laporan progres, dan pengajuan proyek. Panduan ini menjelaskan cara masuk, memahami Dashboard, serta menggunakan menu sesuai hak akses akun.

## 1. Masuk ke aplikasi

1. Buka alamat aplikasi yang diberikan oleh pengelola.
2. Pada halaman depan, pilih **Masuk** atau buka halaman login.
3. Isi **Email** dan **Kata sandi** yang diberikan oleh administrator, lalu pilih **Masuk**.
4. Centang **Ingat saya di perangkat ini** hanya jika perangkat tersebut milik Anda dan aman digunakan.
5. Setelah berhasil masuk, aplikasi menampilkan **Dashboard**.

Akun harus dibuat oleh administrator. Jika akun belum tersedia atau kata sandi terlupa, hubungi Super Admin atau administrator sistem. Saat ini aplikasi belum menyediakan halaman pemulihan kata sandi mandiri.

## 2. Mengenal tampilan setelah masuk

- **Sidebar kiri** berisi menu yang tersedia untuk role akun Anda. Pada layar kecil, menu dapat dibuka atau diperkecil dengan tombol menu.
- **Dashboard** adalah halaman ringkasan. Pilih menu Dashboard di sidebar untuk kembali ke halaman ini.
- **Ikon lonceng** di bagian atas membuka Notifikasi. Angka pada ikon menunjukkan notifikasi yang belum dibaca.
- **Menu akun** di kanan atas menampilkan nama akun, tautan Profil Perusahaan jika tersedia, dan Logout.
- **Pesan berwarna** memberi tahu apakah tindakan berhasil atau perlu diperbaiki. Jika formulir menampilkan kesalahan, periksa kolom yang disebutkan lalu simpan kembali.

## 3. Dashboard

Isi Dashboard mengikuti role dan perusahaan yang terhubung ke akun.

### Super Admin

Dashboard menampilkan ringkasan seluruh data:

- Total perusahaan dan total proyek.
- Jumlah proyek berjalan dan tertunda.
- Grafik status proyek dan jumlah proyek per perusahaan.
- Daftar proyek terbaru, termasuk perusahaan, nilai kontrak, progres, dan status.

### Admin PT dan Staff PT

Dashboard hanya menampilkan data proyek milik perusahaan yang terhubung ke akun:

- Total proyek, proyek berjalan, dan proyek persiapan.
- Total nilai kontrak perusahaan.
- Grafik progres proyek terbaru.
- Daftar proyek terbaru.

Jika ringkasan kosong, pastikan akun sudah terhubung ke perusahaan dan perusahaan tersebut memiliki proyek.

## 4. Role dan menu yang tersedia

### Super Admin

Super Admin mengelola data seluruh perusahaan dan proyek. Menu utamanya:

| Menu | Kegunaan |
| --- | --- |
| **Dashboard** | Melihat ringkasan seluruh perusahaan dan proyek. |
| **Perusahaan** | Membuat, melihat, mengubah, dan mengelola status perusahaan. |
| **Proyek** | Membuat dan mengelola proyek seluruh perusahaan, melihat pengajuan, serta menunjuk PT. |
| **Pengguna** | Membuat dan mengelola akun, perusahaan, role, status, dan kata sandi pengguna. |
| **Berita** | Membuat, mengubah, mempublikasikan, dan menghapus berita halaman awal. |
| **Laporan** | Melihat laporan progres yang disetujui, memfilter data, dan mengekspor CSV. |
| **Notifikasi** | Membaca pemberitahuan terkait aktivitas aplikasi. |

### Admin PT

Admin PT bekerja pada perusahaan yang terhubung ke akunnya. Menu yang umumnya tersedia:

| Menu | Kegunaan |
| --- | --- |
| **Dashboard** | Melihat ringkasan proyek perusahaan sendiri. |
| **Proyek** | Melihat proyek perusahaan, membuka detail, dan mengelola data proyek yang diizinkan. |
| **Proyek Tersedia** | Melihat proyek yang dibuka untuk pengajuan dan mengirim proposal atas nama perusahaan. |
| **Profil Perusahaan** | Memperbarui informasi dan logo perusahaan melalui menu akun. |
| **Notifikasi** | Membaca pemberitahuan terkait aktivitas aplikasi. |

Menu **Laporan** hanya muncul jika role akun memiliki izin laporan; pada konfigurasi saat ini menu tersebut tersedia untuk Super Admin.

### Staff PT

Staff PT hanya melihat data perusahaan yang terhubung ke akunnya. Menu yang umumnya tersedia:

| Menu | Kegunaan |
| --- | --- |
| **Dashboard** | Melihat ringkasan proyek perusahaan sendiri. |
| **Proyek** | Melihat proyek dan detail yang dapat diakses, termasuk dokumen serta riwayat progres. |
| **Proyek Tersedia** | Melihat proyek terbuka dan mengirim proposal untuk perusahaan, jika perusahaan belum mengajukan proyek tersebut. |
| **Notifikasi** | Membaca pemberitahuan terkait aktivitas aplikasi. |

Staff PT tidak dapat mengubah Profil Perusahaan, mengelola akun pengguna, mengubah detail proyek, atau mengirim laporan progres. Menu yang tampil dapat berbeda jika administrator mengubah role atau hak akses akun.

> **Catatan pengelolaan akun PT:** menu **Pengguna** saat ini hanya ditampilkan untuk Super Admin. Jika perusahaan memerlukan akun Admin PT atau Staff PT tambahan, minta Super Admin membuat atau memperbarui akun tersebut.

## 5. Panduan menu Super Admin

### Berita

1. Buka **Berita**, lalu pilih **Tambah Berita**.
2. Isi judul dan isi berita, serta tambahkan gambar jika diperlukan (JPG, PNG, atau WebP, maksimal 10 MB).
3. Pilih **Draft** untuk menyimpan tanpa menampilkan ke publik, atau **Publikasikan** agar berita tampil di halaman awal. Pilih **Simpan**.
4. Gunakan **Edit** untuk memperbarui berita atau mengembalikannya ke draft, dan **Hapus** untuk menghapusnya. Pengunjung dapat membuka berita lengkap dari halaman awal.

### 5.1 Perusahaan

1. Buka **Perusahaan**.
2. Pilih **Tambah Perusahaan** untuk membuat data perusahaan.
3. Isi kode dan nama perusahaan serta email. Telepon, NPWP, nama direktur, dan alamat dapat dilengkapi bila tersedia.
4. Tentukan status **Aktif** atau **Nonaktif**, lalu pilih **Simpan**.
5. Gunakan tombol pada baris perusahaan untuk melihat, mengubah, atau menghapus data.

Periksa kode dan nama sebelum menyimpan agar tidak tertukar dengan perusahaan lain. Perusahaan yang masih memiliki pengguna tidak dapat dihapus. Status perusahaan dan kode perusahaan hanya dikelola oleh Super Admin.

### 5.2 Proyek

1. Buka **Proyek**, lalu pilih **Tambah Proyek**.
2. Isi kode dan nama proyek, nilai kontrak, serta informasi lain seperti lokasi, nomor kontrak, tanggal, status, progres, dan deskripsi.
3. Jika proyek boleh dilihat pada halaman publik dan diajukan perusahaan, aktifkan pilihan **Tampilkan proyek di halaman publik**. Pilih juga informasi proyek yang boleh ditampilkan.
4. Pilih **Simpan**. Dari daftar proyek, gunakan tombol lihat untuk membuka detail atau tombol edit untuk memperbarui data.
5. Pada detail proyek, buka **Dokumen**, **Progres**, atau **Timeline** untuk mengelola informasi pendukung.

Status proyek yang tersedia adalah **Draft**, **Persiapan**, **Berjalan**, **Tertunda**, **Selesai**, dan **Dibatalkan**. Progres ditampilkan dalam rentang 0-100%.

#### Meninjau pengajuan dan menunjuk PT

1. Buka detail proyek publik yang memiliki pengajuan.
2. Periksa nama perusahaan, pengaju, tanggal, dan unduh proposal untuk ditinjau.
3. Pilih **Tunjuk PT** pada pengajuan yang dipilih.

Setelah PT ditunjuk, pengajuan proyek ditutup dan penunjukan tersebut tidak dapat diubah dari aplikasi. Pastikan proposal dan perusahaan sudah benar sebelum mengonfirmasi.

### 5.3 Pengguna

1. Buka **Pengguna**, lalu pilih **Tambah Pengguna**.
2. Isi nama lengkap, username, email, perusahaan, kata sandi, role, dan status.
3. Pilih role sesuai tanggung jawab: **Super Admin**, **Admin PT**, atau **Staff PT**. Pilih perusahaan yang tepat untuk akun PT.
4. Pilih **Simpan**. Gunakan tombol lihat atau edit pada daftar untuk memeriksa dan memperbarui akun.
5. Untuk mengganti kata sandi pengguna, buka **Edit Pengguna**, isi kata sandi baru dan konfirmasinya, lalu simpan. Jika kata sandi tidak diubah, biarkan kolom kata sandi kosong.

Pilih status **Aktif** atau **Nonaktif** sesuai kebijakan pengelolaan akun. Catatan: status tersebut saat ini tidak diperiksa saat login; proses login memvalidasi email dan kata sandi. Kata sandi harus memenuhi aturan pada formulir. Jangan membagikan kata sandi melalui README atau kanal publik. Akun yang sedang digunakan tidak dapat dihapus oleh pemilik akun itu sendiri.

### 5.4 Laporan

1. Buka **Laporan**.
2. Pilih perusahaan dan/atau tanggal awal serta tanggal akhir untuk mempersempit hasil.
3. Pilih **Terapkan** untuk melihat ringkasan dan riwayat laporan yang cocok. Gunakan **Reset** untuk menghapus filter.
4. Pilih **Ekspor CSV** untuk mengunduh hasil sesuai filter yang sedang digunakan.

Laporan yang ditampilkan adalah laporan progres yang sudah disetujui. Periksa filter tanggal sebelum mengekspor.

## 6. Panduan Admin PT dan Staff PT

### 6.1 Proyek

1. Buka **Proyek** dan pilih proyek untuk melihat detail.
2. Periksa status, progres, nilai kontrak, dokumen, riwayat progres, serta timeline.
3. Admin PT dapat mengubah detail proyek milik perusahaannya jika tombol edit tersedia. Staff PT dapat melihat detail, tetapi tidak dapat mengubah data proyek.

Setiap akun PT hanya dapat mengakses proyek milik perusahaan yang terhubung ke akun tersebut. Jika proyek perusahaan tidak terlihat, hubungi Super Admin untuk memeriksa penunjukan perusahaan dan status akun.

### 6.2 Proyek Tersedia dan proposal

1. Buka **Proyek Tersedia**.
2. Baca informasi proyek yang ditampilkan.
3. Pilih proyek yang ingin diikuti, lampirkan proposal berformat PDF, DOC, atau DOCX dengan ukuran maksimal 2 MB, lalu pilih **Kirim Proposal**.
4. Kembali ke halaman **Proyek Tersedia** untuk memeriksa status pengajuan dan mengunduh proposal yang telah dikirim.

Setiap perusahaan hanya dapat mengirim satu proposal untuk satu proyek. Jika tombol pengajuan tidak tersedia, perusahaan mungkin sudah pernah mengajukan atau proyek sudah ditutup.

### 6.3 Dokumen proyek

1. Buka detail proyek, lalu pilih **Dokumen**.
2. Untuk menambahkan berkas, pilih **Unggah Dokumen**, isi nama dokumen dan kategori, pilih berkas, lalu simpan. Deskripsi bersifat opsional.
3. Pilih **Unduh** untuk mengambil berkas yang tersedia.

Kategori dokumen antara lain Kontrak, SPK, RAB, Gambar Kerja, Berita Acara, Invoice, Dokumen Pendukung, dan Dokumentasi Foto. Aplikasi hanya menerima jenis berkas yang diizinkan oleh formulir. Hak menghapus dokumen dibatasi sesuai role.

### 6.4 Laporan progres proyek

Admin PT dapat mengirim laporan progres proyek:

1. Buka detail proyek, lalu pilih **Progres**.
2. Isi persentase progres dan tanggal laporan. Tambahkan deskripsi atau bukti progres bila diperlukan.
3. Pilih **Kirim Laporan**.
4. Periksa status laporan pada riwayat. Laporan yang menunggu persetujuan belum masuk ke menu Laporan.

Super Admin meninjau dan menyetujui laporan. Staff PT dapat melihat riwayat progres, tetapi tidak dapat mengirim laporan progres.

### 6.5 Timeline proyek

Admin PT dapat menambahkan aktivitas pada proyek:

1. Buka detail proyek, lalu pilih **Timeline**.
2. Pilih **Tambah Aktivitas Timeline**.
3. Isi nama aktivitas, tanggal mulai dan selesai, status, serta deskripsi bila diperlukan.
4. Simpan. Gunakan tombol edit atau hapus pada daftar untuk memperbarui aktivitas.

Status aktivitas timeline: **Belum Dimulai**, **Berjalan**, **Selesai**, atau **Tertunda**. Staff PT dapat melihat timeline, tetapi tidak dapat mengubahnya.

### 6.6 Profil Perusahaan

Admin PT dapat mengubah profil melalui menu nama akun di bagian atas, lalu pilih **Profil Perusahaan**. Informasi yang dapat diperbarui mencakup nama, email, telepon, NPWP, nama direktur, alamat, dan logo. Logo menerima JPG, PNG, atau WebP, maksimal 2 MB dan 2000 x 2000 piksel.

Kode dan status perusahaan hanya dapat diubah oleh Super Admin. Staff PT tidak memiliki menu Profil Perusahaan.

## 7. Notifikasi dan keluar dari aplikasi

- Pilih ikon lonceng atau menu **Notifikasi** untuk melihat pemberitahuan.
- Pilih **Buka** untuk menandai notifikasi sebagai sudah dibaca dan membuka tujuan terkait jika tersedia.
- Gunakan **Tandai semua dibaca** jika tersedia dan Anda sudah memeriksa daftar.
- Untuk mengakhiri sesi, pilih **Logout** dari menu akun atau tombol Logout.

## 8. Hal yang perlu diperhatikan

- Periksa nama perusahaan dan proyek sebelum menyimpan perubahan.
- Penghapusan proyek dapat menghapus data dokumen, laporan progres, dan timeline yang terkait. Pastikan data tersebut memang tidak diperlukan lagi.
- Gunakan hak akses sesuai tanggung jawab. Jangan membagikan akun atau kata sandi kepada orang lain.
- Jika menu atau tombol tidak muncul, role akun mungkin tidak memiliki izin untuk tindakan tersebut. Hubungi Super Admin.

## Menjalankan aplikasi di komputer lokal

Persyaratan: PHP 8.3 atau lebih baru, Composer, Node.js dan npm, serta MySQL.

1. Buat database MySQL bernama `dbproyek`.
2. Salin `.env.example` menjadi `.env`, lalu sesuaikan pengaturan koneksi database.
3. Jalankan perintah berikut dari folder aplikasi:

   ```sh
   composer install
   php artisan key:generate
   npm install
   php artisan migrate
   npm run build
   ```

4. Untuk membuat data contoh pada lingkungan lokal, jalankan `php artisan db:seed`. Data contoh hanya untuk pengembangan; jangan gunakan akun atau kata sandi demo sebagai kredensial produksi.
5. Jalankan aplikasi dengan `php artisan serve`, lalu buka alamat lokal yang ditampilkan di terminal.

## Pengujian

```sh
php artisan test
```
