<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Reviews</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f4f4; font-family: Arial, sans-serif;">

    <nav style="background-color: #333; color: white; padding: 15px 30px; display: flex; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
        <a href="{{ route('movies.index') }}" style="text-decoration: none; color: white;">
            <span style="font-family: 'Georgia', 'Times New Roman', serif; font-size: 24px; font-weight: bold;">
                <span style="color: #4a90e2;">Movie</span>Reviews
            </span>
        </a>
        
        </nav>
    
    <hr style="display: none;"> <main style="width: 90%; max-width: 1200px; margin: 20px auto;">
        @if (session('success'))
            <div style="color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

</body>
</html>