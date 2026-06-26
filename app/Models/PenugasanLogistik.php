<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenugasanLogistik extends Model
{
    protected $fillable = [
        'user_id',    
        'driver_id',
        'staff_gudang_id',
        'tanggal_tugas',
        'deskripsi',
        'lokasi_kebun_id',
        'transportasi_id',
        'foto_pengambilan',
        'foto_pengantaran',
        'foto_drop_barang',
        'foto_pengemasan',
        'foto_proses_pengantaran',
        'foto_selesai',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tugas' => 'date',
        ];
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function staffGudang()
    {
        return $this->belongsTo(User::class, 'staff_gudang_id');
    }

    public function lokasiKebun()
    {
        return $this->belongsTo(LokasiKebun::class);
    }

    public function transportasi()
    {
        return $this->belongsTo(Transportasi::class);
    }
}
