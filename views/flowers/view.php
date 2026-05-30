<style>.main-footer { display: none !important; }</style>
<main role="main"></main>

<main role="main">
        <section class="form-section">
            <div class="form-container view-container">
                <div class="view-header">
                    <?php if (\App\Core\Auth::isAdmin()): ?>
                        <a href="index.php?page=records" class="btn-back">
                            <iconify-icon icon="fa6-solid:arrow-left"></iconify-icon> Back to Records
                        </a>
                    <?php else: ?>
                        <a href="index.php?page=flowers" class="btn-back">
                            <iconify-icon icon="fa6-solid:arrow-left"></iconify-icon> Back to Collection
                        </a>
                    <?php endif; ?>
                </div>

                <div class="view-flower">
                    <div class="view-image">
                        <img src="<?= htmlspecialchars($flower->image) ?>"
                            alt="<?= htmlspecialchars($flower->alt) ?>">
                    </div>

                    <div class="view-info">
                        <h1><?= htmlspecialchars($flower->name) ?></h1>
                        <p class="view-scientific"><em><?= htmlspecialchars($flower->scientific) ?></em></p>

                        <div class="view-details-grid">
                            <div class="detail-item">
                                <span class="detail-label"><iconify-icon icon="fa6-solid:tag"></iconify-icon> Type</span>
                                <span class="detail-value"><?= htmlspecialchars($flower->type) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label"><iconify-icon icon="fa6-solid:location-dot"></iconify-icon> Origin</span>
                                <span class="detail-value"><?= htmlspecialchars($flower->origin) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label"><iconify-icon icon="fa6-solid:cloud-sun"></iconify-icon> Climate</span>
                                <span class="detail-value"><?= htmlspecialchars($flower->climate) ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label"><iconify-icon icon="fa6-solid:palette"></iconify-icon> Color</span>
                                <span class="detail-value"><?= htmlspecialchars($flower->color) ?></span>
                            </div>
                        </div>

                        <div class="view-description">
                            <h3><iconify-icon icon="fa6-solid:align-left"></iconify-icon> Description</h3>
                            <p><?= htmlspecialchars($flower->description) ?></p>
                        </div>

                        <div class="view-fact">
                            <h3><iconify-icon icon="fa6-solid:lightbulb"></iconify-icon> Interesting Fact</h3>
                            <p><?= htmlspecialchars($flower->fact) ?></p>
                        </div>

                        <div class="view-meta">
                            <small>Added: <?= date('F d, Y', strtotime($flower->created_at)) ?></small>
                            <small>Updated: <?= date('F d, Y', strtotime($flower->updated_at)) ?></small>
                        </div>

                        <?php if (\App\Core\Auth::isAdmin()): ?>
                            <div class="view-actions">
                                <a href="index.php?page=editFlower&id=<?= $flower->id ?>" class="btn btn-edit">
                                    <iconify-icon icon="fa6-solid:pen"></iconify-icon> Edit
                                </a>
                                <a href="index.php?page=confirmDelete&id=<?= $flower->id ?>" class="btn btn-delete">
                                    <iconify-icon icon="fa6-solid:trash"></iconify-icon> Delete
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
