    <main role="main">
        <section class="form-section">
            <div class="form-container auth-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:user-plus"></iconify-icon></div>
                    <h2>Create Account</h2>
                    <p class="form-subtitle">Join our rare flowers community</p>
                </div>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        <iconify-icon icon="fa6-solid:circle-exclamation"></iconify-icon> <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">
                        <iconify-icon icon="fa6-solid:circle-check"></iconify-icon> <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?page=registerSubmit" method="post" class="flower-form" id="registerForm" autocomplete="off">

                    <div class="form-group">
                        <label for="username"><iconify-icon icon="fa6-solid:user"></iconify-icon> Username <span class="required">*</span></label>
                        <input type="text" id="username" name="username" required
                            placeholder="Choose a username"
                            minlength="3" maxlength="50" autocomplete="off">
                        <small class="field-hint">3-50 characters</small>
                    </div>

                    <div class="form-group">
                        <label for="email"><iconify-icon icon="fa6-solid:envelope"></iconify-icon> Email <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required
                            placeholder="you@example.com" autocomplete="off">
                    </div>

                    <div class="form-group">
                        <label for="password"><iconify-icon icon="fa6-solid:lock"></iconify-icon> Password <span class="required">*</span></label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" required
                                placeholder="Min 6 characters" minlength="6"
                                autocomplete="new-password">
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <iconify-icon icon="fa6-solid:eye" id="passwordIcon"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password"><iconify-icon icon="fa6-solid:lock"></iconify-icon> Confirm Password <span class="required">*</span></label>
                        <div class="password-wrapper">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                placeholder="Repeat your password" minlength="6"
                                autocomplete="new-password">
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                <iconify-icon icon="fa6-solid:eye" id="confirm_passwordIcon"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="role"><iconify-icon icon="fa6-solid:user-tag"></iconify-icon> Account Type</label>
                        <select id="role" name="role" class="form-select">
                            <option value="user" selected>Regular User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                <div class="form-group admin-key-group" id="adminKeyGroup" style="display:none;">
                    <label for="admin_key"><iconify-icon icon="fa6-solid:key"></iconify-icon> Admin Secret Key <span class="required">*</span></label>
                    <div class="password-wrapper">
                        <input type="password" id="admin_key" name="admin_key"
                            placeholder="Enter admin secret key"
                            autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePassword('admin_key')">
                            <iconify-icon icon="fa6-solid:eye" id="admin_keyIcon"></iconify-icon>
                        </button>
                    </div>
                    <small class="field-hint">Required for admin registration</small>
                </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-save btn-full">
                            <iconify-icon icon="fa6-solid:user-plus"></iconify-icon> Create Account
                        </button>
                    </div>

                    <div class="auth-footer">
                        <p>Already have an account?
                            <a href="index.php?page=login">Sign in here</a>
                        </p>
                    </div>

                </form>
            </div>
        </section>
    </main>

    <script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon = document.getElementById(fieldId + 'Icon');
        if (field.type === 'password') {
            field.type = 'text';
            icon.setAttribute('icon', 'fa6-solid:eye-slash');
        } else {
            field.type = 'password';
            icon.setAttribute('icon', 'fa6-solid:eye');
        }
    }

    document.getElementById('role').addEventListener('change', function() {
        const adminGroup = document.getElementById('adminKeyGroup');
        adminGroup.style.display = this.value === 'admin' ? 'block' : 'none';
    });
    </script>
