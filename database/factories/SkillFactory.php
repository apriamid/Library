<?php

namespace Database\Factories;

use App\Models\Skill;
use App\Models\SkillType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Skill>
 */
class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'skill_type_id' => SkillType::factory(),
            'title' => fake()->unique()->words(2, true),
            'synopsis' => fake()->sentence(),
            'image' => null,
        ];
    }
}
