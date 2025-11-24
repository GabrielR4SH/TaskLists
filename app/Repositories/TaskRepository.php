<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskRepository
{
    public function getPaginatedTasks(array $filters, int $userId): LengthAwarePaginator
    {
        $query = Task::with('list') // Eager load relation
            ->whereHas('list', fn($q) => $q->where('user_id', $userId)); // Scope to user's lists

        if (isset($filters['list_id'])) {
            $query->where('list_id', $filters['list_id']);
        }
        if (isset($filters['search'])) {
            $query->where(function (Builder $q) use ($filters) {
                $q->where('title', 'like', "%{$filters['search']}%")
                  ->orWhere('description', 'like', "%{$filters['search']}%");
            });
        }
        if (isset($filters['completed'])) {
            $query->where('is_completed', $filters['completed']);
        }

        // Order by due_date, then completed
        $query->orderBy('due_date', 'asc')->orderBy('is_completed', 'asc');

        return $query->paginate(10); // 10 per page
    }

    // Other methods like findById, create, update, delete...
    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): bool
    {
        return $task->update($data);
    }

    public function delete(Task $task): bool
    {
        return $task->delete();
    }
}
