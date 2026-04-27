<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'config/db.php';
include 'includes/header.php';

// 1. DATA VALIDATION & FETCHING
$product_id = $_GET['id'] ?? null;

if (!$product_id) {
    header("Location: shop.php");
    exit;
}

$product_id = mysqli_real_escape_string($conn, $product_id);
$query = "SELECT * FROM products WHERE id = '$product_id'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
} else {
    echo "<div class='container my-5 py-5 text-center'><h3>Product not found.</h3><a href='shop.php' class='btn btn-maroon'>Back to Shop</a></div>";
    include 'includes/footer.php';
    exit;
}

// 2. PRICING LOGIC
$displayPrice = (!empty($product['sale_price']) && $product['sale_price'] > 0)
    ? $product['sale_price']
    : $product['original_price'];
?>

<main class="product-view-container py-5">

    <?php if (isset($_GET['status']) && $_GET['status'] == 'added'): ?>
        <div class="container mb-4">
            <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 shadow-sm" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                    <div>
                        <strong>Excellent choice!</strong> <?php echo htmlspecialchars($product['name']); ?> has been added to your basket.
                        <a href="view-cart.php" class="alert-link ms-2 text-decoration-underline">Go to Checkout</a>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6">
                <div class="main-image-wrapper border rounded-4 overflow-hidden mb-3 shadow-sm">
                    <img src="uploads/<?php echo $product['image_url']; ?>" class="img-fluid w-100" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="d-flex gap-2">
                    <img src="uploads/<?php echo $product['image_url']; ?>" class="img-thumbnail border-maroon p-1" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                </div>
            </div>

            <div class="col-lg-6">
                <p class="text-uppercase small text-muted tracking-widest mb-1">Nectarous Pure & Natural</p>
                <h1 class="fw-bold mb-3" style="color: #4a0e0e;"><?php echo htmlspecialchars($product['name']); ?></h1>

                <div class="price-section mb-4">
                    <span class="h3 fw-bold text-success">Rs. <?php echo number_format($displayPrice, 2); ?></span>
                    <?php if (!empty($product['sale_price'])): ?>
                        <span class="text-muted text-decoration-line-through ms-2">Rs. <?php echo number_format($product['original_price'], 2); ?></span>
                    <?php endif; ?>
                    <p class="small text-muted mt-1">Taxes included. Secure checkout guaranteed.</p>
                </div>

                <form action="cart-logic.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                    <?php if (!empty($product['weight_options'])): ?>
                        <div class="mb-4">
                            <label class="form-label d-block fw-bold small text-uppercase">Select Size</label>
                            <div class="btn-group gap-2 flex-wrap" role="group">
                                <?php
                                $weights = explode(',', $product['weight_options']);
                                foreach ($weights as $key => $w):
                                    $weight = trim($w);
                                ?>
                                    <input type="radio" class="btn-check" name="weight" id="w<?php echo $key; ?>" value="<?php echo htmlspecialchars($weight); ?>" <?php echo $key == 0 ? 'checked' : ''; ?>>
                                    <label class="btn btn-outline-dark rounded-pill px-4" for="w<?php echo $key; ?>"><?php echo htmlspecialchars($weight); ?></label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase">Quantity</label>
                        <div class="input-group" style="width: 140px;">
                            <button class="btn btn-outline-dark border-2" type="button" onclick="this.parentNode.querySelector('input').stepDown()">-</button>
                            <input type="number" name="quantity" class="form-control text-center fw-bold border-2" value="1" min="1">
                            <button class="btn btn-outline-dark border-2" type="button" onclick="this.parentNode.querySelector('input').stepUp()">+</button>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mb-4">
                        <?php
                        // یہ فرض کرتے ہوئے کہ آپ کے پاس $product یا $row میں ڈیٹا موجود ہے
                        $is_out_of_stock = ($product['stock'] <= 0);
                        ?>

                        <button type="submit" name="add_to_cart"
                            class="btn <?php echo $is_out_of_stock ? 'btn-secondary' : 'btn-maroon'; ?> btn-lg rounded-pill py-3 fw-bold shadow-sm"
                            <?php echo $is_out_of_stock ? 'disabled' : ''; ?>>

                            <?php if ($is_out_of_stock): ?>
                                <i class="bi bi-x-circle me-2"></i> Out of Stock
                            <?php else: ?>
                                <i class="bi bi-cart-plus me-2"></i> Add to cart
                            <?php endif; ?>

                        </button>
                        <button type="submit" name="buy_now" class="btn btn-outline-dark btn-lg rounded-pill py-3 fw-bold">
                            Buy it now
                        </button>
                    </div>
                </form>

                <div class="row g-2 mb-4">
                    <div class="col-6">
                        <a href="#" class="btn btn-dark w-100 rounded-pill py-2 d-flex align-items-center justify-content-center gap-2 amazon-btn">
                            <small>Buy on</small> <strong>amazon</strong>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="#" class="btn btn-primary w-100 rounded-pill py-2 d-flex align-items-center justify-content-center gap-2 flipkart-btn">
                            <small>Buy on</small> <strong>Flipkart</strong>
                        </a>
                    </div>
                </div>

                <hr>

                <p class="product-description text-muted mt-4 lead-sm">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>

                <div class="accordion accordion-flush" id="productAccordion">
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold px-0 bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#ingredientsCollapse">
                                <i class="bi bi-flower1 me-2 text-success"></i> Ingredients
                            </button>
                        </h2>
                        <div id="ingredientsCollapse" class="accordion-collapse collapse" data-bs-parent="#productAccordion">
                            <div class="accordion-body text-muted px-0">
                                <?php echo nl2br(htmlspecialchars($product['ingredients'] ?? 'Pure Honey, Organic Extracts')); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
    .btn-maroon {
        background-color: #800020;
        color: white;
        border: none;
    }

    .btn-maroon:hover {
        background-color: #600018;
        color: white;
        transform: translateY(-2px);
        transition: 0.3s;
    }

    .amazon-btn {
        background-color: #232f3e;
        border: none;
    }

    .flipkart-btn {
        background-color: #2874f0;
        border: none;
    }

    .border-maroon {
        border-color: #800020 !important;
    }

    .tracking-widest {
        letter-spacing: 0.1em;
    }

    .accordion-button:not(.collapsed) {
        color: #800020;
        background-color: transparent;
        box-shadow: none;
    }
</style>

<?php include 'includes/footer.php'; ?>