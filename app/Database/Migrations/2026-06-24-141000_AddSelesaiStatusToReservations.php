<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSelesaiStatusToReservations extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE reservations MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'ditolak', 'selesai') NOT NULL DEFAULT 'menunggu'");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE reservations MODIFY COLUMN status ENUM('menunggu', 'disetujui', 'ditolak') NOT NULL DEFAULT 'menunggu'");
    }
}
