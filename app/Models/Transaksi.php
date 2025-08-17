<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_pembeli',
        'alamat',
        'email',
        'no_hp',
        'produk_id',
        'jumlah',
        'harga', // <-- Ini penting!
        'total',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }
    public function details()
{
    return $this->hasMany(TransaksiDetail::class);
}
public function transaksiDetails()
{
    return $this->hasMany(TransaksiDetail::class, 'transaksi_id');
}

}
