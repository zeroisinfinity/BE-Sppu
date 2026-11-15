<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/config/database.php';
$errors = [];
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!verify_csrf()) $errors[] = 'Your form session expired. Please try again.';
    if (!valid_email($email) || $password === '') $errors[] = 'Enter a valid email and password.';
    if (!$errors) {
        try {
            $stmt = database()->prepare('SELECT id, full_name, email, password_hash FROM users WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => strtolower($email)]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                header('Location: comments.php');
                exit;
            }
            $errors[] = 'Email or password was not recognized.';
        } catch (Throwable $e) {
            error_log('Login database error: ' . $e->getMessage());
            $errors[] = 'Login is temporarily unavailable. Check the database setup and try again.';
        }
    }
}
$pageTitle = 'Log in | COVIDCare';
require __DIR__ . '/includes/header.php';
?>
<section class="container form-layout login-layout"><div class="form-aside"><span class="eyebrow">WELCOME BACK</span><h1>Continue the conversation.</h1><p>Sign in to read and share community feedback.</p></div><div class="form-card"><h2>Log in</h2><p class="muted">Use your registered email and password.</p>
<?php if (isset($_GET['registered'])): ?><div class="alert alert-success">Account created. You can now log in.</div><?php endif; ?>
<?php if (isset($_GET['required'])): ?><div class="alert alert-error">Please log in to access community comments.</div><?php endif; ?>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" data-validate="login" novalidate><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"><label for="email">Email address</label><input id="email" name="email" type="email" autocomplete="email" required value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"><small class="field-error" aria-live="polite"></small><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required><small class="field-error" aria-live="polite"></small><button class="button button-primary button-full" type="submit">Log in</button></form><p class="form-bottom">New here? <a href="register.php">Create an account</a></p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
