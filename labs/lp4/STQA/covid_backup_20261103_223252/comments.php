<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/config/database.php';
require_login();
$errors = [];
$success = '';
$commentText = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $commentText = (string) ($_POST['comment_text'] ?? '');
    if (!verify_csrf()) $errors[] = 'Your form session expired. Please try again.';
    if (!valid_comment($commentText)) $errors[] = 'Comment must contain 1–1000 non-whitespace characters.';
    if (!$errors) {
        try {
            $stmt = database()->prepare('INSERT INTO comments (user_id, comment_text) VALUES (:user_id, :comment_text)');
            $stmt->execute(['user_id' => (int) $_SESSION['user_id'], 'comment_text' => trim($commentText)]);
            $success = 'Your comment was submitted.';
            $commentText = '';
        } catch (Throwable $e) {
            error_log('Comment insert error: ' . $e->getMessage());
            $errors[] = 'Comment submission is temporarily unavailable. Check the database setup and try again.';
        }
    }
}
try {
    $stmt = database()->prepare('SELECT c.comment_text, c.created_at, u.full_name FROM comments c JOIN users u ON u.id = c.user_id ORDER BY c.created_at DESC, c.id DESC LIMIT 100');
    $stmt->execute();
    $comments = $stmt->fetchAll();
    $databaseError = false;
} catch (Throwable $e) {
    error_log('Comment retrieval error: ' . $e->getMessage());
    $comments = [];
    $databaseError = true;
}
$pageTitle = 'Community comments | COVIDCare';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><div class="container"><span class="eyebrow">COMMUNITY FEEDBACK</span><h1>A space to share thoughtfully.</h1><p>Comments are visible to signed-in members. Please keep feedback respectful and do not post personal or sensitive information.</p></div></section>
<section class="container comments-layout"><div class="form-card comment-compose"><h2>Leave a comment</h2><p class="muted">Your name appears with your comment.</p>
<?php if ($errors): ?><div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul></div><?php endif; ?><?php if ($success): ?><div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
<form method="post" data-validate="comment" novalidate><input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>"><label for="comment_text">Comment</label><textarea id="comment_text" name="comment_text" rows="5" maxlength="1000" required><?= htmlspecialchars($commentText, ENT_QUOTES, 'UTF-8') ?></textarea><small class="field-error" aria-live="polite"></small><div class="character-count" data-count-for="comment_text">0 / 1000</div><button class="button button-primary" type="submit">Post comment</button></form></div>
<div class="comment-list"><h2>Recent comments <span class="count-pill"><?= count($comments) ?></span></h2><?php if ($databaseError): ?><div class="alert alert-error">Comments could not be loaded. Verify the MySQL service and configuration.</div><?php elseif (!$comments): ?><div class="empty-state"><span>✦</span><h3>Start the conversation</h3><p>There are no comments yet.</p></div><?php else: foreach ($comments as $comment): ?><article class="comment-card"><div class="comment-meta"><strong><?= htmlspecialchars($comment['full_name'], ENT_QUOTES, 'UTF-8') ?></strong><time datetime="<?= htmlspecialchars(date(DATE_ATOM, strtotime($comment['created_at'])), ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars(date('M j, Y · g:i a', strtotime($comment['created_at'])), ENT_QUOTES, 'UTF-8') ?></time></div><p><?= nl2br(htmlspecialchars($comment['comment_text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></p></article><?php endforeach; endif; ?></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
