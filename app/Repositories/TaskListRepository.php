<?php

namespace App\Repositories;

use App\Models\TaskList;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskListRepository
{
    public function getUserLists(int $userId): Collection
    {
        // Fetch user's lists with task count (eager load for performance)
        return TaskList::withCount('tasks') // Counts related tasks without loading them
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc') // Newest first
            ->get();
    }

    public function getTasksForList(int $listId): LengthAwarePaginator
    {
        // For show method: Get paginated tasks for a specific list
        return Task::with('list') // Eager load to avoid N+1 queries
            ->where('list_id', $listId)
            ->orderBy('due_date', 'asc')
            ->orderBy('is_completed', 'asc') // Incomplete first
            ->paginate(10);
    }

    public function create(array $data): TaskList
    {
        return TaskList::create($data);
    }

    public function update(TaskList $taskList, array $data): bool
    {
        return $taskList->update($data);
    }

    public function delete(TaskList $taskList): bool
    {
        return $taskList->delete();
    }

    // Helper: Find by ID with user check (for authorization)
    public function findByIdForUser(int $id, int $userId): ?TaskList
    {
        return TaskList::where('id', $id)
            ->where('user_id', $userId)
            ->first();
    }
}
