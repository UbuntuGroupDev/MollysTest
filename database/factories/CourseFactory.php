<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Mathematics',
                'Computer systems',
                'Procss control',
                'Digital systems',
                'Electronics',
            ]),
            'code' => fake()->unique()->bothify('CRS-###'),
            'description' => fake()->randomElement(['Pass', 'Fail']),
        ];
    }
}

