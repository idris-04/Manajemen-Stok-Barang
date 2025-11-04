<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock_Movements extends Model
{
    protected $fillable = ['item_id', 'type', 'qty', 'note', 'moved_at'];
    protected $casts = ['moved_at' => 'datetime'];

    public function item()
    {
        return $this->belongsTo(Items::class);
    }
}
