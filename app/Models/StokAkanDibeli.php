<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StokAkanDibeli extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'jumlah',
        'harga',
        'tanggal_rencana_beli',
        'total_harga',
        'user_id',
    ];

    // Relasi ke tabel items
    public function item()
    {
        return $this->belongsTo(Items::class, 'item_id');
    }

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
