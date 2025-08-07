<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ReservationStatusEnum;
use App\Models\Book;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ReservationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'quantity' => $this->faker->numberBetween(1, 5),
            'status' => $this->faker->randomElement(ReservationStatusEnum::cases()),
            'expires_at' => $this->faker->optional(0.8)->dateTimeBetween('now', '+2 hours'),
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReservationStatusEnum::PENDING->value,
            'expires_at' => Carbon::now()->addMinutes(30),
        ]);
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReservationStatusEnum::CONFIRMED->value,
            'expires_at' => null,
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReservationStatusEnum::CANCELLED->value,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ReservationStatusEnum::PENDING->value,
            'expires_at' => Carbon::now()->subMinutes(5),
        ]);
    }
}
