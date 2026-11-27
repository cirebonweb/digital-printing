<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserProfil extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'int', 'constraint' => 11, 'unsigned' => true],
            'whatsapp'    => ['type' => 'varchar', 'constraint' => 15, 'null' => true],
            'telegram_id' => ['type' => 'varchar', 'constraint' => 15, 'null' => true],
            'alamat'      => ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'foto'        => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'timestamp', 'null' => true],
            'updated_at'  => ['type' => 'timestamp', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('user_profil');
    }

    public function down()
    {
        $this->forge->dropTable('user_profil');
    }
}
