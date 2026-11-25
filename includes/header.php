<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base = (strpos($_SERVER['PHP_SELF'], '/admin/') !== false) ? '../' : '';
$isHome = (basename($_SERVER['PHP_SELF']) === 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tide &amp; Palm — Mirissa, Sri Lanka</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 luxury-body">

<nav class="navbar navbar-expand-lg <?= $isHome ? 'navbar-dark luxury-nav-overlay' : 'navbar-light luxury-nav-solid' ?>">
    <div class="container py-2">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= $base ?>index.php">
            <span class="brand-circle">≈</span>
            <span class="d-flex flex-column lh-1">
                <span class="brand-title">Tide &amp; Palm</span>
                <small class="brand-sub">MIRISSA &bull; SRI LANKA</small>
            </span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto gap-lg-3">
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php#villa">The Villa</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>rooms.php">Rooms</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base ?>index.php#experiences">Experiences</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link fw-semibold" href="<?= $base ?>admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?= $base ?>my_bookings.php">My bookings</a></li>
                    <?php endif; ?>
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a class="nav-link small text-nowrap" href="<?= $base ?>logout.php">Logout (<?= htmlspecialchars($_SESSION['name'] ?? 'Account') ?>)</a>
                <?php else: ?>
                    <a class="nav-link small text-nowrap" href="<?= $base ?>login.php">Login</a>
                    <a class="btn btn-outline-light btn-sm rounded-pill px-3 text-nowrap <?= $isHome ? '' : 'btn-outline-dark' ?>" href="<?= $base ?>register.php">Register</a>
                <?php endif; ?>
                <a href="<?= $base ?>rooms.php" class="btn btn-gold rounded-pill px-4 py-2 fw-medium text-nowrap">Check availability</a>
            </div>
            </div>
        </div>
    </div>
</nav>

<main class="<?= $isHome ? 'flex-grow-1' : 'container my-5 flex-grow-1' ?>">
