<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tryout extends Model
{
    protected $fillable = [
        'program_id',
        'title',
        'slug',
        'description',
        'type',
        'sub_type',
        'duration_minutes',
        'total_questions',
        'passing_grade',
        'is_premium',
        'is_active',
        'max_attempts',
        'sort_order',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}
