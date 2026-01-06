@extends('layouts.layout')

@section('title', 'Blinds Cleaning - CleanPro')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Blinds Cleaning</h1>
            <p>Professional cleaning for all types of window blinds</p>
            <div class="breadcrumb-custom">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('services.all') }}">Services</a>
                <span>/</span>
                <span>Blinds Cleaning</span>
            </div>
        </div>
    </section>

    <!-- Service Content -->
    <section class="page-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=600&h=400&fit=crop" alt="Blinds Cleaning" class="img-fluid rounded-4" style="box-shadow: 0 20px 50px rgba(0,0,0,0.15);">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Expert <span class="text-primary-custom">Blinds</span> Cleaning</h2>
                    <p>Blinds collect dust, allergens, and grime over time. Our professional blinds cleaning service restores their appearance and improves your indoor air quality. We handle all types including wood, vinyl, and fabric blinds.</p>
                    <ul class="require-list mt-4">
                        <li><i class="bi bi-check-circle-fill"></i> All blind types welcome</li>
                        <li><i class="bi bi-check-circle-fill"></i> Ultrasonic cleaning available</li>
                        <li><i class="bi bi-check-circle-fill"></i> In-home or pickup service</li>
                        <li><i class="bi bi-check-circle-fill"></i> Same-day service available</li>
                    </ul>
                    <button class="btn btn-primary-custom btn-lg mt-4" onclick="showSuccessToast('Thank you for your interest in Blinds Cleaning! We will contact you shortly.')">Get a Quote</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="benefits-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">Why Choose Our <span class="text-primary-custom">Blinds Cleaning</span></h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">01.</div>
                        <h4 class="benefit-title">All Types</h4>
                        <p class="benefit-desc">We clean wood, faux wood, vinyl, aluminum, and fabric blinds.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">02.</div>
                        <h4 class="benefit-title">Ultrasonic</h4>
                        <p class="benefit-desc">Advanced ultrasonic cleaning for the deepest clean possible.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">03.</div>
                        <h4 class="benefit-title">Convenient</h4>
                        <p class="benefit-desc">We offer pickup and delivery or in-home cleaning services.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">04.</div>
                        <h4 class="benefit-title">Fast Service</h4>
                        <p class="benefit-desc">Same-day service available for urgent cleaning needs.</p>
                    </div>
                </div>
            </div>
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

