<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';

    protected $fillable = ['id_admin', 'nama_kategori'];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_user');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_kategori', 'id_kategori');
    }
}