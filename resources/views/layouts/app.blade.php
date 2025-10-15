<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen">
<nav class="bg-blue-600 p-4 text-white">
    <div class="container mx-auto flex justify-between items-center">
        <a href="{{ route('tasks.index') }}" class="font-bold">Task Manager</a>

        <div class="flex items-center gap-4">
            <a href="{{ route('tasks.index') }}">Tasks</a>
            <a href="{{ route('categories.index') }}">Categories</a>

            @auth
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="underline">Logout</button>
            </form>
            @endauth
        </div>
    </div>
</nav>

<div class="container mx-auto p-6">
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>

