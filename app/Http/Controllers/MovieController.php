<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $query = Movie::with('genre');
        
        if ($request->filled('search')) {
            $query->where(function($q) {
                $q->where('title', 'like', '%'.request('search').'%')
                  ->orWhere('director', 'like', '%'.request('search').'%');
            });
        }
        
        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }
        
        $movies = $query->orderBy('title', 'asc')->paginate(4);
        $genres = Genre::all();
        
        return view('movies.index', compact('movies', 'genres'));
    }

    public function show(Movie $movie)
    {
        return view('movies.show', compact('movie'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('movies.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'director'    => 'required|string|max:255',
            'year'        => 'required|integer|min:1888|max:2100',
            'genre_id'    => 'required|exists:genres,id',
            'is_featured' => 'required|boolean',
            'description' => 'nullable|string|max:1000',
        ]);

        Movie::create($validated);

        return redirect()->route('movies.index')
            ->with('success', 'Movie added successfully!');
    }

    public function edit(Movie $movie)
    {
        $genres = Genre::all();
        return view('movies.edit', compact('movie', 'genres'));
    }

    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'director'    => 'required|string|max:255',
            'year'        => 'required|integer|min:1888|max:2100',
            'genre_id'    => 'required|exists:genres,id',
            'is_featured' => 'required|boolean',
            'description' => 'nullable|string|max:1000',
        ]);

        $movie->update($validated);

        return redirect()->route('movies.index')
            ->with('success', 'Movie updated successfully!');
    }

    public function destroy(Movie $movie)
    {
        $movie->delete();
        return redirect()->route('movies.index')
            ->with('success', 'Movie deleted successfully!');
    }
}
