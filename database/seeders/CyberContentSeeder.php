<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Challenge;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CyberContentSeeder extends Seeder
{
    /**
     * Seed materi dan challenge latihan untuk empat kategori CTF.
     */
    public function run(): void
    {
        $mentor = User::query()->where('role', 'mentor')->whereHas('mentorProfile', fn ($query) => $query->where('status', 'approved'))->first()
            ?? User::query()->firstOrCreate(
                ['email' => 'mentor.seed@smkn4.id'],
                [
                    'name' => 'Mentor Alumni Seed',
                    'password' => Str::random(48),
                    'role' => 'mentor',
                ]
            );

        $mentor->mentorProfile()->firstOrCreate([], ['mentor_type' => 'alumni', 'status' => 'approved']);

        $webCategory = Category::query()->firstOrCreate(
            ['name' => 'Web Exploitation'],
            ['is_active' => true]
        );

        $forensicCategory = Category::query()->firstOrCreate(
            ['name' => 'Network Forensics'],
            ['is_active' => true]
        );

        $materi1 = Material::query()->firstOrCreate(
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

        $materi2 = Material::query()->firstOrCreate(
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

        $challenge1 = Challenge::query()->firstOrCreate(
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

        $challenge2 = Challenge::query()->firstOrCreate(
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

        if (! Storage::disk('public')->exists('challenges/capture-telnet-traffic.txt')) {
            Storage::disk('public')->put('challenges/capture-telnet-traffic.txt', "Synthetic Telnet training capture\nClient -> Server: login operator\nServer -> Client: FLAG{t3ln3t_pl41nt3xt_l34k_2026}\n");
        }

        foreach ([
            [
                'Cryptography', 'Dasar Caesar Cipher', 'Caesar cipher menggeser setiap huruf dengan jarak tetap. Untuk mendekripsi, geser huruf kembali sesuai kunci. Tanda kurung dan angka tidak berubah.',
                'Caesar Shift 3', 'Dekripsi teks `IODJ{fdhvdu_3}` dengan pergeseran 3 ke belakang. Pertahankan kapitalisasi dan tanda baca.', 'FLAG{caesar_3}', 100,
            ],
            [
                'Reverse Engineering', 'Membaca Logika Program', 'Analisis operasi pada program untuk memahami kondisi keluaran. Mulailah dari input, ikuti transformasi seperti pembalikan string, lalu cocokkan hasil dengan kondisi pemeriksaan.',
                'Reverse String Checker', 'Program latihan membandingkan input yang dibalik dengan `}gnirts_esrever{GALF`. Tentukan input asli yang lolos pemeriksaan.', 'FLAG{reverse_string}', 150,
            ],
        ] as [$name, $materialTitle, $content, $challengeTitle, $description, $flag, $points]) {
            $category = Category::query()->firstOrCreate(['name' => $name], ['is_active' => true]);
            $material = Material::query()->firstOrCreate(['title' => $materialTitle], [
                'category_id' => $category->id, 'author_id' => $mentor->id, 'updated_by' => $mentor->id,
                'content' => $content, 'status' => 'published',
            ]);
            $challenge = Challenge::query()->firstOrCreate(['title' => $challengeTitle], [
                'category_id' => $category->id, 'author_id' => $mentor->id, 'updated_by' => $mentor->id,
                'description' => $description, 'points' => $points, 'flag_encrypted' => $flag, 'status' => 'published',
            ]);
            $challenge->materials()->syncWithoutDetaching([$material->id]);
        }

        $challenge1->materials()->syncWithoutDetaching([$materi1->id]);
        $challenge2->materials()->syncWithoutDetaching([$materi2->id]);
    }
}
