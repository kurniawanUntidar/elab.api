<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

use Myth\Auth\Password;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            // Role: 1=Admin, 2=Mahasiswa, 3=Laboran, 4=Mitra
            ['email' => 'mhs_elektro@elab.local', 'username' => 'mhs_elektro', 'password' => Password::hash('mhs123'), 'name' => 'Mahasiswa Elektro', 'role' => 2],
            ['email' => 'mhs_mesin@elab.local', 'username' => 'mhs_mesin', 'password' => Password::hash('mhs123'), 'name' => 'Mahasiswa Mesin', 'role' => 2],
            ['email' => 'lab_elektro@elab.local', 'username' => 'lab_elektro', 'password' => Password::hash('lab123'), 'name' => 'Laboran Elektro', 'role' => 3],
            ['email' => 'mitra_a@external.com', 'username' => 'mitra_a', 'password' => Password::hash('mitra123'), 'name' => 'Mitra Industri A', 'role' => 4],
        ];

        $this->db->table('users')->insertBatch($users);
    }
}
