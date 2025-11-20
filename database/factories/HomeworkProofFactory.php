<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HomeworkProofFactory extends Factory
{
    public function definition(): array
    {
        $subjects = ['Mathematics', 'English', 'Science', 'History', 'Geography', 'Physics', 'Chemistry', 'Biology'];
        $fileTypes = ['image', 'pdf', 'document'];
        $fileType = $this->faker->randomElement($fileTypes);

        return [
            'student_name' => $this->faker->name(),
            'subject' => $this->faker->randomElement($subjects),
            'description' => $this->faker->optional(0.7)->sentence(10),
            'file_path' => 'homework-proofs/sample_' . $this->faker->uuid() . '.jpg',
            'file_type' => $fileType,
            'homework_date' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}