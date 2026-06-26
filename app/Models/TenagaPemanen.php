<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenagaPemanen extends Model
{
    use HasFactory;

    protected $table = 'tenaga_pemanen';

    protected $fillable = [
        'karyawan_id',
        'upah_per_kg',
    ];

    protected $casts = [
        'upah_per_kg' => 'decimal:2',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function panens()
    {
        return $this->hasMany(Panen::class);
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }

    public function getTotalPanenAttribute()
    {
        return $this->panens()->where('status', 'Selesai')->sum('jumlah');
    }

    public function getTotalRewardsAttribute()
    {
        return $this->rewards()->where('status', 'Aktif')->sum('nilai_reward');
    }

    // Accessor untuk mengambil nama dari relasi karyawan (untuk backward compatibility)
    public function getNamaAttribute()
    {
        return $this->karyawan?->nama;
    }
    
    // Accessor untuk mengambil status dari relasi karyawan
    public function getStatusAttribute()
    {
        return $this->karyawan?->status;
    }
    
    // Accessor untuk mengambil no_telepon dari relasi karyawan
    public function getNoTeleponAttribute()
    {
        return $this->karyawan?->no_telepon;
    }
    
    // Accessor untuk mengambil no_ktp dari relasi karyawan
    public function getNoKtpAttribute()
    {
        return $this->karyawan?->no_ktp;
    }
}
