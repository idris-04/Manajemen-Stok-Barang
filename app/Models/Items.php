<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Items extends Model
{
    protected $fillable = [
        'code',
        'name',
        'image',
        'category_id',
        'unit',
        'cost',
        'min_stock'
    ];

    protected $appends = ['current_stock'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function movements()
    {
        return $this->hasMany(Stock_Movements::class, 'item_id');
    }

    public function getCurrentStockAttribute()
    {
        $in = $this->movements()->where('type', 'IN')->sum('qty');
        $out = $this->movements()->where('type', 'OUT')->sum('qty');

        return $in - $out;
    }
}
