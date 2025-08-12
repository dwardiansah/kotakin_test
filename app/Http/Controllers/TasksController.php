<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskRequest;
use App\Models\Project;
use App\Models\Status;
use App\Models\Task;
use Illuminate\Http\Request;

class TasksController extends Controller
{
    public function index()
    {
        $tasks = Task::withTrashed()
            ->orderByRaw('deleted_at IS NOT NULL')
            ->orderBy('created_at', 'desc')
            ->latest()->get();
        return view('task.index', compact('tasks'));
    }

    public function create()
    {
        $projects = Project::all();
        $statuses = Status::all();
        return view('task.create', compact('projects', 'statuses'));
    }

    public function store(TaskRequest $request)
    {
        $data = $request->validated();
        Task::create($data);

        return redirect()->route('task.index')->with('success', 'Task created.');
    }

    public function show(Task $task)
    {
        return view('task.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $projects = Project::all();
        $statuses = Status::all();
        return view('task.edit', compact('task', 'projects', 'statuses'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validated();
        $task->update($data);

        return redirect()->route('task.index')->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('task.index')->with('success', 'Task deleted.');
    }

    public function restore($id)
    {
        $task = Task::withTrashed()->findOrFail($id);
        $task->restore();

        return redirect()->route('task.index')->with('success', 'Task berhasil direstore.');
    }
}
