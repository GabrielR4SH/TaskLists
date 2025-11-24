<?php

namespace App\Services;

use App\Models\TaskList;
use App\Repositories\TaskListRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class TaskListService
{
    protected TaskListRepository $repository;

    public function __construct(TaskListRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getUserLists(int $userId): Collection
    {
        return $this->repository->getUserLists($userId);
    }

    public function getTasksForList(int $listId, int $userId): LengthAwarePaginator
    {
        // Business logic: Verify user owns the list
        $list = $this->repository->findByIdForUser($listId, $userId);
        if (!$list) {
            throw new \Exception('List not found or unauthorized access');
        }
        return $this->repository->getTasksForList($listId);
    }

    public function createList(array $data, int $userId): TaskList
    {
        // Ensure user_id is set (from validated data or override)
        $data['user_id'] = $userId;

        // Optional: Add business rules, e.g., check for duplicate titles per user
        $this->validateUniqueTitle($data['title'], $userId);

        return $this->repository->create($data);
    }

    public function updateList(TaskList $taskList, array $data): TaskList
    {
        // Authorization: Already checked in controller, but reinforce
        if ($taskList->user_id !== auth()->id()) {
            throw new \Exception('Unauthorized to update this list');
        }

        // Optional: Validate unique title post-update
        $this->validateUniqueTitle($data['title'] ?? $taskList->title, $taskList->user_id, $taskList->id);

        $this->repository->update($taskList, $data);
        return $taskList->fresh(); // Reload with updated relations
    }

    public function deleteList(TaskList $taskList): bool
    {
        if ($taskList->user_id !== auth()->id()) {
            throw new \Exception('Unauthorized to delete this list');
        }

        // Business rule: Maybe soft-delete instead? For now, hard delete (cascades to tasks)
        return $this->repository->delete($taskList);
    }

    // Helper method for business rule: Prevent duplicate list titles per user
    private function validateUniqueTitle(string $title, int $userId, ?int $excludeId = null): void
    {
        $exists = TaskList::where('title', $title)
            ->where('user_id', $userId)
            ->where('id', '!=', $excludeId ?? 0)
            ->exists();

        if ($exists) {
            throw new \Exception('A list with this title already exists for the user.');
        }
    }
}
