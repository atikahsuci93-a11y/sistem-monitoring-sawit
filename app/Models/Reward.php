<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $table = 'rewards';

    protected $fillable = [
        'tenaga_pemanen_id',
        'panen_id',
        'kode_kupon',
        'jenis_reward',
        'nilai_reward',
        'status',
        'tanggal_reward',
        'tanggal_expired',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_reward' => 'date',
        'tanggal_expired' => 'date',
        'nilai_reward' => 'decimal:2',
    ];

    public function tenagaPemanen()
    {
        return $this->belongsTo(TenagaPemanen::class);
    }

    public function panen()
    {
        return $this->belongsTo(Panen::class);
    }
}
