<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        User::query()->firstOrCreate(['email' => 'pembina.demo@example.test'], [
            'name' => 'Pembina Demo', 'role' => 'pembina', 'password' => 'SiberLatihDemo123!',
        ]);
        $mentor = User::query()->firstOrCreate(['email' => 'mentor.demo@example.test'], [
            'name' => 'Mentor Demo', 'role' => 'mentor', 'password' => 'SiberLatihDemo123!',
        ]);
        if ($mentor->role === 'mentor') {
            $mentor->mentorProfile()->firstOrCreate([], ['mentor_type' => 'alumni', 'status' => 'approved']);
        }
        $student = User::query()->firstOrCreate(['email' => 'siswa.demo@example.test'], [
            'name' => 'Siswa Demo', 'role' => 'siswa', 'password' => 'SiberLatihDemo123!',
        ]);
        if ($student->role === 'siswa') {
            $student->studentProfile()->firstOrCreate([], [
                'nisn' => '0000000001', 'jurusan' => 'TKJ', 'kelas' => 'XI', 'angkatan' => '2026',
            ]);
        }
    }
}
