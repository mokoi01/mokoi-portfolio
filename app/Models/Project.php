<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'title', 'title_id', 'category', 'status', 'development_status',
        'summary', 'summary_id', 'description', 'description_id', 'tech', 'features',
        'features_id', 'screenshots', 'github_url', 'featured', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'tech' => 'array',
            'features' => 'array',
            'features_id' => 'array',
            'screenshots' => 'array',
            'featured' => 'boolean',
        ];
    }
}
