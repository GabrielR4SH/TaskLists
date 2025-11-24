<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\TaskList;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TaskList>
 */
class TaskListFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = TaskList::class;
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true), // E.g., "Work Projects" – capitalized
            'description' => $this->faker->sentence(10),
            'user_id' => User::factory(),
        ];
    }
}
