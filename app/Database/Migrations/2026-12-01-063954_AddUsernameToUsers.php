<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUsernameToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'email',
            ],
        ]);
        // Set username for existing admin
        $this->db->table('users')->where('id', 3)->update(['username' => 'admin']);
        $this->db->table('users')->where('id', 2)->update(['username' => 'kurniawan']);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'username');
    }
}
