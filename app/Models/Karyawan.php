<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    use HasFactory;

    protected $table = 'karyawan';

    protected $fillable = [
        'user_id',
        'nama',
        'no_ktp',
        'no_telepon',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'jabatan',
        'status',
        'tanggal_masuk',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tenagaPemanen()
    {
        return $this->hasOne(TenagaPemanen::class);
    }
}
