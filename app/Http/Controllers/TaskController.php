<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    protected TaskService $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        // Supports filtering by list_id, search, completed status
        $query = $request->validate([
            'list_id' => 'nullable|exists:lists,id',
            'search' => 'nullable|string|max:255',
            'completed' => 'nullable|boolean',
        ]);
        $tasks = $this->service->getPaginatedTasks($query, auth()->id());
        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks->items(), // For DataTable
            'meta' => $tasks->toArray(), // Pagination meta
            'filters' => $query,
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = $this->service->createTask($request->validated(), auth()->id());
        return redirect()->back()->with('success', 'Task created!');
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        if ($task->list->user_id !== auth()->id()) {
            abort(403);
        }
        $this->service->updateTask($task, $request->validated());
        return redirect()->back()->with('success', 'Task updated!');
    }

    public function destroy(Task $task)
    {
        if ($task->list->user_id !== auth()->id()) {
            abort(403);
        }
        $this->service->deleteTask($task);
        return redirect()->back()->with('success', 'Task deleted!');
    }

    public function toggleComplete(Task $task)
    {
        if ($task->list->user_id !== auth()->id()) {
            abort(403);
        }
        $task->update(['is_completed' => !$task->is_completed]);
        return response()->json(['success' => true, 'completed' => $task->fresh()->is_completed]);
    }
}
