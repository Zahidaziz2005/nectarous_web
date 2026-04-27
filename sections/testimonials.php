<section class="testimonials py-5" style="background-color: #f4eee0;">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold section-title">What our customers say</h2>

        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                <?php
                // ڈیٹا بیس سے فیڈ بیکس حاصل کریں (صرف وہ یوزرز جن کے فیڈ بیک موجود ہیں)
                $query = "SELECT f.*, u.full_name 
                          FROM feedbacks f 
                          JOIN users u ON f.user_id = u.id 
                          ORDER BY f.created_at DESC";
                $result = mysqli_query($conn, $query);

                $isActive = true; // پہلے آئٹم کو ایکٹیو رکھنے کے لیے
                $counter = 0;

                if (mysqli_num_rows($result) > 0):
                    // ہم ہر Carousel Item میں 3 کارڈز دکھائیں گے
                    while ($f = mysqli_fetch_assoc($result)):
                        if ($counter % 3 == 0): // ہر 3 کمنٹس کے بعد نیا گروپ شروع کریں 
                ?>
                            <div class="carousel-item <?php echo $isActive ? 'active' : ''; ?>">
                                <div class="row g-4 justify-content-center">
                                <?php $isActive = false;
                            endif; ?>

                                <div class="col-md-4">
                                    <div class="card h-100 border-0 shadow-sm p-4 rounded-4 text-center testimonial-card">
                                        <img src="assets/img/user-placeholder.png" class="rounded-circle mx-auto mb-3 border border-3 profile-img" alt="User">

                                        <div class="text-warning mb-3">
                                            <?php echo str_repeat('★', $f['rating']) . str_repeat('☆', 5 - $f['rating']); ?>
                                        </div>

                                        <p class="card-text text-muted mb-4 small">"<?php echo htmlspecialchars($f['comment']); ?>"</p>
                                        <h6 class="fw-bold mb-0 name-text"><?php echo htmlspecialchars($f['full_name']); ?></h6>
                                        <small class="text-muted">Verified Customer</small>
                                    </div>
                                </div>

                                <?php
                                $counter++;
                                if ($counter % 3 == 0 || $counter == mysqli_num_rows($result)): // گروپ بند کریں 
                                ?>
                                </div>
                            </div>
                    <?php endif;
                            endwhile;
                        else: ?>
                    <div class="carousel-item active">
                        <p class="text-center text-muted">No feedback yet. Be the first to share your experience!</p>
                    </div>
                <?php endif; ?>

            </div>

            <?php if (mysqli_num_rows($result) > 3): ?>
                <div class="text-center mt-5 d-flex align-items-center justify-content-center">
                    <button class="nav-btn" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>

                    <div class="carousel-indicators position-relative m-0 mx-3">
                        <?php
                        $totalSlides = ceil(mysqli_num_rows($result) / 3);
                        for ($i = 0; $i < $totalSlides; $i++): ?>
                            <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="<?php echo $i; ?>" class="<?php echo ($i == 0) ? 'active' : ''; ?> dot"></button>
                        <?php endfor; ?>
                    </div>

                    <button class="nav-btn" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            <?php endif; ?>
        </div>

        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="container my-5">
                <div class="row justify-content-center">
                    <div class="col-md-6 card p-4 shadow-sm border-0 rounded-4">
                        <h4 class="fw-bold mb-3 text-center">Share Your Experience</h4>
                        <form action="post-feedback.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" class="form-select">
                                    <option value="5">★★★★★ (Excellent)</option>
                                    <option value="4">★★★★☆ (Good)</option>
                                    <option value="3">★★★☆☆ (Average)</option>
                                    <option value="2">★★☆☆☆ (Satisfied)</option>
                                    <option value="1">★☆☆☆☆ (Poor)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <textarea name="comment" class="form-control" rows="3" placeholder="Write your review here..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-maroon w-100 rounded-pill text-white">Post Feedback</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>


    </div>
</section>