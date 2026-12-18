<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Movie Library' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen">
    <nav class="bg-slate-800 text-white px-6 py-4 flex justify-between items-center"> 
        <a href="{{ route('movies.index') }}" class="text-xl font-bold flex items-center gap-2">     <x-heroicon-o-film class="w-6 h-6" />Movie Library 
        </a> 
        <a href="{{ route('movies.create') }}" class="bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded flex items-center gap-2"> <x-heroicon-o-plus class="w-5 h-5" />Add Movie 
        </a> 
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-8">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>