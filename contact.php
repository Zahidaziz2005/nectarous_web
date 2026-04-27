<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php';
include 'includes/header.php';

$msg = "";
if (isset($_POST['send_message'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
    
    if (mysqli_query($conn, $query)) {
        $msg = "<div class='alert alert-success rounded-pill'>Thank you! Your message has been sent.</div>";
    } else {
        $msg = "<div class='alert alert-danger rounded-pill'>Error sending message. Please try again.</div>";
    }
}
?>

<div class="container my-5 py-5">
    <div class="row g-5">
        <div class="col-md-5">
            <h2 class="fw-bold mb-4" style="color: #4a0e0e;">Get in Touch</h2>
            <p class="text-muted mb-5">Have questions about our pure honey or your recent order? We are here to help.</p>
            
            <div class="d-flex mb-4">
                <div class="bg-light p-3 rounded-circle me-3">
                    <i class="bi bi-geo-alt text-maroon fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Our Location</h6>
                    <p class="text-muted">Sheikhupura, Punjab, Pakistan</p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-light p-3 rounded-circle me-3">
                    <i class="bi bi-envelope text-maroon fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Email Us</h6>
                    <p class="text-muted">info@nectaroushoney.com</p>
                </div>
            </div>

            <div class="d-flex mb-4">
                <div class="bg-light p-3 rounded-circle me-3">
                    <i class="bi bi-telephone text-maroon fs-4"></i>
                </div>
                <div>
                    <h6 class="fw-bold mb-0">Call Us</h6>
                    <p class="text-muted">+92 300 1234567</p>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                <?php echo $msg; ?>
                <form action="" method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Your Name</label>
                            <input type="text" name="name" class="form-control rounded-pill px-3" placeholder="John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Email Address</label>
                            <input type="email" name="email" class="form-control rounded-pill px-3" placeholder="john@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Subject</label>
                            <input type="text" name="subject" class="form-control rounded-pill px-3" placeholder="Order Inquiry" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Message</label>
                            <textarea name="message" class="form-control rounded-4 px-3" rows="5" placeholder="How can we help you today?" required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" name="send_message" class="btn btn-maroon text-white rounded-pill px-5 py-2 w-100 shadow-sm">
                                <i class="bi bi-send me-2"></i> Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .text-maroon { color: #800020; }
    .btn-maroon { background-color: #800020; transition: all 0.3s; }
    .btn-maroon:hover { background-color: #600018; transform: translateY(-2px); }
    .form-control:focus { border-color: #800020; box-shadow: 0 0 0 0.25rem rgba(128, 0, 32, 0.1); }
</style>

<?php include 'includes/footer.php'; ?>