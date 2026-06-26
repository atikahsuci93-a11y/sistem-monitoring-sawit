<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'gallery';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
        'lokasi_kebun_id',
        'kategori',
        'tanggal',
        'is_active',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'is_active' => 'boolean',
    ];

    public function lokasiKebun()
    {
        return $this->belongsTo(LokasiKebun::class, 'lokasi_kebun_id');
    }
}
