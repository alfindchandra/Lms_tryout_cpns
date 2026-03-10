<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_desc',
        'description',
        'icon',
        'color_from',
        'color_to',
        'category',
        'sub_tests',
        'features',
        'requirements',
        'total_questions',
        'total_tryouts',
        'duration_minutes',
        'is_premium',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'sub_tests' => 'array',
        'features' => 'array',
        'requirements' => 'array',
        'is_premium' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function tryouts()
    {
        return $this->hasMany(Tryout::class);
    }
}
