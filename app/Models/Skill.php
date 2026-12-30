<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'skill_type_id',
        'title',
        'synopsis',
        'image',
    ];

    public function skillType(): BelongsTo
    {
        return $this->belongsTo(SkillType::class);
    }
}
