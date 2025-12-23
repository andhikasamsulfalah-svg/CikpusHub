<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    use HasFactory;

    protected $fillable = [
        'pengaduan_id',
        'user_id',
        'isi_tanggapan',
        'lampiran',
        'internal'
    ];

    // Relationships
    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopePublik($query)
    {
        return $query->where('internal', false);
    }

    public function scopeInternal($query)
    {
        return $query->where('internal', true);
    }
}