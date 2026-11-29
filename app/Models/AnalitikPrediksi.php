<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnalitikPrediksi extends Model
{
    protected $table = 'analitik_prediksi';
    protected $primaryKey = 'id_analitik';

    protected $fillable = ['id_manager', 'periode', 'total_pendapatan', 'hasil_prediksi'];

    public function manager()
    {
        return $this->belongsTo(Manager::class, 'id_manager', 'id_user');
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_analitik', 'id_analitik');
    }

    public function riwayatStok()
    {
        return $this->hasMany(RiwayatStok::class, 'id_analitik', 'id_analitik');
    }
}