<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Dispatcher saja; isi tiap seeder dikelola PIC-nya masing-masing
        // (lihat WORKFLOW.pdf bagian 2.C.6 Pemisahan Seeder).
        foreach ([
            UserSeeder::class,        // Dzia / Faiq - akun demo Pembina, Mentor, Siswa
            CyberContentSeeder::class, // Dhafin - kategori, materi, soal CTF, lampiran
        ] as $seeder) {
            if (class_exists($seeder)) {
                $this->call($seeder);
            }
        }
    }
}
