<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nectarous | Pure & Natural Honey</title>


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="style.css">

    <style>
        :root {
            --nectarous-maroon: #800020;
            --nectarous-cream: rgb(242, 239, 221);
            --nectarous-text: #333333;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--nectarous-cream);
            margin: 0;
            padding: 0;
        }

        .top-bar {
            background-color: var(--nectarous-maroon);
            color: white;
            text-align: center;
            padding: 8px 0;
            font-size: 0.9rem;
            letter-spacing: 1px;
            font-weight: 500;
        }

        .navbar-custom {
            background-color: var(--nectarous-cream);
            padding: 20px 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            background-color: var(--nectarous-cream);
        }

        .logo img {
            max-height: 100px;
            width: auto;
        }

        .nav-menu {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
        }

        .nav-menu li {
            margin: 0 20px;
        }

        .nav-menu a {
            text-decoration: none;
            color: var(--nectarous-text);
            font-weight: 500;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover {
            color: var(--nectarous-maroon);
            border-bottom: 2px solid var(--nectarous-maroon);
        }

        .nav-icons {
            display: flex;
            gap: 20px;
            font-size: 1.2rem;
            color: var(--nectarous-text);
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="top-bar text-center py-2 small  text-white">
        Welcome to Our Store
    </div>

    <header class="navbar-custom shadow-sm border-bottom py-2">
        <div class="nav-container d-flex align-items-center justify-content-between px-4">

            <div class="logo">
                <a href="index.php">
                    <img src="assets/images/logo.png" alt="Nectarous Logo" style="height: 50px;">
                </a>
            </div>

            <nav class="d-none d-lg-block">
                <ul class="nav-menu d-flex list-unstyled mb-0 gap-4">
                    <li><a href="index.php" class="text-decoration-none text-dark fw-medium">Home</a></li>
                    <li><a href="shop.php" class="text-decoration-none text-dark fw-medium">Shop</a></li>
                    <li><a href="recipes.php" class="text-decoration-none text-dark fw-medium">Recipes</a></li>
                    <li><a href="contact.php" class="text-decoration-none text-dark fw-medium">Contact</a></li>
                </ul>
            </nav>

            <div class="nav-icons d-flex align-items-center gap-4">

                <a href="#" class="text-dark"><i class="fa-solid fa-magnifying-glass" title="Search"></i></a>

                <div class="dropdown">
                    <a class="text-dark dropdown-toggle text-decoration-none d-flex align-items-center" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fa-regular fa-circle-user fs-5"></i>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <span class="small ms-2 fw-bold d-none d-md-inline">
                                <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>
                            </span>
                        <?php endif; ?>
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-3" aria-labelledby="userDropdown">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li>
                                <h6 class="dropdown-header">Welcome, <?php echo $_SESSION['user_name']; ?></h6>
                            </li>

                            <?php if ($_SESSION['role'] == 'admin'): ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <h6 class="dropdown-header text-primary fw-bold">Store Management</h6>
                                </li>
                                <li><a class="dropdown-item py-2" href="admin-orders.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item py-2" href="admin-products.php"><i class="bi bi-box-seam me-2"></i>Manage Inventory</a></li>
                                <li><a class="dropdown-item py-2" href="admin-customers.php"><i class="bi bi-people me-2"></i>Customer List</a></li>
                                <li class="nav-item">
                                    <a class="nav-link" href="admin-feedbacks.php">
                                        <i class="fa-solid fa-comments me-2"></i> Manage Feedbacks
                                    </a>
                                </li>
                                <a href="admin-messages.php" class="btn btn-outline-maroon rounded-pill position-relative">
                                    <i class="bi bi-chat-left-dots me-2"></i> Queries
                                </a>
                            <?php endif; ?>

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item py-2" href="account.php"><i class="bi bi-person me-2"></i>My Profile</a></li>
                            <li><a class="dropdown-item py-2" href="my-orders.php"><i class="bi bi-bag-check me-2"></i>Order History</a></li>

                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item py-2 text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</a></li>

                        <?php else: ?>
                            <li><a class="dropdown-item py-2" href="login.php"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
                            <li><a class="dropdown-item py-2" href="signup.php"><i class="bi bi-pencil-square me-2"></i>Create Account</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <?php
                $cart_count = 0;
                if (isset($_SESSION['cart'])) {
                    foreach ($_SESSION['cart'] as $item) {
                        $cart_count += $item['quantity'];
                    }
                }
                ?>
                <a href="view-cart.php" class="position-relative text-dark text-decoration-none">
                    <i class="fa-solid fa-bag-shopping fs-5" title="Cart"></i>
                    <?php if ($cart_count > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                            <?php echo $cart_count; ?>
                        </span>
                    <?php endif; ?>
                </a>

            </div>
        </div>
    </header>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>