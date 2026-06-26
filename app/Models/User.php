<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profil()
    {
        return $this->hasOne(Profil::class);
    }

    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }

    public function isAdmin()
    {
        return $this->role === 'Admin';
    }

    public function isPimpinan()
    {
        return $this->role === 'Pimpinan';
    }

    public function isKaryawan()
    {
        return $this->role === 'Karyawan';
    }

    public function isDriver()
    {
        return $this->role === 'Driver';
    }

    public function isStaffGudang()
    {
        return $this->role === 'Staff_Gudang';
    }

    public function hasRole($roles)
    {
        $roles = is_array($roles) ? $roles : explode('|', $roles);
        return in_array($this->role, $roles);
    }
}
