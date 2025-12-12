@extends('layouts.main')

@section('title', 'Collection - Timeless Style')

@section('content')

<section class="page-header" style="background:#ffffff; padding: 60px 5%; text-align: center;">
    <h1 style="color: #1a1a1a; font-family: 'Playfair Display', serif; font-size: 3em; margin-bottom: 10px;">All Bags Collection</h1>
    <p style="color: #f7a6b0; font-size: 1.2em;">Explore our curated selection of handcrafted bags. Elegant, modern, and timeless.</p>
</section>

<section class="featured-products" style="padding: 50px 5%; background:#ffffff;">
    @php
        $products = [
            ['name'=>'Onyx Shoulder','desc'=>'Sleek shoulder bag for everyday elegance.','price'=>'610','img'=>'onyx-shoulder.jpg'],
            ['name'=>'City Backpack','desc'=>'Versatile backpack crafted for comfort.','price'=>'420','img'=>'city-backpack.jpg'],
            ['name'=>'Dusty Pink Tote','desc'=>'Soft pastel tote for lightweight carrying.','price'=>'350','img'=>'dusty-pink.jpg'],
            ['name'=>'Blush Satchel','desc'=>'Compact satchel with a modern touch.','price'=>'450','img'=>'blush-satchel.jpg'],
            ['name'=>'Midnight Clutch','desc'=>'Small clutch perfect for evenings out.','price'=>'299','img'=>'midnight-clutch.jpg'],
            ['name'=>'Phantom Tote','desc'=>'Large tote for daily essentials and style.','price'=>'520','img'=>'phantom-tote.jpg'],
            ['name'=>'Elegant Crossbody','desc'=>'Slim crossbody with adjustable strap.','price'=>'380','img'=>'elegant-crossbody.jpg'],
            ['name'=>'Vintage Handbag','desc'=>'Classic design with premium leather.','price'=>'650','img'=>'vintage-handbag.jpg'],
        ];
    @endphp

    <div class="product-grid">
        @foreach($products as $product)
            <div class="product-card">
                <div class="product-image">
                    <img src="{{ asset('image/product/' . $product['img']) }}" alt="{{ $product['name'] }}">
                </div>
                <div class="product-info">
                    <h3>{{ $product['name'] }}</h3>
                    <p class="desc">{{ $product['desc'] }}</p>
                    <p class="price">${{ $product['price'] }}</p>
                    <div class="btn-actions">
                        <a href="#" class="btn btn-secondary">Add to Cart</a>
                        <a href="#" class="btn btn-primary">Buy Now</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

@endsection

@push('styles')
<style>
/* --- Product Grid --- */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

/* --- Product Card --- */
.product-card {
    background-color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    display: flex;
    flex-direction: column;
}

.product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
}

/* --- Product Image (Square) --- */
.product-image {
    width: 100%;
    aspect-ratio: 1 / 1; /* keeps image perfectly square */
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* cover entire square without stretching */
    transition: transform 0.3s ease;
}

.product-card:hover .product-image img {
    transform: scale(1.05); /* subtle zoom on hover */
}

/* --- Product Info --- */
.product-info {
    padding: 15px 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.product-info h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.5em;
    margin-bottom: 10px;
    color: #1a1a1a;
    text-align: center;
}

.product-info p.desc {
    font-size: 0.95em;
    color: #555;
    margin-bottom: 10px;
    text-align: center;
    flex-grow: 1;
}

.product-info p.price {
    font-family: 'Playfair Display', serif;
    font-size: 1.3em;
    font-weight: 700;
    color: #f7a6b0;
    text-align: center;
    margin-bottom: 15px;
}

/* --- Buttons --- */
.btn-actions {
    display: flex;
    gap: 10px;
}

.btn-actions .btn {
    flex: 1;
    padding: 10px;
    text-align: center;
    text-transform: uppercase;
    font-weight: 600;
    border-radius: 3px;
    cursor: pointer;
    border: 2px solid #f7a6b0;
    transition: all 0.3s ease;
}

.btn-secondary {
    background-color: transparent;
    color: #1a1a1a;
}

.btn-secondary:hover {
    background-color: #1a1a1a;
    color: #fff;
}

.btn-primary {
    background-color: #f7a6b0;
    color: #1a1a1a;
}

.btn-primary:hover {
    background-color: #1a1a1a;
    color: #f7a6b0;
}

/* --- Responsive --- */
@media (max-width: 768px) {
    .product-image {
        height: auto;
    }
    .btn-actions {
        flex-direction: column;
    }
}
</style>
@endpush
