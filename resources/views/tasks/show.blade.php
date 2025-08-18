@extends('layouts.app')

@section('content')
<div class="card shadow p-4">
    <h2 class="mb-4">Task Details</h2>

    <p><strong>ID:</strong> {{ $task->id }}</p>
    <p><strong>Title:</strong> {{ $task->title }}</p>
    <p><strong>Status:</strong> 
        <span class="badge 
            @if($task->status=='pending') bg-warning
            @elseif($task->status=='in-progress') bg-info
            @else bg-success @endif">
            {{ ucfirst($task->status) }}
        </span>
    </p>
    <p><strong>Created At:</strong> {{ $task->created_at->format('d M Y, h:i A') }}</p>

    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
