<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php';

$id = $_GET['id'] ?? null;
if (!$id) { header("Location: admin-products.php"); exit; }

// Fetch current data
$result = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
$product = mysqli_fetch_assoc($result);

if (isset($_POST['update_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $original_price = $_POST['original_price'];
    $sale_price = $_POST['sale_price'];
    $stock = $_POST['stock']; // New Stock Field
    $weight_options = mysqli_real_escape_string($conn, $_POST['weight_options']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    
    // Image Handling
    $image_url = $product['image_url']; // Default to old image
    if (!empty($_FILES['image']['name'])) {
        $image_url = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/" . $image_url);
    }

    $update_query = "UPDATE products SET 
        name='$name', 
        original_price='$original_price', 
        sale_price='$sale_price', 
        stock='$stock', 
        weight_options='$weight_options', 
        image_url='$image_url', 
        is_featured= '$is_featured'
        WHERE id='$id'";

    if (mysqli_query($conn, $update_query)) {
        header("Location: admin-products.php?msg=updated");
        exit;
    }
}
include 'includes/header.php';
?>

<div class="container my-5">
    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h2 class="fw-bold mb-4">Edit Product: <?php echo $product['name']; ?></h2>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-bold">Product Name</label>
                    <input type="text" name="name" class="form-control" value="<?php echo $product['name']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" value="<?php echo $product['stock']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Original Price</label>
                    <input type="number" name="original_price" class="form-control" value="<?php echo $product['original_price']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Sale Price</label>
                    <input type="number" name="sale_price" class="form-control" value="<?php echo $product['sale_price']; ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Weights (in Grams)</label>
                    <input type="text" name="weight_options" class="form-control" value="<?php echo $product['weight_options']; ?>">
                </div>
                <div class="col-md-12">
                    <label class="form-label fw-bold">Update Image (Leave blank to keep current)</label>
                    <input type="file" name="image" class="form-control">
                    <div class="mt-2">
                        <small>Current:</small><br>
                        <img src="uploads/<?php echo $product['image_url']; ?>" width="100" class="rounded">
                    </div>
                </div>
                   <div class="col-12 mt-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="featuredCheck">
                                <label class="form-check-label fw-bold" for="featuredCheck">Feature on Homepage?</label>
                            </div>
                
                <div class="col-12 mt-4">
                    <button type="submit" name="update_product" class="btn btn-success px-5">Save Changes</button>
                    <a href="admin-products.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>