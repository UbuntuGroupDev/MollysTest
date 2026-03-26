<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentsClassesCoursesSeeder extends Seeder
{
    public function run(): void
    {
        Student::query()->delete();

        Student::factory()
            ->count(10)
            ->create()
            ->each(function (Student $student): void {
                $classe = Classe::factory()->create([
                    'student_id' => $student->id,
                ]);

                Course::factory()
                    ->count(fake()->numberBetween(1, 3))
                    ->create([
                        'classe_id' => $classe->id,
                    ]);
            });
    }
}

