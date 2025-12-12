@extends('layouts.main')

@section('title', 'Home - Timeless Style')

@section('content')

{{-- --- HERO SECTION (Aesthetic Black Background) --- --}}
<section class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Timeless Style, Modern Grace.</h1>
        <p class="hero-subtitle">Discover the exclusive Black & Blush collection. Handcrafted for the sophisticated you.</p>
        <a href="{{ route('collection') }}" class="btn-primary">View Collection</a>
    </div>
</section>

{{-- --- FEATURED PRODUCTS SECTION --- --}}
<section class="featured-products container">
    <h2 class="section-title">Featured Bags</h2>
    <div class="product-grid">
        {{-- Unique Product Cards --}}
        <div class="product-card">
            <img src="{{ asset('image/product/midnight-horizon tote.jpg') }}" alt="Midnight Horizon Tote">
            <h3>midnight horizon tote</h3>
            <p class="price">$299</p>
            <a href="#" class="btn-secondary">Details</a>
        </div>

       <div class="product-card">
    <img src="{{ asset('image/product/Classic-Jet Tote.jpg') }}" alt="Classic Jet Tote">
    <h3>The Velvet Dawn</h3>
    <p class="price">$450</p>
    <a href="#" class="btn-secondary">Details</a>
</div>

<div class="product-card">
    <img src="{{ asset('image/product/Noir-Voyage.jpg') }}" alt="Noir Voyager">
    <h3>Noir Voyager</h3>
    <p class="price">$520</p>
    <a href="#" class="btn-secondary">Details</a>
</div>

<div class="product-card">
    <img src="{{ asset('image/product/emerald-tote.jpg') }}" alt="Emerald Tote">
    <h3>The Enchanted Verde</h3>
    <p class="price">$600</p>
    <a href="#" class="btn-secondary">Details</a>
</div>

    </div>
</section>

{{-- --- CTA SECTION (Pink Accent) --- --}}
<section class="cta-section">
    <h2>Luxury Redefined.</h2>
    <p>Sign up for 10% off your first purchase and exclusive updates.</p>
    <form class="subscribe-form">
        <input type="email" placeholder="Your Elegant Email Address" required>
        <button type="submit" class="btn-primary">Subscribe</button>
    </form>
</section>

{{-- ===== Styles ===== --}}
<style>
/* ===== Container ===== */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ===== Hero Section ===== */
.hero-section {
    background-color: #111;
    color: #fff;
    text-align: center;
    padding: 100px 20px;
}

.hero-title {
    font-size: 3rem;
    margin-bottom: 20px;
}

.hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 30px;
}

.btn-primary {
    background-color: #e91e63;
    color: #fff;
    padding: 12px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s;
}

.btn-primary:hover {
    background-color: #d81b60;
}

/* ===== Featured Products Grid ===== */
.section-title {
    text-align: center;
    font-size: 2rem;
    margin-bottom: 40px;
}

.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 30px;
}

.product-card {
    background-color: #fff;
    border-radius: 12px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    transition: transform 0.3s, box-shadow 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.product-card img {
    width: 100%;
    max-width: 220px;
    height: auto;
    margin-bottom: 15px;
    border-radius: 8px;
}

.product-card h3 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #333;
}

.product-card .price {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 15px;
}

.btn-secondary {
    display: inline-block;
    padding: 8px 20px;
    background-color: #eee;
    color: #333;
    text-decoration: none;
    border-radius: 6px;
    transition: background-color 0.3s;
}

.btn-secondary:hover {
    background-color: #ddd;
}

/* ===== CTA Section ===== */
.cta-section {
    background-color: #fce4ec;
    text-align: center;
    padding: 60px 20px;
}

.subscribe-form input[type="email"] {
    padding: 12px 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-right: 10px;
    width: 250px;
}

.subscribe-form button {
    padding: 12px 25px;
    border-radius: 8px;
    border: none;
    background-color: #e91e63;
    color: #fff;
    font-weight: 600;
}

.subscribe-form button:hover {
    background-color: #d81b60;
}

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .subscribe-form input[type="email"] {
        width: 100%;
        margin-bottom: 10px;
    }
    .subscribe-form button {
        width: 100%;
    }
}
</style>

@endsection
