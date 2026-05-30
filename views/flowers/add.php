    <main role="main">
        <section class="form-section">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:circle-plus"></iconify-icon></div>
                    <h2>Add New Flower</h2>
                    <p class="form-subtitle">Add a rare bloom to the collection</p>
                </div>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><iconify-icon icon="fa6-solid:circle-check"></iconify-icon> <?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="index.php?page=insertFlower" method="post" enctype="multipart/form-data" class="flower-form">

                    <div class="form-group">
                        <label for="name"><iconify-icon icon="fa6-solid:seedling"></iconify-icon> Flower Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name" required
                            placeholder="e.g. Ghost Orchid"
                            value="<?= htmlspecialchars($old['name'] ?? '') ?>"
                            minlength="2" maxlength="100">
                        <small class="field-hint">2-100 characters required</small>
                    </div>

                    <div class="form-group">
                        <label for="scientific"><iconify-icon icon="fa6-solid:microscope"></iconify-icon> Scientific Name <span class="required">*</span></label>
                        <input type="text" id="scientific" name="scientific" required
                            placeholder="e.g. Dendrophylax lindenii"
                            value="<?= htmlspecialchars($old['scientific'] ?? '') ?>"
                            minlength="2" maxlength="150">
                    </div>

                    <div class="form-group">
                        <label for="type"><iconify-icon icon="fa6-solid:tag"></iconify-icon> Type</label>
                        <input type="text" id="type" name="type"
                            placeholder="e.g. Rare Orchid"
                            value="<?= htmlspecialchars($old['type'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="description"><iconify-icon icon="fa6-solid:align-left"></iconify-icon> Description</label>
                        <textarea id="description" name="description" rows="4"
                                placeholder="Describe this flower..."><?= htmlspecialchars($old['description'] ?? '') ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="origin"><iconify-icon icon="fa6-solid:location-dot"></iconify-icon> Origin</label>
                            <input type="text" id="origin" name="origin"
                                placeholder="e.g. Philippines"
                                value="<?= htmlspecialchars($old['origin'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="climate"><iconify-icon icon="fa6-solid:cloud-sun"></iconify-icon> Climate</label>
                            <input type="text" id="climate" name="climate"
                                placeholder="e.g. Tropical"
                                value="<?= htmlspecialchars($old['climate'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="color"><iconify-icon icon="fa6-solid:palette"></iconify-icon> Color</label>
                            <input type="text" id="color" name="color"
                                placeholder="e.g. White"
                                value="<?= htmlspecialchars($old['color'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="alt"><iconify-icon icon="fa6-solid:image"></iconify-icon> Image Alt Text</label>
                            <input type="text" id="alt" name="alt"
                                placeholder="e.g. Ghost Orchid flower"
                                value="<?= htmlspecialchars($old['alt'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fact"><iconify-icon icon="fa6-solid:lightbulb"></iconify-icon> Interesting Fact</label>
                        <textarea id="fact" name="fact" rows="2"
                                placeholder="Share a fun fact..."><?= htmlspecialchars($old['fact'] ?? '') ?></textarea>
                    </div>

                    <div class="form-group image-upload-group">
                        <label><iconify-icon icon="fa6-solid:camera"></iconify-icon> Flower Image</label>

                        <div class="image-preview-area">
                            <img src="uploads/preview.jpg" id="previewImage" alt="Preview" class="preview-img">
                            <div class="upload-placeholder" id="uploadPlaceholder">
                                <iconify-icon icon="fa6-solid:cloud-arrow-up"></iconify-icon>
                                <span>No image selected</span>
                            </div>
                        </div>

                        <label for="flowerImage" class="custom-file-button">
                            <iconify-icon icon="fa6-solid:upload"></iconify-icon> Choose Image
                        </label>

                        <input type="file" name="flowerImage" id="flowerImage"
                            onchange="imagePreview(event)" accept="image/*">

                        <small class="field-hint">Max 5MB. JPG, PNG, GIF, or WEBP.</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-save">
                            <iconify-icon icon="fa6-solid:floppy-disk"></iconify-icon> Save Flower
                        </button>
                        <a href="index.php?page=records" class="btn btn-cancel">
                            <iconify-icon icon="fa6-solid:xmark"></iconify-icon> Cancel
                        </a>
                    </div>

                </form>
            </div>
        </section>
    </main>

    <script>
    function imagePreview(event) {
        if (event.target.files.length > 0) {
            var src = URL.createObjectURL(event.target.files[0]);
            var preview = document.getElementById("previewImage");
            var placeholder = document.getElementById("uploadPlaceholder");
            preview.src = src;
            preview.style.display = "block";
            if (placeholder) placeholder.style.display = "none";
        }
    }
    </script>
