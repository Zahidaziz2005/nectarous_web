<?php
session_start();
include 'config/db.php';

// 1. SECURITY REDIRECTS (Must be before any HTML or includes)
if (empty($_SESSION['cart'])) {
    header("Location: view-cart.php");
    exit();
}

// 2. DATA CALCULATION
$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 150.00; // Flat rate for Pakistan
$total = $subtotal + $shipping;

// 3. NOW START THE HTML
include 'includes/header.php';
?>

<div class="container my-5 py-4">
    <form action="process-order.php" method="POST">
        <div class="row g-5">
            <div class="col-lg-7">
                <h4 class="fw-bold mb-4" style="color: #4a0e0e;">Contact Information</h4>
                <div class="mb-4">
                    <input type="email" name="email" class="form-control py-2" placeholder="Email address" required>
                </div>

                <h4 class="fw-bold mb-4" style="color: #4a0e0e;">Shipping Address</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="first_name" class="form-control py-2" placeholder="First name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="last_name" class="form-control py-2" placeholder="Last name" required>
                    </div>
                    <div class="col-12">
                        <input type="text" name="address" class="form-control py-2" placeholder="Address" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="city" class="form-control py-2" placeholder="City" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="phone" class="form-control py-2" placeholder="Phone number" required>
                    </div>
                </div>

                <h4 class="fw-bold my-4" style="color: #4a0e0e;">Payment Method</h4>
                <div class="border rounded-3 p-3 bg-light">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="cod" value="COD" checked>
                        <label class="form-check-label fw-bold" for="cod">
                            Cash on Delivery (COD)
                        </label>
                    </div>
                </div>

                <div class="mt-5">
                    <button type="submit" class="btn btn-maroon btn-lg w-100 rounded-pill text-white py-3">Complete Order</button>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 100px; background-color: #fcfaf8;">
                    <h5 class="fw-bold mb-4">Order Summary</h5>
                    <div class="cart-items-summary mb-4">
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    <img src="uploads/<?php echo $item['image']; ?>" class="rounded border" style="width: 60px; height: 60px; object-fit: cover;">
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary">
                                        <?php echo $item['quantity']; ?>
                                    </span>
                                </div>
                                <div>
                                    <p class="mb-0 small fw-bold"><?php echo htmlspecialchars($item['name']); ?></p>
                                  <span class="text-muted small">Size: <?php echo $item['weight'] ?? 'Standard'; ?></span>
                                </div>
                            </div>
                            <span class="small fw-bold">Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span class="fw-bold">Rs. <?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="fw-bold">Rs. <?php echo number_format($shipping, 2); ?></span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 fw-bold mb-0">Total</span>
                        <div class="text-end">
                            <span class="small text-muted text-uppercase">PKR</span>
                            <span class="h4 fw-bold mb-0" style="color: #4a0e0e;">Rs. <?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'includes/footer.php'; ?>