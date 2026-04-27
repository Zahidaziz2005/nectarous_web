<?php
session_start();
include 'config/db.php';

// سیکیورٹی چیک: صرف ایڈمن ہی اس پیج کو دیکھ سکے
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// ڈیلیٹ کرنے کی لاجک
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM feedbacks WHERE id = $id");
    header("Location: admin-feedbacks.php?msg=deleted");
}

include 'includes/header.php'; // آپ کا ایڈمن ہیڈر
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manage Customer Feedbacks</h2>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive p-4">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT f.*, u.full_name FROM feedbacks f 
                              JOIN users u ON f.user_id = u.id 
                              ORDER BY f.created_at DESC";
                    $result = mysqli_query($conn, $query);

                    while ($f = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($f['full_name']); ?></strong></td>
                            <td>
                                <span class="text-warning">
                                    <?php echo str_repeat('★', $f['rating']); ?>
                                </span>
                            </td>
                            <td><small class="text-muted"><?php echo htmlspecialchars($f['comment']); ?></small></td>
                            <td><?php echo date('d M, Y', strtotime($f['created_at'])); ?></td>
                            <td>
                                <a href="admin-feedbacks.php?delete=<?php echo $f['id']; ?>" 
                                   class="btn btn-sm btn-outline-danger rounded-pill"
                                   onclick="return confirm('Are you sure you want to delete this feedback?')">
                                    <i class="fa-solid fa-trash"></i> Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>