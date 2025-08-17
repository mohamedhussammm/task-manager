<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <div class="container mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6 text-center">📋 Task Manager</h1>

        <!-- Success message -->
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-200 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Create Task Form -->
        <div class="bg-white p-6 rounded shadow mb-6">
            <form action="{{ route('tasks.store') }}" method="POST" class="flex space-x-3">
                @csrf
                <input type="text" name="title" placeholder="Enter task title"
                       class="flex-1 border p-2 rounded focus:outline-none focus:ring"
                       required>
                <select name="status" class="border p-2 rounded">
                    <option value="pending">Pending</option>
                    <option value="in-progress">In Progress</option>
                    <option value="completed">Completed</option>
                </select>
                <button type="submit"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Add Task
                </button>
            </form>
        </div>

        <!-- Task List -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Your Tasks</h2>
            
            @if($tasks->isEmpty())
                <p class="text-gray-500">No tasks yet. Add one above 👆</p>
            @else
                <ul class="space-y-3">
                    @foreach($tasks as $task)
                        <li class="flex justify-between items-center border-b pb-2">
                            <div>
                                <strong>{{ $task->title }}</strong>
                                <span class="text-sm text-gray-500">[{{ ucfirst($task->status) }}]</span>
                            </div>
                            <div class="flex space-x-2">
                                <!-- View -->
                                <a href="{{ route('tasks.show', $task->id) }}" 
                                   class="px-3 py-1 bg-gray-200 rounded hover:bg-gray-300">👁️ View</a>

                                <!-- Edit (uses show page for now) -->
                                <form action="{{ route('tasks.update', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" 
                                           value="{{ $task->status == 'pending' ? 'completed' : 'pending' }}">
                                    <button type="submit" class="px-3 py-1 bg-yellow-400 rounded hover:bg-yellow-500">
                                        ✏️ Toggle
                                    </button>
                                </form>

                                <!-- Delete -->
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600"
                                            onclick="return confirm('Are you sure?')">🗑️ Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

</body>
</html>
