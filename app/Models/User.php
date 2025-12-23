<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

protected $fillable = [
    'nama_lengkap',
    'email',
    'telepon',
    'alamat',
    'foto',
    'password',
    'role',
];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relationships
    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }

    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class);
    }

    public function pengaduanDitugaskan()
    {
        return $this->hasMany(Pengaduan::class, 'petugas_id');
    }

    // Scopes
    public function scopePetugas($query)
    {
        return $query->where('role', 'petugas');
    }

    public function scopeMasyarakat($query)
    {
        return $query->where('role', 'masyarakat');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    // Helpers
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPetugas()
    {
        return $this->role === 'petugas';
    }

    public function isMasyarakat()
    {
        return $this->role === 'masyarakat';
    }

    public function getInitialsAttribute()
    {
        $names = explode(' ', $this->nama_lengkap);
        $initials = '';
        
        foreach ($names as $name) {
            $initials .= strtoupper(substr($name, 0, 1));
        }
        
        return substr($initials, 0, 2);
    }
}