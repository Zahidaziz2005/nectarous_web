<section class="container my-5 py-4">
    <h2 class="text-center mb-5 section-title">Our Featured Products</h2>

    <div class="row g-4">
        <?php
        include 'config/db.php';

        // Fetching featured items
        $sql = "SELECT * FROM products WHERE is_featured = 1 ORDER BY id DESC LIMIT 8";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0):
            while ($row = mysqli_fetch_assoc($result)):
                // Pricing Logic
                $originalPrice = $row['original_price'];
                $salePrice = $row['sale_price'];
                $hasSale = (!empty($salePrice) && $salePrice > 0 && $salePrice < $originalPrice);
                $displayPrice = $hasSale ? $salePrice : $originalPrice;

                // Inventory Logic
                $stock_count = $row['stock'];
        ?>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="product-card card h-100 border-0 shadow-sm rounded-4 text-center p-3 position-relative">

                        <?php if ($hasSale): ?>
                            <span class="badge bg-danger position-absolute top-0 start-0 m-3 rounded-pill px-3 py-2 shadow-sm" style="z-index: 10;">
                                SALE
                            </span>
                        <?php endif; ?>

                        <div class="product-img-wrapper mb-3">
                            <img src="uploads/<?php echo $row['image_url']; ?>"
                                class="card-img-top mx-auto"
                                style="max-height: 200px; object-fit: contain;"
                                alt="<?php echo htmlspecialchars($row['name']); ?>">
                        </div>

                        <div class="product-info d-flex flex-column mt-auto">
                            <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($row['name']); ?></h5>

                            <p class="small mb-2 <?php echo ($stock_count > 0) ? 'text-success' : 'text-danger'; ?>">
                                <?php echo ($stock_count > 0) ? "In Stock: $stock_count" : "Out of Stock"; ?>
                            </p>

                            <div class="price mb-3">
                                <?php if ($hasSale): ?>
                                    <span class="text-muted text-decoration-line-through small">Rs. <?php echo number_format($originalPrice, 2); ?></span>
                                <?php endif; ?>
                                <span class="fw-bold text-dark d-block">Rs. <?php echo number_format($displayPrice, 2); ?></span>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="product-view.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-maroon rounded-pill btn-sm">View Details</a>

                                <?php if ($stock_count > 0): ?>

                                    <form action="cart-logic.php" method="POST"> <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" name="add_to_cart" class="btn btn-maroon rounded-pill w-100 text-light">
                                            Add to Cart
                                        </button>
                                    </form>


                                    <!-- <form action="cart.php" method="POST">
                                        <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-maroon rounded-pill w-100 text-light">Add to Cart</button>
                                    </form> -->
                                <?php else: ?>
                                    <button class="btn btn-secondary rounded-pill w-100" disabled>Out of Stock</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>No featured products found.</p>
            </div>
        <?php endif; ?>
    </div>
</section>