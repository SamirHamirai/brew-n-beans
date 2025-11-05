<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Brew n Beans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/clg.css">
</head>

<body>
    <nav class="navbar navbar-expand-md navbar-dark container d1">
        <div class="container">
            <a class="navbar-brand" href="front.php">
                <img src="img/Brew n Beans.png" class="img-fluid img1" alt="">
                <span class="n1">Brew n Beans</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) : ?>
                <div class="collapse navbar-collapse justify-content-center" id="navbarSupportedContent">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link active text-white px-3 fs-6 fw-semibold" href="add_to_cart.php">Add to Cart</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active text-white px-3 fs-6 fw-semibold" href="about.php">About Us</a>
                        </li>                        
                        <li class="nav-item">
                            <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) : ?>
                                <a href="logout.php" class="btn bg-light rounded-5 me-2 p-3 fw-semibold d-block d-md-none" type="button">Logout</a>
                            <?php else : ?>
                                <a href="login.php" class="btn bg-light rounded-5 me-2 p-3 fw-semibold d-block" type="button">Login</a>
                                <a href="signup.php" class="btn bg-light rounded-5 me-2 p-3 fw-semibold d-block" type="button">Signup</a>
                                <a href="admin/login.php" class="btn btn-outline-light rounded-5 p-3 fw-semibold d-block" type="button">Admin</a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
            <?php endif; ?>
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) : ?>
                    <a href="logout.php" class="btn bg-light rounded-5 me-2 p-3 fw-semibold d-none d-md-block" type="button">Logout</a>
                <?php else : ?>
                    <a href="login.php" class="btn bg-light rounded-5 me-2 p-3 fw-semibold d-none d-md-block" type="button">Login</a>
                    <a href="signup.php" class="btn bg-light rounded-5 me-2 p-3 fw-semibold d-none d-md-block" type="button">Signup</a>
                    <a href="admin/login.php" class="btn btn-outline-light rounded-5 p-3 fw-semibold d-none d-md-block" type="button">Admin</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>