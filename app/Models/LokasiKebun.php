<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LokasiKebun extends Model
{
    use HasFactory;

    protected $table = 'lokasi_kebun';

    protected $fillable = [
        'nama_kebun',
        'lokasi',
        'luas',
        'jenis_tanaman',
        'deskripsi',
        'status',
    ];

    protected $casts = [
        'luas' => 'decimal:2',
    ];

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function estimasis()
    {
        return $this->hasMany(Estimasi::class);
    }

    public function panens()
    {
        return $this->hasMany(Panen::class);
    }
}
