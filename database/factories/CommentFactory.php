<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   
    public function definition(): array
    {
        $event = Event::inRandomOrder()->first();
        $created_at = fake()->dateTimeBetween($event->day, now());

        return [
            'comment' => fake()->sentence(),
            'score' => (string) fake()->numberBetween(1, 5),
            'status' => fake()->randomElement(['y', 'n']),
            'event_id' => $event->id,
            'user_id' => User::inRandomOrder()->first()->id,
            'created_at' => $created_at,
            'updated_at' => now(),
        ];
    }
}
