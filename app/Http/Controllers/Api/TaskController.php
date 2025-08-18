<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /api/tasks  → only the authenticated user's tasks
    public function index(Request $request)
    {
        $tasks = Task::where('user_id', $request->user()->id)
                     ->latest()
                     ->get();

        return response()->json($tasks);
    }

    // POST /api/tasks → create a task for the authenticated user
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'  => 'required|string|max:255',
            'status' => 'nullable|in:pending,in-progress,completed',
        ]);

        $task = Task::create([
            'title'   => $data['title'],
            'status'  => $data['status'] ?? 'pending',
            'user_id' => $request->user()->id,
        ]);

        return response()->json($task, 201);
    }

    // PUT /api/tasks/{task}
    public function update(Request $request, Task $task)
    {
        // prevent editing other users' tasks
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'title'  => 'sometimes|required|string|max:255',
            'status' => 'sometimes|in:pending,in-progress,completed',
        ]);

        $task->update($data);

        return response()->json($task);
    }

    // DELETE /api/tasks/{task}
    public function destroy(Request $request, Task $task)
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $task->delete();

        return response()->json(['message' => 'Task deleted']);
    }
}
