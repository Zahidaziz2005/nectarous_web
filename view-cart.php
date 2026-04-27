<?php
// 1. DATA & LOGIC LAYER (Must be at the very top)
session_start();
include 'config/db.php';

// Handle Item Removal
if (isset($_GET['remove'])) {
    $id_to_remove = $_GET['remove'];
    if (isset($_SESSION['cart'][$id_to_remove])) {
        unset($_SESSION['cart'][$id_to_remove]);
    }
    header("Location: view-cart.php"); // Works because no HTML is sent yet
    exit();
}

// Handle Quantity Updates
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $key => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            $_SESSION['cart'][$key]['quantity'] = (int)$qty;
        }
    }
    header("Location: view-cart.php");
    exit();
}

// Initialize subtotal
$subtotal = 0;

// 2. VIEW LAYER (Visuals start here)
include 'includes/header.php'; 
?>

<div class="container my-5 py-5">
    <h1 class="fw-bold mb-4" style="color: #4a0e0e;">Your Shopping Cart</h1>

    <?php if (!empty($_SESSION['cart'])): ?>
        <form action="view-cart.php" method="POST">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="text-muted small text-uppercase">
                        <tr>
                            <th>Product</th>
                            <th>Size</th>
                            <th>Price</th>
                            <th style="width: 150px;">Quantity</th>
                            <th class="text-end">Total</th>
                            <th class="text-center">Remove</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $key => $item): 
                            $line_total = $item['price'] * $item['quantity'];
                            $subtotal += $line_total;
                        ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="uploads/<?php echo $item['image']; ?>" class="rounded shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                                    <span class="fw-bold"><?php echo htmlspecialchars($item['name']); ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border">
                                   <?php echo isset($item['weight']) ? htmlspecialchars($item['weight']) : 'Standard'; ?>
                                </span>
                            </td>
                            <td>Rs. <?php echo number_format($item['price'], 2); ?></td>
                            <td>
                                <input type="number" name="quantities[<?php echo $key; ?>]" value="<?php echo $item['quantity']; ?>" min="1" class="form-control form-control-sm text-center">
                            </td>
                            <td class="text-end fw-bold">Rs. <?php echo number_format($line_total, 2); ?></td>
                            <td class="text-center">
                                <a href="view-cart.php?remove=<?php echo $key; ?>" 
                                   class="btn btn-sm btn-outline-danger border-0" 
                                   onclick="return confirm('Remove this item?')">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <button type="submit" name="update_cart" class="btn btn-outline-dark rounded-pill px-4">Update Cart</button>
                    <a href="shop.php" class="btn btn-link text-decoration-none text-dark">Continue Shopping</a>
                </div>
                <div class="col-md-6 text-end">
                    <div class="p-4 bg-light rounded-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span class="h5 mb-0">Rs. <?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        <a href="checkout.php" class="btn btn-maroon btn-lg w-100 rounded-pill text-white py-3 mt-3">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted mb-3"></i>
            <p class="h4 text-muted">Your cart is currently empty.</p>
            <a href="shop.php" class="btn btn-maroon rounded-pill px-5 mt-3 text-white">Return to Shop</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>