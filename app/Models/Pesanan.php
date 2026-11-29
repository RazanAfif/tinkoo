<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'id_customer',
        'id_admin',
        'id_analitik',
        'tanggal_pesanan',
        'total_harga',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer', 'id_user');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_user');
    }

    public function analitikPrediksi()
    {
        return $this->belongsTo(AnalitikPrediksi::class, 'id_analitik', 'id_analitik');
    }

    public function detailPesanan()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan');
    }
}