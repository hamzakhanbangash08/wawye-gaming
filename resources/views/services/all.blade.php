@extends('layouts.layout')

@section('title', 'Our Services - CleanPro')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Our Services</h1>
            <p>Professional cleaning solutions for every need</p>
            <div class="breadcrumb-custom">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Services</span>
            </div>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="page-content">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop" alt="Area Rug Cleaning">
                        <div class="content">
                            <h4>Area Rug Cleaning</h4>
                            <p>Expert care for your precious rugs, from Persian to modern designs. We handle delicate fabrics with the utmost care.</p>
                            <a href="{{ route('services.rug-cleaning') }}" class="btn btn-primary-custom">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=400&h=300&fit=crop" alt="Carpet Cleaning">
                        <div class="content">
                            <h4>Carpet Cleaning</h4>
                            <p>Deep cleaning solutions for all types of carpeting. Remove stubborn stains, odors, and allergens effectively.</p>
                            <a href="{{ route('services.carpet') }}" class="btn btn-primary-custom">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=300&fit=crop" alt="Upholstery Cleaning">
                        <div class="content">
                            <h4>Upholstery Cleaning</h4>
                            <p>Revive your furniture with our professional cleaning services. Safe for all fabric types including leather.</p>
                            <a href="{{ route('services.upholstery') }}" class="btn btn-primary-custom">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1513694203232-719a280e022f?w=400&h=300&fit=crop" alt="Blinds Cleaning">
                        <div class="content">
                            <h4>Blinds Cleaning</h4>
                            <p>Detailed cleaning for all types of window blinds. Remove dust, allergens, and grime from every slat.</p>
                            <a href="{{ route('services.blinds') }}" class="btn btn-primary-custom">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1584622650111-993a426fbf0a?w=400&h=300&fit=crop" alt="Deep Cleaning">
                        <div class="content">
                            <h4>Deep Cleaning</h4>
                            <p>Comprehensive deep cleaning services for your entire home. Perfect for seasonal cleaning or move-in/out.</p>
                            <a href="#" class="btn btn-primary-custom">Coming Soon</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="service-grid-item">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=400&h=300&fit=crop" alt="Commercial Cleaning">
                        <div class="content">
                            <h4>Commercial Cleaning</h4>
                            <p>Professional cleaning solutions for offices and commercial spaces. Keep your workplace spotless.</p>
                            <a href="#" class="btn btn-primary-custom">Coming Soon</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container text-center">
            <h2 class="cta-title">Need a Custom Cleaning Solution?</h2>
            <p class="cta-desc">Contact us today and we'll create a tailored cleaning plan for your needs!</p>
            <button class="btn btn-light btn-lg" onclick="showSuccessToast('Thank you for your interest! Our team will contact you to discuss your custom cleaning needs.')">Contact Us</button>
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

