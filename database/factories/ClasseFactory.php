<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Classe;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClasseFactory extends Factory
{
    protected $model = Classe::class;

    public function definition(): array
    {
        $grades = [8, 9, 10, 11, 12];
        $letters = range('A', 'H');

        return [
            'title' => fake()->randomElement($grades) . fake()->randomElement($letters),
            'description' => fake()->randomElement([
                'A student',
                'Average student',
                'Failing',
                'Needs assistance',
                'Excellent',
                'Below average',
                'At risk',
                'Improving',
            ]),
        ];
    }
}

