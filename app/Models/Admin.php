<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $table = 'admins';
    protected $primaryKey = 'id_user';
    public $incrementing = false;

    protected $fillable = ['id_user', 'jabatan'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kategori()
    {
        return $this->hasMany(Kategori::class, 'id_admin', 'id_user');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_admin', 'id_user');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_admin', 'id_user');
    }

    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'id_admin', 'id_user');
    }
}