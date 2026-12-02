<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PoliranSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Pengaturan Instansi (Polres Pasuruan)
        $pengaturan = [
            ['key' => 'nama_instansi', 'value' => 'Polres Pasuruan', 'updated_at' => $now],
            ['key' => 'sub_instansi', 'value' => 'Kepolisian Negara Republik Indonesia Daerah Jawa Timur', 'updated_at' => $now],
            ['key' => 'alamat_instansi', 'value' => 'Jl. Dr. Soetomo No. 4, Bangil, Kab. Pasuruan, Jawa Timur 67153', 'updated_at' => $now],
            ['key' => 'telp_instansi', 'value' => '(0343) 741110', 'updated_at' => $now],
            ['key' => 'email_instansi', 'value' => 'poliran@polrespasuruan.id', 'updated_at' => $now],
            ['key' => 'website_instansi', 'value' => 'https://polrespasuruan.jatim.polri.go.id', 'updated_at' => $now],
            ['key' => 'kepala_blk', 'value' => 'Kapolres Pasuruan', 'updated_at' => $now],
            ['key' => 'nip_kepala_blk', 'value' => '-', 'updated_at' => $now],
            ['key' => 'smtp_host', 'value' => '', 'updated_at' => $now],
            ['key' => 'smtp_port', 'value' => '465', 'updated_at' => $now],
            ['key' => 'smtp_user', 'value' => 'poliran@polrespasuruan.id', 'updated_at' => $now],
            ['key' => 'smtp_pass', 'value' => '', 'updated_at' => $now],
            ['key' => 'smtp_crypto', 'value' => 'ssl', 'updated_at' => $now],
            ['key' => 'smtp_from_name', 'value' => 'Panitia Job Fair Polres Pasuruan', 'updated_at' => $now],
        ];
        foreach ($pengaturan as $p) {
            $this->db->table('pengaturan')->replace($p);
        }

        // 2. Akun Admin Awal (Mulai bersih dari 0 tanpa data dummy)
        $adminEmail = 'admin@polrespasuruan.id';
        $exists = $this->db->table('users')->where('email', $adminEmail)->countAllResults();
        if ($exists === 0) {
            $this->db->table('users')->insert([
                'nama'       => 'Administrator Polres Pasuruan',
                'email'      => $adminEmail,
                'password'   => password_hash('Polres2026!', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
