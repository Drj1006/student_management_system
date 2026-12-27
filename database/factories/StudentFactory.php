<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(['Male', 'Female']);

        return [
            'first_name' => fake()->firstName(strtolower($gender)),
            'last_name' => fake()->lastName(),
            'gender' => $gender,
            'phone' => '01' . fake()->numerify('#########'),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->city() . ', Bangladesh',
            'department' => fake()->randomElement(['CSE', 'EEE', 'BBA', 'English']),
            'admission_date' => fake()->dateTimeBetween('-2 years')->format('Y-m-d'),
        ];
    }

    public function configure(): static
    {
        // student toiri howar por Student ID boshay
        return $this->afterCreating(function (Student $student) {
            $student->student_code = 'STU-' . date('Y') . '-' . str_pad($student->id, 4, '0', STR_PAD_LEFT);
            $student->save();
        });
    }
}