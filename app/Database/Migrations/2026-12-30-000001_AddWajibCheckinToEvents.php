<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWajibCheckinToEvents extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('wajib_checkin', 'events')) {
            $this->forge->addColumn('events', [
                'wajib_checkin' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'after'      => 'lamaran_dibuka',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('wajib_checkin', 'events')) {
            $this->forge->dropColumn('events', 'wajib_checkin');
        }
    }
}
