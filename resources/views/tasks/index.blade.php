@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h2>All Tasks</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add Task</a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($tasks as $task)
            <tr>
                <td>{{ $task->id }}</td>
                <td>{{ $task->title }}</td>
                <td>
                    <span class="badge bg-{{ $task->status == 'completed' ? 'success' : ($task->status == 'in-progress' ? 'warning' : 'secondary') }}">
                        {{ ucfirst($task->status) }}
                    </span>
                </td>
                <td>{{ $task->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this task?')">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">No tasks found</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
