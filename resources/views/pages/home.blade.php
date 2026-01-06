@extends('layouts.layout')

@section('title', 'CleanPro - Professional Cleaning Services')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            <span class="text-highlight">Premium</span> Cleaning<br>Services
                        </h1>
                        <p class="hero-subtitle">
                            Transform your space with our professional cleaning services.<br>
                            We bring excellence to every corner of your home and office.
                        </p>
                        <div class="hero-buttons">
                            <a href="{{ route('services.all') }}" class="btn btn-primary-custom btn-lg">Our Services</a>
                            <a href="#about" class="btn btn-outline-light btn-lg">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-images">
                        <div class="hero-img-wrapper">
                            <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=500&fit=crop" alt="Cleaning Services" class="hero-img hero-img-1">
                            <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=300&h=400&fit=crop" alt="Clean Home" class="hero-img hero-img-2">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-wave">
            <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 120L60 105C120 90 240 60 360 45C480 30 600 30 720 37.5C840 45 960 60 1080 67.5C1200 75 1320 75 1380 75L1440 75V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white"/>
            </svg>
        </div>
    </section>

    <!-- About Section -->
    <section class="why-essential-section" id="about">
        <div class="container">
            <div class="section-header text-center">
                <h2 class="section-title">Welcome to <span class="text-primary-custom">CleanPro</span></h2>
                <p class="section-desc">
                    At CleanPro, we're passionate about creating clean, healthy spaces for our clients. With over 25 years of experience in the industry, we've built a reputation for excellence, reliability, and attention to detail. Our team of certified professionals uses the latest techniques and eco-friendly products to deliver outstanding results every time.
                </p>
            </div>
        </div>
    </section>

    <!-- Services Preview -->
    <section class="benefits-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">Our <span class="text-primary-custom">Services</span></h2>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop" alt="Area Rug Cleaning">
                        <div class="content">
                            <h4>Area Rug Cleaning</h4>
                            <p>Expert care for your precious rugs, from Persian to modern designs.</p>
                            <a href="{{ route('services.rug-cleaning') }}" class="btn btn-primary-custom btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=300&fit=crop" alt="Carpet Cleaning">
                        <div class="content">
                            <h4>Carpet Cleaning</h4>
                            <p>Deep cleaning solutions for all types of carpeting.</p>
                            <a href="{{ route('services.carpet') }}" class="btn btn-primary-custom btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=300&fit=crop" alt="Upholstery Cleaning">
                        <div class="content">
                            <h4>Upholstery Cleaning</h4>
                            <p>Revive your furniture with our professional cleaning.</p>
                            <a href="{{ route('services.upholstery') }}" class="btn btn-primary-custom btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=400&h=300&fit=crop" alt="Blinds Cleaning">
                        <div class="content">
                            <h4>Blinds Cleaning</h4>
                            <p>Detailed cleaning for all types of window blinds.</p>
                            <a href="{{ route('services.blinds') }}" class="btn btn-primary-custom btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <h3 class="stat-number">50K+</h3>
                        <p class="stat-label">Project Finish</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <h3 class="stat-number">97%</h3>
                        <p class="stat-label">Satisfied Customers</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <h3 class="stat-number">120+</h3>
                        <p class="stat-label">Experts Team</p>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-item">
                        <h3 class="stat-number">25+</h3>
                        <p class="stat-label">Years of Experience</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section" id="quote">
        <div class="container text-center">
            <h2 class="cta-title">Ready to Experience the Difference?</h2>
            <p class="cta-desc">Get a free quote today and let us transform your space!</p>
            <button class="btn btn-light btn-lg" id="ctaBtn" onclick="showSuccessToast('Thank you! We will contact you shortly with a free quote.')">Get Free Quote</button>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    function showSuccessToast(message) {
        const toastBody = document.querySelector('#successToast .toast-body');
        toastBody.textContent = message;
        const toast = new bootstrap.Toast(document.getElementById('successToast'));
        toast.show();
    }
</script>
@endsection

