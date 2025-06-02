<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition()
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'phone' => '+229' . fake()->numerify('########'),
            'date_of_birth' => fake()->date('Y-m-d', '2000-01-01'),
            'role' => fake()->randomElement(['participant', 'organizer']),
            'status' => 'active',
            'email_verified' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function organizer()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'organizer',
        ]);
    }

    public function admin()
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }
}
