<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatStok extends Model
{
    protected $table = 'riwayat_stok';
    protected $primaryKey = 'id_riwayat';

    protected $fillable = [
        'id_produk',
        'id_admin',
        'id_analitik',
        'jenis_pergerakan',
        'jumlah',
        'tanggal',
        'keterangan',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_user');
    }

    public function analitikPrediksi()
    {
        return $this->belongsTo(AnalitikPrediksi::class, 'id_analitik', 'id_analitik');
    }
}