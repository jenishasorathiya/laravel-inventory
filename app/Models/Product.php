<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\hasMany;
use App\Models\category;

class Product extends Model
{
    protected $fillable=['name','sku','category_id','price','stock','image','is_active'];

    public function category(){
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function stockHistories(){
        return $this->hasMany(StockHistory::class);
    }

    public function orderItems(){
        return $this->hasMany(OrderItem::class);
    }
}
