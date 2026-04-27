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

$message = "";

if (isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $original_price = $_POST['original_price'];
    $sale_price = $_POST['sale_price'];
    $weight_options = mysqli_real_escape_string($conn, $_POST['weight_options']);
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;

    // Image Upload Logic
    $target_dir = "uploads/";
    $file_name = time() . "_" . basename($_FILES["product_image"]["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if image file is an actual image
    $check = getimagesize($_FILES["product_image"]["tmp_name"]);
    if ($check !== false) {
        if (move_uploaded_file($_FILES["product_image"]["tmp_name"], $target_file)) {
            $query = "INSERT INTO products (name, description, original_price, sale_price, image_url, weight_options, is_featured) 
                      VALUES ('$name', '$description', '$original_price', '$sale_price', '$file_name', '$weight_options', '$is_featured')";
            
            if (mysqli_query($conn, $query)) {
                $message = "<div class='alert alert-success text-center'>Product added successfully!</div>";
            } else {
                $message = "<div class='alert alert-danger'>Database Error: " . mysqli_error($conn) . "</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Error uploading file.</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>File is not an image.</div>";
    }
}

include 'includes/header.php';
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg rounded-4 p-4">
                <h2 class="fw-bold text-center mb-4" style="color: #4a0e0e;">Add New Honey Variety</h2>
                <?php echo $message; ?>
                
                <form action="add-product.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Product Name</label>
                            <input type="text" name="name" class="form-control rounded-pill" placeholder="e.g. Sidr Honey" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Tell customers about this honey..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Original Price (Rs.)</label>
                            <input type="number" step="0.01" name="original_price" class="form-control rounded-pill" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Sale Price (Rs.)</label>
                            <input type="number" step="0.01" name="sale_price" class="form-control rounded-pill" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Weight Options</label>
                            <input type="text" name="weight_options" class="form-control rounded-pill" placeholder="e.g. 250g, 500g, 1kg" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Product Image</label>
                            <input type="file" name="product_image" class="form-control" required>
                        </div>
                        <div class="col-12 mt-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="featuredCheck">
                                <label class="form-check-label fw-bold" for="featuredCheck">Feature on Homepage?</label>
                            </div>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" name="add_product" class="btn btn-maroon w-100 rounded-pill py-2 text-white">
                                <i class="bi bi-cloud-upload me-2"></i>Upload Product
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .btn-maroon { background-color: #800020; }
    .btn-maroon:hover { background-color: #600018; }
</style>

<?php include 'includes/footer.php'; ?>