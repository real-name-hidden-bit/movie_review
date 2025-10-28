@extends('layouts.app')

@section('content')
    <div style="max-width: 600px; margin: 20px auto; padding: 25px; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); background-color: #ffffff;">

        <h1 style="margin-top: 0; text-align: center;">Add a New Movie Review</h1>

        <form action="{{ route('movies.store') }}" method="POST">
            @csrf 

            <div style="margin-bottom: 15px;">
                <label for="title" style="display: block; margin-bottom: 5px; font-weight: bold;">Movie Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                @error('title')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="margin-bottom: 15px;">
                <label for="poster_url" style="display: block; margin-bottom: 5px; font-weight: bold;">Movie Poster URL (Optional)</label>
                <input type="text" name="poster_url" id="poster_url" value="{{ old('poster_url') }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                @error('poster_url')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="display: flex; gap: 20px; margin-bottom: 15px;">
                <div style="flex: 1;">
                    <label for="rating" style="display: block; margin-bottom: 5px; font-weight: bold;">Rating (1-5)</label>
                    <select name="rating" id="rating" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                        <option value="">Select a rating</option>
                        <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 Star</option>
                        <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 Stars</option>
                        <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 Stars</option>
                        <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 Stars</option>
                        <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 Stars</option>
                    </select>
                    @error('rating')
                        <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div style="flex: 1;">
                    <label for="genre" style="display: block; margin-bottom: 5px; font-weight: bold;">Genre</label>
                    <select name="genre" id="genre" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                        <option value="">Select a genre</option>
                        @foreach ($genres as $genre)
                            <option value="{{ $genre }}" {{ old('genre') == $genre ? 'selected' : '' }}>
                                {{ $genre }}
                            </option>
                        @endforeach
                    </select>
                    @error('genre')
                        <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="release_year" style="display: block; margin-bottom: 5px; font-weight: bold;">Release Year</label>
                <select name="release_year" id="release_year" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
                    <option value="">Select a year</option>
                    @for ($year = date('Y'); $year >= 1950; $year--)
                        <option value="{{ $year }}" {{ old('release_year') == $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endfor
                </select>
                @error('release_year')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label for="review" style="display: block; margin-bottom: 5px; font-weight: bold;">Review</label>
                <textarea name="review" id="review" rows="5" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">{{ old('review') }}</textarea>
                
                <div style="text-align: right; font-size: 0.9em; color: #555; margin-top: 5px;">
                    <span id="charCount">0</span> characters
                </div>
                
                @error('review')
                    <div style="color: red; font-size: 0.9em; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="text-align: right;">
                <a href="{{ route('movies.index') }}" style="text-decoration: none; color: #555; margin-right: 15px;">Cancel</a>
                <button type="submit" style="background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Save Review</button>
            </div>
        </form>
    </div>

    <script>
        // Get the elements
        const reviewText = document.getElementById('review');
        const charCount = document.getElementById('charCount');

        // Function to update the count
        function updateCount() {
            const currentLength = reviewText.value.length;
            charCount.textContent = currentLength;
        }

        // Add an event listener that fires every time the user types, pastes, or cuts
        reviewText.addEventListener('input', updateCount);

        // Run the function once on page load to count any 'old' data
        updateCount();
    </script>
@endsection