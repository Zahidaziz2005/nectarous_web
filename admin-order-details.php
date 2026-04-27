<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/db.php';

/**
 * 1. LOGIC BLOCK: اسٹاک اور اسٹیٹس کی تبدیلی
 */
if (isset($_POST['update_status'])) {
    $new_status = mysqli_real_escape_string($conn, $_POST['update_status']);
    $o_id = mysqli_real_escape_string($conn, $_POST['order_id']);

    // موجودہ اسٹیٹس چیک کریں تاکہ اسٹاک دوبارہ کم نہ ہو
    $check_query = mysqli_query($conn, "SELECT status FROM orders WHERE id = '$o_id'");
    $current_order = mysqli_fetch_assoc($check_query);

    if ($current_order) {
        // ٹرانزیکشن شروع کریں تاکہ ڈیٹا محفوظ رہے
        mysqli_begin_transaction($conn);

        try {
            // اگر اسٹیٹس Shipped پر بدلا جا رہا ہے اور پہلے Shipped نہیں تھا
            if ($new_status == 'Shipped' && $current_order['status'] !== 'Shipped') {
                $items_res = mysqli_query($conn, "SELECT product_id, quantity FROM order_items WHERE order_id = '$o_id'");
                
                while ($item = mysqli_fetch_assoc($items_res)) {
                    $p_id = $item['product_id'];
                    $qty = $item['quantity'];
                    // اسٹاک کم کریں
                    mysqli_query($conn, "UPDATE products SET stock = stock - $qty WHERE id = '$p_id' AND stock >= $qty");
                }
            }

            // آرڈر کا اسٹیٹس اپڈیٹ کریں
            mysqli_query($conn, "UPDATE orders SET status = '$new_status' WHERE id = '$o_id'");
            
            mysqli_commit($conn);
        } catch (Exception $e) {
            mysqli_rollback($conn);
        }
    }

    header("Location: admin-order-details.php?id=$o_id");
    exit();
}

/**
 * 2. DATA FETCHING: پیج دکھانے کے لیے ڈیٹا حاصل کرنا
 */
$order_id = $_GET['id'] ?? 0;
$order_query = mysqli_query($conn, "SELECT * FROM orders WHERE id = '$order_id'");
$order = mysqli_fetch_assoc($order_query);

if (!$order) { die("Order not found."); }

$items_query = mysqli_query($conn, "SELECT oi.*, p.name FROM order_items oi 
                                    JOIN products p ON oi.product_id = p.id 
                                    WHERE oi.order_id = '$order_id'");

include 'includes/header.php';
?>

<div class="container my-5 py-5">
    <div class="row g-4">
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-person-circle me-2"></i>Customer</h5>
                <p class="mb-1"><strong>Name:</strong> <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></p>
                <p class="mb-1"><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                <p class="mb-1 text-truncate"><strong>Email:</strong> <?php echo $order['email']; ?></p>
                <hr>
                <h5 class="fw-bold mb-3">Shipping Address</h5>
                <p class="mb-0 text-muted"><?php echo $order['address']; ?>, <?php echo $order['city']; ?></p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Control Panel</h5>
                <form action="" method="POST">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    
                    <?php 
                    $current_status = $order['status'];
                    $is_shipped = ($current_status == 'Shipped' || $current_status == 'Delivered');
                    ?>

                    <div class="d-grid gap-2">
                        <button type="submit" name="update_status" value="Shipped" 
                            class="btn btn-info text-white rounded-pill <?php echo $is_shipped ? 'disabled' : ''; ?>"
                            <?php echo $is_shipped ? 'disabled' : ''; ?>>
                            <i class="bi bi-truck me-2"></i> 
                            <?php echo ($current_status == 'Shipped' || $current_status == 'Delivered') ? 'Already Shipped' : 'Mark as Shipped'; ?>
                        </button>

                        <button type="submit" name="update_status" value="Delivered" 
                            class="btn btn-success rounded-pill <?php echo ($current_status == 'Delivered' ? 'disabled' : ''); ?>"
                            <?php echo ($current_status == 'Delivered' ? 'disabled' : ''); ?>>
                            <i class="bi bi-check-circle me-2"></i> Mark as Delivered
                        </button>

                        <button type="submit" name="update_status" value="Cancelled" 
                            class="btn btn-outline-danger rounded-pill <?php echo ($is_shipped || $current_status == 'Cancelled' ? 'disabled' : ''); ?>"
                            <?php echo ($is_shipped || $current_status == 'Cancelled' ? 'disabled' : ''); ?>>
                            <i class="bi bi-x-circle me-2"></i> Cancel Order
                        </button>
                    </div>
                </form>

                <div class="mt-3 text-center">
                    <hr>
                    <span class="small text-muted">Current Status: </span>
                    <?php 
                        $badge_color = 'bg-warning text-dark';
                        if($current_status == 'Shipped') $badge_color = 'bg-info text-white';
                        if($current_status == 'Delivered') $badge_color = 'bg-success text-white';
                        if($current_status == 'Cancelled') $badge_color = 'bg-danger text-white';
                    ?>
                    <span class="badge rounded-pill <?php echo $badge_color; ?> px-3">
                        <?php echo $current_status; ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Order Items (#<?php echo $order_id; ?>)</h5>
                    <span class="badge bg-light text-dark border"><?php echo date('M d, Y', strtotime($order['order_date'])); ?></span>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Product Name</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($item = mysqli_fetch_assoc($items_query)): ?>
                                <tr>
                                    <td><span class="fw-medium"><?php echo $item['name']; ?></span></td>
                                    <td class="text-center"><?php echo $item['quantity']; ?></td>
                                    <td class="text-end">Rs. <?php echo number_format($item['price'], 2); ?></td>
                                    <td class="text-end fw-bold">Rs. <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold pt-3 fs-5">Grand Total:</td>
                                <td class="text-end fw-bold pt-3 fs-5 text-success">Rs. <?php echo number_format($order['total_amount'], 2); ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>