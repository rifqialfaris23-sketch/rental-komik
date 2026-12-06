<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'member_id', 'comic_id', 'user_id',
        'tanggal_pinjam', 'tanggal_kembali_rencana', 'tanggal_kembali_aktual',
        'total_bayar', 'denda', 'status'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function comic()
    {
        return $this->belongsTo(Comic::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}