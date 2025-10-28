@extends('layouts.app')

@section('content')
    <h1 style="text-align: center;">All Movie Reviews</h1>

    <div style="background-color: #ffffff; padding: 20px; border: 1px solid #ddd; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
        <form action="{{ route('movies.index') }}" method="GET">
            <div style="display: flex; gap: 15px; align-items: flex-end;">
                <div style="flex: 3;">
                    <label for="search" style="font-weight: bold; display: block; margin-bottom: 5px;">Search by Title</label>
                    <input type="text" name="search" id="search" placeholder="Search for a movie..." 
                           value="{{ $search }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                </div>
                
                <div style="flex: 2;">
                    <label for="sort" style="font-weight: bold; display: block; margin-bottom: 5px;">Sort by</label>
                    <select name="sort" id="sort" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                        <option value="date_new" {{ $sort == 'date_new' ? 'selected' : '' }}>Date (Newest First)</option>
                        <option value="date_old" {{ $sort == 'date_old' ? 'selected' : '' }}>Date (Oldest First)</option>
                        <option value="rating_high" {{ $sort == 'rating_high' ? 'selected' : '' }}>Rating (Highest First)</option>
                        <option value="rating_low" {{ $sort == 'rating_low' ? 'selected' : '' }}>Rating (Lowest First)</option>
                    </select>
                </div>

                <div>
                    <button type="submit" style="background-color: #007bff; color: white; padding: 8px 15px; border: none; border-radius: 4px; cursor: pointer; height: 35px;">Apply</button>
                </div>
            </div>
        </form>
    </div>

    <div style="text-align: center; margin-bottom: 25px;">
        <a href="{{ route('movies.create') }}" style="background-color: #007bff; color: white; padding: 12px 25px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 16px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            + Add New Review
        </a>
    </div>


    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;">

        @forelse ($movies as $movie)
            <div style="background-color: #ffffff; border: 1px solid #ccc; border-radius: 8px; padding: 10px; width: 240px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; flex-direction: column;">
                
                @if ($movie->poster_url)
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }} Poster" style="width: 100%; height: auto; border-radius: 4px; margin-bottom: 10px;">
                @else
                    <div style="width: 100%; height: 150px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 4px; margin-bottom: 10px;">
                        <span style="color: #999;">No Poster</span>
                    </div>
                @endif
                
                <h2 style="margin-top: 0; font-size: 1.1rem;">{{ $movie->title }} ({{ $movie->release_year }})</h2>
                
                <p style="margin: 0; padding: 0; font-size: 0.85rem;"><small><strong>Genre:</strong> {{ $movie->genre }}</small></p>
    
                <div style="font-size: 0.85rem;">
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $movie->rating)
                            <span>★</span>
                        @else
                            <span>☆</span>
                        @endif
                    @endfor
                    <span>({{ $movie->rating }}/5)</span>
                </div>
    
                <p style="flex-grow: 1; font-size: 0.85rem; color: #333;">{{ \Illuminate\Support\Str::limit($movie->review, 80, '...') }}</p>
                <br>
                <a href="{{ route('movies.show', $movie) }}" style="text-decoration: none; color: #007bff; font-weight: bold; font-size: 0.85rem;">Read Full Review &rarr;</a>
            </div>
        @empty
            <div style="width: 100%; text-align: center; padding: 20px;">
                <p>No movie reviews found. Try adjusting your search.</p>
            </div>
        @endforelse

    </div>
@endsection