<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Get the search and sort values from the URL
        $search = $request->input('search');

        // Set a default sort order if none is provided
        $sort = $request->input('sort', 'date_new'); 

        // Start building the query
        $query = Movie::query();

        // 1. Handle the Search
        if ($search) {
            // Add a "where" clause to filter by title
            $query->where('title', 'like', '%' . $search . '%');
        }

        // 2. Handle the Sort
        switch ($sort) {
            case 'rating_high':
                $query->orderBy('rating', 'desc');
                break;
            case 'rating_low':
                $query->orderBy('rating', 'asc');
                break;
            case 'date_old':
                $query->orderBy('created_at', 'asc');
                break;
            case 'date_new':
            default:
                $query->orderBy('created_at', 'desc');
                break;
        }

        // 3. Get the final results
        $movies = $query->get();

        // 4. Return the view, passing back all the data
        return view('movies.index', [
            'movies' => $movies,
            'search' => $search, // Pass back the search term
            'sort' => $sort,     // Pass back the current sort order
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Define a list of genres
        $genres = ['Action', 'Comedy', 'Drama', 'Horror', 'Sci-Fi', 'Thriller', 'Romance', 'Animation'];

        // Pass the genres to the view
        return view('movies.create', ['genres' => $genres]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
            'genre' => 'required|string',
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
            'poster_url' => 'nullable|url|max:255',
        ]);

        // 2. Create the movie
        Movie::create($validated);

        // 3. Redirect with a success message
        return redirect()->route('movies.index')->with('success', 'Movie review added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Movie $movie)
    {
        return view('movies.show', ['movie' => $movie]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Movie $movie)
    {
        // Define the same list of genres
        $genres = ['Action', 'Comedy', 'Drama', 'Horror', 'Sci-Fi', 'Thriller', 'Romance', 'Animation'];

        // Pass both the movie and the genres
        return view('movies.edit', ['movie' => $movie, 'genres' => $genres]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Movie $movie)
    {
        // 1. Validate the data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string',
            'genre' => 'required|string',
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
            'poster_url' => 'nullable|url|max:255',
        ]);

        // 2. Update the movie
        $movie->update($validated);

        // 3. Redirect with a success message
        return redirect()->route('movies.show', $movie)->with('success', 'Movie review updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Movie $movie)
    {
        // 1. Delete the movie
        $movie->delete();

        // 2. Redirect with a success message
        return redirect()->route('movies.index')->with('success', 'Movie review deleted successfully!');
    }
}