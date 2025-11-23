<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    protected $fillable = [
        'page', 'meta_title', 'meta_description', 'meta_keywords',
        'meta_author', 'og_title', 'og_description', 'og_image',
        'canonical_url'
    ];
}