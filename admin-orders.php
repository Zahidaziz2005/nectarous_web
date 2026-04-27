<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/db.php';

// Security: Only Admins allowed
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

// Fetch all orders
$query = "SELECT * FROM orders ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container my-5 py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #4a0e0e;">Customer Orders</h2>
        <span class="badge bg-secondary px-3 py-2"><?php echo mysqli_num_rows($result); ?> Total Orders</span>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Order ID</th>
                        <th class="py-3">Customer Name</th>
                        <th class="py-3">Date</th>
                        <th class="py-3">Total Amount</th>
                        <th class="py-3">Status</th>
                        <th class="text-center pe-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4 fw-bold">#<?php echo $order['id']; ?></td>
                            <td>
                                <div><?php echo $order['first_name'] . ' ' . $order['last_name']; ?></div>
                                <small class="text-muted"><?php echo $order['email']; ?></small>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($order['order_date'])); ?></td>
                            <td class="fw-bold">Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <?php
                                $status = $order['status'] ?? 'Pending';

                                // یہاں ہم نے 'Cancelled' کے لیے 'danger' (سرخ رنگ) شامل کیا ہے
                                $color = ($status == 'Delivered') ? 'success' : (($status == 'Shipped') ? 'info' : (($status == 'Cancelled') ? 'danger' : 'warning'));
                                ?>
                                <span class="badge rounded-pill bg-<?php echo $color; ?> px-3">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            <td class="text-center pe-4">
                                <a href="admin-order-details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-dark rounded-pill px-3">
                                    View Items
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>