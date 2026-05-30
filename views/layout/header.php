<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opulence in Bloom — Discover Nature's Rarest Treasures</title>
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header class="main-header">
    <nav class="navbar">
        <a href="<?= \App\Core\Auth::isLoggedIn() ? 'index.php?page=home' : 'index.php' ?>" class="nav-brand">
            <iconify-icon icon="fa6-solid:seedling"></iconify-icon> Opulence In Bloom
        </a>

        <div class="nav-links" id="navLinks">

            <?php if (\App\Core\Auth::isLoggedIn() && !\App\Core\Auth::isAdmin()): ?>
                <a href="index.php?page=home" class="<?= $currentPage === 'home' ? 'active' : '' ?>">
                    <iconify-icon icon="fa6-solid:house"></iconify-icon> Home
                </a>
                <a href="index.php?page=flowers" class="<?= $currentPage === 'flowers' ? 'active' : '' ?>">
                    <iconify-icon icon="fa6-solid:leaf"></iconify-icon> Flowers
                </a>
                <a href="index.php?page=about" class="<?= $currentPage === 'about' ? 'active' : '' ?>">
                    <iconify-icon icon="fa6-solid:circle-info"></iconify-icon> About
                </a>
            <?php endif; ?>

            <?php if (\App\Core\Auth::isLoggedIn() && \App\Core\Auth::isAdmin()): ?>
                <a href="index.php?page=records" class="<?= $currentPage === 'records' ? 'active' : '' ?>">
                    <iconify-icon icon="fa6-solid:database"></iconify-icon> Records
                </a>
                <a href="index.php?page=addFlower" class="<?= $currentPage === 'addFlower' ? 'active' : '' ?>">
                    <iconify-icon icon="fa6-solid:circle-plus"></iconify-icon> Add Flower
                </a>
            <?php endif; ?>

            <?php if (\App\Core\Auth::isLoggedIn()): ?>
                <div class="nav-user">
                    <span class="user-badge <?= \App\Core\Auth::isAdmin() ? 'badge-admin' : 'badge-user' ?>">
                        <iconify-icon icon="<?= \App\Core\Auth::isAdmin() ? 'fa6-solid:crown' : 'fa6-solid:user' ?>"></iconify-icon>
                        <?= htmlspecialchars(\App\Core\Auth::user()->username) ?>
                        <small>(<?= \App\Core\Auth::user()->role ?>)</small>
                    </span>
                    <a href="index.php?page=logout" class="btn-logout">
                        <iconify-icon icon="fa6-solid:right-from-bracket"></iconify-icon> Logout
                    </a>
                </div>
            <?php else: ?>
                <a href="index.php?page=login" class="<?= $currentPage === 'login' ? 'active' : '' ?>">
                    <iconify-icon icon="fa6-solid:right-to-bracket"></iconify-icon> Login
                </a>
                <a href="index.php?page=register" class="btn-register <?= $currentPage === 'register' ? 'active' : '' ?>">
                    <iconify-icon icon="fa6-solid:user-plus"></iconify-icon> Sign Up
                </a>
            <?php endif; ?>

        </div>

        <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
            <iconify-icon icon="fa6-solid:bars"></iconify-icon>
        </button>
    </nav>
</header>