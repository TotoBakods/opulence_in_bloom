<div class="floral-bg floral-bg--home">
    <div class="floral-bg__image"></div>
    <div class="floral-bg__overlay"></div>
    <div class="floral-bg__vignette"></div>
    <div class="floral-bg__grain"></div>
    <div class="floral-bg__petals">
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
        <div class="petal"></div>
    </div>
</div>

<div class="page-content">
    <main role="main">
        <section class="hero-section">
            <div class="hero-content">
                <h1>
                    <iconify-icon icon="fa6-solid:spa"></iconify-icon>
                    Rare &amp; Exotic Flowers
                </h1>
                <p class="hero-subtitle">Discover the world's most extraordinary blooms</p>

                <div class="hero-stats">
                    <?php
                        $flowerModel = new \App\Models\FlowerModel();
                        $count = $flowerModel->count();
                    ?>
                    <div class="stat-card">
                        <iconify-icon icon="fa6-solid:star"></iconify-icon>
                        <span class="stat-number"><?= $count ?></span>
                        <span class="stat-label">Rare Flowers</span>
                    </div>
                    <div class="stat-card">
                        <iconify-icon icon="fa6-solid:globe"></iconify-icon>
                        <span class="stat-number">7</span>
                        <span class="stat-label">Continents</span>
                    </div>
                    <div class="stat-card">
                        <iconify-icon icon="fa6-solid:shield-halved"></iconify-icon>
                        <span class="stat-number">10</span>
                        <span class="stat-label">Protected Species</span>
                    </div>
                </div>

                <div class="hero-actions">
                    <?php if (Auth::isLoggedIn()): ?>
                        <a href="index.php?page=flowers" class="btn btn-hero">
                            <iconify-icon icon="fa6-solid:eye"></iconify-icon> View Collection
                        </a>
                        <?php if (Auth::isAdmin()): ?>
                            <a href="index.php?page=records" class="btn btn-hero-outline">
                                <iconify-icon icon="fa6-solid:database"></iconify-icon> Manage Records
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="index.php?page=login" class="btn btn-hero">
                            <iconify-icon icon="fa6-solid:right-to-bracket"></iconify-icon> Sign In
                        </a>
                        <a href="index.php?page=register" class="btn btn-hero-outline">
                            <iconify-icon icon="fa6-solid:user-plus"></iconify-icon> Create Account
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    </main>
</div>