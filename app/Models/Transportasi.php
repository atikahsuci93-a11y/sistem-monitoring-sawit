<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transportasi extends Model
{
    use HasFactory;

    protected $table = 'transportasi';

    protected $fillable = [
        'jenis_kendaraan',
        'plat_nomor',
        'kapasitas',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'kapasitas' => 'decimal:2',
    ];

    public function panens()
    {
        return $this->hasMany(Panen::class);
    }
}
