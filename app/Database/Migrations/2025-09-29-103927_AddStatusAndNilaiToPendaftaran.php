<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusAndNilaiToPendaftaran extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'approved', 'rejected'],
                'default'    => 'pending',
                'after'      => 'nomor_hp'
            ],
            'nilai' => [
                'type'       => 'INT',
                'null'       => true,
                'after'      => 'status'
            ]
        ];

        $this->forge->addColumn('pendaftaran', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('pendaftaran', 'status');
        $this->forge->dropColumn('pendaftaran', 'nilai');
    }
}
