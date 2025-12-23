<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Pengaduan;

class PengaduanSeeder extends Seeder
{
    public function run(): void
    {
        // HAPUS data lama
        Pengaduan::truncate();

        // Ambil user yang role = 'user' (bukan admin)
        $users = User::where('role', 'user')->get();

        if ($users->count() > 0) {
            // Buat beberapa pengaduan dummy
            $pengaduans = [
                [
                    'user_id' => $users[0]->id, // Budi Santoso
                    'judul_pengaduan' => 'Jalan Rusak di JL Merdeka',
                    'isi_pengaduan' => 'Jalan di JL Merdeka depan pasar mengalami kerusakan parah dengan banyak lubang yang membahayakan pengendara.',
                    'kategori' => 'infrastruktur',
                    'lokasi' => 'JL Merdeka No. 45, depan Pasar Sentral, Jakarta Pusat',
                    'status' => 'belum_ditangani',
                    'kode_tracking' => 'LAP' . now()->format('Ymd') . Str::random(6),
                ],
                [
                    'user_id' => $users[1]->id, // Sari Dewi
                    'judul_pengaduan' => 'Lampu Jalan Mati',
                    'isi_pengaduan' => 'Lampu jalan di perumahan Griya Asri tidak menyala selama 3 hari, sangat gelap dan berbahaya.',
                    'kategori' => 'listrik',
                    'lokasi' => 'Perumahan Griya Asri Blok D, Bandung',
                    'status' => 'dalam_proses',
                    'tindakan' => 'Sudah dilaporkan ke PLN setempat',
                    'kode_tracking' => 'LAP' . now()->format('Ymd') . Str::random(6),
                ],
                [
                    'user_id' => $users[2]->id, // Rizky Pratama
                    'judul_pengaduan' => 'Sampah Menumpuk',
                    'isi_pengaduan' => 'Sampah di TPS RW 05 tidak diangkut selama 1 minggu, menimbulkan bau tidak sedap.',
                    'kategori' => 'kebersihan',
                    'lokasi' => 'TPS RW 05, Jl. Gatot Subroto, Surabaya',
                    'status' => 'selesai',
                    'tindakan' => 'Sampah sudah diangkut oleh dinas kebersihan',
                    'kode_tracking' => 'LAP' . now()->format('Ymd') . Str::random(6),
                ],
            ];

            foreach ($pengaduans as $pengaduan) {
                Pengaduan::create($pengaduan);
            }
        }
    }
}