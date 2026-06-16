<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockHistory extends Model
{
    protected $fillable=['product_id','change','before_change','after_change','type','user_id'];

    public function product(){
        return $this->belongsTo(Product::class, 'product_id');
    }
}
