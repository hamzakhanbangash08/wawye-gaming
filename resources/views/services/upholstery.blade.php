@extends('layouts.layout')

@section('title', 'Upholstery Cleaning - CleanPro')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Upholstery Cleaning</h1>
            <p>Revive your furniture with professional upholstery cleaning</p>
            <div class="breadcrumb-custom">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('services.all') }}">Services</a>
                <span>/</span>
                <span>Upholstery Cleaning</span>
            </div>
        </div>
    </section>

    <!-- Service Content -->
    <section class="page-content">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=600&h=400&fit=crop" alt="Upholstery Cleaning" class="img-fluid rounded-4" style="box-shadow: 0 20px 50px rgba(0,0,0,0.15);">
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title mb-4">Expert <span class="text-primary-custom">Upholstery</span> Cleaning</h2>
                    <p>Our upholstery cleaning service restores the beauty and freshness of your furniture. Whether it's a cherished antique sofa or modern sectional, we have the expertise to clean it safely and effectively.</p>
                    <ul class="require-list mt-4">
                        <li><i class="bi bi-check-circle-fill"></i> Safe for all fabric types</li>
                        <li><i class="bi bi-check-circle-fill"></i> Leather cleaning available</li>
                        <li><i class="bi bi-check-circle-fill"></i> Stain protection treatment</li>
                        <li><i class="bi bi-check-circle-fill"></i> Deodorizing included</li>
                    </ul>
                    <button class="btn btn-primary-custom btn-lg mt-4" onclick="showSuccessToast('Thank you for your interest in Upholstery Cleaning! We will contact you shortly.')">Get a Quote</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="benefits-section">
        <div class="container">
            <h2 class="section-title text-center mb-5">Why Choose Our <span class="text-primary-custom">Upholstery Cleaning</span></h2>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">01.</div>
                        <h4 class="benefit-title">Fabric Expert</h4>
                        <p class="benefit-desc">Our team is trained to handle all types of upholstery fabrics safely.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">02.</div>
                        <h4 class="benefit-title">Deep Extraction</h4>
                        <p class="benefit-desc">Remove deeply embedded dirt, dust mites, and allergens.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">03.</div>
                        <h4 class="benefit-title">Color Restore</h4>
                        <p class="benefit-desc">Bring back the original vibrancy and color of your furniture.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="benefit-card">
                        <div class="benefit-number">04.</div>
                        <h4 class="benefit-title">Protection</h4>
                        <p class="benefit-desc">Optional fabric protection to guard against future stains.</p>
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

