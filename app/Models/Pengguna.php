<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Pengguna extends Authenticatable
{
    use HasFactory;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';
    public $timestamps = false;

    protected $fillable = [
        'nama_pengguna',
        'username',
        'password',
        'role'
    ];

    public function siswa()
    {
        return $this->hasOne(Siswa::class, 'id_pengguna');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'id_pengguna');
    }
}
