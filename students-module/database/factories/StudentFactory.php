<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Student> */
class StudentFactory extends Factory
{
    protected $model = Student::class;

    public function definition(): array
    {
        $gender = $this->faker->randomElement(['M', 'F']);
        return [
            'user_id' => null,
            'code' => $this->faker->unique()->regexify('[A-Z0-9]{8}'),
            'name' => $this->faker->name(),
            'gender' => $gender,
            'dob' => $this->faker->optional()->date(),
            'address' => $this->faker->optional()->address(),
            'guardian_name' => $this->faker->optional()->name(),
        ];
    }
}

