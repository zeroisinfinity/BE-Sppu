<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/config/database.php';

$errors = [];
$values = ['full_name' => '', 'email' => '', 'phone' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $_) {
        $values[$key] = trim((string) ($_POST[$key] ?? ''));
    }
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if (!verify_csrf()) $errors[] = 'Your form session expired. Please try again.';
    if (!valid_name($values['full_name'])) $errors[] = 'Enter a name using letters, spaces, apostrophes, periods, or hyphens.';
    if (!valid_email($values['email'])) $errors[] = 'Enter a valid email format.';
    if (!valid_phone($values['phone'])) $errors[] = 'Enter a 10-digit Indian mobile number beginning with 6, 7, 8, or 9.';
    if (!valid_password($password)) $errors[] = 'Password must be 8–72 characters and include uppercase, lowercase, a number, and a symbol.';
    if ($password !== $confirm) $errors[] = 'The password confirmation does not match.';

    if (!$errors) {
        try {
            $stmt = database()->prepare('INSERT INTO users (full_name, email, phone, password_hash) VALUES (:name, :email, :phone, :hash)');
            $stmt->execute(['name' => $values['full_name'], 'email' => strtolower($values['email']), 'phone' => $values['phone'], 'hash' => password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?registered=1');
            exit;
        } catch (Throwable $e) {
            if ($e instanceof PDOException && $e->getCode() === '23000') {
                $errors[] = 'That email address is already registered.';
            } else {
                error_log('Registration database error: ' . $e->getMessage());
                $errors[] = 'Registration is temporarily unavailable. Check the database setup and try again.';
            }
        }
    }
}
$pageTitle = 'Create account | COVIDCare';
require __DIR__ . '/includes/header.php';
?>
<section class="container form-layout"><div class="form-aside"><span class="eyebrow">JOIN THE COMMUNITY</span><h1>Create your account.</h1><p>Create an account to join the community and share comments.</p><ul class="check-list"><li>Your account details are stored securely</li><li>Your password is protected with hashing</li><li>Share comments with community members</li></ul></div><div class="form-card"><h2>Register</h2><p class="muted">All fields are required.</p>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" data-validate="register" novalidate><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>">
<label for="full_name">Full name</label><input id="full_name" name="full_name" type="text" maxlength="80" autocomplete="name" required value="<?= htmlspecialchars($values['full_name'], ENT_QUOTES, 'UTF-8') ?>"><small class="field-error" aria-live="polite"></small>
<label for="email">Email address</label><input id="email" name="email" type="email" maxlength="254" autocomplete="email" required value="<?= htmlspecialchars($values['email'], ENT_QUOTES, 'UTF-8') ?>"><small class="field-error" aria-live="polite"></small>
<label for="phone">Phone (10-digit Indian mobile)</label><input id="phone" name="phone" type="tel" inputmode="numeric" maxlength="10" autocomplete="tel" required value="<?= htmlspecialchars($values['phone'], ENT_QUOTES, 'UTF-8') ?>"><small class="field-error" aria-live="polite"></small>
<label for="password">Password</label><input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required><small class="field-error" aria-live="polite"></small><small class="field-hint">8–72 printable ASCII characters with uppercase, lowercase, number, and symbol.</small>
<label for="confirm_password">Confirm password</label><input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required><small class="field-error" aria-live="polite"></small>
<button class="button button-primary button-full" type="submit">Create account</button></form><p class="form-bottom">Already registered? <a href="login.php">Log in</a></p></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
