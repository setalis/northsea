<?php

namespace App\Models;

class Product extends Entry
{
    protected $table = 'products';

    const KIND = 'product';

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
