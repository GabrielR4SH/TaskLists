<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TaskList;

class TaskListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 5 task lists for the default user (ID 1, assuming a user exists)
        TaskList::factory()->count(5)->create([
            'user_id' => 1, // Hardcode for demo; in production, use auth()->id()
        ]);
    }
}
