<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DummyPencakerBaruSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $samples = [
            [
                'nama'       => 'Andi Pratama',
                'email'      => 'andi.pratama@example.com',
                'password'   => '123456',
                'nik'        => '3514121004010001',
                'jk'         => 'L',
                'hp'         => '085712340001',
                'pendidikan' => 'SMK',
            ],
            [
                'nama'       => 'Siti Nurhaliza',
                'email'      => 'siti.nurhaliza@example.com',
                'password'   => '123456',
                'nik'        => '3514125509020002',
                'jk'         => 'P',
                'hp'         => '085712340002',
                'pendidikan' => 'D4/S1',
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
                'user_id'        => $userId,
                'nik'            => $s['nik'],
                'nama'           => $s['nama'],
                'jk'             => $s['jk'],
                'hp'             => $s['hp'],
                'pendidikan'     => $s['pendidikan'],
                'domisili'       => 'luar',
                'desa_id'        => null,
                'kota_luar'      => null,
                'foto'           => null,
                'link_berkas'    => null,
                'profil_lengkap' => 0,
                'setuju_pdp'     => 1,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);

            $this->db->transComplete();
        }
    }
}
