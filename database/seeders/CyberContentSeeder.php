<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class CyberContentSeeder extends Seeder
{
    /**
     * Seed 2 kategori, 2 materi dummy, dan 2 soal CTF dummy untuk pengujian Development 2.
     */
    public function run(): void
    {
        $mentor = User::query()->where('role', 'mentor')->first()
            ?? User::query()->firstOrCreate(
                ['email' => 'mentor.seed@smkn4.id'],
                [
                    'name' => 'Mentor Alumni Seed',
                    'password' => 'password123',
                    'role' => 'mentor',
                ]
            );

        $webCategory = Category::query()->firstOrCreate(
            ['name' => 'Web Exploitation'],
            ['is_active' => true]
        );

        $forensicCategory = Category::query()->firstOrCreate(
            ['name' => 'Network Forensics'],
            ['is_active' => true]
        );

        $materi1 = Material::query()->updateOrCreate(
            ['title' => 'Pengenalan Wireshark & Analisis Paket Plaintext'],
            [
                'category_id' => $forensicCategory->id,
                'author_id' => $mentor->id,
                'updated_by' => $mentor->id,
                'youtube_url' => 'https://www.youtube.com/watch?v=eNHctKMcAuY',
                'status' => 'published',
                'content' => <<<'MD'
## 1. Pengantar Protokol Tanpa Enkripsi

Protokol jaringan klasik seperti `HTTP`, `Telnet`, dan `FTP` mengirimkan data dalam format **plaintext** (teks biasa). Siapa saja yang memiliki akses *packet capture* dapat membaca kredensial atau flag yang melintas.

## 2. Filter Dasar Wireshark

Gunakan ekspresi berikut untuk menyaring lalu lintas jaringan:

```text
http.request.method == "POST"
tcp.port == 23
```

## 3. Mencari Format Flag

Dalam latihan CTF SiberLatih, format flag umumnya berbentuk `FLAG{...}`. Anda dapat menggunakan fitur pencarian string di Wireshark atau membaca hasil *Follow TCP Stream*.
MD,
            ]
        );

        $materi2 = Material::query()->updateOrCreate(
            ['title' => 'Dasar Web Exploitation: Inspect Element & HTTP Header'],
            [
                'category_id' => $webCategory->id,
                'author_id' => $mentor->id,
                'updated_by' => $mentor->id,
                'youtube_url' => null,
                'status' => 'published',
                'content' => <<<'MD'
## 1. Memahami Struktur Respons HTTP

Ketika browser memuat halaman web, server mengirimkan HTML, CSS, JavaScript, serta **HTTP Response Header**. Terkadang pengembang lupa menghapus komentar rahasia di dalam source code HTML atau header.

## 2. Teknik Inspeksi Dasar

- Tekan `Ctrl + U` atau klik kanan **View Page Source** untuk melihat komentar HTML.
- Gunakan **DevTools -> Network** untuk memeriksa header maupun cookie yang dikirim server.
MD,
            ]
        );

        $challenge1 = Challenge::query()->updateOrCreate(
            ['title' => 'Analisis Lalu Lintas Telnet Plaintext'],
            [
                'category_id' => $forensicCategory->id,
                'author_id' => $mentor->id,
                'updated_by' => $mentor->id,
                'description' => <<<'MD'
Sistem monitoring mendeteksi operator router mengakses server menggunakan protokol **Telnet** tanpa enkripsi.

Unduh berkas lampiran hasil capture jaringan di bawah ini, lalu temukan flag rahasia yang dikirimkan pada sesi login operator.
MD,
                'points' => 200,
                'flag_encrypted' => 'FLAG{t3ln3t_pl41nt3xt_l34k_2026}',
                'attachment_path' => 'challenges/capture-telnet-traffic.txt',
                'status' => 'published',
            ]
        );

        $challenge2 = Challenge::query()->updateOrCreate(
            ['title' => 'HTML Source Secret Comment'],
            [
                'category_id' => $webCategory->id,
                'author_id' => $mentor->id,
                'updated_by' => $mentor->id,
                'description' => <<<'MD'
Seorang developer magang menuliskan catatan konfigurasi darurat di dalam kode sumber halaman login.

Catatan yang ditemukan berbunyi: `ZmxhZzogRkxBR3tpbnNwM2N0X2VsM20zbnRfcjNjb259` (terkodekan dalam **Base64**). Decode pesan tersebut untuk mendapatkan flag yang valid!
MD,
                'points' => 100,
                'flag_encrypted' => 'FLAG{insp3ct_el3m3nt_r3con}',
                'attachment_path' => null,
                'status' => 'published',
            ]
        );

        $challenge1->materials()->syncWithoutDetaching([$materi1->id]);
        $challenge2->materials()->syncWithoutDetaching([$materi2->id]);
    }
}
