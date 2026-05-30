<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin Gereja',
            'email' => 'admin@kibaid.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        // Sample Berita
        $beritaData = [
            ['title' => 'Kebaktian Paskah 2026', 'date' => '2026-04-20'],
            ['title' => 'Sekolah Minggu Anak-Anak', 'date' => '2026-04-28'],
            ['title' => 'Bakti Sosial ke Panti Asuhan', 'date' => '2026-05-01'],
            ['title' => 'Doa Bersama Persekutuan Pemuda', 'date' => '2026-04-15'],
            ['title' => 'Renovasi Gedung Gereja Selesai', 'date' => '2026-04-10'],
        ];

        foreach ($beritaData as $berita) {
            \App\Models\Berita::create([
                'title' => $berita['title'],
                'slug' => Str::slug($berita['title']),
                'excerpt' => "Ringkasan tentang {$berita['title']}",
                'content' => "Ini adalah isi lengkap dari berita: {$berita['title']}. Semoga bermanfaat bagi seluruh jemaat.",
                'status' => 'published',
                'published_at' => Carbon::parse($berita['date']),
                'author_id' => 1,
            ]);
        }

        // Sample Jadwal
        $jadwalData = [
            ['title' => 'Kebaktian Minggu Pagi', 'date' => now()->next('Sunday'), 'time' => '09:00:00', 'location' => 'Gedung Utama'],
            ['title' => 'Doa Syukuran', 'date' => now()->addDays(3), 'time' => '19:00:00', 'location' => 'Gedung Utama'],
            ['title' => 'Sekolah Minggu', 'date' => now()->addDays(7), 'time' => '09:30:00', 'location' => 'Ruang Kelas'],
            ['title' => 'Persekutuan Pemuda', 'date' => now()->addDays(5), 'time' => '17:00:00', 'location' => 'Gedung Pemuda'],
            ['title' => 'Bakti Sosial', 'date' => now()->addDays(10), 'time' => '08:00:00', 'location' => 'Panti Asuhan'],
        ];

        foreach ($jadwalData as $jadwal) {
            \App\Models\Jadwal::create([
                'title' => $jadwal['title'],
                'description' => "Acara: {$jadwal['title']}",
                'location' => $jadwal['location'],
                'date' => $jadwal['date'],
                'start_time' => $jadwal['time'],
                'end_time' => \Carbon\Carbon::parse($jadwal['time'])->addHours(2)->format('H:i:s'),
                'status' => 'confirmed',
            ]);
        }

        // Sample Galeri
        $galeriData = [
            ['title' => 'Kegiatan Paskah 2026', 'caption' => 'Momen kebersamaan jemaat saat merayakan Paskah.'],
            ['title' => 'Ibadah Minggu', 'caption' => 'Suasana ibadah pagi hari bersama keluarga besar jemaat.'],
            ['title' => 'Sekolah Minggu', 'caption' => 'Anak-anak belajar tentang Firman Tuhan.'],
            ['title' => 'Persekutuan Pemuda', 'caption' => 'Kebersamaan generasi muda gereja.'],
        ];

        foreach ($galeriData as $galeri) {
            \App\Models\Galeri::create([
                'title' => $galeri['title'],
                'caption' => $galeri['caption'],
                'media_path' => 'galeri/' . Str::slug($galeri['title']) . '.jpg',
                'media_type' => 'image',
                'is_featured' => false,
                'published_at' => now(),
            ]);
        }

        // Sample Majelis
        $majelisData = [
            ['name' => 'Pdt. John Doe', 'role' => 'Pendeta Utama'],
            ['name' => 'Maria Chen', 'role' => 'Guru Sekolah Minggu'],
            ['name' => 'David Tan', 'role' => 'Ketua Pemuda'],
            ['name' => 'Sarah Johnson', 'role' => 'Penatalayanan'],
            ['name' => 'Michael Wong', 'role' => 'Kaum Pria'],
        ];

        foreach ($majelisData as $index => $majelis) {
            \App\Models\Majelis::create([
                'name' => $majelis['name'],
                'role' => $majelis['role'],
                'bio' => "Biografi singkat " . $majelis['name'],
                'contact' => '+62812345678' . $index,
                'active' => true,
                'order' => $index + 1,
            ]);
        }

        // Sample Pesan
        $pesanData = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '081234567890', 'subject' => 'Pertanyaan tentang jadwal', 'message' => 'Pertanyaan tentang jadwal kebaktian minggu depan'],
            ['name' => 'Maria Chen', 'email' => 'maria@example.com', 'phone' => '081234567891', 'subject' => 'Saran untuk kegiatan', 'message' => 'Saran untuk kegiatan pemuda yang lebih menarik'],
            ['name' => 'David Tan', 'email' => 'david@example.com', 'phone' => '081234567892', 'subject' => 'Kritik pelayanan', 'message' => 'Kritik pelayanan ibadah yang perlu ditingkatkan'],
            ['name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'phone' => '081234567893', 'subject' => 'Dukungan doa', 'message' => 'Dukungan doa untuk keluarga yang sedang sakit'],
            ['name' => 'Michael Wong', 'email' => 'michael@example.com', 'phone' => '081234567894', 'subject' => 'Undangan acara', 'message' => 'Mengundang untuk kegiatan persekutuan kaum pria'],
        ];

        foreach ($pesanData as $pesan) {
            \App\Models\Pesan::create([
                'name' => $pesan['name'],
                'email' => $pesan['email'],
                'phone' => $pesan['phone'],
                'subject' => $pesan['subject'],
                'message' => $pesan['message'],
                'status' => 'new',
            ]);
        }
    }
}
