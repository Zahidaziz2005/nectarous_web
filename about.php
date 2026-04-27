<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php';
include 'includes/header.php';
?>

<section class="py-5 text-center text-white" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('assets/img/about-hero.jpg'); background-size: cover; background-position: center; min-height: 400px; display: flex; align-items: center;">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">The Nectarous Story</h1>
        <p class="lead fs-4 mx-auto" style="max-width: 700px;">Bringing the purest essence of nature from the hives of Pakistan directly to your table.</p>
    </div>
</section>

<div class="container my-5 py-5">
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <img src="assets/img/honey-harvest.jpg" class="img-fluid rounded-4 shadow" alt="Honey Harvesting">
        </div>
        <div class="col-lg-6">
            <h2 class="fw-bold mb-4" style="color: #4a0e0e;">Pure. Natural. Unaltered.</h2>
            <p class="text-muted mb-4">At <strong>Nectarous</strong>, we believe that honey is nature's most perfect gift. Our journey began with a simple mission: to eliminate the middlemen and provide 100% organic, raw honey that retains all its medicinal properties and natural enzymes.</p>
            
            <div class="row g-4 mt-2">
                <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-patch-check-fill text-success fs-3 me-3"></i>
                        <span class="fw-bold">Lab Tested</span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-flower1 text-warning fs-3 me-3"></i>
                        <span class="fw-bold">Organic Sourced</span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-droplet-fill text-primary fs-3 me-3"></i>
                        <span class="fw-bold">Zero Additives</span>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-heart-fill text-danger fs-3 me-3"></i>
                        <span class="fw-bold">Small Batches</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="py-5" style="background-color: #fdf8f3;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Nectarous?</h2>
            <hr class="mx-auto border-maroon border-3 opacity-100" style="width: 60px;">
        </div>
        <div class="row g-4 text-center">
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-shield-check fs-1 text-maroon mb-3"></i>
                    <h5>Quality Guaranteed</h5>
                    <p class="text-muted small">Every jar of Nectarous honey undergoes strict quality checks to ensure it is free from sugar syrup and chemicals.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-geo-alt fs-1 text-maroon mb-3"></i>
                    <h5>Local Heritage</h5>
                    <p class="text-muted small">Supporting local beekeepers across Pakistan, from the Sidr forests to the wildflower meadows.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 bg-white rounded-4 shadow-sm h-100">
                    <i class="bi bi-truck fs-1 text-maroon mb-3"></i>
                    <h5>Fast Delivery</h5>
                    <p class="text-muted small">Carefully packaged and delivered to your doorstep, preserving the freshness of the hive.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .text-maroon { color: #800020; }
    .border-maroon { border-color: #800020 !important; }
</style>

<?php include 'includes/footer.php'; ?>