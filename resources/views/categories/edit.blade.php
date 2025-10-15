@extends('layouts.app')

@section('content')
<h2 class="text-xl font-bold mb-4">Edit Category</h2>

<form action="{{ route('categories.update', $category->id) }}" method="POST" class="bg-white p-6 rounded shadow">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label>Category Name</label>
        <input name="name" class="w-full border p-2 rounded" value="{{ old('name',$category->name) }}">
        @error('name') <div class="text-red-500">{{ $message }}</div> @enderror
    </div>

    <div class="mb-4">
        <label>Description</label>
        <textarea name="description" class="w-full border p-2 rounded">{{ old('description',$category->description) }}</textarea>
    </div>

    <div class="mb-4">
        <label>Status</label>
        <select name="status" class="w-full border p-2 rounded">
            <option value="Active" @if($category->status=='Active') selected @endif>Active</option>
            <option value="Inactive" @if($category->status=='Inactive') selected @endif>Inactive</option>
        </select>
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">Update Category</button>
</form>
@endsection
