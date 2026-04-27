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

// Fetch all products from the database
$query = "SELECT * FROM products ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container my-5 py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #4a0e0e;">Product Inventory</h2>
        <a href="add-product.php" class="btn btn-success rounded-pill px-4">
            <i class="bi bi-plus-lg me-2"></i>Add New Honey
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Product</th>
                        <th>Original Price</th>
                        <th>Sale Price</th>
                        <th>Weight Options</th>
                        <th>Stock</th>
                        <th>Featured</th>
                        <th class="text-center pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="uploads/<?php echo $product['image_url']; ?>" alt="No" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold"><?php echo $product['name']; ?></div>
                                        <small class="text-muted">ID: #<?php echo $product['id']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>Rs. <?php echo number_format($product['original_price'], 2); ?></td>
                            <td class="text-danger fw-bold">Rs. <?php echo number_format($product['sale_price'], 2); ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $product['weight_options']; ?></span></td>
                            <td>
                                <?php if ($product['stock'] <= 5): ?>
                                    <span class="badge bg-danger">Low: <?php echo $product['stock']; ?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?php echo $product['stock']; ?> In Stock</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($product['is_featured']): ?>
                                    <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Yes</span>
                                <?php else: ?>
                                    <span class="text-muted small">No</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center pe-4">
                                <div class="btn-group">
                                    <a href="edit-product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete-product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>