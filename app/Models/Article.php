<?php

namespace App\Models;

class Article extends Entry
{
    protected $table = 'articles';

    const KIND = 'article';
}
