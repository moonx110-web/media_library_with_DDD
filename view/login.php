<?php require BASE_PATH . '/view/Layout/header.php'; ?>

<link rel="stylesheet" href="<?= BASE_URL ?>/css/auth.css">
<link rel="stylesheet" href="<?= BASE_URL ?>/css/validate.css">

<div class="section page">
    <div class="auth-card">
        <h2>Login</h2>
        <?php if (!empty($errors['error_message'] ?? null)): ?>
            <div class="field-error">
                <?= ($errors['error_message'] ?? ''); ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Username or Email</label>
                <input type="text" name="username_or_email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>

        <?php if (isset($errors['error_message'])): ?>
            <div class="alert alert-danger mt-3"><?= htmlspecialchars($errors['error_message']) ?></div>
        <?php endif; ?>

        </form>

        <p class="auth-link">
            Don't have an account?
            <a href="<?= BASE_URL ?>/Public/index.php?page=register">Register here</a>.
        </p>
    </div>
</div>

<?php require BASE_PATH . '/view/Layout/footer.php'; ?>