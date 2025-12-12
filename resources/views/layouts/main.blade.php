<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Elegance | Luxury Bags')</title>
    
    {{-- Link to the custom CSS file --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}"> 
    
    {{-- Sophisticated Google Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Montserrat:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <header class="main-header">
        <div class="logo">ELEGANCE</div>
        <nav class="main-nav">
            <ul>
                {{-- Use the route helper for cleaner links in Laravel --}}
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('collection') }}">Collection</a></li>
                <li><a href="{{ route('about') }}">About Us</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
        <div class="user-actions">
            <a href="{{ route('collection') }}" class="btn-shop">Shop Now</a>
        </div>
    </header>

    <main>
        {{-- Content from specific views (home, about, etc.) will be injected here --}}
        @yield('content') 
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} ELEGANCE. All rights reserved. | Crafted with Style</p>
    </footer>

</body>
</html>