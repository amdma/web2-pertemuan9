<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $model = new \App\Models\UserModel();

        $akun = [
            [
                'nama'     => 'Admin Katalog',
                'email'    => 'admin@kampus.test',
                'password' => 'admin123',
                'role'     => 'admin',
            ],
            [
                'nama'     => 'Ahmad',
                'email'    => 'Ahmad@kampus.test',
                'password' => 'ahmad12345',
                'role'     => 'user',
            ],
            [
                'nama'     => 'Sari Dewi',
                'email'    => 'sari@kampus.test',
                'password' => 'sari12345',
                'role'     => 'user',
            ],
        ];

        foreach ($akun as $a) {
            $model->insert($a);
        }
    }
}

