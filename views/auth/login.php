    <main role="main">
        <section class="form-section">
            <div class="form-container auth-container">
                <div class="form-header">
                    <div class="form-icon"><iconify-icon icon="fa6-solid:right-to-bracket"></iconify-icon></div>
                    <h2>Welcome Back</h2>
                    <p class="form-subtitle">Sign in to your account</p>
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

                <form method="POST" action="index.php?page=loginSubmit" class="flower-form" autocomplete="off">

                    <div class="form-group">
                        <label for="username"><iconify-icon icon="fa6-solid:user"></iconify-icon> Username</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Enter your username"
                            autocomplete="off"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password"><iconify-icon icon="fa6-solid:lock"></iconify-icon> Password</label>
                        <div class="password-wrapper">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <iconify-icon icon="fa6-solid:eye" id="passwordIcon"></iconify-icon>
                            </button>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-save btn-full">
                            <iconify-icon icon="fa6-solid:right-to-bracket"></iconify-icon> Sign In
                        </button>
                    </div>

                    <div class="auth-footer">
                        <p>Don't have an account?
                            <a href="index.php?page=register">Create one here</a>
                        </p>
                    </div>

                </form>
            </div>
        </section>
    </main>

    <script>
    function togglePassword(fieldId) {
        const field = document.getElementById(fieldId);
        const icon  = document.getElementById(fieldId + 'Icon');
        if (field.type === 'password') {
            field.type = 'text';
            icon.setAttribute('icon', 'fa6-solid:eye-slash');
        } else {
            field.type = 'password';
            icon.setAttribute('icon', 'fa6-solid:eye');
        }
    }
    </script>
