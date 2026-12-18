<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::latest()->paginate(12);

        return view('movies.index', compact('movies'));
    }

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'release_year' => 'required|integer|min:1888|max:' . (date('Y') + 1),
            'synopsis' => 'nullable|string',
            'poster_file' => 'nullable|image|max:2048', 'poster_url' => 'nullable|url',
        ]);

        if ($request->hasFile('poster_file')) { 
            $validated['poster_url'] = $request->file('poster_file')->store('posters', 'public');
        }

        Movie::create($validated);

        return redirect()->route('movies.index')->with('success', 'Movie added!');
    }

    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'release_year' => 'required|integer|min:1888|max:' . (date('Y') + 1),
            'synopsis' => 'nullable|string',
            'poster_file' => 'nullable|image|max:2048', 'poster_url' => 'nullable|url',
        ]);

        if ($request->hasFile('poster_file')) { 
            $validated['poster_url'] = $request->file('poster_file')->store('posters', 'public');
        }
        
        $movie->update($validated);

        return redirect()->route('movies.show', $movie)->with('success', 'Movie updated!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();

        return redirect()->route('movies.index')->with('success', 'Movie deleted!');
    }
}