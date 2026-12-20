<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $model = new \App\Models\ProdukModel();

        foreach ([
            ['nama' => 'Kopi Arabika 250 g', 'harga' => 65000],
            ['nama' => 'Teh Melati 100 g',   'harga' => 28000],
        ] as $p) {
            $model->insert($p);
        }
    }
}
