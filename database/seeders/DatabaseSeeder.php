<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@spk.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petani User',
            'email' => 'user@spk.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);

        $kriterias = [
            ['kode' => 'C1', 'nama' => 'Produktivitas', 'tipe' => 'benefit'],
            ['kode' => 'C2', 'nama' => 'Ketahanan Kekeringan', 'tipe' => 'benefit'],
            ['kode' => 'C3', 'nama' => 'Ketahanan Banjir', 'tipe' => 'benefit'],
            ['kode' => 'C4', 'nama' => 'Ketahanan Hama dan Penyakit', 'tipe' => 'benefit'],
            ['kode' => 'C5', 'nama' => 'Umur Panen', 'tipe' => 'cost'],
            ['kode' => 'C6', 'nama' => 'Kebutuhan Air', 'tipe' => 'cost'],
        ];

        foreach ($kriterias as $k) {
            $kModel = \App\Models\Kriteria::create($k);
            \App\Models\BobotKriteria::create([
                'kriteria_id' => $kModel->id,
                'bobot_global' => 1 / 6
            ]);
        }

        $varietas = [
            ['nama' => 'Inpari 42', 'deskripsi' => 'Tahan hama dan penyakit'],
            ['nama' => 'Inpari 43', 'deskripsi' => 'Produktivitas tinggi'],
            ['nama' => 'Inpari 44', 'deskripsi' => 'Tahan kekeringan'],
            ['nama' => 'Ciherang', 'deskripsi' => 'Umur pendek, populer'],
            ['nama' => 'IR64', 'deskripsi' => 'Varian legendaris, tahan hama sedang'],
        ];

        foreach ($varietas as $v) {
            \App\Models\VarietasPadi::create($v);
        }
    }
}
