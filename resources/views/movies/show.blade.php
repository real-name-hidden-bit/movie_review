@extends('layouts.app')

@section('content')
    <div style="max-width: 800px; margin: 20px auto; padding: 30px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); background-color: #ffffff;">

        <div style="display: flex; gap: 30px;">
            
            <div style="flex-shrink: 0;">
                @if ($movie->poster_url)
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }} Poster" style="width: 300px; height: auto; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                @else
                    <div style="width: 300px; height: 450px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 8px;">
                        <span style="color: #999;">No Poster</span>
                    </div>
                @endif
            </div>

            <div style="flex-grow: 1;">
                <h1 style="margin-top: 0;">{{ $movie->title }} ({{ $movie->release_year }})</h1>
                
                <p style="font-size: 1.1em; margin: 10px 0;"><strong>Genre:</strong> {{ $movie->genre }}</p>

                <div style="margin-bottom: 20px;">
                    @for ($i = 1; $i <= 5; $i++)
                        <span style="font-size: 30px; color: {{ $i <= $movie->rating ? '#f39c12' : '#ccc' }};">★</span>
                    @endfor
                    <span style="font-size: 1.2em; vertical-align: middle; margin-left: 10px;">({{ $movie->rating }}/5)</span>
                </div>

                <p style="color: #555; font-size: 0.9em; border-bottom: 1px solid #eee; padding-bottom: 10px;">
                    <small>Reviewed on: {{ $movie->created_at->format('F j, Y') }}</small>
                </p>

                <div style="margin-top: 20px; font-size: 1.1em; line-height: 1.6;">
                    <p>{!! nl2br(e($movie->review)) !!}</p>
                </div>
            </div>
        </div>

        <hr style="margin-top: 30px; border: 0; border-top: 1px solid #eee;">

        <div style="margin-top: 20px; display: flex; justify-content: space-between; align-items: center;">
            <a href="{{ route('movies.index') }}" style="text-decoration: none; color: #555; font-weight: bold;">&larr; Back to all reviews</a>

            <div style="display: flex; gap: 10px;">
                <a href="{{ route('movies.edit', $movie) }}" style="background-color: #ffc107; color: #333; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: bold;">
                    Edit
                </a>

                <form action="{{ route('movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background-color: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 14px;">
                        Delete
                    </button>
                </form>
            </div>
        </div>

    </div>
@endsection