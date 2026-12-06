<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comic extends Model
{
    protected $fillable = [
        'judul',
        'pengarang',
        'volume',
        'stok',
        'harga_sewa',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}