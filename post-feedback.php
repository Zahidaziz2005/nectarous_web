<?php
session_start();
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $rating = (int)$_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    $query = "INSERT INTO feedbacks (user_id, rating, comment) VALUES ('$user_id', '$rating', '$comment')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?msg=Feedback posted!");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<?php 
// ڈیٹا بیس سے فیڈ بیک اور یوزر کا نام حاصل کرنا
$query = "SELECT f.*, u.full_name FROM feedbacks f 
          JOIN users u ON f.user_id = u.id 
          ORDER BY f.created_at DESC LIMIT 6";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    while($f = mysqli_fetch_assoc($result)) {
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 border-0 shadow-sm p-4 rounded-4 text-center testimonial-card">
                <div class="text-warning mb-3">
                    <?php echo str_repeat('★', $f['rating']) . str_repeat('☆', 5 - $f['rating']); ?>
                </div>
                <p class="card-text text-muted mb-4 small">"<?php echo htmlspecialchars($f['comment']); ?>"</p>
                <h6 class="fw-bold mb-0 name-text"><?php echo htmlspecialchars($f['full_name']); ?></h6>
                <small class="text-muted">Verified Customer</small>
            </div>
        </div>
        <?php
    }
}
?>