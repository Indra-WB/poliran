# Sistem Informasi Job Fair — Polres Pasuruan (`POLIRAN`)

Aplikasi web resmi untuk memfasilitasi penyelenggaraan **Job Fair (Bursa Kerja)** di **Polres Pasuruan — Kepolisian Negara Republik Indonesia Daerah Jawa Timur**, dalam sinergitas bersama **UPT BLK Pasuruan Prov. Jatim.**

- **URL Produksi:** `https://poliran.uptblkpasuruan.com/`
- **URL Lokal (XAMPP):** `http://localhost/poliran/`

Dibangun menggunakan **CodeIgniter 4**, **MySQL**, dan **Bootstrap 5** dengan alur *paperless* yang fleksibel — mendukung mode **Wajib Check-in + Scan QR Booth di Lokasi** maupun mode **Tanpa Check-in (Lamar Langsung Online)** yang dapat diatur per event oleh Admin.

---

## Fitur Utama

### 1. Pencari Kerja (Peserta / Pelamar)
- **Akun Multi-Tahun & Reset Mandiri:** Akun dan profil tersimpan lintas tahun (cukup 1 kali daftar untuk mengikuti event berikutnya), dilengkapi fitur **Lupa Kata Sandi** mandiri dengan verifikasi NIK & Nomor HP.
- **Biodata & Domisili Sederhana:** Pengisian profil praktis dengan 1 kolom **Kabupaten / Kota Domisili**, data pendidikan, pengalaman kerja, keahlian/sertifikat pelatihan, serta penanda penyandang disabilitas.
- **Hemat Penyimpanan Hosting:**
  - Satu-satunya file yang diunggah ke server hanya **Pas Foto** (JPG/PNG maks. 1 MB, otomatis diperkecil).
  - Seluruh dokumen lamaran (**CV, Ijazah Terakhir, Sertifikat Pelatihan, KTP, dll.**) digabung menjadi **1 file PDF** oleh peserta dan diisikan melalui **1 input Link Google Drive**.
- **Pendaftaran Event, Sesi Kedatangan & Kartu QR (PDF):** Setelah profil & link PDF lengkap, peserta wajib mendaftar pada event aktif (memilih sesi kedatangan jika aktif) dan mendapatkan **Kartu Peserta ber-QR Code (PDF)** dengan nomor registrasi berformat `POL<Tahun>-xxxx`.
- **Alur Melamar Fleksibel (Maks. 1 Lowongan per Perusahaan):**
  - **Mode Wajib Check-in (`wajib_checkin = 1`):** Check-in di Meja Registrasi menggunakan Kartu QR → Scan QR Poster Booth perusahaan → pilih 1 jabatan & kirim lamaran.
  - **Mode Tanpa Check-in (`wajib_checkin = 0`):** Setelah mendaftar event, peserta dapat langsung memilih lowongan dan mengklik **Kirim Lamaran Sekarang** pada halaman **Detail Lowongan** (maupun via QR Booth) tanpa perlu check-in di lokasi.

### 2. Pengaturan Event, Check-in & Sesi Kedatangan (Opsional)
- **Saklar Wajib Check-in per Event (`wajib_checkin`):** Admin dapat mengaktifkan atau menonaktifkan kewajiban check-in di menu **Kelola Event**. Ketika dinonaktifkan, seluruh menu, kartu, grafik, dan kolom metrik check-in di dashboard/laporan/PDF otomatis disembunyikan.
- **Pengaturan Sesi Kedatangan (Opsional / Anti-Penumpukan):** Admin dapat mengaktifkan/menonaktifkan pembagian sesi per event, mengatur kuota aman transaksi (`SELECT ... FOR UPDATE`), menentukan aturan luar sesi (*peringatan* / *tolak*), dan menjalankan **Bagi Otomatis**.

### 3. Perusahaan Peserta (Exhibitor / HRD)
- Akun dibuatkan oleh Admin Panitia (1 akun per perusahaan) dan dilengkapi fitur **Lupa Kata Sandi** mandiri (verifikasi Nomor Booth & Nomor HP HRD).
- Mengelola profil perusahaan, logo, formasi lowongan kerja, kuota kebutuhan, serta penanda **Lowongan Ramah Disabilitas**.
- Mencetak **Poster QR Booth (PDF)** siap tempel di meja booth (syarat melamar pada poster otomatis menyesuaikan mode `wajib_checkin`).
- **Seleksi Pelamar & Notifikasi Terpadu:**
  - Menyaring pelamar, membuka link PDF berkas gabungan, mengubah status seleksi (**Lolos Berkas, Panggil Tes/Interview + Jadwal & Lokasi, Diterima, Ditolak**).
  - **Detail Pelamar (Satuan):** 1 tombol **Simpan Status & Kirim Notifikasi ke Email & WhatsApp** yang menyimpan status & catatan HRD, memasukkan notifikasi ke antrean Email, sekaligus membuka halaman WhatsApp (`wa.me`) dengan isi pesan & catatan yang sama.
  - **Aksi Massal:** Memperbarui banyak pelamar sekaligus dan memasukkan notifikasi ke antrean Email (otomatis menyertakan **Jadwal Tes & Lokasi Tes** saat status `PanggilTes`).
  - Mengunduh data pelamar & rekap penempatan ke **Excel (.xlsx)** serta mengisi survei kepuasan.

### 4. Petugas Registrasi (Meja Depan)
- Digunakan saat mode `wajib_checkin = 1` untuk memindai Kartu QR Peserta via kamera browser atau pencarian manual NIK/Nama, menampilkan foto peserta, serta memvalidasi jadwal sesi kedatangan.

### 5. Admin Panitia & Pimpinan
- **Dashboard Real-Time Hari-H:** Grafik dan angka pendaftar, kehadiran (jika `wajib_checkin = 1`), jumlah lamaran masuk, dan penempatan kerja yang diperbarui otomatis setiap 15 detik.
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

## Aset & Struktur Publik

Aset branding resmi Polres Pasuruan & sinergitas UPT BLK Pasuruan sudah terpasang di folder `public/`:
- `public/favicon.png` & `public/favicon.ico` — Favicon tab browser (Logo Jogo Omah Pasuruan).
- `public/logo-white.png` — Logo header homepage & header sidebar panel (`64px`).
- `public/logo-login.png` — Logo halaman Login & Lupa Kata Sandi.
- `public/logo-blk.png` — Logo sinergitas UPT BLK Pasuruan pada footer homepage.

*(Folder `/tests/` dan `/docs/` sudah di-ignore di `.gitignore` agar repository tetap ringkas.)*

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
   Buat database `poliran` di MySQL, kemudian jalankan semua migrasi (termasuk kolom `wajib_checkin`):
   ```bash
   php spark migrate --all
   ```
   *(Jika memperbarui database hosting lama via phpMyAdmin tanpa SSH, jalankan:)*
   ```sql
   ALTER TABLE events ADD COLUMN wajib_checkin TINYINT(1) NOT NULL DEFAULT 1 AFTER lamaran_dibuka;
   ```
5. **Isi Data Awal Bersih (`PoliranSeeder`):**
   Menambahkan pengaturan instansi **Polres Pasuruan** dan 1 akun **Admin** awal (tanpa data dummy transaksi):
   ```bash
   php spark db:seed PoliranSeeder
   ```
6. **(Opsional — Khusus Uji Coba Lokal) Seeder Data Dummy:**
   - **3 perusahaan × 3 lowongan** (jalankan setelah membuat minimal 1 event aktif di panel Admin):
     ```bash
     php spark db:seed DummyPerusahaanLowonganSeeder
     ```
   - **2 pencaker baru** (belum melengkapi profil & link PDF):
     ```bash
     php spark db:seed DummyPencakerBaruSeeder
     ```
   - **2 pencaker profil lengkap** (sudah lengkap profil & link PDF, belum daftar event):
     ```bash
     php spark db:seed DummyPencakerLengkapSeeder
     ```
7. **Jalankan Aplikasi:**
   - Lokal XAMPP: `http://localhost/poliran/`
   - Server bawaan CI4: `php spark serve`
   - Hosting produksi: arahkan **Document Root** domain ke folder `public/`, sesuaikan `app.baseURL` ke domain HTTPS, pastikan `writable/session/` *writable*, dan ubah `CI_ENVIRONMENT = production`.

> **Catatan Cookie & Reverse Proxy:** Aplikasi menggunakan `poliran_session`, `poliran_csrf`, dan prefix `poliran_` dengan `Cookie::$path = '/'` sehingga tetap terisolasi dari proyek CI4 lain di `localhost` sekaligus langsung bekerja di subdomain/domain produksi (`https://poliran.uptblkpasuruan.com/`). Deteksi HTTPS di `Config\App` juga sudah mendukung header reverse proxy (`HTTP_X_FORWARDED_PROTO` dan port `443`).

---

## Akun Awal & Data Uji Coba

### Akun Awal (`PoliranSeeder`)
| Role | Email | Password |
|---|---|---|
| **Administrator** | `admin@polrespasuruan.id` | `Polres2026!` |

*(Akun **Petugas Registrasi** dan **Pimpinan** dapat ditambahkan langsung oleh Admin melalui menu **Akun Petugas/Pimpinan**.)*

### Akun Dummy Uji Coba (Opsional)
| Kategori | Nama | Email Login | Password Default Seeder |
|---|---|---|---|
| Perusahaan (`A-01`) | PT Mitra Industri Nusantara | `hrd@mitraindustri.co.id` | `Perusahaan123!` |
| Perusahaan (`A-02`) | PT Karya Pangan Sejahtera Tbk | `rekrutmen@karyapangan.co.id` | `Perusahaan123!` |
| Perusahaan (`A-03`) | PT Sinergi Logistik & Teknologi | `karir@sinergilogistik.co.id` | `Perusahaan123!` |
| Pencaker (Profil belum lengkap) | Andi Pratama | `andi.pratama@example.com` | `123456` |
| Pencaker (Profil belum lengkap) | Siti Nurhaliza | `siti.nurhaliza@example.com` | `123456` |
| Pencaker (Profil lengkap, belum daftar event) | Budi Hermawan | `budi.hermawan@example.com` | `123456` |
| Pencaker (Profil lengkap, belum daftar event) | Rina Kartika | `rina.kartika@example.com` | `123456` |

---

## Checklist Sebelum Go-Live / Produksi
1. Pastikan seluruh migrasi database (termasuk kolom `wajib_checkin` pada tabel `events`) sudah diterapkan di database hosting.
2. Perbarui nama pimpinan, NRP/NIP, alamat, dan kredensial **SMTP Email** melalui panel **Admin → Pengaturan & SMTP**.
3. Atur mode event di **Admin → Kelola Event** (termasuk saklar **Wajib Check-in Sebelum Melamar** dan **Aktifkan Sesi Kedatangan**).
4. Ganti password akun Admin bawaan (`admin@polrespasuruan.id`).
5. Hapus atau nonaktifkan seluruh akun dummy uji coba sebelum pendaftaran resmi dibuka.
6. Set `CI_ENVIRONMENT = production` di `.env` dan pastikan **HTTPS** aktif.

---

## Cron Job Antrean Email

Untuk memproses antrean email notifikasi secara terjadwal di server hosting, tambahkan perintah berikut pada Cron Job (misalnya setiap 5 menit):

```bash
php /path/to/poliran/spark email:kirim
```
