@extends('layouts.main')

@section('title', 'About Us - Our Story')

@section('content')

<!-- ===== Page Header ===== -->
<section class="page-header black-bg">
    <div class="container">
        <h1 class="page-title">Crafted for Legacy, Not Trend.</h1>
        <p class="page-subtitle">Our mission is to blend timeless European craftsmanship with modern, sophisticated design.</p>
    </div>
</section>

<!-- ===== About Story Section ===== -->
<section class="content-section about-story container">
    <h2 class="section-title">The Elegance Story</h2>
    <p class="section-text">
        Founded in 2015, Elegance was born from a simple desire: to create bags that are as durable as they are beautiful. 
        Our signature Black & Blush theme represents the contrast of strength and delicate grace that every woman embodies. 
        Each piece is hand-stitched by master artisans using ethically sourced Italian leather.
    </p>

    <!-- ===== Stats Boxes ===== -->
    <div class="about-stats">
        <div class="stat-box">
            <h3>10+</h3>
            <p>Years of Craftsmanship</p>
        </div>
        <div class="stat-box">
            <h3>100%</h3>
            <p>Italian Leather</p>
        </div>
        <div class="stat-box">
            <h3>Artisan</h3>
            <p>Hand-Stitched Quality</p>
        </div>
    </div>
</section>

<!-- ===== Embedded Styles ===== -->
<style>
/* ===== Container ===== */
.container {
    max-width: 1100px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ===== Page Header ===== */
.page-header {
    background-color: #111; /* dark background */
    padding: 80px 0;
    text-align: center;
    color: #fff;
}

.page-header .page-title {
    font-size: 2.8rem;
    margin-bottom: 15px;
    font-weight: 700;
}

.page-header .page-subtitle {
    font-size: 1.2rem;
    color: #ccc;
}

/* ===== Content Section ===== */
.content-section {
    padding: 60px 0;
    text-align: center;
}

.section-title {
    font-size: 2rem;
    margin-bottom: 20px;
    color: #333;
}

.section-text {
    font-size: 1.1rem;
    color: #555;
    line-height: 1.8;
    max-width: 800px;
    margin: 0 auto 50px auto;
}

/* ===== Stats Boxes ===== */
.about-stats {
    display: flex;
    justify-content: center;
    gap: 50px;
    flex-wrap: wrap;
}

.stat-box {
    background-color: #f8f8f8;
    padding: 30px 25px;
    border-radius: 12px;
    min-width: 150px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.stat-box:hover {
    transform: translateY(-5px);
}

.stat-box h3 {
    font-size: 2rem;
    color: #e91e63; /* pink accent */
    margin-bottom: 10px;
}

.stat-box p {
    font-size: 1rem;
    color: #666;
}
</style>

@endsection
