@extends('layouts.layout')

@section('title', 'Carpet Cleaning - CleanPro')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Carpet Cleaning</h1>
            <p>Professional carpet cleaning services for a healthier home</p>
            <div class="breadcrumb-custom">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('services.all') }}">Services</a>
                <span>/</span>
                <span>Carpet Cleaning</span>
            </div>
        </div>
    </section>

    <!-- Service Content -->
    <section class="page-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&h=400&fit=crop" alt="Carpet Cleaning" class="img-fluid rounded-4" style="box-shadow: 0 20px 50px rgba(0,0,0,0.15);">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Professional <span class="text-primary-custom">Carpet</span> Cleaning</h2>
                    <p>Our carpet cleaning service uses advanced hot water extraction technology to remove deep-seated dirt, allergens, and stains from your carpets. We ensure your carpets are not only clean but also sanitized and fresh.</p>
                    <ul class="require-list mt-4">
                        <li><i class="bi bi-check-circle-fill"></i> Hot water extraction cleaning</li>
                        <li><i class="bi bi-check-circle-fill"></i> Stain and spot treatment</li>
                        <li><i class="bi bi-check-circle-fill"></i> Odor elimination</li>
                        <li><i class="bi bi-check-circle-fill"></i> Fast drying time</li>
                    </ul>
                    <button class="btn btn-primary-custom btn-lg mt-4" onclick="showSuccessToast('Thank you for your interest in Carpet Cleaning! We will contact you shortly.')">Get a Quote</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="benefits-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">Why Choose Our <span class="text-primary-custom">Carpet Cleaning</span></h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">01.</div>
                        <h4 class="benefit-title">Deep Clean</h4>
                        <p class="benefit-desc">Our equipment reaches deep into carpet fibers to extract dirt and allergens.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">02.</div>
                        <h4 class="benefit-title">Safe Products</h4>
                        <p class="benefit-desc">Eco-friendly and pet-safe cleaning solutions for your peace of mind.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">03.</div>
                        <h4 class="benefit-title">Quick Drying</h4>
                        <p class="benefit-desc">Advanced extraction leaves carpets dry within hours, not days.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">04.</div>
                        <h4 class="benefit-title">Guaranteed</h4>
                        <p class="benefit-desc">100% satisfaction guarantee on all our carpet cleaning services.</p>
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

