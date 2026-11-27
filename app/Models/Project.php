<?php

namespace App\Models;

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public const CATEGORY_LABELS = [
        'web' => 'Web',
        'mobile' => 'Mobile',
        'gis' => 'GIS',
        'ai' => 'AI & ML',
    ];

    protected $fillable = [
        'title', 'subtitle', 'role', 'category', 'categories',
        'badge_label', 'summary', 'tech_stack', 'highlights', 'sort_order',
        'image_path',
    ];

    protected $casts = [
        'categories' => 'array',
    ];
}