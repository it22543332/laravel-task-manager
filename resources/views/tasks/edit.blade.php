@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-4">Edit Task</h2>

<form action="{{ route('tasks.update', $task->id) }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Task Name</label>
        <input type="text" name="name" value="{{ old('name',$task->name) }}" class="w-full border p-2 rounded">
        @error('name') <div class="text-red-500">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="w-full border p-2 rounded">{{ old('description',$task->description) }}</textarea>
        @error('description') <div class="text-red-500">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label class="block mb-1">Category</label>
        <select name="category_id" class="w-full border p-2 rounded">
            @foreach($categories as $category)
            <option value="{{ $category->id }}" @if($task->category_id==$category->id) selected @endif>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Deadline</label>
        <input type="date" name="deadline" value="{{ old('deadline',$task->deadline) }}" class="w-full border p-2 rounded">
    </div>

    <div class="mb-4">
        <label class="block mb-1">Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option value="Pending" @if($task->status=='Pending') selected @endif>Pending</option>
            <option value="In Progress" @if($task->status=='In Progress') selected @endif>In Progress</option>
            <option value="Completed" @if($task->status=='Completed') selected @endif>Completed</option>
        </select>
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Task</button>
</form>
@endsection
