<x-layout title="All Movies">
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach ($movies as $movie)
            <x-movie-card :movie="$movie" />
        @endforeach
    </div>

    <div class="mt-8">
        {{ $movies->links() }}
    </div>
</x-layout>