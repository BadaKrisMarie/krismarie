@extends('layouts.main')

@section('title', 'Contact Us - Get in Touch')

@section('content')

<!-- ===== Page Header ===== -->
<section class="page-header pink-bg">
    <div class="container">
        <h1 class="page-title">We'd Love to Hear From You</h1>
        <p>For custom orders, press inquiries, or general questions, please reach out.</p>
    </div>
</section>

<!-- ===== Contact Section ===== -->
<section class="content-section contact-details container">
    <h2 class="section-title">Send a Message</h2>
    <form class="contact-form">
        <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" placeholder="Enter your name" required>
        </div>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" placeholder="Enter your email" required>
        </div>
        <div class="form-group">
            <label for="message">Your Message</label>
            <textarea id="message" rows="6" placeholder="Write your message here..." required></textarea>
        </div>
        <button type="submit" class="btn-primary">Send to Elegance</button>
    </form>

    <div class="contact-info">
        <h3>Other Ways to Connect</h3>
        <p><strong>Email:</strong> <a href="mailto:service@elegancebags.com">service@elegancebags.com</a></p>
        <p><strong>Phone:</strong> +1 (555) 555-ELEG</p>
        <p><strong>Studio:</strong> 45 Luxury Lane, Fashion District, CA 90210</p>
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
    background-color: #e91e63; /* pink background */
    padding: 80px 0;
    text-align: center;
    color: #fff;
}

.page-header .page-title {
    font-size: 2.8rem;
    margin-bottom: 15px;
    font-weight: 700;
}

.page-header p {
    font-size: 1.2rem;
    color: #fff;
}

/* ===== Contact Section ===== */
.content-section {
    padding: 60px 0;
    text-align: center;
}

.section-title {
    font-size: 2rem;
    margin-bottom: 30px;
    color: #333;
}

/* ===== Form Styling ===== */
.contact-form {
    max-width: 600px;
    margin: 0 auto 50px auto;
    text-align: left;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #555;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #e91e63;
    outline: none;
}

.btn-primary {
    display: inline-block;
    background-color: #e91e63;
    color: #fff;
    padding: 12px 30px;
    font-size: 1rem;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-primary:hover {
    background-color: #d81b60;
}

/* ===== Contact Info ===== */
.contact-info {
    max-width: 600px;
    margin: 0 auto;
    text-align: left;
    background-color: #f8f8f8;
    padding: 30px 25px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}

.contact-info h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #333;
}

.contact-info p {
    font-size: 1rem;
    color: #555;
    margin-bottom: 10px;
}

.contact-info a {
    color: #e91e63;
    text-decoration: none;
}

.contact-info a:hover {
    text-decoration: underline;
}
</style>

@endsection
