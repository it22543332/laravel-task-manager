@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Categories</h1>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Add Category</a>
    @endif
</div>

<table class="w-full bg-white shadow rounded">
    <thead><tr class="bg-gray-200"><th class="p-2">Name</th><th class="p-2">Description</th><th class="p-2">Status</th>@if(auth()->user()->isAdmin())<th class="p-2">Actions</th>@endif</tr></thead>
    <tbody>
        @forelse($categories as $category)
        <tr class="border-b">
            <td class="p-2">{{ $category->name }}</td>
            <td class="p-2">{{ $category->description }}</td>
            <td class="p-2">{{ $category->status }}</td>
            @if(auth()->user()->isAdmin())
            <td class="p-2">
                <a href="{{ route('categories.edit', $category->id) }}" class="bg-yellow-400 px-2 py-1 rounded">Edit</a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="bg-red-500 px-2 py-1 rounded">Delete</button>
                </form>
            </td>
            @endif
        </tr>
        @empty
        <tr><td colspan="4" class="p-4">No categories.</td></tr>
        @endforelse
    </tbody>
</table>

<div class="mt-4">
    {{ $categories->links() }}
</div>
@endsection
