<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   protected $fillable =[
    'name',
    'category_id',
    'supplier_id',
    'price',
    'stock',
   ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relationship to Supplier
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

}
