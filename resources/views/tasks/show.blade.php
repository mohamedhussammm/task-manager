<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Task</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <div class="container mx-auto p-6">
        <a href="{{ route('tasks.index') }}" class="text-blue-500 underline">⬅ Back to Tasks</a>

        <div class="bg-white p-6 rounded shadow mt-4">
            <h1 class="text-2xl font-bold mb-2">{{ $task->title }}</h1>
            <p>Status: <span class="font-semibold">{{ ucfirst($task->status) }}</span></p>
            <p class="text-sm text-gray-500 mt-2">Created: {{ $task->created_at->diffForHumans() }}</p>
        </div>
    </div>

</body>
</html>
