<!DOCTYPE html>
<html lang="en">

<head>

    <style>
        body {
            color: #222 !important;
        }

        label {
            color: #000 !important;
            font-weight: 600;
        }

        input,
        textarea,
        select {
            color: #000 !important;
            background-color: #fff !important;
            border: 1px solid #555 !important;
        }
    </style>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Task Manager</title>
    @vite('resources/css/app.css')
</head>

<body class="font-sans antialiased transition-colors" :class="{ 'dark': dark }" x-data="{ dark: localStorage.getItem('dark') === '1' }"
    x-init="$watch('dark', val => localStorage.setItem('dark', val ? '1' : '0'))">
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
        @include('layouts.navigation') {{-- keep your navigation --}}
        @isset($header)
            <header class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset
        <main class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                @if (session('success'))
                    <div class="mb-4 px-4 py-2 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
                @endif
                @yield('content')

            </div>
        </main>
    </div>
</body>

</html>
