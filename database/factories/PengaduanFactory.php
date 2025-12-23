<?php

namespace Database\Factories;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PengaduanFactory extends Factory
{
    protected $model = Pengaduan::class;

    public function definition()
    {
        $kategori = $this->faker->randomElement([
            'infrastruktur', 'lingkungan', 'pelayanan_publik', 'keamanan', 'kesehatan', 'pendidikan', 'lainnya'
        ]);

        $status = $this->faker->randomElement(['pending', 'diproses', 'selesai', 'ditolak']);

        return [
            'user_id' => User::factory(),
            'kode_tracking' => Pengaduan::generateKodeTracking(),
            'judul_pengaduan' => $this->faker->sentence(6),
            'deskripsi' => $this->faker->paragraphs(3, true),
            'kategori' => $kategori,
            'lokasi' => $this->faker->address(),
            'status' => $status,
            'prioritas' => $this->faker->randomElement(['rendah', 'sedang', 'tinggi']),
            'petugas_id' => $status !== 'pending' ? User::petugas()->inRandomOrder()->first()->id : null,
            'ditutup_pada' => $status === 'selesai' ? $this->faker->dateTimeBetween('-1 month', 'now') : null,
            'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
        ];
    }
}