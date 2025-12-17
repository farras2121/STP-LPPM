<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Berita;
use App\Models\User;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user admin
        $user = User::where('role', 'admin')->first();
        
        if (!$user) {
            $this->command->error('User admin tidak ditemukan! Jalankan UserSeeder terlebih dahulu.');
            return;
        }

        // Berita 1
        Berita::create([
            'judul' => 'Kegiatan Penelitian Mahasiswa STP Bogor 2024',
            'kategori' => 'Penelitian',
            'deskripsi_singkat' => 'Program penelitian mahasiswa tahun 2024 telah dilaksanakan dengan melibatkan 50 mahasiswa dari berbagai program studi.',
            'konten' => 'Program penelitian mahasiswa merupakan kegiatan rutin yang dilaksanakan oleh LPPM STP Bogor setiap tahunnya. Pada tahun 2024 ini, sebanyak 50 mahasiswa dari berbagai program studi telah mengikuti program penelitian dengan berbagai tema menarik terkait pariwisata dan perhotelan.',
            'user_id' => $user->id,
        ]);
        
        // Berita 2
        Berita::create([
            'judul' => 'Pengabdian Masyarakat: Pelatihan UMKM Pariwisata',
            'kategori' => 'Pengabdian',
            'deskripsi_singkat' => 'LPPM STP Bogor mengadakan pelatihan pengelolaan UMKM pariwisata untuk masyarakat sekitar kampus.',
            'konten' => 'Kegiatan pengabdian masyarakat ini bertujuan untuk meningkatkan kapasitas pelaku UMKM di bidang pariwisata. Pelatihan meliputi manajemen usaha, digital marketing, dan pelayanan prima.',
            'user_id' => $user->id,
        ]);

        // Berita 3
        Berita::create([
            'judul' => 'Seminar Nasional Pariwisata Berkelanjutan 2024',
            'kategori' => 'Kegiatan',
            'deskripsi_singkat' => 'LPPM STP Bogor menyelenggarakan seminar nasional dengan tema "Pariwisata Berkelanjutan untuk Indonesia Maju".',
            'konten' => 'Seminar ini menghadirkan pembicara dari berbagai kalangan akademisi dan praktisi pariwisata untuk membahas strategi pengembangan pariwisata berkelanjutan di Indonesia.',
            'user_id' => $user->id,
        ]);

        // Berita 4
        Berita::create([
            'judul' => 'Publikasi Jurnal Ilmiah Pariwisata Edisi Terbaru',
            'kategori' => 'Publikasi',
            'deskripsi_singkat' => 'Jurnal Ilmiah Pariwisata STP Bogor edisi terbaru telah terbit dengan 15 artikel penelitian berkualitas.',
            'konten' => 'Jurnal edisi kali ini memuat berbagai artikel penelitian dari dosen dan mahasiswa terkait perkembangan industri pariwisata dan perhotelan di Indonesia.',
            'user_id' => $user->id,
        ]);

        // Berita 5
        Berita::create([
            'judul' => 'Workshop Penulisan Proposal Penelitian untuk Dosen',
            'kategori' => 'Pelatihan',
            'deskripsi_singkat' => 'LPPM mengadakan workshop intensif penulisan proposal penelitian untuk meningkatkan kualitas riset dosen.',
            'konten' => 'Workshop ini bertujuan untuk meningkatkan kemampuan dosen dalam menyusun proposal penelitian yang berkualitas dan sesuai dengan standar nasional maupun internasional.',
            'user_id' => $user->id,
        ]);

        $this->command->info('Berhasil membuat 5 berita dummy!');
    }
}