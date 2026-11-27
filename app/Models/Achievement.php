<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['type', 'title', 'year_or_tag', 'description', 'sort_order', 'image_path'];
}