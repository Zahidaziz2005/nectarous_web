    <section class="hero-slider">
        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php
                $query_hero = "SELECT * FROM hero_slides ORDER BY display_order ASC";
                $result_hero = mysqli_query($conn, $query_hero);

                if (mysqli_num_rows($result_hero) > 0) {
                    $count = 0;
                    while ($slide = mysqli_fetch_assoc($result_hero)):
                        $activeClass = ($count == 0) ? 'active' : '';
                        $imgPath = "assets/images/" . $slide['image_path'];
                ?>
                        <div class="carousel-item <?php echo $activeClass; ?>">
                            <img src="<?php echo $imgPath; ?>" class="d-block w-100 hero-img" alt="<?php echo $slide['alt_text'] ?? 'Nectarous'; ?>">
                        </div>
                <?php
                        $count++;
                    endwhile;
                } ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>