@extends('layouts.app')

@section('content')
    <h2 class="text-xl font-bold mb-4">Create Task</h2>

    <form action="{{ route('tasks.store') }}" method="POST" class="bg-white p-6 rounded shadow">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">Task Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border p-2 rounded">
            @error('name')
                <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="w-full border p-2 rounded">{{ old('description') }}</textarea>
            @error('description')
                <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Category</label>
            <select name="category_id" class="w-full border p-2 rounded">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Deadline</label>
            <input type="date" name="deadline" value="{{ old('deadline') }}" class="w-full border p-2 rounded">
            @error('deadline')
                <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border p-2 rounded">
                <option>Pending</option>
                <option>In Progress</option>
                <option>Completed</option>
            </select>
            @error('status')
                <div class="text-red-500">{{ $message }}</div>
            @enderror
        </div>
        <input type="file" name="attachment" />
        <button>Submit</button>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create Task</button>

    </form>
@endsection
