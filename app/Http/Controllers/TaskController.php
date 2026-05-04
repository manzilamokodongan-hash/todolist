<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index() {
        $tasks = Task::orderBy('created_at', 'desc')->get();
        return view('tasks', compact('tasks'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|max:255',
        'due_date' => 'nullable|date',
        'category' => 'nullable|string|max:100'
    ]);

    Task::create($request->all());

    return back();
}

    public function update(Task $task) {
        $task->update(['is_completed' => !$task->is_completed]);
        return back();
    }

    public function destroy(Task $task) {
        $task->delete();
        return back();
    }
}