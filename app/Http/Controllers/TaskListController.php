<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskListRequest;
use App\Http\Requests\UpdateTaskListRequest;
use App\Models\TaskList;
use App\Services\TaskListService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskListController extends Controller
{
    protected TaskListService $service;

    public function __construct(TaskListService $service)
    {
        $this->service = $service;
        $this->middleware('auth'); // Ensure user is authenticated
    }

    public function index()
    {
        $lists = $this->service->getUserLists(auth()->id()); // Get user's lists with tasks count
        return Inertia::render('TaskLists/Index', compact('lists'));
    }

    public function store(StoreTaskListRequest $request)
    {
        $list = $this->service->createList($request->validated(), auth()->id());
        return redirect()->route('tasklists.index')->with('success', 'Task list created!');
    }

    public function show(TaskList $taskList)
    {
        if ($taskList->user_id !== auth()->id()) {
            abort(403); // Unauthorized
        }
        $tasks = $this->service->getTasksForList($taskList->id);
        return Inertia::render('TaskLists/Show', compact('taskList', 'tasks'));
    }

    public function update(UpdateTaskListRequest $request, TaskList $taskList)
    {
        if ($taskList->user_id !== auth()->id()) {
            abort(403);
        }
        $this->service->updateList($taskList, $request->validated());
        return redirect()->route('tasklists.show', $taskList)->with('success', 'Task list updated!');
    }

    public function destroy(TaskList $taskList)
    {
        if ($taskList->user_id !== auth()->id()) {
            abort(403);
        }
        $this->service->deleteList($taskList);
        return redirect()->route('tasklists.index')->with('success', 'Task list deleted!');
    }
}
