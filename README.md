# Sistem Informasi Job Fair — Polres Pasuruan

Aplikasi web resmi untuk memfasilitasi penyelenggaraan **Job Fair (Bursa Kerja)** di **Polres Pasuruan — Kepolisian Negara Republik Indonesia Daerah Jawa Timur**.

Dibangun menggunakan **CodeIgniter 4**, **MySQL**, dan **Bootstrap 5** dengan alur *paperless* berbasis pemindaian **QR Code** mulai dari check-in kehadiran di meja registrasi hingga pengiriman lamaran kerja langsung di booth perusahaan.

---

## Fitur Utama

### 1. Pencari Kerja (Peserta / Pelamar)
- **Akun Multi-Tahun & Reset Mandiri:** Akun dan profil tersimpan lintas tahun (cukup 1 kali daftar untuk mengikuti event berikutnya), dilengkapi fitur **Lupa Kata Sandi** mandiri dengan verifikasi NIK & Nomor HP.
- **Biodata & Domisili Sederhana:** Pengisian profil praktis dengan 1 kolom **Kabupaten / Kota Domisili**, data pendidikan, pengalaman kerja, keahlian/sertifikat pelatihan, serta penanda penyandang disabilitas.
- **Hemat Penyimpanan Hosting:**
  - Satu-satunya file yang diunggah ke server hanya **Pas Foto** (JPG/PNG maks. 1 MB, otomatis diperkecil).
  - Seluruh dokumen lamaran (**CV, Ijazah Terakhir, Sertifikat Pelatihan, KTP, dll.**) digabung menjadi **1 file PDF** oleh peserta dan diisikan melalui **1 input Link Google Drive**.
- **Sesi Kedatangan & Kartu QR (PDF):** Memilih sesi kedatangan yang kuotanya masih tersedia, dapat pindah sesi sebelum check-in, dan mengunduh **Kartu Peserta ber-QR Code (PDF)** dengan nomor registrasi berformat `POL<Tahun>-xxxx`.
- **Scan QR Booth & Lamar (*Paperless*):** Memindai poster QR Code di booth perusahaan menggunakan kamera HP, memilih maksimal 1 formasi jabatan per perusahaan, dan memantau riwayat status seleksi serta jadwal panggilan tes.

### 2. Pengaturan Sesi Kedatangan (Opsional / Anti-Penumpukan)
- Admin dapat **mengaktifkan atau menonaktifkan** fitur pembagian sesi kedatangan per event.
- Kuota pendaftar per sesi diatur oleh Admin dan dijaga dengan transaksi database (`SELECT ... FOR UPDATE`) agar kuota tidak terlampaui.
- Aturan fleksibel saat petugas memindai peserta yang hadir di luar jam sesinya: **tampilkan peringatan saja** atau **tolak check-in**.
- Tersedia fitur **Bagi Otomatis** untuk menyebar peserta tanpa sesi ke sesi yang masih kosong.

### 3. Perusahaan Peserta (Exhibitor / HRD)
- Akun dibuatkan oleh Admin Panitia (1 akun per perusahaan) dan dilengkapi fitur **Lupa Kata Sandi** mandiri (verifikasi Nomor Booth & Nomor HP HRD).
- Mengelola profil perusahaan, logo, formasi lowongan kerja, kuota kebutuhan, serta penanda **Lowongan Ramah Disabilitas**.
- Mencetak **Poster QR Booth (PDF)** siap tempel di meja booth.
- Menyaring pelamar, membuka link PDF berkas gabungan pelamar, mengubah status seleksi (**Lolos Berkas, Panggil Tes/Interview + Jadwal & Lokasi, Diterima, Ditolak**) secara satuan maupun massal, mengirim notifikasi via **Email** atau **WhatsApp**, serta mengunduh data pelamar & rekap penempatan ke **Excel (.xlsx)**.

### 4. Petugas Registrasi (Meja Depan)
- Memindai Kartu QR Peserta menggunakan kamera HP/laptop langsung dari browser atau pencarian manual berdasarkan NIK/Nama.
- Menampilkan foto peserta, detail registrasi, dan indikator kesesuaian jadwal sesi kedatangan.

### 5. Admin Panitia & Pimpinan
- **Dashboard Real-Time Hari-H:** Grafik dan angka pendaftar vs hadir (check-in), kehadiran per sesi, jumlah lamaran masuk, dan penempatan kerja yang diperbarui otomatis setiap 15 detik.
- **Rekap Penempatan & Laporan Komprehensif:** Statistik pelamar per perusahaan/jabatan, demografi (gender, kelompok usia, pendidikan, Kabupaten/Kota domisili, disabilitas), tingkat penempatan kerja, dan evaluasi survei kepuasan.
- **Export Laporan:** Unduh rekapitulasi **Excel (.xlsx)** dan cetak **Laporan Resmi Berkop Polres Pasuruan (PDF)**.
- **Pengelolaan Lengkap:** Kelola event, sesi, perusahaan/booth, data pencari kerja (reset password, aktif/nonaktif akun, export Excel), akun internal (Admin, Petugas, Pimpinan), kuesioner survei, serta pengaturan kop instansi & **Antrean Email SMTP** (`email_queue`).

---

## Teknologi & Library

| Komponen | Teknologi |
|---|---|
| Framework Backend | **CodeIgniter 4.7** (PHP 8.2+) |
| Basis Data | **MySQL / MariaDB** (18 Tabel Terindeks) |
| Frontend UI | **Bootstrap 5.3**, Bootstrap Icons, DataTables, Chart.js |
| Pemindai QR Kamera | `html5-qrcode` |
| Generator QR Code | `chillerlan/php-qrcode` |
| Generator PDF | `dompdf/dompdf` |
| Generator Excel | `phpoffice/phpspreadsheet` |

---

## Panduan Instalasi (Lokal / Hosting)

### 1. Persyaratan Sistem
- PHP **8.2** atau lebih baru (dengan ekstensi `intl`, `mbstring`, `gd`, `zip`, `mysqli`, `curl` aktif)
- MySQL / MariaDB
- Composer
- **HTTPS** aktif pada domain produksi (wajib agar browser mengizinkan akses kamera untuk pemindai QR Code)

### 2. Langkah Instalasi
1. **Clone repository:**
   ```bash
   git clone https://github.com/Indra-WB/poliran.git poliran
   cd poliran
   ```
2. **Instal dependensi Composer:**
   ```bash
   composer install
   ```
3. **Konfigurasi environment (`.env`):**
   Salin file `env` menjadi `.env`, sesuaikan konfigurasi URL dan database:
   ```ini
   CI_ENVIRONMENT = development

   app.baseURL = 'http://localhost/poliran/'

   database.default.hostname = localhost
   database.default.database = poliran
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```
   Lalu buat `encryption.key` unik:
   ```bash
   php spark key:generate
   ```
4. **Buat Database & Jalankan Migrasi:**
   Buat database `poliran` di MySQL, kemudian jalankan:
   ```bash
   php spark migrate
   ```
5. **Isi Data Awal Bersih (`PoliranSeeder`):**
   Menambahkan pengaturan instansi **Polres Pasuruan** dan 1 akun **Admin** awal (tanpa data dummy transaksi):
   ```bash
   php spark db:seed PoliranSeeder
   ```
   *(Opsional — hanya untuk pengujian lokal)* Setelah membuat minimal 1 event aktif melalui panel Admin, Anda dapat mengisi **3 perusahaan dummy beserta 3 lowongan per perusahaan** (total 9 lowongan):
   ```bash
   php spark db:seed DummyPerusahaanLowonganSeeder
   ```
6. **Jalankan Aplikasi:**
   - Melalui XAMPP: buka `http://localhost/poliran/`
   - Atau melalui server bawaan CI4: `php spark serve`
   - Pada hosting produksi: arahkan **Document Root** domain ke folder `public/`, sesuaikan `app.baseURL`, `Cookie::$path = '/'`, dan ubah `CI_ENVIRONMENT = production`.

> **Catatan Isolasi Session Lokal:** Konfigurasi cookie & session aplikasi ini menggunakan `poliran_session`, `poliran_csrf`, dan prefix `poliran_` dengan `path = '/'` sehingga tetap terisolasi dari proyek CodeIgniter 4 lain di `localhost` sekaligus langsung berjalan di subdomain/domain produksi tanpa ubah path cookie.

---

## Akun Awal & Data Uji Coba

### Akun Awal (`PoliranSeeder`)
| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@polrespasuruan.id` | `Polres2026!` |

*(Akun **Petugas Registrasi** dan **Pimpinan** dapat ditambahkan langsung oleh Admin melalui menu **Akun Petugas/Pimpinan**.)*

### Akun Perusahaan Dummy Opsional (`DummyPerusahaanLowonganSeeder`)
| Perusahaan | Booth | Email Login | Password |
|---|---|---|---|
| **PT Mitra Industri Nusantara** (3 lowongan) | `A-01` | `hrd@mitraindustri.co.id` | `Perusahaan123!` |
| **PT Karya Pangan Sejahtera Tbk** (3 lowongan) | `A-02` | `rekrutmen@karyapangan.co.id` | `Perusahaan123!` |
| **PT Sinergi Logistik & Teknologi** (3 lowongan) | `A-03` | `karir@sinergilogistik.co.id` | `Perusahaan123!` |

---

## Checklist Sebelum Go-Live / Produksi
1. Ganti aset logo bawaan dengan logo resmi **Polres Pasuruan** di:
   - `public/logo.png`
   - `public/logo-white.png`
   - `public/favicon.ico`
2. Perbarui nama pimpinan, NRP/NIP, alamat, dan kredensial **SMTP Email** melalui panel **Admin → Pengaturan & SMTP**.
3. Ganti password akun Admin bawaan (`admin@polrespasuruan.id`).
4. Hapus atau nonaktifkan data perusahaan dummy jika sudah siap menggunakan data asli.
5. Ubah `CI_ENVIRONMENT = production` di `.env` serta pastikan **HTTPS** aktif di domain produksi.

---

## Cron Job Antrean Email

Untuk memproses antrean email notifikasi secara terjadwal di server hosting, tambahkan perintah berikut pada Cron Job (misalnya setiap 5 menit):

```bash
php /path/to/poliran/spark email:kirim
```
