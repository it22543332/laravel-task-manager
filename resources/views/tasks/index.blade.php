@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Tasks</h1>
    <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Task</a>
</div>

<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Name</th>
            <th class="p-2">Category</th>
            <th class="p-2">Assigned To</th>
            <th class="p-2">Deadline</th>
            <th class="p-2">Status</th>
            <th class="p-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($tasks as $task)
        <tr class="border-b">
            <td class="p-2">{{ $task->name }}</td>
            <td class="p-2">{{ $task->category->name ?? '-' }}</td>
            <td class="p-2">{{ $task->user->name ?? '-' }}</td>
            <td class="p-2">{{ $task->deadline }}</td>
            <td class="p-2">{{ $task->status }}</td>
            <td class="p-2">
                <a href="{{ route('tasks.edit', $task->id) }}" class="bg-yellow-400 px-2 py-1 rounded">Edit</a>

                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="bg-red-500 px-2 py-1 rounded">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="6" class="p-4">No tasks found.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $tasks->links() }}
</div>
@endsection
