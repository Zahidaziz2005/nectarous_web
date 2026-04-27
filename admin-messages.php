<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php';

// Security: Only Admins
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'includes/header.php';

// Fetch messages
$query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<div class="container my-5 py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: #4a0e0e;">Contact Inquiries</h2>
        <span class="badge bg-maroon rounded-pill px-3"><?php echo mysqli_num_rows($result); ?> Total Messages</span>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3">Date</th>
                        <th class="py-3">Sender</th>
                        <th class="py-3">Subject</th>
                        <th class="py-3">Message Snippet</th>
                        <th class="text-center pe-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($msg = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td class="ps-4 text-muted small">
                                    <?php echo date('M d, Y', strtotime($msg['created_at'])); ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo $msg['name']; ?></div>
                                    <div class="small text-muted"><?php echo $msg['email']; ?></div>
                                </td>
                                <td><span class="badge bg-light text-dark border"><?php echo $msg['subject']; ?></span></td>
                                <td class="text-muted small">
                                    <?php echo substr($msg['message'], 0, 50) . '...'; ?>
                                </td>
                                <td class="text-center pe-4">
                                    <button class="btn btn-sm btn-outline-dark rounded-pill px-3" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#msgModal<?php echo $msg['id']; ?>">
                                        Read Full
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="msgModal<?php echo $msg['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <div class="modal-header border-0">
                                            <h5 class="fw-bold">Message from <?php echo $msg['name']; ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body pt-0">
                                            <p class="text-muted small mb-3">Received on: <?php echo date('M d, g:i A', strtotime($msg['created_at'])); ?></p>
                                            <h6 class="fw-bold">Subject: <?php echo $msg['subject']; ?></h6>
                                            <div class="p-3 bg-light rounded-3 mt-2">
                                                <?php echo nl2br($msg['message']); ?>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <a href="mailto:<?php echo $msg['email']; ?>" class="btn btn-maroon text-white rounded-pill px-4">Reply via Email</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No messages found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .bg-maroon { background-color: #800020; color: white; }
    .btn-maroon { background-color: #800020; }
</style>

<?php include 'includes/footer.php'; ?>