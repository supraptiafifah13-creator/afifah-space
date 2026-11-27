<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioProfile extends Model
{
    protected $fillable = [
        'full_name', 'short_name', 'headline_role', 'gpa',
        'education_degree', 'education_school', 'education_years', 'summary',
        'about_paragraph_1', 'location',
        'phone', 'email', 'github_url', 'linkedin_url',
        'photo_path', 'cv_path', 'languages_text',
    ];
}