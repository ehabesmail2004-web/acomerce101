<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = ['name'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_size')
                    ->withPivot('body_model', 'shirt_model_front', 'shirt_model_back');
    }
}