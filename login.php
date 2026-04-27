<?php
// 1. START SESSION AND DB FIRST
session_start();
include 'config/db.php';

// 2. PROCESS LOGIN LOGIC BEFORE ANY HTML
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            // REDIRECT (This will now work)
            if ($user['role'] == 'admin') {
                header("Location: admin-orders.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "No account found with this email!";
    }
}

// 3. NOW INCLUDE THE VISUAL HEADER (HTML starts here)
include 'includes/header.php';
?>

<div class="container my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h3 class="fw-bold mb-4 text-center" style="color: #4a0e0e;">Login</h3>
                
                <?php if(isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <input type="email" name="email" class="form-control py-2" placeholder="Email Address" required>
                    </div>
                    <div class="mb-4">
                        <input type="password" name="password" class="form-control py-2" placeholder="Password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-maroon w-100 rounded-pill text-white py-2">
                        Login
                    </button>
                </form>
                <p class="text-center mt-3 mb-0 small">Don't have an account? <a href="signup.php">Create one</a></p>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>