    <main role="main">
        <section class="form-section">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:pen-to-square"></iconify-icon></div>
                    <h2>Edit Flower</h2>
                    <p class="form-subtitle">Update "<?= htmlspecialchars($flower->name) ?>"</p>
                </div>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><iconify-icon icon="fa6-solid:circle-check"></iconify-icon> <?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error"><iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="index.php?page=updateFlower" method="post" enctype="multipart/form-data" class="flower-form">
                    <input type="hidden" name="id" value="<?= $flower->id ?>">

                    <div class="form-group">
                        <label for="name"><iconify-icon icon="fa6-solid:seedling"></iconify-icon> Flower Name <span class="required">*</span></label>
                        <input type="text" id="name" name="name"
                            value="<?= htmlspecialchars($flower->name) ?>"
                            required minlength="2" maxlength="100">
                    </div>

                    <div class="form-group">
                        <label for="scientific"><iconify-icon icon="fa6-solid:microscope"></iconify-icon> Scientific Name <span class="required">*</span></label>
                        <input type="text" id="scientific" name="scientific"
                            value="<?= htmlspecialchars($flower->scientific) ?>"
                            required minlength="2" maxlength="150">
                    </div>

                    <div class="form-group">
                        <label for="type"><iconify-icon icon="fa6-solid:tag"></iconify-icon> Type</label>
                        <input type="text" id="type" name="type"
                            value="<?= htmlspecialchars($flower->type) ?>">
                    </div>

                    <div class="form-group">
                        <label for="description"><iconify-icon icon="fa6-solid:align-left"></iconify-icon> Description</label>
                        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($flower->description) ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="origin"><iconify-icon icon="fa6-solid:location-dot"></iconify-icon> Origin</label>
                            <input type="text" id="origin" name="origin"
                                value="<?= htmlspecialchars($flower->origin) ?>">
                        </div>
                        <div class="form-group">
                            <label for="climate"><iconify-icon icon="fa6-solid:cloud-sun"></iconify-icon> Climate</label>
                            <input type="text" id="climate" name="climate"
                                value="<?= htmlspecialchars($flower->climate) ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="color"><iconify-icon icon="fa6-solid:palette"></iconify-icon> Color</label>
                            <input type="text" id="color" name="color"
                                value="<?= htmlspecialchars($flower->color) ?>">
                        </div>
                        <div class="form-group">
                            <label for="alt"><iconify-icon icon="fa6-solid:image"></iconify-icon> Image Alt Text</label>
                            <input type="text" id="alt" name="alt"
                                value="<?= htmlspecialchars($flower->alt) ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="fact"><iconify-icon icon="fa6-solid:lightbulb"></iconify-icon> Interesting Fact</label>
                        <textarea id="fact" name="fact" rows="2"><?= htmlspecialchars($flower->fact) ?></textarea>
                    </div>

                    <div class="form-group image-upload-group">
                        <label><iconify-icon icon="fa6-solid:camera"></iconify-icon> Current Image</label>
                        <div class="image-preview-area">
                            <img src="<?= htmlspecialchars($flower->image) ?>"
                                alt="<?= htmlspecialchars($flower->alt) ?>"
                                id="previewImage" class="preview-img">
                        </div>
                        <label for="flowerImage" class="custom-file-button">
                            <iconify-icon icon="fa6-solid:camera-rotate"></iconify-icon> Change Image
                        </label>
                        <input type="file" name="flowerImage" id="flowerImage"
                            onchange="imagePreview(event)" accept="image/*">
                        <small class="field-hint">Leave empty to keep current image.</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-save">
                            <iconify-icon icon="fa6-solid:floppy-disk"></iconify-icon> Update Flower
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
            preview.src = src;
            preview.style.display = "block";
        }
    }
    </script>
