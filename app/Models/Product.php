<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'price',
        'category',
        'image',
        'image_back',
    ];

    public function sizes()
    {
        return $this->belongsToMany(Size::class, 'product_size')
                    ->withPivot('body_model', 'shirt_model_front', 'shirt_model_back');
    }
}