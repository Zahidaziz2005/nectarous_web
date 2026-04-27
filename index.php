<?php
// 1. START SESSION AT THE ABSOLUTE TOP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/db.php';
include_once 'includes/header.php';
?>

<main class="site-main">
    <?php 
        include 'sections/hero.php'; 
        include 'sections/featured-products.php'; 
        include 'sections/philosophy.php'; 
        include 'sections/recipe-highlights.php'; 
        include 'sections/featured-article.php';
        include 'sections/blogs.php';
        include 'sections/testimonials.php';
        include 'sections/marketplaces.php';
        include 'sections/faq.php';
    ?>
</main>

<?php include_once 'includes/footer.php'; ?>