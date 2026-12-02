<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyPerusahaanLowonganSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $event = $this->db->table('events')->where('status', 'aktif')->orderBy('id', 'DESC')->get()->getRowArray();
        if (! $event) {
            $event = $this->db->table('events')->orderBy('id', 'DESC')->get()->getRowArray();
        }
        if (! $event) {
            throw new \RuntimeException('Belum ada data event di tabel events. Silakan buat event aktif terlebih dahulu.');
        }

        $eventId = (int) $event['id'];
        $tahun   = $event['tahun'] ?? date('Y');

        $companies = [
            [
                'email'        => 'hrd@mitraindustri.co.id',
                'nama'         => 'PT Mitra Industri Nusantara',
                'bidang_usaha' => 'Manufaktur & Komponen Otomotif',
                'alamat'       => 'Kawasan Industri PIER Jl. Rembang Industri II No. 18, Rembang, Kab. Pasuruan',
                'kota'         => 'Kab. Pasuruan',
                'telp'         => '(0343) 741880',
                'website'      => 'https://mitraindustri.co.id',
                'deskripsi'    => 'Perusahaan manufaktur komponen presisi dan perakitan otomotif berskala nasional di Kabupaten Pasuruan.',
                'nama_hrd'     => 'Budi Santoso, S.Psi.',
                'hp_hrd'       => '081234560001',
                'booth'        => 'A-01',
                'token'        => 'BOOTH-MIN-' . $tahun . '-A01',
                'lowongan'     => [
                    [
                        'jabatan'           => 'Operator Produksi & Perakitan',
                        'deskripsi'         => 'Mengoperasikan lini mesin perakitan komponen otomotif sesuai target kualitas dan prosedur K3.',
                        'kualifikasi'       => "1. Pendidikan minimal SMA/SMK sederajat semua jurusan\n2. Usia maksimal 26 tahun, sehat jasmani dan tidak buta warna\n3. Disiplin, cekatan, dan bersedia bekerja sistem shift",
                        'pendidikan_min'    => 'SMA',
                        'jenis_kelamin'     => 'L/P',
                        'usia_max'          => 26,
                        'kuota'             => 25,
                        'gaji_min'          => 4700000,
                        'gaji_max'          => 5300000,
                        'lokasi_kerja'      => 'Rembang, Kab. Pasuruan',
                        'ramah_disabilitas' => 0,
                    ],
                    [
                        'jabatan'           => 'Teknisi Maintenance Mesin & Listrik',
                        'deskripsi'         => 'Melakukan perawatan berkala, troubleshooting panel kontrol, dan perbaikan mesin produksi pabrik.',
                        'kualifikasi'       => "1. Pendidikan minimal SMK Teknik Listrik / Elektronika / Mesin\n2. Memahami wiring diagram, motor listrik, dan dasar PLC\n3. Diutamakan memiliki pengalaman maintenance minimal 1 tahun",
                        'pendidikan_min'    => 'SMK',
                        'jenis_kelamin'     => 'L',
                        'usia_max'          => 30,
                        'kuota'             => 8,
                        'gaji_min'          => 5000000,
                        'gaji_max'          => 6200000,
                        'lokasi_kerja'      => 'Rembang, Kab. Pasuruan',
                        'ramah_disabilitas' => 0,
                    ],
                    [
                        'jabatan'           => 'Staf Administrasi Produksi',
                        'deskripsi'         => 'Mengelola laporan harian output produksi, pendataan bahan baku, serta pengarsipan dokumen operasional.',
                        'kualifikasi'       => "1. Pendidikan minimal D3 Administrasi Bisnis / Manajemen / Teknik Industri\n2. Mahir Microsoft Excel (VLOOKUP, Pivot Table)\n3. Teliti, rapi, dan terbuka untuk penyandang disabilitas daksa ringan",
                        'pendidikan_min'    => 'D3',
                        'jenis_kelamin'     => 'L/P',
                        'usia_max'          => 30,
                        'kuota'             => 4,
                        'gaji_min'          => 4800000,
                        'gaji_max'          => 5600000,
                        'lokasi_kerja'      => 'Rembang, Kab. Pasuruan',
                        'ramah_disabilitas' => 1,
                    ],
                ],
            ],
            [
                'email'        => 'rekrutmen@karyapangan.co.id',
                'nama'         => 'PT Karya Pangan Sejahtera Tbk',
                'bidang_usaha' => 'Industri Makanan & Minuman (FMCG)',
                'alamat'       => 'Jl. Raya Surabaya - Malang KM 47, Pandaan, Kab. Pasuruan',
                'kota'         => 'Kab. Pasuruan',
                'telp'         => '(0343) 632410',
                'website'      => 'https://karyapangan.co.id',
                'deskripsi'    => 'Produsen makanan dan minuman kemasan modern dengan standar keamanan pangan GMP dan HACCP.',
                'nama_hrd'     => 'Siti Aminah, M.M.',
                'hp_hrd'       => '081234560002',
                'booth'        => 'A-02',
                'token'        => 'BOOTH-KPS-' . $tahun . '-A02',
                'lowongan'     => [
                    [
                        'jabatan'           => 'Operator Pengemasan & Gudang',
                        'deskripsi'         => 'Menangani proses pengemasan produk jadi, pengecekan kode produksi, serta penataan barang di gudang.',
                        'kualifikasi'       => "1. Pendidikan minimal SMA/SMK semua jurusan\n2. Usia maksimal 25 tahun, teliti, dan menjaga kebersihan kerja\n3. Siap bekerja dalam tim dengan sistem 3 shift",
                        'pendidikan_min'    => 'SMA',
                        'jenis_kelamin'     => 'L/P',
                        'usia_max'          => 25,
                        'kuota'             => 30,
                        'gaji_min'          => 4650000,
                        'gaji_max'          => 5100000,
                        'lokasi_kerja'      => 'Pandaan, Kab. Pasuruan',
                        'ramah_disabilitas' => 0,
                    ],
                    [
                        'jabatan'           => 'Quality Control (QC) Laboratorium',
                        'deskripsi'         => 'Melakukan pengujian sampel bahan baku, kontrol mutu proses produksi, dan pencatatan standar hasil uji.',
                        'kualifikasi'       => "1. Pendidikan minimal D3 Teknologi Pangan / Kimia Analis / Biologi\n2. Memahami prosedur dasar laboratorium dan GMP/HACCP\n3. Teliti serta komunikatif dalam menyusun laporan mutu",
                        'pendidikan_min'    => 'D3',
                        'jenis_kelamin'     => 'L/P',
                        'usia_max'          => 28,
                        'kuota'             => 6,
                        'gaji_min'          => 5100000,
                        'gaji_max'          => 6000000,
                        'lokasi_kerja'      => 'Pandaan, Kab. Pasuruan',
                        'ramah_disabilitas' => 0,
                    ],
                    [
                        'jabatan'           => 'Staf Keuangan & Akuntansi',
                        'deskripsi'         => 'Memproses pencatatan transaksi harian, verifikasi invoice supplier, rekonsiliasi bank, dan pelaporan pajak.',
                        'kualifikasi'       => "1. Pendidikan minimal D4/S1 Akuntansi atau Manajemen Keuangan\n2. Memahami dasar perpajakan dan software akuntansi\n3. Jujur, detail, dan ramah untuk pelamar disabilitas",
                        'pendidikan_min'    => 'D4/S1',
                        'jenis_kelamin'     => 'L/P',
                        'usia_max'          => 32,
                        'kuota'             => 3,
                        'gaji_min'          => 5300000,
                        'gaji_max'          => 6500000,
                        'lokasi_kerja'      => 'Pandaan, Kab. Pasuruan',
                        'ramah_disabilitas' => 1,
                    ],
                ],
            ],
            [
                'email'        => 'karir@sinergilogistik.co.id',
                'nama'         => 'PT Sinergi Logistik & Teknologi',
                'bidang_usaha' => 'Distribusi, Logistik & Layanan Digital',
                'alamat'       => 'Jl. Raya Bangil - Gempol KM 5, Beji, Kab. Pasuruan',
                'kota'         => 'Kab. Pasuruan',
                'telp'         => '(0343) 656920',
                'website'      => 'https://sinergilogistik.co.id',
                'deskripsi'    => 'Perusahaan jasa distribusi logistik terintegrasi dan pengelolaan gudang berbasis sistem informasi modern di Jawa Timur.',
                'nama_hrd'     => 'Hendra Wijaya, S.T.',
                'hp_hrd'       => '081234560003',
                'booth'        => 'A-03',
                'token'        => 'BOOTH-SLT-' . $tahun . '-A03',
                'lowongan'     => [
                    [
                        'jabatan'           => 'Driver & Kurir Distribusi',
                        'deskripsi'         => 'Mengantarkan paket dan muatan logistik ke pelanggan area Pasuruan, Sidoarjo, dan Malang tepat waktu.',
                        'kualifikasi'       => "1. Pendidikan minimal SMA/SMK sederajat\n2. Memiliki SIM A / SIM B1 aktif dan memahami rute wilayah Jawa Timur\n3. Jujur, bertanggung jawab, dan mengutamakan keselamatan berkendara",
                        'pendidikan_min'    => 'SMA',
                        'jenis_kelamin'     => 'L',
                        'usia_max'          => 35,
                        'kuota'             => 15,
                        'gaji_min'          => 4700000,
                        'gaji_max'          => 5500000,
                        'lokasi_kerja'      => 'Beji, Kab. Pasuruan',
                        'ramah_disabilitas' => 0,
                    ],
                    [
                        'jabatan'           => 'Admin Warehouse & Inventori',
                        'deskripsi'         => 'Menginput data keluar-masuk barang pada sistem WMS, menyusun surat jalan, dan melakukan stock opname rutin.',
                        'kualifikasi'       => "1. Pendidikan minimal SMK Administrasi / Akuntansi / TKJ\n2. Terbiasa mengoperasikan komputer dan pemindai barcode\n3. Teliti serta mampu bekerja di bawah tenggat waktu",
                        'pendidikan_min'    => 'SMK',
                        'jenis_kelamin'     => 'L/P',
                        'usia_max'          => 28,
                        'kuota'             => 10,
                        'gaji_min'          => 4700000,
                        'gaji_max'          => 5400000,
                        'lokasi_kerja'      => 'Beji, Kab. Pasuruan',
                        'ramah_disabilitas' => 0,
                    ],
                    [
                        'jabatan'           => 'IT Support & Helpdesk',
                        'deskripsi'         => 'Menangani pemeliharaan jaringan LAN/WiFi, perangkat komputer kantor, dan dukungan teknis sistem gudang.',
                        'kualifikasi'       => "1. Pendidikan minimal D3 Teknik Informatika / Sistem Informasi / TKJ\n2. Memahami jaringan TCP/IP, Mikrotik, dan troubleshooting PC/printer\n3. Komunikatif dan terbuka bagi penyandang disabilitas",
                        'pendidikan_min'    => 'D3',
                        'jenis_kelamin'     => 'L/P',
                        'usia_max'          => 30,
                        'kuota'             => 4,
                        'gaji_min'          => 5200000,
                        'gaji_max'          => 6400000,
                        'lokasi_kerja'      => 'Beji, Kab. Pasuruan',
                        'ramah_disabilitas' => 1,
                    ],
                ],
            ],
        ];

        foreach ($companies as $c) {
            $user = $this->db->table('users')->where('email', $c['email'])->get()->getRowArray();
            if ($user) {
                $uId = (int) $user['id'];
            } else {
                $this->db->table('users')->insert([
                    'nama'       => $c['nama'],
                    'email'      => $c['email'],
                    'password'   => password_hash('Perusahaan123!', PASSWORD_DEFAULT),
                    'role'       => 'perusahaan',
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $uId = (int) $this->db->insertID();
            }

            $comp = $this->db->table('perusahaan')->where('user_id', $uId)->get()->getRowArray();
            if ($comp) {
                $pId = (int) $comp['id'];
            } else {
                $this->db->table('perusahaan')->insert([
                    'user_id'      => $uId,
                    'nama'         => $c['nama'],
                    'bidang_usaha' => $c['bidang_usaha'],
                    'alamat'       => $c['alamat'],
                    'kota'         => $c['kota'],
                    'telp'         => $c['telp'],
                    'email'        => $c['email'],
                    'website'      => $c['website'],
                    'deskripsi'    => $c['deskripsi'],
                    'nama_hrd'     => $c['nama_hrd'],
                    'hp_hrd'       => $c['hp_hrd'],
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
                $pId = (int) $this->db->insertID();
            }

            $ep = $this->db->table('event_perusahaan')
                ->where('event_id', $eventId)
                ->where('perusahaan_id', $pId)
                ->get()
                ->getRowArray();

            if ($ep) {
                $epId = (int) $ep['id'];
            } else {
                $this->db->table('event_perusahaan')->insert([
                    'event_id'      => $eventId,
                    'perusahaan_id' => $pId,
                    'no_booth'      => $c['booth'],
                    'qr_token'      => $c['token'],
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $epId = (int) $this->db->insertID();
            }

            foreach ($c['lowongan'] as $low) {
                $existsLow = $this->db->table('lowongan')
                    ->where('event_perusahaan_id', $epId)
                    ->where('jabatan', $low['jabatan'])
                    ->countAllResults();

                if ($existsLow === 0) {
                    $low['event_perusahaan_id'] = $epId;
                    $low['is_active']           = 1;
                    $low['created_at']          = $now;
                    $low['updated_at']          = $now;
                    $this->db->table('lowongan')->insert($low);
                }
            }
        }
    }
}
