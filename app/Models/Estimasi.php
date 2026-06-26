<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estimasi extends Model
{
    use HasFactory;

    protected $table = 'estimasi';

    protected $fillable = [
        'lokasi_kebun_id',
        'tanggal_estimasi',
        'estimasi_jumlah',
        'satuan',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_estimasi' => 'date',
        'estimasi_jumlah' => 'decimal:2',
    ];

    public function lokasiKebun()
    {
        return $this->belongsTo(LokasiKebun::class);
    }

    public function panens()
    {
        return $this->hasMany(Panen::class);
    }
}
