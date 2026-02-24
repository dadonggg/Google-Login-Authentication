<?php include __DIR__ . '/templates/header.php'; ?>

<h2>Email Verification</h2>

<?php if ($message === true): ?>
    <p class="message success">Your account has been verified. You can now <a href="index.php?action=login">login</a>.</p>
<?php else: ?>
    <p class="message"><?php echo htmlspecialchars($message ? (string)$message : 'Invalid or expired verification link.', ENT_QUOTES, 'UTF-8'); ?></p>
<?php endif; ?>

<?php include __DIR__ . '/templates/footer.php'; ?>
