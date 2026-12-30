<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyPencakerLengkapSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $samples = [
            [
                'nama'        => 'Budi Hermawan',
                'email'       => 'budi.hermawan@example.com',
                'password'    => '123456',
                'nik'         => '3514121506000003',
                'tempat'      => 'Pasuruan',
                'tgl_lahir'   => '2000-06-15',
                'jk'          => 'L',
                'alamat'      => 'Jl. Pahlawan No. 12 RT 03 RW 02, Bangil',
                'kota_luar'   => 'Kab. Pasuruan',
                'hp'          => '085712340003',
                'pendidikan'  => 'SMK',
                'jurusan'     => 'Teknik Pemesinan',
                'link_berkas' => 'https://drive.google.com/file/d/1DummyBudiHermawanBerkasPDF/view?usp=sharing',
                'keahlian'    => ['nama' => 'Operator Mesin CNC', 'penerbit' => 'BNSP', 'tahun' => 2024],
                'pengalaman'  => ['nama_perusahaan' => 'CV Maju Teknik', 'jabatan' => 'Operator Bubut', 'tahun_mulai' => 2023, 'tahun_selesai' => '2025'],
            ],
            [
                'nama'        => 'Rina Kartika',
                'email'       => 'rina.kartika@example.com',
                'password'    => '123456',
                'nik'         => '3514126011010004',
                'tempat'      => 'Kota Pasuruan',
                'tgl_lahir'   => '2001-11-20',
                'jk'          => 'P',
                'alamat'      => 'Jl. Soekarno Hatta No. 48, Gadingrejo',
                'kota_luar'   => 'Kota Pasuruan',
                'hp'          => '085712340004',
                'pendidikan'  => 'D3',
                'jurusan'     => 'Administrasi Bisnis',
                'link_berkas' => 'https://drive.google.com/file/d/1DummyRinaKartikaBerkasPDF/view?usp=sharing',
                'keahlian'    => ['nama' => 'Microsoft Office & Administrasi Perkantoran', 'penerbit' => 'LSP Administrasi', 'tahun' => 2024],
                'pengalaman'  => ['nama_perusahaan' => 'PT Sentosa Niaga', 'jabatan' => 'Staf Administrasi', 'tahun_mulai' => 2024, 'tahun_selesai' => 'Sekarang'],
            ],
        ];

        foreach ($samples as $s) {
            $exists = $this->db->table('users')->where('email', $s['email'])->countAllResults();
            if ($exists > 0) {
                continue;
            }

            $this->db->transStart();

            $this->db->table('users')->insert([
                'nama'       => $s['nama'],
                'email'      => $s['email'],
                'password'   => password_hash($s['password'], PASSWORD_DEFAULT),
                'role'       => 'pencaker',
                'is_active'  => 1,
                'last_login' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $userId = (int) $this->db->insertID();

            $this->db->table('pencaker')->insert([
                'user_id'           => $userId,
                'nik'               => $s['nik'],
                'nama'              => $s['nama'],
                'tempat_lahir'      => $s['tempat'],
                'tgl_lahir'         => $s['tgl_lahir'],
                'jk'                => $s['jk'],
                'alamat'            => $s['alamat'],
                'domisili'          => 'luar',
                'desa_id'           => null,
                'kota_luar'         => $s['kota_luar'],
                'hp'                => $s['hp'],
                'pendidikan'        => $s['pendidikan'],
                'jurusan'           => $s['jurusan'],
                'disabilitas'       => 0,
                'jenis_disabilitas' => null,
                'foto'              => null,
                'link_berkas'       => $s['link_berkas'],
                'profil_lengkap'    => 1,
                'setuju_pdp'        => 1,
                'created_at'        => $now,
                'updated_at'        => $now,
            ]);
            $pckId = (int) $this->db->insertID();

            $this->db->table('keahlian')->insert([
                'pencaker_id' => $pckId,
                'nama'        => $s['keahlian']['nama'],
                'penerbit'    => $s['keahlian']['penerbit'],
                'tahun'       => $s['keahlian']['tahun'],
                'alumni_blk'  => 0,
                'created_at'  => $now,
            ]);

            $this->db->table('pengalaman_kerja')->insert([
                'pencaker_id'     => $pckId,
                'nama_perusahaan' => $s['pengalaman']['nama_perusahaan'],
                'jabatan'         => $s['pengalaman']['jabatan'],
                'tahun_mulai'     => $s['pengalaman']['tahun_mulai'],
                'tahun_selesai'   => $s['pengalaman']['tahun_selesai'],
                'created_at'      => $now,
            ]);

            $this->db->transComplete();
        }
    }
}
