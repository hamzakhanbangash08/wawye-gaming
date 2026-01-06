@extends('layouts.layout')

@section('title', 'About Us - CleanPro')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>About Us</h1>
            <p>Learn more about our journey and commitment to excellence</p>
            <div class="breadcrumb-custom">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>About Us</span>
            </div>
        </div>
    </section>

    <!-- About Content -->
    <section class="page-content">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=600&h=400&fit=crop" alt="Our Team" class="img-fluid rounded-4" style="box-shadow: 0 20px 50px rgba(0,0,0,0.15);">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Our <span class="text-primary-custom">Story</span></h2>
                    <p>Founded in 1999, CleanPro has grown from a small local business to one of the most trusted names in professional cleaning services. Our journey began with a simple mission: to provide exceptional cleaning services that exceed our customers' expectations.</p>
                    <p>Over the years, we've invested in the latest technology, trained our team in cutting-edge techniques, and developed eco-friendly cleaning solutions that are safe for families and the environment.</p>
                    <p>Today, we're proud to have served over 50,000 satisfied customers and continue to uphold the same values that started our journey: integrity, excellence, and customer satisfaction.</p>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="benefit-card text-center">
                        <div class="benefit-number"><i class="bi bi-trophy" style="color: var(--button-color); font-size: 3rem;"></i></div>
                        <h4 class="benefit-title">Our Mission</h4>
                        <p class="benefit-desc">To deliver exceptional cleaning services that transform spaces and improve lives, while maintaining the highest standards of quality and sustainability.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="benefit-card text-center">
                        <div class="benefit-number"><i class="bi bi-eye" style="color: var(--button-color); font-size: 3rem;"></i></div>
                        <h4 class="benefit-title">Our Vision</h4>
                        <p class="benefit-desc">To be the leading cleaning service provider, recognized for innovation, reliability, and our commitment to creating healthier environments.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="benefit-card text-center">
                        <div class="benefit-number"><i class="bi bi-heart" style="color: var(--button-color); font-size: 3rem;"></i></div>
                        <h4 class="benefit-title">Our Values</h4>
                        <p class="benefit-desc">Integrity, Excellence, Innovation, Customer Focus, and Environmental Responsibility guide everything we do.</p>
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
@endsection

