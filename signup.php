<?php
// 1. START SESSION AND DB FIRST
session_start();
include 'config/db.php';

// 2. PROCESS LOGIC BEFORE ANY HTML OUTPUT
if (isset($_POST['signup'])) {
    $name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check_email = mysqli_query($conn, "SELECT email FROM users WHERE email='$email'");
    if (mysqli_num_rows($check_email) > 0) {
        $error = "Email already exists!";
    } else {
        $query = "INSERT INTO users (full_name, email, password, role) VALUES ('$name', '$email', '$pass', 'user')";
        if (mysqli_query($conn, $query)) {
            // This redirect will now work because no HTML has been sent yet
            header("Location: login.php?msg=registered");
            exit();
        }
    }
}

// 3. NOW INCLUDE THE HEADER (HTML starts here)
include 'includes/header.php';
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h3 class="fw-bold mb-4 text-center" style="color: #4a0e0e;">Create Account</h3>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <input type="text" name="full_name" class="form-control py-2" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control py-2" placeholder="Email Address" required>
                    </div>
                    <div class="mb-4">
                        <input type="password" name="password" class="form-control py-2" placeholder="Password" required>
                    </div>
                    <button type="submit" name="signup" class="btn btn-maroon w-100 rounded-pill text-white py-2">
                        Sign Up
                    </button>
                </form>
                <p class="text-center mt-3 mb-0 small">Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>