<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/db.php';

// 1. Security: Only logged-in users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = (int)($_GET['id'] ?? 0); // Cast to int for security
$user_id = $_SESSION['user_id'];

// 2. Fetch Order Data
// Note: We check for id and user_id to ensure a user can't see someone else's order by changing the URL ID
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$order_id' AND user_id = '$user_id'");
$order = mysqli_fetch_assoc($order_query);

if (!$order) {
    echo "<div class='container mt-5 pt-5 text-center'><h3>Order not found.</h3><a href='my-orders.php' class='btn btn-maroon mt-3'>Back to My Orders</a></div>";
    exit();
}

// 3. Fetch Items - Using product_name from order_items for persistence
$items_query = mysqli_query($conn, "SELECT 
    oi.product_name, 
    oi.weight, 
    oi.quantity, 
    oi.price, 
    p.image_url 
    FROM order_items oi 
    LEFT JOIN products p ON oi.product_id = p.id 
    WHERE oi.order_id = '$order_id'");

include 'includes/header.php';
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-0">Order #<?php echo $order_id; ?></h4>
                        <p class="text-muted small mb-0">Placed on <?php echo date('M d, Y', strtotime($order['order_date'])); ?></p>
                    </div>
                    <span class="badge rounded-pill bg-light text-dark border px-3">
                        Status: <span class="fw-bold"><?php echo $order['status']; ?></span>
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr class="text-muted small">
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if (mysqli_num_rows($items_query) > 0):
                                while ($item = mysqli_fetch_assoc($items_query)): 
                                    // Use placeholder if image is missing from products table
                                    $imagePath = !empty($item['image_url']) ? "uploads/" . $item['image_url'] : "assets/img/placeholder.jpg";
                            ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo $imagePath; ?>" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #f0f0f0;">
                                            <div>
                                                <span class="fw-bold d-block"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                                <small class="text-muted">Size: <?php echo htmlspecialchars($item['weight'] ?? 'Standard'); ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                                    <td class="text-end fw-bold">Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">No items found for this order.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot class="border-top-0">
                            <tr>
                                <td colspan="2" class="text-end pt-4 text-muted">Subtotal:</td>
                                <td class="text-end pt-4">Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-end fw-bold fs-5">Grand Total:</td>
                                <td class="text-end fw-bold fs-5 text-success">Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold mb-2">Shipping To:</h6>
                        <p class="small text-muted mb-0">
                            <strong><?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></strong><br>
                            <?php echo htmlspecialchars($order['address']); ?>, <?php echo htmlspecialchars($order['city']); ?><br>
                            <?php echo htmlspecialchars($order['phone']); ?>
                        </p>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <a href="my-orders.php" class="btn btn-outline-dark rounded-pill px-4">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-maroon { background-color: #800020; color: white; }
    .btn-maroon:hover { background-color: #600018; color: white; }
    .table thead th { border-top: none; }
</style>

<?php include 'includes/footer.php'; ?>