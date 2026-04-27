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

/** * We use GROUP BY to find unique customers by email 
 * and COUNT/SUM to show their activity.
 */
$query = "SELECT 
            email, 
            first_name, 
            last_name, 
            phone, 
            city,
            COUNT(id) as total_orders, 
            SUM(total_amount) as total_spent 
          FROM orders 
          GROUP BY email 
          ORDER BY total_spent DESC";

$result = mysqli_query($conn, $query);
?>

<div class="container my-5 py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #4a0e0e;">Customer Directory</h2>
        <button class="btn btn-outline-dark rounded-pill px-4" onclick="window.print()">
            <i class="bi bi-printer me-2"></i>Print Report
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Customer Name</th>
                        <th class="py-3">Contact Info</th>
                        <th class="py-3">Location</th>
                        <th class="py-3 text-center">Orders</th>
                        <th class="py-3 text-end">Total Spent</th>
                        <th class="text-center pe-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($customer = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></div>
                                </td>
                                <td>
                                    <div class="small"><i class="bi bi-envelope me-1"></i><?php echo $customer['email']; ?></div>
                                    <div class="small text-muted"><i class="bi bi-telephone me-1"></i><?php echo $customer['phone']; ?></div>
                                </td>
                                <td><?php echo $customer['city']; ?></td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border rounded-pill px-3">
                                        <?php echo $customer['total_orders']; ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold text-success">
                                    Rs. <?php echo number_format($customer['total_spent'], 2); ?>
                                </td>
                                <td class="text-center pe-4">
                                    <a href="admin-orders.php?search=<?php echo $customer['email']; ?>" class="btn btn-sm btn-dark rounded-pill px-3">
                                        View History
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">No customers found yet.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>