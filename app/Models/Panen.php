<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Panen extends Model
{
    use HasFactory;

    protected $table = 'panen';

    protected $fillable = [
        'lokasi_kebun_id',
        'tenaga_pemanen_id',
        'transportasi_id', // Pastikan kolom ini diizinkan mass assignment
        'estimasi_id',
        'tanggal_panen',
        'jumlah',
        'satuan',
        'berat_total',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_panen' => 'date',
        'jumlah' => 'decimal:2',
        'berat_total' => 'decimal:2',
    ];

    public function lokasiKebun()
    {
        return $this->belongsTo(LokasiKebun::class);
    }

    public function tenagaPemanen()
    {
        return $this->belongsTo(TenagaPemanen::class);
    }

    // ======================================================================
    // KODE PERBAIKAN: Pastikan fungsi relasi transportasi ini ada dan aktif
    // ======================================================================
    public function transportasi()
    {
        return $this->belongsTo(Transportasi::class, 'transportasi_id');
    }

    public function estimasi()
    {
        return $this->belongsTo(Estimasi::class);
    }

    public function rewards()
    {
        return $this->hasMany(Reward::class);
    }

    public function getTotalUpahAttribute()
    {
        return $this->jumlah * $this->tenagaPemanen->upah_per_kg;
    }
}
