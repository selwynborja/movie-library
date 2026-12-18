<x-layout :title="$movie->title">
    <div class="bg-white rounded-lg shadow p-6 max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold">{{ $movie->title }}</h1>
        <p class="text-gray-500 mt-1">{{ $movie->release_year }} · {{ $movie->genre }}</p>
        <p class="mt-2"><span class="font-medium">Director:</span> {{ $movie->director }}</p>

        @if ($movie->poster)
          <img src="{{ $movie->poster }}" alt="{{ $movie->title }} poster" class="mt-4 rounded max-w-xs mx-auto block">
        @endif

        @if ($movie->synopsis)
            <p class="mt-4 text-gray-700">{{ $movie->synopsis }}</p>
        @endif

        <div class="mt-6 flex gap-3">
             <a href="{{ route('movies.edit', $movie) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded flex items-center gap-2"> <x-heroicon-o-pencil-square class="w-5 h-5" />Edit 
            </a> 

            <form method="POST" action="{{ route('movies.destroy', $movie) }}" onsubmit="return confirm('Delete this movie?')"> @csrf @method('DELETE') 
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded flex items-center gap-2"> <x-heroicon-o-trash class="w-5 h-5" /> Delete </button> 
            </form> 
            
            <a href="{{ route('movies.index') }}" class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded flex items-center gap-2"> <x-heroicon-o-arrow-left class="w-5 h-5" />Back to list 
            </a>
    </div>
</x-layout>