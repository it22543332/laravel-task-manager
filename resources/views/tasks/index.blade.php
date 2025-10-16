<x-app-layout>
    <x-slot name="header">
        <h2 class="text-lg font-semibold">Tasks Dashboard</h2>
    </x-slot>

    <div class="flex items-center justify-between mb-4">
        <div class="flex gap-2">
            <form method="GET" class="flex gap-2">
                <input name="q" value="{{ request('q') }}" placeholder="Search..."
                    class="px-3 py-2 rounded border" />
                <select name="category" class="px-3 py-2 rounded border">
                    <option value="">All categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @if (request('category') == $c->id) selected @endif>
                            {{ $c->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="px-3 py-2 rounded border">
                    <option value="">All status</option>
                    <option value="pending" @if (request('status') == 'pending') selected @endif>Pending</option>
                    <option value="in_progress" @if (request('status') == 'in_progress') selected @endif>In Progress</option>
                    <option value="done" @if (request('status') == 'done') selected @endif>Done</option>
                </select>
                <button class="bg-gray-600 text-white px-3 py-2 rounded">Filter</button>
            </form>
        </div>

        <div>
            <a href="{{ route('tasks.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Add
                Task</a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-4 py-3 text-left">Title</th>
                    <th class="px-4 py-3 text-left">Category</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Deadline</th>
                    <th class="px-4 py-3 text-left">Progress</th>
                    <th class="px-4 py-3 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($tasks as $task)
                    <tr>
                        <td class="px-4 py-3">{{ $task->title }}</td>
                        <td class="px-4 py-3">{{ $task->category->name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ ucfirst($task->status) }}</td>
                        <td class="px-4 py-3">{{ $task->deadline->format('Y-m-d') }}</td>
                        <td class="px-4 py-3 w-48">
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded h-4 overflow-hidden">
                                <div class="h-4 bg-green-500" style="width:{{ $task->progress }}%"></div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('tasks.show', $task) }}"
                                class="text-indigo-600 hover:underline mr-2">View</a>
                            @if (auth()->user()->isAdmin() || $task->user_id == auth()->id())
                                <a href="{{ route('tasks.edit', $task) }}" class="text-green-600 mr-2">Edit</a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button class="text-red-600" onclick="return confirm('Delete?')">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center">No tasks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tasks->withQueryString()->links() }}</div>
</x-app-layout>
