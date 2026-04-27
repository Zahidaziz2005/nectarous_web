<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/db.php';
include 'includes/header.php';

// Fetch all available products
$query = "SELECT * FROM products ORDER BY name ASC";
$result = mysqli_query($conn, $query);
?>

<header class="py-5" style="background-color: #fdf8f3;">
    <div class="container text-center py-4">
        <h1 class="display-4 fw-bold" style="color: #4a0e0e;">Our Honey Collection</h1>
        <p class="lead text-muted">100% Pure, Natural, and Sustainably Sourced</p>
    </div>
</header>

<div class="container my-5">
    <div class="row g-4">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($product = mysqli_fetch_assoc($result)): 
                // Define stock status for each product
                $stock_count = $product['stock']; 
                $is_out_of_stock = ($stock_count <= 0);
            ?>
                <div class="col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden product-card <?php echo $is_out_of_stock ? 'opacity-75' : ''; ?>">
                        <div class="position-relative">
                            <?php if($product['is_featured']): ?>
                                <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 rounded-pill shadow-sm">
                                    <i class="bi bi-star-fill me-1"></i>Best Seller
                                </span>
                            <?php endif; ?>

                            <?php if($is_out_of_stock): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3 rounded-pill shadow-sm">
                                    Out of Stock
                                </span>
                            <?php endif; ?>
                            
                            <img src="uploads/<?php echo $product['image_url']; ?>" 
                                 class="card-img-top" 
                                 alt="<?php echo $product['name']; ?>"
                                 style="height: 250px; object-fit: cover;">
                        </div>

                        <div class="card-body text-center d-flex flex-column">
                            <h5 class="fw-bold mb-1"><?php echo $product['name']; ?></h5>
                            <p class="small text-muted mb-1"><?php echo $product['weight_options']; ?></p>
                            
                            <p class="small mb-2 fw-bold <?php echo $is_out_of_stock ? 'text-danger' : 'text-success'; ?>">
                                <?php echo !$is_out_of_stock ? "Available: $stock_count" : "Sold Out"; ?>
                            </p>
                            
                            <div class="mb-3">
                                <span class="text-muted text-decoration-line-through me-2 small">Rs. <?php echo number_format($product['original_price'], 2); ?></span>
                                <span class="fs-5 fw-bold text-dark">Rs. <?php echo number_format($product['sale_price'], 2); ?></span>
                            </div>
                            
                            <div class="mt-auto">
                                <a href="product-view.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-dark rounded-pill w-100 mb-2">View Details</a>
                                
                                <form action="cart-logic.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    
                                    <?php if(!$is_out_of_stock): ?>
                                        <button type="submit" name="add_to_cart" class="btn btn-maroon text-white rounded-pill w-100">
                                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-secondary text-white rounded-pill w-100" disabled>
                                            <i class="bi bi-x-circle me-2"></i>Out of Stock
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <i class="bi bi-shop fs-1 text-muted"></i>
                <h3 class="mt-3">Our shelves are currently empty.</h3>
                <p class="text-muted">Please check back soon for fresh honey!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 3rem rgba(0,0,0,.175) !important;
    }
    .btn-maroon {
        background-color: #800020;
        border: none;
    }
    .btn-maroon:hover {
        background-color: #600018;
    }
    .opacity-75 {
        opacity: 0.85;
    }
</style>

<?php include 'includes/footer.php'; ?>