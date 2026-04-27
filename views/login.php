<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — Academic GPA System</title>
<link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <div style="font-size:2.5rem">🎓</div>
            <h1>Academic GPA System</h1>
            <p>Sign in to your account</p>
        </div>

        <?= renderFlash() ?>

        <form method="POST" action="index.php?page=login">
            <div class="mb-2">
                <label class="form-label" for="email">Email address</label>
                <input class="form-control" type="email" id="email" name="email"
                       placeholder="you@school.dz" required autofocus
                       value="<?= h($_POST['email'] ?? '') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                Sign In →
            </button>
        </form>

        <p class="text-muted text-center mt-2" style="font-size:.8rem">
            Contact your administrator if you do not have an account.
        </p>
    </div>
</div>
<script>
document.querySelectorAll('.alert-close').forEach(btn => {
    btn.addEventListener('click', () => btn.closest('.alert').remove());
});
</script>
</body>
</html>
