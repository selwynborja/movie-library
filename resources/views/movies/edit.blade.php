<x-layout title="Edit Movie">
    <h1 class="text-2xl font-bold mb-6">Edit Movie</h1>

    <form method="POST" action="{{ route('movies.update', $movie) }}"  enctype="multipart/form-data"  class="bg-white p-6 rounded-lg shadow space-y-4 max-w-xl">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Title</label>
            <input type="text" name="title" value="{{ old('title', $movie->title) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2">
            @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Director</label>
            <input type="text" name="director" value="{{ old('director', $movie->director) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2">
            @error('director') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Genre</label>
            <input type="text" name="genre" value="{{ old('genre', $movie->genre) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2">
            @error('genre') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Release Year</label>
            <input type="number" name="release_year" value="{{ old('release_year', $movie->release_year) }}"
                   class="w-full border border-gray-300 rounded px-3 py-2">
            @error('release_year') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Synopsis</label>
            <textarea name="synopsis" rows="4"
                      class="w-full border border-gray-300 rounded px-3 py-2">{{ old('synopsis', $movie->synopsis) }}</textarea>
            @error('synopsis') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div> 
            <label class="block text-sm font-medium mb-1">Upload Poster (optional)</label> 
            <input type="file" name="poster_file" accept="image/*" class="w-full border border-gray-300 rounded px-3 py-2"> @error('poster_file') 
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror 
        </div> 
        <div> 
            <label class="block text-sm font-medium mb-1">...or paste a Poster URL</label>
            <input type="text" name="poster_url" value="{{ old('poster_url', str_starts_with($movie->poster_url ?? '', 'http') ? $movie->poster_url : '') }}"
            class="w-full border border-gray-300 rounded px-3 py-2">
             @error('poster_url') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            
             @if ($movie->poster_url && ! str_starts_with($movie->poster_url, 'http'))
                <p class="text-xs text-gray-400 mt-1">Current poster is an uploaded file. Upload a new one to replace it, or paste a URL instead.</p>
            @endif
      </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Update Movie
        </button>
    </form>
</x-layout>