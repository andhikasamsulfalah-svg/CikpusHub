<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduans';

    protected $fillable = [
        'nama_pelapor',
        'email',
        'telepon',
        'judul_pengaduan',
        'isi_pengaduan',
        'kategori',
        'alamat',
        'lokasi',
        'bukti_foto',
        'status',
        'tindakan',
        'kode_tracking',
    ];

    public static function generateKodeTracking()
    {
        return 'LAP' . now()->format('YmdHis');
    }
}
