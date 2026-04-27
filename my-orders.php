<?php
session_start();
include 'config/db.php';

// If not logged in, send them to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

// Get current user's email (using the email from the users table)
$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($conn, "SELECT email FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($user_query);
$user_email = $user_data['email'];

// Fetch orders matching this email
$query = "SELECT * FROM orders WHERE email = '$user_email' ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container my-5 py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="fw-bold mb-4" style="color: #4a0e0e;">My Order History</h2>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3">Order ID</th>
                                    <th class="py-3">Date</th>
                                    <th class="py-3">Total Amount</th>
                                    <th class="py-3">Status</th>
                                    <th class="text-center pe-4 py-3">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td class="ps-4 fw-bold">#<?php echo $row['id']; ?></td>
                                        <td><?php echo date('M d, Y', strtotime($row['order_date'])); ?></td>
                                        <td class="fw-bold">Rs. <?php echo number_format($row['total_amount'], 2); ?></td>
                                        <td>
                                            <?php 
                                                // Dynamic badge colors based on status
                                                $status = $row['status'] ?? 'Pending';
                                                $badge_class = 'bg-warning text-dark';
                                                if($status == 'Shipped') $badge_class = 'bg-info text-white';
                                                if($status == 'Delivered') $badge_class = 'bg-success text-white';
                                                if($status == 'Cancelled') $badge_class = 'bg-danger text-white';
                                            ?>
                                            <span class="badge rounded-pill <?php echo $badge_class; ?> px-3">
                                                <?php echo $status; ?>
                                            </span>
                                        </td>
                                        <td class="text-center pe-4">
                                            <a href="order-details.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-maroon rounded-pill px-3">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-bag-x text-muted" style="font-size: 4rem;"></i>
                    <p class="lead mt-3 text-muted">You haven't placed any orders yet.</p>
                    <a href="shop.php" class="btn btn-maroon rounded-pill px-4 text-white mt-2">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    .btn-outline-maroon {
        border-color: #800020;
        color: #800020;
    }
    .btn-outline-maroon:hover {
        background-color: #800020;
        color: white;
    }
</style>

<?php include 'includes/footer.php'; ?>