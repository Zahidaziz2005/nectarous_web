<?php
session_start();
include 'config/db.php';
include 'includes/header.php';

// Get the order ID from the URL
$order_id = isset($_GET['order_id']) ? mysqli_real_escape_string($conn, $_GET['order_id']) : null;

// Optional: Fetch basic order details to show a summary
$order_exists = false;
if ($order_id) {
    $query = "SELECT * FROM orders WHERE id = '$order_id'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) > 0) {
        $order_details = mysqli_fetch_assoc($result);
        $order_exists = true;
    }
}
?>

<div class="container my-5 py-5 text-center">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="mb-4">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
            </div>

            <?php if ($order_exists): ?>
                <h1 class="fw-bold mb-3" style="color: #4a0e0e;">Thank You for Your Order!</h1>
                <p class="lead text-muted mb-4">
                    Your order **#<?php echo $order_id; ?>** has been placed successfully. 
                    We are getting it ready for shipment to **<?php echo htmlspecialchars($order_details['city']); ?>**.
                </p>
                
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background-color: #fcfaf8;">
                    <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($order_details['email']); ?></p>
                    <p class="mb-1"><strong>Payment Method:</strong> <?php echo $order_details['payment_method']; ?></p>
                    <p class="mb-0"><strong>Total Amount:</strong> Rs. <?php echo number_format($order_details['total_amount'], 2); ?></p>
                </div>

            <?php else: ?>
                <h1 class="fw-bold mb-3" style="color: #4a0e0e;">Order Confirmed!</h1>
                <p class="lead text-muted mb-4">Your request has been processed successfully.</p>
            <?php endif; ?>

            <p class="text-muted small mb-5">
                You will receive a confirmation call or email shortly with your tracking details.
            </p>

            <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                <a href="index.php" class="btn btn-maroon btn-lg rounded-pill px-5 text-white">
                    Continue Shopping
                </a>
                <a href="shop.php" class="btn btn-outline-dark btn-lg rounded-pill px-5">
                    View More Products
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>