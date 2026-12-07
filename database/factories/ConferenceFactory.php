<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ConferenceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'description' => 'Pranešimai ir diskusija su dalyviais.',
            'speakers' => fake()->name(),
            'date' => now()->addMonth()->toDateString(),
            'time' => '10:00',
            'address' => 'Vilnius',
        ];
    }
}