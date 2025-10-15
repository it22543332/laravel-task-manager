@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-4">Create Category</h2>

<form action="{{ route('categories.store') }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    <div class="mb-4">
        <label>Category Name</label>
        <input name="name" class="w-full border p-2 rounded" value="{{ old('name') }}">
        @error('name') <div class="text-red-500">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label>Description</label>
        <textarea name="description" class="w-full border p-2 rounded">{{ old('description') }}</textarea>
    </div>

    <div class="mb-4">
        <label>Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option value="Active">Active</option>
            <option value="Inactive">Inactive</option>
        </select>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Create Category</button>
</form>
@endsection
