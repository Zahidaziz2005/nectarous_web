<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config/db.php';
include 'includes/header.php';

// I have updated the keys here to match exactly what your loop expects
$recipes = [
    [
        "id" => 1,
        "title" => "Honey Glazed Salmon",
        "image_url" => "b1.webp", // Changed from 'image'
        "time" => "20 mins",
        "level" => "Easy",
        "description" => "A sweet and savory dinner that melts in your mouth." // Changed from 'desc'
    ],
    [
        "id" => 2,
        "title" => "Sidr Honey Tea",
        "image_url" => "b2.webp",
        "time" => "5 mins",
        "level" => "Quick",
        "description" => "The perfect immunity booster for cold mornings."
    ],
    [
        "id" => 3,
        "title" => "Honey Roasted Nuts",
        "image_url" => "b3.webp",
        "time" => "15 mins",
        "level" => "Snack",
        "description" => "Crunchy, sweet, and perfectly caramelized treats."
    ]
];
?>

<section class="py-5 text-center text-white" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('assets/img/recipe-hero.jpg'); background-size: cover; background-position: center;">
    <div class="container py-5">
        <h1 class="display-3 fw-bold mb-3">Nectarous Kitchen</h1>
        <p class="lead fs-4">Discover the art of cooking with pure nature.</p>
    </div>
</section>

<div class="container my-5">
    <div class="row g-5">
        <?php foreach($recipes as $recipe): ?>
            <div class="col-md-4">
                <div class="recipe-card position-relative overflow-hidden rounded-4 shadow-sm border-0 h-100">
                    
                    <img src="uploads/<?php echo $recipe['image_url']; ?>" 
                         class="w-100 h-100" 
                         style="object-fit: cover; min-height: 400px;" 
                         alt="<?php echo htmlspecialchars($recipe['title']); ?>">
                    
                    <div class="recipe-overlay p-4 d-flex flex-column justify-content-end text-white">
                        <span class="badge bg-warning text-dark rounded-pill mb-2 w-fit px-3">
                            <?php echo $recipe['level']; ?>
                        </span>
                        
                        <h3 class="fw-bold"><?php echo $recipe['title']; ?></h3>
                        
                        <p class="small opacity-75 mb-3"><?php echo $recipe['description']; ?></p> 
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="small"><i class="bi bi-clock me-1"></i> <?php echo $recipe['time']; ?></span>
                            
                            <a href="recipe-details.php?id=<?php echo $recipe['id']; ?>" 
                               class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-maroon">
                               View Recipe
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
    .recipe-card {
        cursor: pointer;
        transition: all 0.4s ease-in-out;
        min-height: 400px;
    }
    
    .recipe-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: linear-gradient(transparent, rgba(0,0,0,0.8));
        transition: background 0.3s ease;
    }

    .recipe-card:hover .recipe-overlay {
        background: linear-gradient(transparent, rgba(128, 0, 32, 0.9)); 
    }

    .recipe-card:hover {
        transform: scale(1.02);
        box-shadow: 0 1rem 3rem rgba(0,0,0,0.2) !important;
    }

    .text-maroon { color: #800020; }
    .w-fit { width: fit-content; }
</style>

<?php include 'includes/footer.php'; ?>