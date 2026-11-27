<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'organization',
        'year_or_date',
        'description',
        'image_path',
        'image_paths',
        'sort_order',
    ];

    protected $casts = [
        'image_paths' => 'array',
    ];

    public function allImagePaths(): array
    {
        $paths = $this->image_paths ?? [];
        if ($this->image_path) {
            $paths[] = $this->image_path;
        }

        return array_values(array_unique(array_filter($paths)));
    }
}