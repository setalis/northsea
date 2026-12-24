<?php

namespace App\Models;

class Category extends Entry
{
    protected $table = 'categories';

    const KIND = 'category';

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
