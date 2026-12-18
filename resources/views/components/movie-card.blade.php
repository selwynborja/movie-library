@props(['movie'])

<a href="{{ route('movies.show', $movie) }}"
   {{ $attributes->merge(['class' => 'block bg-gray-900 rounded-xl overflow-hidden shadow-lg hover:scale-[1.02] transition-transform']) }}>

    <div class="aspect-3/3 w-full bg-gray-800">
       @if ($movie->poster) 
            <img src="{{ $movie->poster }}" alt="{{ $movie->title }}" class="w-full h-full object-cover"> @else 
            <div class="w-full h-full flex items-center justify-center text-gray-500"> <x-heroicon-o-film class="w-12 h-12" /> 
        </div> 
    @endif


    </div>

    <div class="p-3">
        <h3 class="text-white font-extrabold text-base leading-tight truncate">{{ $movie->title }}</h3>
        <p class="text-gray-400 text-xs mt-1">{{ $movie->genre }} · {{ $movie->release_year }}</p>
    </div>
</a>