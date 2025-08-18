@extends('layouts.app')

@section('content')
<div class="card shadow p-4">
    <h2 class="mb-4">Edit Task</h2>

    <form method="POST" action="{{ route('tasks.update', $task->id) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Task Title</label>
            <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="pending" @if($task->status=='pending') selected @endif>Pending</option>
                <option value="in-progress" @if($task->status=='in-progress') selected @endif>In Progress</option>
                <option value="completed" @if($task->status=='completed') selected @endif>Completed</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
