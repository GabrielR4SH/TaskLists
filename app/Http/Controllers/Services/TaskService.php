<?php

namespace App\Services;

use App\Models\Task;
use App\Repositories\TaskRepository;
use Illuminate\Http\Request;

class TaskService
{
    protected TaskRepository $repository;

    public function __construct(TaskRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getPaginatedTasks(array $filters, int $userId)
    {
        return $this->repository->getPaginatedTasks($filters, $userId);
    }

    public function createTask(array $data, int $userId): Task
    {
        // Business logic: Ensure list belongs to user
        $list = \App\Models\TaskList::findOrFail($data['list_id']);
        if ($list->user_id !== $userId) {
            throw new \Exception('Unauthorized list');
        }
        $data['user_id'] = $userId; // Optional, if adding direct user ref
        return $this->repository->create($data);
    }

    public function updateTask(Task $task, array $data): Task
    {
        if ($task->list->user_id !== auth()->id()) {
            throw new \Exception('Unauthorized');
        }
        $this->repository->update($task, $data);
        return $task->fresh();
    }

    public function deleteTask(Task $task): bool
    {
        if ($task->list->user_id !== auth()->id()) {
            throw new \Exception('Unauthorized');
        }
        return $this->repository->delete($task);
    }
}
