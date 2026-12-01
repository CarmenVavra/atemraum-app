<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Test-Konten laufen standardmäßig bereits (Start = Kontoanlage).
     */
    public function configure(): static
    {
        return $this->afterCreating(fn (User $user) => $user->setting()->update(['reduction_started_at' => $user->created_at]));
    }

    /**
     * Konto in der Vorbereitung: Reduktion noch nicht gestartet.
     */
    public function preparing(): static
    {
        return $this->afterCreating(fn (User $user) => $user->setting()->update(['reduction_started_at' => null]));
    }
}
