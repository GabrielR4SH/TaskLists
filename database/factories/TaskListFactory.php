<?php

namespace Database\Factories;

use App\Models\TaskList;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskListFactory extends Factory
{
    protected $model = TaskList::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true), // E.g., "Work Projects" – capitalized
            'description' => $this->faker->sentence(10), // Longer sentence for description
            'user_id' => User::factory(), // Associates with a User (assumes User factory exists)
        ];
    }
}
