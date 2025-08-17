<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    use HasFactory;

    protected $table = 'pembeli';

    protected $fillable = [
        'nama_pembeli',
        'alamat',
        'email',
        'no_hp',
        'produk_id',
        'jumlah',
        'total_harga'
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
