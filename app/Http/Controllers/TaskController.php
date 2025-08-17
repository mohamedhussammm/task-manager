<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Show all tasks with UI
    public function index()
    {
        $tasks = Task::latest()->get();
        return view('tasks.index', compact('tasks'));
    }

    // Store a new task
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'status' => 'in:pending,in-progress,completed',
        ]);

        Task::create([
            'title' => $request->title,
            'status' => $request->status ?? 'pending',
            'user_id' => 1,
        ]);

        return redirect()->route('tasks.index')->with('success', '✅ Task created successfully!');
    }

    // Show single task
    public function show(string $id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.show', compact('task'));
    }

    // Update task
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $task->update($request->only(['title', 'status']));

        return redirect()->route('tasks.index')->with('success', '✏️ Task updated!');
    }

    // Delete task
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', '🗑️ Task deleted!');
    }
}
