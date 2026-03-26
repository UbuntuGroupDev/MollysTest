<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $datePart = fake()->dateTimeBetween('-20 years', '-13 years')->format('ymd');
        $serialPart = fake()->numerify('####');
        $citizenshipPart = fake()->randomElement(['0', '1']);
        $statusPart = fake()->randomElement(['8', '9']);
        $checksumPart = fake()->numerify('#');
        $phonePrefix = fake()->randomElement([
            '060', '061', '062', '063', '064', '065', '066', '067', '068',
            '071', '072', '073', '074', '076', '078', '079',
            '081', '082', '083', '084',
        ]);

        return [
            'title' => fake()->randomElement(['Miss', 'Ms', 'Mr', 'Dr', 'Mrs']),
            'name' => fake()->firstName(),
            'surname' => fake()->lastName(),
            'cellphone' => fake()->unique()->numerify($phonePrefix . '#######'),
            'idnumber' => fake()->unique()->numerify(
                $datePart . $serialPart . $citizenshipPart . $statusPart . $checksumPart
            ),
            'address' => fake()->streetAddress(),
        ];
    }
}

